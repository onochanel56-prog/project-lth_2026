<!DOCTYPE html>
<html lang="lo">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --dark-green: #0f3d2e; }
        body { background-color: #f4f6f5; font-family: 'Phetsarath OT', sans-serif; }
        .bg-green { background-color: var(--dark-green); color: white; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark bg-green px-4 shadow-sm">
    <span class="navbar-brand">ຈັດການແຈ້ງການ</span>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm">ກັບຄືນ</a>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5>ສ້າງແຈ້ງການໃໝ່</h5>
                    <form action="{{ route('admin.noti.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <textarea name="message" class="form-control" rows="3" placeholder="ພິມຂໍ້ຄວາມແຈ້ງການຢູ່ບ່ອນນີ້..." required></textarea>
                        </div>
                        <button class="btn btn-success w-100" style="background-color: #1b5e20;">ປະກາດແຈ້ງການ</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ຂໍ້ຄວາມ</th>
                                <th>ວັນທີ</th>
                                <th>ຈັດການ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($notis as $item)
                            <tr>
                                <td>{{ $item->message }}</td>
                                <td>{{ $item->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <form action="/admin/notifications/delete/{{ $item->id }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>