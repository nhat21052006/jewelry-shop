@extends('admin.layout.master')

@section('content') <h2>Thêm mới sản phẩm</h2>

```
<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Tên sản phẩm:</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}">
        @error('name')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="price" class="form-label">Giá:</label>
        <input type="number" class="form-control" id="price" name="price" value="{{ old('price') }}">
        @error('price')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="category_id" class="form-label">Danh mục:</label>
        <select class="form-select" id="category_id" name="category_id">
            <option value="">-- Chọn danh mục --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
        @error('image_url')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Mô tả:</label>
        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Trạng thái:</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="status" id="status_hidden" value="0" {{ old('status', 1) == 0 ? 'checked' : '' }}>
            <label class="form-check-label" for="status_hidden">Ẩn</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="status" id="status_visible" value="1" {{ old('status', 1) == 1 ? 'checked' : '' }}>
            <label class="form-check-label" for="status_visible">Hiện</label>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Lưu</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>
</form>
```

@endsection
