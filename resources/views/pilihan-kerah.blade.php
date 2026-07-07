<x-layout>
@section('content')
<style>
    .collar-section { padding: 60px 0; min-height: 80vh; }
    .collar-title { font-weight: 800; font-size: 2.5rem; text-align: center; text-transform: uppercase; margin-bottom: 40px; }
    
    .collar-card {
        background-color: #D9D9D9;
        aspect-ratio: 1/1; /* Kotak lebih cenderung persegi sesuai mockup */
        width: 100%;
        border: none;
    }

    /* Info Box Harga Sesuai image_b0a020.png */
    .price-info-box {
        border: 1px solid #93C5FD;
        border-radius: 30px;
        padding: 30px;
        margin-top: 50px;
    }

    .info-title { font-weight: 800; font-size: 1.8rem; margin-bottom: 5px; }
    .info-subtitle { font-weight: 600; font-size: 1rem; margin-bottom: 20px; }

    .price-list {
        font-size: 0.95rem;
        line-height: 1.8;
    }

    .control-icon-blue { font-size: 3.5rem; color: #0095FF; }
</style>

<div class="collar-section">
    <div class="container">
        <h1 class="collar-title">Pilihan Kerah</h1>

        <!-- Slider Kerah -->
        <div id="collarCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach(array_chunk($collars, 4) as $chunk)
                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                    <div class="row g-4">
                        @foreach($chunk as $collar)
                        <div class="col-6 col-md-3">
                            <div class="collar-card shadow-sm"></div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            
            <button class="carousel-control-prev" type="button" data-bs-target="#collarCarousel" data-bs-slide="prev" style="left: -60px; opacity: 1;">
                <i class="bi bi-chevron-left control-icon-blue"></i>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#collarCarousel" data-bs-slide="next" style="right: -60px; opacity: 1;">
                <i class="bi bi-chevron-right control-icon-blue"></i>
            </button>
        </div>

        <!-- Box Informasi Harga -->
        <div class="price-info-box">
            <h2 class="info-title">Pilihan Kerah Jersey</h2>
            <p class="info-subtitle">Penyesuaian Harga Model Kerah</p>
            
            <div class="row price-list">
                <div class="col-md-4">
                    -Retro Regullar +5k<br>
                    -Henley +10k<br>
                    -Cricket +10k
                </div>
                <div class="col-md-4">
                    -Cricket V Tumpul +15k<br>
                    -Triangel +15k<br>
                    -Polo +15k
                </div>
                <div class="col-md-4">
                    -Retro Tali +20k<br>
                    -Zipper +20k
                </div>
            </div>

            <p class="mt-4 text-muted">Note : Selain Kerah diatas tidak ada penambahan harga</p>
        </div>
    </div>
</div>
@endsection
</x-layout>