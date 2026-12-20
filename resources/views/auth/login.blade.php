<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login &mdash; Admin</title>

    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/modules/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/fontawesome/css/all.min.css') }}">
    <link rel="icon" href="{{ asset('asset/img/logo.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('assets/modules/bootstrap-social/bootstrap-social.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css">
</head>

<body>
    <main class="login-page">
        <div class="login-panel">
            <a href="{{ route('home') }}" class="login-brand" aria-label="Kembali ke beranda">
                <img src="{{ asset('asset/img/logo.png') }}" alt="Logo Guna Cipta">
                <div>
                    <strong>Guna Cipta</strong>
                    <span>Admin Portal</span>
                </div>
            </a>

            <div class="login-card">
                <div class="login-card-header">
                    <span class="eyebrow">Selamat Datang</span>
                    <h1>Masuk ke akun Anda</h1>
                    <p>Kelola informasi dan konten Yayasan Guna Cipta.</p>
                </div>
                <div class="login-card-body">
                                <form id="loginForm" method="POST" action="{{ route('login') }}" class="needs-validation" novalidate="">
                                    @csrf
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input id="email" type="email" class="form-control" name="email" tabindex="1" required autofocus>
                                    </div>

                                    <div class="form-group">
                                        <div class="d-block">
                                            <label for="password" class="control-label">Password</label>
                                            @if (Route::has('password.request'))
                                                <div class="float-right">
                                                    <a href="{{ route('password.request') }}" class="text-small">
                                                        Forgot Password?
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                        <input id="password" type="password" class="form-control" name="password" tabindex="2" required>
                                    </div>

                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" name="remember" class="custom-control-input" tabindex="3" id="remember-me">
                                            <label class="custom-control-label" for="remember-me">Remember Me</label>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-danger btn-lg btn-block" tabindex="4">
                                            Login
                                        </button>
                                    </div>
                                </form>
                </div>
            </div>
            <a class="back-link" href="{{ route('home') }}"><i class="fas fa-arrow-left"></i> Kembali ke website</a>
        </div>
        <div class="login-decoration" aria-hidden="true">
            <div class="decoration-mark"></div>
        </div>
    </main>

    <!-- Scripts -->
    <script src="{{ asset('assets/modules/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/modules/popper.js') }}"></script>
    <script src="{{ asset('assets/modules/tooltip.js') }}"></script>
    <script src="{{ asset('assets/modules/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/modules/nicescroll/jquery.nicescroll.min.js') }}"></script>
    <script src="{{ asset('assets/modules/moment.min.js') }}"></script>
    <script src="{{ asset('assets/js/stisla.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>

    <script>
$(document).ready(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        
        const email = $('#email').val().trim();
        const password = $('#password').val().trim();
        
        if (!email || !password) {
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                text: 'Email dan password wajib diisi!',
                confirmButtonColor: '#dc3545'
            });
            return false;
        }
        
        $.ajax({
            url: "{{ route('login') }}", // This should point to login-admin
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                // Use server-provided redirect when available
                if (response && response.redirect) {
                    window.location.href = response.redirect;
                } else {
                    window.location.href = "{{ route('home') }}";
                }
            },
            error: function(xhr) {
                let errorMessage = '';
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        for(let field in errors) {
                            errorMessage += errors[field][0] + '\n';
                        }
                    }
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal',
                    text: errorMessage || 'Email atau password salah',
                    confirmButtonColor: '#dc3545'
                });
            }
        });
    });
});
</script>


    <style>
        html, body { min-height: 100%; }
        body { margin: 0; background: #f8fafc; }
        .login-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(320px, 520px) 1fr;
            background: #fff;
        }
        .login-panel {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 48px clamp(24px, 7vw, 72px);
            position: relative;
            z-index: 2;
        }
        .login-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #991b1b;
            text-decoration: none;
            margin-bottom: 36px;
        }
        .login-brand img { width: 48px; height: 48px; object-fit: contain; }
        .login-brand strong, .login-brand span { display: block; }
        .login-brand strong { color: #1e293b; font-size: 18px; }
        .login-brand span { color: #64748b; font-size: 12px; margin-top: 2px; }
        .login-card { width: 100%; }
        .login-card-header { margin-bottom: 24px; }
        .login-card-header .eyebrow {
            color: #dc2626;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
        }
        .login-card-header h1 { color: #0f172a; font-size: clamp(28px, 4vw, 38px); line-height: 1.12; margin: 8px 0 10px; }
        .login-card-header p { color: #64748b; margin: 0; }
        .login-card .form-group { margin-bottom: 18px; }
        .login-card label { color: #334155; font-weight: 600; }
        .login-card .form-control {
            height: 50px;
            border: 1px solid #dbe1e8;
            border-radius: 12px;
            padding: 0 14px;
            box-shadow: none;
        }
        .login-card .form-control:focus { border-color: #dc2626; box-shadow: 0 0 0 3px rgba(220,38,38,.10); }
        .login-card .btn-danger {
            height: 52px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, #dc2626, #991b1b);
            font-weight: 700;
            box-shadow: 0 12px 24px rgba(153,27,27,.18);
        }
        .back-link { color: #64748b; text-decoration: none; margin-top: 28px; font-size: 14px; }
        .back-link i { margin-right: 6px; }
        .back-link:hover { color: #991b1b; }
        .login-decoration {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 75% 20%, rgba(254,202,202,.28), transparent 20%),
                linear-gradient(135deg, #991b1b 0%, #7f1d1d 58%, #450a0a 100%);
        }
        .login-decoration:before {
            content: "";
            position: absolute;
            width: 520px;
            height: 520px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -140px;
            bottom: -180px;
            box-shadow: 0 0 0 70px rgba(255,255,255,.025), 0 0 0 140px rgba(255,255,255,.025);
        }
        .decoration-mark {
            position: absolute;
            inset: 0;
            background: url('{{ asset("asset/img/logo.png") }}') center no-repeat;
            background-size: min(260px, 40%);
            opacity: .12;
            filter: grayscale(1) brightness(5);
        }
        @media (max-width: 767.98px) {
            .login-page { grid-template-columns: 1fr; }
            .login-decoration { display: none; }
            .login-panel { min-height: 100svh; justify-content: flex-start; padding-top: 28px; }
            .login-brand { margin-bottom: clamp(44px, 12vh, 80px); }
        }
    </style>
</body>
</html>
