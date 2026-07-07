<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang | SI Perpustakaan</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-section { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: white; padding: 100px 0; }
        .nav-link.active { font-weight: bold; color: #3b82f6 !important; }
    /* Custom CSS untuk Background Image */
    .hero-container {
        position: relative;
        height: 100vh; /* Tinggi hero section */
        background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), 
                    url('https://images.unsplash.com/photo-1517466787929-bc90951d0974?q=80&w=2000'); /* Ganti dengan asset('img/bg-jersey.jpg') nanti */
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        color: white;
    }

    .btn-whatsapp {
        background-color: white;
        color: black;
        border-radius: 15px;
        padding: 12px 25px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: 0.3s;
    }

    .btn-whatsapp:hover {
        background-color: #f8f9fa;
        transform: translateY(-3px);
    }

    .nav-link {
        font-weight: 600;
        color: #000 !important;
        margin-right: 20px;
        text-transform: uppercase;
        font-size: 0.9rem;
    }

    .navbar-brand {
        border-right: 1px solid #dee2e6;
        padding-right: 30px;
    }

    .portfolio-section {
        padding: 80px 0;
        background-color: #fff;
    }

    .portfolio-title {
        font-weight: 800;
        letter-spacing: -1px;
        text-transform: uppercase;
    }

    /* Kustomisasi Carousel agar panah terlihat seperti desain */
    .carousel-control-prev, .carousel-control-next {
        width: 5%;
        filter: invert(100%); /* Mengubah panah menjadi hitam/biru agar terlihat */
    }

    .gallery-card {
        border: none;
        border-radius: 0; /* Sesuai desain yang kotak-kotak */
        background-color: #e0e0e0; /* Warna abu-abu seperti di desain */
        aspect-ratio: 4/5; /* Membuat kotak memanjang ke bawah */
        transition: transform 0.3s;
    }

    .gallery-card:hover {
        transform: scale(1.02);
    }

    .rating-section, .benefit-section {
        padding: 60px 0;
    }

    /* Rating Style */
    .rating-card {
        background-color: #E5E5E5;
        border: none;
        padding: 20px;
        height: 100%;
        text-align: center;
    }

    .rating-card i.bi-person {
        font-size: 2rem;
    }

    .stars {
        color: #FFD700; /* Warna emas untuk bintang */
        margin-top: 10px;
    }

    /* Benefit Style */
    .benefit-card {
        background-color: #E5E5E5;
        border: none;
        padding: 30px 15px;
        text-align: center;
        height: 100%;
    }

    .benefit-icon {
        height: 80px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .benefit-card h6 {
        font-weight: 800;
        font-size: 0.8rem;
        text-transform: uppercase;
        margin-bottom: 0;
    }

    .main-footer {
        background: linear-gradient(180deg, #8ba2c4 0%, #1e3a8a 100%);
        color: white;
        padding: 60px 0 20px 0;
        position: relative;
    }

    .footer-logo-circle {
        width: 150px;
        height: 150px;
        background-color: #d1d5db;
        border-radius: 50%;
        display: inline-block;
    }

    .footer-addr-title {
        font-weight: bold;
        margin-top: 15px;
        font-size: 0.9rem;
    }

    .footer-addr-text {
        font-size: 0.85rem;
        line-height: 1.4;
        margin-bottom: 10px;
        color: #e2e8f0;
    }

    .social-box {
        background-color: #d1d5db;
        color: #333;
        padding: 40px 20px;
        min-height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-weight: bold;
    }

    .bottom-bar {
        background-color: #d1d5db;
        color: #333;
        padding: 15px 0;
        font-size: 0.85rem;
    }

    /* Tombol Konsultasi Gratis di Footer */
    .btn-float-footer {
        position: absolute;
        bottom: 40px;
        right: 50px;
        background-color: white;
        color: black;
        padding: 12px 25px;
        border-radius: 15px;
        text-decoration: none;
        font-weight: bold;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .categories-section {
        padding: 60px 0;
        background-color: #fff;
    }

    .categories-title {
        font-weight: 800;
        font-size: 2.5rem;
        text-transform: uppercase;
        text-align: center;
        margin-bottom: 50px;
        letter-spacing: 1px;
    }

    .category-box {
        background-color: #D9D9D9; /* Warna abu-abu sesuai gambar */
        display: flex;
        align-items: center;
        padding: 0;
        height: 100px;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        color: #000;
    }

    .category-box:hover {
        background-color: #c0c0c0;
        color: #000;
    }

    /* Garis vertikal di sisi kiri box */
    .category-divider {
        width: 60px; /* Area sebelum garis */
        height: 100%;
        border-right: 1px solid #7a7a7a;
        margin-right: 20px;
    }

    .category-text {
        font-weight: 800;
        font-size: 1.2rem;
        margin-bottom: 0;
    }

    .custom-section {
        background-color: #D1D5DB; /* Warna abu-abu background sesuai gambar */
        min-height: 90vh;
        padding: 60px 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        position: relative;
    }

    .custom-title {
        font-weight: 800;
        font-size: 2.5rem;
        text-transform: uppercase;
        margin-bottom: 20px;
        letter-spacing: 1px;
    }

    .custom-description {
        max-width: 600px;
        font-size: 1.1rem;
        margin-bottom: 40px;
        line-height: 1.4;
    }

    .custom-banner-img {
        width: 100%;
        max-width: 900px;
        background-color: #000; /* Placeholder hitam sesuai gambar */
        border: 2px solid #fff;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    /* Tombol Konsultasi mengambang di kanan bawah */
    .btn-wa-float {
        position: absolute;
        bottom: 30px;
        right: 30px;
        background-color: #fff;
        color: #333;
        padding: 12px 25px;
        border-radius: 12px;
        font-weight: bold;
        text-decoration: none;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .price-list-section {
        background-color: #ffffff;
        padding: 80px 0;
    }

    .price-list-title {
        font-weight: 800;
        font-size: 2.5rem;
        text-transform: uppercase;
        margin-bottom: 60px;
        text-align: center;
    }

    /* Card Style sesuai gambar */
    .price-card {
        background-color: #D1D5DB; /* Warna abu-abu card */
        border: 1px solid #93C5FD; /* Border biru muda lembut */
        border-radius: 25px; /* Rounded corner sesuai gambar */
        overflow: hidden;
        height: 100%;
        transition: transform 0.3s;
        
    }

    .price-card:hover {
        transform: translateY(-5px);
    }

    .price-image-placeholder {
    height: 200px; /* Sesuaikan tinggi ini */
    background-color: #ffffff;
    border-bottom: 1px solid #93C5FD;
    overflow: hidden; /* Memastikan gambar tidak keluar dari rounded corner */
}

/* Tambahkan ini untuk mengatur gambarnya */
.price-image-placeholder img {
    width: 100%;
    height: 100%;
    object-fit: contain; /* Ini kuncinya agar gambar terlihat FULL tanpa terpotong */
    object-position: center; /* Memastikan gambar tepat di tengah */
    display: block;
}

    .price-body {
        padding: 15px 20px;
        text-align: left;
    }

    .price-name {
        font-weight: 800;
        font-size: 0.75rem;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .price-amount {
        font-weight: 700;
        font-size: 0.85rem;
        color: #000;
    }

    /* Tombol Konsultasi Biru di kanan bawah */
    .btn-wa-blue {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background-color: #0095FF; /* Warna biru sesuai gambar */
        color: white;
        padding: 15px 30px;
        border-radius: 15px;
        font-weight: bold;
        text-decoration: none;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 15px rgba(0, 149, 255, 0.3);
        z-index: 9999;
    }
    
    .btn-wa-blue:hover {
        background-color: #0076cc;
        color: white;
    }
</style>
</head>
<body>

<x-navbar> </x-navbar>   

    <main>
        @yield('content')
    </main>
    
   <x-footer> </x-footer>  



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>