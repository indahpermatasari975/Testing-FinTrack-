
@php($isRegister = $pageMode === 'register')

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $isRegister ? 'Daftar' : 'Masuk' }} - FinTrack</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 28px;
            background:
                radial-gradient(circle at 12% 15%, #d7fbf0 0, transparent 34%),
                radial-gradient(circle at 92% 86%, #dceeff 0, transparent 34%),
                #f2f8fb;
            color: #102a43;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            display: grid;
            place-items: center;
        }

        .login-shell {
            width: min(1060px, 100%);
            min-height: 610px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border: 1px solid #e5edf2;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 28px 80px #18394d20;
        }

        .visual {
            position: relative;
            overflow: hidden;
            padding: 42px 48px;
            background:
                radial-gradient(ellipse at 5% 95%, #078966 0, transparent 37%),
                linear-gradient(145deg, #052b38, #064d50 62%, #087456);
            color: white;
            display: flex;
            flex-direction: column;
        }

        .visual:before,
        .visual:after {
            content: "";
            position: absolute;
            border: 1px solid #ffffff18;
            border-radius: 50%;
            width: 480px;
            height: 480px;
            right: -220px;
            top: -220px;
        }

        .visual:after {
            width: 360px;
            height: 360px;
            right: -160px;
            top: -160px;
        }

        .brand {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 22px;
            font-weight: 750;
            letter-spacing: -.5px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: #0bbb84;
            border-radius: 14px;
            display: grid;
            place-items: center;
            box-shadow: 0 8px 20px #00b27d35;
        }

        .brand-icon svg {
            width: 27px;
            height: 27px;
        }

        .pitch {
            position: relative;
            z-index: 1;
            margin-top: 62px;
            max-width: 400px;
        }

        .pitch h1 {
            font-size: 34px;
            line-height: 1.16;
            letter-spacing: -1px;
            margin: 0 0 13px;
        }

        .pitch p {
            font-size: 15px;
            line-height: 1.75;
            color: #d0e8e6;
            margin: 0;
            max-width: 350px;
        }

        .art {
            position: relative;
            z-index: 1;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 250px;
            margin-top: 18px;
        }

        .art svg {
            width: min(100%, 440px);
            height: auto;
            filter: drop-shadow(0 18px 24px #001a233d);
        }

        .visual-note {
            position: relative;
            z-index: 1;
            font-size: 12px;
            color: #c5e5df;
            letter-spacing: .2px;
        }

        .form-side {
            padding: 54px clamp(32px, 6vw, 76px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-wrap {
            width: 100%;
            max-width: 390px;
        }

        .form-wrap h2 {
            font-size: 29px;
            letter-spacing: -.8px;
            margin: 0 0 7px;
        }

        .welcome {
            color: #718297;
            margin: 0 0 32px;
            font-size: 14px;
        }

        .field {
            margin-bottom: 19px;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 650;
            margin-bottom: 8px;
            color: #30475e;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            stroke: #72849a;
        }

        .input-wrap input {
            width: 100%;
            height: 48px;
            padding: 0 44px;
            border: 1px solid #dce5ec;
            border-radius: 10px;
            color: #18344b;
            font-size: 14px;
            outline: 0;
            transition: .15s;
        }

        .input-wrap input::placeholder {
            color: #9ba9b8;
        }

        .input-wrap input:focus {
            border-color: #0bad7b;
            box-shadow: 0 0 0 4px #0bad7b17;
        }

        .show-pass {
            position: absolute;
            right: 8px;
            top: 7px;
            width: 34px;
            height: 34px;
            border: 0;
            background: transparent;
            color: #75869a;
            cursor: pointer;
            font-size: 16px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #63768a;
            font-size: 13px;
            margin: 1px 0 22px;
        }

        .remember input {
            accent-color: #07976f;
            width: 15px;
            height: 15px;
        }

        .submit {
            width: 100%;
            height: 48px;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(100deg, #079a70, #06a779);
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 18px #078f6d2d;
            transition: .15s;
        }

        .submit:hover {
            filter: brightness(.95);
            transform: translateY(-1px);
        }

        .error,
        .success-message {
            border-radius: 9px;
            padding: 11px 13px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .error {
            border: 1px solid #f4c8c3;
            background: #fff5f3;
            color: #a83e34;
        }

        .success-message {
            border: 1px solid #b7ead4;
            background: #edfff6;
            color: #08764f;
        }

        .auth-switch {
            text-align: center;
            color: #718297;
            font-size: 13px;
            margin: 20px 0 0;
        }

        .auth-switch a {
            color: #078966;
            font-weight: 700;
            text-decoration: none;
        }

        .auth-switch a:hover {
            text-decoration: underline;
        }

        .copyright {
            text-align: center;
            font-size: 11px;
            color: #9aa7b4;
            margin-top: 30px;
        }

        @media(max-width: 760px) {
            body {
                padding: 14px;
            }

            .login-shell {
                grid-template-columns: 1fr;
                max-width: 480px;
                min-height: 0;
                border-radius: 18px;
            }

            .visual {
                padding: 22px 25px 20px;
                min-height: 175px;
            }

            .brand {
                font-size: 19px;
            }

            .brand-icon {
                width: 37px;
                height: 37px;
            }

            .pitch {
                margin-top: 25px;
            }

            .pitch h1 {
                font-size: 23px;
                margin-bottom: 6px;
            }

            .pitch p {
                font-size: 13px;
                line-height: 1.5;
            }

            .art,
            .visual-note {
                display: none;
            }

            .form-side {
                padding: 32px 26px 29px;
            }

            .form-wrap h2 {
                font-size: 25px;
            }

            .welcome {
                margin-bottom: 24px;
            }

            .copyright {
                margin-top: 21px;
            }
        }
    </style>
</head>

<body>

<main class="login-shell">

    <!-- BAGIAN VISUAL -->
    <section class="visual">

        <div class="brand">
            <span class="brand-icon">
                <svg viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <path
                        d="M25.9 4.3C14.6 4.1 6.5 8.2 4.8 17.1c-.8 4.4 1.7 8.4 5.9 8.5 8.4.1 14.8-9.9 15.2-21.3Z"
                        fill="white"
                    />
                    <path
                        d="M7.2 27.8c3.1-7.4 8.1-12.7 14.8-16.2"
                        stroke="#08765E"
                        stroke-width="2.2"
                        stroke-linecap="round"
                    />
                </svg>
            </span>

            FinTrack
        </div>

        <div class="pitch">
            <h1>Kelola keuangan,<br>lebih mudah.</h1>

            <p>
                Catat uang masuk dan keluar,
                lalu lihat ringkasannya dalam satu tempat.
            </p>
        </div>

        <div class="art" aria-hidden="true">

            <svg viewBox="0 0 480 300" fill="none"
                xmlns="http://www.w3.org/2000/svg">

                <circle cx="242" cy="154" r="128"
                    fill="#0CA77B" fill-opacity=".13"/>

                <path d="M37 251h398"
                    stroke="#A1EAD5"
                    stroke-opacity=".38"
                    stroke-width="3"
                    stroke-linecap="round"/>

                <path d="M303 245v-58h30v58m16 0v-91h30v91m16 0v-125h30v125"
                    fill="#19C58F"/>

                <path d="M305 168c30-44 58-45 78-62 20-17 37-28 68-31"
                    stroke="#63E5BA"
                    stroke-width="5"
                    stroke-linecap="round"/>

                <path d="m442 66 13 8-12 11"
                    stroke="#63E5BA"
                    stroke-width="5"
                    stroke-linecap="round"
                    stroke-linejoin="round"/>

                <g transform="rotate(-10 176 184)">
                    <rect x="91" y="92" width="143" height="166"
                        rx="18" fill="#BDECE4"/>

                    <rect x="101" y="102" width="123" height="146"
                        rx="13" fill="#F4FFFD"/>

                    <rect x="117" y="117" width="91" height="33"
                        rx="6" fill="#0B4854"/>

                    <path d="M127 132h37"
                        stroke="#6CE2BF"
                        stroke-width="5"
                        stroke-linecap="round"/>

                    <g fill="#287B83">
                        <rect x="117" y="162" width="24" height="22" rx="5"/>
                        <rect x="151" y="162" width="24" height="22" rx="5"/>
                        <rect x="185" y="162" width="24" height="22" rx="5"/>
                        <rect x="117" y="194" width="24" height="22" rx="5"/>
                        <rect x="151" y="194" width="24" height="22" rx="5"/>
                        <rect x="185" y="194" width="24" height="22" rx="5"/>
                    </g>
                </g>

                <ellipse cx="273" cy="245" rx="41" ry="10"
                    fill="#EAAE38"/>

                <path d="M232 229v16c0 8 18 14 41 14s41-6 41-14v-16"
                    fill="#E6A12B"/>

                <ellipse cx="273" cy="229" rx="41" ry="11"
                    fill="#FFD56F"/>

                <ellipse cx="273" cy="211" rx="34" ry="9"
                    fill="#EAAE38"/>

                <path d="M239 198v14c0 6 15 11 34 11s34-5 34-11v-14"
                    fill="#D78E1F"/>

                <ellipse cx="273" cy="198" rx="34" ry="9"
                    fill="#FFE18C"/>

                <ellipse cx="273" cy="182" rx="27" ry="8"
                    fill="#EAAE38"/>

                <path d="M246 171v11c0 5 12 9 27 9s27-4 27-9v-11"
                    fill="#D78E1F"/>

                <ellipse cx="273" cy="171" rx="27" ry="8"
                    fill="#FFE18C"/>

                <path d="M52 69c13-20 29-25 45-20-3 20-17 34-38 35m-4-15c19 9 29 24 31 44"
                    stroke="#79D9BD"
                    stroke-opacity=".7"
                    stroke-width="3"
                    stroke-linecap="round"/>

                <path d="M412 123c10-15 22-18 34-14-2 15-13 25-28 26m-4-11c14 7 21 18 22 33"
                    stroke="#79D9BD"
                    stroke-opacity=".6"
                    stroke-width="3"
                    stroke-linecap="round"/>

            </svg>

        </div>

        <div class="visual-note">
            Catatan keuangan sederhana untuk kegiatan Anda.
        </div>

    </section>


    <!-- BAGIAN FORM -->
    <section class="form-side">

        <div class="form-wrap">

            <h2>
                {{ $isRegister ? 'Buat akun FinTrack' : 'Selamat datang!' }}
            </h2>

            <p class="welcome">
                {{ $isRegister
                    ? 'Daftar untuk mulai mengelola keuangan Anda.'
                    : 'Silakan masuk untuk melanjutkan.' }}
            </p>


            <!-- PESAN SUKSES -->
            @if (session('success'))
                <div class="success-message" role="status">
                    {{ session('success') }}
                </div>
            @endif


            <!-- PESAN ERROR -->
            @if ($errors->any())
                <div class="error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif


            <!-- FORM LOGIN DAN REGISTER -->
            <form method="POST"
                action="{{ $isRegister
                    ? route('register.store')
                    : route('login.authenticate') }}">

                @csrf


                <!-- NAMA LENGKAP -->
                @if($isRegister)

                    <div class="field">

                        <label for="name">Nama lengkap</label>

                        <div class="input-wrap">

                            <svg viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.8">

                                <circle cx="12" cy="8" r="4"/>
                                <path d="M5 21a7 7 0 0 1 14 0"/>

                            </svg>

                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                placeholder="Nama lengkap"
                                autocomplete="name"
                                required
                                autofocus
                            >

                        </div>

                    </div>

                @endif


                <!-- EMAIL -->
                <div class="field">

                    <label for="email">Alamat email</label>

                    <div class="input-wrap">

                        <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke-width="1.8">

                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m4 7 8 6 8-6"/>

                        </svg>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            autocomplete="{{ $isRegister ? 'email' : 'username' }}"
                            required
                            @unless($isRegister) autofocus @endunless
                        >

                    </div>

                </div>


                <!-- PASSWORD -->
                <div class="field">

                    <label for="password">Kata sandi</label>

                    <div class="input-wrap">

                        <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke-width="1.8">

                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/>

                        </svg>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="{{ $isRegister
                                ? 'Minimal 8 karakter'
                                : 'Masukkan kata sandi' }}"
                            autocomplete="{{ $isRegister
                                ? 'new-password'
                                : 'current-password' }}"
                            required
                        >

                        <button
                            class="show-pass"
                            type="button"
                            aria-label="Tampilkan kata sandi"
                            onclick="togglePassword('password', this)"
                        >
                            ◉
                        </button>

                    </div>

                </div>


                <!-- KONFIRMASI PASSWORD -->
                @if($isRegister)

                    <div class="field">

                        <label for="password_confirmation">
                            Konfirmasi kata sandi
                        </label>

                        <div class="input-wrap">

                            <svg viewBox="0 0 24 24"
                                fill="none"
                                stroke-width="1.8">

                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/>

                            </svg>

                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                placeholder="Ulangi kata sandi"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                class="show-pass"
                                type="button"
                                aria-label="Tampilkan konfirmasi kata sandi"
                                onclick="togglePassword('password_confirmation', this)"
                            >
                                ◉
                            </button>

                        </div>

                    </div>

                @else

                    <!-- INGAT SAYA -->
                    <label class="remember">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >

                        Ingat saya di perangkat ini

                    </label>

                @endif


                <!-- TOMBOL SUBMIT -->
                <button class="submit" type="submit">

                    {{ $isRegister ? 'Buat akun' : 'Masuk' }}

                </button>

            </form>


            <!-- PINDAH LOGIN / REGISTER -->
            <p class="auth-switch">

                @if($isRegister)

                    Sudah punya akun?
                    <a href="{{ route('login') }}">Masuk</a>

                @else

                    Belum punya akun?
                    <a href="{{ route('register') }}">Daftar</a>

                @endif

            </p>


            <!-- COPYRIGHT -->
            <div class="copyright">
                © {{ date('Y') }} FinTrack. Semua hak dilindungi.
            </div>

        </div>

    </section>

</main>


<!-- JAVASCRIPT TAMPILKAN PASSWORD -->
<script>
    function togglePassword(id, button) {
        const input = document.getElementById(id);

        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            button.setAttribute('aria-label', 'Sembunyikan kata sandi');
        } else {
            input.type = 'password';
            button.setAttribute('aria-label', 'Tampilkan kata sandi');
        }
    }
</script>

</body>
</html>
