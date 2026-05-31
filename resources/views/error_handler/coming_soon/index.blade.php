<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <title>SIMAPP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset("assets\images\logo\Petrokimia_Gresik_logo.png")}}">

    <!-- Bootstrap Css -->
    <link href="{{asset("assets/css/bootstrap.min.css")}}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{asset("assets/css/icons.min.css")}}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{asset("assets/css/app.min.css")}}" id="app-style" rel="stylesheet" type="text/css" />

</head>

<body>

<div class="home-btn d-none d-sm-block">
    <a class="btn btn-primary waves-effect waves-light" href="{{route("home")}}">Dashboard</a>
</div>

<div class="my-5 pt-sm-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="text-center">
                    <a href="{{route("home")}}" class="d-block auth-logo">
                        <img src="{{asset("assets\images\logo\SIMAPP2.png")}}" alt="" class="auth-logo-dark mx-auto" style="width: 40%;">

                    </a>
                    <div class="row justify-content-center mt-3">
                        <div class="col-sm-4">
                            <div class="maintenance-img">
                                <img src="{{asset("assets/images/Coming Soon.png")}}" alt="" class="img-fluid mx-auto d-block">
                            </div>
                        </div>
                    </div>
                    <h4 class="mt-3">COMING SOON</h4>
                    <p class="text-muted">Maaf!! Terkait Akses Fitur Telah Kami Batasi.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JAVASCRIPT -->
<script src="{{asset("assets/libs/jquery/jquery.min.js")}}"></script>
<script src="{{asset("assets/libs/bootstrap/js/bootstrap.bundle.min.js")}}"></script>
<script src="{{asset("assets/libs/metismenu/metisMenu.min.js")}}"></script>
<script src="{{asset("assets/libs/simplebar/simplebar.min.js")}}"></script>
<script src="{{asset("assets/libs/node-waves/waves.min.js")}}"></script>

<!-- App js -->
<script src="{{asset("assets/js/app.js")}}"></script>

</body>

</html>
