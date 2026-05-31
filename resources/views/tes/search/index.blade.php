@extends("layouts.app")
@section("content")
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Status Pengajuan</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <div class="mb-3 row">
                                    <label for="example-text-input" class="col-md-2 col-form-label">Nama Aplikasi <strong><code>*</code></strong></label>
                                    <div class="col-md-10">
                                        <input class="form-control cari" type="text" placeholder="Nama Aplikasi" name="nama_aplikasi"
                                               id="nama_aplikasi">
                                    </div>
                                </div>
                                <div>
                                    <div>
{{--                                        <a href="" class="btn btn-danger waves-effect waves-light btn-lg float-end">Kembali</a>--}}
                                        <button type="button" name="filter" id="filter" class="btn btn-primary waves-effect waves-light btn-lg float-end" style="margin-right: 10px;">Cari</button>
                                    </div>
                                </div>
{{--                                {!! $html->table(["class" => "table table-bordered dt-responsive  nowrap w-100", true]) !!}--}}

                            </div>
                        </div>
                    </div> <!-- end col -->
                </div> <!-- end row -->
            </div>
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Status Pengajuan</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row data-data">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="card-title">Pengajuan Formulir Migrasi</h4>
                                <p class="card-title-desc">Daftar Pengajuan Anda</p>

                                <table id="data_data" class="table table-bordered dt-responsive  nowrap w-100">
                                    <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Pesan</th>
                                        <th>Status</th>
                                        <th>Terakhir di Update</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>

