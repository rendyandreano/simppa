<div class="modal fade" id="modal-approval" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modallabel-approval">Ajukan Persetujuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="form form-approval" action="javascript:;" method="post">
                    <div class="mb-3">
                        <input type="hidden" name="id" id="id" value="">
                        <input type="hidden" name="status" id="status" value="">
                        <input type="hidden" name="id_tolak" id="id_tolak" value="">
                        <input type="hidden" name="unitid" id="unitid" value="">
                        {{-- <div>
                    <label for="nomor">Nomor</label>
                    <input type="text" id='disabled_nomor' class='form-control' disabled >
                </div> --}}
                        <div>
                            <label for="inputPassword" class="col-form-label">Catatan<strong><code>*</code></strong>
                            </label>
                            {{-- <strong><code>*</code></strong> --}}
                            {{-- <div class="col-sm-8"> --}}
                            <textarea name="catatan" class="form-control" id="catatan" required></textarea>
                        </div>

                        {{-- </div> --}}
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">BATAL</button>
                <button class="btn btn-primary " id="btn-kirim-approval">KIRIM</button>
            </div>
        </div>
    </div>
</div>
<script>
    let btn_submit_kirim = document.getElementById("btn-kirim-approval");

    btn_submit_kirim.addEventListener("click", function() {
        var catatan = $('.form-approval #catatan').val();
        var status = $('.form-approval #status').val();
        var id_tolak = $('.form-approval #id_tolak').val();
        var id = $('.form-approval #id').val();
        var unitid = $('.form-approval #unitid').val();

        $('.form-approval #catatan').prop('required', true);
        // let form_input = $('.form-input')[0];

        // inputNomor.validate();
        if (id.length > 0) {
            var form = new FormData();
            $('#btn-kirim-approval').prop('disabled', true);
            $('#btn-kirim-approval').html('loading .. . .');

            form.append("id", id);
            form.append("catatan", catatan);
            form.append("id_tolak", id_tolak);
            form.append("status", status);
            form.append("unitid", unitid);
            form.append("_token", "{{ csrf_token() }}");

            $.ajax({
                type: "POST",
                url: "{{ route('perencanaan.approval') }}",
                data: form,
                cache: false,
                contentType: false,
                processData: false,
                success: function(r) {
                    // console.log(r);

                    if (r.status == 1) {
                        toastr.success("Berhasil", "Success");
                        $("#modal-approval").modal("hide");
                        // location.reload();
                        $('#btn-kirim-approval').prop('disabled', false);
                        tableperencanaan.ajax.reload();
                    } else if (r.status == 2) {
                        $('#btn-kirim-approval').prop('disabled', false);
                        $('#btn-kirim-approval').html('KIRIM');
                        toastr.error("Galat!",
                            "Data Gagal Diproses, silahkan isi catatan terlebih dahulu");
                    } else if (r.status == 3) {
                        $('#btn-kirim-approval').prop('disabled', false);
                        $('#btn-kirim-approval').html('KIRIM');
                        toastr.error("Galat!", "file BA kosong. silahkan di upload dulu");
                    }

                },
                error: function(x, e) {
                    $('#btn-kirim-approval').prop('disabled', false);
                    $('#btn-kirim-approval').html('KIRIM');
                    toastr.error("Galat!", "Data Gagal di proses");
                    // console.log(x);
                }
            });
        }
        //else{
        //     toastr.error("Galat!","Ada form yang kosong! mohon dicek ulang");
        // }
    });
</script>
