@extends("layouts.app")
@section("content")
    {!! Toastr::message() !!}
    <div class="main-content">
        @if($errors -> any())
            {{\Brian2694\Toastr\Facades\Toastr::error('Formulir Gagal Diupdate', 'Failed', ["positionClass" => "toast-top-right"])}}
            {!! Toastr::message() !!}
        @endif
        @if($data_pengajuan->type == "Website")
            <div class="page-content">
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Pengajuan Aplikasi Website</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-12">
                                <form action="{{route("revisi-post-sp-bpo-main-page", $data_pengajuan -> kode_unik)}}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h4 class="card-title">Formulir Pengajuan Migrasi</h4>
                                                    <p class="card-title-desc">Mohon isi formulir dengan benar</p>

                                                </div>
                                                <div>
                                                    <a href="" class="btn btn-warning waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#Pesan_Modal">
                                                        <i class="fas fa-exclamation-triangle"></i> Catatan Revisi</a>
                                                </div>
                                            </div>

                                            <!-- Nav tabs -->
                                            <ul class="nav nav-pills nav-justified" role="tablist">
                                                <li class="nav-item waves-effect waves-light">
                                                    <a class="nav-link active" data-bs-toggle="tab" href="#Formulir-Umum" role="tab">
                                                        <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                                                        <span class="d-none d-sm-block">Formulir Umum</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item waves-effect waves-light">
                                                    <a class="nav-link" data-bs-toggle="tab" href="#Formulir-Insfrastruktur" role="tab">
                                                        <span class="d-block d-sm-none"><i class="fas fa-wrench"></i></span>
                                                        <span class="d-none d-sm-block">Formulir Insfrastruktur</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item waves-effect waves-light">
                                                    <a class="nav-link" data-bs-toggle="tab" href="#Formulir-Dokumentasi" role="tab">
                                                        <span class="d-block d-sm-none"><i class="far fa-file-alt"></i></span>
                                                        <span class="d-none d-sm-block">Formulir Dokumentasi</span>
                                                    </a>
                                                </li>
                                            </ul>

                                            <!-- Tab panes -->
                                            <div class="tab-content p-3 text-muted">
                                                <div class="tab-pane active" id="Formulir-Umum" role="tabpanel">
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Nama Aplikasi <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Nama Aplikasi" name="nama_aplikasi"
                                                                   id="example-text-input" value="{{$data_pengajuan->nama_aplikasi}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-search-input" class="col-md-2 col-form-label">Deskripsi Aplikasi <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <textarea class="form-control" rows="5" placeholder="Deskripsi Singkat Aplikasi" name="deskripsi_aplikasi">{{$data_pengajuan->deskripsi_aplikasi}}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Usulan Sub-Domain <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="www.nama_domain.pg.id" name="alamat_subdomain"
                                                                   id="example-text-input" value="{{$data_pengajuan -> alamat_subdomain}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label class="col-md-2 col-form-label">Bahasa Pemrograman Web <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <select class="form-select" name="bahasa_pemrograman" onchange="check(this)">
                                                                <option selected disabled>Pilih Bahasa Pemrograman</option>
                                                                @foreach($data_web as $items_web)
                                                                    <option value="{{$items_web -> nama}}" {{$data_pengajuan -> bahasa_pemrograman == $items_web -> nama ? "selected" : ""}}>{{$items_web -> nama}}</option>
                                                                @endforeach
                                                                <option value="Lain-Lain" {{$data_pengajuan -> bahasa_pemrograman == "Lain-Lain" ? "selected" : ""}}>Lain-Lain</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" id="bahasa_lainnya" style="display: none;" class="col-md-2 col-form-label">Bahasa Pemrograman Lainnya</label>
                                                        <div class="col-md-10" id="bahasa_lainnya1" style="display: none;">
                                                            <input class="form-control"  type="text" placeholder="Bahasa Pemrograman Lainnya" name="bahasa_pemrograman_lainnya"
                                                                   id="example-text-input" value="{{$data_pengajuan -> bahasa_pemrograman_lainnya}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label class="col-md-2 col-form-label">DBMS <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <select class="form-select" name="dbms">
                                                                <option selected disabled>Pilih DataBase</option>
                                                                @foreach($data_dbms as $items_dbms)
                                                                    <option value="{{$items_dbms -> nama}}" {{$data_pengajuan -> dbms == $items_dbms -> nama ? "selected" : ""}}>{{$items_dbms -> nama}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    {{--                                            <div class="mb-3 row">--}}
                                                    {{--                                                <label class="col-md-2 col-form-label">Metode Development <strong><code>*</code></strong></label>--}}
                                                    {{--                                                <div class="col-md-10">--}}
                                                    {{--                                                    <select class="form-select" name="type_development">--}}
                                                    {{--                                                        <option selected disabled>Pilih Metode Development</option>--}}
                                                    {{--                                                        <option value="1" {{$data_pengajuan -> type_development == "1" ? "selected" : ""}}>In House Teknologi Informasi</option>--}}
                                                    {{--                                                        <option value="0" {{$data_pengajuan -> type_development == "0" ? "selected" : ""}}>Internal / Vendor</option>--}}
                                                    {{--                                                    </select>--}}
                                                    {{--                                                </div>--}}
                                                    {{--                                            </div>--}}
                                                </div>
                                                <div class="tab-pane" id="Formulir-Insfrastruktur" role="tabpanel">
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Operating System <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Ex : Windows, Linux, Ubuntu" name="operating_system"
                                                                   id="example-text-input" value="{{$data_pengajuan -> operating_system}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Memory <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Ex : 4 GB, 8 GB, 16 GB" name="memory"
                                                                   id="example-text-input" value="{{$data_pengajuan -> memory}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Storage <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Sesuai dengan kebutuhan system" name="storage"
                                                                   id="example-text-input" value="{{$data_pengajuan -> storage}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Prosessor(Core) <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Ex : 2 Core, 4 Core, 8 Core" name="prosessor"
                                                                   id="example-text-input" value="{{$data_pengajuan -> prosessor}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Versi Bahasa Pemrograman <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Ex : PHP 7.2, ASP.Net MVC 5" name="versi_bahasa_pemrograman"
                                                                   id="example-text-input" value="{{$data_pengajuan -> versi_bahasa_pemrograman}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Add-On Khusus <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" name="add_on_khusus"
                                                                   id="example-text-input" value="{{$data_pengajuan -> add_on_khusus}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Internet/Intranet <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" name="internet"
                                                                   id="example-text-input" value="{{$data_pengajuan -> internet}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Jam Traffic System <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Ex : 19.00 - 20.00, 22.00-23.59" name="jam_traffic"
                                                                   id="example-text-input" value="{{$data_pengajuan -> jam_traffic}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label class="col-md-2 col-form-label">Jam Operasional <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <select class="form-select" name="jam_operasional">
                                                                <option selected disabled>Pilih Jam Operasional</option>
                                                                <option value="24 Jam" {{$data_pengajuan -> jam_operasional == "24 Jam" ? "selected" : ""}}>24 Jam</option>
                                                                <option value="Jam kerja" {{$data_pengajuan -> jam_operasional == "Jam kerja" ? "selected" : ""}}>Jam kerja</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Web Server</label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Ex : Apache, Nginx, IIS" name="web_server"
                                                                   id="example-text-input" value="{{$data_pengajuan -> web_server}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Pertumbuhan Data</label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="MB/Bulan" name="pertumbuhan_data"
                                                                   id="example-text-input" value="{{$data_pengajuan -> pertumbuhan_data}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Versi DataBase</label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Ex : PostgreSQL 13.3, SQL SERVER 2019" name="versi_database"
                                                                   id="example-text-input" value="{{$data_pengajuan -> versi_database}}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane" id="Formulir-Dokumentasi" role="tabpanel">
                                                    <div class="mb-3">
                                                        <label class="form-label">Dokumen BRD</label>
                                                        <div class="row">
                                                            <div class="input-group">
                                                                <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile01">Dokumen BRD</label>
                                                                <input type="file" class="form-control" id="inputGroupFile01" name="brd">
                                                            </div>
                                                        </div>
                                                        <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Dokumen UAT</label>
                                                        <div class="row">
                                                            <div class="input-group">
                                                                <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile02">Dokumen UAT</label>
                                                                <input type="file" class="form-control" id="inputGroupFile02" name="uat">
                                                            </div>
                                                        </div>
                                                        <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Dokumen EUT</label>
                                                        <div class="row">
                                                            <div class="input-group">
                                                                <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile03">Dokumen EUT</label>
                                                                <input type="file" class="form-control" id="inputGroupFile03" name="eut">
                                                            </div>
                                                        </div>
                                                        <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Dokumen User Manual</label>
                                                        <div class="row">
                                                            <div class="input-group">
                                                                <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile04">Dokumen User Manual</label>
                                                                <input type="file" class="form-control" id="inputGroupFile04" name="user_manual">
                                                            </div>
                                                        </div>
                                                        <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Dokumen BAST</label>
                                                        <div class="row">
                                                            <div class="input-group">
                                                                <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile05">Dokumen BAST</label>
                                                                <input type="file" class="form-control" id="inputGroupFile05" name="bast">
                                                            </div>
                                                        </div>
                                                        <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    </div>
                                                    <div>
                                                        <div>
                                                            <a href="" class="btn btn-danger waves-effect waves-light btn-lg float-end">Kembali</a>
                                                            <button type="submit" class="btn btn-primary waves-effect waves-light btn-lg float-end" style="margin-right: 10px;">Simpan</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Show Message -->
                                            <div id="Pesan_Modal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="myModalLabel">Catatan Revisi</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div>
                                                                <div class="form-group mb-4">
                                                                    <label for="input-date1">Dibuat Oleh:</label>
                                                                    <p>{{$data_pesan->nama}}</p>
                                                                </div>
                                                                <div class="form-group mb-4">
                                                                    <label for="input-date1">Catatan</label>
                                                                    <textarea class="form-control" rows="5" placeholder="Pesan Pengajuan Formulir" name="pesan" readonly="true">{{$data_pesan->pesan}}</textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-danger waves-effect" data-bs-dismiss="modal">Kembali</button>
                                                            {{--                                                    <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>--}}
                                                        </div>
                                                    </div><!-- /.modal-content -->
                                                </div><!-- /.modal-dialog -->
                                            </div><!-- /.modal -->
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div> <!-- container-fluid -->
                </div>
        @else
            <div class="page-content">
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Pengajuan Aplikasi Mobile</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-12">
                                <form action="{{route("revisi-post-sp-bpo-main-page", $data_pengajuan -> kode_unik)}}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h4 class="card-title">Formulir Pengajuan Migrasi</h4>
                                                    <p class="card-title-desc">Mohon isi formulir dengan benar</p>

                                                </div>
                                                <div>
                                                    <a href="" class="btn btn-warning waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#Pesan_Modal">
                                                        <i class="fas fa-exclamation-triangle"></i> Catatan Revisi</a>
                                                </div>
                                            </div>

                                            <!-- Nav tabs -->
                                            <ul class="nav nav-pills nav-justified" role="tablist">
                                                <li class="nav-item waves-effect waves-light">
                                                    <a class="nav-link active" data-bs-toggle="tab" href="#Formulir-Umum" role="tab">
                                                        <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                                                        <span class="d-none d-sm-block">Formulir Umum</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item waves-effect waves-light">
                                                    <a class="nav-link" data-bs-toggle="tab" href="#Formulir-Insfrastruktur" role="tab">
                                                        <span class="d-block d-sm-none"><i class="fas fa-wrench"></i></span>
                                                        <span class="d-none d-sm-block">Formulir Insfrastruktur</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item waves-effect waves-light">
                                                    <a class="nav-link" data-bs-toggle="tab" href="#Formulir-Dokumentasi" role="tab">
                                                        <span class="d-block d-sm-none"><i class="far fa-file-alt"></i></span>
                                                        <span class="d-none d-sm-block">Formulir Dokumentasi</span>
                                                    </a>
                                                </li>
                                            </ul>

                                            <!-- Tab panes -->
                                            <div class="tab-content p-3 text-muted">
                                                <div class="tab-pane active" id="Formulir-Umum" role="tabpanel">
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Nama Aplikasi <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Nama Aplikasi" name="nama_aplikasi"
                                                                   id="example-text-input" value="{{$data_pengajuan->nama_aplikasi}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-search-input" class="col-md-2 col-form-label">Deskripsi Aplikasi <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <textarea class="form-control" rows="5" placeholder="Deskripsi Singkat Aplikasi" name="deskripsi_aplikasi">{{$data_pengajuan -> deskripsi_aplikasi }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Usulan Sub-Domain <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="www.nama_domain.pg.id" name="alamat_subdomain"
                                                                   id="example-text-input" value="{{$data_pengajuan -> alamat_subdomain}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Versi Mobile <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Ex : 1.2.0" name="versi_mobile"
                                                                   id="example-text-input" value="{{$data_pengajuan -> versi_mobile}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-search-input" class="col-md-2 col-form-label">Keterangan Versi Mobile <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <textarea class="form-control" rows="3" placeholder="Deskripsi Singkat Keterangan Versi Mobile" name="keterangan_versi_mobile">{{$data_pengajuan -> keterangan_versi_mobile}}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label class="col-md-2 col-form-label">Bahasa Pemrograman Web <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <select class="form-select" name="bahasa_pemrograman" onchange="check(this)">
                                                                <option selected disabled>Pilih Bahasa Pemrograman</option>
                                                                @foreach($data_web as $items_web)
                                                                    <option value="{{$items_web -> nama}}" {{$data_pengajuan -> bahasa_pemrograman == $items_web -> nama ? "selected" : ""}}>{{$items_web -> nama}}</option>
                                                                @endforeach
                                                                <option value="Lain-Lain" {{$data_pengajuan -> bahasa_pemrograman == "Lain-Lain" ? "selected" : ""}}>Lain-Lain</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" id="bahasa_lainnya" style="display: none;" class="col-md-2 col-form-label">Bahasa Pemrograman Lainnya</label>
                                                        <div class="col-md-10" id="bahasa_lainnya1" style="display: none;">
                                                            <input class="form-control"  type="text" placeholder="Bahasa Pemrograman Lainnya" name="bahasa_pemrograman_lainnya"
                                                                   id="example-text-input" value="{{$data_pengajuan -> bahasa_pemrograman_lainnya}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label class="col-md-2 col-form-label">Bahasa Pemrograman Mobile <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <select class="form-select" name="bahasa_pemrograman_mobile">
                                                                <option selected disabled>Pilih Bahasa Pemrograman</option>
                                                                @foreach($data_mobile as $items_mobile)
                                                                    <option value="{{$items_mobile -> nama}}" {{$data_pengajuan -> bahasa_pemrograman_mobile == $items_mobile -> nama ? "selected" : ""}}>{{$items_mobile -> nama}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label class="col-md-2 col-form-label">DBMS <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <select class="form-select" name="dbms">
                                                                <option selected disabled>Pilih DataBase</option>
                                                                @foreach($data_dbms as $items_dbms)
                                                                    <option value="{{$items_dbms -> nama}}" {{$data_pengajuan -> dbms == $items_dbms -> nama ? "selected" : ""}}>{{$items_dbms -> nama}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    {{--                                            <div class="mb-3 row">--}}
                                                    {{--                                                <label class="col-md-2 col-form-label">Metode Development <strong><code>*</code></strong></label>--}}
                                                    {{--                                                <div class="col-md-10">--}}
                                                    {{--                                                    <select class="form-select" name="type_development">--}}
                                                    {{--                                                        <option selected disabled>Pilih Metode Development</option>--}}
                                                    {{--                                                        <option value="1" {{$data_pengajuan -> type_development == "1" ? "selected" : ""}}>In House Teknologi Informasi</option>--}}
                                                    {{--                                                        <option value="0" {{$data_pengajuan -> type_development == "0" ? "selected" : ""}}>Internal / Vendor</option>--}}
                                                    {{--                                                    </select>--}}
                                                    {{--                                                </div>--}}
                                                    {{--                                            </div>--}}
                                                </div>
                                                <div class="tab-pane" id="Formulir-Insfrastruktur" role="tabpanel">
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Operating System <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Ex : Windows, Linux, Ubuntu" name="operating_system"
                                                                   id="example-text-input" value="{{$data_pengajuan -> operating_system}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Memory <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Ex : 4 GB, 8 GB, 16 GB" name="memory"
                                                                   id="example-text-input" value="{{$data_pengajuan -> memory}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Storage <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Sesuai dengan kebutuhan system" name="storage"
                                                                   id="example-text-input" value="{{$data_pengajuan -> storage}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Prosessor(Core) <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Ex : 2 Core, 4 Core, 8 Core" name="prosessor"
                                                                   id="example-text-input" value="{{$data_pengajuan -> prosessor}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Versi Bahasa Pemrograman <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Ex : PHP 7.2, ASP.Net MVC 5" name="versi_bahasa_pemrograman"
                                                                   id="example-text-input" value="{{$data_pengajuan -> versi_bahasa_pemrograman}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Add-On Khusus <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" name="add_on_khusus"
                                                                   id="example-text-input" value="{{$data_pengajuan -> add_on_khusus}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Internet/Intranet <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" name="internet"
                                                                   id="example-text-input" value="{{$data_pengajuan -> internet}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Jam Traffic System <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Ex : 19.00 - 20.00, 22.00-23.59" name="jam_traffic"
                                                                   id="example-text-input" value="{{$data_pengajuan -> jam_traffic}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label class="col-md-2 col-form-label">Jam Operasional <strong><code>*</code></strong></label>
                                                        <div class="col-md-10">
                                                            <select class="form-select" name="jam_operasional">
                                                                <option selected disabled>Pilih Jam Operasional</option>
                                                                <option value="24 Jam" {{$data_pengajuan -> jam_operasional == "24 Jam" ? "selected" : ""}}>24 Jam</option>
                                                                <option value="Jam kerja" {{$data_pengajuan -> jam_operasional == "Jam kerja" ? "selected" : ""}}>Jam kerja</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Web Server</label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Ex : Apache, Nginx, IIS" name="web_server"
                                                                   id="example-text-input" value="{{$data_pengajuan -> web_server}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Pertumbuhan Data</label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="MB/Bulan" name="pertumbuhan_data"
                                                                   id="example-text-input" value="{{$data_pengajuan -> pertumbuhan_data}}">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Versi DataBase</label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" placeholder="Ex : PostgreSQL 13.3, SQL SERVER 2019" name="versi_database"
                                                                   id="example-text-input" value="{{$data_pengajuan -> versi_database}}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane" id="Formulir-Dokumentasi" role="tabpanel">
                                                    <div class="mb-3">
                                                        <label class="form-label">Dokumen BRD</label>
                                                        <div class="row">
                                                            <div class="input-group">
                                                                <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile01">Dokumen BRD</label>
                                                                <input type="file" class="form-control" id="inputGroupFile01" name="brd">
                                                            </div>
                                                        </div>
                                                        <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Dokumen UAT</label>
                                                        <div class="row">
                                                            <div class="input-group">
                                                                <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile02">Dokumen UAT</label>
                                                                <input type="file" class="form-control" id="inputGroupFile02" name="uat">
                                                            </div>
                                                        </div>
                                                        <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Dokumen EUT</label>
                                                        <div class="row">
                                                            <div class="input-group">
                                                                <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile03">Dokumen EUT</label>
                                                                <input type="file" class="form-control" id="inputGroupFile03" name="eut">
                                                            </div>
                                                        </div>
                                                        <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Dokumen User Manual</label>
                                                        <div class="row">
                                                            <div class="input-group">
                                                                <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile04">Dokumen User Manual</label>
                                                                <input type="file" class="form-control" id="inputGroupFile04" name="user_manual">
                                                            </div>
                                                        </div>
                                                        <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Dokumen BAST</label>
                                                        <div class="row">
                                                            <div class="input-group">
                                                                <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile05">Dokumen BAST</label>
                                                                <input type="file" class="form-control" id="inputGroupFile05" name="bast">
                                                            </div>
                                                        </div>
                                                        <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    </div>
                                                    <div>
                                                        <div>
                                                            <a href="" class="btn btn-danger waves-effect waves-light btn-lg float-end">Kembali</a>
                                                            <button type="submit" class="btn btn-primary waves-effect waves-light btn-lg float-end" style="margin-right: 10px;">Simpan</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Show Message -->
                                            <div id="Pesan_Modal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="myModalLabel">Catatan Revisi</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div>
                                                                <div class="form-group mb-4">
                                                                    <label for="input-date1">Dibuat Oleh:</label>
                                                                    <p>{{$data_pesan->nama}}</p>
                                                                </div>
                                                                <div class="form-group mb-4">
                                                                    <label for="input-date1">Catatan</label>
                                                                    <textarea class="form-control" rows="5" placeholder="Pesan Pengajuan Formulir" name="pesan" readonly="true">{{$data_pesan->pesan}}</textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-danger waves-effect" data-bs-dismiss="modal">Kembali</button>
                                                            {{--                                                    <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>--}}
                                                        </div>
                                                    </div><!-- /.modal-content -->
                                                </div><!-- /.modal-dialog -->
                                            </div><!-- /.modal -->
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div> <!-- container-fluid -->
                </div>
        @endif
        <!-- End Page-content -->

        @include("layouts.footer")
    </div>
@endsection
@section("js")
    <script>
        function check(that){
            if (that.value == "Lain-Lain"){
                document.getElementById("bahasa_lainnya").style.display = "block";
                document.getElementById("bahasa_lainnya1").style.display = "block";
            }else {
                document.getElementById("bahasa_lainnya").style.display = "none";
                document.getElementById("bahasa_lainnya1").style.display = "none";
            }
        }
    </script>
@endsection
