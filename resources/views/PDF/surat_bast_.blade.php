@extends('layouts.app')
@section("content")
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
                                        <table class="table-bordered" style="border-collapse: collapse; width: auto ; alignment: center;font-size: 12px;">
                                            <style type="Text/CSS">
                                                th{
                                                    text-align: center;
                                                    padding: 5px;
                                                }
                                                td{
                                                    text-align: start;
                                                    padding: 5px;
                                                    width: 20%;
                                                }
                                                code{
                                                    color: red;
                                                }
                                            </style>

                                            <tr>
                                                <th>
                                                    <img src="{{asset("assets\images\logo\PG logo.png")}}" alt="" height="50" >
                                                </th>
                                                <th height="80" colspan="3"><font size="3"> Formulir BAST Permintaan Migrasi Aplikasi ke Lingkungan Produksi</font><br/>Nomor :___________________</th>
                                            </tr>

                                            <tr>
                                                <td><strong>Tgl. Permintaan</strong> </td>
                                                <td>18-11-2022</td>
                                                <th>Nama Aplikasi</th>
                                                <td>SIMAPP</td>
                                            </tr>

                                            <tr>
                                                <td><strong>Nama Pemohon</strong> </td>
                                                <td>Muhammad Agung Santoso</td>
                                                <th>Unit Kerja/-Bagian</th>
                                                <td>Mitra Bisnis Layanan Teknologi Informasi</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Uraian Pekerjaan</strong><br><br><br><br><br><br></td>
                                                <td colspan="4"></td>
                                            </tr>

                                            <tr>
                                                <td><strong>Tanggal Migrasi</strong></td>
                                                <td>18-11-2022</td>
                                                <th>Tanggal Serah Terima</th>
                                                <td>SIMAPP</td>
                                            </tr>

                                            <tr>
                                                <td><strong>Catatan</strong><br><br><br><br><br><br></td>
                                                <td colspan="4"></td>
                                            </tr>

                                            <tr>
                                                <th colspan="4" style="background-color: #b5d1ff; text-align: center;">Diisi Oleh Unit Kerja TI</th>
                                            </tr>

                                            <tr>
                                                <td><strong>Komentar</strong><br><br><br><br><br><br></td>
                                                <td colspan="4"></td>
                                            </tr>

                                            <tr style="text-align: center; border: none !important;">
                                                <td style="border-bottom: none !important;">
                                                    <strong>
                                                        Merpersiapkan,
                                                    </strong>
                                                    <br>
                                                    Staf Unit Kerja TI
                                                </td>
                                                <td style="border-bottom: none !important;">
                                                    <strong>
                                                        Menyetujui,
                                                    </strong>
                                                    <br>
                                                    VP Unit Kerja TI
                                                </td>
                                                <td style="border-bottom: none !important;">
                                                    <strong>
                                                        Menyetujui,
                                                    </strong>
                                                    <br>
                                                    VP Unit Kerja
                                                </td>
                                                <td style="border-bottom: none !important;">
                                                    <strong>
                                                        Menyetujui,
                                                    </strong>
                                                    <br>
                                                    SVP Unit Kerja
                                                </td>
                                            </tr>
                                            <tr style="border: none !important;">
                                                <th style="border-top: none !important;">
                                                    <br>
                                                    1
                                                    <br>
                                                    <br>
                                                </th>
                                                <th style="border-top: none !important;">
                                                    <br>
                                                    1
                                                    <br>
                                                    <br>
                                                </th>
                                                <th style="border-top: none !important;">
                                                    <br>
                                                    1
                                                    <br>
                                                    <br>
                                                </th>
                                                <th style="border-top: none !important;">
                                                    <br>
                                                    1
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
        @include("layouts.footer")
    </div>

@endsection
