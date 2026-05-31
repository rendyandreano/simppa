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

                <div class="row data-data">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="card-title">Pengajuan Formulir Migrasi</h4>
                                <p class="card-title-desc">Daftar Pengajuan Anda</p>

                                <table id="data_data" class="table table-bordered align-middle dt-responsive  nowrap w-100">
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
        $(function() {
            $('#data_data').DataTable({
                searching: false,
                processing: true,
                serverSide: true,
                ajax: '{{url()->current()}}',
                columns: [
                    {
                        "data" :null, "sortable": false,
                        render : function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    { data: 'nama', name: 'nama' },
                    { data: 'proses', name: 'proses' },
                    { data: 'pesan', name: 'pesan' },
                    { data: 'status', name: 'status' },
                    { data: 'update', name: 'update' },

                ]
            });
        });
    </script>
@endsection
