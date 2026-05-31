@extends("layouts.app")
@section("content")
    {!! Toastr::message() !!}
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Detail Pengajuan Migrasi</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="card-title">Progres Pengajuan Migrasi</h4>
                                <p class="card-title-desc">Detail Pengajuan Migrasi</p>

                                <table id="data-table" class="table table-bordered dt-responsive  nowrap w-100">
                                    <thead>
                                    <tr>
                                        <th style="text-align: start;">No</th>
                                        <th style="text-align: start;">Nama</th>
                                        <th style="text-align: start;">Proses</th>
                                        <th style="text-align: start;">Pesan</th>
                                        <th style="text-align: start;">Status</th>
                                        <th style="text-align: start;">Terakhir di Update</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @php
                                        $i = 1;
                                    @endphp
                                    @foreach($data_approval as $key => $items)
                                        <tr>
                                            <td>{{$data_approval -> firstItem() + $key}}</td>
                                            <td>{{$items -> nama}}</td>
                                            <td>{{$items -> proses}}</td>
                                            <td>{{$items -> pesan}}</td>
                                            <td>
                                                @if($items -> status == "1")
                                                    <span class="badge bg-info">Disetujui</span>
                                                @elseif($items -> status == "2")
                                                    <span class="badge bg-secondary">Disposisi</span>
                                                @elseif($items -> status == "0")
                                                    <span class="badge bg-warning">Ditolak</span>
                                                @elseif($items -> status == "3")
                                                    <span class="badge bg-danger">Remedial Test</span>
                                                @elseif($items -> status == "4")
                                                    <span class="badge bg-dark">Revisi Khusus</span>
                                                @endif
                                            </td>
                                            <td>{{date_format($items->updated_at, "D, d F Y h:i A")}}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>

                                <div class="d-flex justify-content-between">
                                    <div>
                                        Showing
                                        {{$data_approval -> firstItem()}}
                                        to
                                        {{$data_approval -> lastItem()}}
                                        of
                                        {{$data_approval -> total()}}
                                        entries
                                    </div>
                                    <div>
                                        {{$data_approval -> links()}}
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

            </div>
            <div class="container-fluid">

                <!-- start page title -->
            {{--                <div class="row">--}}
            {{--                    <div class="col-12">--}}
            {{--                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">--}}
            {{--                            <h4 class="mb-sm-0 font-size-18">Detail Pengajuan Migrasi</h4>--}}
            {{--                        </div>--}}
            {{--                    </div>--}}
            {{--                </div>--}}
            <!-- end page title -->

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="mt-5 ">
                                    <div class="table-responsive d-flex justify-content-center">
                                        <table class="table table-bordered dt-responsive" style="border-collapse: collapse;width: auto;alignment: center;padding: 10%;">
                                            <style type="Text/CSS">
                                                th{
                                                    text-align: center;
                                                }
                                                td{
                                                    text-align: start;
                                                    padding: 10px;
                                                }
                                                code{
                                                    color: red;
                                                }
                                            </style>
                                            <tr>
                                                <th>
                                                    <img src="{{asset("assets\images\logo\PG logo.png")}}" alt="" height="80">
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
                                                <td>{{$data_pengajuan->nama}} / {{$data_pengajuan->user_id}}</td>
                                                <th>Unit Kerja/-<br>Bagian<br></th>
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
                                                <td rowspan="2"><strong>Khusus Apk.</strong><br><strong>mobile</strong></td>
                                                <td><strong>Versi Mobile</strong> <code>*</code></td>
                                                <td colspan="2">{{$data_pengajuan->versi_mobile}}</td>

                                            </tr>

                                            <tr>
                                                <td><strong>Keterangan versi mobile</strong> <code>*</code></td>
                                                <td colspan="2">{{$data_pengajuan->keterangan_versi_mobile}}</td>

                                            </tr>

                                            <tr>
                                                <th><strong>Bahasa Pemerograman Website</strong> <code>*</code></th>
                                                <th><strong>Bahasa Pemerograman Mobile</strong> <code>*</code></th>
                                                <th><strong>DBMS</strong> <code>*</code></th>
                                                <td rowspan="2" >
                                                    <strong>Pemohon (BPO)</strong><br>
                                                    <strong>Tanda Tangan :</strong><br/>
                                                    {{QrCode::size(70)->generate(url("cek", $data_pengajuan->kode_unik))}}
                                                    <br>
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
                                                <th>Versi Bahasa <code>*</code><center>Pemrograman</center></th>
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
                                                <th>Grow Data <code>*</code><center>(MB/month)</center></th>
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
                                                <td align="left" colspan="3"><strong>Note :</strong> Pengsian Tabel di atas akan dikalrifikasi kembali oleh staf unit kerja TI</td>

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

            </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->


        @include("layouts.footer")
    </div>
@endsection
@section("js")
    <script>
        $(document).ready(function () {
            var table = $('#data-table').DataTable({
                // 'searching': false,
                "paging": false,
                "info": false,
                "order" : false,
                // "showFilterBox" : true
                // scrollX: false,
            });
        });
    </script>
@endsection
