{{-- Bài tập 4: Hiển thị danh sách sinh viên kèm môn học --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        h2 { color: #333; }
        table { border-collapse: collapse; width: 100%; max-width: 900px; }
        th { background-color: #f0f0f0; }
        td, th { padding: 8px; text-align: left; }
        .pagination { margin-top: 15px; }
        .pagination a, .pagination span { padding: 4px 10px; border: 1px solid #ccc; margin: 2px; text-decoration: none; color: #333; }
    </style>
</head>
<body>

    <h2>Danh sách sinh viên và môn học đã đăng ký</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Các môn học</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>
                    @if ($student->courses->isNotEmpty())
                        <ul style="margin:0; padding-left:20px;">
                            @foreach ($student->courses as $course)
                                <li>{{ $course->title }}</li>
                            @endforeach
                        </ul>
                    @else
                        <em>Chưa đăng ký</em>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center;">Chưa có sinh viên nào.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $students->links() }}
    </div>

    <br>
    <a href="{{ url('/') }}">Quay lại trang chủ</a>

</body>
</html>

