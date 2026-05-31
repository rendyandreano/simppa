@extends("layouts.app")
@section("content")
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Data Log Aktivitas</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="card-title">Log Aktivitas</h4>
                                <p class="card-title-desc">Daftar Log Aktivitas</p>

                                <table id="data-table" class="table table-bordered dt-responsive  nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Nik</th>
                                            <th>Aktifitas</th>
                                            <th>Tanggal</th>
                                            <th>Waktu</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @php
                                        $i = 1;
                                    @endphp
                                    @foreach($data_aktivitas as $key => $items)
                                        <tr>
                                            <td>{{$data_aktivitas -> firstItem() + $key}}</td>
                                            <td>{{$items -> nama}}</td>
                                            <td>{{$items -> user_id}}</td>
                                            <td>{{$items -> aktivitas}}</td>
                                            <td>{{date_format(date_create($items -> created_at), "D, d F Y")}}</td>
                                            <td>{{date_format(date_create($items -> created_at), "h:i A")}}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-between">
                                    <div>
                                        Showing
                                        {{$data_aktivitas -> firstItem()}}
                                        to
                                        {{$data_aktivitas -> lastItem()}}
                                        of
                                        {{$data_aktivitas -> total()}}
                                        entries
                                    </div>
                                    <div>
                                        {{$data_aktivitas -> links()}}
                                    </div>
                                </div>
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
        $(document).ready(function () {
            var table = $('#data-table').DataTable({
                // 'searching': false,
                "paging": false,
                "info": false,
                "order" : false,
                // "showFilterBox" : true
                // scrollX: false,
            });
        });
    </script>
{{--    <script>--}}
{{--        $(document).ready(function() {--}}
{{--            $('#datatable').DataTable( {--}}
{{--                initComplete: function () {--}}
{{--                    --}}
{{--                    this.api().columns().every( function () {--}}
{{--                        var column = this;--}}
{{--                        var select = $('<select><option value=""></option></select>')--}}
{{--                            .appendTo( $(column.header()) )--}}
{{--                            .on( 'change', function () {--}}
{{--                                var val = $.fn.dataTable.util.escapeRegex(--}}
{{--                                    $(this).val()--}}
{{--                                );--}}

{{--                                column--}}
{{--                                    .search( val ? '^'+val+'$' : '', true, false )--}}
{{--                                    .draw();--}}
{{--                            } );--}}

{{--                        column.data().unique().sort().each( function ( d, j ) {--}}
{{--                            select.append( '<option value="'+d+'">'+d+'</option>' )--}}
{{--                        } );--}}
{{--                    } );--}}
{{--                }--}}
{{--            } );--}}
{{--        } );--}}
{{--    </script>--}}

@endsection
