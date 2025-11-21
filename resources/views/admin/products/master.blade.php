@extends('admin.layout.master')

@section('content') <div class="d-flex justify-content-between align-items-center mb-3"> <h2>Danh sách sản phẩm</h2> <a href="{{ route('products.create') }}" class="btn btn-primary">Thêm mới sản phẩm</a> </div>

```
@if (session('success'))
    <div class="alert alert-success mt-3">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered table-striped mt-3">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Danh mục</th>
            <th>Hình ảnh</th>
            <th>Trạng thái</th>
            <th>Ngày tạo</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ number_format($product->price, 2) }} $</td>
                <td>{{ $product->category->name ?? 'N/A' }}</td>
                <td>
                    @if ($product->image_url)
                        <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}" width="100">
                    @else
                        [Chưa có ảnh]
                    @endif
                </td>
                <td>
                    @if ($product->status == 1)
                        <span class="badge bg-success">Hiện</span>
                    @else
                        <span class="badge bg-secondary">Ẩn</span>
                    @endif
                </td>
                <td>{{ $product->created_at->format('d-m-Y') }}</td>
                <td>
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Sửa</a>

                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">Không có dữ liệu sản phẩm.</td>
            </tr>
        @endforelse
    </tbody>
</table>
```

@endsection
