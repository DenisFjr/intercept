<x-layout>
@section('content')
<style>
    .font-section { padding: 80px 0; min-height: 80vh; }
    .font-title { font-weight: 800; font-size: 2.5rem; text-transform: uppercase; margin-bottom: 5px; }
    .font-subtitle { color: #666; margin-bottom: 40px; }
    
    .font-card {
        background-color: #D9D9D9; /* Abu-abu sesuai desain */
        aspect-ratio: 3/4;
        width: 100%;
        border: none;
    }

    .control-icon-blue {
        font-size: 3.5rem;
        color: #0095FF;
    }
</style>

<div class="font-section">
    <div class="container">
        <!-- Header sesuai Screenshot -->
        <h1 class="font-title">PILIHAN FONT NAMESET</h1>
        <p class="font-subtitle">Temukan jenis Font Nameset keinginanmu disini</p>

        <div id="fontCarousel" class="carousel slide mt-5" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach(array_chunk($fonts, 4) as $chunk)
                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                    <div class="row g-4">
                        @foreach($chunk as $font)
                        <div class="col-6 col-md-3">
                            <div class="font-card shadow-sm">
                                <!-- <img src="{{ asset('img/fonts/'.$font.'.jpg') }}" class="w-100 h-100" style="object-fit: cover;"> -->
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Tombol Navigasi Biru sesuai gambar -->
            <button class="carousel-control-prev" type="button" data-bs-target="#fontCarousel" data-bs-slide="prev" style="left: -60px; opacity: 1;">
                <i class="bi bi-chevron-left control-icon-blue"></i>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#fontCarousel" data-bs-slide="next" style="right: -60px; opacity: 1;">
                <i class="bi bi-chevron-right control-icon-blue"></i>
            </button>
        </div>
    </div>
</div>
@endsection
</x-layout>