@extends('components.layout')



@section('content')

<header class="hero-container">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h1 class="display-3 fw-bold mb-3" style="letter-spacing: -1px;">INTERCEPT JERSEY</h1>
                <p class="lead mb-4 shadow-sm" style="max-width: 500px;">
                    Wujudkan Jersey impianmu dengan menjadi bagian dari Sobat Intercept. 
                    Custom Jersey design suka-suka tanpa dipungut biaya.
                </p>
                
                <a href="https://wa.me/628123456789" class="btn-whatsapp shadow">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WA" width="30" class="me-2">
                    KONSULTASI GRATIS
                </a>
            </div>
        </div>
    </div>
</header>

<section class="portfolio-section vh-100 d-flex align-items-center py-5 position-relative">
    <div class="container-fluid px-md-5 w-100">
        
        <div class="mb-5 text-center">
            <h2 class="portfolio-title h1 mb-1 fw-black tracking-tight" style="font-weight: 800; letter-spacing: -1px; font-size: 2.5rem;">PORTOFOLIO GALERI</h2>
            <p class="text-muted">Menyediakan segala jenis Kebutuhan Olahraga</p>
        </div>

        <div id="portfolioCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                
                <div class="carousel-item active">
                    <div class="row g-4 mx-md-2">
                        <div class="col-12 col-md-3">
                            <div class="gallery-card big-card shadow rounded-4 overflow-hidden position-relative">
                                <img src="https://images.unsplash.com/photo-1541252260730-0412e8e2108e?q=80&w=600" class="gallery-img" alt="Jersey Custom">
                                <div class="gallery-overlay">
                                    <div class="gallery-info text-center px-3">
                                        <span class="badge bg-info text-dark mb-2 text-uppercase fw-bold" style="font-size: 0.75rem;">Custom Jersey</span>
                                        <h4 class="fw-bold mb-0 text-white">INTERCEPT VOL.1</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 d-none d-md-block">
                            <div class="gallery-card big-card shadow rounded-4 overflow-hidden position-relative">
                                <img src="https://images.unsplash.com/photo-1556740758-90de374c12ad?q=80&w=600" class="gallery-img" alt="Jersey Custom">
                                <div class="gallery-overlay">
                                    <div class="gallery-info text-center px-3">
                                        <span class="badge bg-info text-dark mb-2 text-uppercase fw-bold" style="font-size: 0.75rem;">Esport Edition</span>
                                        <h4 class="fw-bold mb-0 text-white">DARK PHANTOM</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 d-none d-md-block">
                            <div class="gallery-card big-card shadow rounded-4 overflow-hidden position-relative">
                                <img src="https://images.unsplash.com/photo-1508098682722-e99c43a406b2?q=80&w=600" class="gallery-img" alt="Jersey Custom">
                                <div class="gallery-overlay">
                                    <div class="gallery-info text-center px-3">
                                        <span class="badge bg-info text-dark mb-2 text-uppercase fw-bold" style="font-size: 0.75rem;">Football Club</span>
                                        <h4 class="fw-bold mb-0 text-white">MAJALENGKA FC</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 d-none d-md-block">
                            <div class="gallery-card big-card shadow rounded-4 overflow-hidden position-relative">
                                <img src="https://images.unsplash.com/photo-1517649763962-0c623066013b?q=80&w=600" class="gallery-img" alt="Jersey Custom">
                                <div class="gallery-overlay">
                                    <div class="gallery-info text-center px-3">
                                        <span class="badge bg-info text-dark mb-2 text-uppercase fw-bold" style="font-size: 0.75rem;">Running Wear</span>
                                        <h4 class="fw-bold mb-0 text-white">CIREBON RUNNERS</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item active">
                    <div class="row g-4 mx-md-2">
                        <div class="col-12 col-md-3">
                            <div class="gallery-card big-card shadow rounded-4 overflow-hidden position-relative">
                                <img src="https://images.unsplash.com/photo-1541252260730-0412e8e2108e?q=80&w=600" class="gallery-img" alt="Jersey Custom">
                                <div class="gallery-overlay">
                                    <div class="gallery-info text-center px-3">
                                        <span class="badge bg-info text-dark mb-2 text-uppercase fw-bold" style="font-size: 0.75rem;">Custom Jersey</span>
                                        <h4 class="fw-bold mb-0 text-white">INTERCEPT VOL.1</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 d-none d-md-block">
                            <div class="gallery-card big-card shadow rounded-4 overflow-hidden position-relative">
                                <img src="https://images.unsplash.com/photo-1556740758-90de374c12ad?q=80&w=600" class="gallery-img" alt="Jersey Custom">
                                <div class="gallery-overlay">
                                    <div class="gallery-info text-center px-3">
                                        <span class="badge bg-info text-dark mb-2 text-uppercase fw-bold" style="font-size: 0.75rem;">Esport Edition</span>
                                        <h4 class="fw-bold mb-0 text-white">DARK PHANTOM</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 d-none d-md-block">
                            <div class="gallery-card big-card shadow rounded-4 overflow-hidden position-relative">
                                <img src="https://images.unsplash.com/photo-1508098682722-e99c43a406b2?q=80&w=600" class="gallery-img" alt="Jersey Custom">
                                <div class="gallery-overlay">
                                    <div class="gallery-info text-center px-3">
                                        <span class="badge bg-info text-dark mb-2 text-uppercase fw-bold" style="font-size: 0.75rem;">Football Club</span>
                                        <h4 class="fw-bold mb-0 text-white">MAJALENGKA FC</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 d-none d-md-block">
                            <div class="gallery-card big-card shadow rounded-4 overflow-hidden position-relative">
                                <img src="https://images.unsplash.com/photo-1517649763962-0c623066013b?q=80&w=600" class="gallery-img" alt="Jersey Custom">
                                <div class="gallery-overlay">
                                    <div class="gallery-info text-center px-3">
                                        <span class="badge bg-info text-dark mb-2 text-uppercase fw-bold" style="font-size: 0.75rem;">Running Wear</span>
                                        <h4 class="fw-bold mb-0 text-white">CIREBON RUNNERS</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button class="carousel-control-prev custom-carousel-btn" type="button" data-bs-target="#portfolioCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next custom-carousel-btn" type="button" data-bs-target="#portfolioCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>

<style>
    /* Pengaturan dasar font */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
    
    .portfolio-section {
        font-family: 'Inter', sans-serif;
        background-color: #ffffff;
        min-height: 100vh; /* Mengunci tinggi section tepat 1 layar penuh */
    }

    /* POKOK PERUBAHAN: Membuat tinggi kartu jauh lebih tinggi & masif */
    .gallery-card.big-card {
        height: 60vh; /* Menggunakan persentase tinggi layar laptop agar proporsional */
        min-height: 520px; /* Batas minimum tinggi di layar komputer agar tidak gepeng */
        cursor: pointer;
        border: none;
    }

    /* Memastikan gambar tetap tajam, proporsional, dan tidak

<style>
    /* 1. Pengaturan Kartu Dasar */
    .gallery-card {
        cursor: pointer;
        height: 340px; /* Tinggi kartu seragam */
        background-color: #f8f9fa;
        border: none;
    }

    /* 2. Styling Gambar dengan Transisi Halus */
    .gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.25, 1, 0.5, 1);
    }

    /* 3. Overlay Gradasi Gelap (Awalnya Transparan) */
    .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to top, rgba(15, 22, 34, 0.9) 0%, rgba(15, 22, 34, 0.2) 60%, transparent 100%);
        opacity: 0;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding-bottom: 30px;
        transition: opacity 0.4s ease;
        z-index: 2;
    }

    /* 4. Efek Teks Muncul dari Bawah */
    .gallery-info {
        transform: translateY(20px);
        transition: transform 0.5s cubic-bezier(0.25, 1, 0.5, 1);
    }

    /* =======================================================
       LOGIKA UTAMA EFEK HOVER (SAAT KARTU DISOROT)
       ======================================================= */
    
    /* Gambar membesar perlahan (Zoom In) */
    .gallery-card:hover .gallery-img {
        transform: scale(1.1);
    }

    /* Lapisan overlay hitam gradasi muncul */
    .gallery-card:hover .gallery-overlay {
        opacity: 1;
    }

    /* Teks naik ke posisi aslinya */
    .gallery-card:hover .gallery-info {
        transform: translateY(0);
    }


    /* =======================================================
       STYLING TOMBOL CAROUSEL AGAR TIDAK MENGGANGU GAMBAR
       ======================================================= */
    .custom-carousel-btn {
        width: 50px;
        height: 50px;
        background-color: rgba(255, 255, 255, 0.9) !important;
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border: 1px solid rgba(0,0,0,0.05);
        opacity: 0;
        transition: all 0.3s ease;
    }

    /* Mengubah warna icon panah bawaan bootstrap menjadi hitam */
    .custom-carousel-btn .carousel-control-prev-icon,
    .custom-carousel-btn .carousel-control-next-icon {
        filter: invert(1) grayscale(100%);
        width: 1.5rem;
        height: 1.5rem;
    }

    .custom-carousel-btn.carousel-control-prev { left: -25px; }
    .custom-carousel-btn.carousel-control-next { right: -25px; }

    /* Tombol navigasi baru muncul saat section galeri di-hover */
    .portfolio-section:hover .custom-carousel-btn {
        opacity: 1;
    }
    
    .custom-carousel-btn:hover {
        background-color: #0f1622 !important;
    }
    .custom-carousel-btn:hover .carousel-control-prev-icon,
    .custom-carousel-btn:hover .carousel-control-next-icon {
        filter: invert(0);
    }
</style>

<section class="rating-section py-5 position-relative">
    <div class="position-absolute top-0 start-0 w-100 height-100 opacity-5" style="background-image: url('pattern.jpeg'); background-size: cover; z-index: 1;"></div>

    <div class="container position-relative z-2">
        <div class="mb-5 text-center">
            <h2 class="fw-extrabold h1 mb-2 tracking-tight text-uppercase" style="font-weight: 800; font-family: 'Inter', sans-serif;">RATING</h2>
            <p class="text-muted mx-auto mb-0" style="max-width: 450px; font-size: 0.95rem; line-height: 1.6;">
                Kata mereka yang telah menjadi bagian dari Sobat Intercept
            </p>
        </div> 

        <div class="row g-4 justify-content-center">
            
            <div class="col-12 col-md-4">
                <div class="card review-card h-100 p-4 rounded-4 shadow-sm border-0 bg-white">
                    <div class="d-flex align-items-start gap-3">
                        <div class="profile-img-wrapper rounded-3 overflow-hidden shadow-sm" style="width: 80px; height: 90px; min-width: 80px;">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=200" alt="Adi Suryo" class="w-100 h-100 object-fit-cover">
                        </div>
                        <div class="d-flex flex-column justify-content-between h-100 w-100">
                            <div>
                                <h5 class="fw-bold mb-1 text-dark" style="font-size: 1.05rem;">Adi Suryo</h5>
                                <p class="review-text text-muted mb-2">
                                    "Jersey yang sangat nyaman dan berkualitas tinggi! Desainnya juga keren banget. Sangat direkomendasikan."
                                </p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top border-light">
                                <div class="stars-wrapper text-warning" style="font-size: 0.8rem;">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                                <span class="text-black-50" style="font-size: 0.7rem;">17 Des 2023</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card review-card h-100 p-4 rounded-4 shadow-sm border-0 bg-white">
                    <div class="d-flex align-items-start gap-3">
                        <div class="profile-img-wrapper rounded-3 overflow-hidden shadow-sm" style="width: 80px; height: 90px; min-width: 80px;">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200" alt="Maya Anggraini" class="w-100 h-100 object-fit-cover">
                        </div>
                        <div class="d-flex flex-column justify-content-between h-100 w-100">
                            <div>
                                <h5 class="fw-bold mb-1 text-dark" style="font-size: 1.05rem;">Maya Anggraini</h5>
                                <p class="review-text text-muted mb-2">
                                    "Pesanan saya sampai tepat waktu dan hasilnya melebihi ekspektasi. Jahitannya rapi dan bahan kainnya adem."
                                </p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top border-light">
                                <div class="stars-wrapper text-warning" style="font-size: 0.8rem;">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                                <span class="text-black-50" style="font-size: 0.7rem;">15 Des 2023</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card review-card h-100 p-4 rounded-4 shadow-sm border-0 bg-white">
                    <div class="d-flex align-items-start gap-3">
                        <div class="profile-img-wrapper rounded-3 overflow-hidden shadow-sm" style="width: 80px; height: 90px; min-width: 80px;">
                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=200" alt="Sita Dewi" class="w-100 h-100 object-fit-cover">
                        </div>
                        <div class="d-flex flex-column justify-content-between h-100 w-100">
                            <div>
                                <h5 class="fw-bold mb-1 text-dark" style="font-size: 1.05rem;">Sita Dewi</h5>
                                <p class="review-text text-muted mb-2">
                                    "Kualitas kainnya juara, warna cetakannya cerah, dan pelayanannya sangat memuaskan. Sukses selalu buat Intercept!"
                                </p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top border-light">
                                <div class="stars-wrapper text-warning" style="font-size: 0.8rem;">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                                <span class="text-black-50" style="font-size: 0.7rem;">10 Des 2023</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    /* Styling Dasar Section */
    .rating-section {
        background-color: #fafafa;
        font-family: 'Inter', sans-serif;
        overflow: hidden;
    }

    /* Penyesuaian Z-index teks */
    .z-2 {
        z-index: 2;
    }

    /* Spesifikasi Kartu dengan Efek Hover Bayangan Lembut */
    .review-card {
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        border: 1px solid rgba(0, 0, 0, 0.03) !important;
    }

    /* Efek interaktif ketika kartu disorot kursor */
    .review-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06) !important;
        border-color: rgba(0, 0, 0, 0.08) !important;
    }

    /* Styling Teks Isi Ulasan */
    .review-text {
        font-size: 0.82rem;
        line-height: 1.5;
        font-style: italic;
    }

    /* Pemastian Gambar Mengisi Bingkai Persegi Panjang Secara Sempurna */
    .object-fit-cover {
        object-fit: cover;
    }
</style>

<section class="benefit-section py-5 position-relative overflow-hidden bg-white">
    <div class="position-absolute d-none d-md-block" style="left: -20px; top: 40%; opacity: 0.3; width: 60px; height: 150px; background-image: radial-gradient(#000 15%, transparent 16%); background-size: 12px 12px;"></div>
    <div class="position-absolute d-none d-md-block" style="right: -20px; top: 10%; opacity: 0.3; width: 80px; height: 200px; background-image: radial-gradient(#000 15%, transparent 16%); background-size: 12px 12px;"></div>

    <div class="container position-relative">
        <div class="mb-5 ms-md-2 text-center">
            <h2 class="fw-black text-dark mb-1" style="font-weight: 900; font-size: 2.2rem; letter-spacing: -0.5px;">BENEFIT ORDER</h2>
            <p class="text-secondary fw-medium mb-0" style="font-size: 0.95rem; line-height: 1.4;">
                Tersedia beberapa pilihan bonus, Minimal order 12pcs
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            
            <div class="col-12 col-sm-6 col-md-3">
                <div class="benefit-card h-100 d-flex flex-column align-items-center justify-content-between p-4 text-center">
                    <h6 class="fw-bold text-dark text-uppercase mb-3" style="font-size: 0.85rem; letter-spacing: 0.5px; min-height: 35px;">
                        Jersey Official<br>Frontprint
                    </h6>
                    <div class="benefit-image-wrapper my-auto d-flex align-items-center justify-content-center" style="height: 160px;">
                        <img src="{{ asset('images/baju.png') }}" alt="Jersey Official" class="img-fluid object-contain" style="max-height: 150px;">
                    </div>
                    <div class="slider-dots mt-3">
                        <span></span><span class="active"></span><span></span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <div class="benefit-card h-100 d-flex flex-column align-items-center justify-content-between p-4 text-center">
                    <h6 class="fw-bold text-dark text-uppercase mb-3" style="font-size: 0.85rem; letter-spacing: 0.5px; min-height: 35px;">
                        Bendera<br>Custom
                    </h6>
                    <div class="benefit-image-wrapper my-auto d-flex align-items-center justify-content-center" style="height: 160px;">
                        <img src="{{ asset('images/bendera.png') }}" alt="Jersey Official" class="img-fluid object-contain" style="max-height: 150px;">
                    </div>
                    <div class="slider-dots mt-3">
                        <span></span><span class="active"></span><span></span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <div class="benefit-card h-100 d-flex flex-column align-items-center justify-content-between p-4 text-center">
                    <h6 class="fw-bold text-dark text-uppercase mb-3" style="font-size: 0.85rem; letter-spacing: 0.5px; min-height: 35px;">
                        Rompi Pack<br>5 Pcs
                    </h6>
                    <div class="benefit-image-wrapper my-auto d-flex align-items-center justify-content-center" style="height: 160px;">
                        <img src="{{ asset('images/rompi.png') }}" alt="Jersey Official" class="img-fluid object-contain" style="max-height: 150px;">
                    </div>
                    <div class="slider-dots mt-3">
                        <span></span><span class="active"></span><span></span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <div class="benefit-card h-100 d-flex flex-column align-items-center justify-content-between p-4 text-center">
                    <h6 class="fw-bold text-dark text-uppercase mb-3" style="font-size: 0.85rem; letter-spacing: 0.5px; min-height: 35px;">
                        Free Ongkir
                    </h6>
                    <div class="benefit-image-wrapper my-auto d-flex align-items-center justify-content-center" style="height: 160px;">
                        <img src="{{ asset('images/freeongkir.png') }}" alt="Jersey Official" class="img-fluid object-contain" style="max-height: 150px;">
                    </div>
                    <div class="slider-dots mt-3">
                        <span></span><span class="active"></span><span></span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    /* Styling Dasar Kartu Menggunakan Perpaduan Warna dan Gambar Pattern */
    .benefit-card {
        /* linear-gradient digunakan untuk menumpuk warna abu-abu semi-transparan di atas pattern agar teks tetap jelas terbaca */
        background-image: linear-gradient(rgba(233, 232, 228, 0), rgba(233, 232, 228, 0)), url('{{ asset("images/pattern3.jpeg") }}') !important;
        background-size: cover !important;
        background-position: center !important;
        background-repeat: no-repeat !important;
        
        border-radius: 24px !important;
        border: none !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04) !important;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    /* Efek Hover Interaktif Ringan */
    .benefit-card:hover {
        transform: translateY(-5px);
        /* Efek bayangan sedikit dipertegas saat hover */
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.09) !important;
    }

    /* Penyelarasan Gambar */
    .object-contain {
        object-fit: contain;
    }
    
    .opacity-85 {
        opacity: 0.85;
    }

    /* Dekorasi Titik Slider Indikator di Bagian Bawah */
    .slider-dots {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .slider-dots span {
        width: 6px;
        height: 6px;
        background-color: #c4c3be;
        border-radius: 50%;
        display: inline-block;
    }

    /* Membuat titik tengah berbentuk oval memanjang berwarna gelap sesuai gambar */
    .slider-dots span.active {
        width: 16px;
        height: 6px;
        background-color: #5d5c58;
        border-radius: 4px;
    }
</style>
@endsection