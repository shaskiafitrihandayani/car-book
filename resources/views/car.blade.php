<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Carbook - Katalog Mobil</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/open-iconic-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jquery.timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dark-theme.css') }}">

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
  </head>
  <body>
    
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
      <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Car<span>Book</span></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="oi oi-menu"></span> Menu
        </button>

        <div class="collapse navbar-collapse" id="ftco-nav">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a href="{{ url('/') }}" class="nav-link">Home</a></li>
            <li class="nav-item active"><a href="{{ url('/car') }}" class="nav-link">Katalog</a></li>
            <li class="nav-item"><a href="{{ url('/login') }}" class="nav-link">Login</a></li>
            <li class="nav-item"><a href="{{ url('/login-admin') }}" class="nav-link">Login Admin</a></li>
          </ul>
        </div>
      </div>
    </nav>
    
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
          <form action="{{ url('/payment') }}" method="GET">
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
                  <input type="date" name="tanggal_mulai" class="form-control" value="2026-12-21" required>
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

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>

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
  </body>
</html>