<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — {{ $pengaturan->nama_aplikasi ?? 'SIM LPPM' }}
        {{ $pengaturan->nama_institusi ?? 'Universitas Horizon' }}</title>
    <meta name="description"
        content="Sistem Informasi Manajemen LPPM {{ $pengaturan->nama_institusi ?? 'Universitas Horizon' }}">
    @if(isset($pengaturan) && $pengaturan->favicon)
        <link rel="shortcut icon" href="{{ asset('storage/' . $pengaturan->favicon) }}" type="image/x-icon">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary:
                {{ $pengaturan->warna_primer ?? '#1e40af' }}
            ;
            --primary-dark:
                {{ $pengaturan->warna_primer ?? '#1e3a8a' }}
            ;
            --primary-light: {{ $pengaturan->warna_sekunder ?? '#3b82f6' }};
            --accent:
                {{ $pengaturan->warna_aksen ?? '#f59e0b' }}
            ;
            --bg-white: #ffffff;
            --text-main: #1e293b;
            --text-muted: #475569;
            --danger: #dc2626;
            --success: #16a34a;
            --radius: 24px;
            --shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-white);
            position: relative;
            overflow: hidden;
        }

        /* Subtle Overlay */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at 10% 10%,
                    {{ $pengaturan->warna_primer ?? 'rgba(30,64,175,.03)' }}
                    0%, transparent 40%),
                radial-gradient(circle at 90% 90%,
                    {{ $pengaturan->warna_aksen ?? 'rgba(245,158,11,.03)' }}
                    0%, transparent 40%);
            z-index: 1;
        }

        @keyframes bgPulse {
            0% {
                opacity: .8;
            }

            100% {
                opacity: 1;
            }
        }

        /* Floating particles */
        .particles {
            position: fixed;
            inset: 0;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background:
                {{ $pengaturan->warna_primer ?? 'rgba(96,165,250,.4)' }}
            ;
            border-radius: 50%;
            animation: float linear infinite;
            filter: blur(1px);
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) translateX(0) scale(0);
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                transform: translateY(-100px) translateX(40px) scale(1);
                opacity: 0;
            }
        }

        /* Card */
        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 460px;
            padding: 1.5rem;
        }

        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 2.5rem 2.5rem 2rem;
            animation: slideUp .5s cubic-bezier(.16, 1, .3, 1) both;
            z-index: 10;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Logo area */
        .logo-area {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-icon {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #fff;
            margin-bottom: 1rem;
            box-shadow: 0 8px 32px rgba(59, 130, 246, .4);
        }

        .logo-area h1 {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -.02em;
            line-height: 1.2;
        }

        .logo-area p {
            color: var(--text-muted);
            font-size: .85rem;
            margin-top: .35rem;
        }

        /* Alert */
        .alert {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .8rem 1rem;
            border-radius: 10px;
            font-size: .875rem;
            margin-bottom: 1.25rem;
            animation: fadeIn .3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .alert-danger {
            background: rgba(239, 68, 68, .12);
            border: 1px solid rgba(239, 68, 68, .3);
            color: #fca5a5;
        }

        .alert-success {
            background: rgba(34, 197, 94, .12);
            border: 1px solid rgba(34, 197, 94, .3);
            color: #86efac;
        }

        /* Form */
        .form-group {
            margin-bottom: 1.25rem;
        }

        label {
            display: block;
            font-size: .8rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-bottom: .45rem;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1rem;
            pointer-events: none;
        }

        .input-wrap .toggle-pw {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            cursor: pointer;
            font-size: 1rem;
            transition: color .2s;
        }

        .input-wrap .toggle-pw:hover {
            color: var(--primary-light);
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: .8rem 1rem .8rem 2.75rem;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            color: var(--text-dark);
            font-family: inherit;
            font-size: .95rem;
            transition: border-color .25s, box-shadow .25s, background .25s;
            outline: none;
        }

        input:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .15);
            background: #fff;
        }

        input::placeholder {
            color: var(--text-muted);
        }

        /* Remember me */
        .remember-row {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: 1.5rem;
        }

        .remember-row input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--primary-light);
            cursor: pointer;
        }

        .remember-row label {
            text-transform: none;
            letter-spacing: 0;
            font-weight: 400;
            font-size: .875rem;
            color: var(--text-muted);
            margin: 0;
            cursor: pointer;
        }

        /* Button */
        .btn-login {
            width: 100%;
            padding: .9rem;
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: transform .15s, box-shadow .15s;
            box-shadow: 0 4px 20px rgba(59, 130, 246, .35);
        }

        .btn-login::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(rgba(255, 255, 255, .15), transparent);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(59, 130, 246, .5);
        }

        .btn-login:active {
            transform: translateY(0);
            box-shadow: 0 2px 10px rgba(59, 130, 246, .3);
        }

        .btn-login:disabled {
            opacity: .6;
            cursor: not-allowed;
            transform: none;
        }

        /* Spinner */
        .spinner {
            display: none;
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255, 255, 255, .3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .6s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Footer */
        .login-footer {
            text-align: center;
            margin-top: 1.75rem;
            color: var(--text-muted);
            font-size: .78rem;
        }

        .login-footer span {
            color: rgba(0, 0, 0, .1);
            margin: 0 .4rem;
        }

        /* Divider roles info */
        .roles-hint {
            margin-top: 1.5rem;
            padding: 1rem;
            background: rgba(0, 0, 0, .03);
            border: 1px solid rgba(0, 0, 0, .05);
            border-radius: 12px;
        }

        .roles-hint p {
            font-size: .75rem;
            color: var(--text-muted);
            margin-bottom: .4rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .roles-hint .badge-list {
            display: flex;
            flex-wrap: wrap;
            gap: .4rem;
        }

        .badge {
            font-size: .7rem;
            padding: .2rem .6rem;
            border-radius: 20px;
            font-weight: 600;
        }

        .badge-admin {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .badge-operator {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .badge-dosen {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }

        .badge-reviewer {
            background: #ede9fe;
            color: #5b21b6;
            border: 1px solid #ddd6fe;
        }

        .badge-pimpinan {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
    </style>
</head>

<body>

    {{-- Particles --}}
    <div class="particles" id="particles"></div>

    <div class="login-wrapper">
        <div class="card">
            {{-- Logo --}}
            <div class="logo-area">
                @if(isset($pengaturan) && $pengaturan->logo_aplikasi)
                    <img src="{{ Storage::url($pengaturan->logo_aplikasi) }}" alt="Logo" class="mb-3"
                        style="max-height: 100px; width: auto;">
                @else
                    <div class="logo-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                @endif
                <h1>{{ $pengaturan->nama_aplikasi ?? 'SIM LPPM' }}</h1>
                <p>{{ $pengaturan->nama_institusi ?? 'Universitas Horizon' }}</p>
                <div class="text-muted small mt-1">Sistem Informasi Manajemen LPPM</div>
            </div>

            {{-- Alert --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    {{ session('error') }}
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Form --}}
            <form id="loginForm" method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="form-group">
                    <label for="username">Username / Email</label>
                    <div class="input-wrap">
                        <i class="bi bi-person-fill icon"></i>
                        <input id="username" type="text" name="username" placeholder="Masukkan username atau email"
                            value="{{ old('username') }}" autofocus autocomplete="username" required>
                    </div>
                    @error('username')
                        <small style="color:#fca5a5; font-size:.78rem;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock-fill icon"></i>
                        <input id="password" type="password" name="password" placeholder="Masukkan password"
                            autocomplete="current-password" required>
                        <i class="bi bi-eye-fill toggle-pw" id="togglePw" title="Tampilkan password"></i>
                    </div>
                </div>

                <div class="remember-row">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn-login" id="btnLogin">
                    <span id="btnText">Masuk</span>
                    <div class="spinner" id="spinner"></div>
                </button>
            </form>

            {{-- Roles hint
            <div class="roles-hint">
                <p>🔑 Default login (password: FICT2024)</p>
                <div class="badge-list">
                    <span class="badge badge-admin">admin</span>
                    <span class="badge badge-operator">operator</span>
                    <span class="badge badge-dosen">ahmad.fauzi</span>
                    <span class="badge badge-reviewer">siti.rahayu</span>
                    <span class="badge badge-pimpinan">pimpinan</span>
                </div>
            </div>--}}
        </div>

        {{-- Footer --}}
        <div class="login-footer">
            @if(isset($pengaturan))
                <div>{!! $pengaturan->footer_text !!}</div>
            @else
                <span>&copy; {{ date('Y') }} {{ $pengaturan->nama_institusi ?? 'Universitas Horizon' }}</span>
                <span>|</span>
                <span>LPPM &mdash; Lembaga Penelitian dan Pengabdian Masyarakat</span>
            @endif
        </div>
    </div>

    <script>
        // Particles
        (function () {
            const c = document.getElementById('particles');
            for (let i = 0; i < 25; i++) {
                const p = document.createElement('div');
                p.className = 'particle';
                p.style.cssText = `
                left:${Math.random() * 100}%;
                animation-duration:${6 + Math.random() * 10}s;
                animation-delay:${Math.random() * 8}s;
                width:${2 + Math.random() * 4}px;
                height:${2 + Math.random() * 4}px;
                opacity:${0.2 + Math.random() * .5};
            `;
                c.appendChild(p);
            }
        })();

        // Toggle password
        document.getElementById('togglePw').addEventListener('click', function () {
            const pw = document.getElementById('password');
            const isText = pw.type === 'text';
            pw.type = isText ? 'password' : 'text';
            this.className = isText ? 'bi bi-eye-fill toggle-pw' : 'bi bi-eye-slash-fill toggle-pw';
        });

        // Loading state on submit
        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('btnLogin');
            btn.disabled = true;
            document.getElementById('btnText').style.display = 'none';
            document.getElementById('spinner').style.display = 'block';
        });
    </script>
</body>

</html>