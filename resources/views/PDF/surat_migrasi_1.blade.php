@extends('layouts.app')
@section("content")
    <body onload="window.print()">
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
                                                @if($data_pengajuan->nomer_surat != null)
                                                    <th height="80" colspan="3"><font size="3"> Formulir Permintaan Migrasi Aplikasi ke Lingkungan Produksi</font><br/>Nomor : {{$data_pengajuan -> nomer_surat}}/{{$data_pengajuan -> type_surat}}/{{$data_pengajuan -> kode_unit}}/{{$data_pengajuan -> type_permintaan}}/{{date_format(date_create($data_pengajuan -> tahun_nomer),"Y")}}</th>
                                                @else
                                                    <th height="80" colspan="3"><font size="3"> Formulir Permintaan Migrasi Aplikasi ke Lingkungan Produksi</font><br/>Nomor :___________________</th>
                                                @endif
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
                                                <td><strong>Bahasa Pemerograman Website</strong> <code>*</code></td>
                                                <td><strong>Bahasa Pemerograman Mobile</strong> <code>*</code></td>
                                                <td><strong>DBMS</strong><code>*</code></td>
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
                                                        <br>
                                                        ( )24 jam
                                                    @else
                                                        ( )office hour
                                                    <br>
                                                    (<strong> X </strong>)24 jam
                                                    @endif

                                                </td>
                                            </tr>

                                            <tr>
                                                <td align="left" colspan="1"><code>*</code> <strong>Mandatory :</strong> Wajib Diisi</td>
                                                <td align="left" colspan="3"><strong>Note :</strong> Pengisian Tabel di atas akan dikalrifikasi kembali oleh staf unit kerja TI</td>

                                            </tr>

                                            <tr>
                                                <th style="background-color: #b5d1ff ;" colspan="2">Diisi oleh VP Unit Kerja TI</th>

                                                <th style="background-color: #b5d1ff ;" colspan="2">Diisi oleh VP Unit Kerja</th>

                                            </tr>

                                            <tr>
                                                <td><strong>Otoritasi</strong><br><strong>Permintaan</strong></td>
                                                <td >
                                                    @if($data_pengajuan -> a_vp_ti != null)
                                                        ( <strong>X</strong> )Setuju <br>
                                                    @else
                                                        ( )Setuju <br>
                                                    @endif
                                                    ( )Tidak Setuju <br>
                                                    ( )Dibutuhkan revisi
                                                </td>
                                                <td colspan="2" >
                                                    @if($data_pengajuan -> a_vp_unit != null)
                                                        ( <strong>X</strong> )Setuju <br>
                                                    @else
                                                        ( )Setuju <br>
                                                    @endif
                                                    ( )Tidak Setuju
                                                </td>
                                            </tr>

                                            <tr>
                                                <td><strong>Catatan</strong></td>
                                                <td></td>
                                                <td colspan="2"></td>

                                            </tr>

                                            <tr style="text-align: center; border-bottom: none !important;">
                                                <th style="border-bottom: none !important;">
                                                    Menyetujui,<br>
                                                    VP Unit Kerja TI
                                                </th>
                                                <th style="border-bottom: none !important;">
                                                    Menyetujui,<br>
                                                    SVP Unit Kerja TI
                                                </th>
                                                <th style="border-bottom: none !important;">
                                                    Menyetujui,<br>
                                                    VP Unit Kerja
                                                </th>
                                                <th style="border-bottom: none !important;">
                                                    Menyetujui,<br>
                                                    SVP Unit Kerja
                                                </th>
                                            </tr>
                                            <tr style="text-align: center;border-top: none !important;">
                                                <th style="border-top: none !important;">
                                                    <br>
                                                    @if($data_pengajuan -> a_vp_ti != null)
                                                        <p style="color: red;font-size: 9px;">Approved by System</p>
                                                    @endif
                                                    <br>
                                                </th>
                                                <th style="border-top: none !important;">
                                                    <br>
                                                    @if($data_pengajuan -> a_svp_ti != null)
                                                        <p style="color: red;font-size: 9px;">Approved by System</p>
                                                    @endif
                                                    <br>
                                                </th>
                                                <th style="border-top: none !important;">
                                                    <br>
                                                    @if($data_pengajuan -> a_vp_unit != null)
                                                        <p style="color: red;font-size: 9px;">Approved by System</p>
                                                    @endif
                                                    <br>
                                                </th>
                                                <th style="border-top: none !important;">
                                                    <br>
                                                    @if($data_pengajuan -> a_svp_unit != null)
                                                        <p style="color: red;font-size: 9px;">Approved by System</p>
                                                    @endif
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

    </body>

@endsection
@section ('script')

    <script type="text/javascript">
        $(document).ready(function(){

            //btn approved

            $(' .btn-approve').click(function(){
                $('#modal-approver').modal();
            })

            // btn refresh
            $('.btn-refresh').click(function(e){
                e.preventDefault();
                $('.preloader').fadeIn();
                location.reload();
            })

        })
    </script>

@stop
