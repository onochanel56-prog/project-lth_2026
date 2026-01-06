<!DOCTYPE html>
<html lang="lo">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --dark-green: #0f3d2e; }
        body { background-color: #f4f6f5; font-family: 'Phetsarath OT', sans-serif; }
        .bg-green { background-color: var(--dark-green); color: white; }
        .ad-image { width: 100px; height: 60px; object-fit: cover; border-radius: 5px; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark bg-green px-4 shadow-sm">
    <span class="navbar-brand">ຈັດການໂຄສະນາ (Banner)</span>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm">ກັບຄືນ</a>
</nav>

<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5>ອັບໂຫລດຮູບໂຄສະນາໃໝ່</h5>
                    <form action="{{ route('admin.ads.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="image" class="form-label">ເລືອກຮູບພາບ</label>
                            <input class="form-control" type="file" id="image" name="image" accept="image/*" required>
                            @error('image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-success w-100" style="background-color: #1b5e20;">ອັບໂຫລດ</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5>ລາຍການຮູບໂຄສະນາ</h5>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ຮູບພາບ</th>
                                <th>ສະຖານະ</th>
                                <th>ຈັດການ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ads as $ad)
                            <tr>
                                <td>
                                    <img src="{{ asset('storage/ads/' . $ad->image_path) }}" class="ad-image" alt="Ad Image">
                                </td>
                                <td>
                                    <span class="badge bg-{{ $ad->is_active ? 'success' : 'secondary' }}">
                                        {{ $ad->is_active ? 'ເປີດໃຊ້' : 'ປິດໃຊ້' }}
                                    </span>
                                </td>
                                <td>
                                    <form action="/admin/ads/delete/{{ $ad->id }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('ແນ່ໃຈບໍ່ວ່າຕ້ອງການລຶບ?')"><i class="fas fa-trash"></i> ລຶບ</button>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>