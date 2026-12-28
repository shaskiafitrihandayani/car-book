@extends('layouts.app')

@section('title', 'Login Admin - Carbook')

@section('content')
    <section class="ftco-section py-5">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-6 block-9 mb-md-5">
            <h2 class="text-center mb-4 font-weight-bold">Login Admin</h2>

            <form action="{{ url('/login-admin') }}" method="POST" class="p-5 contact-form rounded shadow-sm border">
              @csrf
              <div class="form-group">
                <label for="username" class="font-weight-bold">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan Username Admin" required>
              </div>
              <div class="form-group">
                <label for="password" class="font-weight-bold">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan Password Admin" required>
              </div>
              <div class="form-group mb-4">
                <input type="submit" value="Masuk Sebagai Admin" class="btn btn-primary py-3 px-5 btn-block font-weight-bold">
              </div>
              <div class="text-center">
                <a href="{{ url('/') }}" class="small">Kembali ke Beranda</a>
              </div>
            </form>

          </div>
        </div>
      </div>
    </section>
@endsection
