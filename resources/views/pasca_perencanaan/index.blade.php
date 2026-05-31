@extends('layouts.app')
@section('content')
    @yield('css')
    <style>
        #table_list_aplikasi>tbody>tr {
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
            background-color: white !important;
        }

        .progress-bar {
            width: 0;
            animation: progress 1.5s ease-in-out forwards;

            .title {
                opacity: 0;
                animation: show 0.35s forwards ease-in-out 0.5s;
            }
        }

        @keyframes progress {
            from {
                width: 0;
            }

            to {
                width: 100%;
            }
        }

        @keyframes show {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        #table_list_aplikasi_filter {
            display: none !important;
        }

        .dt-buttons {
            margin-bottom: 20px;
        }
    </style>
    <style>
        .my-input-class {
            padding: 3px 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .my-confirm-class {
            padding: 3px 6px;
            font-size: 12px;
            color: white;
            text-align: center;
            vertical-align: middle;
            border-radius: 4px;
            background-color: #337ab7;
            text-decoration: none;
        }

        .my-cancel-class {
            padding: 3px 6px;
            font-size: 12px;
            color: white;
            text-align: center;
            vertical-align: middle;
            border-radius: 4px;
            background-color: #a94442;
            text-decoration: none;
        }

        .error {
            border: solid 1px;
            border-color: #a94442;
        }

        .destroy-button {
            padding: 5px 10px 5px 10px;
            border: 1px blue solid;
            background-color: lightgray;
        }

        #files-area {
            width: 50%;
        }

        .file-block {
            border-radius: 10px;
            background-color: rgba(144, 163, 203, 0.2) !important;
            margin: 5px;
            color: initial;
            display: inline-flex;

            &>span.name {
                padding-right: 10px;
                width: max-content;
                display: inline-flex;
            }
        }

        .file-delete {
            display: flex;
            width: 24px;
            color: initial;
            background-color: #6eb4ff00;
            font-size: large;
            justify-content: center;
            margin-right: 3px;
            cursor: pointer;

            &:hover {
                background-color: rgba(144, 163, 203, 0.2);
                border-radius: 10px;
            }

            &>span {
                transform: rotate(45deg);
            }
        }
    </style>
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/fixedheader/3.2.4/css/fixedHeader.bootstrap4.min.css">
    <div class="main-content">
        {!! Toastr::message() !!}
        <div class="page-content">
            <div class="container-fluid">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">{{ $title }}</h4>
                </div>
                <div class="row">
                    <div class="card">
                        <div class="card-body">
                            <input type="hidden" name="kode_tab" value="1" id="kode_tab">
                            <ul class="nav nav-tabs" role="tablist" id="tablist">
                                <li class="nav-item waves-effect waves-light tab_value" id="sedang_dikerjakan">
                                    <a class="nav-link {{ $state == 1 ? ' active' : '' }}"
                                        href="{{ route('perencanaan.aplikasi') . '?state=1' }}" role="tab">
                                        <span class="d-block d-sm-none"><i class="fas fa-home"></i> <span
                                                class="badge bg-danger rounded-pill">8</span></span>
                                        <span class="d-none d-sm-block">List Aplikasi <span id="data_list_aplikasi"
                                                class="badge bg-danger rounded-pill"></span></span>
                                    </a>
                                </li>
                            </ul>

                            {{-- tab panel  --}}
                            <div class="tab-content p-3 text-muted">
                                {{-- tap_sedang_dikerjakan --}}
                                <div class="tab-pane fade show active" id="tap_sedang_dikerjakan" role="tabpanel">
                                    <h4 class="card-title">List Aplikasi yang Disetujui</h4>
                                    <div class='table-responsive' id="test">
                                        <table class="table table-bordered table-striped t_per test"
                                            id='table_list_aplikasi' style="width: 3030px">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Aksi</th>
                                                    <th data-type='text' data-name='nomor'>Nomor</th>
                                                    <th data-type='text' data-name='nama'>Nama Aplikasi</th>
                                                    <th data-type="date" data-name="tgl_mulai">Tanggal Mulai</th>
                                                    <th data-type="date" data-name="tgl_selesai">Tanggal Selesai</th>
                                                    <th data-type="text" data-name="progres">Progres</th>
                                                    <th data-type="select" data-name="status">Status</th>
                                                    <th class="filterhead">Aksi</th>
                                                    <th class="filterhead">id</th>
                                                </tr>
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th data-type='text' data-name='nomor'></th>
                                                    <th data-type='text' data-name='nama'></th>
                                                    <th data-type="date" data-name="tgl_mulai"></th>
                                                    <th data-type="date" data-name="tgl_selesai"></th>
                                                    <th></th>
                                                    <th data-type="select" data-name="status"></th>
                                                    <th class="filterhead"></th>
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
        </div>
    </div>
    @if (session()->has('success'))
        <script>
            $(document).ready(function() {
                Swal.fire({
                    title: 'Berhasil',
                    text: "{{ session()->get('success') }}",
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 1500
                })
            });
        </script>
    @endif

    @include('layouts.footer')
@endsection


@section('js')
    <script>
        var table_list_aplikasi = null;
        var edit_table_list_aplikasi = null;
        let token = "{{ csrf_token() }}";
        var kode_tab = $('#kode_tab').val();
        let array_data = [];
        var data_list_aplikasi = 0;
        var state = "{{ $state }}";
        tab(1);

        $(document).ready(function() {
            $('.tooltips').tooltip({
                boundary: 'window'
            });
            table_list_aplikasi = $('#table_list_aplikasi')
                .DataTable({
                    // scrollTop: true,
                    scrollX: true,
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
                            // arahkan action ke export excel
                            action: function(e, dt, node, config) {
                                export_excel();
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
                            "text": "<span class=\"icon-sync mr-1\"></span> RELOAD",
                            "className": "btn btn-secondary buttons-copy buttons-html5 btn-warning",
                            "action": function(e, dt, node, config) {
                                table_list_aplikasi.ajax.reload();
                                table_list_aplikasi.columns.adjust().draw();
                            }
                        }
                    ],
                    ajax: {
                        "url": "{{ route('pasca-perencanaan.gettable') }}",
                        "type": "post",
                        "data": function(d) {
                            d.id = 1;
                        },
                        "headers": {
                            "X-CSRF-TOKEN": token
                        },
                        "complete": function() {
                            tab(1);
                            $('.dtfh-floatingparenthead').on('scroll', function() {
                                //    console.log('ssss');
                                $('.dataTables_scrollBody').scrollLeft($(this).scrollLeft());
                            });
                        }
                    },
                    columns: [{
                            "width": '50px',
                            "targets": 0,
                            "data": "no",
                            "className": "text-center"
                        },
                        {
                            "width": '100px',
                            "targets": 1,
                            "data": "aksi",
                            "orderable": false,
                            "className": "text-center"
                        },
                        {
                            "width": '150px',
                            "targets": 2,
                            "data": "nomor"
                        },
                        {
                            "width": '200px',
                            "targets": 3,
                            "data": "nama"
                        },
                        {
                            "width": '200px',
                            "targets": 4,
                            "data": "tgl_mulai"
                        },
                        {
                            "width": '200px',
                            "targets": 5,
                            "data": "tgl_selesai"
                        },
                        {
                            "width": '200px',
                            "targets": 6,
                            "data": "progres",
                            "orderable": false,
                            "className": "text-center"
                        },
                        {
                            "width": '200px',
                            "targets": 7,
                            "data": "status",
                            "orderable": false,
                            "className": "text-center"
                        },
                        {
                            "width": '100px',
                            "targets": 8,
                            "data": "aksi",
                            "orderable": false,
                            "className": "text-center"
                        },
                        {
                            "width": '200px',
                            "targets": 9,
                            "data": "id",
                            "visible": false
                        },
                    ],
                    initComplete: function(settings, json) {

                        $("#data_test").on('scroll', function() {
                            // console.log('data');
                        });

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

                        $('#table_list_aplikasi').DataTable().columns.adjust()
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
                            } else if (data_type == "date") {
                                var input = document.createElement("input");
                                input.type = 'text';
                                //  newDate.id = "date";
                                input.className = "form-control";
                                bindDp(input);

                                $(input).appendTo($(column.header()).empty())
                                    .on('keyup change clear', function() {
                                        column.search($(this).val(), false, false, true).draw();
                                    });
                            } else if (data_type == "select"){
                                var input = document.createElement("select");
                                input.className = "form-control select_table";
                                var options = "";

                                if (iName == 'status') {
                                    options += '<option value="">Semua</option>';
                                    options += '<option value="0">On Progres & Not Set</option>';
                                    options += '<option value="1">Done (File not completed)</option>';
                                    options += '<option value="2">Done</option>';
                                }

                                input.innerHTML = options
                                $(input).appendTo($(column.header()).empty())
                                    .on('keyup change clear', function() {
                                        column.search($(this).val(), false, false, true).draw();
                                    });
                            }
                        })
                    }
                });

            window.addEventListener("resize", function() {
                // handleFixedHeader();
            });
            $(window).bind("scroll", function() {
                // handleFixedHeader();
            });
            // new $.fn.dataTable.FixedHeader( table_list_aplikasi );
            // table_list_aplikasi.columns.adjust().responsive().recalc();
        });

        
        function export_excel() {
            $.ajax({
                type: 'GET',
                url: "{{ route('pasca-perencanaan.export') }}",
                success: function(respon) {
                    window.location.href = "{{ route('pasca-perencanaan.export') }}";
                }
            })
        }

        function bindDp(element) {
            $(element).datepicker({
                language: 'en',
                dateformat: 'yyyy-mm-dd',
                autoclose: true,
                clearButton: true,
                dateFormat: "dd/mm/yy"
            });
        }


        function tab(params) {
            $.ajax({
                type: 'GET',
                url: "{{ route('tab_method') }}",
                success: function(respon) {
                    if (params == '1')
                        document.getElementById('data_list_aplikasi').innerHTML = respon.selesai;
                    //
                    //
                }
            })
        }
    </script>
@endsection
