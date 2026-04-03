<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Danh sách đăng ký</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">
    <h2>Danh sách Đăng ký Môn học</h2>

    <div class="mb-3">
        <a href="{{ route('enrollments.create') }}" class="btn btn-primary">Đăng ký môn mới</a>
        <a href="{{ route('enrollments.create_data') }}" class="btn btn-secondary">Quản lý Dữ liệu (Thêm SV/Môn)</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Mã SV</th>
                <th>Tên Sinh Viên</th>
                <th>Các môn đã đăng ký</th>
                <th>Tổng số tín chỉ</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>
                        <ul>
                            @foreach ($student->courses as $course)
                                <li>{{ $course->name }} ({{ $course->credits }} tín chỉ)</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        <strong>{{ $student->courses->sum('credits') }}</strong> / 18
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
