<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --dark-green: #0f3d2e; --mid-green: #1b5e20; }
        body { background-color: #f4f6f5; font-family: 'Phetsarath OT', sans-serif; }
        .sidebar { background: var(--dark-green); min-height: 100vh; color: white; padding-top: 20px; }
        .sidebar a { color: white; text-decoration: none; padding: 10px 20px; display: block; }
        .sidebar a:hover { background: var(--mid-green); }
        .card-stat { border: none; border-left: 5px solid var(--mid-green); }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <h4 class="text-center">ADMIN PANEL</h4>
            <hr>
            <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home me-2"></i> ໜ້າຫຼັກ</a>
            <a href="{{ route('admin.users.index') }}"><i class="fas fa-users me-2"></i> ຈັດການຜູ້ໃຊ້</a>
            <a href="{{ route('admin.ads.index') }}"><i class="fas fa-image me-2"></i> ຈັດການໂຄສະນາ</a>
            <a href="{{ route('admin.noti.index') }}"><i class="fas fa-bullhorn me-2"></i> ຈັດການແຈ້ງການ</a>
            <hr>
            <form action="/logout" method="POST" class="px-3">
                @csrf
                <button class="btn btn-danger btn-sm w-100">ອອກຈາກລະບົບ</button>
            </form>
        </div>
        <div class="col-md-10 p-4">
            <h2 style="color: var(--dark-green);">ຍິນດີຕ້ອນຮັບ, {{ Auth::user()->full_name }}</h2>
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card card-stat shadow-sm p-3">
                        <h6>ຜູ້ໃຊ້ທັງໝົດ</h6>
                        <h3>{{ \App\Models\User::count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>