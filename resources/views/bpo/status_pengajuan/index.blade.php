@extends("layouts.app")
@section("content")
    <div class="main-content">
        {!! Toastr::message() !!}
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
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item" id="sedang_dikerjakan">
                                        <a class="nav-link {{$tap == "default"? "active":""}}" data-bs-toggle="tab" href="#tap_sedang_dikerjakan" role="tab">
                                            <span class="d-block d-sm-none"><i class="fas fa-pencil-ruler"></i> <span class="badge bg-danger rounded-pill">{{$data_sedang_dikerjakan}}</span></span>
                                            <span class="d-none d-sm-block">SEDANG DIKERJAKAN <span class="badge bg-danger rounded-pill">{{$data_sedang_dikerjakan}}</span></span>
                                        </a>
                                    </li>
                                    <li class="nav-item" id="on_progres">
                                        <a class="nav-link {{$tap == "dalam_proses"? "active":""}}" data-bs-toggle="tab" href="#tap_on_prosres" role="tab">
                                            <span class="d-block d-sm-none"><i class="fas fa-user-clock"></i> <span class="badge bg-danger rounded-pill">{{$data_on_going}}</span></span>
                                            <span class="d-none d-sm-block">DALAM PROSES <span class="badge bg-danger rounded-pill">{{$data_on_going}}</span></span>
                                        </a>
                                    </li>
                                    <li class="nav-item" id="draf">
                                        <a class="nav-link" data-bs-toggle="tab" href="#tap_draf" role="tab">
                                            <span class="d-block d-sm-none"><i class="far fa-user"></i> <span class="badge bg-danger rounded-pill">{{$data_draf}}</span></span>
                                            <span class="d-none d-sm-block">DRAF <span class="badge bg-danger rounded-pill">{{$data_draf}}</span></span>
                                        </a>
                                    </li>
                                    <li class="nav-item" id="selesai">
                                        <a class="nav-link {{$tap == "data_done"? "active":""}}" data-bs-toggle="tab" href="#tap_selesai" role="tab">
                                            <span class="d-block d-sm-none"><i class="fas fa-clipboard-check"></i> <span class="badge bg-danger rounded-pill">{{$data_selesai}}</span></span>
                                            <span class="d-none d-sm-block">SELESAI <span class="badge bg-danger rounded-pill">{{$data_selesai}}</span></span>
                                        </a>
                                    </li>
                                </ul>

                                <!-- Tab panes -->
                                <div class="tab-content p-3 text-muted">
                                    <div class="tab-pane {{$tap == "default"? "active":""}}" id="tap_sedang_dikerjakan" role="tabpanel">
                                        <h4 class="card-title">Formulir Sedang Dikerjakan</h4>
                                        <p class="card-title-desc">Daftar Pengajuan Anda</p>
                                        <table id="dt_sedang_dikerjakan" class="table table-bordered align-middle nowrap w-100">
                                            <thead style="background-color: white;">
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
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            </thead>
                                        </table>
                                    </div>
                                    <div class="tab-pane {{$tap == "dalam_proses"? "active":""}}" id="tap_on_prosres" role="tabpanel">
                                        <h4 class="card-title">Formulir Dalam Proses</h4>
                                        <p class="card-title-desc">Daftar Pengajuan Anda</p>
                                        <table id="dt_on_proses" class="table table-bordered align-middle nowrap w-100">
                                            <thead style="background-color: white;">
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
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            </thead>
                                        </table>

                                    </div>
                                    <div class="tab-pane" id="tap_draf" role="tabpanel">
                                        <h4 class="card-title">Formulir Dalam Draf</h4>
                                        <p class="card-title-desc">Daftar Pengajuan Anda</p>

                                        <table id="dt_draf" class="table table-bordered align-middle nowrap w-100">
                                            <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Aplikasi</th>
                                                <th>Sub Domain</th>
                                                <th>DBMS</th>
                                                <th>Status</th>
                                                <th>Basis</th>
                                                <th>Action</th>
                                                <th>Terakhir di Update</th>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            </thead>
                                        </table>
                                    </div>
                                    <div class="tab-pane {{$tap == "data_done"? "active":""}}" id="tap_selesai" role="tabpanel">
                                        <h4 class="card-title">Formulir Lolos Pengajuan Migrasi</h4>
                                        <p class="card-title-desc">Daftar Pengajuan Anda</p>

                                        <table id="dt_selesai" class="table table-bordered align-middle dt-responsive  nowrap w-100">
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
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            </thead>
                                        </table>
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
        @include("layouts.footer")
    </div>
@endsection
@section("js")

    <script>
        var tab = {!! json_encode($tap) !!}

        $(document).ready(function () {
            if (tab === "default"){
                var click = document.getElementById("sedang_dikerjakan")
                click.click()
            }else if (tab === "dalam_proses"){
                var click1 = document.getElementById("on_progres")
                click1.click()
            }else if (tab === "data_done"){
                var click2 = document.getElementById("selesai")
                click2.click()
            }else {
                alert("MAAF DATA TIDAK DITEMUKAN")
            }
        });

        $("#sedang_dikerjakan").on("click", function () {
            $('#dt_sedang_dikerjakan').DataTable().clear().destroy();
            $("#dt_sedang_dikerjakan").DataTable({
                scrollX: true,
                dom: 'Bfrtip',
                sortable: false,
                ordering: false,
                processing: true,
                serverSide: true,
                order: [[0, 'desc']],
                initComplete: function () {
                    this.api().columns().every(function (index) {
                        var column = this
                        var isSearchable = column.settings()[0].aoColumns[index].bSearchable;
                        if (isSearchable){
                            var input = document.createElement("input");
                            input.className = "form-control"
                            $(input).appendTo($(column.header()).empty())
                                .on('keyup', function () {
                                    column.search($(this).val(), false, false, true).draw();
                                });
                        }

                    });
                },
                buttons: [
                    'pageLength', 'export', 'print', 'reset', 'reload'
                ],
                ajax: {
                    url : '{{route("sp-bpo")}}',
                    data: {data:'sedang_dikerjakan'}
                },
                columns: [
                    {
                        "data" :null, "sortable": false,
                        "searchable":false,
                        render : function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    { data: 'nama_aplikasi', name: 'nama_aplikasi' },
                    { data: 'detail_type', name: 'type'},
                    { data: 'alamat_subdomain', name: 'alamat_subdomain' },
                    { data: 'dbms', name: 'dbms' },
                    { data: 'detail_status', name: 'status' },
                    { data: 'detail_pic', name: 'pic_id'},
                    { data: 'action', name: 'action', searchable : false },
                    { data: 'update', name: 'updated_at' },
                ]
            })
        });

        $("#on_progres").on("click", function () {
            $('#dt_on_proses').DataTable().clear().destroy();
            $("#dt_on_proses").DataTable({
                scrollX: true,
                fixedHeader: {
                    header: true,
                    headerOffset: $('#page-topbar').height()-7
                },
                dom: 'Bfrtip',
                sortable: false,
                ordering: false,
                processing: true,
                serverSide: true,
                order: [[0, 'desc']],
                initComplete: function () {
                    this.api().columns().every(function (index) {
                        var column = this
                        var isSearchable = column.settings()[0].aoColumns[index].bSearchable;
                        if (isSearchable){
                            var input = document.createElement("input");
                            input.className = "form-control"
                            $(input).appendTo($(column.header()).empty())
                                .on('keyup', function () {
                                    column.search($(this).val(), false, false, true).draw();
                                });
                        }

                    });
                },
                buttons: [
                    'pageLength', 'export', 'print', 'reset', 'reload'
                ],
                ajax: {
                    url : '{{route("sp-bpo")}}',
                    data: {data:'on_proses'}
                },
                columns: [
                    {
                        "data" :null, "sortable": false,
                        "searchable":false,
                        render : function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    { data: 'nama_aplikasi', name: 'nama_aplikasi' },
                    { data: 'detail_type', name: 'type'},
                    { data: 'alamat_subdomain', name: 'alamat_subdomain' },
                    { data: 'dbms', name: 'dbms' },
                    { data: 'detail_status', name: 'status' },
                    { data: 'detail_pic', name: 'pic_id'},
                    { data: 'action', name: 'action', searchable : false },
                    { data: 'update', name: 'updated_at' },
                ]
            })

        });

        $("#draf").on("click", function () {
            $('#dt_draf').DataTable().clear().destroy();
            $("#dt_draf").DataTable({
                scrollX: true,
                dom: 'Bfrtip',
                sortable: false,
                ordering: false,
                processing: true,
                serverSide: true,
                order: [[0, 'desc']],
                initComplete: function () {
                    this.api().columns().every(function (index) {
                        var column = this
                        var isSearchable = column.settings()[0].aoColumns[index].bSearchable;
                        if (isSearchable){
                            var input = document.createElement("input");
                            input.className = "form-control"
                            $(input).appendTo($(column.header()).empty())
                                .on('keyup', function () {
                                    column.search($(this).val(), false, false, true).draw();
                                });
                        }

                    });
                },
                buttons: [
                    'pageLength', 'export', 'print', 'reset', 'reload'
                ],
                ajax: {
                    url : '{{route("sp-bpo")}}',
                    data: {data:'draf'}
                },
                columns: [
                    {
                        "data" :null, "sortable": false,
                        "searchable":false,
                        render : function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    { data: 'nama_aplikasi', name: 'nama_aplikasi' },
                    { data: 'detail_type', name: 'type' },
                    { data: 'alamat_subdomain', name: 'alamat_subdomain' },
                    { data: 'dbms', name: 'dbms' },
                    { data: 'detail_status', name: 'status' },
                    // { data: 'detail_pic', name: 'pic_id' },
                    { data: 'action', name: 'action' },
                    { data: 'update', name: 'updated_at' },
                ]
            })
        });

        $("#selesai").on("click", function () {
            $('#dt_selesai').DataTable().clear().destroy();
            $("#dt_selesai").DataTable({
                scrollX: true,
                dom: 'Bfrtip',
                sortable: false,
                ordering: false,
                processing: true,
                serverSide: true,
                order: [[0, 'desc']],
                initComplete: function () {
                    this.api().columns().every(function (index) {
                        var column = this
                        var isSearchable = column.settings()[0].aoColumns[index].bSearchable;
                        if (isSearchable){
                            var input = document.createElement("input");
                            input.className = "form-control"
                            $(input).appendTo($(column.header()).empty())
                                .on('keyup', function () {
                                    column.search($(this).val(), false, false, true).draw();
                                });
                        }

                    });
                },
                buttons: [
                    'pageLength', 'export', 'print', 'reset', 'reload'
                ],
                ajax: {
                    url : '{{route("sp-bpo")}}',
                    data: {data:'selesai'}
                },
                columns:[
                    {
                        "data" :null, "sortable": false,
                        "searchable":false,
                        render : function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    { data: 'nama_aplikasi', name: 'nama_aplikasi' },
                    { data: 'detail_type', name: 'type' },
                    { data: 'alamat_subdomain', name: 'alamat_subdomain' },
                    { data: 'dbms', name: 'dbms' },
                    { data: 'detail_status', name: 'status' },
                    { data: 'detail_pic', name: 'pic_id'},
                    { data: 'action', name: 'action' },
                    { data: 'update', name: 'updated_at' },
                ]
            })
        });

    </script>
{{--    <script src="{{asset('assets/js/pages/dataTables.fixedHeader.min.js')}}"></script>--}}

@endsection
