@extends('layouts.app')

@section('title', 'Register User - Carbook')

@section('content')
    <section class="ftco-section">
      <div class="container">
        <div class="row justify-content-center mt-5">
          <div class="col-md-5">
            <div class="p-4 rounded shadow-sm border" style="background-color: #1a1a1a; border-color: #333 !important;">
              <form action="{{ url('/register') }}" method="POST">
                @csrf
                <div class="form-group">
                  <label class="font-weight-bold text-white">Nama Lengkap</label>
                  <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan Nama Lengkap" required>
                </div>

                <div class="form-group">
                  <label class="font-weight-bold text-white">Email</label>
                  <input type="email" name="email" class="form-control" placeholder="Masukkan Alamat Email" required>
                </div>

                <div class="form-group">
                  <label class="font-weight-bold text-white">Username</label>
                  <input type="text" name="username" class="form-control" placeholder="Minimal 5 karakter" pattern="[a-zA-Z0-9]{5,}" title="Minimal 5 karakter huruf atau angka tanpa spasi" required>
                </div>

                <div class="form-group">
                  <label class="font-weight-bold text-white">Password</label>
                  <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" minlength="8" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block py-3 font-weight-bold mt-4">
                  Daftar Sekarang
                </button>

                <p class="text-center text-white mt-3 mb-0" style="font-size: 14px;">
                  Sudah punya akun? <a href="{{ url('/login') }}" class="font-weight-bold">Login Pelanggan</a>
                </p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection