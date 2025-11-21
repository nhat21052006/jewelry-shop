@extends('layouts.app')

@section('content')
<div class="container checkout-container">
    <h2 class="mb-4 text-center checkout-title">🛒 Thanh toán</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(count($cart) > 0)
        <div class="row">
            <!-- Giỏ hàng -->
            <div class="col-md-6">
                <h4>Giỏ hàng</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Giá</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach($cart as $item)
                            @php $subtotal = $item['qty'] * $item['price']; @endphp
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['qty'] }}</td>
                                <td>{{ number_format($item['price'], 0, ',', '.') }} VNĐ</td>
                                <td>{{ number_format($subtotal, 0, ',', '.') }} VNĐ</td>
                            </tr>
                            @php $total += $subtotal; @endphp
                        @endforeach
                        <tr>
                            <th colspan="3" class="text-end">Tổng cộng</th>
                            <th>{{ number_format($total, 0, ',', '.') }} VNĐ</th>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Form -->
            <div class="col-md-6">
                <h4>Thông tin khách hàng</h4>
                <form action="{{ route('shop.placeOrder') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Họ tên</label>
                        <input type="text" name="customer_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="customer_email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Địa chỉ</label>
                        <textarea name="address" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn-checkout w-100">Đặt hàng</button>
                </form>
            </div>
        </div>
    @else
        <p>Giỏ hàng đang trống. <a href="{{ route('shop.index') }}">Quay về trang chủ</a></p>
    @endif
</div>
@endsection
