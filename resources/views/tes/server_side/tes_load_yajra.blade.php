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
{{-- <style>
    .scrollLaporan {
        height: 600px;
        overflow: auto;
        position: relative;
    }
</style> --}}
                <div class="row data-data">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="card-title">Pengajuan Formulir Migrasi</h4>
                                <p class="card-title-desc">Daftar Pengajuan Anda</p>

                                {{-- <div class="scrollLaporan"> --}}
                                <table id="data_data" class="table table-bordered dt-responsive  nowrap w-100">
                                    <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Aktivitas</th>
                                        <th>Terakhir di Update</th>
                                    </tr>

                                        {{-- <tr>
                                            <td>
                                                <input type="text" class="form-control" placeholder="Search for Nomer" data-column="0" />
                                            </td>

                                            <td>
                                                <input type="text" class="form-control" placeholder="Search for Nama" data-column="1" />
                                            </td>

                                            <td>
                                                <input type="text" class="form-control" placeholder="Search for Aktifitas" data-column="2" />
                                            </td>

                                            <td>
                                                <input type="text" class="form-control" placeholder="Search for Update" data-column="3" />
                                            </td>

                                        </tr> --}}
                                        {{-- <tfoot>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Aktifitas</th>
                                                <th>Terakhir di Update</th>
                                            </tr>
                                        </tfoot> --}}

                                    </thead>
                                    <tbody>
                                        @foreach ($log as $dt)
                                        <tr>
                                            <td>{{$dt->id}}</td>
                                            <td>{{$dt->user_id}}</td>
                                            <td>{{$dt->aktivitas}}</td>
                                            <td>{{$dt->updated_at}}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nama</th>
                                            <th>Aktivtas</th>
                                            <th>Updated</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            {{-- </div> --}}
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
    {{-- <section>
        <script>
            $(document).ready(function() {
                var table = $('datatable').DataTable({
                    'processing': true,
                    'serverSide': true,
                    'ajax':"{{route('search')}}",
                    'column': [
                        {'data': user_id},
                        {'data': aktifitas},
                        {'data': update}
                    ],
                });

                $(.filter-input).keyup(function(){
                    table.column($(this).data('column'))
                    .search( $(this).val() )
                    .draw();
                });


                $(.filter-select).change(function(){
                    table.column($(this).data('column'))
                    .search( $(this).val() )
                    .draw();
                });
            })
        </script>
    </section> --}}

{{-- <section>
    <script>
        $(document).ready(function(){
            isi()
        })

        function isi(){
            $('#data_data').DataTable({
                serverside:true,
                responseive:true,
                ajax:{
                    url:"{{url('/teslagi')}}"
                }, columns :[{
                    "data" : null,
                    "sortable" :false,
                    render :function(data, type, row, meta)
                    {return meta.row + meta.settings._iDisplayStart + 1}},
                    {data:'user_id' , name: 'user_id'},
                    {data:'aktivitas' , name: 'aktivitas'},
                    {data:'updated_at' , name: 'updated_at'},

                ]
            })
        }
    </script>
</section> --}}
<section>
    <script>
        $(document).ready(function() {
    // Setup - add a text input to each footer cell
    $('#data_data tfoot th').each( function () {
        var title = $(this).text();
        $(this).html( '<input type="text" placeholder="Search '+title+'" />' );
    } );

    // DataTable
    var table = $('#data_data').DataTable({
        initComplete: function () {
            // Apply the search

            this.api().columns().every( function () {
                var that = this;

                $( 'input', this.footer() ).on( 'keyup change clear', function () {
                    if ( that.search() !== this.value ) {
                        that
                            .search( this.value )
                            .draw();
                    }
                } );
            } );
        }
    });

} );
</script>
</section>

<!-- <script>
        $(function() {
            $('#data_data').DataTable({
                bSort:false,
                processing: true,
                serverSide: true,
                {{-- ajax: '{!! route('tes_load_yajra') !!}', --}}
                columns: [
                    {
                        "data" :null, "sortable": false,
                        render : function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    { data: 'nama', name: 'nama' },
                    { data: 'aktivitas', name: 'aktivitas' },
                    // { data: 'status', name: 'status' },
                    { data: 'update', name: 'update' },
                    // { data: 'action', name: 'action' },
                ]
            });
        });
    </script> -->

<!--
@endsection
