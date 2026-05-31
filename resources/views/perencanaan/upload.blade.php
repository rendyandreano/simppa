<div class="modal fade" id="modal-file" data-bs-backdrop="static" data-bs-keyboard="false"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Upload File Ba</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="form form-file" action="javascript:;" method="post">
                    <input type="hidden" name="id" id="id" value="">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="mt-3">
                                <label for="formFile" class="form-label">File Ba</label>
                                <input class="form-control" type="file" id="file_ba" accept="application/pdf"
                                    name="file_ba">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btn-submit-file">Simpan</button>
            </div>
        </div>
    </div>
</div>
<div id="documentPreviewModal1" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Document Preview</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <iframe id="iframes" src="" frameborder="0" height="500px" width="100%"></iframe>
            </div>
        </div>
    </div>
</div>
<script>
    let simpan_file = document.getElementById("btn-submit-file");
    var token_file = "{{ csrf_token() }}";
    simpan_file.addEventListener("click", function() {
        let id = $('.form-file #id').val();
        let file = $('.form-file #file_ba').val();
        // console.log("FILE THIS:", $('input[type=file]')[2].files[0]);
        $('.form-file #file_ba').prop('required', true);
        if (file.length > 0) {
            var form = new FormData();
            $('#btn-submit-file').prop('disabled', true);

            form.append("id", id);
            form.append("file_ba", $('input[type=file]')[2].files[0]);
            form.append("_token", token_file);

            $.ajax({
                type: "POST",
                url: "{{ route('perencanaan.editrow') }}",
                data: form,
                cache: false,
                contentType: false,
                processData: false,
                success: function(r) {
                    if (r.status == 1) {
                        toastr.success("Berhasil", "Data Berhasil Dibuat");
                        $("#modal-file").modal("hide");
                        tableperencanaan.ajax.reload();
                        $('#btn-submit-file').prop('disabled', false);
                    } else {
                        $('#btn-submit-file').prop('disabled', false);
                        toastr.error("Galat!", "Data Gagal Dibuat");
                    }
                },
                error: function(x, e) {
                    $('#btn-submit-file').prop('disabled', false);
                    toastr.error("Galat!", "Data Gagal Dibuat");
                }
            });
        } else {
            toastr.error("Galat!", "Ada form yang kosong! mohon dicek ulang");
        }
    });
</script>
