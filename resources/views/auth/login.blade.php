<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#000000">
    <title>Tepat Presensi</title>
    <meta name="description" content="Mobilekit HTML Mobile UI Kit">
    <meta name="keywords" content="bootstrap 4, mobile template, cordova, phonegap, mobile, html" />
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png')}}" sizes="32x32">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/icon/192x192.png')}}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css')}}">
    <link rel="manifest" href="__manifest.json">
</head>

<body class="bg-white">

    <!-- loader -->
    <div id="loader">
        <div class="spinner-border text-primary" role="status"></div>
    </div>
    <!-- * loader -->


    <!-- App Capsule -->
    <div id="appCapsule" class="login-page">

        <div class="login-wrapper">

            <!-- Logo -->
            <div class="login-logo-area">

                <img src="{{ asset('assets/img/login/logoTtepat2.png') }}" class="login-logo">

                <h1 class="login-title">
                    TEPAT
                </h1>

                <p class="login-subtitle">
                    Tebet Presensi Akurat
                </p>

            </div>

            <!-- Card Login -->

            <div class="login-card">

                <h2>
                    Welcome
                </h2>

                <p class="login-text">
                    Sign in to your account
                </p>

                @if(Session::has('warning'))

                <div class="login-alert">

                    <ion-icon name="warning-outline"></ion-icon>

                    <span>{{ Session::get('warning') }}</span>

                </div>

                @endif

                <form action="/proseslogin" method="POST">

                    @csrf

                    <!-- NIK -->

                    <div class="custom-input">

                        <div class="input-icon">

                            <ion-icon name="person-outline"></ion-icon>

                        </div>

                        <input
                            type="text"
                            name="nik"
                            placeholder="Enter Your Employee ID"
                            autocomplete="off">

                    </div>

                    <!-- PASSWORD -->

                    <div class="custom-input">

                        <div class="input-icon">

                            <ion-icon name="lock-closed-outline"></ion-icon>

                        </div>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter Your Password">

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword()">

                            <ion-icon
                                id="passwordIcon"
                                name="eye-outline">
                            </ion-icon>

                        </button>

                    </div>

                    <button
                        type="submit"
                        class="btn-login">

                        <ion-icon
                            name="log-in-outline">
                        </ion-icon>

                        <span>

                            Masuk

                        </span>

                    </button>

                </form>

            </div>

            <!-- Footer -->

            <div class="login-footer">

                <div class="version">

                    Version 1.0.0

                </div>

                <div class="copyright">

                    © 2026

                </div>

            </div>

        </div>

    </div>


    <script>
        function togglePassword() {

            let input = document.getElementById("password");

            let icon = document.getElementById("passwordIcon");

            if (input.type === "password") {

                input.type = "text";

                icon.setAttribute("name", "eye-off-outline");

            } else {

                input.type = "password";

                icon.setAttribute("name", "eye-outline");

            }

        }
    </script>



    <!-- ///////////// Js Files ////////////////////  -->
    <!-- Jquery -->
    <script src="{{ asset('assets/js/lib/jquery-3.4.1.min.js')}}"></script>
    <!-- Bootstrap-->
    <script src="{{ asset('assets/js/lib/popper.min.js')}}"></script>
    <script src="{{ asset('assets/js/lib/bootstrap.min.js ')}}"></script>
    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@5.0.0/dist/ionicons/ionicons.js"></script>
    <!-- Owl Carousel -->
    <script src="{{ asset('assets/js/plugins/owl-carousel/owl.carousel.min.js ')}}"></script>
    <!-- jQuery Circle Progress -->
    <script src="{{ asset('assets/js/plugins/jquery-circle-progress/circle-progress.min.js')}}"></script>
    <!-- Base Js File -->
    <script src="{{ asset('assets/js/base.js')}}"></script>


</body>

</html>