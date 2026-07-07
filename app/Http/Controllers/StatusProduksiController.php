<?php

namespace App\Http\Controllers;

use App\Models\StatusProduksi;
use App\Models\OrderPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StatusProduksiController extends Controller
{
    // Menampilkan daftar status produksi
    public function index()
    {
        $statuses = StatusProduksi::with(['user', 'orderPesanan'])->latest()->get();
        return view('status.index', compact('statuses'));
    }

    // Menyimpan status baru
    public function store(Request $request)
    {
        $request->validate([
            'pesanan_id'  => 'required|exists:order_pesanans,id',
            'status_nama' => 'required|in:design&checkingdata,printing/sublimation,cutting,sewing/prosesmenjahit,qualitycontrol/QC,finishing&packing',
        ]);

        StatusProduksi::create([
            'user_id'     => Auth::id(), // ID User yang sedang login
            'pesanan_id'  => $request->pesanan_id,
            'status_nama' => $request->status_nama,
        ]);

        return redirect()->back()->with('success', 'Status produksi berhasil diperbarui!');
    }
}