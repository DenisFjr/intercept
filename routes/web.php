<?php
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderPesananController;

// Halaman Depan (Landing Page)
Route::get('/', function () {
    return view('home');
});

// Grup Route Admin
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
});

Route::get('/custom-jersey', function () {
    $products = [
        [
            'slug' => 'jerseyprint',
            'name' => 'JERSEYPRINT',
            'price' => 'Rp. 100.000',
            'note' => null
        ],
        [
            'slug' => 'frontprint',
            'name' => 'FRONTPRINT',
            'price' => 'Rp. 105.000',
            'note' => null
        ],
        [
            'slug' => 'bodyprint',
            'name' => 'BODYPRINT',
            'price' => 'Rp. 115.000',
            'note' => null
        ],
        [
            'slug' => 'halfprint',
            'name' => 'HALFPRINT',
            'price' => 'Rp. 125.000',
            'note' => null
        ],
        [
            'slug' => 'fullprint',
            'name' => 'FULLPRINT',
            'price' => 'Rp. 100.000',
            'note' => null
        ],
        [
            'slug' => 'custom-jacket',
            'name' => 'CUSTOM JACKET',
            'price' => 'Rp. 120.000 - 170.000',
            'note' => 'Nb : Min. order 12pcs'
        ],
        [
            'slug' => 'jersey-basket',
            'name' => 'Custom Jersey Basket',
            'price' => 'Rp. 100.000',
            'note' => 'Start From'
        ],
    ];

    return view('custom-jersey', compact('products'));
});

Route::get('/product/{slug}', function ($slug) {
    // Simulasi data dari database
    $all_products = [
        'jerseyprint' => [
            'name' => 'JERSEYPRINT',
            'price' => 'Rp. 100.000',
            'description' => 'Jersey dengan teknik printing sublimasi kualitas tinggi, warna tajam dan tidak luntur.',
            'specs' => 'Material: Dryfit Milano/Pique. Size: S, M, L, XL, XXL.'
        ],
        'custom-jacket' => [
            'name' => 'CUSTOM JACKET',
            'price' => 'Rp. 120.000 - 170.000',
            'description' => 'Jaket custom untuk komunitas atau tim dengan bahan premium.',
            'specs' => 'Material: Lotto/Taslan. Minimal order 12pcs.'
        ],
    ];

    $product = $all_products[$slug] ?? abort(404);

    return view('product-detail', compact('product'));
});

Route::get('/katalog', function () {
    $categories = [
        // Update link ke path yang kita buat di bawah
        ['name' => 'Font Nameset', 'link' => '/katalog/font-nameset'], 
        ['name' => 'Pilihan Kerah', 'link' => '/katalog/pilihan-kerah'],
        ['name' => 'Pilihan Bahan', 'link' => 'katalog/pilihan-bahan'],
    ];

    $references = ['ref1', 'ref2', 'ref3', 'ref4', 'ref5', 'ref6', 'ref7', 'ref8'];

    return view('katalog', compact('categories', 'references'));
});

// Route baru untuk halaman Pilihan Font
Route::get('/katalog/font-nameset', function () {
    // Simulasi data pilihan font
    $fonts = ['font1', 'font2', 'font3', 'font4', 'font5', 'font6'];
    return view('font-nameset', compact('fonts'));
});

Route::get('/katalog/pilihan-kerah', function () {
    $collars = ['kerah1', 'kerah2', 'kerah3', 'kerah4', 'kerah5', 'kerah6'];
    return view('pilihan-kerah', compact('collars'));
});

Route::get('/katalog/pilihan-bahan', function () {
    $materials = [
        [
            'name' => 'UV Milano',
            'desc' => 'Bahan yang ringan membuat texture nya menjadi sangat lembut dan juga termasuk bahan yang mudah menyerap keringat.'
        ],
        [
            'name' => 'Embos',
            'desc' => 'Bahan yang ringan membuat texture nya menjadi sangat lembut dan juga termasuk bahan yang mudah menyerap keringat.'
        ],
        [
            'name' => 'Benzema',
            'desc' => 'Bahan yang ringan membuat texture nya menjadi sangat lembut dan juga termasuk bahan yang mudah menyerap keringat.'
        ],
        [
            'name' => 'UV Brazil',
            'desc' => 'Bahan yang ringan membuat texture nya menjadi sangat lembut dan juga termasuk bahan yang mudah menyerap keringat.'
        ],
    ];
    return view('pilihan-bahan', compact('materials'));
});

Route::get('/lacak', function () {
    return view('lacak');
});

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

Route::resource('/admin/anggota', UserController::class);

Route::get('/admin/anggota', function () {
    // Ubah data array biasa menjadi koleksi objek
    $users = collect([
        (object) ['nama' => 'Budi', 'username' => 'budi123', 'role' => 'Super Admin', 'status' => 'Aktif'],
        (object) ['nama' => 'Ani', 'username' => 'ani456', 'role' => 'admin_toko', 'status' => 'Non-Aktif'],
    ]);

    return view('admin.anggota.index', compact('users'));
});

// Jika Anda menggunakan Resource Route
Route::get('/admin/order', [App\Http\Controllers\OrderPesananController::class, 'index'])->name('orders.index');

Route::get('/cabang/dashboard', function () {
    return view('cabang.dashboard');
});

Route::patch('admin/order/{id}/update-status', [App\Http\Controllers\OrderPesananController::class, 'updateStatus'])->name('orders.updateStatus');
Route::resource('orders', OrderPesananController::class);