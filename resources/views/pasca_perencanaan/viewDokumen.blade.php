@extends('layouts.app')
@section('content')
    <style>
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

        #view_dokumen_filter {
            display: none !important;
        }

        .dt-buttons {
            margin-bottom: 20px;
        }
    </style>
    <div class="main-content">
        <input type="hidden" id="id_template" value="{{ $id_template }}" name="">
        <input type="hidden" id="id_pasca_perencanaan" value="{{ $id_pasca_perencanaan }}" name="">
        {!! Toastr::message() !!}
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card p-4">
                            <div class="card-body">
                                <div class='table-responsive'>
                                    {{-- <a href="{{ URL::previous() }}" class='btn btn-secondary buttons-print buttons-copy buttons-html5' style="margin-bottom: 50px"><i class='fas fa-reply-all'></i> Kembali</a> --}}
                                    <a href="{{ url()->previous() }}"
                                        class='btn btn-secondary buttons-print buttons-copy buttons-html5'><i
                                            class='fas fa-reply-all'></i> Kembali</a>
                                    <h4 class="card-title my-3">{{ $title }}</h4>
                                    {{-- <button type="button"  style="margin-bottom:10px" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#download_zip">
                                     Download Zip
                                    </button> --}}

                                    <div class="row">
                                        <div class="col-sm-6"></div>
                                        <div class="col-sm-6">
                                            <a href="/pasca-perencanaan-download-ZIP/{{ $id_gabungan }}"
                                                class="btn btn-primary btn-sm mb-4 mx-2 btn-download-zip float-end">
                                                <i class="fas fa-download"></i> Download Zip
                                            </a>
                                            @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                                                <button
                                                    class="btn btn-primary btn-sm mb-4 mx-2 btn-tambah-file-template float-end"
                                                    data-bs-toggle="modal" data-bs-target="#tambah_file">
                                                    <i class="fas fa-plus"></i> Tambah File
                                                </button>
                                            @endif
                                        </div>

                                    </div>
                                    <table class="table table-bordered dt-responsive nowrap w-100 t_per" id="view_dokumen"
                                        width="100%" id='tab_progres'>
                                        <thead>
                                            <tr>
                                                <th scope="col">No</th>
                                                <th scope="col">Original Name</th>
                                                <th scope="col">Upload at</th>
                                                <th scope="col">Upload by</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                            <tr>
                                                <th scope="col"></th>
                                                <th scope="col" data-type="text"></th>
                                                <th scope="col" data-type="date"></th>
                                                <th scope="col" data-type="text"></th>
                                                <th scope="col"></th>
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

    <div class="modal fade" id="tambah_file" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <form id="form_upload_file" method="POST" action="{{ route('pasca-perencanaan.uploadFile') }}"
            enctype="multipart/form-data">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="title-modal">Tambah File</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_detail" class="form-label">Upload File <strong><code>*</code></strong></label>
                            <p>
                                <input type="file" class="form-control" name="file[]" id="attachment" multiple
                                    accept=".csv, .xls, .xlsx, .pdf, .docx, .pptx" />
                            <p id="allowed-file-types">Allowed file types: CSV, XLS, XLSX, PDF, DOCX, PPTX</p>
                            </p>
                            <p id="files-area mt-2">
                                <label for="fileList" class="form-label d-block">List File </label>
                                <span id="filesList">
                                    <span id="files-names"></span>
                                </span>
                            </p>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" id="btn_submit_file" class="btn btn-primary">Upload</button>
                    </div>
                </div>
            </div>
        </form>
    </div>


    @include('layouts.footer')
@endsection


@section('js')
    <script>
        $(document).ready(function() {
            let token = "{{ csrf_token() }}";
            var tableupload = $('#table_upload');
            var tableview = $('#view_dokumen').DataTable({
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
                            export_excel_upload_file();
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
                            tableview.ajax.reload();
                            tableview.columns.adjust().draw();
                        }
                    }
                ],
                ajax: {
                    "url": "{{ route('pasca-perencanaan.tabelDokumen') }}",
                    "type": "post",
                    "data": function(d) {
                        d.id_template = $('#id_template').val();
                        d.id_pasca_perencanaan = $('#id_pasca_perencanaan').val();
                    },
                    "headers": {
                        "X-CSRF-TOKEN": token
                    },
                    "complete": function() {}
                },
                columns: [{
                        "targets": 0,
                        "data": "no",
                        "width": "5%"
                    },
                    {
                        "targets": 1,
                        "data": "original_name",
                        "width": "30%"
                    },
                    {
                        "targets": 2,
                        "data": "created_at",
                        "width": "20%",
                    },
                    {
                        "targets": 3,
                        "data": "updated_by",
                        "width": "20%",
                    },
                    {
                        "targets": 4,
                        "data": "aksi",
                        "width": "20%",
                        "className": "text-center"
                    },
                ],
                initComplete: function() {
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

                    $('#view_dokumen').DataTable().columns.adjust()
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
                        } else if (data_type == 'date') {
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
                }
            });


            function bindDp(element) {
                $(element).datepicker({
                    language: 'en',
                    dateformat: 'yyyy-mm-dd',
                    autoclose: true,
                    clearButton: true,
                    dateFormat: "dd/mm/yy"
                });
            }

            function export_excel_upload_file() {
                var id_template = $('#id_template').val();
                var id = $('#id_pasca_perencanaan').val();
                $.ajax({
                    type: 'GET',
                    // set url route pasca-perencanaan.export_timeline with id
                    url: '/pasca-perencanaan-export_upload_file/' + id + '/' + id_template,
                    success: function(respon) {
                        window.location.href = '/pasca-perencanaan-export_upload_file/' + id + '/' +
                            id_template;
                    }
                })
            }

            const dt = new DataTransfer(); // Permet de manipuler les fichiers de l'input file

            $("#attachment").on('change', function(e) {
                for (var i = 0; i < this.files.length; i++) {
                    let fileBloc = $('<span/>', {
                        class: 'file-block'
                    });

                    let fileName = this.files.item(i).name;
                    if (fileName.length > 40) {
                        fileName = fileName.substr(0, 37) + '...'; // Truncate file name to 17 characters
                    }

                    let fileNameElement = $('<span/>', {
                        class: 'name p-2',
                        text: fileName
                    });

                    fileBloc.append(
                        '<span class="file-delete p-1"><span><i class="fas fa-times text-danger"></i></span></span>'
                    ).append(fileNameElement);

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

            $('#form_upload_file').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                let id_template = $('#id_template').val();
                formData.append('id_template', id_template);
                let pasca_perencanaan = $('#id_pasca_perencanaan').val();
                formData.append('id_pasca_perencanaan', pasca_perencanaan);
                let TotalFiles = $('#attachment')[0].files.length; //Total files
                let files = $('#attachment')[0];
                for (let i = 0; i < TotalFiles; i++) {
                    formData.append('files' + i, files.files[i]);
                }
                formData.append('TotalFiles', TotalFiles);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('pasca-perencanaan.uploadFile') }}",
                    headers: {
                        "X-CSRF-TOKEN": token
                    },
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    beforeSend: function() {
                        $('#btn_submit_file').attr('disabled', 'disabled');
                        $('#btn_submit_file').html(
                            '<i class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i> Loading...'
                            );
                    },
                    success: (data) => {
                        if (data.status == "success") {
                            $('#btn_submit_file').removeAttr('disabled');
                            $('#btn_submit_file').html('Simpan');
                            Swal.fire({
                                title: "Berhasil",
                                text: "File berhasil diupload",
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false,
                            });
                            $("#filesList > #files-names").empty();
                            $("#input_file").val("");
                            $("#tambah_file").modal("hide");
                            tableview.ajax.reload();
                        } else {
                            $('#btn_submit_file').removeAttr('disabled');
                            $('#btn_submit_file').html('Simpan');
                            Swal.fire({
                                title: "Gagal",
                                text: data.message,
                                icon: "error",
                                timer: 2000,
                                showConfirmButton: false,
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#btn_submit_file').removeAttr('disabled');
                        $('#btn_submit_file').html('Simpan');
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            // Validation error
                            var errorMessage = Object.values(xhr.responseJSON.errors).join(
                                '<br>');
                            Swal.fire('Validation Error', errorMessage, 'error');
                        } else {
                            // Other errors
                            Swal.fire('Error', 'File upload failed', 'error');
                        }
                    }
                });
            });

            $(document).on('click', '.btn-delete-file', function() {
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
                            // alert('ok');
                            $.ajax({
                                type: 'POST', // define the type of HTTP verb we want to use (POST for our form)
                                url: '/pasca-perencanaan/hapus/', // the url where we want to POST
                                headers: {
                                    "X-CSRF-TOKEN": token
                                },
                                data: {
                                    id: $(this).data('id')
                                },
                                success: function(res) {
                                    console.log(res);
                                    if (res.status == 1) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Data Berhasil dihapus!',
                                            showConfirmButton: false,
                                            timer: 1500
                                        });
                                        tableview.ajax.reload();
                                        tableview.columns.adjust().draw();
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

            $('#formDownload').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    type: "POST",
                    url: "/pasca-perencanaan-download-ZIP",
                    headers: {
                        "X-CSRF-TOKEN": token
                    },
                    data: formData,
                    contentType: false,
                    processData: false,
                });
            });

            $(document).on('click', '.btn-tambah-file-template', function(e) {
                e.preventDefault();
                $('#attachment').val('');
                $("#filesList > #files-names").empty();
                $("#input_file").val("");
                $('#tambah_file').modal('show');
            });

            $('#tambah_file').on('hidden.bs.modal', function(e) {
                $("#filesList > #files-names").empty();
                $("#input_file").val("");
                $('#attachment').val('');
                // reset form
                $('#form_upload_file').trigger("reset");
                // reset dt file transfer
                dt.items.clear();
                dt.files.clear();
            });
        });
    </script>
@endsection
