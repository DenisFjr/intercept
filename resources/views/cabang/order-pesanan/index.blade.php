@extends('layouts.app') @section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white d-flex align-items-center justify-content-between">
                    <h3 class="card-title mb-0"><i class="fas fa-list-alt mr-2"></i> Daftar Antrean Order Jersey</h3>
                    <button class="btn btn-success btn-sm ml-auto" data-toggle="modal" data-target="#modalTambahOrder">
                        <i class="fas fa-plus-circle"></i> Tambah Order Baru
                    </button>
                </div>
                
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-bordered text-nowrap mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Kode Pesanan</th>
                                <th>Cabang</th>
                                <th>Pemesan</th>
                                <th>QTY</th>
                                <th>Jenis Pesanan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td>{{ $order->no_pesanan }}</td>
                                <td><code>{{ $order->kode_pesanan }}</code></td>
                                <td>{{ $order->cabang }}</td>
                                <td>{{ $order->pemesan }}</td>
                                <td>{{ $order->qty }} Pcs</td>
                                <td>{{ $order->jenis_pesanan }}</td>
                                <td>
                                    <div class="btn-group">
                                        <form action="{{ route('orders.destroy', $order->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahOrder" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="{{ route('orders.store') }}" method="POST">
    @csrf 
    <div class="modal-content">
        <div class="modal-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="font-weight-bold">Nomor Pesanan</label>
                    <input type="text" name="no_pesanan" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="font-weight-bold">Kode Pesanan</label>
                    <input type="text" name="kode_pesanan" class="form-control" required>
                </div>
            </div>
            <select name="cabang" class="form-control">
                <option value="Intercept Jakarta">Intercept Jakarta</option>
                </select>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-success">Simpan ke Antrean</button>
        </div>
    </div>
</form>
    </div>
</div>
@endsection