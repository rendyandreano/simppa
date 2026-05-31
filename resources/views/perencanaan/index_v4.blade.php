@extends('layouts.app')
@section('content')


    @yield('css')
    <style>
        #table_perencanaan>tbody>tr {
            cursor: pointer;
        }

        #table_perencanaan>tbody>tr:hover {
            background-color: #00000030;
        }

        #table_perencanaan2>tbody>tr {
            cursor: pointer;
        }

        #table_perencanaan2>tbody>tr:hover {
            background-color: #00000030;
        }

        #table_perencanaan3>tbody>tr {
            cursor: pointer;
        }

        #table_perencanaan3>tbody>tr:hover {
            background-color: #00000030;
        }

        .scroller {
            height: 1px;
        }

        .scroll-wrapper1 {
            border: none;
            overflow-x: scroll;
            overflow-y: hidden;
        }

        .scroll-wrapper2 {
            overflow-x: scroll;
        }

        .scroller2 {
            height: 1px;
        }

        .scroll-wrapper3 {
            border: none;
            overflow-x: scroll;
            overflow-y: hidden;
        }

        .scroll-wrapper4 {
            overflow-x: scroll;
        }

        .scroller3 {
            height: 1px;
        }

        .scroll-wrapper5 {
            border: none;
            overflow-x: scroll;
            overflow-y: hidden;
        }

        .scroll-wrapper6 {
            overflow-x: scroll;
        }

        table.dataTable {
            clear: both;
            margin-top: 0px !important;
            margin-bottom: 0px !important;
            max-width: none !important;
            border-collapse: separate !important;
            /* width: 3000px !important; */
        }

        #title-bar {
            position: fixed;
            z-index: 100
        }

        table {
            z-index: 0
        }

        /* table.dataTable.fixedHeader-floating{position:absolute !important} */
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
            height: max-content !important;
            display: block !important;
            overflow-y: scroll !important;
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
                            @if (isset($periode->id))
                                <div class="alert alert-warning" role="alert">
                                    * info <br>
                                    Periode input mulai {{ tgl_full($periode->tgl_awal, 9) }} sampai dengan
                                    {{ tgl_full($periode->tgl_akhir, 9) }}
                                </div>
                            @endif
                            <div class="mb-3">
                                @if (roleWhatNew(auth()->user()->roles_id) == 'bpo' || roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                                    @if ($now_strtotime <= strtotime($periode->tgl_akhir))
                                        <button id="btn-create-aplikasi"
                                            class="btn btn-sm btn-primary text-uppercase btn-buat">Buat Perencanaan
                                            Aplikasi</button>
                                    @endif
                                @endif

                            </div>
                            <ul class="nav nav-tabs" role="tablist" id="tablist">
                                <li class="nav-item waves-effect waves-light tab_value" id="sedang_dikerjakan">
                                    <a class="nav-link {{ $state == 1 ? ' active' : '' }}"
                                        href="{{ route('perencanaan.aplikasi') . '?state=1' }}" role="tab">
                                        <span class="d-block d-sm-none"><i class="fas fa-home"></i> <span
                                                class="badge bg-danger rounded-pill">8</span></span>
                                        <span class="d-none d-sm-block">SEDANG DIKERJAAN <span id="data_sedang_dikerjakan"
                                                class="badge bg-danger rounded-pill"></span></span>
                                    </a>
                                </li>
                                <li class="nav-item waves-effect waves-light" id="on_progres" data-id='2'
                                    onClick="tab_value(2)">
                                    <a class="nav-link {{ $state == 2 ? ' active' : '' }}"
                                        href="{{ route('perencanaan.aplikasi') . '?state=2' }}" role="tab">
                                        <span class="d-block d-sm-none"><i class="far fa-user"></i> <span
                                                class="badge bg-danger rounded-pill"></span></span>
                                        <span class="d-none d-sm-block">DALAM PROSES <span id="data_dalam_proses"
                                                class="badge bg-danger rounded-pill"></span></span>
                                    </a>
                                </li>
                                <li class="nav-item waves-effect waves-light" id="closed" data-id='3'
                                    onClick="tab_value(3)">
                                    <a class="nav-link {{ $state == 3 ? ' active' : '' }}"
                                        href="{{ route('perencanaan.aplikasi') . '?state=3' }}" role="tab">
                                        <span class="d-block d-sm-none"><i class="far fa-user"></i> <span
                                                class="badge bg-danger rounded-pill"></span></span>
                                        <span class="d-none d-sm-block">SELESAI <span id="data_selesai"
                                                class="badge bg-danger rounded-pill"></span></span>

                                    </a>
                                </li>
                            </ul>

                            {{-- tab panel  --}}
                            <div class="tab-content p-3 text-muted">
                                {{-- tap_sedang_dikerjakan --}}
                                <div class="tab-pane fade show active" id="tap_sedang_dikerjakan" role="tabpanel">
                                    <h4 class="card-title">List yang Harus Dikerjakan </h4>
                                    <div class='table-responsive sticky-table-header'>
                                        <table class="table table-bordered table-striped t_per" id='table_perencanaan'
                                            style="width: 3030px">
                                            <thead>
                                                <tr>
                                                    <th style="vertical-align:middle">No</th>
                                                    <th style="vertical-align:middle">Aksi</th>
                                                    <th data-type='text' data-name='nomor' style="vertical-align:middle">
                                                        Nomor</th>
                                                    <th data-type='text' data-name='nama' style="vertical-align:middle">Nama
                                                        Aplikasi</th>
                                                    <th data-type='select' data-name='periode'
                                                        style="vertical-align:middle">Periode</th>
                                                    <th data-type='text' data-name='pemohon' style="vertical-align:middle">
                                                        Nama PIC</th>
                                                    <th data-type='text' data-name='unit'style="vertical-align:middle">
                                                        Departemen</th>
                                                    <th data-type='text' data-name='unit' style="vertical-align:middle">
                                                        kompartemen</th>
                                                    <th data-type='select' data-name='jenis_aplikasi'
                                                        style="vertical-align:middle">Jenis Aplikasi</th>
                                                    <th data-type='select' data-name='kategoriitmp'
                                                        style="vertical-align:middle">Kategori ITMP</th>
                                                    <th data-type='date' data-name='tglpengajuan'
                                                        style="vertical-align:middle">Tgl Pengajuan</th>
                                                    <th data-type='select' data-name='status'
                                                        style="vertical-align:middle">Status</th>
                                                    <th data-type='select' data-name='jenis_ajuan'
                                                        style="vertical-align:middle">Jenis Ajuan</th>
                                                    <th class="filterhead" style="vertical-align:middle">Catatan</th>
                                                    <th style="vertical-align:middle">User Entry </th>
                                                    <th data-type='file' data-name='file_ba'
                                                        style="vertical-align:middle">File Ba </th>
                                                    @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                                                        <th data-type='select' data-name='prioritas'
                                                            style="vertical-align:middle">Prioritas </th>
                                                    @endif
                                                    <th class="filterhead" style="vertical-align:middle">Aksi</th>
                                                    <th class="filterhead" style="vertical-align:middle">id</th>
                                                </tr>

                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>

                                    </div>
                                </div>


                                <div class="tab-pane fade" id="tab_on_progres" role="tabpanel">
                                    <h4 class="card-title">List Data Dalam Proses </h4>
                                    <div class='table-responsive'>
                                        <table class="table table-bordered table-striped t_per2 "
                                            style="width: 3030px !important">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Aksi</th>
                                                    <th data-type='text' data-name='nomor'>Nomor</th>
                                                    <th data-type='text' data-name='nama'>Nama Aplikasi</th>
                                                    <th data-type='select' data-name='periode'>Periode</th>
                                                    <th data-type='text' data-name='pemohon'>Nama PIC</th>
                                                    <th data-type='text' data-name='unit'>Departemen</th>
                                                    <th data-type='text' data-name='unit'>kompartemen</th>
                                                    <th data-type='select' data-name='jenis_aplikasi'>Jenis Aplikasi</th>
                                                    <th data-type='select' data-name='kategoriitmp'>Kategori ITMP</th>
                                                    <th data-type='date' data-name='tglpengajuan'>Tgl Pengajuan</th>
                                                    <th data-type='select' data-name='status'>Status</th>
                                                    <th data-type='select' data-name='jenis_ajuan'>Jenis Ajuan</th>
                                                    <th>Catatan</th>
                                                    <th>User Entry </th>
                                                    <th data-type='file' data-name='file_ba'>File Ba </th>
                                                    @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                                                        <th data-type='select' data-name='prioritas'>Prioritas </th>
                                                    @endif
                                                    <th>Aksi</th>
                                                </tr>

                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>

                                    </div>
                                </div>


                                <div class="tab-pane fade" id="tap_closed" role="tabpanel">
                                    <h4 class="card-title">List Data selesai </h4>
                                    <div class='table-responsive'>
                                        <table class="table table-bordered table-striped  t_per3 " style="width: 3000px;">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Aksi</th>
                                                    <th data-type='text' data-name='nomor'>Nomor</th>
                                                    <th data-type='text' data-name='nama'>Nama Aplikasi</th>
                                                    <th data-type='select' data-name='periode'>Periode</th>
                                                    <th data-type='text' data-name='pemohon'>Nama PIC</th>
                                                    <th data-type='text' data-name='unit'>Departemen</th>
                                                    <th data-type='text' data-name='unit'>kompartemen</th>
                                                    <th data-type='select' data-name='jenis_aplikasi'>Jenis Aplikasi</th>
                                                    <th data-type='select' data-name='kategoriitmp'>Kategori ITMP</th>
                                                    <th data-type='date' data-name='tglpengajuan'>Tgl Pengajuan</th>
                                                    <th data-type='select' data-name='status'>Status</th>
                                                    <th data-type='select' data-name='jenis_ajuan'>Jenis Ajuan</th>
                                                    <th>Catatan</th>
                                                    <th>User Entry </th>
                                                    <th data-type='file' data-name='file_ba'>File Ba </th>
                                                    @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                                                        <th data-type='select' data-name='prioritas'>Prioritas </th>
                                                    @endif
                                                    <th>Aksi</th>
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


    @include('layouts.footer')
    @include('perencanaan.tambah')
    @include('perencanaan.edit')
    @include('perencanaan.approval')
    @include('perencanaan.upload')
@endsection


@section('js')
    <script src="https://cdn.datatables.net/fixedheader/3.2.4/js/dataTables.fixedHeader.min.js" type="text/javascript">
    </script>
    @include('perencanaan.HandleFixedHeader')
    <script>
        var tableperencanaan = null;
        var edit_tableperencanaan = null;
        var tableperencanaan2 = null;
        var tableperencanaan3 = null;
        let token = "{{ csrf_token() }}";
        var state_upl = false;
        var count_lampiran_field = 1
        var kode_tab = $('#kode_tab').val();
        let array_data = [];
        var data_sedang_dikerjakan = 0;
        var data_dalam_proses = 0;
        var data_selesai = 0;
        var state = "{{ $state }}";
        tab(1);
        tab(2);
        tab(3);

        $(document).on('change', '#jenis_ajuan', function(params) {
            var id = $(this).val();
            var sele = $('select[name=jenis_ajuan] option').filter(':selected').val();
            if (id == 1) {
                $('.label-namaaplikasi').html('Usulan Nama Aplikasi <strong><code>*</code></strong>');
                $('.url').css({
                    'display': 'none'
                });
            } else {
                $('.label-namaaplikasi').html('Nama Aplikasi <strong><code>*</code></strong>');
                $('.url').css({
                    'display': 'flex'
                });
            }
            // console.log(sele);
            // console.log(id);
        })

        $(document).on('click', '.btn-buat', function(params) {
            $("form.form-input")[0].reset();
            $('#modal-title-tambah').html('Tambah Perencanaan Pembuatan Aplikasi');
            // var sele = $('select[name=jenis_ajuan] option').filter(':selected').val();
            let select = $('form.form-input #jenis_ajuan').val();
            // console.log(select);
            if (select == 1) {
                $('.label-namaaplikasi').html('Usulan Nama Aplikasi <strong><code>*</code></strong>');
                $('.url').css({
                    'display': 'none'
                });
            }
            // console.log(sele);
            $('#modal-tambah').modal('show');
            // document.getElementById('data_sedang_dikerjakan').innerHTML = data_sedang_dikerjakan
        });
        $(document).on('click', '.btn-kirim', function(params) {
            @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                $('#modallabel-approval').html('Proses Persetujuan');
            @else
                $('#modallabel-approval').html('Ajukan Persetujuan');
            @endif
            $("form.form-approval")[0].reset();
            var id = $(this).data('id');
            var status = $(this).data('status');
            var nomor = $(this).data('nomor');
            var unitid = $(this).data('unitid');

            $('.form-approval #id_tolak').val('');
            $('.form-approval #disabled_nomor').val(nomor);
            $('.form-approval #id').val(id);
            $('.form-approval #status').val(status);
            $('.form-approval #unitid').val(unitid);
            $('#btn-kirim-approval').html('KIRIM');
            $('#btn-kirim-approval').prop('disabled', false);
            $('#modal-approval').modal('show');

        });
        $(document).on('click', '.btn-file', function(params) {
            var id = $(this).data('id');
            console.log(id);
            $('.form-file #id').val(id);
            $('#modal-file').modal('show');
        });
        // function show_hide_column() {
        //     var data_table = $('#table_perencanaan');
        //     var data_table_instance = data_table.DataTable();
        //     if (data_table_instance.responsive.hasHidden()) {
        //         //Some columns are hidden, so, show the controls
        //         data_table_instance.columns( [3] ).visible( true );
        //     } else {
        //         //No columns are hidden, so, hide the controls
        //         data_table_instance.columns( [3] ).visible( false );
        //     }
        // }
        $(document).on("click", ".btn-view", function(e) {
            e.preventDefault();

            var url = $(this).data('url');
            var isi = $(this).data('isi');

            if (isi) {
                $('#iframes').contents().find('body').html('<embed src="' + url +
                    '" type="application/pdf" width="100%" height="100%">');

                if ((isi)) {
                    $("#documentPreviewModal1").find("h5.modal-title").html("Lihat File <br><small>" + isi +
                        "</small>");
                }

                $('#documentPreviewModal1').modal('show');
            } else {
                toastr.warning("File tidak ditemukan!", "Galat");
            }
        });
        $(document).ready(function() {

            $('.tooltips').tooltip({
                boundary: 'window'
            });

            tableperencanaan = $('#table_perencanaan')
                .on("draw.dt", function() {
                    $(".scroller").width($("#table_perencanaan").width() + 2);
                    handleFixedHeader();
                })
                .on("order.dt", function() {
                    $(".scroller").width($("#table_perencanaan").width() + 2);
                    handleFixedHeader();
                })
                .on("search.dt", function() {
                    $(".scroller").width($("#table_perencanaan").width() + 2);
                    handleFixedHeader();
                }).DataTable({
                    orderCellsTop: false,
                    pageLength: 10,
                    ordering: false,
                    searching: true,
                    deferRender: true,
                    processing: true,
                    fixedHeader: {
                        "header": true
                    },
                    serverSide: true,
                    dom: "B<'scroll-wrapper1'<'scroller'>><'row mb-3'<'col-lg-12'<'scroll-wrapper2'tr>>><'row align-items-center'<'col-lg-5 col-md-5'i><'col-lg-7 col-md-7'p>>",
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
                            "className": "btn btn-secondary buttons-copy buttons-html5"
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
                                tableperencanaan.ajax.reload();
                                tableperencanaan.columns.adjust().draw();
                            }
                        }
                    ],
                    ajax: {
                        "url": "{{ route('perencanaan.gettable') }}",
                        "type": "post",
                        "data": function(d) {
                            d.id = state;
                        },
                        "headers": {
                            "X-CSRF-TOKEN": token
                        },
                        "complete": function() {
                            // tab(1);
                            handleFixedHeader();
                        }
                    },
                    columns: [{
                            "width": '50px',
                            "targets": 0,
                            "data": "no"
                        },
                        {
                            "width": '200px',
                            "targets": 1,
                            "data": "aksi"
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
                            "width": '100px',
                            "targets": 4,
                            "data": "periode"
                        },
                        {
                            "width": '200px',
                            "targets": 5,
                            "data": "pemohon"
                        },
                        {
                            "width": '200px',
                            "targets": 6,
                            "data": "unit_kerja"
                        },
                        {
                            "width": '200px',
                            "targets": 7,
                            "data": "kompartemen"
                        },
                        {
                            "width": '150px',
                            "targets": 8,
                            "data": "jenis_aplikasi"
                        },
                        {
                            "width": '200px',
                            "targets": 9,
                            "data": "kategori_itmp"
                        },
                        {
                            "width": '200px',
                            "targets": 10,
                            "data": "tgl_pengajuan"
                        },
                        {
                            "width": '100px',
                            "targets": 11,
                            "data": "status"
                        },
                        {
                            "width": '150px',
                            "targets": 12,
                            "data": "jenis_ajuan"
                        },
                        {
                            "width": '200px',
                            "targets": 13,
                            "data": "catatan"
                        },
                        {
                            "width": '200px',
                            "targets": 14,
                            "data": "created_by"
                        },
                        {
                            "width": '200px',
                            "targets": 15,
                            "data": "file"
                        },
                        @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                            {
                                "width": '200px',
                                "targets": 16,
                                "data": "prioritas"
                            },
                        @endif {
                            "width": '200px',
                            "targets": 17,
                            "data": "aksi"
                        },
                        {
                            "width": '200px',
                            "targets": 18,
                            "data": "id",
                            "visible": false
                        },


                    ],
                    initComplete: function(settings, json) {
                        tableperencanaan.columns.adjust().draw();
                        $("#table_perencanaan_wrapper").addClass("px-0");
                        $("#table_perencanaan_length").addClass("text-left");
                        $("#table_perencanaan_length label").addClass("mb-0");
                        $("#table_perencanaan_info").addClass("text-left");
                        $("#table_perencanaan_info").addClass("pt-0");
                        $("#table_perencanaan_paginate ul.pagination").addClass("my-0");
                        $("#table_perencanaan_processing").addClass("shadow-sm border border-secondary");
                        $(".scroller").width($("#table_perencanaan").width() + 2);

                        $(function() {
                            $(".scroll-wrapper1").scroll(function() {
                                // console.log($(".scroll-wrapper1").scrollLeft());
                                $(".scroll-wrapper2").scrollLeft($(".scroll-wrapper1")
                                    .scrollLeft());
                            });

                            $(".scroll-wrapper2").scroll(function() {
                                $(".scroll-wrapper1").scrollLeft($(".scroll-wrapper2")
                                    .scrollLeft());
                            });
                        });
                    },

                });


            @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                $('#table_perencanaan tbody').on('mousedown', 'td', function() {
                    $('#table_perencanaan').data('column', tableperencanaan.cell(this).index()
                        .columnVisible);

                });
                tableperencanaan.MakeCellsEditable({
                    "onUpdate": myCallbackFunction,
                    "inputCss": 'my-input-class',
                    "columns": [4, 9, 16],
                    // "columns": [4,2,3],
                    "allowNulls": {
                        "columns": [3],
                        "errorClass": 'error'
                    },
                    "confirmationButton": { // could also be true
                        "confirmCss": 'my-confirm-class btn-outline-primary btn-sm',
                        "cancelCss": 'my-cancel-class btn-outline-danger btn-sm'
                    },
                    "inputTypes": [{
                            "column": 4,
                            "type": "list",
                            "options": [
                                @foreach ($periode_array as $key => $val)
                                    {
                                        "value": "{{ $val->id }}",
                                        "display": "{{ $val->nama }}"
                                    },
                                @endforeach
                            ]
                        },
                        {
                            "column": 9,
                            "type": "list",
                            "inputCss": "form-select",
                            "options": [
                                @foreach ($itmp_array as $val)
                                    {
                                        "value": "{{ $val->id }}",
                                        "display": "{{ $val->nama }}"
                                    },
                                @endforeach
                            ]
                        },
                        {
                            "column": 16,
                            "type": "list",
                            "inputCss": "form-select",
                            "options": [{
                                    "value": "1",
                                    "display": "low"
                                },
                                {
                                    "value": "2",
                                    "display": "medium"
                                },
                                {
                                    "value": "3",
                                    "display": "high"
                                },
                            ]
                        },
                        // {
                        //     "column": 11,
                        //     "type": "datepicker", // requires jQuery UI: http://http://jqueryui.com/download/
                        //     "options": {
                        //         "icon": "http://jqueryui.com/resources/demos/datepicker/images/calendar.gif" // Optional
                        //     }
                        // }
                        // Nothing specified for column 3 so it will default to text

                    ]
                });
            @endif
            $("#table_perencanaan thead tr").clone(true).appendTo("#table_perencanaan thead");
            $("#table_perencanaan thead tr:eq(1) th").each(function(i, datas) {
                // console.log(i);
                var that = this;
                var jQthat = $(that);
                var iName = this.hasAttribute("data-name") ? this.getAttribute("data-name").trim()
                    .toLowerCase() : "";
                if (i == 0) {
                    jQthat.closest("th").addClass("sticky-left");
                }
                let data_type = $(datas).data('type');
                if (data_type == "text") {
                    var placeholder = $(this).text();
                    $(this).html(
                        '<form autocomplate="off"><input type="text" autofill="off" class="form-control" value="" /> </form>'
                        );
                    $("input", this).on("keyup change clear", function() {
                        if (tableperencanaan instanceof $.fn.dataTable.Api) {
                            if (tableperencanaan.column(i).search() !== this.value) {
                                // clearTimeout(typingTimeout);

                                let iValue = this.value;

                                typingTimeout = setTimeout(function() {
                                    tableperencanaan.column(i).search(iValue).draw();
                                }, 700);
                            }
                        }
                    });
                } else if (data_type == "number") {
                    var placeholder = $(this).text();
                    $(this).html('<input  value="" autofill="off" type="text" class="form-control"/>');
                    $("input", this).on("keyup change clear", function() {
                        if (tableperencanaan instanceof $.fn.dataTable.Api) {
                            if (tableperencanaan.column(i).search() !== this.value) {
                                // clearTimeout(typingTimeout);

                                let iValue = this.value;

                                typingTimeout = setTimeout(function() {
                                    tableperencanaan.column(i).search(iValue).draw();
                                }, 700);
                            }
                        }
                    });
                } else if (data_type == "date") {
                    // var placeholder = $(this).text();
                    $(this).html(
                        '<div class="form-inline  justify-content-center"><form autocomplate="off" autofill="off"><input type="text" class="form-control datepicker-here datatable-input" value="" data-column="' +
                        i + '"/></form></div>');
                    $("input", this).on("keyup change clear", function() {
                        if (tableperencanaan instanceof $.fn.dataTable.Api) {
                            if (tableperencanaan.column(i).search() !== this.value) {
                                // clearTimeout(typingTimeout);

                                let iValue = this.value;

                                typingTimeout = setTimeout(function() {
                                    tableperencanaan.column(i).search(iValue).draw();
                                }, 700);
                            }
                        }
                    });
                    $(".datepicker-here").datepicker({
                        language: 'en',
                        dateformat: 'yyyy-mm-dd',
                        autoclose: true,
                        clearButton: true,
                        onSelect: function(formattedDate, date, inst) {
                            if (tableperencanaan instanceof $.fn.dataTable.Api) {
                                if (tableperencanaan.column(i).search() !== formattedDate) {
                                    tableperencanaan.column(i).search(formattedDate).draw();
                                }
                            }
                        }
                    });
                } else if (data_type == "select") {
                    var placeholder = $(this).text();
                    var options = "";
                    if (iName == 'jenis_aplikasi') {
                        options += '<option value="">Semua</option>';
                        @foreach (typeaplikasi() as $k1 => $v1)
                            options += '<option value="{{ $k1 }}">{{ ucwords($v1) }}</option>';
                        @endforeach
                    } else if (iName == 'periode') {
                        options += '<option value="">Semua</option>';
                        @if ($periode_array)
                            @foreach ($periode_array as $k => $v)
                                options +=
                                    '<option value="{{ $v->id }}">{{ ucwords($v->nama) }}</option>';
                            @endforeach
                        @endif

                    } else if (iName == 'status') {
                        options += '<option value="">Semua</option>';
                        @if (arr_status_perencanaan('', true))
                            @foreach (arr_status_perencanaan('', true) as $key => $v2)
                                options +=
                                    '<option value="{{ $key }}">{{ ucwords($v2) }}</option>';
                            @endforeach
                        @endif
                    } else if (iName == 'jenis_ajuan') {
                        options += '<option value="">Semua</option>';
                        @if (jenisajuan(''))
                            @foreach (jenisajuan('') as $key => $v2)
                                options +=
                                    '<option value="{{ $key }}">{{ ucwords($v2) }}</option>';
                            @endforeach
                        @endif
                    } else if (iName == 'kategoriitmp') {
                        options += '<option value="">Semua</option>';
                        @if ($itmp_array)
                            @foreach ($itmp_array as $key => $v2)
                                options +=
                                    '<option value="{{ $v2->id }}">{{ ucwords($v2->nama) }}</option>';
                            @endforeach
                        @endif
                    } else if (iName == 'prioritas') {
                        options += '<option value="">Semua</option>';

                        @foreach (prioritas_array('') as $key => $v2)
                            options += '<option value="{{ $key }}">{{ ucwords($v2) }}</option>';
                        @endforeach
                    }
                    $(this).html(
                        '<div class="form-inline justify-content-center"><select class="form-select" name="' +
                        iName + '">' + options + '</select></div>');
                    // $(this).html('<input type="text" class="form-control"/>');
                    $("select", this).on("change", function(e) {
                        if (tableperencanaan instanceof $.fn.dataTable.Api) {
                            if (tableperencanaan.column(i).search() !== this.value) {
                                tableperencanaan.column(i).search(this.value).draw();
                            }
                        }
                    });
                } else {
                    // $(this).css({"display":"none"});
                    // show_hide_column();
                    $(this).html('');
                    // $(this).attr("disabled",true);
                }
            });
            window.addEventListener("resize", function() {
                handleFixedHeader();
                handleFixedHeader2();
                handleFixedHeader3();
            });

            $(window).bind("scroll", function() {
                handleFixedHeader();
                handleFixedHeader2();
                handleFixedHeader3();
            });

            // new $.fn.dataTable.FixedHeader( tableperencanaan );
            // tableperencanaan.columns.adjust().responsive().recalc();



        });
        $(document).on('click', '.btn-ditolak', function(params) {
            $('#modallabel-approval').html('Proses Tolak');
            $("form.form-approval")[0].reset();
            var id = $(this).data('id');
            var nomor = $(this).data('nomor');
            var status = $(this).data('status');

            $('.form-approval #disabled_nomor').val(nomor);
            $('.form-approval #id').val(id);
            $('.form-approval #status').val(status);
            $('.form-approval #id_tolak').val('1');
            $('#btn-kirim-approval').html('KIRIM');
            $('#btn-kirim-approval').prop('disabled', false);
            $('#modal-approval').modal('show');
        });

        $(document).on('click', '.btn-edit', function(params) {
            $('#modal-title-edit').html('Edit Perencanaan Pembuatan Aplikasi');
            var id = $(this).data('id');
            var nomor = $(this).data('nomor');
            var uraian_permintaan = $(this).data('uraian_permintaan');
            var latar_belakang = $(this).data('latar_belakang');
            var manfaat = $(this).data('manfaat');
            var tgl_pengajuan = $(this).data('tgl_pengajuan');
            var no_ext = $(this).data('no_ext');
            var nama_aplikasi = $(this).data('nama_aplikasi');
            var type_aplikasi = $(this).data('type_aplikasi');
            var penjelasan = $(this).data('penjelasan');
            var id_itmp = $(this).data('id_itmp');
            var nama_itmp = $(this).data('nama_itmp');
            console.log(nama_itmp);
            var jenis_ajuan = $(this).data('jenis_ajuan');
            var no_pic = $(this).data('no_pic');
            var nama_pic = $(this).data('nama_pic');
            var proses_bisnis = $(this).data('proses_bisnis');
            var ruanglingkup = $(this).data('ruanglingkup');
            var penjelasan_ruanglingkup = $(this).data('penjelasan_ruanglingkup');
            var scope_ruanglingkup = $(this).data('scope_ruanglingkup');
            var sele = $('select[name=jenis_ajuan] option').filter(':selected').val();
            if (sele == 1) {
                $('.label-namaaplikasi').html('Usulan Nama Aplikasi <strong><code>*</code></strong>');
                $('.url').css({
                    'display': 'none'
                });
            } else if (sele == 2) {
                $('.url').css({
                    'display': 'flex'
                });
            } else {
                $('.url').css({
                    'display': 'none'
                });
            }
            var option = "<option value='" + id_itmp + "'>" + nama_itmp + "</option>";
            var option_2 = "<option value='" + nama_pic + "'>" + nama_pic + "</option>";
            $('.form-input-edit #itmp_id').html(option);
            $('.form-input-edit #id_perencanaan').val(id);
            $('.form-input-edit #no_pic').val(no_pic);
            $('.form-input-edit #nama_pic').html(option_2);
            $('.form-input-edit #proses_bisnis').val(proses_bisnis);
            $('.form-input-edit #ruanglingkup').val(ruanglingkup).trigger('change');
            $('.form-input-edit #penjelasan_ruanglingkup').val(penjelasan_ruanglingkup);
            $('.form-input-edit #jenis_ajuan').val(jenis_ajuan).trigger('change');
            $('.form-input-edit #inputNomor').val(nomor);
            $('.form-input-edit #inputNomorext').val(no_ext);
            $('.form-input-edit #inputNama').val(nama_aplikasi);
            $('.form-input-edit #jenis_aplikasi').val(type_aplikasi).trigger('change');
            $('.form-input-edit #uraian_permintaan').val(uraian_permintaan);
            $('.form-input-edit #latar_belakang').val(latar_belakang);
            $('.form-input-edit #penjelasan').val(penjelasan);
            $('.form-input-edit #manfaat').val(manfaat);
            $('.form-input-edit #scope_ruanglingkup').val(scope_ruanglingkup);
            $('.form-input-edit #tgl_pengajuan').val(tgl_pengajuan);
            $('#modal-edit').modal('show');
        });



        // tableperencanaan.on('responsive-resize', function (e, datatable, columns) {
        //     var data = $("#table_perencanaan thead tr:eq(1) th");
        //     // console.log(e);
        //     // console.log(datatable);
        //     for (a  = 0; a< data.length; a++) {
        //         // console.log(columns[a]);
        //         if (columns[a]==false) {
        //             $(data[a]).prop('hidden',true);
        //         }else{
        //             $(data[a]).prop('hidden',false);
        //         }


        //     }
        //     // console.log();
        // });
        function myCallbackFunction(updatedCell, updatedRow, oldValue) {
            let column = $('#table_perencanaan').data('column');
            console.log(column);
            var form = new FormData();
            let data_array = updatedRow.data();
            // console.log(data_array);
            if (column == 9) {
                form.append("itmp", data_array.kategori_itmp);
            } else if (column == 4) {
                form.append("id_periode", data_array.periode);
            } else if (column == 16) {
                form.append("prioritas", data_array.prioritas);
            }
            form.append("id", data_array.id);


            form.append("_token", "{{ csrf_token() }}");
            $.ajax({
                type: "POST",
                url: "{{ route('perencanaan.editrow') }}",
                data: form,
                cache: false,
                contentType: false,
                processData: false,
                success: function(r) {
                    // console.log(r);

                    if (r.status == 1) {
                        // location.reload();
                        tableperencanaan.ajax.reload();
                    } else {
                        toastr.error("Galat!", "Data Gagal Dibuat");
                    }
                },
                error: function(x, e) {
                    console.log(x);
                }
            });

        }

        const deletefunction = (ini) => {
            let elem = $(ini);
            let id = elem.data('id');
            // console.log(id);
            let confirmation = confirm("Apakah Anda Yakin Untuk Menghapus Data ?")
            if (confirmation) {
                let data_form = $('#modaldata').find('input');
                // console.log(data_form);
                let form_send = {};
                // $('#id_hapus').val(id);
                $.when(
                    $.each(data_form, (index, data) => {
                        if ($(data).attr('name')) {
                            form_send[$(data).attr('name')] = $(data).val();
                        }
                    })
                ).done(() => {
                    // console.log(form_send)
                    $.ajax({
                        url: '{{ route('perencanaan.hapus') }}',
                        method: 'post',
                        data: {
                            "id": id,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            if (res.status == 1) {
                                toastr.success("Berhasil", "Data Berhasil Dihapus");
                                tableperencanaan.ajax.reload();
                            } else {
                                toastr.error("Galat!", "Data Gagal Dihapus");
                            }

                            // tableOpd.ajax.reload()
                        }
                    })
                })
            }
        }

        function table_perencanaan3(params) {
            tableperencanaan3 = $('#table_perencanaan3')
                .on("draw.dt", function() {
                    $(".scroller3").width($("#table_perencanaan3").width() + 2);
                    handleFixedHeader3();
                })
                .on("order.dt", function() {
                    $(".scroller3").width($("#table_perencanaan3").width() + 2);
                    handleFixedHeader3();
                })
                .on("search.dt", function() {
                    $(".scroller3").width($("#table_perencanaan3").width() + 2);
                    handleFixedHeader3();
                }).DataTable({
                    pageLength: 10,
                    orderCellsTop: false,
                    ordering: false,
                    searching: true,
                    deferRender: true,
                    processing: true,
                    fixedHeader: {
                        "header": true
                    },
                    serverSide: true,
                    dom: "B<'scroll-wrapper5'<'scroller3'>><'row mb-3'<'col-lg-12'<'scroll-wrapper6'tr>>><'row align-items-center'<'col-lg-5 col-md-5'i><'col-lg-7 col-md-7'p>>",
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
                            "className": "btn btn-secondary buttons-copy buttons-html5"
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
                                tableperencanaan3.ajax.reload();
                                tableperencanaan3.columns.adjust().draw();
                            }
                        }
                    ],
                    ajax: {
                        "url": "{{ route('perencanaan.gettable') }}",
                        "type": "post",
                        "data": function(d) {
                            d.id = 3;
                        },
                        "headers": {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        "complete": function() {
                            // tab(3);
                        }
                    },
                    columns: [{
                            "width": '50px',
                            "targets": 0,
                            "data": "no"
                        },
                        {
                            "width": '200px',
                            "targets": 1,
                            "data": "aksi"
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
                            "width": '100px',
                            "targets": 4,
                            "data": "periode"
                        },
                        {
                            "width": '200px',
                            "targets": 5,
                            "data": "pemohon"
                        },
                        {
                            "width": '200px',
                            "targets": 6,
                            "data": "unit_kerja"
                        },
                        {
                            "width": '200px',
                            "targets": 7,
                            "data": "kompartemen"
                        },
                        {
                            "width": '150px',
                            "targets": 8,
                            "data": "jenis_aplikasi"
                        },
                        {
                            "width": '200px',
                            "targets": 9,
                            "data": "kategori_itmp"
                        },
                        {
                            "width": '200px',
                            "targets": 10,
                            "data": "tgl_pengajuan"
                        },
                        {
                            "width": '100px',
                            "targets": 11,
                            "data": "status"
                        },
                        {
                            "width": '150px',
                            "targets": 12,
                            "data": "jenis_ajuan"
                        },
                        {
                            "width": '200px',
                            "targets": 13,
                            "data": "catatan"
                        },
                        {
                            "width": '200px',
                            "targets": 14,
                            "data": "created_by"
                        },
                        {
                            "width": '200px',
                            "targets": 15,
                            "data": "file"
                        },
                        @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                            {
                                "width": '200px',
                                "targets": 16,
                                "data": "prioritas"
                            },
                        @endif {
                            "width": '200px',
                            "targets": 17,
                            "data": "aksi"
                        },
                        {
                            "width": '200px',
                            "targets": 18,
                            "data": "id",
                            "visible": false
                        },
                    ],
                    initComplete: function(settings, json) {
                        tableperencanaan3.columns.adjust().draw();
                        $("#table_perencanaan3_wrapper").addClass("px-0");
                        $("#table_perencanaan3_length").addClass("text-left");
                        $("#table_perencanaan3_length label").addClass("mb-0");
                        $("#table_perencanaan3_info").addClass("text-left");
                        $("#table_perencanaan3_info").addClass("pt-0");
                        $("#table_perencanaan3_paginate ul.pagination").addClass("my-0");
                        $("#table_perencanaan3_processing").addClass("shadow-sm border border-secondary");
                        $(".scroller3").width($("#table_perencanaan3").width() + 2);

                        $(function() {
                            $(".scroll-wrapper5").scroll(function() {

                                $(".scroll-wrapper6").scrollLeft($(".scroll-wrapper5")
                            .scrollLeft());
                            });

                            $(".scroll-wrapper6").scroll(function() {
                                // console.log($(".scroll-wrapper1").scrollLeft());
                                $(".scroll-wrapper5").scrollLeft($(".scroll-wrapper6")
                            .scrollLeft());
                            });
                        })
                    }
                });
        }

        function table_perencanaan2(params) {
            tableperencanaan2 = $('#table_perencanaan2')
                .on("draw.dt", function() {
                    $(".scroller2").width($("#table_perencanaan2").width() + 2);
                    handleFixedHeader2();
                })
                .on("order.dt", function() {
                    $(".scroller2").width($("#table_perencanaan2").width() + 2);
                    handleFixedHeader2();
                })
                .on("search.dt", function() {
                    $(".scroller2").width($("#table_perencanaan2").width() + 2);
                    handleFixedHeader2();
                }).DataTable({
                    pageLength: 10,
                    orderCellsTop: false,
                    ordering: false,
                    searching: true,
                    deferRender: true,
                    processing: true,
                    fixedHeader: {
                        "header": true
                    },
                    serverSide: true,
                    dom: "B<'scroll-wrapper3'<'scroller2'>><'row mb-3'<'col-lg-12'<'scroll-wrapper4'tr>>><'row align-items-center'<'col-lg-5 col-md-5'i><'col-lg-7 col-md-7'p>>",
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
                            "className": "btn btn-secondary buttons-copy buttons-html5"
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
                                tableperencanaan2.ajax.reload();
                                tableperencanaan2.columns.adjust().draw();
                            }
                        }
                    ],
                    ajax: {
                        "url": "{{ route('perencanaan.gettable') }}",
                        "type": "post",
                        "data": function(d) {
                            d.id = 2;
                        },
                        "headers": {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        "complete": function() {
                            // tab(2);
                        }
                    },
                    columns: [{
                            "width": '50px',
                            "targets": 0,
                            "data": "no"
                        },
                        {
                            "width": '200px',
                            "targets": 1,
                            "data": "aksi"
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
                            "width": '100px',
                            "targets": 4,
                            "data": "periode"
                        },
                        {
                            "width": '200px',
                            "targets": 5,
                            "data": "pemohon"
                        },
                        {
                            "width": '200px',
                            "targets": 6,
                            "data": "unit_kerja"
                        },
                        {
                            "width": '200px',
                            "targets": 7,
                            "data": "kompartemen"
                        },
                        {
                            "width": '150px',
                            "targets": 8,
                            "data": "jenis_aplikasi"
                        },
                        {
                            "width": '200px',
                            "targets": 9,
                            "data": "kategori_itmp"
                        },
                        {
                            "width": '200px',
                            "targets": 10,
                            "data": "tgl_pengajuan"
                        },
                        {
                            "width": '100px',
                            "targets": 11,
                            "data": "status"
                        },
                        {
                            "width": '150px',
                            "targets": 12,
                            "data": "jenis_ajuan"
                        },
                        {
                            "width": '200px',
                            "targets": 13,
                            "data": "catatan"
                        },
                        {
                            "width": '200px',
                            "targets": 14,
                            "data": "created_by"
                        },
                        {
                            "width": '200px',
                            "targets": 15,
                            "data": "file"
                        },
                        @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                            {
                                "width": '200px',
                                "targets": 16,
                                "data": "prioritas"
                            },
                        @endif {
                            "width": '200px',
                            "targets": 17,
                            "data": "aksi"
                        },
                        {
                            "width": '200px',
                            "targets": 18,
                            "data": "id",
                            "visible": false
                        },
                    ],
                    initComplete: function(settings, json) {
                        tableperencanaan2.columns.adjust().draw();
                        $("#table_perencanaan2_wrapper").addClass("px-0");
                        $("#table_perencanaan2_length").addClass("text-left");
                        $("#table_perencanaan2_length label").addClass("mb-0");
                        $("#table_perencanaan2_info").addClass("text-left");
                        $("#table_perencanaan2_info").addClass("pt-0");
                        $("#table_perencanaan2_paginate ul.pagination").addClass("my-0");
                        $("#table_perencanaan2_processing").addClass("shadow-sm border border-secondary");
                        $(".scroller2").width($("#table_perencanaan2").width() + 2);

                        $(function() {
                            $(".scroll-wrapper3").scroll(function() {

                                $(".scroll-wrapper4").scrollLeft($(".scroll-wrapper3")
                            .scrollLeft());
                            });

                            $(".scroll-wrapper4").scroll(function() {
                                // console.log($(".scroll-wrapper1").scrollLeft());
                                $(".scroll-wrapper3").scrollLeft($(".scroll-wrapper4")
                            .scrollLeft());
                            });
                        })
                    }

                });
        }

        function tab(params) {
            $.ajax({
                type: 'GET',
                url: "{{ route('tab_method') }}",
                success: function(respon) {
                    if (params == '1')
                        document.getElementById('data_sedang_dikerjakan').innerHTML = respon.sedang_dikerjakan;
                    else if (params == '2')
                        document.getElementById('data_dalam_proses').innerHTML = respon.dalam_proses;
                    else if (params == '3')
                        document.getElementById('data_selesai').innerHTML = respon.selesai;


                    //
                    //
                }
            })
        }
    </script>
    @include('perencanaan.filterdatatable')
@endsection
