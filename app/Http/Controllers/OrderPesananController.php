<?php

namespace App\Http\Controllers;

use App\Models\OrderPesanan;
use Illuminate\Http\Request;

class OrderPesananController extends Controller
{
   public function index()
{
    // 1. Ambil data dari model
    $orders = \App\Models\OrderPesanan::all(); 

    // 2. Kirim data ke view 'admin.order.index'
    return view('admin.order.index', compact('orders')); 
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_pesanan'    => 'required',
            'kode_pesanan'  => 'required',
            'cabang'        => 'required',
            'pemesan'       => 'required',
            'qty'           => 'required|integer',
            'jenis_pesanan' => 'required',
        ]);

        OrderPesanan::create($validated);
        return redirect()->back()->with('success', 'Order berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $order = OrderPesanan::findOrFail($id);
        $order->delete();
        return redirect()->back()->with('success', 'Order berhasil dihapus!');
    }
    public function updateStatus(Request $request, $id)
{
    $order = OrderPesanan::findOrFail($id);
    $order->status = $request->status;
    $order->save();

    return redirect()->back()->with('success', 'Status produksi berhasil diperbarui!');
}
}