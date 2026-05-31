<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <title>SIMAPP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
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
    <a href="{{route("home")}}" class="text-dark"><i class="fas fa-home h2"></i></a>
</div>

<section class="my-5 pt-sm-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="home-wrapper">
                    <div class="mb-5">
                        <a href="{{route("home")}}" class="d-block auth-logo">
                            <img src="{{asset("assets\images\logo\pg_logo_header.png")}}" alt="" style="width: 30%;" class="auth-logo-dark mx-auto">
                            <img src="{{asset("assets\images\logo\pg_logo_header.png")}}" alt="" style="width: 30%;" class="auth-logo-light mx-auto">
                        </a>
                    </div>


                    <div class="row justify-content-center">
                        <div class="col-sm-4">
                            <div class="maintenance-img">
                                <img src="{{asset("assets/images/maintenance.svg")}}" alt="" class="img-fluid mx-auto d-block">
                            </div>
                        </div>
                    </div>
                    <h3 class="mt-5">Maaf, sistem sedang dalam perbaikan!!</h3>
                    <p>Silakan kembali beberapa saat lagi.</p>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="card mt-4 maintenance-box">
                                <div class="card-body">
                                    <i class="bx bx-broadcast mb-4 h1 text-primary"></i>
                                    <h5 class="font-size-15 text-uppercase">Mengapa Situs Down?</h5>
                                    <p class="text-muted mb-0">Terdapat beberapa perbaikan yang harus kami ditangani demi menunjang pelayanan terbaik yang akan kami berikan.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card mt-4 maintenance-box">
                                <div class="card-body">
                                    <i class="bx bx-time-five mb-4 h1 text-primary"></i>
                                    <h5 class="font-size-15 text-uppercase">
                                        Apa itu "Downtime"?</h5>
                                    <p class="text-muted mb-0">Istilah untuk menunjukan waktu di mana komputer atau sistem TI tidak tersedia, offline atau tidak beroperasi.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card mt-4 maintenance-box">
                                <div class="card-body">
                                    <i class="bx bx-user-voice mb-4 h1 text-primary"></i>
                                    <h5 class="font-size-15 text-uppercase">
                                        Apakah anda memiliki kendala?</h5>
                                    <p class="text-muted mb-0">Jika anda memiliki kendala, segeralah menghubungi pihak <strong>HelpDesk</strong> dengan alamat:<a
                                            href="mailto:no-reply@domain.com"
                                            class="text-decoration-underline"> HelpDesk.com</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end row -->
                </div>
            </div>
        </div>
    </div>
</section>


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
