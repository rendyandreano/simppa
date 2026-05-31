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
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item" id="progres">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#home" role="tab">
                                            <span class="d-block d-sm-none"><i class="fas fa-home"></i> <span class="badge bg-danger rounded-pill">3</span></span>
                                            <span class="d-none d-sm-block">Home <span class="badge bg-danger rounded-pill">3</span></span>
                                        </a>
                                    </li>
                                    <li class="nav-item" id="remedial_test">
                                        <a class="nav-link" data-bs-toggle="tab" href="#profile" role="tab">
                                            <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                            <span class="d-none d-sm-block">Profile <span class="badge bg-danger rounded-pill">3</span></span>
                                        </a>
                                    </li>
                                    <li class="nav-item" id="catatan_khusus">
                                        <a class="nav-link" data-bs-toggle="tab" href="#messages" role="tab">
                                            <span class="d-block d-sm-none"><i class="far fa-envelope"></i></span>
                                            <span class="d-none d-sm-block">Messages <span class="badge bg-danger rounded-pill">3</span></span>
                                        </a>
                                    </li>
                                    <li class="nav-item" id="revisi">
                                        <a class="nav-link" data-bs-toggle="tab" href="#settings" role="tab">
                                            <span class="d-block d-sm-none"><i class="fas fa-cog"></i></span>
                                            <span class="d-none d-sm-block">Settings <span class="badge bg-danger rounded-pill">3</span></span>
                                        </a>
                                    </li>
                                </ul>

                                <!-- Tab panes -->
                                <div class="tab-content p-3 text-muted">
                                    <div class="tab-pane active" id="home" role="tabpanel">
                                        <h4 class="card-title">Pengajuan Formulir Migrasi</h4>
                                        <p class="card-title-desc">Daftar Pengajuan Anda</p>

                                        <table id="dt_progres" class="table table-bordered align-middle dt-responsive  nowrap w-100">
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
                                    <div class="tab-pane" id="profile" role="tabpanel">
                                        <h4 class="card-title">Pengajuan Formulir Migrasi</h4>
                                        <p class="card-title-desc">Daftar Pengajuan Anda</p>

                                        <table id="dt_remedial_test" class="table table-bordered align-middle dt-responsive  nowrap w-100">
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
                                    <div class="tab-pane" id="messages" role="tabpanel">
                                        <p class="mb-0">
                                            Etsy mixtape wayfarers, ethical wes anderson tofu before they
                                            sold out mcsweeney's organic lomo retro fanny pack lo-fi
                                            farm-to-table readymade. Messenger bag gentrify pitchfork
                                            tattooed craft beer, iphone skateboard locavore carles etsy
                                            salvia banksy hoodie helvetica. DIY synth PBR banksy irony.
                                            Leggings gentrify squid 8-bit cred pitchfork. Williamsburg banh
                                            mi whatever gluten yr.
                                        </p>
                                    </div>
                                    <div class="tab-pane" id="settings" role="tabpanel">
                                        <p class="mb-0">
                                            Trust fund seitan letterpress, keytar raw denim keffiyeh etsy
                                            art party before they sold out master cleanse gluten-free squid
                                            scenester freegan cosby sweater. Fanny pack portland seitan DIY,
                                            art party locavore wolf cliche high life echo park Austin. Cred
                                            vinyl keffiyeh DIY salvia PBR, banh mi before they sold out
                                            farm-to-table VHS.
                                        </p>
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

    </div>
@endsection

@section("js")
    <script>
        $(document).ready(function () {
            $('#dt_progres').DataTable({
                searching: false,
                processing: true,
                serverSide: true,
                ajax: {
                    url : '{{route("test_tap")}}',
                    data: {data:'all'}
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
        })


        $("#progres").on('click', function () {
            $('#dt_progres').DataTable().clear().destroy();
            $(function() {
                $('#dt_progres').DataTable({
                    searching: false,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url : '{{route("test_tap")}}',
                        data: {data:'all'}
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
            });
        })
        $("#remedial_test").on('click', function () {
            $('#dt_remedial_test').DataTable().clear().destroy();
            $(function() {
                $('#dt_remedial_test').DataTable({
                    searching: false,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url : '{{route("test_tap")}}',
                        data: {data:'web'}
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
            });
        })
    </script>
@endsection
