@extends('admin.layout') @section('main')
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
        <th>Status Produksi</th> <th>Aksi (CRUD)</th>     </tr>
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
            @if($order->status == 'Design')
                <span class="badge badge-secondary"><i class="fas fa-palette"></i> Design</span>
            @elseif($order->status == 'Printing')
                <span class="badge badge-info"><i class="fas fa-print"></i> Printing</span>
            @else
                <span class="badge badge-success"><i class="fas fa-check"></i> Selesai</span>
            @endif
        </td>

        <td>
            <div class="btn-group">
                <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalUbahStatus{{ $order->id }}">
    <i class="fas fa-sync"></i> Status
</button>
                <button class="btn btn-sm btn-info"><i class="fas fa-eye"></i></button>
                <button class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></button>
                <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">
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
                    <label>No. Pesanan</label>
                    <input type="text" name="no_pesanan" class="form-control" required placeholder="Contoh: 004">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Kode Pesanan</label>
                    <input type="text" name="kode_pesanan" class="form-control" required placeholder="Contoh: P1234567">
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label>cabang</label>
                    <select name="cabang" class="form-control">
                        <option value="Kuningan">Kuningan</option>
                        <option value="Sumber">Sumber</option>
                        <option value="Ciledug">Ciledug</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Nama Pemesan</label>
                    <input type="text" name="pemesan" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Quantity</label>
                    <input type="number" name="qty" class="form-control" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label>Jenis Pesanan</label>
                    <select name="jenis_pesanan" class="form-control">
                        <option value="Stelan Printing">Stelan Printing</option>
                        <option value="Atasan Printing">Atasan Printing</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-success">Simpan ke Antrean</button>
        </div>
    </div>
</form>
    </div>
</div>
@foreach($orders as $order)
<div class="modal fade" id="modalUbahStatus" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title text-white">Ubah Status Produksi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Pilih Status Baru</label>
                        <select class="form-control" name="status_produksi" required>
                            <option value="Design" {{ $order->status == 'Design' ? 'selected' : '' }}>Design</option>
                            <option value="Printing" {{ $order->status == 'Printing' ? 'selected' : '' }}>Printing</option>
                            <option value="Jahit" {{ $order->status == 'Jahit' ? 'selected' : '' }}>Jahit</option>
                            <option value="Finishing" {{ $order->status == 'Finishing' ? 'selected' : '' }}>Finishing</option>
                            <option value="Selesai" {{ $order->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection