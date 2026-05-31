<!doctype html>
<html lang="en">



<head>

    <meta charset="utf-8" />
    <title>SIMAPP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets\images\logo\SIMAPP2_S.png') }}">

    <!-- DataTables -->
    <link href="{{ asset('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link rel="stylesheet" type="text/css" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" />

    <!-- Responsive datatable examples -->
    <link href="{{ asset('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}"
        rel="stylesheet" type="text/css" />

    <link href='{{ asset('assets/libs/sweetalert2/sweetalert2.min.css') }}' rel='stylesheet' type='text/css' />

    <!-- Bootstrap Css -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <!-- Or for RTL support -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" />

    {{-- <link href="{{ asset("assets/libs/select2/css/select2.min.css") }}" rel="stylesheet" /> --}}
    <link href="{{ asset('assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css') }}" rel="stylesheet"
        type="text/css">
    <link href="{{ asset('assets/libs/spectrum-colorpicker2/spectrum.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/libs/bootstrap-timepicker/css/bootstrap-timepicker.min.css') }}" rel="stylesheet"
        type="text/css">
    <link href="{{ asset('assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link rel="stylesheet" href="{{ asset('assets/libs/%40chenfengyuan/datepicker/datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/toastr/build/toastr_custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fixedColumn.dataTables.css') }}">

    <!-- Plugins css -->
    <link href="{{ asset('assets/libs/dropzone/min/dropzone.min.css') }}" rel="stylesheet" type="text/css" />

    <script src="{{ asset('assets/libs/toastr/build/toastr_custom_min.js') }}"></script>
    <script src="{{ asset('assets/libs/toastr/build/toastr_custom.js') }}"></script>
    <style>
        /* .select2-container {
        width: 100% !important;
      } */
        .dataTables_wrapper .dataTables_filter {
            float: right;
            text-align: right;
            visibility: hidden;
        }

        .btn.btn-secondary.buttons-pdf.buttons-html5.btn-sm.btn-primarybtn.buttons-copy {
            font-size: 14px !important;
        }
    </style>

    @yield('css')

</head>

<body data-sidebar="dark">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <header id="page-topbar">
            <div class="navbar-header">
                <div class="d-flex">
                    <!-- LOGO -->
                    <div class="navbar-brand-box" style="background-color: white">
                        <a href="{{ route('home') }}" class="logo logo-dark">
                            <span class="logo-sm">
                                <img src="{{ asset('assets\images\logo\SIMAPP2_S.png') }}" alt=""
                                    height="25">
                            </span>
                            <span class="logo-lg">
                                <img src="{{ asset('assets\images\logo\SIMAPP2.png') }}" alt="" height="17">
                            </span>
                        </a>
                        <a href="{{ route('home') }}" class="logo logo-light">
                            <span class="logo-sm">
                                <img src="{{ asset('assets\images\logo\SIMAPP2_S.png') }}" alt=""
                                    height="25">
                            </span>
                            <span class="logo-lg">
                                <img src="{{ asset('assets\images\logo\SIMAPP2.png') }}" style="width: 70%;">
                            </span>
                        </a>
                    </div>

                    <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect"
                        id="vertical-menu-btn">
                        <i class="fa fa-fw fa-bars"></i>
                    </button>

                    <!-- App Search-->
                    <div class="dropdown dropdown-mega-menu-lg d-none d-lg-block ms-2">
                        <button type="button" class="btn header-item waves-effect" data-bs-toggle="dropdown"
                            aria-haspopup="false" aria-expanded="false">
                            <span key="t-megamenu">Panduan Aplikasi</span>
                            <i class="mdi mdi-chevron-down"></i>
                        </button>
                        <div class="dropdown-menu dropdown-megamenu">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h5 class="font-size-14 mt-0" key="t-ui-components">Panduan Aplikasi</h5>
                                            <ul class="list-unstyled megamenu-list">
                                                <li>
                                                    <a href="{{ route('view-pdf', ['guide', 'User Manual SIMAPP.pdf']) }}"
                                                        target="_blank" key="t-lightbox">User Manual</a>
                                                </li>
                                                <li>
                                                    <a href="javascript:void(0);" key="t-lightbox">Formulir BRD</a>
                                                </li>
                                                <li>
                                                    <a href="javascript:void(0);" key="t-lightbox">Formulir BAST</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <div>
                                                <img src="assets/images/megamenu-img.png" alt=""
                                                    class="img-fluid mx-auto d-block">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="d-flex">

                    <div class="dropdown d-inline-block d-lg-none ms-2">
                        <button type="button" class="btn header-item noti-icon waves-effect"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-file bx-burst"></i>
                            <span class="badge bg-danger rounded-pill p-0"><i
                                    class="bx bx-cloud-download font-size-13 text-white "></i></span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">

                            <!-- item-->
                            <a class="dropdown-item"
                                href="{{ route('view-pdf', ['guide', 'User Manual SIMAPP.pdf']) }}" target="_blank">
                                <i
                                    class="bx bx-file bx-tada bg-primary rounded-circle font-size-16 align-middle me-1 p-1 text-white"></i>
                                <span key="t-profile">User Manual</span>
                            </a>
                            <a class="dropdown-item" href="#">
                                <i
                                    class="bx bx-file bx-tada bg-info rounded-circle font-size-16 align-middle me-1 p-1 text-white"></i>
                                <span key="t-profile">Formulir BRD</span>
                            </a>
                            <a class="dropdown-item" href="#">
                                <i
                                    class="bx bx-file bx-tada bg-success rounded-circle font-size-16 align-middle me-1 p-1 text-white"></i>
                                <span key="t-profile">Formulir BAST</span>
                            </a>

                        </div>
                    </div>

                    <div class="dropdown d-inline-block">
                        <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            @if (isset(auth()->user()->pegawai->foto))
                                <img class="rounded-circle header-profile-user"
                                    src="{{ asset('assets/images/users/users_null.png') }}" alt="Header Avatar">
                            @else
                                <img class="rounded-circle header-profile-user"
                                    src="{{ isset(auth()->user()->pegawai->foto) ? auth()->user()->pegawai->foto : '' }}"
                                    alt="Header Avatar"
                                    onerror="this.onerror=null;this.src='{{ asset('assets/images/users/users_null.png') }}'">
                            @endif
                            <span class="d-none d-xl-inline-block ms-1"
                                key="t-henry">{{ isset(auth()->user()->nama) ? auth()->user()->nama : '' }}</span>
                            <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                data-bs-target="#ganti_password"><i
                                    class="bx bx-lock-alt font-size-16 align-middle me-1"></i> <span
                                    key="t-profile">Ganti Password</span></a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="{{ route('logout') }}"><i
                                    class="bx bx-power-off font-size-16 align-middle me-1 text-danger"></i> <span
                                    key="t-logout">Logout</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- ========== Left Sidebar Start ========== -->
        @include('layouts.leftbar')
        <!-- Left Sidebar End -->



        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->

        @yield('content')
        <div id="{{ __('ganti_password') }}" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="myModalLabel">Ganti Password</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div>
                            <div class="form-group mb-4">
                                <label for="input-date1">New Password</label>
                                <div class="input-group auth-pass-inputgroup">
                                    <input type="password" id="pass" minlength="8" name="n_pass"
                                        class="form-control" placeholder="Masukkan Kata Sandi" aria-label="Password"
                                        aria-describedby="password-addon" required>
                                    <button class="btn btn-info" type="button" id="password-addon"><i
                                            class="mdi mdi-eye-outline"></i></button>
                                </div>

                            </div>
                            <div class="form-group mb-4">
                                <label for="input-date1">Confirm New Password</label>
                                <div class="input-group auth-pass-inputgroup">
                                    <input type="password" id="pass_valid" minlength="8" name="c_n_pass"
                                        class="form-control" placeholder="Konfirmasi Kata Sandi" required>
                                    <button class="btn btn-info" type="button" id="pd1"><i id="icon"
                                            class="mdi mdi-eye-outline"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="btn_back" type="button" class="btn btn-danger waves-effect"
                            data-bs-dismiss="modal">Kembali</button>
                        <button id="btn_simpan" type="button" class="btn btn-primary waves-effect waves-light">Simpan</button>
                        <button style="display: none;" disabled type="button" id="submit_loading"
                            class="btn btn-primary waves-effect waves-light">
                            <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading.......
                        </button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Right Sidebar -->
    @include('layouts.rightbar')
    <!-- /Right-bar -->

    <!-- Right bar overlay-->
    {{-- <div class="rightbar-overlay"></div> --}}

    <!-- JAVASCRIPT -->
    <script type="text/javascript">
        const togglePassword = document.getElementById("pd1");
        const validasi = document.getElementById("pass_valid");
        const icon = document.getElementById("icon");

        $('#pd1').on("click", function() {
            // toggle the type attribute
            const type = validasi.getAttribute("type") === "password" ? "text" : "password";
            if (type === 'text') {
                icon.className = 'mdi mdi-eye-off-outline';
                // mdi-eye-off-outline
            } else {
                icon.className = 'mdi mdi-eye-outline';
            }
            validasi.setAttribute("type", type);

            // toggle the icon
            // this.classList.toggle("bi-eye");
        });

        $("#btn_simpan").on("click", function() {
            var pass = document.getElementById('pass').value;
            var validasi = document.getElementById('pass_valid').value;

            var cek_pass = pass.toLowerCase();
            var cek_validasi = validasi.toLowerCase();

            if(cek_pass === cek_validasi){
                if (cek_pass !== 'petrokimia1' && cek_validasi !== 'petrokimia1'){
                    var error = checkPassword(pass);
                    if (error === 'valid'){
                        $.ajax({
                            method: "POST",
                            url: "{{ route('change_pass', auth()->user()->nik) }}",
                            data: {
                                "n_pass": pass,
                                "c_n_pass": validasi,
                                "_token": "{{ csrf_token() }}",
                            },
                            success: function(respon) {
                                if (respon.data == true) {
                                    $("#ganti_password").modal("hide");
                                    toastr.success("Berhasil", "Password Berhasil Diubah");
                                } else {
                                    toastr.error("Failed!", "Password Gagal Diubah");
                                }
                            }
                        })
                    }else {
                        toastr.error(error, "Password Gagal Diubah");
                    }
                }else {
                    toastr.error("Password Tidak Boleh Petrokimia1", "Password Gagal Diubah");
                }
            }else {
                toastr.error("Password Tidak Sesuai", "Password Gagal Diubah");
            }


        })

        function checkPassword(password) {
            // Cek panjang password minimal 8 karakter
            if (password.length < 8) {
                return "Password minimal harus 8 karakter.";
            }

            // Cek apakah password mengandung huruf kecil, huruf besar, angka, dan simbol
            const hasLowerCase = /[a-z]/.test(password);
            const hasUpperCase = /[A-Z]/.test(password);
            const hasNumber = /\d/.test(password);
            const hasSymbol = /[^a-zA-Z0-9]/.test(password);

            if (!hasLowerCase) {
                return "Password harus mengandung setidaknya satu huruf kecil.";
            }

            if (!hasUpperCase) {
                return "Password harus mengandung setidaknya satu huruf besar.";
            }

            if (!hasNumber) {
                return "Password harus mengandung setidaknya satu angka.";
            }

            if (!hasSymbol) {
                return "Password harus mengandung setidaknya satu simbol.";
            }

            // Jika semua kondisi terpenuhi, password valid
            return 'valid';
        }
    </script>

    <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"
        integrity="sha256-VazP97ZCwtekAsvgPBSUwPFKdrwD3unUfSGVYrahUqU=" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.full.min.js"></script>

    <!-- Required datatable js -->
    <script src="{{ asset('assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    {{-- <script src="https://cdn.datatables.net/fixedheader/3.2.4/js/fixedHeader.bootstrap4.min.js"></script> --}}
    <script src="{{ asset('assets/libs/datatables.net-bs4/js/dataTables.cellEdit.js') }}"></script>
    <!-- Buttons examples -->
    <script src="{{ asset('vendor/datatables/buttons.server-side.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/libs/jszip/jszip.min.js') }}"></script>
    <script src="{{ asset('assets/libs/pdfmake/build/pdfmake.min.js') }}"></script>
    <script src="{{ asset('assets/libs/pdfmake/build/vfs_fonts.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-buttons/js/buttons.colVis.min.js') }}"></script>

    <!-- Responsive examples -->
    <script src="{{ asset('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <!-- Datatable init js -->
    <script src="{{ asset('assets/js/pages/datatables.init.js') }}"></script>

    <!-- Sweet Alerts js -->
    <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/dataTables.fixedHeader.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/jquery.doubleScroll.js') }}"></script>
    <script src="{{ asset('assets/js/datatableRowGroup.js') }}"></script>
    <script src="{{ asset('assets/libs/dropzone/min/dropzone.min.js') }}"></script>
    @yield('js')
    <!-- App js -->
    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script>
        $("div.data_test").on('scroll', function() {
            console.log('data');
        });
    </script>
</body>

</html>
