@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold mb-8 text-gray-800 dark:text-gray-100">Giỏ hàng của bạn</h1>

    @if(count($cart) > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left">Sản phẩm</th>
                        <th class="px-6 py-3 text-left">Giá</th>
                        <th class="px-6 py-3 text-left">Số lượng</th>
                        <th class="px-6 py-3 text-left">Tổng</th>
                        <th class="px-6 py-3 text-left">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($cart as $id => $item)
                        @php 
                            $subtotal = $item['price'] * $item['qty']; 
                            $total += $subtotal; 
                        @endphp
                        <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-900" data-id="{{ $id }}">
                            <td class="px-6 py-4">{{ $item['name'] }}</td>
                            <td class="px-6 py-4">{{ number_format($item['price']) }}đ</td>
                            <td class="px-6 py-4">
                                <input type="number" min="1" class="form-input border rounded px-2 py-1 w-20 quantity" value="{{ $item['qty'] }}">
                            </td>
                            <td class="px-6 py-4 font-semibold subtotal">{{ number_format($subtotal) }}đ</td>
                            <td class="px-6 py-4">
                                <button type="button" class="remove !bg-red-500 hover:!bg-red-600 text-white font-semibold px-4 py-1 rounded">
    Xóa
</button>

                            </td>
                        </tr>
                    @endforeach
                    <tr class="bg-gray-100 dark:bg-gray-700 font-bold text-gray-800 dark:text-gray-200">
                        <td colspan="3" class="text-right px-6 py-4">Tổng cộng:</td>
                        <td colspan="2" class="px-6 py-4" id="cart-total">{{ number_format($total) }}đ</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('shop.checkout') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded">
                Thanh toán
            </a>
        </div>
    @else
        <p class="text-gray-700 dark:text-gray-300 mb-4">Giỏ hàng trống.</p>
        <a href="{{ route('shop.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
            Tiếp tục mua sắm
        </a>
    @endif
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function() {

    function updateTotals(id, subtotal, total) {
        var td = $('tr[data-id="'+id+'"]').find('.subtotal');
        td.fadeOut(100, function() {
            td.text(subtotal.toLocaleString() + 'đ').fadeIn(100);
        });
        $('#cart-total').fadeOut(100, function() {
            $(this).text(total.toLocaleString() + 'đ').fadeIn(100);
        });
    }

    // Thay đổi số lượng
    $(document).on('change', '.quantity', function() {
        var tr = $(this).closest('tr');
        var id = tr.data('id');
        var quantity = parseInt($(this).val());
        if(quantity < 1) quantity = 1;

        $.post("{{ route('shop.cart.update') }}", {
            _token: '{{ csrf_token() }}',
            id: id,
            quantity: quantity
        }, function(data) {
            if(data.status === 'success') {
                updateTotals(id, data.subtotal, data.total);
            } else {
                alert('Cập nhật thất bại!');
            }
        });
    });

    // Xóa sản phẩm
    $(document).on('click', '.remove', function() {
        if(!confirm('Bạn có chắc muốn xóa sản phẩm này?')) return;

        var tr = $(this).closest('tr');
        var id = tr.data('id');

        $.post("{{ route('shop.cart.remove') }}", {
            _token: '{{ csrf_token() }}',
            id: id
        }, function(data) {
            if(data.status === 'success') {
                tr.fadeOut(300, function() {
                    tr.remove();
                    $('#cart-total').fadeOut(100, function() {
                        $(this).text(data.total.toLocaleString() + 'đ').fadeIn(100);
                    });
                    if(data.total == 0) location.reload();
                });
            } else {
                alert('Xóa thất bại!');
            }
        });
    });

});
</script>
@endsection
