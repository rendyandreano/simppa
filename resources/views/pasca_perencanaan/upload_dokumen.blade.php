<style>
    .dt-buttons {
        /* float: right; */
    }

    .btn-primary {
        color: #fff;
        background-color: #34c38f;
        border-color: #34c38f
    }

    .btn-primary:hover {
        color: #fff;
        background-color: #2ca67a;
        border-color: #2a9c72
    }

    #table_upload_filter {
        display: none !important;
    }

    .dt-buttons {
        padding-bottom: 20px;
    }
</style>

<div class="tab-pane fade" id="tab_upload_dokumen" role="tabpanel">
    <h4 class="card-title"></h4>
    <form id="formFile" method="POST" action="{{ route('pasca-perencanaan.uploadFile') }}" enctype="multipart/form-data">
        <input type="hidden" id="pasca_perencanaan" name="pasca_perencanaan" value="{{ $id_pasca }}">
        <h1 class="page-header text-center"></h1>
        <div class="row">
            <div class='table-responsive'>
                <h4 class="card-title" style="margin-bottom:20px">Upload File</h4>
                <table class="table table-bordered dt-responsive nowrap w-100 t_upl" width="100%">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Jenis Dokumen</th>
                            <th scope="col">Jumlah File</th>
                            <th scope="col">Aksi</th>
                        </tr>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col" data-type="text"></th>
                            <th scope="col"></th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="title-modal">Download ZIP</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formDownload" method="POST" action="/pasca-perencanaan-download-ZIP"
                enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="pasca_perencanaan" value="{{ $id_pasca }}">
                <div class="modal-body">
                    <div class="mb-3 row">
                        <label for="inputPassword" class="col-sm-4 col-form-label">Jenis Ajuan
                            <strong><code>*</code></strong></label>
                        <div class="col-sm-8">
                            <select name="jenis_ajuan" class="form-select" id="jenis_ajuan">
                                @foreach ($template as $data)
                                    <option value="{{ $data->id }}">{{ $data->nama_template }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="btn-simpan" class="btn btn-primary btn-simpan" type="submit">Download</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        let token = "{{ csrf_token() }}";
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
                                if (res.status == 1) {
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
        });

        $('#formFile').submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "/pasca-perencanaan-upload-file",
                data: formData,
                dataType: "json",
                beforeSend: function() {
                    $('#btn_submit_file').attr('disabled', true);
                    $('#btn_submit_file').html(
                        '<i class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i> Loading...'
                    );
                },
                success: function(response) {
                    $('#btn_submit_file').attr('disabled', false);
                    $('#btn_submit_file').html('Upload');
                    if (response.status == 1) {
                        $('#formFile')[0].reset();
                        Swal.fire({
                            icon: 'success',
                            title: 'Data Berhasil disimpan!',
                            showConfirmButton: false,
                            timer: 1500
                        });
                        tableupload.ajax.reload();
                        tableupload.columns.adjust().draw();

                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Data gagal disimpan!',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
                },
                error: function(response) {
                    console.log(response);
                },
                cache: false,
                contentType: false,
                processData: false,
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

    });

    function tableupload(params) {
        var tableupload = $('#table_upload').DataTable({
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
                        export_excel_folder_file();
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
                        tableupload.ajax.reload();
                        tableupload.columns.adjust().draw();
                    }
                }
            ],
            ajax: {
                "url": "{{ route('pasca-perencanaan.uploadDokumen') }}",
                "type": "post",
                "data": function(d) {
                    d.id = $('#pasca_perencanaan').val();
                },
                "headers": {
                    "X-CSRF-TOKEN": token
                },
                "complete": function() {}
            },
            columns: [{
                    "targets": 0,
                    "data": "no",
                    "className": "text-center",
                },
                {
                    "targets": 1,
                    "data": "jenis_dokumen"
                },
                {
                    "targets": 2,
                    "data": "jumlah_file",
                    "className": "text-center",
                },
                {
                    "targets": 3,
                    "data": "aksi",
                    "className": "text-center",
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
                        $('.dataTables_scrollBody').scrollLeft($(this).scrollLeft());
                    });
                })

                $('#table_upload').DataTable().columns.adjust()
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
            }
        });

        function export_excel_folder_file() {
            var id = $('#pasca_perencanaan').val();
            $.ajax({
                type: 'GET',
                // set url route pasca-perencanaan.export_timeline with id
                url: '/pasca-perencanaan-export_folder_file/' + id,
                success: function(respon) {
                    window.location.href = "/pasca-perencanaan-export_folder_file/" + id;
                }
            })
        }
    }
</script>
