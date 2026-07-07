<nav class="navbar navbar-expand-lg navbar-light bg-white py-3 border-bottom shadow-sm">
    <div class="container-fluid px-md-5"> {{-- Menggunakan container-fluid agar sebaran menu luas sesuai mockup --}}
        
        <a class="navbar-brand d-flex align-items-center ms-md-2" href="#">
            <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" width="42" class="me-3">
            <span class="fw-bold text-dark tracking-wide" style="font-size: 1.15rem; letter-spacing: 0.5px;">INTERCEPT</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            {{-- Menggunakan ms-auto dan me-5 untuk mendorong menu ke area kanan sebelum icon profil --}}
            <ul class="navbar-nav ms-auto me-5 text-uppercase align-items-center menu-custom-gap" style="font-size: 0.9rem; font-weight: 500; letter-spacing: 0.5px;">
                <li class="nav-item px-3">
                    <x-nav-link href="/" :active="request()->is('/')">
                        Home
                    </x-nav-link>
                </li>
                <li class="nav-item px-3">
                    <x-nav-link href="/custom-jersey" :active="request()->is('custom-jersey')">
                        Custom Jersey
                    </x-nav-link>
                </li>
                <li class="nav-item px-3">
                    <x-nav-link href="/katalog" :active="request()->is('katalog')">
                        Katalog Jersey
                    </x-nav-link>
                </li>
                <li class="nav-item px-3">
                    <x-nav-link href="/lacak" :active="request()->is('lacak')">
                        Lacak Pesanan
                    </x-nav-link>
                </li>
            </ul>
            
            <div class="navbar-nav me-md-2">
                <a class="nav-link text-dark p-0 d-flex align-items-center" href="#">
                    <i class="bi bi-person" style="font-size: 2rem; -webkit-text-stroke: 0.5px;"></i>
                </a>
            </div>
        </div>

    </div>
</nav>

<style>
    /* Mengatur jarak renggang antar menu sesuai sketsa visual */
    .menu-custom-gap {
        gap: 1.5rem;
    }
    
    /* Memastikan teks menu bawaan berwarna hitam pekat */
    .navbar-nav .nav-link {
        color: #000000 !important;
        transition: color 0.2s ease-in-out;
    }
    
    /* Mengubah warna teks active state menjadi warna biru aksen default */
    .navbar-nav .nav-link.active {
        color: #0d6efd !important; 
        font-weight: 600;
    }

    /* Efek hover halus profesional */
    .navbar-nav .nav-link:hover {
        color: #0d6efd !important;
    }
</style>