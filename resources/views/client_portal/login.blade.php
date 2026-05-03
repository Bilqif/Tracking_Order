<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Client — Tracking Order</title>
    <link rel="icon" href="{{ asset('argon/favicon.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link href="{{ asset('argon/css/nucleo-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('argon/css/nucleo-svg.css') }}" rel="stylesheet">
    <link href="{{ asset('argon/css/argon-dashboard.css') }}" rel="stylesheet">
    <style>
        .login-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .login-shell--client {
            background: linear-gradient(135deg, #2dce89 0%, #2bffc6 40%, #1171ef 100%);
        }
        .login-card {
            border-radius: 1rem;
            overflow: hidden;
        }
        .login-card__head {
            padding: 1.75rem 1.75rem 0;
        }
        .login-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #2dce89;
            background: rgba(45, 206, 137, 0.15);
            padding: 0.35rem 0.65rem;
            border-radius: 0.5rem;
        }
        .login-footnote {
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.92);
            text-align: center;
            margin-top: 1.25rem;
        }
        .login-footnote a {
            color: #fff;
            font-weight: 600;
            text-decoration: underline;
        }
    </style>
</head>
<body class="m-0 p-0">
    <div class="login-shell login-shell--client">
        <div class="w-100" style="max-width: 440px;">
            <div class="card login-card shadow-lg border-0 mb-0">
                <div class="login-card__head text-center">
                    <img src="{{ asset('argon/img/logo-ct-dark.png') }}" alt="" class="mb-3" style="height: 40px; width: auto;">
                    <span class="login-badge"><i class="ni ni-circle-08" style="font-size: 1rem;"></i> Client</span>
                    <h4 class="font-weight-bolder mt-3 mb-1">Client Access</h4>
                    <p class="text-sm text-muted mb-0">Lihat pesanan dan status pengiriman Anda.</p>
                </div>
                <div class="card-body px-4 pb-4 pt-3">
                    <form action="{{ route('portal.login.submit') }}" method="post" role="form">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0 bg-white"><i class="ni ni-email-83 text-muted"></i></span>
                                <input type="email" name="email" class="form-control ps-2 border-start-0 @error('email') is-invalid @enderror" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                            </div>
                            @error('email')
                                <div class="text-danger text-xs mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0 bg-white"><i class="ni ni-lock-circle-open text-muted"></i></span>
                                <input type="password" name="password" class="form-control ps-2 border-start-0 @error('password') is-invalid @enderror" placeholder="••••••••" required>
                            </div>
                            @error('password')
                                <div class="text-danger text-xs mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                        <button type="submit" class="btn btn-lg bg-gradient-success w-100 mb-0">Masuk</button>
                    </form>
                </div>
            </div>
            <p class="login-footnote mb-0">
                Admin atau operator? <a href="{{ route('login') }}">Masuk ke panel operator</a>
            </p>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('success'))
            @php
                $msg = session('success');
                $lower = strtolower($msg);
                $swalTitle = str_contains($lower, 'login berhasil')
                    ? 'Login berhasil'
                    : (str_contains($lower, 'logout') ? 'Logout berhasil' : 'Berhasil');
            @endphp
            Swal.fire({
                icon: 'success',
                title: @json($swalTitle),
                text: @json($msg),
                timer: 2000,
                showConfirmButton: false
            });
        @endif
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Login gagal',
                text: @json(session('error')),
                confirmButtonText: 'OK'
            });
        @endif
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Login gagal',
                text: @json($errors->first()),
                confirmButtonText: 'OK'
            });
        @endif
    </script>
</body>
</html>
