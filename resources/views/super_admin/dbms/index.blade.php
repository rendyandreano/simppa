@extends('layouts.app')
@section('content')
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Database Management System</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="card-title">Daftar Database Management System</h4>
                                <p class="card-title-desc">Data DBMS</p>

                                <div class="d-flex justify-content-end mb-2">
                                    <a href="" class="btn btn-primary waves-effect waves-light btn-lg float-end"
                                        data-bs-toggle="modal" data-bs-target="#bahasa_Modal">
                                        <i class="fas fa-plus"></i>
                                        Tambah DBMS</a>
                                </div>
                                <table id="data-table" class="table table-bordered dt-responsive  nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Database</th>
                                            <th>Status</th>
                                            <th>Terakhir di Update</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @php
                                            $i = 1;
                                        @endphp
                                        @foreach ($data_dbms as $key => $items)
                                            <tr>
                                                <td>{{ $data_dbms->firstItem() + $key }}</td>
                                                <td>{{ $items->nama }}</td>
                                                <td>
                                                    @if ($items->status == '1')
                                                        <span class="badge bg-info">Active</span>
                                                    @elseif($items->status == '0')
                                                        <span class="badge bg-warning">Not Active</span>
                                                    @endif
                                                </td>
                                                <td>{{ date_format($items->updated_at, 'D, d F Y') }}</td>
                                                <td style="width: 100px">
                                                    <a href="" class="btn btn-outline-warning btn-sm edit"
                                                        title="Edit" data-bs-toggle="modal"
                                                        data-bs-target="{{ __('#Edit_dbms_Modal' . $items->id) }}">
                                                        <i class="fas fa-pencil-alt"></i>
                                                    </a>
                                                    <!-- EDIT -->
                                                    <div id="{{ __('Edit_dbms_Modal' . $items->id) }}" class="modal fade"
                                                        tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="myModalLabel">Database</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <form action="{{ route('dbms-admin-update', $items->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    <div class="modal-body">
                                                                        <div>
                                                                            <div class="form-group mb-4">
                                                                                <label for="input-date1">Nama
                                                                                    Database</label>
                                                                                <input type="text" class="form-control"
                                                                                    placeholder="Masukkan DBMS"
                                                                                    name="edit_nama"
                                                                                    value="{{ $items->nama }}">
                                                                            </div>
                                                                            <div class="form-group mb-4">
                                                                                <label
                                                                                    class="text-black font-w500">Status</label>
                                                                                <select type="text"
                                                                                    class="form-control form-select"
                                                                                    name="edit_status">
                                                                                    <option selected disabled>Pilih Status
                                                                                    </option>
                                                                                    <option value="0"
                                                                                        {{ $items->status == '0' ? 'selected' : '' }}>
                                                                                        Not Active</option>
                                                                                    <option value="1"
                                                                                        {{ $items->status == '1' ? 'selected' : '' }}>
                                                                                        Active</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button"
                                                                            class="btn btn-danger waves-effect"
                                                                            data-bs-dismiss="modal">Kembali</button>
                                                                        <button type="submit"
                                                                            class="btn btn-primary waves-effect waves-light">Simpan</button>
                                                                    </div>
                                                                </form>
                                                            </div><!-- /.modal-content -->
                                                        </div><!-- /.modal-dialog -->
                                                    </div><!-- /.modal -->
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-between">
                                    <div>
                                        Showing
                                        {{ $data_dbms->firstItem() }}
                                        to
                                        {{ $data_dbms->lastItem() }}
                                        of
                                        {{ $data_dbms->total() }}
                                        entries
                                    </div>
                                    <div>
                                        {{ $data_dbms->links() }}
                                    </div>
                                </div>
                            </div>
                            <!-- CREATE -->
                            <div id="bahasa_Modal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="myModalLabel">Database</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('dbms-admin-create') }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div>
                                                    <div class="form-group mb-4">
                                                        <label for="input-date1">Nama Database</label>
                                                        <input type="text" class="form-control"
                                                            placeholder="Masukkan DBMS" name="nama">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-danger waves-effect"
                                                    data-bs-dismiss="modal">Kembali</button>
                                                <button type="submit"
                                                    class="btn btn-primary waves-effect waves-light">Simpan</button>
                                            </div>
                                        </form>
                                    </div><!-- /.modal-content -->
                                </div><!-- /.modal-dialog -->
                            </div><!-- /.modal -->
                        </div>
                    </div> <!-- end col -->
                </div> <!-- end row -->
            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->


        @include('layouts.footer')
    </div>
@endsection
@section('js')
    <script>
        $(document).ready(function() {
            var table = $('#data-table').DataTable({
                'searching': false,
                "paging": false,
                "info": false,
                "order": false,
                // "showFilterBox" : true
                // scrollX: false,
            });
        });
    </script>
    {{--    <script> --}}
    {{--        $(document).ready(function() { --}}
    {{--            $('#datatable').DataTable( { --}}
    {{--                initComplete: function () { --}}
    {{--                    --}}
    {{--                    this.api().columns().every( function () { --}}
    {{--                        var column = this; --}}
    {{--                        var select = $('<select><option value=""></option></select>') --}}
    {{--                            .appendTo( $(column.header()) ) --}}
    {{--                            .on( 'change', function () { --}}
    {{--                                var val = $.fn.dataTable.util.escapeRegex( --}}
    {{--                                    $(this).val() --}}
    {{--                                ); --}}

    {{--                                column --}}
    {{--                                    .search( val ? '^'+val+'$' : '', true, false ) --}}
    {{--                                    .draw(); --}}
    {{--                            } ); --}}

    {{--                        column.data().unique().sort().each( function ( d, j ) { --}}
    {{--                            select.append( '<option value="'+d+'">'+d+'</option>' ) --}}
    {{--                        } ); --}}
    {{--                    } ); --}}
    {{--                } --}}
    {{--            } ); --}}
    {{--        } ); --}}
    {{--    </script> --}}
@endsection
