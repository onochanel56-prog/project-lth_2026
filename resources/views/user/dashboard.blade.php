{{-- 1. ເອີ້ນໃຊ້ Layout ຫຼັກ --}}
@extends('layouts.app')

{{-- 2. ກຳນົດຫົວຂໍ້ໜ້າ --}}
@section('title', 'ໜ້າຫຼັກ - Dashboard')

{{-- 3. CSS ສະເພາະໜ້າ Dashboard --}}
@section('styles')
<style>
    .card-menu { 
        border: none; 
        border-radius: 20px; 
        transition: 0.3s; 
        cursor: pointer; 
        background: white;
    }
    .card-menu:hover { 
        transform: translateY(-8px); 
        box-shadow: 0 15px 30px rgba(0,0,0,0.12); 
    }
    .icon-circle { 
        width: 90px; height: 90px; 
        background: #e8f5e9; 
        border-radius: 50%; 
        display: flex; align-items: center; justify-content: center; 
        margin: 0 auto 20px; 
    }
    .icon-circle i { font-size: 40px; color: var(--medium-green); }
    
    .carousel-item img {
        height: 350px; 
        object-fit: cover;
        border-radius: 20px;
    }
</style>
@endsection

{{-- 4. ເນື້ອໃນ Dashboard --}}
@section('content')
<div class="container mt-2">

    @if($ads->count() > 0)
    <div id="adCarousel" class="carousel slide mb-5 shadow-sm" data-bs-ride="carousel">
        <div class="carousel-inner rounded-4">
            @foreach($ads as $key => $ad)
            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}" data-bs-interval="3000">
                <img src="{{ asset('uploads/ads/' . $ad->image_path) }}" class="d-block w-100" alt="ໂຄສະນາ">
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($noti)
    <div class="alert bg-white shadow-sm mb-5 d-flex align-items-center p-3" 
         style="border-left: 6px solid var(--medium-green); border-radius: 12px;">
        <i class="fas fa-bullhorn me-3 text-success fs-4"></i>
        <div class="flex-grow-1">
            <strong class="text-success d-block">ແຈ້ງການ:</strong>
            <span>{{ $noti->message }}</span>
        </div>
        <a href="{{ route('user.notifications.all') }}" class="btn btn-sm btn-link text-success fw-bold">ເບິ່ງທັງໝົດ</a>
    </div>
    @endif

    <div class="row g-4 justify-content-center">
        <div class="col-md-5">
            <div class="card card-menu p-5 text-center shadow-sm" onclick="location.href='/index_stock'">
                <div class="icon-circle">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
                <h2 class="fw-bold" style="color: var(--dark-green);">Stock</h2>
                <p class="text-muted mb-4">ກວດສອບ ແລະ ຈັດການເຄື່ອງໃນສາງ</p>
                <button class="btn btn-green-main w-100 p-3">
                    <i class="fas fa-search me-2"></i> ເຂົ້າເບິ່ງ Stock
                </button>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card card-menu p-5 text-center shadow-sm" onclick="location.href='/sellout'">
                <div class="icon-circle">
                    <i class="fas fa-cart-shopping"></i>
                </div>
                <h2 class="fw-bold" style="color: var(--dark-green);">Sell Out</h2>
                <p class="text-muted mb-4">ບັນທຶກລາຍການຂາຍອອກ</p>
                <button class="btn btn-green-main w-100 p-3">
                    <i class="fas fa-plus-circle me-2"></i> ບັນທຶກການຂາຍ
                </button>
            </div>
        </div>
    </div>
</div>
@endsection