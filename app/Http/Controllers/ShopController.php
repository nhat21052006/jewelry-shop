<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('sort')) {
            if ($request->sort == 'price_asc') $query->orderBy('price', 'asc');
            elseif ($request->sort == 'price_desc') $query->orderBy('price', 'desc');
        }

        $products = $query->get();
        $categories = Category::all();

        // featured 6 sản phẩm (dùng ở carousel)
        $featuredProducts = Product::orderBy('created_at','desc')->take(6)->get();

        return view('shop.index', compact('products','categories','featuredProducts'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        $relatedProducts = Product::where('category_id', $product->category_id)
                                  ->where('id', '!=', $product->id)
                                  ->take(4)
                                  ->get();

        return view('shop.show', compact('product', 'relatedProducts'));
    }

    // ---------- Wishlist ----------
    public function wishlist()
    {
        $wishlist = session('wishlist', []);
        $products = Product::whereIn('id', $wishlist)->get();
        return view('shop.wishlist', compact('products'));
    }
    public function addToWishlist(Request $request)
    {
        $productId = (int)$request->id;
        $wishlist = session()->get('wishlist', []);
        if (!in_array($productId, $wishlist)) {
            $wishlist[] = $productId;
            session()->put('wishlist', $wishlist);
        }
        return response()->json(['status'=>'success','wishlist_count'=>count($wishlist)]);
    }
    public function removeWishlist(Request $request)
    {
        $id = (int)$request->id;
        $wishlist = session()->get('wishlist', []);
        if(($key = array_search($id, $wishlist)) !== false) {
            unset($wishlist[$key]);
        }
        session()->put('wishlist', $wishlist);
        return response()->json(['status'=>'removed']);
    }

    // ---------- Cart ----------
    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('shop.cart', compact('cart'));
    }

    public function addToCart(Request $request)
{
    $productId = (int)$request->id;
    $qty = (int) ($request->qty ?? 1);
    $product = Product::find($productId);

    if (!$product) {
        return response()->json(['status'=>'error','message'=>'Sản phẩm không tồn tại'], 404);
    }

    $cart = session()->get('cart', []);

   if (isset($cart[$productId])) {
    $cart[$productId]['qty'] += $qty;
} else {
    $cart[$productId] = [
        'id' => $product->id,
        'name' => $product->name,
        'price' => $product->price,
        'qty' => $qty,  // chỉ dùng qty
        'image_url' => $product->image_url ?? null
    ];
}
    session()->put('cart', $cart);

    // đếm tổng qty
    $cart_count = array_sum(array_column($cart, 'qty'));

    return response()->json(['status'=>'success','cart_count'=>$cart_count]);
}
   public function updateCart(Request $request)
{
    $cart = session()->get('cart', []);
    $productId = (int)$request->id;
    $quantity = max(1, (int)$request->quantity);

    if (isset($cart[$productId])) {
        $cart[$productId]['qty'] = $quantity;
        session()->put('cart', $cart);

        $subtotal = $cart[$productId]['price'] * $quantity;
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);

        return response()->json(['status'=>'success','subtotal'=>$subtotal,'total'=>$total]);
    }
    return response()->json(['status'=>'error','message'=>'Không tìm thấy sản phẩm trong giỏ'], 404);
}
    public function removeFromCart(Request $request)
{
    $cart = session()->get('cart', []);
    $productId = (int)$request->id;

    if (isset($cart[$productId])) {
        unset($cart[$productId]);
        session()->put('cart', $cart);
    }

    $total = collect(session('cart', []))->sum(fn($item) => $item['price'] * $item['qty']);

    return response()->json(['status'=>'success','total'=>$total]);
}
    // ---------- Checkout / Order ----------
    public function checkout()
    {
        $cart = session()->get('cart', []);
        return view('shop.checkout', compact('cart'));
    }

    public function placeOrder(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'address' => 'required|string|max:1000',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error','Giỏ hàng trống.');
        }

        DB::transaction(function() use ($data, $cart) {
            $total = 0;
            foreach($cart as $item) {
                $total += $item['quantity'] * $item['price'];
            }

            $order = Order::create(array_merge($data, [
                'user_id' => Auth::id(),
                'total' => $total,
                'status' => 'pending'
            ]));

            foreach($cart as $productId => $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                // Optionally decrement stock if you have 'stock_quantity' column
                $product = Product::find($productId);
                if($product && $product->stock_quantity) {
                    $product->decrement('stock_quantity', $item['quantity']);
                }
            }
        });

        session()->forget('cart');

        return redirect()->route('shop.index')->with('success','Đặt hàng thành công. Chúng tôi sẽ liên hệ bạn sớm.');
    }
}
