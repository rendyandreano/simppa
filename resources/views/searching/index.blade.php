@extends("layouts.app")
@section("content")
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Pencarian formulir</h4>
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
                                    <button type="button" name="filter" id="filter" class="btn btn-primary waves-effect waves-light btn-lg float-end">Cari</button>
                                </div>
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
                            <h4 class="mb-sm-0 font-size-18">Daftar Pengajuan</h4>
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
                                        <th>Nama Aplikasi</th>
                                        <th>Basis</th>
                                        <th>Sub Domain</th>
                                        <th>DBMS</th>
                                        <th>Status</th>
                                        <th>PIC</th>
                                        <th>Action</th>
                                        <th>Terakhir di Update</th>
                                    </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div> <!-- end col -->
                </div> <!-- end row -->
            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->


        @include("layouts.footer")
    </div>
@endsection
@section("js")
    <script>
        $('#filter').click(function(){
            var nama_aplikasi = $('#nama_aplikasi').val();

            if(nama_aplikasi != '')
            {
                $('#data_data').DataTable().clear().destroy();
                var data = $('#data_data').DataTable({
                    searching: false,
                    processing: true,
                    serverSide: true,
                    ajax:{
                        url:"{{route("sp-vp-index-search")}}",
                        data:{nama_aplikasi:nama_aplikasi}
                    },
                    columns: [
                        {
                            "data" :null, "sortable": false,
                            render : function (data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1
                            }
                        },
                        { data: 'nama_aplikasi', name: 'nama_aplikasi' },
                        { data: 'type', name: 'type' },
                        { data: 'alamat_subdomain', name: 'alamat_subdomain' },
                        { data: 'dbms', name: 'dbms' },
                        { data: 'status', name: 'status' },
                        { data: 'pic', name: 'pic' },
                        { data: 'action', name: 'action' },
                        { data: 'update', name: 'update' },
                    ]
                });
            }
            else
            {
                // fill_datatable(nama_aplikasi);
                // $('#data_data').DataTable().destroy();
            }
        });

    </script>
@endsection
