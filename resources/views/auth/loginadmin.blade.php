<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Login Admin | TEPAT</title>


    {{-- =====================================================
         FONT
    ====================================================== --}}

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">


    {{-- =====================================================
         BOOTSTRAP ICON
    ====================================================== --}}

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">


    {{-- =====================================================
         ADMINLTE
    ====================================================== --}}

    <link
        rel="stylesheet"
        href="{{ asset('assets/adminlte/css/adminlte.css') }}">


    <style>
        * {
            box-sizing: border-box;
        }


        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
        }


        body {

            font-family:
                "Source Sans 3",
                Arial,
                sans-serif;

            background: #f1f4f8;

            color: #1e293b;

        }


        /* ==================================================
           HALAMAN LOGIN
        ================================================== */

        .admin-login-page {

            min-height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 30px 20px;

            background:
                linear-gradient(180deg,
                    #f4f7fb 0%,
                    #edf1f6 100%);

        }


        /* ==================================================
           CONTAINER
        ================================================== */

        .admin-login-container {

            width: 100%;

            max-width: 430px;

            display: flex;

            flex-direction: column;

            align-items: center;

        }


        /* ==================================================
           LOGO
        ================================================== */

        .brand-section {

            text-align: center;

            margin-bottom: 28px;

        }


        .brand-logo {

            width: 78px;

            height: 78px;

            object-fit: contain;

            margin-bottom: 12px;

        }


        .brand-title {

            margin: 0;

            font-size: 40px;

            line-height: 1;

            font-weight: 700;

            letter-spacing: 1.5px;

            color: #174a9c;

        }


        .brand-subtitle {

            margin-top: 9px;

            font-size: 15px;

            line-height: 1.2;

            font-weight: 600;

            letter-spacing: 0;

            color: #737b87;

        }

        /* ==================================================
           ADMIN BADGE
        ================================================== */

        .admin-badge {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            margin-top: 9px;

            padding: 5px 11px;

            border-radius: 20px;

            background: #e8f0ff;

            color: #174a9c;

            font-size: 11px;

            font-weight: 700;

        }


        .admin-badge i {

            font-size: 12px;

        }


        /* ==================================================
           LOGIN CARD
        ================================================== */

        .login-card {

            width: 100%;

            background: #ffffff;

            border-radius: 25px;

            padding: 30px;

            box-shadow:
                0 12px 35px rgba(31, 41, 55, 0.08);

            border: 1px solid rgba(226, 232, 240, 0.7);

        }


        /* ==================================================
           TITLE
        ================================================== */

        .login-title {

            margin: 0;

            font-size: 27px;

            font-weight: 800;

            color: #171717;

        }


        .login-subtitle {

            margin-top: 5px;

            margin-bottom: 25px;

            font-size: 14px;

            color: #8a919c;

        }


        /* ==================================================
           LABEL
        ================================================== */

        .form-label {

            display: block;

            margin-bottom: 8px;

            font-size: 13px;

            font-weight: 600;

            color: #555d68;

        }


        /* ==================================================
           INPUT
        ================================================== */

        .input-wrapper {

            position: relative;

            margin-bottom: 17px;

        }


        .input-wrapper input {

            width: 100%;

            height: 52px;

            padding:

                0 50px 0 49px;

            border-radius: 16px;

            border: 1px solid #e5eaf1;

            outline: none;

            background: #f8fafc;

            color: #27364d;

            font-size: 14px;

            transition: all .2s ease;

        }


        .input-wrapper input:focus {

            border-color: #1e5bb5;

            background: #ffffff;

            box-shadow:
                0 0 0 3px rgba(30, 91, 181, .08);

        }


        /* ==================================================
           LEFT ICON
        ================================================== */

        .input-icon {

            position: absolute;

            left: 18px;

            top: 50%;

            transform: translateY(-50%);

            color: #3b6db4;

            font-size: 18px;

            z-index: 2;

        }


        /* ==================================================
           PASSWORD TOGGLE
        ================================================== */

        .password-toggle {

            position: absolute;

            right: 15px;

            top: 50%;

            transform: translateY(-50%);

            border: none;

            background: transparent;

            color: #8a919c;

            cursor: pointer;

            font-size: 17px;

            padding: 5px;

        }


        .password-toggle:hover {

            color: #174a9c;

        }


        /* ==================================================
           REMEMBER
        ================================================== */

        .remember-row {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-top: 2px;

            margin-bottom: 20px;

        }


        .remember-left {

            display: flex;

            align-items: center;

            gap: 8px;

        }


        .remember-left input {

            width: 17px;

            height: 17px;

            accent-color: #174a9c;

        }


        .remember-left label {

            margin: 0;

            font-size: 13px;

            color: #737b87;

        }


        /* ==================================================
           BUTTON
        ================================================== */

        .login-button {

            width: 100%;

            height: 52px;

            border: none;

            border-radius: 16px;

            background:
                linear-gradient(135deg,
                    #174a9c,
                    #1559b5);

            color: white;

            font-size: 15px;

            font-weight: 700;

            cursor: pointer;

            box-shadow:
                0 8px 18px rgba(23, 74, 156, .20);

            transition:
                transform .2s ease,
                box-shadow .2s ease;

        }


        .login-button:hover {

            transform: translateY(-1px);

            box-shadow:
                0 11px 22px rgba(23, 74, 156, .27);

        }


        .login-button:active {

            transform: translateY(0);

        }


        .login-button i {

            margin-right: 8px;

        }


        /* ==================================================
           ERROR
        ================================================== */

        .login-alert {

            margin-bottom: 18px;

            padding: 11px 13px;

            border-radius: 12px;

            background: #fff1f2;

            border: 1px solid #fecdd3;

            color: #be123c;

            font-size: 13px;

        }


        /* ==================================================
           FOOTER
        ================================================== */

        .login-footer {

            text-align: center;

            margin-top: 25px;

            color: #9aa1ac;

            font-size: 12px;

        }


        .login-footer .version {

            margin-bottom: 4px;

        }


        /* ==================================================
           MOBILE
        ================================================== */

        @media (max-width: 480px) {

            .admin-login-page {

                padding: 22px 18px;

                align-items: center;

            }


            .brand-logo {

                width: 70px;

                height: 70px;

            }


            .brand-title {

                font-size: 30px;

                font-weight: 900;

                letter-spacing: 1.5px;

            }


            .login-card {

                padding: 25px 20px;

                border-radius: 23px;

            }


            .login-title {

                font-size: 25px;

            }

        }
    </style>

</head>


<body>


    <div class="admin-login-page">


        <div class="admin-login-container">


            {{-- =================================================
             LOGO TEPAT
        ================================================== --}}

            <div class="brand-section">


                <img
                    src="{{ asset('assets/img/login/logoTtepat2.png') }}"
                    class="brand-logo"
                    alt="Logo TEPAT">


                <h1 class="brand-title">

                    TEPAT

                </h1>


                <div class="brand-subtitle">

                    Tebet Presensi Akurat

                </div>


                <div class="admin-badge">

                    <i class="bi bi-shield-lock-fill"></i>

                    Administrator

                </div>


            </div>



            {{-- =================================================
             LOGIN CARD
        ================================================== --}}

            <div class="login-card">


                <h2 class="login-title">

                    Welcome

                </h2>


                <div class="login-subtitle">

                    Sign in to your administrator account

                </div>



                {{-- =================================================
                 ERROR
            ================================================== --}}

                @if(session('warning'))

                <div class="login-alert">

                    <i class="bi bi-exclamation-circle me-1"></i>

                    {{ session('warning') }}

                </div>

                @endif


                @if($errors->any())

                <div class="login-alert">

                    <i class="bi bi-exclamation-triangle me-1"></i>

                    {{ $errors->first() }}

                </div>

                @endif



                {{-- =================================================
                 FORM
            ================================================== --}}

                <form
                    action="{{ url('/prosesloginadmin') }}"
                    method="POST">

                    @csrf



                    {{-- EMAIL --}}

                    <label
                        class="form-label"
                        for="loginEmail">

                        Email Administrator

                    </label>


                    <div class="input-wrapper">


                        <i class="bi bi-person input-icon"></i>


                        <input
                            type="text"
                            id="loginEmail"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email administrator"
                            autocomplete="username"
                            required>


                    </div>



                    {{-- PASSWORD --}}

                    <label
                        class="form-label"
                        for="loginPassword">

                        Password

                    </label>


                    <div class="input-wrapper">


                        <i class="bi bi-lock input-icon"></i>


                        <input
                            type="password"
                            id="loginPassword"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required>


                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword()">

                            <i
                                id="passwordIcon"
                                class="bi bi-eye">
                            </i>

                        </button>


                    </div>



                    {{-- REMEMBER --}}

                    <div class="remember-row">

                        <div class="remember-left">

                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                                value="1">


                            <label for="remember">

                                Ingat saya

                            </label>

                        </div>

                    </div>



                    {{-- BUTTON --}}

                    <button
                        type="submit"
                        class="login-button">

                        <i class="bi bi-box-arrow-in-right"></i>

                        Masuk

                    </button>


                </form>


            </div>



            {{-- =================================================
             FOOTER
        ================================================== --}}

            <div class="login-footer">

                <div class="version">

                    Version 1.0.0

                </div>

                <div>

                    © {{ date('Y') }}

                </div>

            </div>


        </div>

    </div>



    <script>
        function togglePassword() {

            const password =
                document.getElementById('loginPassword');

            const icon =
                document.getElementById('passwordIcon');


            if (password.type === 'password') {

                password.type = 'text';

                icon.classList.remove('bi-eye');

                icon.classList.add('bi-eye-slash');

            } else {

                password.type = 'password';

                icon.classList.remove('bi-eye-slash');

                icon.classList.add('bi-eye');

            }

        }
    </script>


</body>

</html>