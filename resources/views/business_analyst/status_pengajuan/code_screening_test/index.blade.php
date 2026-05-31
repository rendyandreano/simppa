@extends("layouts.app")
@section("content")
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Code Screening Test</h4>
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

                                <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                                    <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Aplikasi</th>
                                        <th>Basis</th>
                                        <th>Sub Domain</th>
                                        <th>DBMS</th>
                                        <th>Status</th>
                                        <th>Terakhir di Update</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @php
                                        $i = 1;
                                    @endphp
                                    @foreach($data_pengajuan as $key => $items)
                                        <tr>
                                            <td>{{$data_pengajuan -> firstItem() + $key}}</td>
                                            <td>{{$items -> nama_aplikasi}}</td>
                                            <td>
                                                @if($items -> type == "Website")
                                                    <span class="badge badge-soft-success">Website</span>
                                                @elseif($items -> type == "Mobile")
                                                    <span class="badge badge-soft-danger">Mobile</span>
                                                @else
                                                    <span class="badge badge-soft-warning">Domain</span>
                                                @endif
                                            </td>
                                            <td>{{$items -> alamat_subdomain}}</td>
                                            <td>{{$items -> dbms}}</td>
                                            <td>
                                                @if($items -> status != "Revisi")
                                                    <span class="badge bg-info">{{$items -> status}}</span>
                                                @elseif($items -> status == "Revisi")
                                                    <span class="badge bg-warning">Revisi</span>
                                                @endif
                                            </td>
                                            <td>{{date_format($items->updated_at, "D, d F Y")}}</td>
                                            <td style="width: 100px">
                                                <a href="{{route("sp-ba-detail", $items->kode_unik)}}" class="btn btn-outline-primary btn-sm detail" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                {{--                                                    @if($items -> status == "Menunggu Persetujuan")--}}
                                                {{--                                                    <a class="btn btn-outline-warning btn-sm detail" title="Detail">--}}
                                                {{--                                                        <i class="fas fa-pencil-alt"></i>--}}
                                                {{--                                                    </a>--}}
                                                {{--                                                @endif--}}
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody >
                                </table>
                                <div class="d-flex justify-content-between">
                                    <div>
                                        Showing
                                        {{$data_pengajuan -> firstItem()}}
                                        to
                                        {{$data_pengajuan -> lastItem()}}
                                        of
                                        {{$data_pengajuan -> total()}}
                                        entries
                                    </div>
                                    <div>
                                        {{$data_pengajuan -> links()}}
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
            var table = $('#datatable').DataTable({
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
