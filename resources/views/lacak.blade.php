<x-layout>

@section('content')
<style>
    /* Section Atas (Biru) */
    .tracking-hero {
        background-color: #0095FF; /* Warna biru sesuai gambar image_bdc37b.png */
        padding: 100px 0 150px 0;
        text-align: center;
        color: #000;
    }

    .tracking-title {
        font-weight: 800;
        font-size: 2.5rem;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .tracking-subtitle {
        font-size: 0.9rem;
        max-width: 400px;
        margin: 0 auto;
        line-height: 1.4;
    }

    /* Container Form (Abu-abu) */
    .tracking-form-container {
        max-width: 800px;
        margin: -80px auto 100px auto; /* Menaikkan box agar menumpuk ke atas */
        background-color: #D9D9D9;
        padding: 50px;
        border-radius: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        position: relative;
        z-index: 2;
    }

    .form-label-custom {
        font-weight: 800;
        font-size: 2.2rem;
        margin-bottom: 30px;
        display: block;
    }

    .input-group-custom {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .input-track {
        flex: 1;
        padding: 15px 25px;
        border-radius: 20px;
        border: none;
        font-size: 1.1rem;
        color: #666;
    }

    .input-track::placeholder {
        color: #ccc;
    }

    .btn-track {
        background-color: #0095FF;
        color: #000;
        font-weight: 800;
        padding: 15px 40px;
        border-radius: 20px;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-track:hover {
        background-color: #0076cc;
        color: #fff;
    }

    /* Tombol WA konsisten */
    .btn-wa-track {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background-color: #0095FF;
        color: white;
        padding: 15px 30px;
        border-radius: 15px;
        font-weight: bold;
        text-decoration: none;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 15px rgba(0, 149, 255, 0.3);
    }
</style>

<div class="tracking-hero">
    <div class="container">
        <h1 class="tracking-title">LACAK PESANAN ANDA</h1>
        <p class="tracking-subtitle">
            Pantau Produksi Team mu dengan memasukkan Kode Pesanan yang telah diberikan oleh Admin
        </p>
    </div>
</div>

<div class="container">
    <div class="tracking-form-container">
        <label class="form-label-custom">Kode Pesanan</label>
        
        <form action="#" method="GET">
            <div class="input-group-custom">
                <input type="text" class="input-track" placeholder="Contoh: P1010526" required>
                <button type="submit" class="btn-track">Lacak Pesanan</button>
            </div>
        </form>
    </div>
</div>

<!-- Tombol Konsultasi -->
<a href="https://wa.me/628123456789" class="btn-wa-blue">
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" width="25" class="me-2" alt="WA">
    KONSULTASI GRATIS
</a>

@endsection
</x-layout>