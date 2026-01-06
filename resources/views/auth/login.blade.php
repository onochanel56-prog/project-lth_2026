<!DOCTYPE html>
<html lang="lo">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f5; }
        .login-card { width: 400px; border-top: 5px solid #0f3d2e; }
        .btn-green { background-color: #0f3d2e; color: white; }
        .btn-green:hover { background-color: #1b5e20; color: white; }
    </style>
</head>
<body class="d-flex align-items-center vh-100">
    <div class="card login-card mx-auto shadow">
        <div class="card-body p-5">
            <h3 class="text-center mb-4" style="color: #0f3d2e;">LOGIN</h3>
            <form action="/login" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-green w-100">ເຂົ້າສູ່ລະບົບ</button>
            </form>
        </div>
    </div>
</body>
</html>