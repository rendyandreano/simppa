@extends("layouts.app")
@section("content")
<style>
    .dt-buttons{
        /* float: right; */
    }

    .dropzone{
        border: 2px dashed lightgray;
        border-radius: 5px;
        background: white;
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

                            <table id="datatable_file_template" class="table table-bordered dt-responsive  nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Jenis Dokumen</th>
                                        <th>Deskripsi</th>
                                        <th>Jumlah File</th>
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

<!-- Modal -->
<div class="modal fade" id="modal-file-template" data-bs-backdrop="static" data-bs-keyboard="false"  aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="title-modal">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label for="nama_detail" class="form-label">Nama Template <strong><code>*</code></strong></label>
                    <select name="nama_detail" id="nama_detail" class="form-control disabled">
                        @foreach ($template as $data)
                        <option value="{{ $data->id }}">{{ $data->nama_template }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="nama_detail" class="form-label">Nama Template <strong><code>*</code></strong></label>
                    <form action="#" class="dropzone">
                        <div class="fallback">
                            <input name="file" type="file" multiple="multiple">
                        </div>
                        <div class="dz-message needsclick">
                            <div class="mb-3">
                                <i class="display-4 text-muted bx bxs-cloud-upload"></i>
                            </div>
                            
                            <h4>Drop files here or click to upload.</h4>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="btn-simpan" class="btn btn-primary btn-simpan">simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modal-tambah-template" data-bs-backdrop="static" data-bs-keyboard="false"  aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="title-modal">Tambah Template</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label for="nama_template" class="form-label">Nama Template <strong><code>*</code></strong></label>
                    <input type="text" class="form-control" id="tambah_nama_template" name="nama_template" placeholder="Nama Template" autocomplete="off">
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
@endsection
@section("js")

<script>
    let token = "{{ csrf_token() }}";

    $(document).ready(function () {
        var table_file_upload = $('#datatable_file_template').DataTable({
            processing: true,
            serverSide: true,
            dom: "Bfrtip",
            language: {
                processing: '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span> '
            },
            buttons: [
                {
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
                    "text": "<span class=\"icon-sync mr-1\"></span> <i class=\"fas fa-sync\" style=\"margin-right: 5px;\"></i> RELOAD",
                    "className": "btn btn-secondary buttons-copy buttons-html5 btn-warning",
                    "action": function (e, dt, node, config) {
                        table_file_upload.ajax.reload(function_timeline);
                        table_file_upload.columns.adjust().draw();
                    }
                }
            ],
            ajax:{
                "url": "{{route('file-template.getTable')}}",
                "type": "get",
                "headers": {"X-CSRF-TOKEN": token},
                "complete": function () {
                }
            },
            columns: [
                {"targets": 0,"data":"no", "width": "10px"},
                {"targets": 1,"data":"jenis_dokumen", "width": "300px"},
                {"targets": 2,"data":"template_desc", "width": "500px"},
                {"targets": 3,"data":"jumlah_file", "width": "100px"},
                {"targets": 4,"data":"aksi", "width": "200px"},
            ],
        });

        $(document).on("click", ".btn-tambah-file-template", function () {
            $("#nama_detail").val($(this).data('id')).trigger("change");
            $("#nama_detail").prop("disabled", true);
            $("#title-modal").html("Upload File");
            $("#modal-file-template").modal("show");
        });

        $(document).on("click", ".btn-tambah-template", function () {
            $("#title-modal").html("Tambah Template");
            $("#modal-tambah-template").modal("show");
        });

        $(document).on("click", "#btn-simpan-template", function () {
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
                    url: "{{route('file-template.store')}}",
                    type: "POST",
                    data: {
                        nama_template: nama_template,
                        deskripsi: deskripsi,
                    },
                    headers: {"X-CSRF-TOKEN": token},
                    beforeSend: function () {
                        $("#btn-simpan-template").html("<i class='fa fa-spinner fa-spin'></i> Loading");
                        $("#btn-simpan-template").prop("disabled", true);
                    },
                    success: function (data) {
                        if (data.status == "success") {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Data berhasil disimpan!',
                            });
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
                        }
                    }
                });
            }
        });
    });

</script>

@endsection
