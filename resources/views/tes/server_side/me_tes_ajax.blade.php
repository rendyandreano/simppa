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

                                <table id="data_data" class="table table-bordered dt-responsive  nowrap w-100">
                                    <thead id="head_log">
                                        <tr>
                                            <th>User ID</th>
                                            <th>Aktivitas</th>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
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
    {{$dataTable->scripts()}}
    <script>
        $(document).ready(function () {
            console.log(!$.fn.dataTable.isDataTable('#data_data'));
            $('#data_data').DataTable({
                dom: 'Bfrtip',
                orderable: false,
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
                ajax: '{{route("me_ajax")}}',
                columns: [
                    {data: 'user_id', name: 'user_id'},
                    {data: 'aktivitas', name: 'aktivitas', searchable : false},
                ],

            });
        })

    </script>
@endsection
