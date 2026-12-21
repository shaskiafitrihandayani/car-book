<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Profile Saya - Carbook</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/open-iconic-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dark-theme.css') }}">

    <style>
      body {
        background-color: #121212 !important;
        color: #ffffff !important;
      }
      .main-profile-content {
        padding-top: 135px !important;
        padding-bottom: 70px !important;
      }
      .profile-card {
        background-color: #1a1a1a !important;
        border: 1px solid #333 !important;
        border-radius: 12px;
      }
      .profile-card .form-control {
        background-color: #262626 !important;
        color: #ffffff !important;
        border: 1px solid #444 !important;
        height: 46px !important;
      }
      .profile-card .form-control:focus {
        border-color: #e50914 !important;
        box-shadow: none !important;
      }
      .profile-card label {
        color: #cccccc !important;
        font-size: 13px;
        font-weight: 600;
      }
      .avatar-circle {
        width: 75px;
        height: 75px;
        background: linear-gradient(135deg, #e50914, #8b0000);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: 700;
        color: #fff;
        margin: 0 auto 15px auto;
        text-transform: uppercase;
      }
      .history-table {
        width: 100% !important;
        min-width: 650px !important;
      }
      .history-table th {
        background-color: #222222 !important;
        color: #ffffff !important;
        border-color: #333 !important;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 13px 10px !important;
      }
      .history-table td {
        border-color: #2c2c2c !important;
        color: #e0e0e0 !important;
        padding: 13px 10px !important;
        vertical-align: middle !important;
        font-size: 13px;
      }
      .badge-status {
        background-color: rgba(1, 210, 142, 0.15);
        color: #01d28e;
        border: 1px solid #01d28e;
        padding: 4px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
      }
      .badge-selesai {
        background-color: rgba(59, 130, 246, 0.15);
        color: #60a5fa;
        border: 1px solid #3b82f6;
        padding: 4px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
      }
      .badge-batal {
        background-color: rgba(229, 9, 20, 0.15);
        color: #ff4d4d;
        border: 1px solid #e50914;
        padding: 4px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
      }
      .btn-sewa-lagi {
        background-color: #e50914 !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 6px !important;
        font-weight: 600 !important;
        font-size: 12px !important;
        padding: 6px 12px !important;
      }
      .btn-sewa-lagi:hover {
        background-color: #b80710 !important;
      }
      .btn-batal {
        background-color: transparent !important;
        color: #bbbbbb !important;
        border: 1px solid #555 !important;
        border-radius: 6px !important;
        font-weight: 500 !important;
        font-size: 11px !important;
        padding: 5px 10px !important;
      }
      .btn-batal:hover {
        border-color: #e50914 !important;
        color: #ff4d4d !important;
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
            <li class="nav-item"><a href="{{ url('/car') }}" class="nav-link">Katalog</a></li>
            <li class="nav-item active"><a href="{{ url('/profile') }}" class="nav-link">Profile</a></li>
            <li class="nav-item"><a href="{{ url('/login') }}" class="nav-link font-weight-bold">Logout</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <div style="position: absolute; top: 82px; left: 0; right: 0; z-index: 10; pointer-events: none;">
      <div class="container">
        <span style="font-size: 13px; color: rgba(255, 255, 255, 0.75); letter-spacing: 0.5px; font-weight: 400;">
          Halo, <strong style="color: #ffffff; font-weight: 600;">shkia</strong>
        </span>
      </div>
    </div>

    <div class="container main-profile-content">
      <div class="row">
        
        <div class="col-lg-4 mb-4">
          <div class="p-4 profile-card shadow-sm">
            <div class="text-center mb-4 pb-3" style="border-bottom: 1px solid #333;">
              <div class="avatar-circle">S</div>
              <h4 class="font-weight-bold text-white mb-0">shaskia</h4>
              <small class="text-muted d-block">@shkia</small>
              <small class="text-muted d-block mb-2">shaskia@gmail.com</small>
              <span class="badge badge-secondary px-3 py-1" style="font-size: 11px;">Member CarBook</span>
            </div>

            <h5 class="font-weight-bold text-white mb-3">Ubah Profile</h5>

            <form action="{{ url('/profile') }}" method="GET">
              <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" value="shaskia" required>
              </div>
              <div class="form-group">
                <label>Email</label>
                <input type="email" name="email_baru" class="form-control" value="shaskia@gmail.com" placeholder="nama@email.com" required>
              </div>
              <div class="form-group">
                <label>Username</label>
                <input type="text" name="username_baru" class="form-control" value="shkia" required>
              </div>
              <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="password_baru" class="form-control" placeholder="Kosongkan jika tidak diubah">
                <small class="text-muted">Isi hanya jika ingin mengganti password.</small>
              </div>
              <button type="submit" class="btn btn-primary btn-block py-2 font-weight-bold mt-3">
                Simpan Perubahan
              </button>
            </form>
          </div>
        </div>

        <div class="col-lg-8">
          <div class="p-4 profile-card shadow-sm">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4 pb-3" style="border-bottom: 1px solid #333;">
              <div class="mb-2 mb-sm-0">
                <h4 class="font-weight-bold text-white mb-1">Riwayat Penyewaan Saya</h4>
                <p class="text-muted mb-0" style="font-size: 13px;">Transaksi sewa kendaraan akun <b>shkia</b></p>
              </div>
              <div>
                <a href="{{ url('/car') }}" class="btn btn-primary font-weight-bold px-3 py-2" style="font-size: 13px;">+ Sewa Mobil</a>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-bordered text-center mb-0 history-table">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Kendaraan</th>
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
                      <div class="d-flex align-items-center" style="gap: 10px;">
                        <img src="{{ asset('images/car-11.jpg') }}" width="65" height="45" style="object-fit: cover;" class="rounded border border-secondary">
                        <div>
                          <div class="font-weight-bold text-white">Chevrolet Corvette Stingray</div>
                          <small class="text-muted">Chevrolet</small>
                        </div>
                      </div>
                    </td>
                    <td class="text-left">
                      <div class="font-weight-bold text-white">1 Minggu (Lepas Kunci)</div>
                      <small class="text-muted">Pemesan: shaskia</small>
                    </td>
                    <td>15 Nov 2026</td>
                    <td class="font-weight-bold" style="color: #ffcc00;">Rp 76.500.000</td>
                    <td>
                      <span class="badge-status">Dikonfirmasi</span>
                    </td>
                    <td>
                      <div class="d-flex flex-column" style="gap: 6px;">
                        <a href="{{ url('/car-single') }}" class="btn btn-sewa-lagi">Sewa Lagi</a>
                        <a href="{{ url('/profile') }}" class="btn btn-batal">Batalkan</a>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
    </div>

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
  </body>
</html>