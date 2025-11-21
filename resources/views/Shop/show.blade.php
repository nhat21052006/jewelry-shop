@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row g-4">
        <!-- Ảnh sản phẩm -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <img src="{{ asset($product->image_url) }}" class="card-img-top rounded" alt="{{ $product->name }}">
            </div>
        </div>

        <!-- Thông tin sản phẩm -->
        <div class="col-md-6">
            <h2 class="fw-bold text-primary mb-2" style="font-size:2.2rem;">{{ $product->name }}</h2>

            <div class="mb-3">
                <span class="text-warning fs-5">&#9733;&#9733;&#9733;&#9733;&#9734;</span>
                <span class="text-muted ms-2">(10 đánh giá)</span>
            </div>

            <p class="text-secondary mb-4" style="font-size:1.05rem;">{{ $product->description }}</p>

            <h4 class="text-success fw-bold mb-4" style="font-size:1.8rem;">{{ number_format($product->price, 2) }} $</h4>

            <!-- Form chọn số lượng đẹp -->
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="input-group w-50">
                    <button class="btn btn-outline-secondary" type="button" id="minus">-</button>
                    <input type="number" min="1" value="1" class="form-control text-center" id="quantity" style="font-size:1rem;">
                    <button class="btn btn-outline-secondary" type="button" id="plus">+</button>
                </div>
                <button class="btn btn-primary px-4 py-2" id="add-to-cart" style="font-size:1rem;">Thêm vào giỏ</button>
                <button class="btn btn-outline-danger px-3 py-2" id="add-to-wishlist" style="font-size:1rem;">♥</button>
            </div>

            <a href="{{ route('shop.index') }}" class="btn btn-secondary mt-2">← Quay lại danh sách sản phẩm</a>

            <!-- Tabs cho thông tin chi tiết -->
            <ul class="nav nav-tabs mt-4" id="productTab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description">Mô tả</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs">Thông số</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews">Đánh giá</button>
                </li>
            </ul>
            <div class="tab-content p-3 border border-top-0 rounded-bottom" id="productTabContent">
                <div class="tab-pane fade show active" id="description">
                    <p>{{ $product->description }}</p>
                </div>
                <div class="tab-pane fade" id="specs">
                    <ul class="list-unstyled">
                        <li><strong>Chất liệu:</strong> Vàng 18K</li>
                        <li><strong>Kích thước:</strong> 20cm</li>
                        <li><strong>Trọng lượng:</strong> 15g</li>
                    </ul>
                </div>
                <div class="tab-pane fade" id="reviews">
                    <p>Chưa có đánh giá nào.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sản phẩm liên quan -->
    <div class="mt-5">
        <h3 class="mb-4 text-primary">Sản phẩm liên quan</h3>
        <div class="row g-4">
            @foreach($relatedProducts as $related)
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm border-0 hover-shadow">
                        <img src="{{ asset($related->image_url) }}" class="card-img-top" alt="{{ $related->name }}">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <h6 class="card-title text-truncate">{{ $related->name }}</h6>
                            <p class="text-success mb-2 fw-bold">{{ number_format($related->price, 2) }} $</p>
                            <a href="{{ route('shop.product.show', $related->id) }}" class="btn btn-outline-primary btn-sm">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    // Nút cộng trừ
    $('#plus').click(function(){ $('#quantity').val(parseInt($('#quantity').val()) + 1); });
    $('#minus').click(function(){ 
        let val = parseInt($('#quantity').val());
        if(val > 1) $('#quantity').val(val - 1); 
    });

    // Thêm vào giỏ
    $('#add-to-cart').click(function() {
        let id = {{ $product->id }};
        let qty = parseInt($('#quantity').val()) || 1;
        $.post('{{ route("shop.addToCart") }}', {
            _token: '{{ csrf_token() }}',
            id: id,
            qty: qty
        }, function(res) {
            alert('Thêm vào giỏ thành công! Số lượng hiện tại: ' + res.cart_count);
            $('#cart-count').text(res.cart_count);
        });
    });

    // Thêm vào wishlist
    $('#add-to-wishlist').click(function() {
        let id = {{ $product->id }};
        $.post('{{ route("shop.addToWishlist") }}', {
            _token: '{{ csrf_token() }}',
            id: id
        }, function(res) {
            alert('Đã thêm vào danh sách yêu thích!');
        });
    });
});
</script>

<style>
/* Thêm bóng hover cho card sản phẩm liên quan */
.hover-shadow:hover {
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    transform: translateY(-2px);
    transition: all 0.3s ease;
}
</style>
@endsection
