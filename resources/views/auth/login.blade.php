<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Login</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <style>
        body {
            background-image: url("{{ asset('assets/img/IMG_Background.jpg') }}");
            background-size: cover;
            background-position: center;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .header {
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .logo img {
            height: 40px;
        }

        .card {
            border-radius: 15px;
            border: 1px solid #ced4da;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .card-body {
            padding: 2rem;
        }

        .card-title {
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .form-label {
            font-weight: 500;
        }

        .form-control {
            border-radius: 5px;
            border: 1px solid #ced4da;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(38, 143, 255, 0.25);
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            font-weight: 500;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }

        .alert {
            border-radius: 5px;
            padding: 1rem;
        }

        footer {
            background-color: white;
            border-top: 1px solid #dee2e6;
            padding: 1rem 0;
        }
    </style>

</head>

<body>
    <header id="header" class="header fixed-top d-flex align-items-center">
        <div class="d-flex justify-content-between align-items-center w-100 me-3">
            <a class="logo d-flex align-items-center">
                <img src="{{ asset('assets/img/AstraTech.png') }}" alt="">
            </a>

            <a href="{{ route('halaman.awal') }}" class="btn btn-primary ms-auto">
                Landing Page
            </a>
        </div>
    </header>

    <div class="container d-flex justify-content-center align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title text-center">Login</h5>

                            <!-- Display success and error messages if any -->
                            @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif

                            <!-- Vertical Form -->
                            <form class="row g-3" action="{{ route('login') }}" method="POST">
                                @csrf
                                <div class="col-12">
                                    <label for="inputName" class="form-label">Email <span style="color:red">*
                                            @error('email') {{ $message }} @enderror</span></label>
                                    <input type="text" class="form-control" id="email" name="email"
                                        value="{{ Session::get('email') }}">
                                </div>
                                <div class="col-12">
                                    <label for="inputPassword" class="form-label">Password <span style="color:red">*
                                            @error('password') {{ $message }} @enderror</span></label>
                                    <input type="password" class="form-control" id="password" name="password">
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary">Login</button>
                                </div>
                            </form><!-- Vertical Form -->
                            <br>
                            <!-- Include link to register -->
                            <span>Don't have an account yet? <a href="{{ route('register') }}">Click here.</a></span>
                            <br>
                            <br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ======= Footer ======= -->
    <div class="mt-5" style="background-color: white; width: 100%; position: fixed; left: 0; bottom: 0;">
        <div class="container-fluid">
            <footer class="d-flex flex-wrap pt-3 pb-3 border-top">
                Copyright &copy; @php echo date('Y') @endphp - Marwah Luthfiatun Nisa
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    @if (Session::has('error'))
    <script>
        console.log('Error');
        Swal.fire({
            title: 'Failed',
            text: `{{ Session::get('error') }}`,
            icon: 'error'
        });
    </script>
    @endif

    @if (Session::has('successLogout'))
    <script>
        console.log('Success');
        Swal.fire({
            title: 'Pesan',
            text: `{{ Session::get('successLogout') }}`,
            icon: 'success'
        });
    </script>
    @endif

</body>

</html>