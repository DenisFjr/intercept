<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ubah bagian ini
Schema::create('order_pesanans', function (Blueprint $table) {
    $table->id();
    $table->string('no_pesanan'); // Gunakan string agar lebih aman
    $table->string('kode_pesanan');
    $table->string('cabang');
    $table->string('pemesan');
    $table->integer('qty');
    $table->string('jenis_pesanan');
    $table->string('status_produksi')->default('Design'); // Default status
    $table->softDeletes(); // Penting karena di model Anda pakai SoftDeletes
    $table->timestamps();
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_pesanans');
    }
};
