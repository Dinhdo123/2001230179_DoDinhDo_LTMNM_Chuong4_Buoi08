{{-- Bài tập 8: Báo cáo thống kê với Eloquent Query Builder --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Báo cáo thống kê</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        h2 { color: #333; }
        h3 { margin-top: 25px; }
        table { border-collapse: collapse; width: 100%; max-width: 800px; margin-bottom: 15px; }
        th { background-color: #f0f0f0; }
        td, th { padding: 8px; text-align: left; }
        .badge { background: #e0e0e0; padding: 2px 8px; border-radius: 4px; }
    </style>
</head>
<body>

    <h2>Báo cáo - Truy vấn Eloquent</h2>

    {{-- a) Sản phẩm giá > 100,000 --}}
    <h3>a) Sản phẩm có giá > 100,000 VNĐ</h3>
    @if ($expensiveProducts->isNotEmpty())
        <table border="1" cellpadding="8" cellspacing="0">
            <tr><th>ID</th><th>Tên</th><th>Giá</th><th>Danh mục</th></tr>
            @foreach ($expensiveProducts as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ number_format($p->price, 0, ',', '.') }} VNĐ</td>
                <td>{{ $p->category->name ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </table>
        <p><strong>Tổng số:</strong> {{ $expensiveProducts->count() }} sản phẩm</p>
    @else
        <p>Không có sản phẩm nào.</p>
    @endif

    {{-- b) Đếm sản phẩm theo danh mục (withCount) --}}
    <h3>b) Số lượng sản phẩm trong từng danh mục (withCount)</h3>
    @if ($categoriesWithCount->isNotEmpty())
        <table border="1" cellpadding="8" cellspacing="0">
            <tr><th>ID</th><th>Danh mục</th><th>Số SP</th></tr>
            @foreach ($categoriesWithCount as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->name }}</td>
                <td><span class="badge">{{ $c->products_count }}</span></td>
            </tr>
            @endforeach
        </table>
    @else
        <p>Chưa có danh mục nào.</p>
    @endif

    {{-- c) Sinh viên kèm số môn học (withCount) --}}
    <h3>c) Sinh viên kèm số lượng môn học (withCount)</h3>
    @if ($studentsWithCount->isNotEmpty())
        <table border="1" cellpadding="8" cellspacing="0">
            <tr><th>ID</th><th>Họ tên</th><th>Email</th><th>Số môn</th></tr>
            @foreach ($studentsWithCount as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ $s->name }}</td>
                <td>{{ $s->email }}</td>
                <td><span class="badge">{{ $s->courses_count }}</span></td>
            </tr>
            @endforeach
        </table>
    @else
        <p>Chưa có sinh viên nào.</p>
    @endif

    <br>
    <a href="{{ url('/') }}">Quay lại trang chủ</a>

</body>
</html>

