@extends("layouts.app")
@section("content")
    @if($data_draft->type == "Website")
        {!! Toastr::message() !!}
        <div class="main-content">
            @if($errors -> any())
                {{\Brian2694\Toastr\Facades\Toastr::error('Formulir Gagal Diupdate', 'Failed', ["positionClass" => "toast-top-right"])}}
                {!! Toastr::message() !!}
            @endif

            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0 font-size-18">Drafter Pengajuan Aplikasi Website</h4>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row">
                        <div class="col-12">
                            <form method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h4 class="card-title">Drafter Formulir Pengajuan Migrasi</h4>
                                                <p class="card-title-desc">Mohon isi formulir dengan benar</p>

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
                                                               id="example-text-input" value="{{$data_draft->nama_aplikasi}}">
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-search-input" class="col-md-2 col-form-label">Deskripsi Aplikasi <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <textarea class="form-control" rows="5" placeholder="Deskripsi Singkat Aplikasi" name="deskripsi_aplikasi">{{$data_draft->deskripsi_aplikasi}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Usulan Sub-Domain <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control" type="text" placeholder="www.nama_domain.pg.id" name="alamat_subdomain"
                                                               id="example-text-input" value="{{$data_draft -> alamat_subdomain}}">
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-md-2 col-form-label">Bahasa Pemrograman Web <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <select class="form-select" name="bahasa_pemrograman" onchange="check(this)">
                                                            <option selected disabled>Pilih Bahasa Pemrograman</option>
                                                            @foreach($data_web as $items_web)
                                                                <option value="{{$items_web -> nama}}" {{$data_draft -> bahasa_pemrograman == $items_web -> nama ? "selected" : ""}}>{{$items_web -> nama}}</option>
                                                            @endforeach
                                                            <option value="Lain-Lain" {{$data_draft -> bahasa_pemrograman == "Lain-Lain" ? "selected" : ""}}>Lain-Lain</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" id="bahasa_lainnya" style="display: none;" class="col-md-2 col-form-label">Bahasa Pemrograman Lainnya</label>
                                                    <div class="col-md-10" id="bahasa_lainnya1" style="display: none;">
                                                        <input class="form-control"  type="text" placeholder="Bahasa Pemrograman Lainnya" name="bahasa_pemrograman_lainnya"
                                                               id="example-text-input" value="{{$data_draft -> bahasa_pemrograman_lainnya}}">
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-md-2 col-form-label">DBMS <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <select class="form-select" name="dbms">
                                                            <option selected disabled>Pilih DataBase</option>
                                                            @foreach($data_dbms as $items_dbms)
                                                                <option value="{{$items_dbms -> nama}}" {{$data_draft -> dbms == $items_dbms -> nama ? "selected" : ""}}>{{$items_dbms -> nama}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-md-2 col-form-label">Metode Development <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <select class="form-select @error('type_development') is-invalid @enderror" name="type_development">
                                                            <option selected disabled>Pilih Metode Development</option>
                                                            <option value="1" {{$data_draft -> type_development == "1" ? "selected" : ""}}>In House Teknologi Informasi</option>
                                                            <option value="0" {{$data_draft -> type_development == "0" ? "selected" : ""}}>Internal / Vendor</option>
                                                        </select>
                                                        @error('type_development')
                                                        <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="Formulir-Insfrastruktur" role="tabpanel">
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Operating System <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('operating_system') is-invalid @enderror" type="text" placeholder="Ex : Windows, Linux, Ubuntu" name="operating_system"
                                                               id="example-text-input" value="{{$data_draft -> operating_system}}">
                                                        @error('operating_system')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Memory <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('memory') is-invalid @enderror" type="text" placeholder="Ex : 4 GB, 8 GB, 16 GB" name="memory"
                                                               id="example-text-input" value="{{$data_draft -> memory}}">
                                                        @error('memory')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Storage <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('storage') is-invalid @enderror" type="text" placeholder="Sesuai dengan kebutuhan system" name="storage"
                                                               id="example-text-input" value="{{$data_draft -> storage}}">
                                                        @error('storage')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Prosessor(Core) <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('prosessor') is-invalid @enderror" type="text" placeholder="Ex : 2 Core, 4 Core, 8 Core" name="prosessor"
                                                               id="example-text-input" value="{{$data_draft -> prosessor}}">
                                                        @error('prosessor')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Versi Bahasa Pemrograman <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('versi_bahasa_pemrograman') is-invalid @enderror" type="text" placeholder="Ex : PHP 7.2, ASP.Net MVC 5" name="versi_bahasa_pemrograman"
                                                               id="example-text-input" value="{{$data_draft -> versi_bahasa_pemrograman}}">
                                                        @error('versi_bahasa_pemrograman')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Add-On Khusus <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('add_on_khusus') is-invalid @enderror" type="text" name="add_on_khusus"
                                                               id="example-text-input" value="{{$data_draft -> add_on_khusus}}">
                                                        @error('add_on_khusus')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Internet/Intranet <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('internet') is-invalid @enderror" type="text" name="internet"
                                                               id="example-text-input" value="{{$data_draft -> internet}}">
                                                        @error('internet')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Jam Traffic System <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('jam_traffic') is-invalid @enderror" type="text" placeholder="Ex : 19.00 - 20.00, 22.00-23.59" name="jam_traffic"
                                                               id="example-text-input" value="{{$data_draft -> jam_traffic}}">
                                                        @error('jam_traffic')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-md-2 col-form-label">Jam Operasional <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <select class="form-select @error('jam_operasional') is-invalid @enderror" name="jam_operasional">
                                                            <option selected disabled>Pilih Jam Operasional</option>
                                                            <option value="24 Jam" {{$data_draft -> jam_operasional == "24 Jam" ? "selected" : ""}}>24 Jam</option>
                                                            <option value="Jam kerja" {{$data_draft -> jam_operasional == "Jam kerja" ? "selected" : ""}}>Jam kerja</option>
                                                        </select>
                                                        @error('jam_operasional')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Web Server</label>
                                                    <div class="col-md-10">
                                                        <input class="form-control" type="text" placeholder="Ex : Apache, Nginx, IIS" name="web_server"
                                                               id="example-text-input" value="{{$data_draft -> web_server}}">
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Pertumbuhan Data</label>
                                                    <div class="col-md-10">
                                                        <input class="form-control" type="text" placeholder="MB/Bulan" name="pertumbuhan_data"
                                                               id="example-text-input" value="{{$data_draft -> pertumbuhan_data}}">
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Versi DataBase</label>
                                                    <div class="col-md-10">
                                                        <input class="form-control" type="text" placeholder="Ex : PostgreSQL 13.3, SQL SERVER 2019" name="versi_database"
                                                               id="example-text-input" value="{{$data_draft -> versi_database}}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="Formulir-Dokumentasi" role="tabpanel">
                                                <div class="mb-3">
                                                    <label class="form-label">Dokumen BRD <strong><code>*</code></strong></label>
                                                    <div class="row">
                                                        <div class="input-group">
                                                            <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile01">Dokumen BRD</label>
                                                            <input type="file" class="form-control @error('brd') is-invalid @enderror" id="inputGroupFile01" name="brd">
                                                        </div>
                                                    </div>
                                                    <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    @error('brd')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Dokumen UAT <strong><code>*</code></strong></label>
                                                    <div class="row">
                                                        <div class="input-group">
                                                            <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile02">Dokumen UAT</label>
                                                            <input type="file" class="form-control @error('uat') is-invalid @enderror" id="inputGroupFile02" name="uat">
                                                        </div>
                                                    </div>
                                                    <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    @error('uat')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Dokumen EUT <strong><code>*</code></strong></label>
                                                    <div class="row">
                                                        <div class="input-group">
                                                            <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile03">Dokumen EUT</label>
                                                            <input type="file" class="form-control @error('eut') is-invalid @enderror" id="inputGroupFile03" name="eut">
                                                        </div>
                                                    </div>
                                                    <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    @error('eut')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Dokumen User Manual <strong><code>*</code></strong></label>
                                                    <div class="row">
                                                        <div class="input-group">
                                                            <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile04">Dokumen User Manual</label>
                                                            <input type="file" class="form-control @error('user_manual') is-invalid @enderror" id="inputGroupFile04" name="user_manual">
                                                        </div>
                                                    </div>
                                                    <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    @error('user_manual')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Dokumen BAST <strong><code>*</code></strong></label>
                                                    <div class="row">
                                                        <div class="input-group">
                                                            <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile05">Dokumen BAST</label>
                                                            <input type="file" class="form-control @error('bast') is-invalid @enderror" id="inputGroupFile05" name="bast">
                                                        </div>
                                                    </div>
                                                    <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    @error('bast')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <div>
                                                        <a href="{{route("home")}}" id="btn_back" class="btn btn-danger waves-effect waves-light btn-lg float-end">Kembali</a>
                                                        <button type="submit" formaction="{{route("dr-bpo-draft-revisi", $data_draft -> kode_unik)}}" id="btn_dr_submit" class="btn btn-info waves-effect waves-light btn-lg float-end" style="margin-right: 10px;"><i class="fa fa-save"></i>  Simpan ke Draf</button>
                                                        <button style="display: none;margin-right: 10px;" disabled type="button" id="submit_dr_loading" class="btn btn-info waves-effect waves-light btn-lg float-end">
                                                            <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading.......
                                                        </button>
                                                        <button type="submit" formaction="{{route("dr-bpo-draft-send", $data_draft -> kode_unik)}}" id="btn_submit" class="btn btn-primary waves-effect waves-light btn-lg float-end" style="margin-right: 10px;"><i class="fa fa-paper-plane mr-5"></i>  Kirim</button>
                                                        <button style="display: none;margin-right: 10px;" disabled type="button" id="submit_loading" class="btn btn-primary waves-effect waves-light btn-lg float-end">
                                                            <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading.......
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div> <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            @include("layouts.footer")
        </div>
    @else
        {!! Toastr::message() !!}
        <div class="main-content">
            @if($errors -> any())
                {{\Brian2694\Toastr\Facades\Toastr::error('Formulir Gagal Diupdate', 'Failed', ["positionClass" => "toast-top-right"])}}
                {!! Toastr::message() !!}
            @endif
            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0 font-size-18">Drafter Pengajuan Aplikasi Mobile</h4>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row">
                        <div class="col-12">
                            <form action="{{route("revisi-post-sp-bpo", $data_draft -> kode_unik)}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h4 class="card-title">Drafter Formulir Pengajuan Migrasi</h4>
                                                <p class="card-title-desc">Mohon isi formulir dengan benar</p>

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
                                                        <input class="form-control @error('nama_aplikasi') is-invalid @enderror" type="text" placeholder="Nama Aplikasi" name="nama_aplikasi"
                                                               id="example-text-input" value="{{$data_draft->nama_aplikasi}}">
                                                        @error('nama_aplikasi')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-search-input" class="col-md-2 col-form-label">Deskripsi Aplikasi <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <textarea class="form-control @error('deskripsi_aplikasi') is-invalid @enderror" rows="5" placeholder="Deskripsi Singkat Aplikasi" name="deskripsi_aplikasi">{{$data_draft -> deskripsi_aplikasi }}</textarea>
                                                        @error('deskripsi_aplikasi')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Usulan Sub-Domain <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('alamat_subdomain') is-invalid @enderror" type="text" placeholder="www.nama_domain.pg.id" name="alamat_subdomain"
                                                               id="example-text-input" value="{{$data_draft -> alamat_subdomain}}">
                                                        @error('alamat_subdomain')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Versi Mobile <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('versi_mobile') is-invalid @enderror" type="text" placeholder="Ex : 1.2.0" name="versi_mobile"
                                                               id="example-text-input" value="{{$data_draft -> versi_mobile}}">
                                                        @error('versi_mobile')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-search-input" class="col-md-2 col-form-label">Keterangan Versi Mobile <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <textarea class="form-control @error('keterangan_versi_mobile') is-invalid @enderror" rows="3" placeholder="Deskripsi Singkat Keterangan Versi Mobile" name="keterangan_versi_mobile">{{$data_draft -> keterangan_versi_mobile}}</textarea>
                                                        @error('keterangan_versi_mobile')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-md-2 col-form-label">Bahasa Pemrograman Web <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <select class="form-select @error('bahasa_pemrograman') is-invalid @enderror" name="bahasa_pemrograman" onchange="check(this)">
                                                            <option selected disabled>Pilih Bahasa Pemrograman</option>
                                                            @foreach($data_web as $items_web)
                                                                <option value="{{$items_web -> nama}}" {{$data_draft -> bahasa_pemrograman == $items_web -> nama ? "selected" : ""}}>{{$items_web -> nama}}</option>
                                                            @endforeach
                                                            <option value="Lain-Lain" {{$data_draft -> bahasa_pemrograman == "Lain-Lain" ? "selected" : ""}}>Lain-Lain</option>
                                                        </select>
                                                        @error('bahasa_pemrograman')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" id="bahasa_lainnya" style="display: none;" class="col-md-2 col-form-label">Bahasa Pemrograman Lainnya</label>
                                                    <div class="col-md-10" id="bahasa_lainnya1" style="display: none;">
                                                        <input class="form-control"  type="text" placeholder="Bahasa Pemrograman Lainnya" name="bahasa_pemrograman_lainnya"
                                                               id="example-text-input" value="{{$data_draft -> bahasa_pemrograman_lainnya}}">
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-md-2 col-form-label">Bahasa Pemrograman Mobile <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <select class="form-select @error('bahasa_pemrograman_mobile') is-invalid @enderror" name="bahasa_pemrograman_mobile">
                                                            <option selected disabled>Pilih Bahasa Pemrograman</option>
                                                            @foreach($data_mobile as $items_mobile)
                                                                <option value="{{$items_mobile -> nama}}" {{$data_draft -> bahasa_pemrograman_mobile == $items_mobile -> nama ? "selected" : ""}}>{{$items_mobile -> nama}}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('bahasa_pemrograman_mobile')
                                                            <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-md-2 col-form-label">DBMS <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <select class="form-select @error('dbms') is-invalid @enderror" name="dbms">
                                                            <option selected disabled>Pilih DataBase</option>
                                                            @foreach($data_dbms as $items_dbms)
                                                                <option value="{{$items_dbms -> nama}}" {{$data_draft -> dbms == $items_dbms -> nama ? "selected" : ""}}>{{$items_dbms -> nama}}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('dbms')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-md-2 col-form-label">Metode Development <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <select class="form-select @error('type_development') is-invalid @enderror" name="type_development">
                                                            <option selected disabled>Pilih Metode Development</option>
                                                            <option value="1" {{$data_draft -> type_development == "1" ? "selected" : ""}}>In House Teknologi Informasi</option>
                                                            <option value="0" {{$data_draft -> type_development == "0" ? "selected" : ""}}>Internal / Vendor</option>
                                                        </select>
                                                        @error('type_development')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="Formulir-Insfrastruktur" role="tabpanel">
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Operating System <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('operating_system') is-invalid @enderror" type="text" placeholder="Ex : Windows, Linux, Ubuntu" name="operating_system"
                                                               id="example-text-input" value="{{$data_draft -> operating_system}}">
                                                        @error('operating_system')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Memory <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('memory') is-invalid @enderror" type="text" placeholder="Ex : 4 GB, 8 GB, 16 GB" name="memory"
                                                               id="example-text-input" value="{{$data_draft -> memory}}">
                                                        @error('memory')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Storage <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('storage') is-invalid @enderror" type="text" placeholder="Sesuai dengan kebutuhan system" name="storage"
                                                               id="example-text-input" value="{{$data_draft -> storage}}">
                                                        @error('storage')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Prosessor(Core) <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('prosessor') is-invalid @enderror" type="text" placeholder="Ex : 2 Core, 4 Core, 8 Core" name="prosessor"
                                                               id="example-text-input" value="{{$data_draft -> prosessor}}">
                                                        @error('prosessor')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Versi Bahasa Pemrograman <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('versi_bahasa_pemrograman') is-invalid @enderror" type="text" placeholder="Ex : PHP 7.2, ASP.Net MVC 5" name="versi_bahasa_pemrograman"
                                                               id="example-text-input" value="{{$data_draft -> versi_bahasa_pemrograman}}">
                                                        @error('versi_bahasa_pemrograman')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Add-On Khusus <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('add_on_khusus') is-invalid @enderror" type="text" name="add_on_khusus"
                                                               id="example-text-input" value="{{$data_draft -> add_on_khusus}}">
                                                        @error('add_on_khusus')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Internet/Intranet <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('internet') is-invalid @enderror" type="text" name="internet"
                                                               id="example-text-input" value="{{$data_draft -> internet}}">
                                                        @error('internet')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Jam Traffic System <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <input class="form-control @error('jam_traffic') is-invalid @enderror" type="text" placeholder="Ex : 19.00 - 20.00, 22.00-23.59" name="jam_traffic"
                                                               id="example-text-input" value="{{$data_draft -> jam_traffic}}">
                                                        @error('jam_traffic')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-md-2 col-form-label">Jam Operasional <strong><code>*</code></strong></label>
                                                    <div class="col-md-10">
                                                        <select class="form-select @error('jam_operasional') is-invalid @enderror" name="jam_operasional">
                                                            <option selected disabled>Pilih Jam Operasional</option>
                                                            <option value="24 Jam" {{$data_draft -> jam_operasional == "24 Jam" ? "selected" : ""}}>24 Jam</option>
                                                            <option value="Jam kerja" {{$data_draft -> jam_operasional == "Jam kerja" ? "selected" : ""}}>Jam kerja</option>
                                                        </select>
                                                        @error('jam_operasional')
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Web Server</label>
                                                    <div class="col-md-10">
                                                        <input class="form-control" type="text" placeholder="Ex : Apache, Nginx, IIS" name="web_server"
                                                               id="example-text-input" value="{{$data_draft -> web_server}}">
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Pertumbuhan Data</label>
                                                    <div class="col-md-10">
                                                        <input class="form-control" type="text" placeholder="MB/Bulan" name="pertumbuhan_data"
                                                               id="example-text-input" value="{{$data_draft -> pertumbuhan_data}}">
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="example-text-input" class="col-md-2 col-form-label">Versi DataBase</label>
                                                    <div class="col-md-10">
                                                        <input class="form-control" type="text" placeholder="Ex : PostgreSQL 13.3, SQL SERVER 2019" name="versi_database"
                                                               id="example-text-input" value="{{$data_draft -> versi_database}}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="Formulir-Dokumentasi" role="tabpanel">
                                                <div class="mb-3">
                                                    <label class="form-label">Dokumen BRD <strong><code>*</code></strong></label>
                                                    <div class="row">
                                                        <div class="input-group">
                                                            <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile01">Dokumen BRD</label>
                                                            <input type="file" class="form-control @error('brd') is-invalid @enderror" id="inputGroupFile01" name="brd">
                                                        </div>
                                                    </div>
                                                    <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    @error('brd')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Dokumen UAT <strong><code>*</code></strong></label>
                                                    <div class="row">
                                                        <div class="input-group">
                                                            <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile02">Dokumen UAT</label>
                                                            <input type="file" class="form-control @error('uat') is-invalid @enderror" id="inputGroupFile02" name="uat">
                                                        </div>
                                                    </div>
                                                    <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    @error('uat')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Dokumen EUT <strong><code>*</code></strong></label>
                                                    <div class="row">
                                                        <div class="input-group">
                                                            <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile03">Dokumen EUT</label>
                                                            <input type="file" class="form-control @error('eut') is-invalid @enderror" id="inputGroupFile03" name="eut">
                                                        </div>
                                                    </div>
                                                    <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    @error('eut')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Dokumen User Manual <strong><code>*</code></strong></label>
                                                    <div class="row">
                                                        <div class="input-group">
                                                            <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile04">Dokumen User Manual</label>
                                                            <input type="file" class="form-control @error('user_manual') is-invalid @enderror" id="inputGroupFile04" name="user_manual">
                                                        </div>
                                                    </div>
                                                    <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    @error('user_manual')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Dokumen BAST <strong><code>*</code></strong></label>
                                                    <div class="row">
                                                        <div class="input-group">
                                                            <label class="bg-primary border-primary text-white input-group-text" for="inputGroupFile05">Dokumen BAST</label>
                                                            <input type="file" class="form-control @error('bast') is-invalid @enderror" id="inputGroupFile05" name="bast">
                                                        </div>
                                                    </div>
                                                    <span class="text-muted">File: .pdf (Max 4 MB)</span>
                                                    @error('bast')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <div>
                                                        <a href="{{route("home")}}" id="btn_back" class="btn btn-danger waves-effect waves-light btn-lg float-end">Kembali</a>
                                                        <button type="submit" formaction="{{route("dr-bpo-draft-revisi", $data_draft -> kode_unik)}}" id="btn_dr_submit" class="btn btn-info waves-effect waves-light btn-lg float-end" style="margin-right: 10px;"><i class="fa fa-save"></i>  Simpan ke Draf</button>
                                                        <button style="display: none;margin-right: 10px;" disabled type="button" id="submit_dr_loading" class="btn btn-info waves-effect waves-light btn-lg float-end">
                                                            <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading.......
                                                        </button>
                                                        <button type="submit" formaction="{{route("dr-bpo-draft-send", $data_draft -> kode_unik)}}" id="btn_submit" class="btn btn-primary waves-effect waves-light btn-lg float-end" style="margin-right: 10px;"><i class="fa fa-paper-plane mr-5"></i>  Kirim</button>
                                                        <button style="display: none;margin-right: 10px;" disabled type="button" id="submit_loading" class="btn btn-primary waves-effect waves-light btn-lg float-end">
                                                            <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading.......
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Show Message -->
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div> <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            @include("layouts.footer")
        </div>
    @endif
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

        $('#btn_submit').on("click", function () {
            document.getElementById("btn_submit").style.display = "none";
            document.getElementById("submit_loading").style.display = "block";
            $('#btn_dr_submit').attr('disabled', true);
            $('#btn_back').attr('disabled', true);
        })

        $('#btn_dr_submit').on("click", function () {
            document.getElementById("btn_dr_submit").style.display = "none";
            document.getElementById("submit_dr_loading").style.display = "block";
            $('#btn_submit').attr('disabled', true);
            $('#btn_back').attr('disabled', true);
        })
    </script>
@endsection
