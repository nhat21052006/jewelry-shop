@extends('admin.layout.master')

@section('content') <h2>Cập nhật sản phẩm: {{ $product->name }}</h2>

```
<form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="name" class="form-label">Tên sản phẩm:</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}">
        @error('name')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="price" class="form-label">Giá:</label>
        <input type="number" class="form-control" id="price" name="price" value="{{ old('price', $product->price) }}">
        @error('price')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="category_id" class="form-label">Danh mục:</label>
        <select class="form-select" id="category_id" name="category_id">
            <option value="">-- Chọn danh mục --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="image_url" class="form-label">Hình ảnh:</label>
        <input type="file" class="form-control" id="image_url" name="image_url">
        @if ($product->image_url)
            <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}" width="150" class="mt-2">
        @endif
        @error('image_url')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Mô tả:</label>
        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Trạng thái:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="status" id="status_hidden" value="0" {{ old('status', $product->status) == 0 ? 'checked' : '' }}>
            <label class="form-check-label" for="status_hidden">Ẩn</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="status" id="status_visible" value="1" {{ old('status', $product->status) == 1 ? 'checked' : '' }}>
            <label class="form-check-label" for="status_visible">Hiện</label>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Cập nhật</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>
</form>
```

@endsection
