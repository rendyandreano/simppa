<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <title>SAOI.ID</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset("assets/images/favicon.ico")}}">

    <!-- DataTables -->
    <link href="{{asset("assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css")}}" rel="stylesheet" type="text/css" />
    <link href="{{asset("assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css")}}" rel="stylesheet" type="text/css" />

    <!-- Responsive datatable examples -->
    <link href="{{asset("assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css")}}" rel="stylesheet" type="text/css" />


    <!-- Bootstrap Css -->
    <link href="{{asset("assets/css/bootstrap.min.css")}}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{asset("assets/css/icons.min.css")}}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{asset("assets/css/app.min.css")}}" id="app-style" rel="stylesheet" type="text/css" />
    @yield("css")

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
                    <a href="{{route("home")}}" class="logo logo-dark">
                        <span class="logo-sm">
                            <img src="{{asset("assets\images\logo\Petrokimia_Gresik_logo.png")}}" alt="" height="25">
                        </span>
                        <span class="logo-lg">
                            <img src="{{asset("assets\images\logo\PG logo.png")}}" alt="" height="17">
                        </span>
                    </a>
                    <a href="{{route("home")}}" class="logo logo-light">
                        <span class="logo-sm">
                            <img src="{{asset("assets\images\logo\Petrokimia_Gresik_logo.png")}}" alt="" height="25">
                        </span>
                        <span class="logo-lg">
                            <img src="{{asset("assets\images\logo\PG logo.png")}}" style="width: 70%;">
                        </span>
                    </a>
                </div>

                <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect" id="vertical-menu-btn">
                    <i class="fa fa-fw fa-bars"></i>
                </button>

                <!-- App Search-->
                <form class="app-search d-none d-lg-block">
                    <div class="position-relative">
                        <input type="text" class="form-control" placeholder="Search...">
                        <span class="bx bx-search-alt"></span>
                    </div>
                </form>
            </div>

            <div class="d-flex">

                <div class="dropdown d-inline-block d-lg-none ms-2">
                    <button type="button" class="btn header-item noti-icon waves-effect" id="page-header-search-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="mdi mdi-magnify"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                         aria-labelledby="page-header-search-dropdown">

                        <form class="p-3">
                            <div class="form-group m-0">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Search ..." aria-label="Recipient's username">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit"><i class="mdi mdi-magnify"></i></button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- ========== Left Sidebar Start ========== -->

<!-- Left Sidebar End -->



    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->

    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- end page title -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div>
                                    <div class="table-responsive d-flex justify-content-center">
                                        <table class="table-bordered" style="border-collapse: collapse;width: auto;alignment: center;font-size: 12px;">
                                            <style type="Text/CSS">
                                                th{
                                                    text-align: center;
                                                    padding: 5px;
                                                }
                                                td{
                                                    text-align: start;
                                                    padding: 5px;
                                                }
                                                code{
                                                    color: red;
                                                }
                                            </style>
                                            <tr>
                                                <th>
                                                    <img src="{{asset("assets\images\logo\PG logo.png")}}" alt="" height="50">
                                                </th>
                                                <th colspan="3"><font size="2"> Formulir Permintaan Migrasi Aplikasi ke Lingkungan Produksi</font><br/>Nomor :___________________</th>
                                            </tr>
                                            <tr>
                                                <td><strong>Tgl. Permintaan</strong> <code>*</code></td>
                                                <td colspan="3" >{{date_format(date_create($data_pengajuan->created_at), "D, d F Y")}}</td>
                                            </tr>

                                            <tr>
                                                <td><strong>Nama Pemohon</strong> <code>*</code></td>
                                                <td>{{$data_pengajuan->nama}}</td>
                                                <th>Unit Kerja/-Bagian</th>
                                                <td>{{$data_pengajuan->unitName}}</td>
                                            </tr>

                                            <tr>
                                                <td><strong>Nama Aplikasi</strong> <code>*</code></td>
                                                <td colspan="3">{{$data_pengajuan->nama_aplikasi}}</td>
                                            </tr>

                                            <tr>
                                                <td><strong>Deskripsi Aplikasi</strong> <code>*</code></td>
                                                <td colspan="3">
                                                    {{$data_pengajuan->deskripsi_aplikasi}}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td ><strong>Alamat sub-domain</strong> <code>*</code></td>
                                                <td colspan="3">{{$data_pengajuan->alamat_subdomain}}</td>
                                            </tr>

                                            <tr>
                                                <td rowspan="2"><strong>Khusus Apk. mobile</strong></td>
                                                <td><strong>Versi Mobile</strong> <code>*</code></td>
                                                <td colspan="2">{{$data_pengajuan->versi_mobile}}</td>

                                            </tr>

                                            <tr>
                                                <td><strong>Keterangan versi mobile</strong><code>*</code></td>
                                                <td colspan="2">{{$data_pengajuan->keterangan_versi_mobile}}</td>

                                            </tr>

                                            <tr>
                                                <th><strong>Bahasa Pemerograman Website</strong> <code>*</code></th>
                                                <th><strong>Bahasa Pemerograman Mobile</strong> <code>*</code></th>
                                                <th><strong>DBMS</strong><code>*</code></th>
                                                <td rowspan="2" >
                                                    <strong>Pemohon (BPO)</strong><br>
                                                    <strong>Tanda Tangan :</strong><br>
                                                    {{QrCode::size(70)->generate(url("cek", $data_pengajuan->kode_unik))}}<br>
                                                    <strong>Nama : </strong>{{$data_pengajuan->nama}}<br>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td align="left">
                                                    @if($data_pengajuan->bahasa_pemrograman != "Lain-Lain")
                                                        (<strong> X </strong>) {{$data_pengajuan->bahasa_pemrograman}}
                                                    @else
                                                        <center align="left">Framework lain</center>
                                                        <center align="left"><strong>{{$data_pengajuan->bahasa_pemrograman_lainnya}}</strong></center>
                                                    @endif
                                                </td>
                                                <td align="left">
                                                    @if($data_pengajuan -> type == "Mobile")
                                                        (<strong> X </strong>) {{$data_pengajuan->bahasa_pemrograman_mobile}}
                                                    @endif
                                                </td>

                                                <td align="left">
                                                    (<strong> X </strong>) {{$data_pengajuan->dbms}}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>Operating System (OS) <code>*</code></th>
                                                <td>{{$data_pengajuan->operating_system}}</td>
                                                <th>Web Server</th>
                                                <td>{{$data_pengajuan->web_server}}</td>
                                            </tr>

                                            <tr>
                                                <th>Memory <code>*</code></th>
                                                <td>{{$data_pengajuan->memory}}</td>
                                                <th>Versi Bahasa Pemrograman<code>*</code></th>
                                                <td>{{$data_pengajuan->versi_bahasa_pemrograman}}</td>
                                            </tr>

                                            <tr>
                                                <th>Processor (Core) <code>*</code></th>
                                                <td>{{$data_pengajuan->prosessor}}</td>
                                                <th>Add-on Khusus <code>*</code></th>
                                                <td>{{$data_pengajuan->add_on_khusus}}</td>
                                            </tr>

                                            <tr>
                                                <th>Storage <code>*</code></th>
                                                <td>{{$data_pengajuan->add_on_khusus}}</td>
                                                <th>Internet/Intranet <code>*</code></th>
                                                <td>{{$data_pengajuan->internet}}</td>
                                            </tr>

                                            <tr>
                                                <th>Grow Data (MB/month)<code>*</code></th>
                                                <td>{{$data_pengajuan->pertumbuhan_data}}</td>
                                                <th>Periode traffic <code>*</code><center>terpadat</center></th>
                                                <td>{{$data_pengajuan->jam_traffic}}</td>
                                            </tr>

                                            <tr>
                                                <th>Database Version <code>*</code></th>
                                                <td>{{$data_pengajuan->versi_database}}</td>
                                                <th>Operasional<center>aplikasi</center></th>
                                                <td>
                                                    @if($data_pengajuan->jam_operasional == "24 Jam")
                                                        (<strong> X </strong>)office hour
                                                        <center align="left">( )24 jam</center>
                                                    @else
                                                        ( )office hour
                                                    <center align="left">(<strong> X </strong>)24 jam</center>
                                                    @endif

                                                </td>
                                            </tr>

                                            <tr>
                                                <td align="left" colspan="1"><code>*</code> <strong>Mandatory :</strong> Wajib Diisi</td>
                                                <td align="left" colspan="3"><strong>Note :</strong> Pengsian Tabel di atas akan dikalrifikasi kembali oleh staf unit kerja TI</td>

                                            </tr>

                                            <tr>
                                                <th style="background-color: #b5d1ff ;" colspan="2">Diisi oleh VP Unit Kerja TI</th>

                                                <th style="background-color: #b5d1ff ;" colspan="2">Diisi oleh VP Unit Kerja</th>

                                            </tr>

                                            <tr>
                                                <td><strong>Otoritasi</strong><br><strong>Permintaan</strong></td>
                                                <td align="left">( )Setuju<center align="left">( )Tidak Setuju</center><center align="left">( )Dibutuhkan revisi</center></td>
                                                <td colspan="2" align="left">( )Setuju<center align="left">( )Tidak Setuju</center></td>
                                            </tr>

                                            <tr>
                                                <td><strong>Catatan</strong></td>
                                                <td></td>
                                                <td colspan="2"></td>

                                            </tr>

                                            <tr >
                                                <th>
                                                    Menyetujui,<center>VP Unit Kerja TI</center>
                                                    <br>
                                                    @if($data_pengajuan -> a_vp_ti != null)
                                                        <p style="color: red;font-size: 9px;">Approved by System</p>

                                                    @endif
                                                    {{--                                                    {{QrCode::generate(auth()->user()->nik)}}--}}
                                                    <br>
                                                    <br>
                                                </th>
                                                <th>
                                                    Menyetujui,<center>SVP Unit Kerja TI</center>
                                                    <br>
                                                    @if($data_pengajuan -> a_svp_ti != null)
                                                        <p style="color: red;font-size: 9px;">Approved by System</p>
                                                    @endif
                                                    <br>
                                                    <br>
                                                </th>
                                                <th>
                                                    Menyetujui,<center>VP Unit Kerja</center>
                                                    <br>
                                                    @if($data_pengajuan -> a_vp_unit != null)
                                                        <p style="color: red;font-size: 9px;">Approved by System</p>
                                                    @endif
                                                    <br>
                                                    <br>
                                                </th>
                                                <th>
                                                    Menyetujui,<center>SVP Unit Kerja Terkait</center>
                                                    <br>
                                                    @if($data_pengajuan -> a_svp_unit != null)
                                                        <p style="color: red;font-size: 9px;">Approved by System</p>
                                                    @endif
                                                    <br>
                                                    <br>
                                                </th>
                                            </tr>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end card -->
                    </div>
                </div>
                <!-- end row -->

            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->


        @include("layouts.footer")
    </div>

<!-- end main content-->

</div>
<!-- END layout-wrapper -->

<!-- Right Sidebar -->
<!-- /Right-bar -->

<!-- Right bar overlay-->
{{--<div class="rightbar-overlay"></div>--}}

<!-- JAVASCRIPT -->
<script src="{{asset("assets/libs/jquery/jquery.min.js")}}"></script>
<script src="{{asset("assets/libs/bootstrap/js/bootstrap.bundle.min.js")}}"></script>
<script src="{{asset("assets/libs/metismenu/metisMenu.min.js")}}"></script>
<script src="{{asset("assets/libs/simplebar/simplebar.min.js")}}"></script>
<script src="{{asset("assets/libs/node-waves/waves.min.js")}}"></script>

<!-- Required datatable js -->
<script src="{{asset("assets/libs/datatables.net/js/jquery.dataTables.min.js")}}"></script>
<script src="{{asset("assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js")}}"></script>
<!-- Buttons examples -->
<script src="{{asset("assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js")}}"></script>
<script src="{{asset("assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js")}}"></script>
<script src="{{asset("assets/libs/jszip/jszip.min.js")}}"></script>
<script src="{{asset("assets/libs/pdfmake/build/pdfmake.min.js")}}"></script>
<script src="{{asset("assets/libs/pdfmake/build/vfs_fonts.js")}}"></script>
<script src="{{asset("assets/libs/datatables.net-buttons/js/buttons.html5.min.js")}}"></script>
<script src="{{asset("assets/libs/datatables.net-buttons/js/buttons.print.min.js")}}"></script>
<script src="{{asset("assets/libs/datatables.net-buttons/js/buttons.colVis.min.js")}}"></script>

<!-- Responsive examples -->
<script src="{{asset("assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js")}}"></script>
<script src="{{asset("assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js")}}"></script>

<!-- Datatable init js -->
<script src="{{asset("assets/js/pages/datatables.init.js")}}"></script>

<!-- App js -->
<script src="{{asset("assets/js/app.js")}}"></script>
</body>

</html>
