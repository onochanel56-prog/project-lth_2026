<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LTH SYSTEM - @yield('title')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao:wght@100..900&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root { 
            --dark-green: #0f3d2e; 
            --medium-green: #1b5e20; 
            --light-bg: #f4f6f5; 
            --nav-height: 70px; /* ປັບໃຫ້ສູງຂຶ້ນໜ້ອຍໜຶ່ງເພື່ອຄວາມສວຍງາມ */
        }

        * { 
            font-family: 'Noto Sans Lao', sans-serif; 
        }

        .fas, .far, .fab, .fa-solid, .fa-regular, .fa-brands {
            font-family: "Font Awesome 6 Free" !important;
            font-weight: 900;
        }

        body { 
            background-color: var(--light-bg); 
            margin: 0;
            color: #333;
            /* ບັງຄັບ Padding ໃຫ້ພໍດີກັບ Navbar */
            padding-top: var(--nav-height) !important; 
        }

        /* ປັບແຕ່ງ Navbar ໃຫ້ Fixed ແບບບັງຄັບ */
        .navbar.fixed-top { 
            background-color: var(--dark-green) !important; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            padding: 0 20px;
            height: var(--nav-height);
            /* ສິ່ງທີ່ເພີ່ມ: ບັງຄັບໃຫ້ຢູ່ Layer ເທິງສຸດຕະຫຼອດເວລາ */
            z-index: 2000 !important; 
            display: flex;
            align-items: center;
        }

        .navbar-brand {
            font-size: 1.5rem;
            letter-spacing: 1px;
        }

        .btn-green-main {
            background-color: var(--medium-green);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            transition: 0.3s;
        }

        footer {
            margin-top: 50px;
            border-top: 1px solid #dee2e6;
            background: white;
        }
    </style>
    
    @yield('styles')
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand text-white fw-bold" href="{{ url('/dashboard') }}">
                <i class="fa-solid fa-layer-group me-2"></i> LTH SYSTEM
            </a>
            
            <button class="navbar-toggler border-white text-white" type="button" data-bs-toggle="collapse" data-bs-target="#userNav">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="userNav">
                <div class="ms-auto d-flex align-items-center text-white">
                    <span class="me-3 d-none d-md-inline">
                        <i class="fa-solid fa-circle-user me-1 text-light"></i> 
                        {{ Auth::user()->full_name ?? 'ຜູ້ໃຊ້ລະບົບ' }}
                    </span>
                    
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button class="btn btn-outline-light btn-sm rounded-pill px-4">
                            <i class="fa-solid fa-right-from-bracket me-1"></i> ອອກຈາກລະບົບ
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="text-center py-4 text-muted">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} LTH SYSTEM. ພັດທະນາໂດຍທີມ Process Innovation.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')

</body>
</html>