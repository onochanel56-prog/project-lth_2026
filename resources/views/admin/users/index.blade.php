<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ຈັດການຜູ້ໃຊ້</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f5; font-family: 'Phetsarath OT', sans-serif; }
        .bg-dark-green { background-color: #0f3d2e !important; }
        .btn-green { background-color: #1b5e20; color: white; }
        .btn-green:hover { background-color: #0f3d2e; color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark-green px-4 mb-4">
    <span class="navbar-brand">ລະບົບຈັດການຜູ້ໃຊ້ (Admin)</span>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm">ກັບຄືນ Dashboard</a>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-bold" style="color: #0f3d2e;">ລາຍຊື່ຜູ້ໃຊ້ທັງໝົດ</h5>
            <button class="btn btn-green" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="fas fa-plus-circle me-1"></i> ເພີ່ມຜູ້ໃຊ້ໃໝ່
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ລະຫັດພະນັກງານ</th>
                            <th>ຊື່ເຕັມ</th>
                            <th>Username</th>
                            <th>ພະແນກ</th>
                            <th>ສິດທິ</th>
                            <th>ວັນທີສ້າງ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $user->code_staff }}</td>
                            <td>{{ $user->full_name }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->department }}</td>
                            <td>
                                <span class="badge {{ $user->role == 'admin' ? 'bg-danger' : 'bg-success' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-dark-green text-white">
                    <h5 class="modal-title">ເພີ່ມຜູ້ໃຊ້ໃໝ່</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">ຊື່ເຕັມ</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="col">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label">ລະຫັດພະນັກງານ</label>
                            <input type="text" name="code_staff" class="form-control">
                        </div>
                        <div class="col">
                            <label class="form-label">ພະແນກ</label>
                            <input type="text" name="department" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ສິດ (Role)</label>
                        <select name="role" class="form-select">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ປິດ</button>
                    <button type="submit" class="btn btn-green">ບັນທຶກຂໍ້ມູນ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>