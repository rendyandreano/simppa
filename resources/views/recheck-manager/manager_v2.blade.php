@extends('layouts.app')
@section('content')
    @yield('css')
    <style>
        #pts-datatable>tbody>tr {
            cursor: pointer;
        }

        #table_list_aplikasi>tbody>tr:hover {
            background-color: #00000030;
        }

        .scroller {
            height: 1px;
        }

        .scroll-wrapper1 {
            border: none;
            overflow-x: auto;
            overflow-y: hidden;
        }

        .scroll-wrapper2 {
            overflow-x: auto;
        }

        .scroller2 {
            height: 1px;
        }

        .scroll-wrapper3 {
            border: none;
            overflow-x: auto;
            overflow-y: hidden;
        }

        .scroll-wrapper4 {
            overflow-x: auto;
        }

        .scroller3 {
            height: 1px;
        }

        .scroll-wrapper5 {
            border: none;
            overflow-x: auto;
            overflow-y: hidden;
        }

        .scroll-wrapper6 {
            overflow-x: auto;
        }

        table.dataTable {
            clear: both;
            margin-top: 0px !important;
            margin-bottom: 0px !important;
            max-width: none !important;
            border-collapse: separate !important;
            /* width: 3000px !important; */
        }

        .table {
            /* width: 3000px !important; */
        }

        table.dataTable>thead>tr>th {
            text-align: center;
        }

        /* .sticky-left {
                                                                                                                                                                                                                                                                     position:-webkit-sticky;position:sticky;top:0px;left:0px;opacity: 1;background: rgb(255,255,255);
                                                                                                                                                                                                                                                                 }
                                                                                                                                                                                                                                                                 th.sticky-left {
                                                                                                                                                                                                                                                                     z-index:9;
                                                                                                                                                                                                                                                                 } */
        .dtfh-floatingparenthead {
            top: 70px !important;
            overflow-x: auto !important;
            display: block !important;
            height: max-content !important;
        }

        .dt-buttons {
            margin-bottom: 20px;
        }

        .dropzone {
            border: 2px dashed lightgray;
            border-radius: 5px;
            background: white;
        }

        #pts-datatable_filter {
            display: none !important;
        }
    </style>
    <div class="main-content">
        {!! Toastr::message() !!}
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card p-4">
                            <div class="card-body">
                                <h4 class="card-title">Pts / Pgs</h4>
                                <p class="card-title-desc">Data Departemen</p>
                                <div class="d-flex mb-2">
                                    <a href="{{ route('recheck.vpCheck') }}"
                                        class="btn btn-primary waves-effect waves-light">
                                        Sync Data</a>
                                </div>
                                <table id="pts-datatable" class="table table-bordered dt-responsive  nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th data-type='text'>Unit</th>
                                            <th data-type='text'>Nama - NIK</th>
                                            <th data-type='text'>Pts/Pgs</th>
                                            <th class="filterhead">Aksi</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th data-type='text'></th>
                                            <th data-type='text'></th>
                                            <th data-type='text'></th>
                                            <th class="filterhead"></th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="pts-modal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Pilih Pts</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                {{-- <form action="{{ route('recheck.updatePTS') }}" method="POST">
                    @csrf --}}
                <div class="modal-body">
                    <div>
                        <div class="form-group mb-4">
                            <label for="input-date1">Nama Departemen</label>
                            <input type="text" class="form-control" name="nama_departemen" id="nama_departemen" readonly>
                            <input type="text" class="form-control" name="departemen" id="departemen" readonly hidden>
                        </div>
                        <div class="form-group mb-4">
                            <label for="input-date1">Pilih Pts</label>
                            <select class="form-select" name="pts" id="pts">

                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger waves-effect" data-bs-dismiss="modal">Kembali</button>
                    <button type="submit"id="btn-simpan" class="btn btn-primary waves-effect waves-light ">Simpan</button>
                </div>
                {{-- </form> --}}
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
@endsection
@section('js')
    <script>
        let token = "{{ csrf_token() }}";

        $(document).ready(function() {
            $('input[name="aktif"]').click(function() {
                var checked = $(this).is(':checked');
                var value = checked ? 1 : 0;
                $("#aktif").val(value);
            });

            var table_vendor = $('#pts-datatable').DataTable({
                orderCellsTop: false,
                pageLength: 10,
                ordering: false,
                searching: true,
                deferRender: true,
                processing: true,
                scrollCollapse: true,
                fixedHeader: {
                    header: true,
                    headerOffset: $('#page-topbar').height()
                },
                serverSide: true,
                dom: 'Bfrtip',
                language: {
                    processing: '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span> '
                },
                buttons: [{
                        "extend": "pageLength",

                        "className": "btn btn-secondary buttons-copy buttons-html5"
                    },
                    {
                        "extend": "copy",
                        "text": "<span class=\"icon-copy mr-1\"></span> COPY",
                        "className": "btn btn-secondary buttons-copy buttons-html5"
                    },
                    {
                        "extend": "excel",
                        "text": "<span class=\"icon-file-excel mr-1\"></span> EXCEL",
                        "className": "btn btn-secondary buttons-copy buttons-html5",
                        action: function(e, dt, node, config) {
                            export_excel_vendor();
                        }
                    },
                    {
                        "extend": "pdf",
                        "text": "<span class=\"icon-file-pdf mr-1\"></span> PDF",
                        "className": "btn-sm btn btn-primarybtn btn-secondary buttons-copy buttons-html5"
                    },
                    {
                        "extend": "print",
                        "text": "<span class=\"icon-printer mr-1\"></span> PRINT",
                        "className": "btn btn-secondary buttons-copy buttons-html5"
                    },
                    {
                        "text": "<span class=\"icon-sync mr-1\"></span> <i class=\"fas fa-sync\" style=\"margin-right: 5px;\"></i> RELOAD",
                        "className": "btn btn-secondary buttons-copy buttons-html5 btn-warning",
                        "action": function(e, dt, node, config) {
                            table_vendor.ajax.reload();
                            table_vendor.columns.adjust().draw();
                        }
                    }
                ],
                ajax: {
                    "url": "{{ route('recheck.pts-pgs-list') }}",
                    "type": "post",
                    "headers": {
                        "X-CSRF-TOKEN": token
                    },
                    "dataType": 'json',
                    "complete": function() {
                        $('.dtfh-floatingparenthead').on('scroll', function() {
                            //    console.log('ssss');
                            $('.dataTables_scrollBody').scrollLeft($(this).scrollLeft());
                        });
                    }
                },
                // console.log('data');
                columns: [{
                        "targets": 0,
                        "data": "no",
                        "width": "10px"
                    },
                    {
                        "targets": 1,
                        "data": "unit",
                        "width": "300px"
                    },
                    {
                        "targets": 2,
                        "data": "nama",
                        "width": "300px"
                    },
                    {
                        "targets": 3,
                        "data": "status",
                        "width": "300px"
                    },
                    {
                        "targets": 5,
                        "data": "aksi",
                        "width": "200px",
                        className: "text-center"
                    },
                ],
                initComplete: function(settings, json) {

                    $("#data_test").on('scroll', function() {});

                    $('.dataTables_scrollHead').css('overflow', 'auto');
                    $('.dataTables_scrollHead').on('scroll', function() {
                        // console.log('data')
                        $('.dataTables_scrollBody').scrollLeft($(this).scrollLeft());
                    });

                    $(document).on('scroll', function() {
                        $('.dtfh-floatingparenthead').on('scroll', function() {
                            // console.log('data')
                            $('.dataTables_scrollBody').scrollLeft($(this)
                                .scrollLeft());
                        });
                    })

                    $('#pts-datatable').DataTable().columns.adjust()
                    this.api().columns().every(function(index) {



                        var data_type = this.header().getAttribute('data-type');
                        var iName = this.header().getAttribute('data-name');
                        var column = this


                        if (data_type == "text") {
                            var input = document.createElement("input");
                            input.className = "form-control"
                            $(input).appendTo($(column.header()).empty())
                                .on('keyup change clear', function() {
                                    column.search($(this).val(), false, false, true).draw();
                                });
                        }
                    })
                },
            });

            function export_excel_vendor() {
                $.ajax({
                    type: 'GET',
                    url: '/vendor-export',
                    success: function(respon) {
                        window.location.href = "/vendor-export";
                    }
                })
            }
            $(document).on('click', '#btn-simpan', function(params) {
                let departemen = $('#departemen').val();
                let pts = $('#pts').val();
                console.log(pts + departemen)
                $.ajax({
                    type: "post",
                    url: '{{ route('recheck.updatePTS') }}',
                    data: {
                        departemen: departemen,
                        pts: pts,
                        _token: token
                    },
                    beforeSend: function() {
                        $('#btn-simpan').attr('disabled', true);
                        $('#btn-simpan').html(
                            '<i class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i> Loading...'
                        );
                    },
                    dataType: "json",
                    success: function(response) {
                        $('#btn-simpan').removeAttr('disabled');
                        $('#btn-simpan').html('Simpan');
                        if (response.status == 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message,
                            });
                            $('#pts-modal').modal('hide');
                            table_vendor.ajax.reload();
                            table_vendor.columns.adjust().draw();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: response.message,
                            });
                        }
                    },
                    error: function(xhr) {
                        $('#btn-simpan').removeAttr('disabled');
                        $('#btn-simpan').html('Simpan');
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: xhr.responseText,
                        });
                    }
                });
            });

            //button edit modal
            $(document).on('click', '.btn-edit', function(params) {
                $('#pts-modal').modal('show');
                var recipient = $(this).data('id');
                var recipient2 = $(this).data('nama_departemen');
                $('#departemen').val(recipient);
                $('#nama_departemen').val(recipient2);
                $.ajax({
                    url: '/get-pts/' + recipient,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        var html = '';
                        var i;
                        for (i = 0; i < data.length; i++) {
                            html += '<option value=' + data[i].nik + '>' + data[i].grade +
                                ' - ' + data[i].nama +
                                ' - ' +
                                data[i].gradeName +
                                '</option>';
                        }
                        $('#pts').html(html);
                    }
                })
            });

        });
    </script>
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
@endsection
