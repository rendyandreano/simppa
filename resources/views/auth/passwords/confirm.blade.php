<!doctype html>
<html lang="en">


<!-- Mirrored from themesbrand.com/skote-django/layouts/auth-login.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 01 Jul 2021 15:31:22 GMT -->
<head>

    <meta charset="utf-8" />
    <title>SIMAPP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets\images\logo\SIMAPP2_S.png') }}">

    <!-- Bootstrap Css -->
    <link href="{{asset('assets/css/bootstrap.min.css')}}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{asset('assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{asset('assets/css/app.min.css')}}" id="app-style" rel="stylesheet" type="text/css" />

</head>

<body>
<div class="account-pages my-5 pt-sm-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 col-xl-5">
                <div class="card overflow-hidden">
                    <div class="bg-primary bg-soft">
                        <div class="row">
                            <div class="col-7">
                                <div class="text-primary p-4">
                                    <h5 class="text-primary">Ganti Password</h5>
                                    <p>Harap segera memperbarui password </p>
                                </div>
                            </div>
                            <div class="col-5 align-self-end">
                                <img src="{{asset('assets/images/profile-img.png')}}" alt="" class="img-fluid">
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="auth-logo">
                            <a href="#" class="auth-logo-light">
                                <div class="avatar-md profile-user-wid mb-4">
                                            <span class="avatar-title rounded-circle bg-light">
                                                <img src="{{asset('assets/images/logo-light.svg')}}" alt="" class="rounded-circle" height="34">
                                            </span>
                                </div>
                            </a>

                            <a href="#" class="auth-logo-dark">
                                <div class="avatar-md profile-user-wid mb-4">
                                            <span class="avatar-title rounded-circle bg-light">
                                                <img src="{{asset('assets/images/logo.svg')}}" alt="" class="rounded-circle" height="34">
                                            </span>
                                </div>
                            </a>
                        </div>
                        <div class="p-1">
                            <div class="form-group mb-3">
                                <label for="input-date1">New Password</label>
                                <div class="input-group auth-pass-inputgroup">
                                    <input type="password" id="pass" minlength="8" name="n_pass"
                                           class="form-control" placeholder="Masukkan Kata Sandi" aria-label="Password"
                                           aria-describedby="password-addon" required>
                                    <button class="btn btn-info" type="button" id="password-addon"><i
                                            class="mdi mdi-eye-outline"></i></button>
                                </div>

                            </div>
                            <div class="form-group mb-3">
                                <label for="input-date1">Confirm New Password</label>
                                <div class="input-group auth-pass-inputgroup">
                                    <input type="password" id="pass_valid" minlength="8" name="c_n_pass"
                                           class="form-control" placeholder="Konfirmasi Kata Sandi" required>
                                    <button class="btn btn-info" type="button" id="pd1"><i id="icon"
                                                                                           class="mdi mdi-eye-outline"></i></button>
                                </div>
                            </div>

                            <div class="mt-3 d-grid">
                                <button class="btn btn-primary waves-effect waves-light" id="btn_simpan" >Simpan</button>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="mt-2 text-center">

                    <div>
                        <p class="mb-0">©
                            <script>
                                document.write(new Date().getFullYear())
                            </script> Dibuat dengan <i
                                class="mdi mdi-heart text-danger"></i> by <strong>PT PETROKIMIA
                                GRESIK</strong>
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- end account-pages -->

<!-- JAVASCRIPT -->
<script src="{{asset('assets/libs/jquery/jquery.min.js')}}"></script>
<script src="{{asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('assets/libs/metismenu/metisMenu.min.js')}}"></script>
<script src="{{asset('assets/libs/simplebar/simplebar.min.js')}}"></script>
<script src="{{asset('assets/libs/node-waves/waves.min.js')}}"></script>
<script src="{{ asset('assets/libs/toastr/build/toastr_custom.js') }}"></script>
<link rel="stylesheet" href="{{ asset('assets/libs/toastr/build/toastr_custom.css') }}">

<!-- App js -->
<script src="{{asset('assets/js/app.js')}}"></script>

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
                                window.location = '{{route('home')}}';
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
        const hasSymbol
            = /[^a-zA-Z0-9]/.test(password);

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
</body>

</html>
