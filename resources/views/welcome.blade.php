{{-- Trang chủ Laravel Lab 8 --}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lab 8 - LTMNM</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        h1 { color: #2c3e50; }
        ul { list-style: none; padding: 0; }
        li { margin: 10px 0; }
        a { text-decoration: none; color: #2980b9; font-size: 18px; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <h1>Laravel Lab 8 - Lập trình mã nguồn mở</h1>
    <p>Trường Đại học Công Thương TP.HCM</p>
    <hr>

    <ul>
        <li><a href="{{ route('products.index') }}">📦 Bài 1-3-6-7: Quản lý Sản phẩm</a></li>
        <li><a href="{{ route('students.index') }}">🎓 Bài 4: Sinh viên & Đăng ký môn học</a></li>
        <li><a href="{{ route('users.index') }}">👤 Bài 5: Người dùng & Profile</a></li>
        <li><a href="{{ route('reports.index') }}">📊 Bài 8: Báo cáo thống kê</a></li>
    </ul>
</body>
</html>

