<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ແຈ້ງການທັງໝົດ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f5; font-family: 'Phetsarath OT', sans-serif; }
        .navbar { background-color: #0f3d2e; color: white; }
        .noti-card { border: none; border-radius: 10px; transition: 0.2s; }
        .noti-card:hover { background-color: #e8f5e9; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark px-4 mb-4 shadow-sm">
    <span class="navbar-brand"><i class="fas fa-bell me-2"></i> ແຈ້ງການທັງໝົດ</span>
    <a href="{{ route('user.dashboard') }}" class="btn btn-outline-light btn-sm">ກັບຄືນ</a>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h5 class="mb-3 fw-bold text-dark">ປະຫວັດການແຈ້ງການ</h5>
            
            @foreach($notifications as $item)
            <div class="card noti-card shadow-sm mb-3">
                <div class="card-body d-flex align-items-start p-3">
                    <div class="bg-success text-white rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <div style="flex: 1;">
                        <p class="mb-1 text-dark">{{ $item->message }}</p>
                        <small class="text-muted"><i class="far fa-clock me-1"></i> {{ $item->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                </div>
            </div>
            @endforeach

            @if($notifications->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-folder-open fa-3x mb-3"></i>
                    <p>ຍັງບໍ່ມີປະຫວັດແຈ້ງການໃດໆ</p>
                </div>
            @endif
        </div>
    </div>
</div>

</body>
</html>