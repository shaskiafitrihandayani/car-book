@extends('layouts.app')

@section('title', 'Update Mobil - Carbook')

@push('styles')
    <style>
      body {
        background-color: #121212 !important;
        color: #ffffff !important;
      }
      .update-wrapper {
        padding-top: 130px;
        padding-bottom: 70px;
      }
      .update-card {
        background-color: #1a1a1a !important;
        border: 1px solid #333 !important;
        border-radius: 12px;
      }
      .update-card .form-control {
        background-color: #262626 !important;
        color: #ffffff !important;
        border: 1px solid #444 !important;
        height: 46px !important;
      }
      .update-card .form-control:focus {
        border-color: #e50914 !important;
        box-shadow: none !important;
      }
      .update-card label {
        color: #cccccc !important;
        font-size: 13px;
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
    <div class="container update-wrapper">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="p-4 p-md-5 update-card shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3" style="border-bottom: 1px solid #333;">
              <div>
                <h3 class="font-weight-bold text-white mb-1">Update Data Mobil</h3>
                <p class="text-muted mb-0" style="font-size: 13px;">Ubah informasi armada kendaraan CarBook di bawah ini</p>
              </div>
              <a href="{{ url('/admin') }}" class="btn btn-batal-dark btn-sm px-3 py-2">← Kembali</a>
            </div>

            <form action="{{ url('/admin/mobil/1') }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PUT')

              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="nama_mobil">Nama Mobil</label>
                  <input type="text" id="nama_mobil" name="nama_mobil" class="form-control" value="Mercedes SLK Roadster" required>
                </div>
                <div class="form-group col-md-6">
                  <label for="merk">Merek / Pabrikan</label>
                  <input type="text" id="merk" name="merk" class="form-control" value="Mercedes-Benz" required>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-md-4">
                  <label for="harga_jam">Tarif Per Jam (Rp)</label>
                  <input type="number" id="harga_jam" name="harga_jam" class="form-control" value="750000" required>
                </div>
                <div class="form-group col-md-4">
                  <label for="harga_hari">Tarif Per Hari (Rp)</label>
                  <input type="number" id="harga_hari" name="harga_hari" class="form-control" value="7500000" required>
                </div>
                <div class="form-group col-md-4">
                  <label for="harga_minggu">Tarif Per Minggu (Rp)</label>
                  <input type="number" id="harga_minggu" name="harga_minggu" class="form-control" value="45000000" required>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-md-4">
                  <label for="tahun">Tahun Produksi</label>
                  <input type="number" id="tahun" name="tahun" class="form-control" value="2022" required>
                </div>
                <div class="form-group col-md-4">
                  <label for="transmisi">Transmisi</label>
                  <select id="transmisi" name="transmisi" class="form-control">
                    <option value="Automatic" selected>Automatic</option>
                    <option value="Manual">Manual</option>
                  </select>
                </div>
                <div class="form-group col-md-4">
                  <label for="status">Status Unit</label>
                  <select id="status" name="status" class="form-control">
                    <option value="Tersedia" selected>Tersedia</option>
                    <option value="Disewa">Disewa</option>
                  </select>
                </div>
              </div>

              <div class="form-group mt-2">
                <label class="d-block">Foto Mobil Saat Ini</label>
                <img src="{{ asset('images/car-1.jpg') }}" alt="Preview Mobil" width="180" height="115" style="object-fit: cover;" class="rounded border border-secondary mb-3 d-block">
                <label for="gambar">Ganti Foto Mobil (Opsional)</label>
                <input type="file" id="gambar" name="gambar" class="form-control-file text-white" accept=".jpg,.jpeg,.png">
                <small class="text-muted d-block mt-1">Biarkan kosong jika tidak ingin mengganti foto.</small>
              </div>

              <div class="mt-4 d-flex flex-column flex-sm-row" style="gap: 10px;">
                <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold">
                  Simpan Perubahan
                </button>
                <a href="{{ url('/admin') }}" class="btn btn-batal-dark px-4 py-2">
                  Batal
                </a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
@endsection