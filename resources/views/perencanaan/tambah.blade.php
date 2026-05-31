<style>
    .select2-selection__clear {
        width: 100% !important;
        display: none;
    }
</style>
<div class="modal fade" id="modal-tambah" aria-labelledby="exampleModalLabel" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title-tambah">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="overflow:hidden;">
                @if (isset($periode->id))
                    <div class="alert alert-success" role="alert">
                        Periode input mulai {{ tgl_full($periode->tgl_awal, 9) }} sampai dengan
                        {{ tgl_full($periode->tgl_akhir, 9) }}
                    </div>
                @endif
                <form class="form form-input" action="javascript:;" method="post" enctype="multipart/form-data">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item waves-effect waves-light" id="form-tambah">

                            <a class="nav-link active" data-bs-toggle="tab" href="#tab_form_tambah" role="tab">
                                <span class="d-block d-sm-none"><i class="fas fa-home"></i> <span
                                        class="badge bg-danger rounded-pill">0</span></span>
                                <span class="d-none d-sm-block">Formulir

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
                                        value="{{ isset($periode->nama) ? ucwords($periode->nama) : '' }}"
                                        class="form-control">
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
                                <label for="nama_pic" class="col-sm-4 col-form-label">Nama
                                    PIC<strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select class="form-select nama_pic_add" name="nama_pic_add" id="nama_pic_add">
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
                                        <option value="3">Aplikasi Website dan Mobile</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Latar Belakang
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <textarea name="latar_belakang" required class="form-control" id="latar_belakang" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Kriteria
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select name="kriteria" required class="form-select" id="kriteria">
                                        <option value="">Pilih Kriteria</option>
                                        <option value="Reduce Cost">Reduce Cost</option>
                                        <option value="Productivity">Productivity</option>
                                        <option value="Reliability">Reliability</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row divKriteria" hidden>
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
                                    <textarea name="uraian_permintaan" required class="form-control" id="uraian_permintaan" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Daftar dan Penjelasan Fitur
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <textarea name="penjelasan" required class="form-control" id="penjelasan" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Manfaat
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <textarea name="manfaat" required class="form-control" id="manfaat" rows="3"></textarea>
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
                                    <select class="form-select itmp" name="itmp" id="itmp">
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
                                    BRD<strong><code>*</code></strong></label>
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
                        </div>
                    </div>
                    </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" id='btn-submit' class="btn btn-primary">Simpan</button>
            </div>
            </form>
        </div>
    </div>
</div>

<script>
    const kriteria = document.getElementById('kriteria');
    const nilaiKriteriaInput = document.getElementById('nilaiKriteria');
    const divKriteriaElement = document.querySelector('.divKriteria');
    kriteria.addEventListener('change', function() {
        let selectedOption
        if (kriteria.value == "Productivity") {
            selectedOption = kriteria.value + " Rp1.000.000" + " (Penurunan Mandays, Milyar/orang)";
        } else if (kriteria.value == "Reliability") {
            selectedOption = kriteria.value + " Rp1.000.000" + " (Hari atau jam shutdown)";
        } else if (kriteria.value == "Reduce Cost") {
            selectedOption = kriteria.value + " Rp1.000.000" + " (Milyar per tahun)";
        }

        divKriteriaElement.removeAttribute('hidden');
        nilaiKriteriaInput.setAttribute('placeholder', selectedOption);
    });


    let btn_submit = document.getElementById("btn-submit");
    var token_2 = "{{ csrf_token() }}";
    $(document).ready(function() {
        $('#itmp').select2({
            placeholder: "Pilih...",
            dropdownParent: $("#modal-tambah .modal-content"),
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

        $('#nama_pic_add').select2({
            placeholder: "Pilih...",
            dropdownParent: $("#modal-tambah .modal-content"),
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

    btn_submit.addEventListener("click", function() {
        // let inputNomor = $('#inputNomor').val();
        let inputNomorext = $('#inputNomorext').val();
        let jenis_ajuan = $('#jenis_ajuan').val();
        let url = $('#url').val();
        // let inputNama = $('#inputNama').val();
        let jenis_aplikasi = $('#jenis_aplikasi').val();
        let uraian_permintaan = $('#uraian_permintaan').val();
        let kriteria = $('#kriteria').val();
        let nilaiKriteria = $('#nilaiKriteria').val();
        let penjelasan_kriteria = $('#penjelasan_kriteria').val();
        let latar_belakang = $('#latar_belakang').val();
        let manfaat = $('#manfaat').val();
        // let tgl_pengajuan = $('#tgl_pengajuan').val();
        let id_periode = $('#id_periode').val();
        let penjelasan = $('#penjelasan').val();
        let itmp = $('#itmp').val();
        let no_pic = $('#no_pic').val();
        let nama_pic = $('#nama_pic_add').val();
        let proses_bisnis = $('#proses_bisnis').val();
        let ruang_lingkup = $('#ruanglingkup').val();
        let penjelasan_ruang_lingkup = $('#penjelasan_ruanglingkup').val();
        let scope_ruanglingkup = $('#scope_ruanglingkup').val();
        let file_brd = $('#file_brd').val();


        $('#inputNomor').prop('required', true);
        $('#penjelasan').prop('required', true);
        $('#itmp').prop('required', true);
        $('#ruanglingkup').prop('required', true);
        $('#penjelasan_ruanglingkup').prop('required', true);
        $('#scope_ruanglingkup').prop('required', true);
        $('#no_pic').prop('required', true);
        $('#nama_pic_add').prop('required', true);
        $('#proses_bisnis').prop('required', true);
        $('#inputNomorext').prop('required', true);
        $('#jenis_aplikasi').prop('required', true);
        $('#uraian_permintaan').prop('required', true);
        $('#kriteria').prop('required', true);
        $('#nilaiKriteria').prop('required', true);
        $('#penjelasan_kriteria').prop('required', true);
        $('#latar_belakang').prop('required', true);
        $('#manfaat').prop('required', true);

        $('#id_periode').prop('required', true);
        $('#file_brd').prop('required', true);
        // let form_input = $('.form-input')[0];

        if (id_periode.length > 0) {

            // inputNomor.validate();
            if (inputNomorext.length > 0 && jenis_aplikasi.length > 0 &&
                uraian_permintaan.length > 0 && kriteria.length > 0 && nilaiKriteria.length >
                0 && penjelasan_kriteria.length > 0 && latar_belakang.length > 0 &&
                manfaat.length > 0 && penjelasan
                .length > 0 && jenis_ajuan.length > 0 && itmp.length > 0 && nama_pic.length > 0 && no_pic
                .length > 0 && proses_bisnis.length > 0 && ruang_lingkup.length > 0 && penjelasan_ruang_lingkup
                .length > 0 && scope_ruanglingkup.length > 0 && file_brd.length > 0) {
                var form = new FormData();
                $('#btn-submit').prop('disabled', true);
                form.append('file_brd', $('input[type=file]')[0].files[0]);
                form.append("penjelasan", penjelasan);
                form.append("jenis_ajuan", jenis_ajuan);
                form.append("url", url);
                form.append("inputNomorext", inputNomorext);
                // form.append("inputNama", inputNama);
                form.append("jenis_aplikasi", jenis_aplikasi);
                form.append("uraian_permintaan", uraian_permintaan);
                form.append("kriteria", kriteria);
                form.append("nilaiKriteria", nilaiKriteria);
                form.append("penjelasan_kriteria", penjelasan_kriteria);
                form.append("latar_belakang", latar_belakang);
                form.append("manfaat", manfaat);
                // form.append("tgl_pengajuan", tgl_pengajuan);
                form.append("id_periode", id_periode);
                form.append("itmp", itmp);
                form.append("no_pic", no_pic);
                form.append("nama_pic_add", nama_pic);
                form.append("proses_bisnis", proses_bisnis);
                form.append("ruang_lingkup", ruang_lingkup);
                form.append("penjelasan_ruang_lingkup", penjelasan_ruang_lingkup);
                form.append("scope_ruanglingkup", scope_ruanglingkup);
                form.append("_token", token_2);


                $.ajax({
                    type: "POST",
                    url: "{{ route('perencanaan.simpan') }}",
                    data: form,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(r) {
                        // console.log(r);

                        data_sedang_dikerjakan = "{{ countPerencanaan('1') }}";
                        // document.getElementById('data_sedang_dikerjakan').innerHTML = data_sedang_dikerjakan
                        $('#data_sedang_dikerjakan').html(data_sedang_dikerjakan)


                        if (r.status == 1) {
                            toastr.success("Berhasil", "Data Berhasil Dibuat");
                            $("#modal-tambah").modal("hide");
                            // location.reload();
                            tableperencanaan.ajax.reload();
                            $('#btn-submit').prop('disabled', false);
                        } else {
                            $('#btn-submit').prop('disabled', false);
                            toastr.error("Galat!", "Data Gagal Dibuat karena " + r
                                .message + "");
                        }
                    },
                    error: function(x, e) {
                        console.log(x);
                        $('#btn-submit').prop('disabled', false);
                        toastr.error("Galat!", "Data Gagal Dibuat");
                    }
                });
            } else {
                toastr.error("Galat!", "Ada form yang kosong! mohon dicek ulang");
            }
        } else {
            toastr.error("Galat!", "Tolong di Isi dulu periode pengisian");
        }
    });
</script>
