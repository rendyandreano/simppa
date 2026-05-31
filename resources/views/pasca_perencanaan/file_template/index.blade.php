@extends('layouts.app')
@section('content')
    @yield('css')
    <style>
        #datatable_file_template>tbody>tr {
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

        #datatable_file_template_filter {
            display: none !important;
        }

        .dropzone {
            border: 2px dashed lightgray;
            border-radius: 5px;
            background: white;
        }

        .dtfh-floatingparenthead {
            top: 70px !important;
            overflow-x: auto !important;
            display: block !important;
            height: max-content !important;
            background-color: white !important;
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
                                <h4 class="card-title mb-4">{{ $title }}</h4>

                                <button class="btn btn-primary btn-sm mb-4 btn-tambah-template" style="margin-left: 90%">
                                    TAMBAH TEMPLATE
                                </button>
                                <div class='table-responsive' id="test">
                                    <table class="table table-bordered table-striped test" id="datatable_file_template"
                                        style="width: 3030px">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th data-type='text'>Jenis Dokumen</th>
                                                <th data-type='text'>Deskripsi</th>
                                                <th class="filterhead">Jumlah File</th>
                                                <th class="filterhead">Aksi</th>
                                            </tr>
                                            <tr>
                                                <th></th>
                                                <th data-type='text'></th>
                                                <th data-type='text'></th>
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

    <!-- Modal Tambah -->
    <div class="modal fade" id="modal-tambah-template" data-bs-backdrop="static" data-bs-keyboard="false"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="title-modal">Tambah Template</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="nama_template" class="form-label">Nama Template <strong><code>*</code></strong></label>
                        <input type="text" class="form-control" id="tambah_nama_template" name="nama_template"
                            placeholder="Nama Template" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label for="nama_detail" class="form-label">Deskripsi<strong><code>*</code></strong></label>
                        <textarea name="deskripsi" id="tambah_deskripsi" cols="30" rows="10" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="btn-simpan-template" class="btn btn-primary btn-simpan">simpan</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-edit-template" data-bs-backdrop="static" data-bs-keyboard="false"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="title-modal-edit">Edit Template</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" id="id_template" value="">
                    <div class="mb-3">
                        <label for="nama_template" class="form-label">Nama Template <strong><code>*</code></strong></label>
                        <input type="text" class="form-control" id="edit_nama_template" name="nama_template"
                            placeholder="Nama Template" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label for="nama_detail" class="form-label">Deskripsi<strong><code>*</code></strong></label>
                        <textarea name="deskripsi" id="edit_deskripsi" cols="30" rows="10" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="btn-edit-tambah-template"
                        class="btn btn-primary btn-simpan">Simpan</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        let token = "{{ csrf_token() }}";

        $(document).ready(function() {

            var table_file_upload = $('#datatable_file_template').DataTable({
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
                        action: function(e, dt, node, config) {
                            export_excel_file_template();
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
                            table_file_upload.ajax.reload();
                            table_file_upload.columns.adjust().draw();
                        }
                    }
                ],
                ajax: {
                    "url": "{{ route('file-template.getTable') }}",
                    "type": "get",
                    "headers": {
                        "X-CSRF-TOKEN": token
                    },
                    "complete": function() {
                        $('.dtfh-floatingparenthead').on('scroll', function() {
                            //    console.log('ssss');
                            $('.dataTables_scrollBody').scrollLeft($(this).scrollLeft());
                        });
                    }
                },
                columns: [{
                        "targets": 0,
                        "data": "no",
                        "width": "50px",
                        className: "text-center"
                    },
                    {
                        "targets": 1,
                        "data": "jenis_dokumen",
                        "width": "200px"
                    },
                    {
                        "targets": 2,
                        "data": "template_desc",
                        "width": "400px"
                    },
                    {
                        "targets": 3,
                        "data": "jumlah_file",
                        "width": "100px",
                        className: "text-center"
                    },
                    {
                        "targets": 4,
                        "data": "aksi",
                        "width": "100px",
                        className: "text-center"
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

                    $('#datatable_file_template').DataTable().columns.adjust()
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

            function export_excel_file_template() {
                $.ajax({
                    type: 'GET',
                    // set url route pasca-perencanaan.export_timeline with id
                    url: '/file_template-export',
                    success: function(respon) {
                        window.location.href = "/file_template-export";
                    }
                })
            }

            $(document).on("click", ".btn-tambah-file-template", function() {
                $("#nama_detail").val($(this).data('id')).trigger("change");
                $("#nama_detail").prop("disabled", true);
                $("#title-modal").html("Upload File");
                $("#modal-file-template").modal("show");
            });

            $(document).on("click", ".btn-tambah-template", function() {
                $("#title-modal").html("Tambah Template");
                $("#modal-tambah-template").modal("show");
            });

            $(document).on("click", "#btn-simpan-template", function() {
                let nama_template = $("#tambah_nama_template").val();
                let deskripsi = $("#tambah_deskripsi").val();
                if (nama_template == "" || deskripsi == "") {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Nama Template dan Deskripsi tidak boleh kosong!',
                    });
                    $('#tambah_nama_template').attr('autocomplete', 'off');
                } else {
                    $.ajax({
                        url: "{{ route('file-template.store') }}",
                        type: "POST",
                        data: {
                            nama_template: nama_template,
                            deskripsi: deskripsi,
                        },
                        headers: {
                            "X-CSRF-TOKEN": token
                        },
                        beforeSend: function() {
                            $("#btn-simpan-template").html(
                                "<i class='fa fa-spinner fa-spin'></i> Loading");
                            $("#btn-simpan-template").prop("disabled", true);
                        },
                        success: function(data) {
                            if (data.status == "success") {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: 'Data berhasil disimpan!',
                                });
                                $("#btn-simpan-template").html("Simpan");
                                $("#btn-simpan-template").prop("disabled", false);
                                $("#tambah_nama_template").val("");
                                $("#tambah_deskripsi").val("");
                                $("#modal-tambah-template").modal("hide");
                                table_file_upload.ajax.reload();
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: 'Data gagal disimpan!',
                                });
                                $("#btn-simpan-template").html("Simpan");
                                $("#btn-simpan-template").prop("disabled", false);
                            }
                        }
                    });
                }
            });


            //edit template
            $(document).on("click", ".btn-edit-template", function() {
                $("#title-modal").html("Edit Template");
                let id = $(this).data("id");
                $.ajax({
                    url: "{{ route('file-template.show') }}",
                    type: "POST",
                    data: {
                        id: id,
                    },
                    DataType: "JSON",
                    headers: {
                        "X-CSRF-TOKEN": token
                    },
                    success: function(data) {
                        if (data.status == "success") {
                            $("#id_template").val(data.data.id);
                            $("#edit_nama_template").val(data.data.nama_template);
                            $("#edit_deskripsi").val(data.data.template_desc);
                            $("#modal-edit-template").modal("show");
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Data gagal diambil!',
                            });
                        }
                    }
                })
            });

            $(document).on("click", "#btn-edit-tambah-template", function() {
                let id = $("#id_template").val();
                let nama_template = $("#edit_nama_template").val();
                let deskripsi = $("#edit_deskripsi").val();
                if (nama_template == "" || deskripsi == "") {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Nama Template dan Deskripsi tidak boleh kosong!',
                    });
                } else {
                    $.ajax({
                        url: "{{ route('file-template.update') }}",
                        type: "POST",
                        data: {
                            id: id,
                            nama_template: nama_template,
                            deskripsi: deskripsi,
                        },
                        headers: {
                            "X-CSRF-TOKEN": token
                        },
                        beforeSend: function() {
                            $("#btn-edit-tambah-template").html(
                                "<i class='fa fa-spinner fa-spin'></i> Loading");
                            $("#btn-edit-tambah-template").prop("disabled", true);
                        },
                        success: function(data) {
                            if (data.status == "success") {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: 'Data berhasil disimpan!',
                                });
                                $("#btn-edit-tambah-template").html("Simpan");
                                $("#btn-edit-tambah-template").prop("disabled", false);
                                $("#modal-edit-template").modal("hide");
                                table_file_upload.ajax.reload();
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: 'Data gagal disimpan!',
                                });
                                $("#btn-edit-tambah-template").html("Simpan");
                                $("#btn-edit-tambah-template").prop("disabled", false);
                            }
                        }
                    });
                }
            })

            $(document).on("click", ".btn-hapus-template", function() {
                let id = $(this).data("id");
                Swal.fire({
                        title: 'Are you sure?',
                        text: "",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                    })

                    .then(isConfirm => {
                        if (isConfirm.isConfirmed) {
                            $.ajax({
                                type: 'POST', // define the type of HTTP verb we want to use (POST for our form)
                                url: "{{ route('file-template.delete') }}", // the url where we want to POST
                                headers: {
                                    "X-CSRF-TOKEN": token
                                },
                                data: {
                                    id: id
                                },
                                success: function(res) {
                                    if (res.status == 'success') {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Data Berhasil dihapus!',
                                            showConfirmButton: false,
                                            timer: 1500
                                        });
                                        tableupload.ajax.reload();
                                        tableupload.columns.adjust().draw();
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Data gagal dihapus!',
                                            showConfirmButton: false,
                                            timer: 1500
                                        });
                                    }
                                }
                            })
                        }
                    });
            })
        });
    </script>
@endsection
