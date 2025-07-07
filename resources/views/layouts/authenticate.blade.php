<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <title>@yield('title')</title>
    <link rel="icon" href="{{ asset('images/logo_tm.png') }}"/>
    
    <link rel="stylesheet" type="text/css" href="{{ asset('css/all.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>

    
    <style>
        @font-face {
            font-family: Open Sans;
        }
    </style>

    <style type="text/css">
        :root {
            --background: #D2D6DF;
        }

        html, body {
            height: 100%;
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .login-page {
            background: var(--background);
            background-image: url('/images/bg_login.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            text-align: center;
            align-content: center;
        }

        .swal2-popup {
            font-size: 1.6rem !important;
        }

        h3 {
            text-align: left;
        }

    </style>
</head>
<body class="login-page">
    <div class="login-pf-page">
        <d  iv class="container-fluid">
            <div class="row">
                <div class="col-sm-9 col-sm-offset-2 col-md-6 col-md-offset-4 col-lg-6 col-lg-offset-3">
                    <header class="login-pf-page-header">
                    </header>
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
<script src="{{ asset('js/patternfly.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>

</script>
@yield('script')
</body>
</html>