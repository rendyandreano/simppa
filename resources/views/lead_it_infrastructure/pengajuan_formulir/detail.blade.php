@extends('layouts.app')

@section('content')
    {!! Toastr::message() !!}
    <div class="main-content">
        @if ($errors->any())
            {{ \Brian2694\Toastr\Facades\Toastr::error('Wajib Mengisi formulir yang telah disediakan', 'Failed', ['positionClass' => 'toast-top-right']) }}
            {!! Toastr::message() !!}
        @endif

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Pengajuan Dokumen BAST</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-start mb-4">
                                    <div>
                                        <a href="{{ route('sp-lii-pengajuan', ['data' => 'default']) }}" type="button"
                                            class="btn btn-outline-secondary waves-effect waves-light">
                                            <i class="bx bx-left-arrow-alt font-size-17 align-middle me-2"></i> Kembali
                                        </a>
                                    </div>
                                    {{--                                    <div> --}}
                                    {{--                                        <h5>Mode Edit Formulir</h5> --}}
                                    {{--                                        <input type="checkbox" id="switch6" switch="primary" checked /> --}}
                                    {{--                                        <label for="switch6" data-on-label="Yes" data-off-label="No"></label> --}}
                                    {{--                                    </div> --}}
                                </div>
                                <h4 class="card-title">Formulir Pengajuan Migrasi</h4>
                                <p class="card-title-desc">Mohon isi formulir dengan benar</p>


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
                                        <a class="nav-link" data-bs-toggle="tab" href="#Formulir-Bast-Migrasi"
                                            role="tab">
                                            <span class="d-block d-sm-none"><i class="fas fa-wrench"></i></span>
                                            <span class="d-none d-sm-block">Formulir BAST Migrasi</span>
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
                                                                <h5 class="font-size-15">Dokumen Hasil Pengujian</h5>
                                                            </div>
                                                            <div class="text-muted mb-4">
                                                                @if ($data_pengajuan->name_file != null)
                                                                    <a class="btn btn-primary waves-effect waves-light"
                                                                        href="{{ route('view-pdf', ['hasil_pengujian', $data_pengajuan->name_file]) }}"
                                                                        target="_blank">
                                                                        <i class="bx bxs-cloud-download me-2"></i>Cetak
                                                                        Dokumen Hasil Pengujian
                                                                    </a>
                                                                @else
                                                                    <button disabled
                                                                        class="btn btn-secondary waves-effect waves-light"
                                                                        href="#">
                                                                        <i class="bx bxs-cloud-download me-2"></i>Cetak
                                                                        Dokumen Hasil Pengujian
                                                                    </button>
                                                                @endif

                                                            </div>
                                                            <div class="product-color">
                                                                <h5 class="font-size-15">Cetak Formulir :</h5>
                                                            </div>
                                                            <div class="text-muted mb-4">
                                                                <a class="btn btn-danger waves-effect waves-light mt-2 me-1"
                                                                    href="{{ route('sp-lii-detail-web-form', $data_pengajuan->kode_unik) }}">
                                                                    <i class="bx bxs-file-pdf me-2"></i>Cetak Formulir
                                                                </a>
                                                            </div>
                                                            <div class="product-color">
                                                                <h5 class="font-size-15">File Dokumentasi :</h5>
                                                            </div>
                                                            <div class="text-muted mb-4">
                                                                <a class="btn btn-info waves-effect waves-light mt-2 me-1"
                                                                    href="{{ route('sp-lii-detail-web-dokumen', $data_pengajuan->kode_unik) }}">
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
                                                        {{--                                                        <div class="text"> --}}
                                                        {{--                                                            <a class="btn btn-primary waves-effect waves-light mt-2 me-1" id="sa-warning-iti-prod"> --}}
                                                        {{--                                                                <i class="bx bx-check-square me-2"></i>Approve --}}
                                                        {{--                                                            </a> --}}
                                                        {{--                                                            <a class="btn btn-warning waves-effect mt-2 waves-light" href="" data-bs-toggle="modal" data-bs-target="{{__("#Revisi".$data_pengajuan->id)}}"> --}}
                                                        {{--                                                                <i class="bx bx-edit-alt me-2"></i>Revisi --}}
                                                        {{--                                                            </a> --}}
                                                        {{--                                                        </div> --}}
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
                                                <div class="mt-5 ">
                                                    <h5 class="mb-3">Gambaran File :</h5>
                                                    <div class="table-responsive d-flex justify-content-center">
                                                        <table class="table table-bordered dt-responsive"
                                                            style="border-collapse: collapse;width: auto;alignment: center;padding: 10%;">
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
                                        <form action="{{ route('sp-lii-pengajuan-aproval', $data_pengajuan->kode_unik) }}"
                                            id="form_bast" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="mb-3 row">
                                                <label for="example-text-input" class="col-md-2 col-form-label">Nomer
                                                    Surat BAST <strong><code>*</code></strong></label>
                                                <div class="col-md-10">
                                                    <input class="form-control" type="text" placeholder="nomer_surat"
                                                        name="nomer_surat" id="example-text-input"
                                                        value="{{ $nomer_bast->nomer_surat }}/{{ $nomer_bast->type_surat }}/{{ $nomer_bast->kode_unit }}/{{ $nomer_bast->type_permintaan }}/{{ date_format(date_create($nomer_bast->created_at), 'Y') }}"
                                                        readonly>
                                                </div>
                                            </div>
                                            <div class="mb-3 row">
                                                <label for="example-text-input" class="col-md-2 col-form-label">Nama
                                                    Pemohon <strong><code>*</code></strong></label>
                                                <div class="col-md-10">
                                                    <input class="form-control" type="text" placeholder="Nama Pemohon"
                                                        name="nama" id="example-text-input"
                                                        value="{{ $data_pengajuan->nama }}" readonly>
                                                </div>
                                            </div>
                                            <div class="mb-3 row">
                                                <label for="example-text-input" class="col-md-2 col-form-label">Nama
                                                    Aplikasi <strong><code>*</code></strong></label>
                                                <div class="col-md-10">
                                                    <input class="form-control" type="text"
                                                        placeholder="Nama Aplikasi" name="nama_aplikasi"
                                                        id="example-text-input"
                                                        value="{{ $data_pengajuan->nama_aplikasi }}" readonly>
                                                </div>
                                            </div>
                                            <div class="mb-3 row">
                                                <label for="example-text-input" class="col-md-2 col-form-label">Unit
                                                    Kerja/Bagian <strong><code>*</code></strong></label>
                                                <div class="col-md-10">
                                                    <input class="form-control" type="text"
                                                        placeholder="Sesuai dengan kebutuhan system" name="unit"
                                                        id="example-text-input" value="{{ $data_pengajuan->unitName }}"
                                                        readonly>
                                                </div>
                                            </div>
                                            <div class="mb-3 row">
                                                <label for="example-datetime-local-input"
                                                    class="col-md-2 col-form-label">Tanggal Permintaan
                                                    <strong><code>*</code></strong></label>
                                                <div class="col-md-10">
                                                    <div class="input-group" id="datepicker2">
                                                        <input type="text" class="form-control"
                                                            id="example-datetime-local-input"
                                                            data-date-container='#datepicker2' data-provide="datepicker"
                                                            data-date-autoclose="true"
                                                            value="{{ date_format(date_create($data_pengajuan->created_at), 'd/m/Y') }}"
                                                            name="tgl_permintaan" disabled>
                                                        <span class="input-group-text"><i
                                                                class="mdi mdi-calendar"></i></span>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="mb-3 row">
                                                <label for="example-search-input" class="col-md-2 col-form-label">Mode
                                                    Edit Formulir <strong><code>*</code></strong></label>
                                                <div class="col-md-10">
                                                    <input type="checkbox" name="check" id="mode_edit"
                                                        switch="primary" onchange="editdata(this);" />
                                                    <label for="mode_edit" data-on-label="Yes"
                                                        data-off-label="No"></label>
                                                </div>

                                            </div>
                                            <div class="mb-3 row">
                                                <label for="example-search-input" class="col-md-2 col-form-label">Uraian
                                                    Pekerjaan <strong><code>*</code></strong></label>
                                                <div class="col-md-10">
                                                    <textarea class="form-control" rows="3" placeholder="Deskripsi Singkat Keterangan Versi Mobile" id="uraian_p"
                                                        name="uraian">{{ $data_pengajuan->deskripsi_pekerjaan }}</textarea>
                                                </div>
                                            </div>
                                            <div class="mb-3 row">
                                                <label for="example-datetime-local-input"
                                                    class="col-md-2 col-form-label">Tanggal Migrasi
                                                    <strong><code>*</code></strong></label>
                                                <div class="col-md-10">
                                                    <div class="input-group" id="datepicker2">
                                                        <input type="text" class="form-control" id="tgl_migrasi"
                                                            data-date-container='#datepicker2' data-provide="datepicker"
                                                            data-date-autoclose="true" name="tgl_migrasi"
                                                            value="{{ date_format(date_create($data_pengajuan->date_migrasi), 'd/m/Y') }}">
                                                        <span class="input-group-text"><i
                                                                class="mdi mdi-calendar"></i></span>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="mb-3 row">
                                                <label for="example-datetime-local-input"
                                                    class="col-md-2 col-form-label">Tanggal Serah Terima
                                                    <strong><code>*</code></strong></label>
                                                <div class="col-md-10">
                                                    <div class="input-group" id="datepicker2">
                                                        <input type="text" class="form-control" id="serah-terima"
                                                            data-date-container='#datepicker2' data-provide="datepicker"
                                                            data-date-autoclose="true" name="tgl_serah_terima"
                                                            value="{{ date_format(date_create($data_pengajuan->date_serah_terima), 'd/m/Y') }}">
                                                        <span class="input-group-text"><i
                                                                class="mdi mdi-calendar"></i></span>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="mb-3 row">
                                                <label for="example-search-input" class="col-md-2 col-form-label">Catatan
                                                    <strong><code>*</code></strong></label>
                                                <div class="col-md-10">
                                                    <textarea class="form-control" rows="3" placeholder="Catatan Pekerjaan" id="catatan" name="catatan">{{ $data_pengajuan->note }}</textarea>
                                                </div>
                                            </div>
                                            <div class="mt-1">
                                                <a id="btn_revisi_khusus"
                                                    class="btn btn-warning waves-effect waves-light btn-lg float-end"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="{{ __('#Revisi' . $data_pengajuan->id) }}"
                                                    style="margin-right: 10px;">
                                                    <i class="bx bx-edit-alt me-2"></i>Revisi Khusus
                                                </a>
                                                <button style="display: none;margin-right: 10px;" disabled type="button"
                                                    id="submit_revisi_loading"
                                                    class="btn btn-warning waves-effect waves-light btn-lg float-end">
                                                    <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i>
                                                    Loading.......
                                                </button>
                                                <a class="btn btn-primary waves-effect waves-light btn-lg float-end "
                                                    style="margin-right: 1%;" id="sa-warning-iti-bast">
                                                    <i class="bx bx-check-square me-2"></i>Approve
                                                </a>
                                                <button style="display: none;margin-right: 10px;" disabled type="button"
                                                    id="submit_loading"
                                                    class="btn btn-primary waves-effect waves-light btn-lg float-end">
                                                    <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i>
                                                    Loading.......
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="{{ __('Revisi' . $data_pengajuan->id) }}" class="modal fade" tabindex="-1"
                            aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="myModalLabel">Revisi Khusus Pengajuan Formulir</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('sp-lii-pengajuan-revisi', $data_pengajuan->kode_unik) }}"
                                        method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <div>
                                                <div class="form-group mb-4">
                                                    <label class="col-md-12 col-form-label">Kembalikan Formulir Kepada:
                                                        <strong><code>*</code></strong></label>
                                                    <div class="col-md-12">
                                                        <select class="form-select" name="reback"
                                                            onchange="check(this)">
                                                            <option selected disabled>Pilih Metode Testing</option>
                                                            <option value="0">Penetration Testing</option>
                                                            <option value="1">Load Testing</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-group mb-4">
                                                    <label for="input-date1">Pesan</label>
                                                    <textarea class="form-control" rows="5" placeholder="Pesan Pengajuan Formulir" name="pesan"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button id="btn_back_revisi" type="button"
                                                class="btn btn-danger waves-effect"
                                                data-bs-dismiss="modal">Kembali</button>
                                            <button id="btn_simpan_revisi" type="submit"
                                                class="btn btn-primary waves-effect waves-light">Simpan</button>
                                            <button style="display: none;" disabled type="button"
                                                id="submit_loading_revisi"
                                                class="btn btn-primary waves-effect waves-light">
                                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i>
                                                Loading.......
                                            </button>
                                        </div>
                                    </form>
                                </div><!-- /.modal-content -->
                            </div><!-- /.modal-dialog -->
                        </div><!-- /.modal -->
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
    <script src="{{ asset('assets/libs/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/libs/spectrum-colorpicker2/spectrum.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap-timepicker/js/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js') }}"></script>
    <script src="{{ asset('assets/libs/%40chenfengyuan/datepicker/datepicker.min.js') }}"></script>

    <!-- form advanced init -->
    <script src="{{ asset('assets/js/pages/form-advanced.init.js') }}"></script>


    <script>
        $(document).ready(function() {
            document.getElementById("mode_edit").checked = false;
            document.getElementById("uraian_p").disabled = true;
            document.getElementById("tgl_migrasi").disabled = true;
            document.getElementById("serah-terima").disabled = true;
            document.getElementById("catatan").disabled = true;

            $('#btn_simpan_revisi').on("click", function() {
                document.getElementById("btn_simpan_revisi").style.display = "none";
                document.getElementById("submit_loading_revisi").style.display = "block";
                document.getElementById("sa-warning-iti-bast").style.pointerEvents = "none";
                document.getElementById("btn_revisi_khusus").style.pointerEvents = "none";
                document.getElementById("btn_back_revisi").style.pointerEvents = "none";

            })
        });

        function editdata(that) {

            if ($('#mode_edit').is(":checked")) {
                console.log("Yes")
                document.getElementById("uraian_p").disabled = false;
                document.getElementById("tgl_migrasi").disabled = false;
                document.getElementById("serah-terima").disabled = false;
                document.getElementById("catatan").disabled = false;
            } else {
                console.log("NO")
                document.getElementById("uraian_p").disabled = true;
                document.getElementById("tgl_migrasi").disabled = true;
                document.getElementById("serah-terima").disabled = true;
                document.getElementById("catatan").disabled = true;
            }
        };


        ! function(t) {
            "use strict";

            function e() {}

            e.prototype.init = function() {
                t("#sa-warning-iti-bast").click(function() {
                    Swal.fire({
                        title: "Apakah Anda Yakin?",
                        text: "Formulir Dinyatakan Lolos Fase Persetujuan AVP IT INFRASTRUCTURE!",
                        icon: "warning",
                        showCancelButton: !0,
                        confirmButtonColor: "#34c38f",
                        cancelButtonColor: "#f46a6a",
                        confirmButtonText: "Ya, Saya Setuju"
                    }).then(function(t) {
                        if (t.value === true) {
                            document.getElementById("sa-warning-iti-bast").style.display = "none";
                            document.getElementById("submit_loading").style.display = "block";
                            document.getElementById("btn_revisi_khusus").style.pointerEvents = "none";
                            $("#form_bast").submit();
                        }
                    })
                })
            }, t.SweetAlert = new e, t.SweetAlert.Constructor = e
        }(window.jQuery),
        function() {
            "use strict";
            window.jQuery.SweetAlert.init()
        }();
    </script>
@endsection
