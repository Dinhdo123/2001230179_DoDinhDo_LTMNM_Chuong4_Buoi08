{{-- Bài tập 5: Hiển thị danh sách người dùng kèm Profile --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Danh sách người dùng</title>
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

    <h2>Danh sách người dùng và thông tin Profile</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Email</th>
                <th>Địa chỉ</th>
                <th>Số điện thoại</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                {{-- Lấy thông tin từ profile (One to One) --}}
                <td>{{ $user->profile->address ?? 'N/A' }}</td>
                <td>{{ $user->profile->phone ?? 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;">Chưa có người dùng nào.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $users->links() }}
    </div>

    <br>
    <a href="{{ url('/') }}">Quay lại trang chủ</a>

</body>
</html>

