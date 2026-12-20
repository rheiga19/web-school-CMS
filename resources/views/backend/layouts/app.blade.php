<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>@yield('title', 'Yayasan Lembaga Guna Cipta')</title>
    <link rel="icon" href="{{ asset('asset/img/logo.png') }}" type="image/x-icon">
    
    <!-- File CSS Utama -->
    <link rel="stylesheet" href="{{ asset('assets/modules/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/fontawesome/css/all.min.css') }}">
    
    <!-- CSS Template -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Tempat CSS Tambahan -->
    @stack('styles')
</head>

<body>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>
            @include('backend.layouts.navbar')
            @include('backend.layouts.sidebar')
            
            <!-- Konten Utama -->
            <div class="main-content">
                <section class="section">
                    @if(session('error'))
                        <div class="container mt-3">
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        </div>
                    @endif
                    @if(session('success'))
                        <div class="container mt-3">
                            <div class="alert alert-success">{{ session('success') }}</div>
                        </div>
                    @endif

                    @yield('content')
                </section>
            </div>
            
            @include('backend.layouts.footer')
        </div>
    </div>

    <!-- File JavaScript Utama -->
    <script src="{{ asset('assets/modules/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/modules/popper.js') }}"></script>
    <script src="{{ asset('assets/modules/tooltip.js') }}"></script>
    <script src="{{ asset('assets/modules/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/modules/nicescroll/jquery.nicescroll.min.js') }}"></script>
    <script src="{{ asset('assets/modules/moment.min.js') }}"></script>
    <script src="{{ asset('assets/js/stisla.js') }}"></script>
    
    <!-- File JavaScript Template -->
    <script src="{{ asset('assets/js/scripts.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    
    <!-- Tempat JavaScript Tambahan -->
    @stack('scripts')
</body>
</html>
