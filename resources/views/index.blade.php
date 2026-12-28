@extends('layouts.app')

@section('title', 'Carbook - Home')

@section('content')
    <div class="hero-wrap ftco-degree-bg" style="background-image: url('{{ asset('images/bg_home.jpg') }}');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text justify-content-start align-items-center justify-content-center">
          <div class="col-lg-8 text-center">
            <div class="text w-100 mb-md-5 pb-md-5">
              <h1 class="mb-4">Cara Cepat &amp; Mudah Sewa Mobil Sport</h1>
              <p style="font-size: 18px;">Nikmati pengalaman berkendara kelas atas dengan armada mobil premium terbaik kami.</p>
              <a href="{{ url('/car') }}" class="btn btn-primary py-3 px-4 mt-3">Lihat Katalog Mobil</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section">
      <div class="container">
        <div class="row justify-content-center mb-5">
          <div class="col-md-7 text-center heading-section">
            <span class="subheading">Layanan Kami</span>
            <h2 class="mb-3">Mengapa Memilih Carbook?</h2>
          </div>
        </div>
        <div class="row">
          <div class="col-md-3">
            <div class="services services-2 w-100 text-center">
              <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-wedding-car"></span></div>
              <div class="text w-100">
                <h3 class="heading mb-2">Acara Spesial</h3>
                <p>Pilihan mobil mewah untuk pernikahan dan acara penting Anda.</p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="services services-2 w-100 text-center">
              <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-transportation"></span></div>
              <div class="text w-100">
                <h3 class="heading mb-2">Antar Jemput Kota</h3>
                <p>Layanan perjalanan antar kota dengan kenyamanan maksimal.</p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="services services-2 w-100 text-center">
              <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-car"></span></div>
              <div class="text w-100">
                <h3 class="heading mb-2">Antar Jemput Bandara</h3>
                <p>Ketepatan waktu dan kenyamanan penjemputan dari bandara.</p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="services services-2 w-100 text-center">
              <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-transportation"></span></div>
              <div class="text w-100">
                <h3 class="heading mb-2">Tour Keliling Kota</h3>
                <p>Jelajahi destinasi impian menggunakan mobil sport terbaik.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
```[cite: 28]

---

### Step 3: Update `resources/views/car.blade.php`
Bagian CSS khusus masuk ke `@push('styles')` dan JavaScript kalkulator modal masuk ke `@push('scripts')`, plus form modal sudah memakai `method="POST"` dan `@csrf`:

```html
@extends('layouts.app')

@section('title', 'Carbook - Katalog Mobil')

@push('styles')
    <style>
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
    <section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('images/bg_katalog.jpg') }}'); background-position: center; min-height: 350px;">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-start py-5">
          <div class="col-md-9 pb-5">
            <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Katalog <i class="ion-ios-arrow-forward"></i></span></p>
            <h1 class="mb-3 bread">Pilih Mobil Impian Anda</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section">
      <div class="container">
        <div class="row">
          
          <!-- Contoh Card Mobil (nanti akan di-loop dari Controller Laravel) -->
          <div class="col-md-4 mb-4">
            <div class="car-wrap rounded position-relative">
              <div style="position: absolute; top: 15px; right: 15px; z-index: 5;">
                <span class="badge badge-success px-3 py-2 shadow" style="font-size: 12px; border-radius: 20px; background-color: #01d28e;">
                  Tersedia
                </span>
              </div>

              <div class="img rounded d-flex align-items-end" style="background-image: url('{{ asset('images/car-1.jpg') }}'); height: 240px; background-size: cover; background-position: center;"></div>
              <div class="text p-4">
                <h2 class="mb-0"><a href="{{ url('/car-single') }}">Mercedes SLK Roadster</a></h2>
                <div class="d-flex mb-3">
                  <span class="cat">Mercedes-Benz</span>
                  <p class="price ml-auto">Rp 7.500.000 <span>/hari</span></p>
                </div>
                <p class="d-flex mb-0 d-block">
                  <button type="button"
                    class="btn btn-primary py-2 mr-1 btn-quick-book"
                    data-id="1"
                    data-nama="Mercedes SLK Roadster"
                    data-merk="Mercedes-Benz"
                    data-gambar="car-1.jpg"
                    data-harga="7500000">
                    Book now
                  </button>
                  <a href="{{ url('/car-single') }}" class="btn btn-secondary py-2 ml-1">Details</a>
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-4 mb-4">
            <div class="car-wrap rounded position-relative">
              <div style="position: absolute; top: 15px; right: 15px; z-index: 5;">
                <span class="badge badge-success px-3 py-2 shadow" style="font-size: 12px; border-radius: 20px; background-color: #01d28e;">
                  Tersedia
                </span>
              </div>

              <div class="img rounded d-flex align-items-end" style="background-image: url('{{ asset('images/car-2.jpg') }}'); height: 240px; background-size: cover; background-position: center;"></div>
              <div class="text p-4">
                <h2 class="mb-0"><a href="{{ url('/car-single') }}">Range Rover Sport SUV</a></h2>
                <div class="d-flex mb-3">
                  <span class="cat">Land Rover</span>
                  <p class="price ml-auto">Rp 10.500.000 <span>/hari</span></p>
                </div>
                <p class="d-flex mb-0 d-block">
                  <button type="button"
                    class="btn btn-primary py-2 mr-1 btn-quick-book"
                    data-id="2"
                    data-nama="Range Rover Sport SUV"
                    data-merk="Land Rover"
                    data-gambar="car-2.jpg"
                    data-harga="10500000">
                    Book now
                  </button>
                  <a href="{{ url('/car-single') }}" class="btn btn-secondary py-2 ml-1">Details</a>
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-4 mb-4">
            <div class="car-wrap rounded position-relative">
              <div style="position: absolute; top: 15px; right: 15px; z-index: 5;">
                <span class="badge badge-success px-3 py-2 shadow" style="font-size: 12px; border-radius: 20px; background-color: #01d28e;">
                  Tersedia
                </span>
              </div>

              <div class="img rounded d-flex align-items-end" style="background-image: url('{{ asset('images/car-3.jpg') }}'); height: 240px; background-size: cover; background-position: center;"></div>
              <div class="text p-4">
                <h2 class="mb-0"><a href="{{ url('/car-single') }}">McLaren 720S Supercar</a></h2>
                <div class="d-flex mb-3">
                  <span class="cat">McLaren</span>
                  <p class="price ml-auto">Rp 22.500.000 <span>/hari</span></p>
                </div>
                <p class="d-flex mb-0 d-block">
                  <button type="button"
                    class="btn btn-primary py-2 mr-1 btn-quick-book"
                    data-id="3"
                    data-nama="McLaren 720S Supercar"
                    data-merk="McLaren"
                    data-gambar="car-3.jpg"
                    data-harga="22500000">
                    Book now
                  </button>
                  <a href="{{ url('/car-single') }}" class="btn btn-secondary py-2 ml-1">Details</a>
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- konfirmasi penyewaan mobil -->
    <div class="modal fade" id="modalBookingKatalog" tabindex="-1" role="dialog" aria-labelledby="modalBookingKatalogLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title font-weight-bold" id="modalBookingKatalogLabel">Konfirmasi Penyewaan Mobil</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="{{ url('/payment') }}" method="POST">
            @csrf
            <div class="modal-body">
              <input type="hidden" name="id_mobil" id="quickIdMobil">
              <input type="hidden" name="merk" id="quickMerk">
              <input type="hidden" name="gambar" id="quickGambar">
              <input type="hidden" name="paket_sewa" id="quickPaketSewaHidden">
              <input type="hidden" name="total_harga" id="quickTotalHargaAngka">

              <div class="form-group text-left">
                <label class="font-weight-bold">Mobil Yang Dipilih</label>
                <input type="text" name="nama_mobil" id="quickNamaMobil" class="form-control" readonly>
              </div>

              <div class="form-row text-left">
                <div class="form-group col-md-4">
                  <label class="font-weight-bold">Jenis Paket Sewa</label>
                  <select id="quickJenisPaket" class="form-control">
                    <option value="Jam">Per Jam</option>
                    <option value="Hari">Per Hari</option>
                    <option value="Minggu">Per Minggu</option>
                  </select>
                </div>
                <div class="form-group col-md-3">
                  <label class="font-weight-bold" id="quickLabelDurasi">Jumlah Jam</label>
                  <input type="number" id="quickJumlahDurasi" class="form-control text-center font-weight-bold" value="1" min="1" max="30" required>
                </div>
                <div class="form-group col-md-5">
                  <label class="font-weight-bold">Opsi Layanan Pengemudi</label>
                  <select id="quickOpsiSopir" class="form-control">
                    <option value="Lepas Kunci">Lepas Kunci (Self-Drive) - Gratis</option>
                    <option value="Dengan Sopir">Dengan Sopir (+Rp 150.000/hari)</option>
                  </select>
                </div>
              </div>

              <div class="form-row text-left">
                <div class="form-group col-md-6">
                  <label class="font-weight-bold">Tanggal Mulai Sewa</label>
                  <input type="date" name="tanggal_mulai" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group col-md-6">
                  <label class="font-weight-bold">Total Pembayaran (<span id="quickRingkasanPaket">1 Jam</span>)</label>
                  <input type="text" id="quickTotalHargaTeks" class="form-control font-weight-bold" style="color: #ffcc00 !important;" readonly>
                </div>
              </div>

              <div class="form-row text-left">
                <div class="form-group col-md-6 mb-0">
                  <label class="font-weight-bold">Nama Lengkap Pemesan</label>
                  <input type="text" name="nama_pemesan" class="form-control" placeholder="Masukkan nama lengkap Anda" required>
                </div>
                <div class="form-group col-md-6 mb-0">
                  <label class="font-weight-bold">Nomor WhatsApp / HP</label>
                  <input type="tel" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" required>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-batal-dark" data-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary font-weight-bold">Lanjutkan ke Pembayaran</button>
            </div>
          </form>
        </div>
      </div>
    </div>
@endsection

@push('scripts')
    <script>
      $(document).ready(function() {
        var hargaPerHari   = 0;
        var hargaPerJam    = 0;
        var hargaPerMinggu = 0;

        function formatRupiah(angka) {
          return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function hitungQuickTotal() {
          var jenis  = $('#quickJenisPaket').val();
          var durasi = parseInt($('#quickJumlahDurasi').val()) || 1;
          if (durasi < 1) { durasi = 1; $('#quickJumlahDurasi').val(1); }
          var sopir  = $('#quickOpsiSopir').val();

          var tarifSatuan = hargaPerJam;
          var biayaSopir  = 0;

          if (jenis === 'Jam') {
            tarifSatuan = hargaPerJam;
            biayaSopir  = (sopir === 'Dengan Sopir') ? 150000 : 0;
          } else if (jenis === 'Hari') {
            tarifSatuan = hargaPerHari;
            biayaSopir  = (sopir === 'Dengan Sopir') ? (150000 * durasi) : 0;
          } else if (jenis === 'Minggu') {
            tarifSatuan = hargaPerMinggu;
            biayaSopir  = (sopir === 'Dengan Sopir') ? (150000 * 7 * durasi) : 0;
          }

          var total = (tarifSatuan * durasi) + biayaSopir;
          var teksPaket = durasi + ' ' + jenis + ' (' + sopir + ')';

          $('#quickLabelDurasi').text('Jumlah ' + jenis);
          $('#quickRingkasanPaket').text(teksPaket);
          $('#quickPaketSewaHidden').val(teksPaket);
          $('#quickTotalHargaAngka').val(total);
          $('#quickTotalHargaTeks').val(formatRupiah(total));
        }

        $('.btn-quick-book').on('click', function() {
          hargaPerHari   = parseInt($(this).data('harga')) || 0;
          hargaPerJam    = Math.round(hargaPerHari * 0.10);
          hargaPerMinggu = hargaPerHari * 6;

          $('#quickIdMobil').val($(this).data('id'));
          $('#quickNamaMobil').val($(this).data('nama'));
          $('#quickMerk').val($(this).data('merk'));
          $('#quickGambar').val($(this).data('gambar'));

          $('#quickJenisPaket option[value="Jam"]').text('Per Jam (' + formatRupiah(hargaPerJam) + ')');
          $('#quickJenisPaket option[value="Hari"]').text('Per Hari (' + formatRupiah(hargaPerHari) + ')');
          $('#quickJenisPaket option[value="Minggu"]').text('Per Minggu (' + formatRupiah(hargaPerMinggu) + ')');

          $('#quickJenisPaket').val('Jam');
          $('#quickJumlahDurasi').val(1);
          $('#quickOpsiSopir').val('Lepas Kunci');

          hitungQuickTotal();
          $('#modalBookingKatalog').modal('show');
        });

        $('#quickJenisPaket, #quickOpsiSopir').on('change', hitungQuickTotal);
        $('#quickJumlahDurasi').on('input change', hitungQuickTotal);
      });
    </script>
@endpush
```[cite: 26]

---

### Step 4: Update `resources/views/car-single.blade.php`
Sama seperti `car.blade.php`, CSS masuk `@push('styles')`, konten masuk `@section('content')`, dan JS kalkulator masuk `@push('scripts')`:

```html
@extends('layouts.app')

@section('title', 'Detail Mobil - Mercedes SLK Roadster')

@push('styles')
    <style>
      .spec-card {
        background-color: #1a1a1a !important;
        border: 1px solid #333 !important;
        border-radius: 10px;
      }
      .rate-card {
        background-color: #1a1a1a !important;
        border: 1px solid #333 !important;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.25s ease;
        position: relative;
      }
      .rate-card:hover {
        border-color: #777 !important;
        transform: translateY(-2px);
      }
      .rate-card.active-rate {
        border: 2px solid #e50914 !important;
        background-color: #221617 !important;
        box-shadow: 0 4px 15px rgba(229, 9, 20, 0.25) !important;
      }
      .rate-badge {
        font-size: 11px;
        padding: 3px 10px;
        border-radius: 20px;
        background-color: #2b2b2b;
        color: #aaa;
        display: inline-block;
        margin-top: 6px;
      }
      .rate-card.active-rate .rate-badge {
        background-color: #e50914;
        color: #fff;
        font-weight: 600;
      }
      .rental-config-box {
        background-color: #1a1a1a !important;
        border: 1px solid #333 !important;
        border-radius: 12px;
      }
      .rental-config-box .form-control {
        background-color: #262626 !important;
        color: #ffffff !important;
        border: 1px solid #444 !important;
        height: 46px !important;
      }
      .rental-config-box .form-control:focus {
        border-color: #e50914 !important;
        box-shadow: none !important;
      }
      .rental-config-box label {
        color: #cccccc;
        font-size: 13px;
        font-weight: 600;
      }
      .total-summary-box {
        background-color: #121212;
        border: 1px dashed #444;
        border-radius: 10px;
        padding: 18px 22px;
      }
      .spec-table {
        width: 100% !important;
        min-width: 0 !important;
        table-layout: fixed !important;
        border-collapse: collapse !important;
      }
      .spec-table td {
        min-width: 0 !important;
        border-top: none !important;
        border-bottom: 1px solid #2b2b2b !important;
        padding: 13px 10px !important;
        text-align: left !important;
        vertical-align: middle !important;
        word-wrap: break-word !important;
        overflow-wrap: break-word !important;
        white-space: normal !important;
      }
      .spec-table tr:last-child td {
        border-bottom: none !important;
      }
      .spec-table td.spec-label {
        color: #999999 !important;
        width: 45% !important;
        font-weight: 500 !important;
        font-size: 14px !important;
      }
      .spec-table td.spec-value {
        color: #ffffff !important;
        width: 55% !important;
        font-weight: 600 !important;
        font-size: 14px !important;
        text-align: right !important;
      }
      .feature-list {
        list-style: none;
        padding-left: 0;
        margin-bottom: 0;
      }
      .feature-list li {
        padding: 9px 0;
        color: #e0e0e0;
        border-bottom: 1px solid #262626;
        display: flex;
        align-items: center;
        font-size: 14px;
      }
      .feature-list li:last-child {
        border-bottom: none;
      }
      .feature-check {
        color: #01d28e;
        font-weight: bold;
        margin-right: 10px;
        font-size: 16px;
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
    <section class="ftco-section ftco-car-details pt-5">
      <div class="container mt-4">
        <div class="row justify-content-center">
          <div class="col-md-12">
            <div class="car-details">
              <div class="img rounded" style="background-image: url('{{ asset('images/car-1.jpg') }}'); height: 420px; background-size: cover; background-position: center;"></div>
              <div class="text text-center mt-4">
                <span class="subheading" style="color: #e50914 !important; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Mercedes-Benz</span>
                <h2 class="text-white font-weight-bold">Mercedes SLK Roadster</h2>
                <div class="mt-2">
                  <span class="badge badge-success px-3 py-2" style="font-size: 13px; border-radius: 20px; background-color: #01d28e;">
                    Unit Tersedia
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row my-4">
          <div class="col-md-4 text-center mb-3 mb-md-0">
            <div class="p-4 rounded shadow-sm rate-card" data-paket="jam">
              <h5 class="text-muted mb-2">Sewa Per Jam</h5>
              <h3 class="font-weight-bold mb-1" style="color: #e50914;">Rp 750.000 <span style="font-size: 14px; color: #888;">/ Jam</span></h3>
              <span class="rate-badge">Klik untuk pilih paket Jam</span>
            </div>
          </div>
          <div class="col-md-4 text-center mb-3 mb-md-0">
            <div class="p-4 rounded shadow-sm rate-card active-rate" data-paket="hari">
              <h5 class="text-muted mb-2">Sewa Per Hari</h5>
              <h3 class="font-weight-bold mb-1" style="color: #e50914;">Rp 7.500.000 <span style="font-size: 14px; color: #888;">/ Hari</span></h3>
              <span class="rate-badge">Paket Terpilih (Harian)</span>
            </div>
          </div>
          <div class="col-md-4 text-center">
            <div class="p-4 rounded shadow-sm rate-card" data-paket="minggu">
              <h5 class="text-muted mb-2">Sewa Per Minggu</h5>
              <h3 class="font-weight-bold mb-1" style="color: #e50914;">Rp 45.000.000 <span style="font-size: 14px; color: #888;">/ Minggu</span></h3>
              <span class="rate-badge">Klik untuk pilih paket Minggu</span>
            </div>
          </div>
        </div>

        <div class="row my-4">
          <div class="col-md-12">
            <div class="p-4 rental-config-box shadow-sm">
              <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px solid #333;">
                <h4 class="font-weight-bold text-white mb-0">Atur Detail & Durasi Penyewaan</h4>
                <span class="text-muted" style="font-size: 13px;">Sesuaikan durasi untuk menghitung total biaya otomatis</span>
              </div>

              <div class="row align-items-end">
                <div class="col-md-3 mb-3 mb-md-0">
                  <label for="selectPaket">Jenis Paket Sewa</label>
                  <select id="selectPaket" class="form-control">
                    <option value="jam">Per Jam (Rp 750.000 / jam)</option>
                    <option value="hari" selected>Per Hari (Rp 7.500.000 / hari)</option>
                    <option value="minggu">Per Minggu (Rp 45.000.000 / minggu)</option>
                  </select>
                </div>

                <div class="col-md-2 mb-3 mb-md-0">
                  <label for="inputDurasi" id="labelDurasi">Jumlah Hari</label>
                  <input type="number" id="inputDurasi" class="form-control text-center font-weight-bold" min="1" max="60" value="1">
                </div>

                <div class="col-md-4 mb-3 mb-md-0">
                  <label for="selectLayanan">Opsi Layanan Pengemudi</label>
                  <select id="selectLayanan" class="form-control">
                    <option value="0" selected>Lepas Kunci (Self-Drive) - Gratis</option>
                    <option value="150000">Dengan Sopir (+ Rp 150.000 /hari)</option>
                  </select>
                </div>

                <div class="col-md-3">
                  <label for="inputTanggalMulai">Tanggal Mulai Sewa</label>
                  <input type="date" id="inputTanggalMulai" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
              </div>

              <div class="total-summary-box mt-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                <div class="mb-3 mb-md-0">
                  <div class="text-muted" style="font-size: 13px;">Rincian Pilihan Sewa Anda:</div>
                  <div class="text-white font-weight-bold" id="textRincianSewa" style="font-size: 15px;">
                    1 Hari (Lepas Kunci)
                  </div>
                  <div class="text-muted mt-1" id="textRincianTambahan" style="font-size: 12px;">
                    Tarif dasar: Rp 7.500.000 x 1 Hari
                  </div>
                </div>

                <div class="text-md-right d-flex flex-column flex-sm-row align-items-sm-center" style="gap: 15px;">
                  <div>
                    <span class="d-block text-muted" style="font-size: 12px;">Total Biaya Sewa</span>
                    <span class="font-weight-bold" id="textTotalHarga" style="font-size: 26px; color: #ffcc00;">
                      Rp 7.500.000
                    </span>
                  </div>
                  <button type="button" class="btn btn-primary py-3 px-4 font-weight-bold btn-book-now">
                    Sewa Sekarang
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row my-4">
          <div class="col-md-3 d-flex align-self-stretch mb-3 mb-md-0">
            <div class="media block-6 services p-3 rounded shadow-sm w-100 spec-card">
              <div class="media-body py-md-3">
                <div class="d-flex align-items-center">
                  <div class="icon d-flex align-items-center justify-content-center" style="background-color: #ffcc00 !important; color: #000 !important; min-width: 55px; height: 55px; border-radius: 50%;"><span class="flaticon-dashboard"></span></div>
                  <div class="text pl-3">
                    <h3 class="heading mb-0 text-white" style="font-size: 15px;">Jarak Tempuh<span class="d-block text-muted mt-1" style="font-size: 13px;">10.500 KM</span></h3>
                  </div>
                </div>
              </div>
            </div>      
          </div>
          <div class="col-md-3 d-flex align-self-stretch mb-3 mb-md-0">
            <div class="media block-6 services p-3 rounded shadow-sm w-100 spec-card">
              <div class="media-body py-md-3">
                <div class="d-flex align-items-center">
                  <div class="icon d-flex align-items-center justify-content-center" style="background-color: #ffcc00 !important; color: #000 !important; min-width: 55px; height: 55px; border-radius: 50%;"><span class="flaticon-pistons"></span></div>
                  <div class="text pl-3">
                    <h3 class="heading mb-0 text-white" style="font-size: 15px;">Transmisi<span class="d-block text-muted mt-1" style="font-size: 13px;">Automatic 7-Speed AMG</span></h3>
                  </div>
                </div>
              </div>
            </div>      
          </div>
          <div class="col-md-3 d-flex align-self-stretch mb-3 mb-md-0">
            <div class="media block-6 services p-3 rounded shadow-sm w-100 spec-card">
              <div class="media-body py-md-3">
                <div class="d-flex align-items-center">
                  <div class="icon d-flex align-items-center justify-content-center" style="background-color: #ffcc00 !important; color: #000 !important; min-width: 55px; height: 55px; border-radius: 50%;"><span class="flaticon-car-seat"></span></div>
                  <div class="text pl-3">
                    <h3 class="heading mb-0 text-white" style="font-size: 15px;">Kapasitas<span class="d-block text-muted mt-1" style="font-size: 13px;">2 Kursi</span></h3>
                  </div>
                </div>
              </div>
            </div>      
          </div>
          <div class="col-md-3 d-flex align-self-stretch">
            <div class="media block-6 services p-3 rounded shadow-sm w-100 spec-card">
              <div class="media-body py-md-3">
                <div class="d-flex align-items-center">
                  <div class="icon d-flex align-items-center justify-content-center" style="background-color: #ffcc00 !important; color: #000 !important; min-width: 55px; height: 55px; border-radius: 50%;"><span class="flaticon-diesel"></span></div>
                  <div class="text pl-3">
                    <h3 class="heading mb-0 text-white" style="font-size: 15px;">Bahan Bakar<span class="d-block text-muted mt-1" style="font-size: 13px;">Pertamax Turbo (RON 98)</span></h3>
                  </div>
                </div>
              </div>
            </div>      
          </div>
        </div>

        <div class="row my-4">
          <div class="col-md-6 mb-4 mb-md-0">
            <div class="p-4 spec-card h-100">
              <h4 class="font-weight-bold text-white mb-3 pb-3" style="border-bottom: 1px solid #333;">
                Spesifikasi Teknis Lengkap
              </h4>
              <table class="table spec-table mb-0">
                <tbody>
                  <tr><td class="spec-label">Merek / Pabrikan</td><td class="spec-value">Mercedes-Benz</td></tr>
                  <tr><td class="spec-label">Model Kendaraan</td><td class="spec-value">Mercedes SLK Roadster</td></tr>
                  <tr><td class="spec-label">Tahun Produksi</td><td class="spec-value">2022</td></tr>
                  <tr><td class="spec-label">Kapasitas Mesin</td><td class="spec-value">4.000 cc V8 Biturbo AMG</td></tr>
                  <tr><td class="spec-label">Tenaga Maksimal</td><td class="spec-value">577 HP @ 6.250 rpm</td></tr>
                  <tr><td class="spec-label">Sistem Transmisi</td><td class="spec-value">Automatic 7-Speed AMG</td></tr>
                  <tr><td class="spec-label">Kapasitas Penumpang</td><td class="spec-value">2 Kursi</td></tr>
                  <tr><td class="spec-label">Jenis Bahan Bakar</td><td class="spec-value">Pertamax Turbo (RON 98)</td></tr>
                  <tr><td class="spec-label">Warna Eksterior</td><td class="spec-value">Obsidian Black</td></tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="col-md-6">
            <div class="p-4 spec-card h-100 d-flex flex-column justify-content-between">
              <div>
                <h4 class="font-weight-bold text-white mb-3 pb-3" style="border-bottom: 1px solid #333;">
                  Deskripsi & Kelengkapan
                </h4>
                <p class="text-muted mb-4" style="font-size: 14px; line-height: 1.7;">
                  Unit Mercedes SLK Roadster (Mercedes-Benz) tahun 2022 dibekali mesin 4.000 cc V8 Biturbo AMG bertenaga 577 HP @ 6.250 rpm. Kondisi unit sangat terawat, servis rutin bengkel resmi, dan siap memberikan pengalaman berkendara terbaik.
                </p>

                <h5 class="font-weight-bold text-white mb-2" style="font-size: 16px;">Fitur & Fasilitas Termasuk:</h5>
                <ul class="feature-list">
                  <li><span class="feature-check">✓</span> AC Dual-Zone Climate Control</li>
                  <li><span class="feature-check">✓</span> Sistem Audio Premium & Apple CarPlay</li>
                  <li><span class="feature-check">✓</span> Sensor Parkir & Kamera 360°</li>
                  <li><span class="feature-check">✓</span> Airbags & Sistem Pengereman ABS</li>
                  <li><span class="feature-check">✓</span> GPS Tracker & Toolkit Darurat</li>
                  <li><span class="feature-check">✓</span> Asuransi Kendaraan All-Risk</li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <div class="row my-4 justify-content-center">
          <div class="col-md-6 text-center">
            <a href="{{ url('/car') }}" class="btn btn-batal-dark btn-block py-2 font-weight-bold">← Kembali ke Katalog Mobil</a>
          </div>
        </div>

      </div>
    </section>

    <!-- form Booking Konfirmasi -->
    <div class="modal fade" id="modalBooking" tabindex="-1" role="dialog" aria-labelledby="modalBookingLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title font-weight-bold" id="modalBookingLabel">Konfirmasi Penyewaan Mobil</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="{{ url('/payment') }}" method="POST">
            @csrf
            <div class="modal-body">
              <input type="hidden" name="id_mobil" value="1">
              <input type="hidden" name="merk" value="Mercedes-Benz">
              <input type="hidden" name="gambar" value="car-1.jpg">
              <input type="hidden" name="total_harga" id="bookingTotalHargaAngka" value="7500000">

              <div class="form-group text-left">
                <label class="font-weight-bold">Mobil Yang Dipilih</label>
                <input type="text" name="nama_mobil" id="bookingNamaMobil" class="form-control" value="Mercedes SLK Roadster" readonly>
              </div>
              <div class="form-group text-left">
                <label class="font-weight-bold">Detail Paket & Layanan</label>
                <input type="text" name="paket_sewa" id="bookingDetailPaket" class="form-control" readonly>
              </div>
              <div class="form-row text-left">
                <div class="form-group col-md-6">
                  <label class="font-weight-bold">Tanggal Mulai Sewa</label>
                  <input type="date" name="tanggal_mulai" id="bookingTanggal" class="form-control" required>
                </div>
                <div class="form-group col-md-6">
                  <label class="font-weight-bold">Total Pembayaran</label>
                  <input type="text" id="bookingTotalHarga" class="form-control font-weight-bold" style="color: #ffcc00 !important;" readonly>
                </div>
              </div>
              <div class="form-group text-left">
                <label class="font-weight-bold">Nama Lengkap Pemesan</label>
                <input type="text" name="nama_pemesan" class="form-control" placeholder="Masukkan nama lengkap Anda" required>
              </div>
              <div class="form-group text-left">
                <label class="font-weight-bold">Nomor WhatsApp / HP</label>
                <input type="tel" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" required>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-batal-dark" data-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary font-weight-bold">Lanjutkan ke Pembayaran</button>
            </div>
          </form>
        </div>
      </div>
    </div>
@endsection

@push('scripts')
    <script>
      $(document).ready(function() {
        var tarifJam    = 750000;
        var tarifHari   = 7500000;
        var tarifMinggu = 45000000;

        function formatRupiah(angka) {
          return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function hitungTotalSewa() {
          var paket   = $('#selectPaket').val();
          var durasi  = parseInt($('#inputDurasi').val());
          var sopir   = parseInt($('#selectLayanan').val());

          if (isNaN(durasi) || durasi < 1) { durasi = 1; }

          var hargaDasar = 0;
          var satuanTeks = '';
          var pengaliHariSopir = 1;

          if (paket === 'jam') {
            hargaDasar = tarifJam;
            satuanTeks = 'Jam';
            pengaliHariSopir = Math.ceil(durasi / 24);
            $('#labelDurasi').text('Jumlah Jam');
          } else if (paket === 'minggu') {
            hargaDasar = tarifMinggu;
            satuanTeks = 'Minggu';
            pengaliHariSopir = durasi * 7;
            $('#labelDurasi').text('Jumlah Minggu');
          } else {
            hargaDasar = tarifHari;
            satuanTeks = 'Hari';
            pengaliHariSopir = durasi;
            $('#labelDurasi').text('Jumlah Hari');
          }

          var subtotalMobil = hargaDasar * durasi;
          var biayaSopir    = sopir * pengaliHariSopir;
          var totalAkhir    = subtotalMobil + biayaSopir;

          var teksLayanan = (sopir > 0) ? 'Dengan Sopir' : 'Lepas Kunci';
          var teksRincian = durasi + ' ' + satuanTeks + ' (' + teksLayanan + ')';
          var teksDetail  = 'Tarif: ' + formatRupiah(hargaDasar) + ' x ' + durasi + ' ' + satuanTeks;
          if (biayaSopir > 0) {
            teksDetail += ' + Jasa Sopir (' + formatRupiah(biayaSopir) + ')';
          }

          $('#textRincianSewa').text(teksRincian);
          $('#textRincianTambahan').text(teksDetail);
          $('#textTotalHarga').text(formatRupiah(totalAkhir));

          $('.rate-card').removeClass('active-rate');
          $('.rate-card[data-paket="jam"] .rate-badge').text('Klik untuk pilih paket Jam');
          $('.rate-card[data-paket="hari"] .rate-badge').text('Klik untuk pilih paket Hari');
          $('.rate-card[data-paket="minggu"] .rate-badge').text('Klik untuk pilih paket Minggu');

          var activeCard = $('.rate-card[data-paket="' + paket + '"]');
          activeCard.addClass('active-rate');
          activeCard.find('.rate-badge').text('Paket Terpilih');

          $('#bookingDetailPaket').val(teksRincian);
          $('#bookingTotalHarga').val(formatRupiah(totalAkhir));
          $('#bookingTotalHargaAngka').val(totalAkhir);
          $('#bookingTanggal').val($('#inputTanggalMulai').val());
        }

        $('.rate-card').on('click', function() {
          $('#selectPaket').val($(this).data('paket'));
          hitungTotalSewa();
        });

        $('#selectPaket, #selectLayanan, #inputTanggalMulai').on('change', hitungTotalSewa);
        $('#inputDurasi').on('input change', hitungTotalSewa);

        $('.btn-book-now').on('click', function() {
          hitungTotalSewa();
          $('#modalBooking').modal('show');
        });

        hitungTotalSewa();
      });
    </script>
@endpush
