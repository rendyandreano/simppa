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

        table.dataTable {
            clear: both;
            margin-top: 0px !important;
            margin-bottom: 0px !important;
            max-width: none !important;
            border-collapse: separate !important;
            width: 3000px !important;
        }

        table.dataTable>thead>tr>th {
            text-align: center;
        }

        .dtfh-floatingparenthead {
            top: 70px !important;
            overflow-x: auto !important;
            display: block !important;
            height: max-content !important;
        }
    </style>
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/fixedheader/3.2.4/css/fixedHeader.bootstrap4.min.css">
    <div class="main-content">
        {!! Toastr::message() !!}
        <div class="page-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Filter</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <div>
                                        <label class="form-label">Nomor</label>
                                        <input class="form-control" value="" name="nomor" id="nomor"
                                            type="text" placeholder="nomor">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div>
                                        <label class="form-label">Periode</label>
                                        <select name="periode" id="periode" class="form-select">
                                            <option value="0">Semua</option>
                                            @foreach ($periode as $val)
                                                <option value="{{ $val->id }}">{{ $val->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div>
                                        <label class="form-label">Jenis Aplikasi</label>
                                        <select name="jenis" id="jenis" class="form-select">
                                            <option value="0">Semua</option>
                                            @foreach (typeaplikasi() as $key => $val)
                                                <option value="{{ $key }}">{{ $val }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-4">
                                    <div>
                                        <label class="form-label">Status</label>
                                        <select name="status_id" id="status_id" class="form-select">
                                            <option value="0">Semua</option>
                                            @foreach (arr_status_perencanaan('', true) as $key => $val)
                                                <option value="{{ $key }}">{{ $val }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div>
                                        <label class="form-label">Jenis Ajuan</label>
                                        <select name="ajuan" id="ajuan" class="form-select">
                                            <option value="0">Semua</option>
                                            @foreach (jenisajuan('') as $key => $v2)
                                                <option value="{{ $key }}">{{ $v2 }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div>
                                        <label class="form-label">Prioritas</label>
                                        <select name="prioritas" id="prioritas" class="form-select">
                                            <option value="0">Semua</option>
                                            @foreach (prioritas_array('') as $key => $v2)
                                                <option value="{{ $key }}">{{ $v2 }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="btn-submit" class="btn btn-primary waves-effect waves-light mt-4"
                                style="float: right;">
                                <i class="bx bx-search-alt font-size-16 align-middle me-2"></i> Filter
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">List Data</h4>
                            <div class='table-responsive'>
                                <table class="table table-bordered table-striped " id='table_perencanaan'>
                                    <thead>
                                        <tr>
                                            <th>Aksi</th>
                                            <th>No</th>
                                            <th>Nomor</th>
                                            <th>Nama Aplikasi</th>
                                            <th>Status</th>
                                            <th>Periode</th>
                                            <th>Nama PIC</th>
                                            <th>Departemen</th>
                                            <th>kompartemen</th>
                                            <th>Jenis Aplikasi</th>
                                            <th>Kategori ITMP</th>
                                            <th>Tgl Pengajuan</th>
                                            <th>Jenis Ajuan</th>
                                            <th>Catatan</th>
                                            <th>User Entry </th>
                                            <th>File Ba </th>
                                            <th>Prioritas </th>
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
@endsection


@section('js')
    <script>
        let table_perencanaan = '';
        let token = "{{ csrf_token() }}";
        let btn_submit = document.getElementById("btn-submit");
        var periode, status, jenis, nomor, ajuan, prioritas = '';
        $(document).ready(function() {
            $(document).on('focus', ':input', function() {
                $(this).attr('autocomplete', 'off');
            });
            btn_submit.addEventListener("click", function(e) {
                e.preventDefault();
                periode = $('#periode').val();
                status = $('#status_id').val();
                jenis = $('#jenis').val();
                nomor = $('#nomor').val();
                ajuan = $('#ajuan').val();
                prioritas = $('#prioritas').val();
                $('#periode').val(periode);
                $('#status_id').val(status);
                $('#jenis').val(jenis);
                $('#nomor').val(nomor);
                $('#ajuan').val(ajuan);
                $('#prioritas').val(prioritas);
                // console.log(status);
                table_perencanaan.ajax.reload();
                table_perencanaan.columns.adjust().draw();
            });
            $(document).on("change", "#periode", function(e) {
                periode = $(this).val();
            });
            $(document).on("change", "#status_id", function(e) {
                status = $(this).val();
            });
            $(document).on("change", "#jenis", function(e) {
                jenis = $(this).val();
            });
            $(document).on("change", "#ajuan", function(e) {
                ajuan = $(this).val();
            });
            $(document).on("change", "#prioritas", function(e) {
                prioritas = $(this).val();
            });

            table_perencanaan = $('#table_perencanaan').DataTable({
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
                            table_perencanaan.ajax.reload();
                            table_perencanaan.columns.adjust().draw();
                        }
                    }
                ],
                ajax: {
                    "url": "{{ route('informasi.gettable') }}",
                    "type": "post",
                    "data": function(d) {
                        d.periode = $('#periode').val();
                        d.status = $('#status_id').val();
                        d.jenis = $('#jenis').val();
                        d.nomor = $('#nomor').val();
                        d.ajuan = $('#ajuan').val();
                        d.prioritas = $('#prioritas').val();
                    },
                    "headers": {
                        "X-CSRF-TOKEN": token
                    },

                },
                columns: [{
                        "width": '50px',
                        "targets": 0,
                        "data": "aksi"
                    },
                    {
                        "width": '50px',
                        "targets": 1,
                        "data": "no"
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
                        "data": "status"
                    },
                    {
                        "width": '100px',
                        "targets": 5,
                        "data": "periode"
                    },
                    {
                        "width": '200px',
                        "targets": 6,
                        "data": "pemohon"
                    },
                    {
                        "width": '200px',
                        "targets": 7,
                        "data": "unit_kerja"
                    },
                    {
                        "width": '200px',
                        "targets": 8,
                        "data": "kompartemen"
                    },
                    {
                        "width": '150px',
                        "targets": 9,
                        "data": "jenis_aplikasi"
                    },
                    {
                        "width": '200px',
                        "targets": 10,
                        "data": "kategori_itmp"
                    },
                    {
                        "width": '200px',
                        "targets": 11,
                        "data": "tgl_pengajuan"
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
                    {
                        "width": '200px',
                        "targets": 16,
                        "data": "prioritas"
                    },


                ],
                initComplete: function(settings, json) {
                    table_perencanaan.columns.adjust().draw();
                    $("#table_perencanaan_wrapper").addClass("px-0");
                    $("#table_perencanaan_length").addClass("text-left");
                    $("#table_perencanaan_length label").addClass("mb-0");
                    $("#table_perencanaan_info").addClass("text-left");
                    $("#table_perencanaan_info").addClass("pt-0");
                    $("#table_perencanaan_paginate ul.pagination").addClass("my-0");
                    $("#table_perencanaan_processing").addClass("shadow-sm border border-secondary");
                    $(".scroller").width($("#table_perencanaan").width() + 2);
                    $(document).on('scroll', function() {
                        $('.dtfh-floatingparenthead').on('scroll', function() {
                            // console.log('data')
                            $('.dataTables_scrollBody').scrollLeft($(this)
                        .scrollLeft());
                        });
                    })
                    $(function() {
                        $(".scroll-wrapper1").scroll(function() {
                            $('.dataTables_scrollBody').scrollLeft($(this)
                        .scrollLeft());
                            // $(".scroll-wrapper2").scrollLeft($(".scroll-wrapper1").scrollLeft());
                        });

                        $(".scroll-wrapper2").scroll(function() {
                            $('.dataTables_scrollBody').scrollLeft($(this)
                        .scrollLeft());
                            // $(".scroll-wrapper1").scrollLeft($(".scroll-wrapper2").scrollLeft());
                        });
                    });
                },

            });
        });
        // function handleFixedHeader() {
        // if ($("table.table.table_perencanaan.no-footer.fixedHeader-floating").length > 0) {
        // 	let jQthat = $("table.table.table_perencanaan.no-footer.fixedHeader-floating");

        // 	if (!jQthat.hasClass("wrapper-added")) {
        // 		jQthat.addClass("wrapper-added");
        // 		jQthat.css("display", "block");
        // 		jQthat.css("overflow-x", "scroll");
        // 		jQthat.css("left", $(".scroll-wrapper2").offset().left);

        // 		if (jQthat.length > 0) {
        // 			jQthat[0].style.removeProperty("min-width");
        // 			jQthat[0].style.removeProperty("width");
        // 		}

        // 		if (!jQthat.hasClass("init-scroll-added")) {
        // 			jQthat.addClass("init-scroll-added");
        // 			jQthat.width($(".scroll-wrapper2").width() - 2);
        // 			jQthat.find("thead").width($("#table_perencanaan").width() + 3);
        // 			jQthat.scrollLeft($(".scroll-wrapper2").scrollLeft());
        // 		}

        // 		var isUserScroll = false;

        // 		jQthat.mousedown(function (e) {
        // 			isUserScroll = true;
        // 		}).mouseup(function (e) {
        // 			isUserScroll = false;
        // 		}).mouseout(function (e) {
        // 			isUserScroll = false;
        // 		});

        // 		jQthat.scroll(function() {
        // 			$(".scroll-wrapper2").scrollLeft(jQthat.scrollLeft());
        // 			$(".scroll-wrapper1").scrollLeft(jQthat.scrollLeft());
        // 		});

        // 		$(".scroll-wrapper2").scroll(function () {
        // 			if (!isUserScroll) {
        // 				jQthat.scrollLeft($(".scroll-wrapper2").scrollLeft());
        // 			}
        // 		});

        // 		$("#table_perencanaan thead tr").find("th:first-child").removeClass("sticky-left");
        // 	}
        // } else {
        // 	$("#table_perencanaan thead tr").find("th:first-child").addClass("sticky-left");
        // }
        // }
    </script>
@endsection
