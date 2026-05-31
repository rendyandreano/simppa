<div class="modal fade" id="exampleModal" data-bs-backdrop="static" data-bs-keyboard="false"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Upload File Untuk Semua Ba</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="form form-ba" action="javascript:;" method="post">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="mt-3">
                                <label for="formFile" class="form-label">File Ba</label>
                                <input class="form-control" type="file" id="file_ba_all" accept="application/pdf"
                                    name="file_ba_all">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btn-submit-ba">Simpan</button>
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
    let simpan_ba_file = document.getElementById("btn-submit-ba");
    var token_file = "{{ csrf_token() }}";
    simpan_ba_file.addEventListener("click", function() {
        let file = $('.form-ba #file_ba_all').val();
        $('.form-ba #file_ba_all').prop('required', true);
        if (file.length > 0) {
            var form = new FormData();
            $('#btn-submit-file').prop('disabled', true);
            form.append("file_ba", $('input[type=file]')[3].files[0]);
            form.append("_token", token_file);

            $.ajax({
                type: "POST",
                url: "{{ route('perencanaan.updateAllDocumentBA') }}",
                data: form,
                cache: false,
                contentType: false,
                processData: false,
                success: function(r) {
                    if (r.status == 1) {
                        toastr.success("Berhasil", "Data Berhasil Dibuat");
                        $("#exampleModal").modal("hide");
                        tableperencanaan.ajax.reload();
                        $('#btn-submit-ba').prop('disabled', false);
                    } else {
                        $('#btn-submit-ba').prop('disabled', false);
                        toastr.error("Galat!", "Data Gagal Dibuat");
                    }
                },
                error: function(x, e) {
                    $('#btn-submit-ba').prop('disabled', false);
                    toastr.error("Galat!", "Data Gagal Dibuat");
                }
            });
        } else {
            toastr.error("Galat!", "Ada form yang kosong! mohon dicek ulang");
        }
    });
</script>
