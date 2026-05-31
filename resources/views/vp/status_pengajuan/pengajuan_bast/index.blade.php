@extends("layouts.app")
@section("content")
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Pengajuan Formulir BAST</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="card-title">Pengajuan Formulir Migrasi</h4>
                                <p class="card-title-desc">Daftar Pengajuan Anda</p>
                                {{$dataTable -> table()}}
{{--                                <table id="data-table" class="table table-bordered align-middle dt-responsive  nowrap w-100">--}}
{{--                                    <thead>--}}
{{--                                    <tr>--}}
{{--                                        <th>No</th>--}}
{{--                                        <th>Nama Aplikasi</th>--}}
{{--                                        <th>Nama</th>--}}
{{--                                        <th>Sub Domain</th>--}}
{{--                                        <th>DBMS</th>--}}
{{--                                        <th>Status</th>--}}
{{--                                        <th>Basis</th>--}}
{{--                                        <th>Action</th>--}}
{{--                                        <th>Terakhir di Update</th>--}}
{{--                                    </tr>--}}
{{--                                    </thead>--}}
{{--                                </table>--}}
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
    {{$dataTable -> scripts()}}
{{--    <script>--}}
{{--        $(function (){--}}
{{--            $("#data-table").DataTable({--}}
{{--                searching: false,--}}
{{--                processing: true,--}}
{{--                serverSide: true,--}}
{{--                ajax: "{{route("sp-vp-bast")}}",--}}
{{--                columns:[--}}
{{--                    {--}}
{{--                        "data" : null, "sortable" : false,--}}
{{--                        render: function (data, type, row, meta) {--}}
{{--                            return meta.row + meta.settings._iDisplayStart + 1--}}
{{--                        }--}}
{{--                    },--}}
{{--                    { data: 'nama_aplikasi', name: 'nama_aplikasi' },--}}
{{--                    { data: 'user', name: 'user' },--}}
{{--                    { data: 'alamat_subdomain', name: 'alamat_subdomain' },--}}
{{--                    { data: 'dbms', name: 'dbms' },--}}
{{--                    { data: 'status', name: 'status' },--}}
{{--                    { data: 'type', name: 'type' },--}}
{{--                    { data: 'action', name: 'action' },--}}
{{--                    { data: 'update', name: 'update' },--}}

{{--                ]--}}
{{--            })--}}
{{--        });--}}
{{--    </script>--}}

@endsection
