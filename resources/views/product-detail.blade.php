<x-layout>

@section('content')
<style>
    .detail-section { padding: 80px 0; background-color: #fff; }
    
    /* Area Gambar sesuai Screenshot 2026-05-12 154616.png */
    .main-img-box {
        background-color: #D1D5DB;
        border-radius: 20px;
        aspect-ratio: 1/1;
        border: 1px solid #93C5FD;
        margin-bottom: 20px;
    }
    
    .thumb-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
    .thumb-item {
        background-color: #1E1B85; /* Warna biru gelap sesuai gambar */
        aspect-ratio: 1/1;
        border-radius: 5px;
    }

    .product-info-title { font-weight: 800; font-size: 2.5rem; text-transform: uppercase; }
    .product-info-price { font-weight: 600; font-size: 1.5rem; color: #0095FF; margin-bottom: 30px; }

    /* Accordion Style */
    .accordion-custom { border-radius: 15px; overflow: hidden; margin-top: 20px; }
    .accordion-item { border: none; background-color: #D9D9D9; margin-bottom: 10px; border-radius: 15px !important; }
    .accordion-button { 
        background-color: #D9D9D9; 
        font-weight: 700; 
        color: #000;
        padding: 20px;
    }
    .accordion-button:not(.collapsed) { 
        background-color: #D9D9D9; 
        color: #000; 
        box-shadow: none; 
    }
    .accordion-button::after { 
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%230095FF'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        transform: scale(1.5);
    }
</style>

<div class="detail-section">
    <div class="container">
        <div class="row g-5">
            <!-- Kolom Kiri: Gambar -->
            <div class="col-md-5">
                <div class="main-img-box"></div>
                <div class="thumb-grid">
                    <div class="thumb-item"></div>
                    <div class="thumb-item"></div>
                    <div class="thumb-item"></div>
                    <div class="thumb-item"></div>
                </div>
            </div>

            <!-- Kolom Kanan: Info & Accordion -->
            <div class="col-md-7">
                <h1 class="product-info-title">{{ $product['name'] }}</h1>
                <p class="product-info-price">{{ $product['price'] }}</p>

                <div class="accordion accordion-custom" id="productSpecs">
                    <!-- Detail Produk -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                Detail Produk
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#productSpecs">
                            <div class="accordion-body">
                                {{ $product['description'] }}
                            </div>
                        </div>
                    </div>

                    <!-- Spesifikasi -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                Spesifikasi (Material & Size)
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#productSpecs">
                            <div class="accordion-body">
                                {{ $product['specs'] }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
</x-layout>