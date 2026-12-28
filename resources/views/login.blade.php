@extends('layouts.app')

@section('title', 'Login User - Carbook')

@section('content')
    <section class="ftco-section py-5">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-6 block-9 mb-md-5">
            <h2 class="text-center mb-4 font-weight-bold">Login Pelanggan</h2>

            <form action="{{ url('/login') }}" method="POST" class="p-5 contact-form rounded shadow-sm border">
              @csrf
              <div class="form-group">
                <label for="username" class="font-weight-bold">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan Username" required>
              </div>
              <div class="form-group">
                <label for="password" class="font-weight-bold">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan Password" required>
              </div>
              <div class="form-group mb-4">
                <input type="submit" value="Masuk Ke Akun" class="btn btn-primary py-3 px-5 btn-block font-weight-bold">
              </div>
              <div class="text-center">
                <p class="mb-0">Belum punya akun? <a href="{{ url('/register') }}" class="font-weight-bold">Daftar Sekarang</a></p>
              </div>
            </form>

          </div>
        </div>
      </div>
    </section>
@endsection