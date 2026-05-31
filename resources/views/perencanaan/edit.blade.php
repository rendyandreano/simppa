<div class="modal fade" id="modal-edit" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title-edit">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="overflow:hidden;">
                @if (isset($periode->id))
                    <div class="alert alert-success" role="alert">
                        Periode input mulai {{ tgl_full($periode->tgl_awal, 9) }} sampai dengan
                        {{ tgl_full($periode->tgl_akhir, 9) }}
                    </div>
                @endif
                <form class="form form-input-edit" action="javascript:;" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="id_perencanaan" value="">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item waves-effect waves-light" id="form-tambah">
                            <a class="nav-link active" data-bs-toggle="tab" href="#tab_form_tambah" role="tab">
                                <span class="d-block d-sm-none"><i class="fas fa-home"></i> <span
                                        class="badge bg-danger rounded-pill">0</span></span>
                                <span class="d-none d-sm-block">Form

                                </span>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content p-3 text-muted">
                        {{-- form tambah --}}
                        <div class="tab-pane fade show active" id="tab_form_tambah" role="tabpanel">
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Periode
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <input type="hidden" name="id_periode"
                                        value="{{ isset($periode->id) ? $periode->id : '' }}" id="id_periode">
                                    <input type="text" disabled
                                        value="{{ isset($periode->nama) ? $periode->nama : '' }}" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Nomor ext
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <input type="number" class="form-control" name='nomor_ext' required
                                        id="inputNomorext">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Nomor whatsapp PIC
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <input type="number" class="form-control" name='no_pic' required id="no_pic">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Nama PIC
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select class="form-select nama_pic" name='nama_pic' required id="nama_pic">
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Jenis Ajuan
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select name="jenis_ajuan" class="form-select" id="jenis_ajuan">
                                        <option value="1" selected>Aplikasi Baru</option>
                                        <option value="2">Pengembangan Aplikasi Existing</option>
                                    </select>
                                </div>
                            </div>
{{--                            <div class="mb-3 row">--}}
{{--                                <label for="inputPassword" class="col-sm-4 col-form-label label-namaaplikasi">Nama--}}
{{--                                    Aplikasi <strong><code>*</code></strong></label>--}}
{{--                                <div class="col-sm-8">--}}
{{--                                    <input type="text" required class="form-control" name='nama' id="inputNama">--}}
{{--                                </div>--}}
{{--                            </div>--}}
                            <div class="mb-3 row url">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Url
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name='url' id="url">
                                    <strong><code>* </code></strong> <span class="text-danger">Informasi : Format URL
                                        seperti ini : <strong>https://www.google.com</strong></span>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Jenis Aplikasi
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select name="jenis_aplikasi" required class="form-select" id="jenis_aplikasi">
                                        <option value="1">Aplikasi Website</option>
                                        <option value="2">Aplikasi Mobile</option>
                                        <option value="3">Aplikasi website dan Mobile</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Latar Belakang
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <textarea name="latar_belakang" required class="form-control" id="latar_belakang"></textarea>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Kriteria
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select name="kriteria" required class="form-select" id="kriteria">
                                        <option value="Reduce Cost">Reduce Cost</option>
                                        <option value="Productivity">Productivity</option>
                                        <option value="Reliability">Reliability</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row divKriteria">
                                <label for="inputPassword" class="col-sm-4 col-form-label label-nilaikriteria">Nilai
                                    Kriteria <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <input type="text" required class="form-control" name='nilaiKriteria'
                                        id="nilaiKriteria">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Penjelasan
                                    Kriteria<strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <textarea name="penjelasan_kriteria" required class="form-control" id="penjelasan_kriteria" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Uraian Pemintaan Aplikasi
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <textarea name="uraian_permintaan" required class="form-control" id="uraian_permintaan"></textarea>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Daftar dan Penjelasan Fitur
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <textarea name="penjelasan" required class="form-control" id="penjelasan"></textarea>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Manfaat
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <textarea name="manfaat" required class="form-control" id="manfaat"></textarea>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Isu Strategis / Proses
                                    Bisnis <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <textarea name="proses_bisnis" required class="form-control" id="proses_bisnis" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Ruang Lingkup
                                    pengguna<strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select name="ruanglingkup" id="ruanglingkup" class="form-select">
                                        <option value="1">Internal Departemen</option>
                                        <option value="2">Multi Departemen</option>
                                        <option value="3">External Perusahaan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Penjelasan Ruang
                                    Lingkup<strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <textarea name="penjelasan_ruanglingkup" required class="form-control" id="penjelasan_ruanglingkup" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Scope Ruang
                                    Lingkup<strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <textarea name="scope_ruanglingkup" required class="form-control" id="scope_ruanglingkup" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Kategori
                                    ITMP<strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select class="form-control" name="itmp" id="itmp_id">
                                    </select>
                                </div>
                            </div>
                            <div class="alert alert-warning" role="alert">
                                Informasi : Berikut adalah Penjelasan ITMP <br><a
                                    href="https://petro.kim/PenjelasanITMP" class="btn btn-primary btn-sm"
                                    target="_blank">
                                    Penjelasan ITMP</a>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">File
                                    BRD</label>
                                <div class="col-sm-8">
                                    <input type="file" name="file_brd" id="file_brd" class="form-control"
                                        accept=".pptx, .ppt,.pdf">
                                    <strong><code>* </code></strong> <span class="text-danger">Format file PDF /
                                        PPT dengan maksimal ukuran 10 MB</span>
                                </div>
                            </div>
                            <div class="alert alert-danger" role="alert">
                                * Informasi : Dokumen BRD menjadi salah satu pertimbangan pengajuan aplikasi diterima di
                                RKAP 2025
                                Download Template disini : <br> <a href="https://petro.kim/TemplateBRD/"
                                    class="btn btn-primary btn-sm" target="_blank">Download
                                    Template</a>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Tgl Pengajuan
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <input type="date" disabled name="tgl_pengajuan" class='form-control' required
                                        id="tgl_pengajuan">
                                </div>
                            </div>

                        </div>

                    </div>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" id='btn-submit-edit' class="btn btn-primary">Simpan</button>
            </div>
            </form>
        </div>
    </div>
</div>
<script>
    let btn_submit_edit = document.getElementById("btn-submit-edit");
    var token_1 = "{{ csrf_token() }}";
    $(document).ready(function() {
        $('#itmp_id').select2({
            placeholder: "Pilih...",
            dropdownParent: $("#modal-edit .modal-content"),
            theme: 'bootstrap-5',
            allowClear: true,
            // minimumInputLength: 2,
            ajax: {
                method: "post",
                url: "{{ route('master.getItmp') }}",
                data: function(params) {
                    return {
                        "search": $.trim(params.term),
                        "_token": "{{ csrf_token() }}"
                    };
                },
                dataType: "json",
                processResults: function(r) {
                    var res = [];
                    // console.log(r.data);

                    $.each(r.data, function(i, v) {
                        res.push({
                            "id": v.id,
                            "text": v.nama,
                            // "text": v.id_parent+'. '+v.nama,
                        });
                    });
                    return {
                        results: res
                    };
                },
                cache: true
            }
            // dirimu gae ajax op html seh ?? gae ajax. iku mau mek jajal , tp lho ajax e gak enek..
        });

        $('.nama_pic').select2({
            placeholder: "Pilih...",
            dropdownParent: $("#modal-edit .modal-content"),
            theme: 'bootstrap-5',
            allowClear: true,
            minimumInputLength: 2,
            ajax: {
                method: "post",
                url: "{{ route('master.getNik') }}",
                data: function(params) {
                    return {
                        "search": $.trim(params.term),
                        "_token": "{{ csrf_token() }}"
                    };
                },
                dataType: "json",
                processResults: function(r) {
                    var res = [];
                    // console.log(r.data);

                    $.each(r.data, function(i, v) {
                        res.push({
                            "id": v.nama,
                            "text": v.nama + ' - ' + v.id,
                            // "text": v.id_parent+'. '+v.nama,
                        });
                    });
                    return {
                        results: res
                    };
                },
                cache: true
            }
            // dirimu gae ajax op html seh ?? gae ajax. iku mau mek jajal , tp lho ajax e gak enek..
        });
    });

    btn_submit_edit.addEventListener("click", function() {
        var id = $('.form-input-edit #id_perencanaan').val();
        var inputNomorext = $('.form-input-edit #inputNomorext').val();
        // var inputNama = $('.form-input-edit #inputNama').val();
        let jenis_ajuan = $('.form-input-edit #jenis_ajuan').val();
        var jenis_aplikasi = $('.form-input-edit #jenis_aplikasi').val();
        var uraian_permintaan = $('.form-input-edit #uraian_permintaan').val();
        var kriteria = $('.form-input-edit #kriteria').val();
        var nilaiKriteria = $('.form-input-edit #nilaiKriteria').val();
        var penjelasan_kriteria = $('.form-input-edit #penjelasan_kriteria').val();
        var latar_belakang = $('.form-input-edit #latar_belakang').val();
        var manfaat = $('.form-input-edit #manfaat').val();
        var tgl_pengajuan = $('.form-input-edit #tgl_pengajuan').val();
        let id_periode = $('.form-input-edit #id_periode').val();
        let penjelasan = $('.form-input-edit #penjelasan').val();
        let itmp = $('.form-input-edit #itmp_id').val();
        let url = $('.form-input-edit #url').val();
        let no_pic = $('.form-input-edit #no_pic').val();
        let nama_pic = $('.form-input-edit #nama_pic').val();
        let proses_bisnis = $('.form-input-edit #proses_bisnis').val();
        let ruang_lingkup = $('.form-input-edit #ruanglingkup').val();
        let penjelasan_ruang_lingkup = $('.form-input-edit #penjelasan_ruanglingkup').val();
        let scope_ruanglingkup = $('.form-input-edit #scope_ruanglingkup').val();

        $('.form-input-edit #inputNomorext').prop('required', true);
        // $('.form-input-edit #inputNama').prop('required', true);
        $('.form-input-edit #jenis_ajuan').prop('required', true);
        $('.form-input-edit #jenis_aplikasi').prop('required', true);
        $('.form-input-edit #uraian_permintaan').prop('required', true);
        $('.form-input-edit #kriteria').prop('required', true);
        $('.form-input-edit #nilaiKriteria').prop('required', true);
        $('.form-input-edit #penjelasan_kriteria').prop('required', true);
        $('.form-input-edit #latar_belakang').prop('required', true);
        $('.form-input-edit #manfaat').prop('required', true);
        $('.form-input-edit #tgl_pengajuan').prop('required', true);
        $('.form-input-edit #id_periode').prop('required', true);
        $('.form-input-edit #penjelasan').prop('required', true);
        $('.form-input-edit #itmp').prop('required', true);

        if (inputNomorext.length > 0 && jenis_ajuan.length > 0 && jenis_aplikasi
            .length > 0 && uraian_permintaan.length > 0 && kriteria.length > 0 && nilaiKriteria.length >
            0 && penjelasan_kriteria.length > 0 && latar_belakang.length > 0 && manfaat.length > 0 &&
            tgl_pengajuan.length > 0 && id_periode.length > 0 && penjelasan.length > 0 && itmp.length > 0) {
            var form = new FormData();
            $('#btn-submit-edit').prop('disabled', true);

            form.append("id", id);
            form.append('file_brd', $('input[type=file]')[1].files[0]);
            form.append("inputNomorext", inputNomorext);
            // form.append("inputNama", inputNama);
            form.append("jenis_ajuan", jenis_ajuan);
            form.append("jenis_aplikasi", jenis_aplikasi);
            form.append("uraian_permintaan", uraian_permintaan);
            form.append("kriteria", kriteria);
            form.append("nilaiKriteria", nilaiKriteria);
            form.append("penjelasan_kriteria", penjelasan_kriteria);
            form.append("latar_belakang", latar_belakang);
            form.append("manfaat", manfaat);
            form.append("tgl_pengajuan", tgl_pengajuan);
            form.append("id_periode", id_periode);
            form.append("penjelasan", penjelasan);
            form.append("no_pic", no_pic);
            form.append("nama_pic", nama_pic);
            form.append("proses_bisnis", proses_bisnis);
            form.append("ruang_lingkup", ruang_lingkup);
            form.append("penjelasan_ruang_lingkup", penjelasan_ruang_lingkup);
            form.append("scope_ruanglingkup", scope_ruanglingkup);
            form.append("itmp", itmp);
            form.append("url", url);
            form.append("_token", token_1);

            $.ajax({
                type: "POST",
                url: "{{ route('perencanaan.edit') }}",
                data: form,
                cache: false,
                contentType: false,
                processData: false,
                success: function(r) {
                    // console.log(r);

                    if (r.status == 1) {
                        toastr.success("Berhasil", "Data Berhasil Dibuat");
                        $("#modal-edit").modal("hide");
                        // location.reload();
                        $('#btn-submit-edit').prop('disabled', false);
                        tableperencanaan.ajax.reload();
                    } else {
                        $('#btn-submit-edit').prop('disabled', false);
                        toastr.error("Galat!", "Data Gagal Dibuat");
                    }
                },
                error: function(x, e) {
                    $('#btn-submit-edit').prop('disabled', false);
                    toastr.error("Galat!", "Data Gagal Dibuat");
                    console.log(x);
                }
            });
        }
        //else{
        //     toastr.error("Galat!","Ada form yang kosong! mohon dicek ulang");
        // }
    });
</script>
