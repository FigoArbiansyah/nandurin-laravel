<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nandurin | Log in</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{ asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

  <style>
    body, html {
      height: 100%;
      margin: 0;
      background-color: #ffffff;
      font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    .login-split-container {
      min-height: 100vh;
    }
    .login-bg-side {
      background: linear-gradient(135deg, rgba(15, 23, 42, 0.6) 0%, rgba(15, 23, 42, 0.85) 100%),
                  url("{{ asset('nandurin-bg.jpg') }}") center center / cover no-repeat;
      position: relative;
    }
    .login-form-side {
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #ffffff;
      padding: 2.5rem 1.5rem;
    }
    .login-form-wrapper {
      width: 100%;
      max-width: 420px;
    }
  </style>
</head>
<body>

<div class="container-fluid p-0">
  <div class="row no-gutters login-split-container">
    
    <!-- Kolom 1: Background & Branding (Desktop/Tablet) -->
    <div class="col-md-6 col-lg-7 d-none d-md-flex flex-column justify-content-between p-5 text-white login-bg-side">
      <div class="d-flex align-items-center">
        <img src="{{ asset('icon.png') }}" alt="Nandurin Logo" style="height: 44px; width: 44px;" class="mr-3">
        <span class="h3 font-weight-bold mb-0 text-white" style="letter-spacing: -0.02em;">Nandurin</span>
      </div>

      <div class="my-auto py-5" style="max-width: 580px;">
        <span class="badge badge-success px-3 py-1 mb-3 text-uppercase" style="letter-spacing: 0.05em; font-size: 0.75rem;">
          Agro-Management Platform
        </span>
        <h1 class="display-4 font-weight-bold mb-3" style="font-size: 2.5rem; line-height: 1.2;">
          Pengelolaan Lahan & Inventaris Terintegrasi
        </h1>
        <p class="lead text-white-50 mb-0" style="font-size: 1.1rem; line-height: 1.6;">
          Pantau stok pupuk, saprotan, serta alokasi penggunaan bahan di setiap blok perkebunan secara akurat, transparan, dan terkontrol.
        </p>
      </div>

      <div class="small text-white-50 d-flex justify-content-between align-items-center">
        <span>&copy; {{ date('Y') }} Nandurin 1.0. All rights reserved.</span>
        <span>Versi 1.0</span>
      </div>
    </div>

    <!-- Kolom 2: Form Login -->
    <div class="col-12 col-md-6 col-lg-5 login-form-side">
      <div class="login-form-wrapper">
        
        <!-- Header Brand pada Mobile -->
        <div class="text-center d-md-none mb-4">
          <img src="{{ asset('icon.png') }}" alt="Nandurin Logo" style="height: 48px; width: 48px;" class="mb-2">
          <h3 class="font-weight-bold mb-0">Nandurin</h3>
          <small class="text-muted">Sistem Manajemen Perkebunan</small>
        </div>

        <div class="mb-4">
          <h2 class="font-weight-bold text-dark mb-1">Selamat Datang</h2>
          <p class="text-muted">Masukkan email dan password untuk masuk ke akun Anda</p>
        </div>

        @if ($errors->any())
          <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ $errors->first() }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        @endif

        <form action="{{ route('login') }}" method="post" id="login-form">
          @csrf
          
          <div class="form-group mb-3">
            <label for="email" class="font-weight-bold text-dark small text-uppercase">Email</label>
            <div class="input-group">
              <input type="email" name="email" id="email" value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="nama@perusahaan.com" required autofocus>
              <div class="input-group-append">
                <div class="input-group-text bg-white">
                  <span class="fas fa-envelope text-muted"></span>
                </div>
              </div>
            </div>
            @error('email')
              <small class="text-danger d-block mt-1">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-group mb-3">
            <label for="password" class="font-weight-bold text-dark small text-uppercase">Password</label>
            <div class="input-group">
              <input type="password" name="password" id="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Masukkan kata sandi" required>
              <div class="input-group-append">
                <div class="input-group-text bg-white">
                  <span class="fas fa-lock text-muted"></span>
                </div>
              </div>
            </div>
            @error('password')
              <small class="text-danger d-block mt-1">{{ $message }}</small>
            @enderror
          </div>

          <div class="row align-items-center mb-4">
            <div class="col-7">
              <div class="icheck-primary">
                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember" class="font-weight-normal text-muted" style="cursor: pointer;">
                  Ingat Saya
                </label>
              </div>
            </div>
          </div>

          <button type="submit" id="btn-login" class="btn btn-primary btn-block btn-lg font-weight-bold shadow-sm">
            <i class="fas fa-sign-in-alt mr-1"></i> Masuk ke Sistem
          </button>
        </form>

        <div class="mt-4 pt-3 border-top text-center text-muted small d-md-none">
          &copy; {{ date('Y') }} Nandurin. All rights reserved.
        </div>

      </div>
    </div>

  </div>
</div>

<!-- jQuery -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

<script>
  $(function () {
    $('#login-form').on('submit', function () {
      const btn = $('#btn-login');
      btn.prop('disabled', true);
      btn.html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>Memproses...');
    });
  });
</script>
</body>
</html>
