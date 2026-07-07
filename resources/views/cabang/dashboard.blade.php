@extends('cabang.layout')

@section('header', 'Dashboard Monitoring Antrean')

@section('main')
<div class="container-fluid">
  <div class="row">
    <!-- Statistik Sederhana -->
    <div class="col-lg-3 col-6">
      <div class="small-box bg-info">
        <div class="inner">
          <h3>15</h3>
          <p>Pesanan Baru</p>
        </div>
        <div class="icon"><i class="fas fa-shopping-cart"></i></div>
      </div>
    </div>
    <div class="col-lg-3 col-6">
      <div class="small-box bg-warning">
        <div class="inner">
          <h3>8</h3>
          <p>Dalam Produksi</p>
        </div>
        <div class="icon"><i class="fas fa-tshirt"></i></div>
      </div>
    </div>
  </div>

  <!-- Tabel Antrean -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Antrean Produksi Jersey</h3>
    </div>
    <div class="card-body">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>QTY</th>
            <th>Jenis Pesanan</th>
            <th>Status Produksi</th>
          </tr>
        </thead>
        <tbody>
          <!-- Data ini nantinya diambil dari database lewat Controller -->
          <tr>
            <td>1</td>
            <td>Nabila</td>
            <td>15</td>
            <td>Fullprint</td>
            <td><span class="badge badge-warning">Proses</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection