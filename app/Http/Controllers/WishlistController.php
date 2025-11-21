<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = session()->get('wishlist', []);
        return view('wishlist.index', compact('wishlist'));
    }

    public function toggle(Request $request)
    {
        $productId = $request->product_id;

        $wishlist = session()->get('wishlist', []);

        // Nếu tồn tại → bỏ thích
        if (in_array($productId, $wishlist)) {
            $wishlist = array_diff($wishlist, [$productId]);
        } else {
            // Nếu chưa thích → thêm
            $wishlist[] = $productId;
        }

        // Lưu session
        session()->put('wishlist', $wishlist);

        return response()->json([
            'status' => 'ok',
            'wishlist_count' => count($wishlist),
            'liked' => in_array($productId, $wishlist)
        ]);
    }

    public function remove($id)
    {
        $wishlist = session()->get('wishlist', []);
        $wishlist = array_diff($wishlist, [$id]);
        session()->put('wishlist', $wishlist);

        return redirect()->back()->with('success', 'Đã xóa khỏi yêu thích!');
    }
}
