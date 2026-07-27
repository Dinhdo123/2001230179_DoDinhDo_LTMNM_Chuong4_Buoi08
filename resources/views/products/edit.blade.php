{{-- Bài tập 7: Form chỉnh sửa sản phẩm --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Chỉnh sửa sản phẩm</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        h2 { color: #333; }
        form { max-width: 500px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 6px; margin-top: 4px; }
        .error { color: red; font-size: 13px; }
        .error-box { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 10px; margin-bottom: 15px; }
        .btn-group { margin-top: 15px; }
        .btn-group a, .btn-group button { padding: 6px 16px; border: 1px solid #ccc; background: #eee; text-decoration: none; color: #333; cursor: pointer; margin-right: 5px; }
    </style>
</head>
<body>

    <h2>Chỉnh sửa sản phẩm</h2>

    {{-- Hiển thị lỗi validation --}}
    @if ($errors->any())
        <div class="error-box">
            <strong>Vui lòng sửa các lỗi sau:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Tên sản phẩm</label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
        @error('name') <span class="error">{{ $message }}</span> @enderror

        <label for="price">Giá</label>
        <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $product->price) }}" required min="0">
        @error('price') <span class="error">{{ $message }}</span> @enderror

        <label for="stock">Tồn kho</label>
        <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" required min="0">
        @error('stock') <span class="error">{{ $message }}</span> @enderror

        <label for="category_id">Danh mục</label>
        <select id="category_id" name="category_id" required>
            <option value="">-- Chọn danh mục --</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        @error('category_id') <span class="error">{{ $message }}</span> @enderror

        <div class="btn-group">
            <a href="{{ route('products.index') }}">Quay lại</a>
            <button type="submit">Cập nhật</button>
        </div>
    </form>

</body>
</html>

