@extends('layouts.app')

@section('title', 'Dashboard Admin - Carbook')

@push('styles')
    <style>
      body {
        background-color: #121212 !important;
        color: #ffffff !important;
      }
      .admin-wrapper {
        padding-top: 130px;
        padding-bottom: 70px;
      }
      .admin-card {
        background-color: #1a1a1a !important;
        border: 1px solid #333 !important;
        border-radius: 12px;
      }
      .admin-table th {
        background-color: #222222 !important;
        color: #ffffff !important;
        border-color: #333 !important;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 13px 10px !important;
      }
      .admin-table td {
        border-color: #2c2c2c !important;
        color: #e0e0e0 !important;
        padding: 13px 10px !important;
        vertical-align: middle !important;
        font-size: 13px;
      }
      .stat-card {
        background-color: #1a1a1a;
        border: 1px solid #333;
        border-radius: 12px;
        padding: 20px;
      }
      .badge-tersedia {
        background-color: rgba(1, 210, 142, 0.15);
        color: #01d28e;
        border: 1px solid #01d28e;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
      }
      .badge-disewa {
        background-color: rgba(255, 204, 0, 0.15);
        color: #ffcc00;
        border: 1px solid #ffcc00;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
      }
      .btn-batal-dark {
        background-color: #3a3a3a !important;
        color: #ffffff !important;
        border: 1px solid #555 !important;
      }
      .btn-batal-dark:hover {
        background-color: #505050 !important;
      }
    </style>
@endpush

@section('content')
    <div class="container admin-wrapper">
      <!-- Header -->
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div class="mb-2 mb-md-0">
          <h2 class="font-weight-bold text-white mb-1">Dashboard Admin CarBook</h2>
          <p class="text-muted mb-0">Kelola armada mobil dan konfirmasi transaksi penyewaan pelanggan</p>
        </div>
        <div class="d-flex" style="gap: 10px;">
          <button type="button" class="btn btn-primary font-weight-bold" data-toggle="modal" data-target="#modalTambahMobil">
            + Tambah Mobil
          </button>
          <a href="{{ url('/') }}" class="btn btn-batal-dark">Logout</a>
        </div>
      </div>

      <!-- Ringkasan Statistik -->
      <div class="row mb-4">
        <div class="col-md-4 mb-3 mb-md-0">
          <div class="stat-card">
            <small class="text-muted text-uppercase">Total Armada</small>
            <h3 class="font-weight-bold text-white mb-0 mt-1">3 Unit</h3>
          </div>
        </div>
        <div class="col-md-4 mb-3 mb-md-0">
          <div class="stat-card">
            <small class="text-muted text-uppercase">Transaksi Aktif</small>
            <h3 class="font-weight-bold mb-0 mt-1" style="color: #01d28e;">1 Pesanan</h3>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card">
            <small class="text-muted text-uppercase">Estimasi Pendapatan</small>
            <h3 class="font-weight-bold mb-0 mt-1" style="color: #ffcc00;">Rp 7.500.000</h3>
          </div>
        </div>
      </div>

      <!-- Tabel Daftar Armada Mobil -->
      <div class="p-4 admin-card shadow-sm mb-4">
        <h4 class="font-weight-bold text-white mb-3 pb-2" style="border-bottom: 1px solid #333;">
          Daftar Armada Mobil
        </h4>
        <div class="table-responsive">
          <table class="table table-bordered text-center mb-0 admin-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Mobil</th>
                <th>Merek</th>
                <th>Harga / Hari</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td><img src="{{ asset('images/car-1.jpg') }}" width="75" height="50" style="object-fit: cover;" class="rounded border border-secondary"></td>
                <td class="text-left font-weight-bold text-white">Mercedes SLK Roadster</td>
                <td>Mercedes-Benz</td>
                <td style="color: #ffcc00;" class="font-weight-bold">Rp 7.500.000</td>
                <td><span class="badge-tersedia">Tersedia</span></td>
                <td>
                  <div class="d-flex justify-content-center" style="gap: 6px;">
                    <a href="{{ url('/update-mobil') }}" class="btn btn-sm btn-warning font-weight-bold">Edit</a>
                    <form action="{{ url('/admin/mobil/1') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mobil ini?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger font-weight-bold">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
              <tr>
                <td>2</td>
                <td><img src="{{ asset('images/car-2.jpg') }}" width="75" height="50" style="object-fit: cover;" class="rounded border border-secondary"></td>
                <td class="text-left font-weight-bold text-white">Range Rover Sport SUV</td>
                <td>Land Rover</td>
                <td style="color: #ffcc00;" class="font-weight-bold">Rp 10.500.000</td>
                <td><span class="badge-tersedia">Tersedia</span></td>
                <td>
                  <div class="d-flex justify-content-center" style="gap: 6px;">
                    <a href="{{ url('/update-mobil') }}" class="btn btn-sm btn-warning font-weight-bold">Edit</a>
                    <form action="{{ url('/admin/mobil/2') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mobil ini?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger font-weight-bold">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
              <tr>
                <td>3</td>
                <td><img src="{{ asset('images/car-3.jpg') }}" width="75" height="50" style="object-fit: cover;" class="rounded border border-secondary"></td>
                <td class="text-left font-weight-bold text-white">McLaren 720S Supercar</td>
                <td>McLaren</td>
                <td style="color: #ffcc00;" class="font-weight-bold">Rp 22.500.000</td>
                <td><span class="badge-disewa">Disewa</span></td>
                <td>
                  <div class="d-flex justify-content-center" style="gap: 6px;">
                    <a href="{{ url('/update-mobil') }}" class="btn btn-sm btn-warning font-weight-bold">Edit</a>
                    <form action="{{ url('/admin/mobil/3') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mobil ini?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger font-weight-bold">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Tabel Daftar Transaksi Penyewaan -->
      <div class="p-4 admin-card shadow-sm">
        <h4 class="font-weight-bold text-white mb-3 pb-2" style="border-bottom: 1px solid #333;">
          Daftar Transaksi Penyewaan
        </h4>
        <div class="table-responsive">
          <table class="table table-bordered text-center mb-0 admin-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Pemesan</th>
                <th>Mobil</th>
                <th>Paket & Durasi</th>
                <th>Tgl Mulai</th>
                <th>Total Biaya</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td class="text-left">
                  <div class="font-weight-bold text-white">shaskia</div>
                  <small class="text-muted">081234567890</small>
                </td>
                <td class="text-left font-weight-bold text-white">Mercedes SLK Roadster</td>
                <td>1 Hari (Lepas Kunci)</td>
                <td>{{ date('Y-m-d') }}</td>
                <td style="color: #ffcc00;" class="font-weight-bold">Rp 7.500.000</td>
                <td><span class="badge-tersedia">Dikonfirmasi</span></td>
                <td>
                  <form action="{{ url('/admin/transaksi/1') }}" method="POST">
                    @csrf
                    <select name="status" class="form-control form-control-sm bg-dark text-white border-secondary" onchange="this.form.submit()">
                      <option value="Menunggu">Menunggu</option>
                      <option value="Dikonfirmasi" selected>Dikonfirmasi</option>
                      <option value="Selesai">Selesai</option>
                      <option value="Dibatalkan">Dibatalkan</option>
                    </select>
                  </form>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Modal Tambah Mobil -->
    <div class="modal fade" id="modalTambahMobil" tabindex="-1" role="dialog" aria-labelledby="modalTambahMobilLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="background-color: #1a1a1a; border: 1px solid #333;">
          <div class="modal-header" style="border-bottom: 1px solid #333;">
            <h5 class="modal-title font-weight-bold text-white" id="modalTambahMobilLabel">Tambah Armada Mobil Baru</h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="{{ url('/admin/mobil') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body text-left">
              <div class="form-group">
                <label class="font-weight-bold text-white">Nama Mobil</label>
                <input type="text" name="nama_mobil" class="form-control bg-dark text-white border-secondary" placeholder="Contoh: Porsche 911 Carrera" required>
              </div>
              <div class="form-group">
                <label class="font-weight-bold text-white">Merek</label>
                <input type="text" name="merk" class="form-control bg-dark text-white border-secondary" placeholder="Contoh: Porsche" required>
              </div>
              <div class="form-group">
                <label class="font-weight-bold text-white">Harga Sewa Per Hari (Rp)</label>
                <input type="number" name="harga" class="form-control bg-dark text-white border-secondary" placeholder="Contoh: 15000000" required>
              </div>
              <div class="form-group">
                <label class="font-weight-bold text-white">Status Unit</label>
                <select name="status" class="form-control bg-dark text-white border-secondary">
                  <option value="Tersedia">Tersedia</option>
                  <option value="Disewa">Disewa</option>
                </select>
              </div>
              <div class="form-group mb-0">
                <label class="font-weight-bold text-white">Foto Mobil</label>
                <input type="file" name="gambar" class="form-control-file text-white" accept=".jpg,.jpeg,.png" required>
              </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #333;">
              <button type="button" class="btn btn-batal-dark" data-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary font-weight-bold">Simpan Mobil</button>
            </div>
          </form>
        </div>
      </div>
    </div>
@endsection