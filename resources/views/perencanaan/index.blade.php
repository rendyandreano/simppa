@extends('layouts.app')
@section('content')
    <style>
        .dt-buttons {
            /* float: right; */
        }
    </style>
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
                            <div class="mb-3">
                                @if (roleWhatNew(auth()->user()->roles_id) == 'user')
                                    @if (cek_vp(auth()->user()->grade) == 'USER')
                                        <button id="btn-create-aplikasi"
                                            class="btn btn-sm btn-primary text-uppercase btn-buat">Buat Perencanaan
                                            Aplikasi</button>
                                    @endif
                                @endif
                            </div>
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item waves-effect waves-light" id="sedang_dikerjakan" onClick="tab_value(1)">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#tap_sedang_dikerjakan"
                                        role="tab">
                                        <span class="d-block d-sm-none"><i class="fas fa-home"></i> <span
                                                class="badge bg-danger rounded-pill">8</span></span>
                                        <span class="d-none d-sm-block">SEDANG DIKERJAAN <span
                                                class="badge bg-danger rounded-pill">{{ countPerencanaan('1') }}</span></span>
                                    </a>
                                </li>
                                <li class="nav-item waves-effect waves-light" id="on_progres" onClick="tab_value(2)">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab_on_progres" role="tab">
                                        <span class="d-block d-sm-none"><i class="far fa-user"></i> <span
                                                class="badge bg-danger rounded-pill"></span></span>
                                        <span class="d-none d-sm-block">DALAM PROSES <span
                                                class="badge bg-danger rounded-pill">{{ countPerencanaan('2') }}</span></span>
                                    </a>
                                </li>
                                <li class="nav-item waves-effect waves-light" id="closed" onClick="tab_value(3)">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tap_closed" role="tab">
                                        <span class="d-block d-sm-none"><i class="far fa-user"></i> <span
                                                class="badge bg-danger rounded-pill">0</span></span>
                                        <span class="d-none d-sm-block">SELESAI </span>
                                    </a>
                                </li>
                            </ul>

                            {{-- tab panel  --}}
                            <div class="tab-content p-3 text-muted">
                                {{-- tap_sedang_dikerjakan --}}
                                <div class="tab-pane fade show active" id="tap_sedang_dikerjakan" role="tabpanel">
                                    <h4 class="card-title">List yang Harus Dikerjakan </h4>
                                    <div class='table-responsive'>
                                        <table class="table table-bordered dt-responsive nowrap w-100 "
                                            id='table_perencanaan' width="100%">
                                            <thead>
                                                <tr>
                                                    <th class="filterhead">No</th>
                                                    <th data-type='text' data-name='nomor' class="filterhead">Nomor</th>
                                                    <th data-type='text' data-name='nama' class="filterhead">Nama Aplikasi
                                                    </th>
                                                    <th data-type='text' data-name='periode' class="filterhead">Periode</th>
                                                    <th data-type='text' data-name='pemohon' class="filterhead">Nama Pemohon
                                                    </th>
                                                    <th data-type='text' data-name='unit' class="filterhead">Unit kerja</th>
                                                    <th class="filterhead">Tgl Pengajuan</th>
                                                    <th class="filterhead">Status</th>
                                                    <th class="filterhead">Catatan</th>
                                                    <th class="filterhead">Aksi</th>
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
                                        <table class="table table-bordered dt-responsive nowrap w-100 t_per2 "
                                            width="100%">
                                            <thead>
                                                <tr>
                                                    <th scope="col">No</th>
                                                    <th scope="col">Nomor</th>
                                                    <th scope="col">Nama Aplikasi</th>
                                                    <th scope="col">Periode</th>
                                                    <th scope="col">Nama Pemohon</th>
                                                    <th scope="col">Unit kerja</th>
                                                    <th scope="col">Tgl Pengajuan</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Catatan</th>
                                                    <th scope="col">Aksi</th>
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
                                        <table class="table table-bordered dt-responsive nowrap w-100 t_per3 "
                                            width="100%">
                                            <thead>
                                                <tr>
                                                    <th scope="col">No</th>
                                                    <th scope="col">Nomor</th>
                                                    <th scope="col">Nama Aplikasi</th>
                                                    <th scope="col">Nama Pemohon</th>
                                                    <th scope="col">Periode</th>
                                                    <th scope="col">Unit kerja</th>
                                                    <th scope="col">Tgl Pengajuan</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Catatan</th>
                                                    <th scope="col">Aksi</th>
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
@endsection


@section('js')
    <script>
        var tableperencanaan = null;
        var tableperencanaan2 = null;
        var tableperencanaan3 = null;
        let token = "{{ csrf_token() }}";
        var state_upl = false;
        var count_lampiran_field = 1
        var kode_tab = $('#kode_tab').val();
        let array_data = [];

        $(document).on('click', '.btn-buat', function(params) {
            $("form.form-input")[0].reset();
            $('#modal-title-tambah').html('Tambah Perencanaan Pembuatan Aplikasi');
            $('#modal-tambah').modal('show');
        });
        $(document).on('click', '.btn-kirim', function(params) {
            $('#modallabel-approval').html('Ajukan Persetujuan');
            $("form.form-approval")[0].reset();
            var id = $(this).data('id');
            var status = $(this).data('status');
            var nomor = $(this).data('nomor');

            $('.form-approval #id_tolak').val('');
            $('.form-approval #disabled_nomor').val(nomor);
            $('.form-approval #id').val(id);
            $('.form-approval #status').val(status);
            $('#btn-kirim-approval').html('KIRIM');
            $('#btn-kirim-approval').prop('disabled', false);
            $('#modal-approval').modal('show');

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
        $(document).ready(function() {

            // Setup - add a text input to each footer cell
            $("#table_perencanaan thead tr").clone(true).appendTo("#table_perencanaan thead");


            // tableperencanaan.columns.adjust().responsive().recalc();

            $("#table_perencanaan thead tr:eq(1) th").each(function(i, datas) {
                // console.log(i);
                let data_type = $(datas).data('type');
                if (data_type == "text") {
                    var placeholder = $(this).text();
                    $(this).html('<input type="text" class="form-control"/>');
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
                    $(this).html('<input type="text" class="form-control"/>');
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
                    var placeholder = $(this).text();
                    $(this).html(
                        '<div class="form-inline justify-content-center"><input type="text" class="form-control datepicker-here datatable-input" data-column="' +
                        i + '"/></div>');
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
                        "language": 'en',
                        "dateFormat": 'yyyy-mm-dd',
                        "autoClose": true,
                        "clearButton": true,
                        "onSelect": function(formattedDate, date, inst) {
                            if (tableData instanceof $.fn.dataTable.Api) {
                                if (tableData.column(i).search() !== formattedDate) {
                                    tableData.column(i).search(formattedDate).draw();
                                }
                            }
                        }
                    });
                } else {
                    // $(this).css({"display":"none"});
                    // show_hide_column();
                    $(this).html('');
                    // $(this).attr("disabled",true);
                }
            })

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

        function tab_value(params) {
            $('#kode_tab').val(params);
            if (params == 1) {
                // var session = "{{ Session::put('tab1', 1) }}";
                // $(".t_per2").removeAttr("id");
                // $(".t_per3").removeAttr("id");
                tableperencanaan.ajax.reload();
                tableperencanaan.columns.adjust().draw();
            } else if (params == 2) {
                // var session = "{{ Session::put('tab2', 2) }}";
                // console.log(session);
                $(document).ready(function() {
                    if ($('#table_perencanaan2').length) {
                        tableperencanaan2.ajax.reload();
                        tableperencanaan2.columns.adjust().draw();
                    } else {
                        $('.t_per2').attr('id', 'table_perencanaan2');
                        table_perencanaan2();
                    }

                })
            } else if (params == 3) {
                $(document).ready(function() {
                    if ($('#table_perencanaan3').length) {
                        tableperencanaan3.ajax.reload();
                        tableperencanaan3.columns.adjust().draw();
                    } else {
                        $('.t_per3').attr('id', 'table_perencanaan3');
                        table_perencanaan3();
                    }

                })

            }
            // tableperencanaan.columns.adjust().draw();
        }
        $(document).on('click', '.btn-edit', function(params) {
            var id = $(this).data('id');
            var nomor = $(this).data('nomor');
            var uraian_permintaan = $(this).data('uraian_permintaan');
            var latar_belakang = $(this).data('latar_belakang');
            var manfaat = $(this).data('manfaat');
            var tgl_pengajuan = $(this).data('tgl_pengajuan');
            var no_ext = $(this).data('no_ext');
            var nama_aplikasi = $(this).data('nama_aplikasi');
            var type_aplikasi = $(this).data('type_aplikasi');

            $('.form-input-edit #id_perencanaan').val(id);
            $('.form-input-edit #inputNomor').val(nomor);
            $('.form-input-edit #inputNomorext').val(no_ext);
            $('.form-input-edit #inputNama').val(nama_aplikasi);
            $('.form-input-edit #jenis_aplikasi').val(type_aplikasi).trigger('change');
            $('.form-input-edit #uraian_permintaan').val(uraian_permintaan);
            $('.form-input-edit #latar_belakang').val(latar_belakang);
            $('.form-input-edit #manfaat').val(manfaat);
            $('.form-input-edit #tgl_pengajuan').val(tgl_pengajuan);
            $('#modal-edit').modal('show');
        });

        tableperencanaan = $('#table_perencanaan').DataTable({
            orderCellsTop: true,
            pageLength: 10,
            ordering: false,
            responsive: true,
            searching: true,
            processing: true,
            serverSide: true,
            dom: "Bfrtip",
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
                    d.id = 1;
                },
                "headers": {
                    "X-CSRF-TOKEN": token
                },
                "complete": function() {}
            },
            columns: [{
                    "targets": 0,
                    "data": "no"
                },
                {
                    "targets": 1,
                    "data": "nomor"
                },
                {
                    "targets": 2,
                    "data": "nama"
                },
                {
                    "targets": 3,
                    "data": "periode"
                },
                {
                    "targets": 4,
                    "data": "pemohon"
                },
                {
                    "targets": 5,
                    "data": "unit_kerja"
                },
                {
                    "targets": 6,
                    "data": "tgl_pengajuan"
                },
                {
                    "targets": 7,
                    "data": "status"
                },
                {
                    "targets": 8,
                    "data": "catatan"
                },
                {
                    "targets": 9,
                    "data": "aksi"
                },
            ],
            initComplete: function() {
                // show_hide_column();
            }



        });

        tableperencanaan.on('responsive-resize', function(e, datatable, columns) {
            var data = $("#table_perencanaan thead tr:eq(1) th");
            // console.log(e);
            // console.log(datatable);
            for (a = 0; a < data.length; a++) {
                // console.log(columns[a]);
                if (columns[a] == false) {
                    $(data[a]).prop('hidden', true);
                } else {
                    $(data[a]).prop('hidden', false);
                }


            }
            // console.log();
        });

        const deletefunction = (ini) => {
            let elem = $(ini);
            let id = elem.data('id');
            console.log(id);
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
            tableperencanaan3 = $('#table_perencanaan3').DataTable({
                pageLength: 10,
                orderCellsTop: true,
                searching: false,
                processing: true,
                serverSide: true,
                dom: "Bfrtip",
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
                    "complete": function() {}
                },
                columns: [{
                        "targets": 0,
                        "data": "no"
                    },
                    {
                        "targets": 1,
                        "data": "nomor"
                    },
                    {
                        "targets": 2,
                        "data": "nama"
                    },
                    {
                        "targets": 3,
                        "data": "nama"
                    },
                    {
                        "targets": 4,
                        "data": "pemohon"
                    },
                    {
                        "targets": 5,
                        "data": "unit_kerja"
                    },
                    {
                        "targets": 6,
                        "data": "tgl_pengajuan"
                    },
                    {
                        "targets": 7,
                        "data": "status"
                    },
                    {
                        "targets": 8,
                        "data": "catatan"
                    },
                    {
                        "targets": 9,
                        "data": "aksi"
                    },
                ],
            });
        }

        function table_perencanaan2(params) {
            tableperencanaan2 = $('#table_perencanaan2').DataTable({
                pageLength: 10,
                orderCellsTop: true,
                searching: false,
                processing: true,
                serverSide: true,
                dom: "Bfrtip",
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
                    "complete": function() {}
                },
                columns: [{
                        "targets": 0,
                        "data": "no"
                    },
                    {
                        "targets": 1,
                        "data": "nomor"
                    },
                    {
                        "targets": 2,
                        "data": "nama"
                    },
                    {
                        "targets": 3,
                        "data": "nama"
                    },
                    {
                        "targets": 4,
                        "data": "pemohon"
                    },
                    {
                        "targets": 5,
                        "data": "unit_kerja"
                    },
                    {
                        "targets": 6,
                        "data": "tgl_pengajuan"
                    },
                    {
                        "targets": 7,
                        "data": "status"
                    },
                    {
                        "targets": 8,
                        "data": "catatan"
                    },
                    {
                        "targets": 9,
                        "data": "aksi"
                    },
                ],
            });
        }
    </script>
@endsection
