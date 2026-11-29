<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Sistem Informasi Perpustakaan</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>

    <main class="login-container">

        <section class="login-banner">

            <div class="brand">
                <div class="brand-logo">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7">
                        <path d="M4 4h4v16H4z" />
                        <path d="M10 4h4v16h-4z" />
                        <path d="M16 5l4-1 3 15-4 1z" />
                    </svg>
                </div>

                <span>Library.</span>
            </div>

            <div class="banner-content">

                <div class="book-illustration">
                    <svg viewBox="0 0 260 200">
                        <circle cx="130" cy="100" r="85"
                            fill="#ffffff" opacity=".08" />

                        <rect x="48" y="45" width="30"
                            height="120" rx="4" fill="#b69bde" />

                        <rect x="85" y="58" width="35"
                            height="107" rx="4" fill="#f1e8ff" />

                        <rect x="127" y="28" width="30"
                            height="137" rx="4" fill="#9871cc" />

                        <rect x="165" y="65" width="30"
                            height="100" rx="4" fill="#dbc8fa" />

                        <g stroke="#572797" stroke-width="2">
                            <path d="M54 60h18 M54 66h18" />
                            <path d="M92 73h21 M92 79h21" />
                            <path d="M134 43h16 M134 49h16" />
                            <path d="M172 80h16 M172 86h16" />
                        </g>

                        <rect x="32" y="165" width="185"
                            height="8" rx="4" fill="#e1d1f5" />
                    </svg>
                </div>

                <h1>
                    Kelola perpustakaan
                    dalam satu sistem.
                </h1>

                <p>
                    Pengelolaan koleksi buku, anggota, serta
                    transaksi peminjaman menjadi lebih mudah
                    dan terorganisasi.
                </p>

            </div>

            <footer>
                Sistem Informasi Perpustakaan &copy; {{ date('Y') }}
            </footer>

        </section>

        <section class="login-section">

            <div class="login-form-wrapper">

                <span class="login-eyebrow">
                    LIBRARY MANAGEMENT SYSTEM
                </span>

                <h2>Selamat datang.</h2>

                <p class="login-description">
                    Masuk untuk mengakses sistem perpustakaan.
                </p>

                @if ($errors->any())
                <div class="login-error" role="alert">
                    @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form action="{{ url('/login') }}" method="POST">

                    @csrf

                    <div class="login-form-group">

                        <label for="email">Alamat Email</label>

                        <div class="input-wrapper">

                            <svg viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="1.7">
                                <rect x="3" y="5" width="18"
                                    height="14" rx="2" />
                                <path d="m3 7 9 6 9-6" />
                            </svg>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email"
                                autocomplete="email"
                                required
                                autofocus>

                        </div>
                    </div>

                    <div class="login-form-group">

                        <label for="password">Password</label>

                        <div class="input-wrapper">

                            <svg viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="1.7">
                                <rect x="4" y="10" width="16"
                                    height="11" rx="2" />
                                <path d="M8 10V6a4 4 0 0 1 8 0v4" />
                            </svg>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required>

                            <button type="button"
                                id="togglePassword"
                                class="toggle-password"
                                aria-label="Tampilkan password"
                                aria-pressed="false">

                                <svg viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path d="M2 12s3.5-7 10-7
                                        10 7 10 7-3.5 7-10 7-10-7-10-7z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>

                            </button>

                        </div>
                    </div>

                    <label class="remember-me">
                        <input type="checkbox"
                            name="remember" value="1"
                            @checked(old('remember'))>
                        Ingat saya
                    </label>

                    <button type="submit" class="login-button">
                        Masuk ke sistem
                        <span>&rarr;</span>
                    </button>

                </form>

                <div class="login-footer">
                    Akses khusus Admin dan Petugas Perpustakaan.
                </div>

            </div>

        </section>

    </main>

    <script>
        const password = document.getElementById('password');
        const toggle = document.getElementById('togglePassword');

        toggle.addEventListener('click', function() {
            const isHidden = password.type === 'password';

            password.type = isHidden ? 'text' : 'password';

            toggle.setAttribute('aria-pressed', String(isHidden));
            toggle.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });
    </script>

</body>

</html>