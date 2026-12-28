@extends('layouts.app')

@section('title', 'Payment - Carbook')

@push('styles')
    <style>
      body {
        background-color: #121212 !important;
        color: #ffffff !important;
      }
      .payment-wrapper {
        padding-top: 130px;
        padding-bottom: 70px;
      }
      .payment-card {
        background-color: #1a1a1a !important;
        border: 1px solid #333 !important;
        border-radius: 12px;
      }
      .payment-card .form-control {
        background-color: #262626 !important;
        color: #ffffff !important;
        border: 1px solid #444 !important;
        height: 46px !important;
      }
      .payment-card .form-control:focus {
        border-color: #e50914 !important;
        box-shadow: none !important;
      }
      .payment-card label {
        color: #cccccc !important;
        font-size: 13px;
        font-weight: 600;
      }
      .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #2b2b2b;
        font-size: 14px;
      }
      .summary-row:last-child {
        border-bottom: none;
      }
      .info-rekening-box {
        background-color: #222222;
        border: 1px dashed #555;
        border-radius: 8px;
        padding: 15px;
        margin-top: 10px;
        font-size: 13px;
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
    <div class="container payment-wrapper">
      <div class="row justify-content-center mb-4">
        <div class="col-lg-10 text-center">
          <h2 class="font-weight-bold text-white mb-1">Selesaikan Pembayaran</h2>
          <p class="text-muted mb-0">Periksa kembali detail pesanan Anda dan unggah bukti transfer untuk konfirmasi</p>
        </div>
      </div>

      <div class="row justify-content-center">
        <!-- Ringkasan Pesanan -->
        <div class="col-lg-5 mb-4">
          <div class="p-4 payment-card shadow-sm h-100">
            <h5 class="font-weight-bold text-white mb-3 pb-2" style="border-bottom: 1px solid #333;">
              Ringkasan Penyewaan
            </h5>

            <div class="d-flex align-items-center mb-4" style="gap: 15px;">
              <img src="{{ asset('images/car-1.jpg') }}" alt="Mobil" width="100" height="70" style="object-fit: cover;" class="rounded border border-secondary">
              <div>
                <small class="text-danger font-weight-bold text-uppercase">Mercedes-Benz</small>
                <h5 class="font-weight-bold text-white mb-0">Mercedes SLK Roadster</h5>
              </div>
            </div>

            <div class="summary-row">
              <span class="text-muted">Nama Pemesan</span>
              <span class="text-white font-weight-bold">{{ request('nama_pemesan', 'Pelanggan') }}</span>
            </div>
            <div class="summary-row">
              <span class="text-muted">No. WhatsApp / HP</span>
              <span class="text-white font-weight-bold">{{ request('no_hp', '-') }}</span>
            </div>
            <div class="summary-row">
              <span class="text-muted">Tanggal Mulai Sewa</span>
              <span class="text-white font-weight-bold">{{ request('tanggal_mulai', date('Y-m-d')) }}</span>
            </div>
            <div class="summary-row">
              <span class="text-muted">Paket & Durasi</span>
              <span class="text-white font-weight-bold">{{ request('paket_sewa', '1 Hari (Lepas Kunci)') }}</span>
            </div>
            <div class="summary-row mt-2 pt-3" style="border-top: 1px solid #444;">
              <span class="font-weight-bold text-white" style="font-size: 16px;">Total Pembayaran</span>
              <span class="font-weight-bold" style="font-size: 20px; color: #ffcc00;">
                Rp {{ number_format((int) request('total_harga', 7500000), 0, ',', '.') }}
              </span>
            </div>
          </div>
        </div>

        <!-- Form Pembayaran -->
        <div class="col-lg-5 mb-4">
          <div class="p-4 payment-card shadow-sm h-100">
            <h5 class="font-weight-bold text-white mb-3 pb-2" style="border-bottom: 1px solid #333;">
              Metode & Konfirmasi Pembayaran
            </h5>

            <form action="{{ url('/payment/confirm') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="id_mobil" value="{{ request('id_mobil', 1) }}">
              <input type="hidden" name="nama_mobil" value="{{ request('nama_mobil', 'Mercedes SLK Roadster') }}">
              <input type="hidden" name="paket_sewa" value="{{ request('paket_sewa', '1 Hari (Lepas Kunci)') }}">
              <input type="hidden" name="tanggal_mulai" value="{{ request('tanggal_mulai', date('Y-m-d')) }}">
              <input type="hidden" name="nama_pemesan" value="{{ request('nama_pemesan', '') }}">
              <input type="hidden" name="no_hp" value="{{ request('no_hp', '') }}">
              <input type="hidden" name="total_harga" value="{{ request('total_harga', 7500000) }}">

              <div class="form-group">
                <label for="metodePembayaran">Pilih Metode Pembayaran</label>
                <select name="metode_pembayaran" id="metodePembayaran" class="form-control" required>
                  <option value="BCA">Transfer Bank BCA</option>
                  <option value="Mandiri">Transfer Bank Mandiri</option>
                  <option value="QRIS">QRIS (Semua E-Wallet & M-Banking)</option>
                  <option value="Dana">E-Wallet DANA / GoPay / OVO</option>
                </select>
                <div class="info-rekening-box" id="infoRekening">
                  <div class="font-weight-bold text-white mb-1">Bank BCA - 8820 1928 3746</div>
                  <div class="text-muted">a.n. PT CarBook Rental Indonesia</div>
                </div>
              </div>

              <div class="form-group">
                <label for="buktiTransfer">Upload Bukti Pembayaran (JPG/PNG)</label>
                <input type="file" name="bukti_transfer" id="buktiTransfer" class="form-control-file text-white" accept=".jpg,.jpeg,.png" required>
                <small class="text-muted d-block mt-1">Maksimal ukuran file 2MB.</small>
              </div>

              <div class="mt-4 d-flex flex-column" style="gap: 10px;">
                <button type="submit" class="btn btn-primary btn-block py-3 font-weight-bold">
                  Konfirmasi Pembayaran
                </button>
                <a href="{{ url('/car') }}" class="btn btn-batal-dark btn-block py-2">
                  Batal & Kembali ke Katalog
                </a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
@endsection

@push('scripts')
    <script>
      $(document).ready(function() {
        $('#metodePembayaran').on('change', function() {
          var metode = $(this).val();
          var html = '';
          if (metode === 'BCA') {
            html = '<div class="font-weight-bold text-white mb-1">Bank BCA - 8820 1928 3746</div><div class="text-muted">a.n. PT CarBook Rental Indonesia</div>';
          } else if (metode === 'Mandiri') {
            html = '<div class="font-weight-bold text-white mb-1">Bank Mandiri - 1370 0098 7654 3</div><div class="text-muted">a.n. PT CarBook Rental Indonesia</div>';
          } else if (metode === 'QRIS') {
            html = '<div class="font-weight-bold text-white mb-1">Scan QRIS CarBook</div><div class="text-muted">Mendukung BCA Mobile, Livin, DANA, OVO, GoPay, & ShopeePay</div>';
          } else {
            html = '<div class="font-weight-bold text-white mb-1">DANA / GoPay / OVO - 0812 3456 7890</div><div class="text-muted">a.n. PT CarBook Rental Indonesia</div>';
          }
          $('#infoRekening').html(html);
        });
      });
    </script>
@endpush