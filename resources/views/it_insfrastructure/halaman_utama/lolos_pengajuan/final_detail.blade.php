@extends('layouts.app')

@section('content')
    {!! Toastr::message() !!}
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Pengajuan Migrasi</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <!-- Nav tabs -->
                                <ul class="nav nav-pills nav-justified" role="tablist">
                                    <li class="nav-item waves-effect waves-light">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#Detail_Formulir"
                                            role="tab">
                                            <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                                            <span class="d-none d-sm-block">Detail Formulir</span>
                                        </a>
                                    </li>
                                    <li class="nav-item waves-effect waves-light">
                                        <a class="nav-link" data-bs-toggle="tab" href="#Formulir-Migrasi" role="tab">
                                            <span class="d-block d-sm-none"><i class="fas fa-wrench"></i></span>
                                            <span class="d-none d-sm-block">Formulir Migrasi</span>
                                        </a>
                                    </li>
                                    <li class="nav-item waves-effect waves-light">
                                        <a class="nav-link" data-bs-toggle="tab" href="#Formulir-Bast-Migrasi"
                                            role="tab">
                                            <span class="d-block d-sm-none"><i class="fas fa-wrench"></i></span>
                                            <span class="d-none d-sm-block">Formulir BAST Migrasi</span>
                                        </a>
                                    </li>
                                    <li class="nav-item waves-effect waves-light">
                                        <a class="nav-link" data-bs-toggle="tab" href="#log-pengajuan" role="tab"
                                            id="tap_log_pengajuan">
                                            <span class="d-block d-sm-none"><i class="fas fa-wrench"></i></span>
                                            <span class="d-none d-sm-block">Log Formulir</span>
                                        </a>
                                    </li>
                                </ul>

                                <!-- Tab panes -->
                                <div class="tab-content p-3 text-muted">
                                    <div class="tab-pane active" id="Detail_Formulir" role="tabpanel">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-xl-6">
                                                        <div class="product-detai-imgs">
                                                            <div class="row">
                                                                <div class="col-md-7 offset-md-1 col-sm-9 col-8">
                                                                    <div class="tab-content" id="v-pills-tabContent">
                                                                        <div class="tab-pane fade show active"
                                                                            id="product-1" role="tabpanel"
                                                                            aria-labelledby="product-1-tab">
                                                                            <div>
                                                                                <img src="{{ asset('assets/images/crypto/features-img/web.png') }}"
                                                                                    alt=""
                                                                                    class="img-fluid mx-auto d-block center"
                                                                                    style="width: 100%;">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-xl-6">
                                                        <div class="mt-4 mt-xl-3">
                                                            @if ($data_pengajuan->type == 'Website')
                                                                <a href="javascript: void(0);"
                                                                    class="text-primary">Website</a>
                                                            @else
                                                                <a href="javascript: void(0);"
                                                                    class="text-primary">Mobile</a>
                                                            @endif
                                                            <h2 class="mt-1 mb-3">{{ $data_pengajuan->nama_aplikasi }}
                                                            </h2>
                                                            <div class="product-color">
                                                                <h5 class="font-size-15">Deskripsi Aplikasi :</h5>
                                                            </div>
                                                            <p class="text-muted mb-4">
                                                                {{ $data_pengajuan->deskripsi_aplikasi }} To achieve this,
                                                                it would be necessary to have uniform grammar pronunciation
                                                                and more common words If several languages coalesce</p>
                                                            <div class="product-color">
                                                                <h5 class="font-size-15">Cetak Formulir :</h5>
                                                            </div>
                                                            <div class="text-muted mb-4">
                                                                <a class="btn btn-danger waves-effect waves-light mt-2 me-1"
                                                                    href="{{ route('sp-it-infra-detail-web-form', $data_pengajuan->kode_unik) }}">
                                                                    <i class="bx bxs-file-pdf me-2"></i>Cetak Formulir
                                                                </a>
                                                            </div>
                                                            <div class="product-color">
                                                                <h5 class="font-size-15">File Dokumentasi :</h5>
                                                            </div>
                                                            <div class="text-muted mb-4">
                                                                <a class="btn btn-info waves-effect waves-light mt-2 me-1"
                                                                    href="{{ route('sp-it-infra-detail-web-dokumen', $data_pengajuan->kode_unik) }}">
                                                                    <i class="bx bxs-cloud-download me-2"></i>File
                                                                    Dokumentasi
                                                                </a>
                                                            </div>
                                                            @if ($data_pengajuan->type == 'Mobile')
                                                                <div class="product-color">
                                                                    <h5 class="font-size-15">Versi Mobile :</h5>
                                                                </div>
                                                                <p class="text-muted mb-4">
                                                                    {{ $data_pengajuan->versi_mobile }}</p>
                                                                <div class="product-color">
                                                                    <h5 class="font-size-15">Keterangan Versi Mobile :</h5>
                                                                </div>
                                                                <p class="text-muted mb-4">
                                                                    {{ $data_pengajuan->keterangan_versi_mobile }}</p>
                                                            @endif
                                                            <div class="product-color">
                                                                <h5 class="font-size-15">Alamat Domain :</h5>
                                                            </div>
                                                            <p class="text-muted mb-4">
                                                                {{ $data_pengajuan->alamat_subdomain }}</p>
                                                            <div class="product-color">
                                                                <h5 class="font-size-15">Bahasa Pemrograman Website:</h5>
                                                            </div>
                                                            <p class="text-muted mb-4">
                                                                {{ $data_pengajuan->bahasa_pemrograman }}</p>
                                                            @if ($data_pengajuan->type == 'Mobile')
                                                                <div class="product-color">
                                                                    <h5 class="font-size-15">Bahasa Pemrograman Mobile:
                                                                    </h5>
                                                                </div>
                                                                <p class="text-muted mb-4">
                                                                    {{ $data_pengajuan->bahasa_pemrograman_mobile }}</p>
                                                            @endif
                                                            <div class="product-color">
                                                                <h5 class="font-size-15">DBMS :</h5>
                                                            </div>
                                                            <p class="text-muted mb-4">{{ $data_pengajuan->dbms }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- end row -->

                                                <div class="mt-5">
                                                    <h5 class="mb-3">Kebutuhan Sistem :</h5>
                                                    <div class="table-responsive">
                                                        <table class="table mb-0 table-bordered">
                                                            <tbody>
                                                                <tr>
                                                                    <th scope="row" style="width: 400px;">Operating
                                                                        System</th>
                                                                    <td>{{ $data_pengajuan->operating_system }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">Memory</th>
                                                                    <td>{{ $data_pengajuan->memory }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">Storage</th>
                                                                    <td>{{ $data_pengajuan->storage }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">Prosessor(Core)</th>
                                                                    <td>{{ $data_pengajuan->prosessor }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">Versi Bahasa Pemrograman</th>
                                                                    <td>{{ $data_pengajuan->versi_bahasa_pemrograman }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">Add-On Khusus</th>
                                                                    <td>{{ $data_pengajuan->add_on_khusus }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">Internet/Intranet</th>
                                                                    <td>{{ $data_pengajuan->internet }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">Jam Traffic System</th>
                                                                    <td>{{ $data_pengajuan->jam_traffic }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">Jam Operasional</th>
                                                                    <td>{{ $data_pengajuan->jam_operasional }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">Web Server</th>
                                                                    <td>{{ $data_pengajuan->web_server }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">Pertumbuhan Data</th>
                                                                    <td>{{ $data_pengajuan->pertumbuhan_data }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">Versi DataBase</th>
                                                                    <td>{{ $data_pengajuan->versi_database }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">Business Requirements Document</th>
                                                                    <td>
                                                                        <a class="btn btn-primary btn-sm waves-effect waves-light"
                                                                            href="{{ route('view-pdf', ['brd', $data_pengajuan->brd]) }}"
                                                                            target="_blank">
                                                                            <i class="bx bx-show-alt"></i> Show PDF
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">User Acceptance Test</th>
                                                                    <td>
                                                                        <a class="btn btn-primary btn-sm waves-effect waves-light"
                                                                            href="{{ route('view-pdf', ['uat', $data_pengajuan->uat]) }}"
                                                                            target="_blank">
                                                                            <i class="bx bx-show-alt"></i> Show PDF
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">End User Training</th>
                                                                    <td>
                                                                        <a class="btn btn-primary btn-sm waves-effect waves-light"
                                                                            href="{{ route('view-pdf', ['eut', $data_pengajuan->eut]) }}"
                                                                            target="_blank">
                                                                            <i class="bx bx-show-alt"></i> Show PDF
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">User Manual</th>
                                                                    <td>
                                                                        <a class="btn btn-primary btn-sm waves-effect waves-light"
                                                                            href="{{ route('view-pdf', ['user_manual', $data_pengajuan->user_manual]) }}"
                                                                            target="_blank">
                                                                            <i class="bx bx-show-alt"></i> Show PDF
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">BAST</th>
                                                                    <td>
                                                                        <a class="btn btn-primary btn-sm waves-effect waves-light"
                                                                            href="{{ route('view-pdf', ['bast', $data_pengajuan->bast]) }}"
                                                                            target="_blank">
                                                                            <i class="bx bx-show-alt"></i> Show PDF
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">Dokumen Hasil Pengujian</th>
                                                                    <td>
                                                                        <a class="btn btn-primary btn-sm waves-effect waves-light"
                                                                            href="{{ route('view-pdf', ['hasil_pengujian', $data_pengajuan->name_file]) }}"
                                                                            target="_blank">
                                                                            <i class="bx bx-show-alt"></i> Show PDF
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <!-- end Specifications -->

                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="Formulir-Migrasi" role="tabpanel">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="mt-5">
                                                    <div class="table-responsive d-flex justify-content-center">
                                                        <table class="table table-bordered dt-responsive"
                                                            style="border-collapse: collapse;width: 100%;alignment: center;padding: 10%;">
                                                            <style type="Text/CSS">
                                                                th {
                                                                    text-align: center;
                                                                }

                                                                td {
                                                                    text-align: start;
                                                                    padding: 10px;
                                                                }

                                                                code {
                                                                    color: red;
                                                                }
                                                            </style>
                                                            <tr>
                                                                <th>
                                                                    <img src="{{ asset('assets\images\logo\PG logo.png') }}"
                                                                        alt="" height="80">
                                                                </th>
                                                                @if ($data_pengajuan->nomer_surat != null)
                                                                    <th height="80" colspan="3">
                                                                        <font size="3"> Formulir Permintaan Migrasi
                                                                            Aplikasi ke Lingkungan Produksi</font>
                                                                        <br />Nomor :
                                                                        {{ $data_pengajuan->nomer_surat }}/{{ $data_pengajuan->type_surat }}/{{ $data_pengajuan->kode_unit }}/{{ $data_pengajuan->type_permintaan }}/{{ date_format(date_create($data_pengajuan->tahun_nomer), 'Y') }}
                                                                    </th>
                                                                @else
                                                                    <th height="80" colspan="3">
                                                                        <font size="3"> Formulir Permintaan Migrasi
                                                                            Aplikasi ke Lingkungan Produksi</font>
                                                                        <br />Nomor :___________________
                                                                    </th>
                                                                @endif
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Tgl. Permintaan</strong> <code>*</code></td>
                                                                <td colspan="3">
                                                                    {{ date_format(date_create($data_pengajuan->created_at), 'D, d F Y') }}
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Nama Pemohon</strong> <code>*</code></td>
                                                                <td>{{ $data_pengajuan->nama }} /
                                                                    {{ $data_pengajuan->user_id }}</td>
                                                                <th>Unit Kerja/-<br>Bagian<br></th>
                                                                <td>{{ $data_pengajuan->unitName }}</td>
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Nama Aplikasi</strong> <code>*</code></td>
                                                                <td colspan="3">{{ $data_pengajuan->nama_aplikasi }}
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Deskripsi Aplikasi</strong> <code>*</code></td>
                                                                <td colspan="3">
                                                                    {{ $data_pengajuan->deskripsi_aplikasi }}
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Alamat sub-domain</strong> <code>*</code></td>
                                                                <td colspan="3">{{ $data_pengajuan->alamat_subdomain }}
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td rowspan="2"><strong>Khusus
                                                                        Apk.</strong><br><strong>mobile</strong></td>
                                                                <td><strong>Versi Mobile</strong> <code>*</code></td>
                                                                <td colspan="2">{{ $data_pengajuan->versi_mobile }}
                                                                </td>

                                                            </tr>

                                                            <tr>
                                                                <td><strong>Keterangan versi mobile</strong> <code>*</code>
                                                                </td>
                                                                <td colspan="2">
                                                                    {{ $data_pengajuan->keterangan_versi_mobile }}</td>

                                                            </tr>

                                                            <tr>
                                                                <th><strong>Bahasa Pemerograman Website</strong>
                                                                    <code>*</code></th>
                                                                <th><strong>Bahasa Pemerograman Mobile</strong>
                                                                    <code>*</code></th>
                                                                <th><strong>DBMS</strong> <code>*</code></th>
                                                                <td rowspan="2">
                                                                    <strong>Pemohon (BPO)</strong><br>
                                                                    <strong>Tanda Tangan :</strong><br />
                                                                    {{ QrCode::size(70)->generate(url('cek', $data_pengajuan->kode_unik)) }}
                                                                    <br>
                                                                    <strong>Nama : </strong>{{ $data_pengajuan->nama }}<br>
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td align="left">
                                                                    @if ($data_pengajuan->bahasa_pemrograman != 'Lain-Lain')
                                                                        (<strong> X </strong>)
                                                                        {{ $data_pengajuan->bahasa_pemrograman }}
                                                                    @else
                                                                        <center align="left">Framework lain</center>
                                                                        <center align="left">
                                                                            <strong>{{ $data_pengajuan->bahasa_pemrograman_lainnya }}</strong>
                                                                        </center>
                                                                    @endif
                                                                </td>
                                                                <td align="left">
                                                                    @if ($data_pengajuan->type == 'Mobile')
                                                                        (<strong> X </strong>)
                                                                        {{ $data_pengajuan->bahasa_pemrograman_mobile }}
                                                                    @endif
                                                                </td>

                                                                <td align="left">
                                                                    (<strong> X </strong>) {{ $data_pengajuan->dbms }}
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <th>Operating System (OS) <code>*</code></th>
                                                                <td>{{ $data_pengajuan->operating_system }}</td>
                                                                <th>Web Server</th>
                                                                <td>{{ $data_pengajuan->web_server }}</td>
                                                            </tr>

                                                            <tr>
                                                                <th>Memory <code>*</code></th>
                                                                <td>{{ $data_pengajuan->memory }}</td>
                                                                <th>Versi Bahasa <code>*</code>
                                                                    <center>Pemrograman</center>
                                                                </th>
                                                                <td>{{ $data_pengajuan->versi_bahasa_pemrograman }}</td>
                                                            </tr>

                                                            <tr>
                                                                <th>Processor (Core) <code>*</code></th>
                                                                <td>{{ $data_pengajuan->prosessor }}</td>
                                                                <th>Add-on Khusus <code>*</code></th>
                                                                <td>{{ $data_pengajuan->add_on_khusus }}</td>
                                                            </tr>

                                                            <tr>
                                                                <th>Storage <code>*</code></th>
                                                                <td>{{ $data_pengajuan->add_on_khusus }}</td>
                                                                <th>Internet/Intranet <code>*</code></th>
                                                                <td>{{ $data_pengajuan->internet }}</td>
                                                            </tr>

                                                            <tr>
                                                                <th>Grow Data <code>*</code>
                                                                    <center>(MB/month)</center>
                                                                </th>
                                                                <td>{{ $data_pengajuan->pertumbuhan_data }}</td>
                                                                <th>Periode traffic <code>*</code>
                                                                    <center>terpadat</center>
                                                                </th>
                                                                <td>{{ $data_pengajuan->jam_traffic }}</td>
                                                            </tr>

                                                            <tr>
                                                                <th>Database Version <code>*</code></th>
                                                                <td>{{ $data_pengajuan->versi_database }}</td>
                                                                <th>Operasional<center>aplikasi</center>
                                                                </th>
                                                                <td>
                                                                    @if ($data_pengajuan->jam_operasional == '24 Jam')
                                                                        (<strong> X </strong>)office hour
                                                                        <br>
                                                                        ( )24 jam
                                                                    @else
                                                                        ( )
                                                                        office hour
                                                                        <br>
                                                                        (<strong> X </strong>)24 jam
                                                                    @endif

                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td align="left" colspan="1"><code>*</code>
                                                                    <strong>Mandatory :</strong> Wajib Diisi</td>
                                                                <td align="left" colspan="3"><strong>Note :</strong>
                                                                    Pengsian Tabel di atas akan dikalrifikasi kembali oleh
                                                                    staf unit kerja TI</td>

                                                            </tr>

                                                            <tr>
                                                                <th style="background-color: #b5d1ff ;" colspan="2">
                                                                    Diisi oleh VP Unit Kerja TI</th>

                                                                <th style="background-color: #b5d1ff ;" colspan="2">
                                                                    Diisi oleh VP Unit Kerja</th>

                                                            </tr>

                                                            <tr>
                                                                <td><strong>Otoritasi</strong><br><strong>Permintaan</strong>
                                                                </td>
                                                                <td>
                                                                    @if ($data_pengajuan->a_vp_ti != null)
                                                                        ( <strong>X</strong> )Setuju <br>
                                                                    @else
                                                                        ( )
                                                                        Setuju <br>
                                                                    @endif
                                                                    ( )Tidak Setuju <br>
                                                                    ( )Dibutuhkan revisi
                                                                </td>
                                                                <td colspan="2">
                                                                    @if ($data_pengajuan->a_vp_unit != null)
                                                                        ( <strong>X</strong> )Setuju <br>
                                                                    @else
                                                                        ( )
                                                                        Setuju <br>
                                                                    @endif
                                                                    ( )Tidak Setuju
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Catatan</strong></td>
                                                                <td></td>
                                                                <td colspan="2"></td>

                                                            </tr>

                                                            <tr>
                                                                <th>
                                                                    Menyetujui,<center>VP Unit Kerja TI</center>
                                                                    <br>
                                                                    @if ($data_pengajuan->a_vp_ti != null)
                                                                        <p style="color: red;font-size: 9px;">Approved by
                                                                            System</p>
                                                                    @endif
                                                                    {{--                                                    {{QrCode::generate(auth()->user()->nik)}} --}}
                                                                    <br>
                                                                    <br>
                                                                </th>
                                                                <th>
                                                                    Menyetujui,<center>SVP Unit Kerja TI</center>
                                                                    <br>
                                                                    @if ($data_pengajuan->a_svp_ti != null)
                                                                        <p style="color: red;font-size: 9px;">Approved by
                                                                            System</p>
                                                                    @endif
                                                                    <br>
                                                                    <br>
                                                                </th>
                                                                <th>
                                                                    Menyetujui,<center>VP Unit Kerja</center>
                                                                    <br>
                                                                    @if ($data_pengajuan->a_vp_unit != null)
                                                                        <p style="color: red;font-size: 9px;">Approved by
                                                                            System</p>
                                                                    @endif
                                                                    <br>
                                                                    <br>
                                                                </th>
                                                                <th>
                                                                    Menyetujui,<center>SVP Unit Kerja Terkait</center>
                                                                    <br>
                                                                    @if ($data_pengajuan->a_svp_unit != null)
                                                                        <p style="color: red;font-size: 9px;">Approved by
                                                                            System</p>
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
                                    </div>
                                    <div class="tab-pane" id="Formulir-Bast-Migrasi" role="tabpanel">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="mt-5">
                                                    <div class="table-responsive d-flex justify-content-center">
                                                        <table class="table table-bordered dt-responsive"
                                                            style="border-collapse: collapse;width:100%;alignment: center;padding: 10%;">
                                                            <style type="Text/CSS">
                                                                th {
                                                                    text-align: center;
                                                                }

                                                                td {
                                                                    text-align: start;
                                                                    padding: 10px;
                                                                }

                                                                code {
                                                                    color: red;
                                                                }
                                                            </style>

                                                            <tr>
                                                                <th>
                                                                    <img src="{{ asset('assets\images\logo\PG logo.png') }}"
                                                                        alt="" height="80">
                                                                </th>
                                                                @if ($data_bast->nomer_surat != null)
                                                                    <th height="80" colspan="3">
                                                                        <font size="3"> BAST Migrasi Aplikasi ke
                                                                            Lingkungan Produksi</font><br />Nomor :
                                                                        {{ $data_bast->nomer_surat }}/{{ $data_bast->type_surat }}/{{ $data_bast->kode_unit }}/{{ $data_bast->type_permintaan }}/{{ date_format(date_create($data_bast->tahun_nomer), 'Y') }}
                                                                    </th>
                                                                @else
                                                                    <th height="80" colspan="3">
                                                                        <font size="3"> BAST Migrasi Aplikasi ke
                                                                            Lingkungan Produksi</font><br />Nomor
                                                                        :___________________
                                                                    </th>
                                                                @endif
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Tgl. Permintaan</strong> </td>
                                                                <td>{{ date_format(date_create($data_bast->created_at), 'D, d F Y') }}
                                                                </td>
                                                                <th>Nama Aplikasi</th>
                                                                <td>{{ $data_bast->nama_aplikasi }}</td>
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Nama Pemohon</strong> </td>
                                                                <td>{{ $data_bast->nama }} / {{ $data_bast->nik }}</td>
                                                                <th>Unit Kerja/-Bagian</th>
                                                                <td>{{ $data_bast->unitName }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Uraian
                                                                        Pekerjaan</strong><br><br><br><br><br><br></td>
                                                                <td colspan="4">{{ $data_bast->deskripsi_pekerjaan }}
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Tanggal Migrasi</strong></td>
                                                                <td>{{ date_format(date_create($data_bast->date_migrasi), 'D, d F Y') }}
                                                                </td>
                                                                <th>Tanggal Serah Terima</th>
                                                                <td>{{ date_format(date_create($data_bast->date_serah_terima), 'D, d F Y') }}
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Catatan</strong><br><br><br><br><br><br></td>
                                                                <td colspan="4">{{ $data_bast->note }}</td>
                                                            </tr>

                                                            <tr>
                                                                <th colspan="4"
                                                                    style="background-color: #b5d1ff; text-align: center;">
                                                                    Diisi Oleh Unit Kerja TI</th>
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Komentar</strong><br><br><br><br><br><br></td>
                                                                <td colspan="4">{{ $data_bast->coment }}</td>
                                                            </tr>

                                                            <tr style="text-align: center; border: none !important;">
                                                                <td
                                                                    style="border-bottom: none !important;text-align: center;">
                                                                    <strong>
                                                                        Merpersiapkan
                                                                    </strong>
                                                                    <br>
                                                                    Staf Unit Kerja TI
                                                                </td>
                                                                <td
                                                                    style="border-bottom: none !important;text-align: center;">
                                                                    <strong>
                                                                        Menyetujui
                                                                    </strong>
                                                                    <br>
                                                                    VP Unit Kerja TI
                                                                </td>
                                                                <td
                                                                    style="border-bottom: none !important;text-align: center;">
                                                                    <strong>
                                                                        Menyetujui
                                                                    </strong>
                                                                    <br>
                                                                    VP Unit Kerja
                                                                </td>
                                                                <td
                                                                    style="border-bottom: none !important;text-align: center;">
                                                                    <strong>
                                                                        Menyetujui
                                                                    </strong>
                                                                    <br>
                                                                    SVP Unit Kerja
                                                                </td>
                                                            </tr>
                                                            <tr style="border: none !important;">
                                                                <th style="border-top: none !important;">
                                                                    <br>
                                                                    @if ($data_bast->a_staff_ti != null)
                                                                        <p style="color: red;font-size: 9px;">Approved by
                                                                            System</p>
                                                                    @endif
                                                                    <br>
                                                                    <br>
                                                                </th>
                                                                <th style="border-top: none !important;">
                                                                    <br>
                                                                    @if ($data_bast->a_vp_ti != null)
                                                                        <p style="color: red;font-size: 9px;">Approved by
                                                                            System</p>
                                                                    @endif
                                                                    <br>
                                                                    <br>
                                                                </th>
                                                                <th style="border-top: none !important;">
                                                                    <br>
                                                                    @if ($data_bast->a_bpo != null)
                                                                        <p style="color: red;font-size: 9px;">Approved by
                                                                            System</p>
                                                                    @endif
                                                                    <br>
                                                                    <br>
                                                                </th>
                                                                <th style="border-top: none !important;">
                                                                    <br>
                                                                    @if ($data_bast->a_vp_unit != null)
                                                                        <p style="color: red;font-size: 9px;">Approved by
                                                                            System</p>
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
                                    </div>
                                    <div class="tab-pane" id="log-pengajuan" role="tabpanel">
                                        <div class="card">
                                            <div class="card-body">
                                                <table id="dt_log_pengajuan"
                                                    class="table table-bordered dt-responsive  nowrap w-100">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Nama</th>
                                                            <th>Proses</th>
                                                            <th>Pesan</th>
                                                            <th>Status</th>
                                                            <th>Terakhir di Update</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

        @include('layouts.footer')
    </div>
@endsection
@section('js')
    <script>
        $("#tap_log_pengajuan").on("click", function() {
            $('#dt_log_pengajuan').DataTable().clear().destroy();
            $("#dt_log_pengajuan").DataTable({
                searching: false,
                processing: true,
                serverSide: true,
                ajax: '{{ url()->current() }}',
                columns: [{
                        "data": null,
                        "sortable": false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    {
                        data: 'nama',
                        name: 'nama'
                    },
                    {
                        data: 'proses',
                        name: 'proses'
                    },
                    {
                        data: 'pesan',
                        name: 'pesan'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'update',
                        name: 'update'
                    },

                ]
            })
        })
    </script>

    <script src="{{ asset('assets/libs/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/libs/spectrum-colorpicker2/spectrum.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap-timepicker/js/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js') }}"></script>
    <script src="{{ asset('assets/libs/%40chenfengyuan/datepicker/datepicker.min.js') }}"></script>

    <!-- form advanced init -->
    <script src="{{ asset('assets/js/pages/form-advanced.init.js') }}"></script>
@endsection
