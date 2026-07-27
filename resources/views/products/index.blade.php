{{-- Bài tập 3 + 6 + 7: Hiển thị danh sách sản phẩm --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Danh sách sản phẩm</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        h2 { color: #333; }
        table { border-collapse: collapse; width: 100%; max-width: 1000px; }
        th { background-color: #f0f0f0; }
        td, th { padding: 8px; text-align: left; }
        a { padding: 4px 10px; background: #eee; border: 1px solid #ccc; text-decoration: none; color: #333; margin: 2px; display: inline-block; }
        .alert { padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; color: #155724; margin-bottom: 15px; max-width: 1000px; }
        .pagination { margin-top: 15px; }
        .pagination a, .pagination span { padding: 4px 10px; border: 1px solid #ccc; margin: 2px; text-decoration: none; color: #333; }
    </style>
</head>
<body>

    <h2>Danh sách sản phẩm</h2>
    <p><a href="{{ route('products.create') }}">+ Thêm sản phẩm mới</a></p>

    {{-- Hiển thị thông báo thành công --}}
    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Tồn kho</th>
                <th>Danh mục</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ number_format($product->price, 0, ',', '.') }} VNĐ</td>
                <td>{{ $product->stock }}</td>
                <td>{{ $product->category->name ?? 'N/A' }}</td>
                <td>
                    <a href="{{ route('products.edit', $product->id) }}">Sửa</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;"
                          onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background:none; border:1px solid #ccc; cursor:pointer; padding:4px 10px;">Xóa</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;">Chưa có sản phẩm nào.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Phân trang --}}
    <div class="pagination">
        {{ $products->links() }}
    </div>

    <br>
    <a href="{{ url('/') }}">Quay lại trang chủ</a>

</body>
</html>

