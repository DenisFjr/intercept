<x-layout>
@section('content')
<style>
    /* CATEGORIES STYLE - Sesuai Screenshot 135002.png */
    .categories-section { padding: 60px 0; background: #fff; }
    .categories-title { 
        font-weight: 800; 
        font-size: 2.2rem; 
        text-align: center; 
        margin-bottom: 40px;
        text-transform: uppercase;
    }
    
    .category-box {
        display: flex;
        align-items: center;
        background-color: #D9D9D9; /* Warna abu-abu mockup */
        height: 100px;
        text-decoration: none;
        color: #000;
        transition: all 0.3s ease;
        border-radius: 0; /* Kotak tajam sesuai gambar */
    }

    .category-box:hover {
        background-color: #c0c0c0;
        color: #000;
    }

    .category-divider {
        width: 1px;
        height: 80%;
        background-color: #666;
        margin-left: 50px; /* Jarak garis sesuai gambar */
        margin-right: 20px;
    }

    .category-text {
        font-weight: 800;
        font-size: 1.3rem;
        margin-bottom: 0;
    }

    /* REFERENSI DESAIN SLIDER */
    .catalog-section { padding: 40px 0; }
    .catalog-title { font-weight: 800; font-size: 2.5rem; }
    .catalog-card {
        background-color: #D9D9D9;
        aspect-ratio: 3/4;
        width: 100%;
        border: none;
    }

    /* Panah Navigasi Biru */
    .control-icon {
        font-size: 3.5rem;
        color: #0095FF;
        filter: drop-shadow(0px 0px 2px rgba(0,0,0,0.1));
    }
</style>

<div class="catalog-section">
    <div class="container">
        <h1 class="catalog-title">REFERENSI DESAIN</h1>
        <p class="text-muted">Tersedia beberapa referensi desain yang keren untuk menjadi pilihan jersey tim kalian.</p>

        <div id="refCarousel" class="carousel slide mt-5" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach(array_chunk($references, 4) as $chunk)
                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                    <div class="row g-4">
                        @foreach($chunk as $ref)
                        <div class="col-6 col-md-3">
                            <div class="catalog-card shadow-sm">
                                <!-- <img src="{{ asset('img/'.$ref.'.jpg') }}" class="w-100 h-100" style="object-fit: cover;"> -->
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            
            <button class="carousel-control-prev" type="button" data-bs-target="#refCarousel" data-bs-slide="prev" style="left: -60px; opacity: 1;">
                <i class="bi bi-chevron-left control-icon"></i>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#refCarousel" data-bs-slide="next" style="right: -60px; opacity: 1;">
                <i class="bi bi-chevron-right control-icon"></i>
            </button>
        </div>
    </div>
</div>

<section class="categories-section">
    <div class="container">
        <h2 class="categories-title">CATEGORIES</h2>
        <div class="row g-4">
            @foreach($categories as $cat)
            <div class="col-md-4">
                <a href="{{ $cat['link'] }}" class="category-box">
                    <div class="category-divider"></div>
                    <p class="category-text">{{ $cat['name'] }}</p>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Tombol Floating WA Biru -->
<a href="https://wa.me/628123456789" class="btn-wa-catalog">
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" width="25" class="me-2" alt="WA">
    KONSULTASI GRATIS
</a>
@endsection
</x-layout>