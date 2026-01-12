<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <!--===============================================================================================-->
    <link rel="icon" type="image/png" href="{{ url('public/login/images/icons/favicon.ico') }}">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ url('public/login/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('public/login/fonts/font-awesome-4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('public/login/vendor/animate/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('public/login/vendor/css-hamburgers/hamburgers.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('public/login/vendor/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('public/login/css/util.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('public/login/css/main.css') }}">
    <!--===============================================================================================-->
</head>

<body>

    <div class="limiter">
        <div class="container-login100">
            <div class="wrap-login100">

                <!-- Gambar Samping -->
                <div class="login100-pic js-tilt" data-tilt>
                    <img src="{{ url('public/login/images/img-01.png') }}" alt="Login Image">
                </div>

                <!-- Form Login -->
                <form class="login100-form validate-form" method="POST" action="{{ route('admin.login.post') }}">
                    @csrf
                    <span class="login100-form-title mb-4">
                        Admin Login
                    </span>

                    <!-- Username -->
                    <div class="wrap-input100 validate-input" data-validate="Username is required">
                        <input class="input100" type="text" name="username" placeholder="Username" required>
                        <span class="focus-input100"></span>
                        <span class="symbol-input100">
                            <i class="fa fa-user" aria-hidden="true"></i>
                        </span>
                    </div>

                    <!-- Password -->
                    <div class="wrap-input100 validate-input" data-validate="Password is required">
                        <input class="input100" type="password" name="password" placeholder="Password" required>
                        <span class="focus-input100"></span>
                        <span class="symbol-input100">
                            <i class="fa fa-lock" aria-hidden="true"></i>
                        </span>
                    </div>

                    <!-- Pesan Error -->
                    @if (session('error'))
                        <div class="alert alert-danger text-center mt-3">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Tombol Login -->
                    <div class="container-login100-form-btn mt-3">
                        <button type="submit" class="login100-form-btn">Login</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!--===============================================================================================-->
    <script src="{{ url('public/login/vendor/jquery/jquery-3.2.1.min.js') }}"></script>
    <script src="{{ url('public/login/vendor/bootstrap/js/popper.js') }}"></script>
    <script src="{{ url('public/login/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ url('public/login/vendor/select2/select2.min.js') }}"></script>
    <script src="{{ url('public/login/vendor/tilt/tilt.jquery.min.js') }}"></script>
    <script>
        $('.js-tilt').tilt({ scale: 1.1 });
    </script>
    <script src="{{ url('public/login/js/main.js') }}"></script>
    <!--===============================================================================================-->

</body>
</html>
