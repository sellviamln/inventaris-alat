<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Inventaris Alat</title>

    <!-- CSS TEMPLATE -->
    <link rel="stylesheet" href="{{ asset('template/vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('template/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('template/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/vertical-layout-light/style.css') }}">

    <!-- FONT AWESOME -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>

<body class="d-flex align-items-center justify-content-center" style="min-height:100vh; background:#f4f6f9;">

<div class="card shadow-lg border-0" style="width:400px; border-radius:12px;">
    
    <!-- HEADER -->
    <div class="card-body text-center">
        <h3 class="fw-bold mb-1">Inventaris Alat</h3>
        <p class="text-muted mb-4">Silakan login ke akun kamu</p>

        {{-- ERROR --}}
        @error('login_error')
        <div class="alert alert-danger">
            {{ $message }}
        </div>
        @enderror

        @if(session('success'))
        <div class="alert alert-success small">
            {{ session('success') }}
        </div>
        @endif

        <!-- FORM -->
        <form action="{{ route('login_proses') }}" method="POST" class="text-start">
            @csrf

            <div class="form-group mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
            </div>

            <div class="form-group mb-4">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-sign-in-alt me-1"></i> Login
            </button>
        </form>
    </div>

</div>

<!-- JS -->
<script src="{{ asset('template/vendors/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('template/js/template.js') }}"></script>

</body>
</html>