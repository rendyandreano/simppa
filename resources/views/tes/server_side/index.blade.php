@extends("layouts.app")
@section("content")
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Data Tables</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                    <li class="breadcrumb-item active">Status Pengajuan</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="card-title">Pengajuan Formulir</h4>
                                <p class="card-title-desc">Daftar Pengajuan Anda</p>

                                <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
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
            var table = $('#datatable').DataTable({
                'searching': false,
                "paging": false,
                "info": false,
                "order" : false,
                // scrollX: false,
            });
        });

    </script>
@endsection
