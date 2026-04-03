<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thêm Dữ liệu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">
    <a href="{{ route('enrollments.index') }}" class="btn btn-secondary mb-3">Trở về Trang chủ</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">Thêm Sinh Viên</div>
                <div class="card-body">
                    <form action="{{ route('enrollments.store_student') }}" method="POST">
                        @csrf
                        <div class="mb-3"><label>Tên Sinh viên:</label><input type="text" name="name"
                                class="form-control" required></div>
                        <button type="submit" class="btn btn-primary">Lưu Sinh viên</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">Thêm Môn Học</div>
                <div class="card-body">
                    <form action="{{ route('enrollments.store_course') }}" method="POST">
                        @csrf
                        <div class="mb-3"><label>Tên Môn học:</label><input type="text" name="name"
                                class="form-control" required></div>
                        <div class="mb-3"><label>Số tín chỉ:</label><input type="number" name="credits"
                                class="form-control" required min="1"></div>
                        <button type="submit" class="btn btn-success">Lưu Môn học</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
