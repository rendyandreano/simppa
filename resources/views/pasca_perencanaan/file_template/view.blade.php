@extends('layouts.app')
@section('content')
    <style>
        .dt-buttons {
            margin-bottom: 20px;
        }

        #datatable_file_filter {
            display: none !important;
        }

        .dropzone {
            border: 2px dashed lightgray;
            border-radius: 5px;
            background: white;
        }

        #files-area {
            width: 50%;
        }

        .file-block {
            border-radius: 10px;
            background-color: rgba(144, 163, 203, 0.2);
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
                transform: rotate(90deg);
            }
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
                                <input type="hidden" name="" id="id_template" value="{{ $id }}">
                                <a href="{{ route('file-template.index') }}"
                                    class='btn btn-secondary buttons-print buttons-copy buttons-html5 mb-4'>
                                    <i class='fas fa-reply-all'></i> Kembali
                                </a>

                                <h4 class="card-title mb-4">{{ $title }}</h4>

                                <div class="row">
                                    <div class="col-sm-6"></div>
                                    <div class="col-sm-6">
                                        <a href="/file-template-view-downloadZip/{{ $id }}"
                                            class="btn btn-primary btn-sm mb-4 mx-2 btn-download-zip float-end">
                                            <i class="fas fa-download"></i> Download Zip
                                        </a>
                                        <button class="btn btn-primary btn-sm mb-4 mx-2 btn-tambah-file-template float-end">
                                            <i class="fas fa-plus"></i> Tambah File
                                        </button>
                                    </div>
                                </div>

                                <table id="datatable_file" class="table table-bordered dt-responsive  nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama File</th>
                                            <th>Upload By</th>
                                            <th>Upload At</th>
                                            <th>Aksi</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th data-type='text'></th>
                                            <th data-type='text'></th>
                                            <th data-type='date'></th>
                                            <th></th>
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

    <!-- Modal upload-->
    <div class="modal fade" id="modal-tambah-file-template" data-bs-backdrop="static" data-bs-keyboard="false"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="title-modal">Tambah File</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="upload_file" method="POST" action="javascript:void(0)" accept-charset="utf-8"
                    enctype="multipart/form-data">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="nama_detail" class="form-label">Upload File <strong><code>*</code></strong></label>
                            <p>
                                <input type="file" class="form-control" name="file[]" id="attachment" multiple />
                            </p>
                            <p id="files-area mt-2">
                                <label for="fileList" class="form-label d-block">List File : </label>
                                <span id="filesList">
                                    <span id="files-names"></span>
                                </span>
                            </p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" id="btn-simpan-file" class="btn btn-primary btn-simpan-file">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Rename --}}
    <div class="modal fade" id="modal-rename-file-template" data-bs-backdrop="static" data-bs-keyboard="false"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="title-modal">Edit File</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="edit_file" method="POST" action="javascript:void(0)" accept-charset="utf-8"
                    enctype="multipart/form-data">
                    <div class="modal-body p-4">
                        <input type="hidden" name="id_rename" id="id_rename">
                        <div class="mb-3">
                            <label for="nama_detail" class="form-label">Nama File <strong><code>*</code></strong></label>
                            <input type="text" class="form-control" name="nama_file" id="nama_file" />
                            <input type="hidden" name="ext" id="ext">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" id="btn-rename-file"
                            class="btn btn-primary btn-simpan-file">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        let token = "{{ csrf_token() }}";

        $(document).ready(function() {
            var table_file_dokumen = $('#datatable_file').DataTable({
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
                            export_excel_file_upload();
                        }
                    },
                    {
                        "extend": "pdf",
                        "text": "<span class=\"icon-file-pdf mr-1\"></span> PDF",
                        "className": "btn-sm btn btn-secondary buttons-copy buttons-html5"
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
                            table_file_dokumen.ajax.reload();
                        }
                    }
                ],
                ajax: {
                    "url": "{{ route('file-template-view.getTable') }}",
                    "type": "get",
                    "headers": {
                        "X-CSRF-TOKEN": token
                    },
                    "data": function(d) {
                        d.id_template = $('#id_template').val();
                    },
                    "complete": function() {}
                },
                columns: [{
                        "targets": 0,
                        "data": "no",
                        "width": "10px"
                    },
                    {
                        "targets": 1,
                        "data": "nama_file",
                        "width": "300px"
                    },
                    {
                        "targets": 2,
                        "data": "upload_by",
                        "width": "500px"
                    },
                    {
                        "targets": 3,
                        "data": "upload_at",
                        "width": "100px"
                    },
                    {
                        "targets": 4,
                        "data": "aksi",
                        "width": "200px",
                        "className": "text-center"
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
                        }
                    })
                },
            });

            function export_excel_file_upload() {
                let id_template = $('#id_template').val();
                $.ajax({
                    type: 'GET',
                    // set url route pasca-perencanaan.export_timeline with id
                    url: '/file_upload-export/' + id_template,
                    success: function(respon) {
                        window.location.href = "/file_upload-export/" + id_template;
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

            $(document).on("click", ".btn-tambah-file-template", function() {
                $("#input_file").val("");
                $("#modal-tambah-file-template").modal("show");
            });


            const dt = new DataTransfer(); // Permet de manipuler les fichiers de l'input file

            $("#attachment").on('change', function(e) {
                for (var i = 0; i < this.files.length; i++) {
                    let fileBloc = $('<span/>', {
                            class: 'file-block'
                        }),
                        fileName = $('<span/>', {
                            class: 'name p-2',
                            text: this.files.item(i).name
                        });
                    fileBloc.append(
                            '<span class="file-delete p-1"><span><i class="fas fa-times text-danger"></i></span></span>'
                            )
                        .append(fileName);
                    $("#filesList > #files-names").append(fileBloc);
                };
                // Ajout des fichiers dans l'objet DataTransfer
                for (let file of this.files) {
                    dt.items.add(file);
                }
                // Mise à jour des fichiers de l'input file après ajout
                this.files = dt.files;

                // EventListener pour le bouton de suppression créé
                $('span.file-delete').click(function() {
                    let name = $(this).next('span.name').text();
                    // Supprimer l'affichage du nom de fichier
                    $(this).parent().remove();
                    for (let i = 0; i < dt.items.length; i++) {
                        // Correspondance du fichier et du nom
                        if (name === dt.items[i].getAsFile().name) {
                            // Suppression du fichier dans l'objet DataTransfer
                            dt.items.remove(i);
                            continue;
                        }
                    }
                    // Mise à jour des fichiers de l'input file après suppression
                    document.getElementById('attachment').files = dt.files;
                });
            });

            $('#upload_file').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                let id_template = $('#id_template').val();
                formData.append('id_template', id_template);
                let TotalFiles = $('#attachment')[0].files.length; //Total files
                let files = $('#attachment')[0];
                for (let i = 0; i < TotalFiles; i++) {
                    formData.append('files' + i, files.files[i]);
                }
                formData.append('TotalFiles', TotalFiles);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('file-template-view.uploadFile') }}",
                    headers: {
                        "X-CSRF-TOKEN": token
                    },
                    data: formData,
                    beforeSend: function() {
                        $('#btn-simpan-file').attr('disabled', 'disabled');
                        $('#btn-simpan-file').html(
                            '<i class="fa fa-spinner fa-spin"></i> Loading...');
                    },
                    cache: false,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    timeout: 60000,
                    success: (data) => {
                        if (data.status == "success") {
                            $('#btn-simpan-file').removeAttr('disabled');
                            $('#btn-simpan-file').html('Simpan');
                            Swal.fire({
                                title: "Berhasil",
                                text: "File berhasil diupload",
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false,
                            });
                            $("#filesList > #files-names").empty();
                            $("#input_file").val("");
                            $("#modal-tambah-file-template").modal("hide");
                            table_file_dokumen.ajax.reload();
                        } else {
                            $('#btn-simpan-file').removeAttr('disabled');
                            $('#btn-simpan-file').html('Simpan');
                            Swal.fire({
                                title: "Gagal",
                                text: "File gagal diupload",
                                icon: "error",
                                timer: 2000,
                                showConfirmButton: false,
                            });
                        }
                    },
                    error: function(data) {
                        $('#btn-simpan-file').removeAttr('disabled');
                        $('#btn-simpan-file').html('Simpan');
                        Swal.fire({
                            title: "Gagal",
                            text: "File gagal diupload",
                            icon: "error",
                            timer: 2000,
                            showConfirmButton: false,
                        });
                    }
                });
            });

            $(document).on("click", ".btn-delete-file", function() {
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
                                url: '{{ route('file-template-view.deleteFile') }}', // the url where we want to POST
                                headers: {
                                    "X-CSRF-TOKEN": token
                                },
                                data: {
                                    id: $(this).data('id')
                                },
                                success: function(res) {
                                    if (res.status == "success") {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Data Berhasil dihapus!',
                                            showConfirmButton: false,
                                            timer: 1500
                                        });
                                        table_file_dokumen.ajax.reload();
                                        table_file_dokumen.columns.adjust().draw();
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
            });

            $(document).on("click", ".btn-rename", function() {
                let id = $(this).data('id');
                let nama_file = $(this).data('nama');
                console.log($(this).data('nama'));
                let ext = $(this).data('ext');
                $("#id_rename").val(id);
                $("#nama_file").val(nama_file);
                $("#ext").val(ext);
                $("#modal-rename-file-template").modal("show");
            });

            $('#edit_file').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                let id_rename = $('#id_rename').val();
                formData.append('id_rename', id_rename);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('file-template-view.renameFile') }}",
                    headers: {
                        "X-CSRF-TOKEN": token
                    },
                    data: formData,
                    beforeSend: function() {
                        $('#btn-rename-file').attr('disabled', 'disabled');
                        $('#btn-rename-file').html(
                            '<i class="fa fa-spinner fa-spin"></i> Loading...');
                    },
                    cache: false,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    timeout: 60000,
                    success: (data) => {
                        if (data.status == "success") {
                            $('#btn-rename-file').removeAttr('disabled');
                            $('#btn-rename-file').html('Simpan');
                            Swal.fire({
                                title: "Berhasil",
                                text: "File berhasil diubah",
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false,
                            });
                            $("#modal-rename-file-template").modal("hide");
                            table_file_dokumen.ajax.reload();
                        } else {
                            $('#btn-rename-file').removeAttr('disabled');
                            $('#btn-rename-file').html('Simpan');
                            Swal.fire({
                                title: "Gagal",
                                text: "File gagal diubah",
                                icon: "error",
                                timer: 2000,
                                showConfirmButton: false,
                            });
                        }
                    },
                    error: function(data) {
                        $('#btn-rename-file').removeAttr('disabled');
                        $('#btn-rename-file').html('Simpan');
                        Swal.fire({
                            title: "Gagal",
                            text: "File gagal diubah",
                            icon: "error",
                            timer: 2000,
                            showConfirmButton: false,
                        });
                    }
                });
            })
        });
    </script>
@endsection
