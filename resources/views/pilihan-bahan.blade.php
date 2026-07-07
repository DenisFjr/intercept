<x-layout>
@section('content')
<style>
    .material-section { padding: 60px 0; }
    
    .material-item {
        margin-bottom: 80px; /* Jarak antar jenis bahan */
        display: flex;
        gap: 40px;
        align-items: flex-start;
    }

    /* Bagian Gambar Kiri */
    .material-visual { width: 300px; }
    
    .main-box {
        background-color: #D9D9D9;
        width: 100%;
        aspect-ratio: 1/1;
        border-radius: 15px;
        margin-bottom: 15px;
    }

    .sub-boxes {
        display: flex;
        gap: 10px;
        justify-content: space-between;
    }

    .small-box {
        background-color: #1E1B5E; /* Warna biru gelap sesuai gambar */
        width: 60px;
        height: 60px;
        border-radius: 5px;
    }

    /* Bagian Deskripsi Kanan */
    .material-info { flex: 1; padding-top: 10px; }
    
    .material-name {
        font-weight: 800;
        font-size: 2rem;
        margin-bottom: 20px;
    }

    .detail-box {
        border: 1px solid #93C5FD;
        border-radius: 10px;
        overflow: hidden;
    }

    .detail-header {
        background-color: #fff;
        padding: 8px 15px;
        border-bottom: 1px solid #93C5FD;
        color: #0095FF;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .detail-body {
        padding: 20px;
        font-size: 1rem;
        color: #1E1B5E;
        font-weight: 600;
        line-height: 1.5;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .material-item { flex-direction: column; align-items: center; text-align: center; }
        .material-visual { width: 100%; max-width: 300px; }
    }
</style>

<div class="material-section">
    <div class="container">
        @foreach($materials as $material)
        <div class="material-item">
            <!-- Sisi Kiri: Gambar -->
            <div class="material-visual">
                <div class="main-box"></div>
                <div class="sub-boxes">
                    <div class="small-box"></div>
                    <div class="small-box"></div>
                    <div class="small-box"></div>
                    <div class="small-box"></div>
                </div>
            </div>

            <!-- Sisi Kanan: Info -->
            <div class="material-info">
                <h2 class="material-name">{{ $material['name'] }}</h2>
                
                <div class="detail-box">
                    <div class="detail-header">Detail Bahan</div>
                    <div class="detail-body">
                        {{ $material['desc'] }}
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
</x-layout>