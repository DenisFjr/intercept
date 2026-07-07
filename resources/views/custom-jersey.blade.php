<x-layout>

@section('content')


<div class="custom-section">
    <div class="container d-flex flex-column align-items-center">
        
        <h1 class="custom-title">INTERCEPT JERSEY</h1>

        <p class="custom-description text-start">
            Wujudkan Jersey impianmu dengan menjadi bagian dari Sobat Intercept. 
            Custom Jersey design suka-suka tanpa dipungut biaya
        </p>

        <div class="custom-banner-img">
            <img src="{{ asset('images/banner.jpeg') }}" alt="Intercept Banner" class="img-fluid">
        </div>

    </div>

    
</div>
<section class="price-list-section py-5 position-relative bg-light">
    <div class="container">
        <div class="mb-5 text-center">
            <h2 class="fw-black h1 mb-0 text-uppercase" style="font-weight: 900; letter-spacing: -1px;">PRICE LIST</h2>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-12 col-md-4 col-lg-3">
                <div class="card product-card rounded-4 border-0 p-4 shadow-sm text-center h-100">
                    <div class="product-img-box rounded-3 mb-4 p-3 bg-light" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1541252260730-0412e8e2108e?q=80&w=600" alt="Jersey" class="img-fluid h-100">
                    </div>
                    <h5 class="fw-bold text-uppercase mb-2">JERSEYPRINT</h5>
                    <p class="fs-5 fw-semibold text-muted mb-0">Rp. 100.000</p>
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <div class="card product-card rounded-4 border-0 p-4 shadow-sm text-center h-100">
                    <div class="product-img-box rounded-3 mb-4 p-3 bg-light" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1556740758-90de374c12ad?q=80&w=600" alt="Jersey" class="img-fluid h-100">
                    </div>
                    <h5 class="fw-bold text-uppercase mb-2">FRONTPRINT</h5>
                    <p class="fs-5 fw-semibold text-muted mb-0">Rp. 105.000</p>
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <div class="card product-card rounded-4 border-0 p-4 shadow-sm text-center h-100">
                    <div class="product-img-box rounded-3 mb-4 p-3 bg-light" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1508098682722-e99c43a406b2?q=80&w=600" alt="Jersey" class="img-fluid h-100">
                    </div>
                    <h5 class="fw-bold text-uppercase mb-2">BODYPRINT</h5>
                    <p class="fs-5 fw-semibold text-muted mb-0">Rp. 115.000</p>
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <div class="card product-card rounded-4 border-0 p-4 shadow-sm text-center h-100">
                    <div class="product-img-box rounded-3 mb-4 p-3 bg-light" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1517649763962-0c623066013b?q=80&w=600" alt="Jersey" class="img-fluid h-100">
                    </div>
                    <h5 class="fw-bold text-uppercase mb-2">HALFPRINT</h5>
                    <p class="fs-5 fw-semibold text-muted mb-0">Rp. 125.000</p>
                </div>
            </div>
            
            <div class="col-12 col-md-4 col-lg-3">
                <div class="card product-card rounded-4 border-0 p-4 shadow-sm text-center h-100">
                    <div class="product-img-box rounded-3 mb-4 p-3 bg-light" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?q=80&w=600" alt="Jersey" class="img-fluid h-100">
                    </div>
                    <h5 class="fw-bold text-uppercase mb-2">CUSTOM JACKET</h5>
                    <p class="fs-5 fw-semibold text-muted mb-0">Rp. 120.000</p>
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <div class="card product-card rounded-4 border-0 p-4 shadow-sm text-center h-100">
                    <div class="product-img-box rounded-3 mb-4 p-3 bg-light" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1519766304817-4f37bda74a27?q=80&w=600" alt="Jersey" class="img-fluid h-100">
                    </div>
                    <h5 class="fw-bold text-uppercase mb-2">CUSTOM JERSEY BASKET</h5>
                    <p class="fs-5 fw-semibold text-muted mb-0">Rp. 100.000</p>
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <div class="card product-card rounded-4 border-0 p-4 shadow-sm text-center h-100">
                    <div class="product-img-box rounded-3 mb-4 p-3 bg-light" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?q=80&w=600" alt="Jersey" class="img-fluid h-100">
                    </div>
                    <h5 class="fw-bold text-uppercase mb-2">FULLPRINT</h5>
                    <p class="fs-5 fw-semibold text-muted mb-0">Rp. 145.000</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .product-card {
        transition: transform 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-10px);
    }
    .product-img {
        object-fit: contain;
    }
</style>

<a href="https://wa.me/628123456789" class="btn-wa-blue">
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" width="25" class="me-2" alt="WA">
    KONSULTASI GRATIS
</a>

@endsection
</x-layout>