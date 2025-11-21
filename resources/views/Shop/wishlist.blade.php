@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Danh sách yêu thích</h2>

    @if(count($products) > 0)
        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="{{ asset($product->image_url) }}" class="card-img-top" alt="{{ $product->name }}">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <h6 class="card-title text-truncate">{{ $product->name }}</h6>
                            <p class="text-success mb-2 fw-bold">{{ number_format($product->price, 2) }} $</p>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('shop.product.show', $product->id) }}" 
   class="btn btn-info btn-sm text-white fw-bold shadow-sm hover-scale">
   <i class="fa fa-eye me-1"></i> Xem chi tiết
</a>
                               <button class="btn btn-danger btn-sm fw-bold shadow-sm hover-scale remove-wishlist" data-id="{{ $product->id }}">
    <i class="fa fa-trash me-1"></i> Xóa
</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>Danh sách yêu thích trống.</p>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script>
$(document).ready(function() {
    $('.remove-wishlist').click(function() {
        let id = $(this).data('id');

        $.post('{{ route("shop.removeWishlist") }}', {
            _token: '{{ csrf_token() }}',
            id: id
        }, function(res) {
            if(res.status === 'removed'){
                alert('Đã xóa sản phẩm khỏi danh sách yêu thích!');
                location.reload();
            }
        });
    });
});
</script>
<style>
.hover-scale:hover {
    transform: scale(1.05);
    transition: transform 0.2s ease-in-out;
}

.btn.shadow-sm:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
</style>

@endsection
