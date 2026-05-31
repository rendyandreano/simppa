@extends('layouts.app')
@section('content')
    <style>
        .dt-buttons {
            /* float: right; */
        }
    </style>
    <div class="main-content">
        {!! Toastr::message() !!}
        <div class="page-content">
            <div class="container-fluid">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">{{ $title }}</h4>
                </div>
                <div class="row">
                    <div class="card">
                        <div class="card-body">
                            <input type="hidden" name="kode_tab" value="1" id="kode_tab">
                            <a href="{{ route('perencanaan.aplikasi') }}"
                                class='btn btn-secondary buttons-print buttons-copy buttons-html5'><i
                                    class='fas fa-reply-all'></i> Kembali</a>
                            <div class="mb-3">
                            </div>
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item waves-effect waves-light" id="sedang_dikerjakan" onClick="tab_value(1)">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#tap_sedang_dikerjakan"
                                        role="tab">
                                        <span class="d-block d-sm-none"><i class="fas fa-home"></i> <span
                                                class="badge bg-danger rounded-pill">8</span></span>
                                        <span class="d-none d-sm-block">Formulir</span>
                                    </a>
                                </li>
                                <li class="nav-item waves-effect waves-light" id="on_progres" onClick="tab_value(2)">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab_on_progres" role="tab">
                                        <span class="d-block d-sm-none"><i class="far fa-user"></i> <span
                                                class="badge bg-danger rounded-pill"></span></span>
                                        <span class="d-none d-sm-block">History Approval </span>
                                    </a>
                                </li>
                                @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                                    <li class="nav-item waves-effect waves-light" id="upload_ba">
                                        <a class="nav-link" data-bs-toggle="tab" href="#tab_upload_ba" role="tab">
                                            <span class="d-block d-sm-none"><i class="far fa-user"></i> <span
                                                    class="badge bg-danger rounded-pill"></span></span>
                                            <span class="d-none d-sm-block">Upload BA </span>
                                        </a>
                                    </li>
                                @endif
                            </ul>

                            {{-- tab panel  --}}
                            <div class="tab-content p-3 text-muted">
                                {{-- tap_sedang_dikerjakan --}}
                                <div class="tab-pane fade show active" id="tap_sedang_dikerjakan" role="tabpanel">
                                    <h4 class="card-title">Data Formulir </h4>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Periode
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" disabled class="form-control" name='nomor'
                                                value="{{ $perencanaan->periodemodel ? ucwords($perencanaan->periodemodel->nama) : '' }}"
                                                id="inputNomor">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Nomor
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" disabled class="form-control" name='nomor'
                                                value="{{ $perencanaan->nomor }}" id="inputNomor">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Nomor ext
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name='nomor_ext' disabled
                                                value="{{ $perencanaan->no_ext }}" id="inputNomorext">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Nomor whatsapp
                                            PIC<strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name='no_pic' disabled
                                                value="{{ $perencanaan->no_pic }}" id="inputNomorext">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Nama PIC
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name='nomor_ext' disabled
                                                value="{{ $perencanaan->nama_pic }}" id="inputNomorext">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Jenis Ajuan
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name='nomor_ext' disabled
                                                value="{{ $perencanaan->jenis_ajuan == '1' ? 'Aplikasi Baru' : 'Pengembangan Aplikasi Existing' }}"
                                                id="inputNomorext">
                                        </div>
                                    </div>
                                    @if ($perencanaan->jenis_ajuan == '2')
                                        <div class="mb-3 row">
                                            <label for="inputPassword" class="col-sm-4 col-form-label">Url
                                                <strong><code>*</code></strong></label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" name='url' disabled
                                                    value="{{ $perencanaan->url }}" id="url">
                                            </div>
                                        </div>
                                    @endif
{{--                                    <div class="mb-3 row">--}}
{{--                                        <label for="inputPassword" class="col-sm-4 col-form-label">Nama Aplikasi--}}
{{--                                            <strong><code>*</code></strong></label>--}}
{{--                                        <div class="col-sm-8">--}}
{{--                                            --}}{{-- <input type="text" disabled class="form-control" name='nama' value="{{$perencanaan->nama_aplikasi}}" id="inputNama"> --}}
{{--                                            <textarea name="nama" id="nama" disabled rows="3" class="form-control">{{ $perencanaan->nama_aplikasi }}</textarea>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Jenis Aplikasi
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <select name="jenis_aplikasi" disabled class="form-control"
                                                id="jenis_aplikasi">
                                                <option {{ $perencanaan->type_aplikasi == 1 ? 'selected' : '' }}
                                                    value="1">Aplikasi Website</option>
                                                <option {{ $perencanaan->type_aplikasi == 2 ? 'selected' : '' }}
                                                    value="2">Aplikasi Mobile</option>
                                                <option {{ $perencanaan->type_aplikasi == 3 ? 'selected' : '' }}
                                                    value="3">Aplikasi Website dan Mobile</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword"
                                            class="col-sm-4 col-form-label">Kriteria<strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name='kriteria' disabled
                                                value="{{ $perencanaan->kriteria }}" id="inputNomorext">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Nilai Kriteria
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" name='nilai_kriteria' disabled
                                                value="{{ $perencanaan->nilai_kriteria }}" id="inputNomorext">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Penjelasan Kriteria
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <textarea name="penjelasan_kriteria" disabled class="form-control" rows="3" id="penjelasan_kriteria">{{ $perencanaan->penjelasan_kriteria }}</textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Latar Belakang
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <textarea name="latar_belakang" disabled class="form-control" rows="3" id="latar_belakang">{{ $perencanaan->latar_belakang }}</textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Uraian Pemintaan
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <textarea name="uraian_permintaan" disabled rows="3" class="form-control" id="uraian_permintaan">{{ $perencanaan->uraian_permintaan }}</textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Daftar dan Penjelasan
                                            Fitur <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <textarea name="penjelasan" disabled class="form-control" id="penjelasan" rows="3">{{ $perencanaan->penjelasan }}</textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Manfaat
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <textarea name="manfaat" disabled class="form-control" rows="3" id="manfaat">{{ $perencanaan->manfaat }}</textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Isu Strategis / Proses
                                            Bisnis <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <textarea name="proses_bisnis" required class="form-control" id="proses_bisnis" disabled rows="3">{{ $perencanaan->proses_bisnis ? $perencanaan->proses_bisnis : '' }}</textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Ruang Lingkup
                                            pengguna<strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            {{-- <select name="ruanglingkup" disabled id="ruanglingkup" class="form-select">
                        <option value="1">Internal Unit Kerja</option>
                        <option value="2">Multi Departemen</option>
                        <option value="3">External Perusahaan</option>
                      </select> --}}
                                            <input type="text" class="form-control"
                                                value="{{ arrayruang_lingkup($perencanaan->ruanglingkup) }}" disabled>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Penjelasan Ruang
                                            Lingkup</label>
                                        <div class="col-sm-8">
                                            <textarea name="penjelasan_ruanglingkup" required class="form-control" disabled id="penjelasan_ruanglingkup"
                                                rows="3">{{ $perencanaan->penjelasan_ruanglingkup ? $perencanaan->penjelasan_ruanglingkup : '' }}</textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Scope Ruang
                                            Lingkup</label>
                                        <div class="col-sm-8">
                                            <textarea name="scope_ruanglingkup" required class="form-control" disabled id="scope_ruanglingkup" rows="3">{{ $perencanaan->scope_ruanglingkup ? $perencanaan->scope_ruanglingkup : '' }}</textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Kategori ITMP
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <textarea name="manfaat" disabled rows="3" class="form-control" id="manfaat">{{ $perencanaan->itmp ? $perencanaan->itmp->nama : '' }}</textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">File BRD
                                        </label>
                                        <div class="col-sm-8">
                                            @if ($perencanaan->file_brd)
                                                <a href="{{ asset('storage/uploads/file_brd_perencanaan/' . $perencanaan->file_brd) }}"
                                                    target="_blank" class="btn btn-sm btn-primary">Lihat File BRD</a>
                                            @else
                                                <span class="text-danger"> * File BRD Belum diupload</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Tgl Pengajuan
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="tgl_pengajuan" class='form-control'
                                                value="{{ tgl_full($perencanaan->tgl_pengajuan, 1) }}" disabled
                                                id="tgl_pengajuan">
                                        </div>
                                    </div>
                                </div>


                                <div class="tab-pane fade" id="tab_on_progres" role="tabpanel">
                                    <h4 class="card-title">List Data Dalam Proses</h4>
                                    <div class='table-responsive'>
                                        <table class="table table-bordered dt-responsive nowrap w-100 t_per "
                                            width="100%">
                                            <thead>
                                                <tr>
                                                    <th scope="col">No</th>
                                                    <th scope="col">Nama</th>
                                                    <th scope="col">Jabatan</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Catatan</th>
                                                    <th scope="col">Tanggal</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                                <div class="tab-pane fade" id="tab_upload_ba" role="tabpanel">
                                    @if (lokasi() == 'local')
                                        <button type='button' style='margin-top: 5px;'
                                            data-isi="{{ $perencanaan->file_ba }}"
                                            data-url="{{ asset('pdf/web/viewer.html?file=' . urlencode(asset('uploads/file_ba/' . $perencanaan->file_ba))) }}"
                                            class='btn btn-outline-secondary btn-sm btn-view'>Lihat file</button>
                                    @else
                                        <button type='button' style='margin-top: 5px;'
                                            data-isi="{{ $perencanaan->file_ba }}"
                                            data-url="{{ asset('public/pdf/web/viewer.html?file=' . urlencode(asset('public/uploads/file_ba/' . $perencanaan->file_ba))) }}"
                                            class="btn btn-outline-secondary btn-sm btn-view">Lihat file</button>
                                    @endif
                                    <form class="form form-file" action="javascript:;" style="margin-top:20px"
                                        method="post">
                                        <input type="hidden" name="id" id="id" value="">
                                        <div class="form-group">
                                            <div class="col-sm-6">
                                                <label for="formFile" class="form-label">File Ba</label>
                                                <input class="form-control" type="file" id="file_ba"
                                                    accept="application/pdf" name="file_ba">
                                            </div>
                                        </div>
                                        <div class="form-group mt-1">
                                            <div class="col-sm-6">
                                                <button type="button" class="btn btn-primary"
                                                    id="btn-submit_file">Simpan</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>



                            </div>

                        </div>
                    </div>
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


    @include('layouts.footer')
@endsection
@section('js')
    <script>
        var tableapproval = null;
        let token = "{{ csrf_token() }}";
        var state_upl = false;
        var count_lampiran_field = 1
        var kode_tab = $('#kode_tab').val();
        let array_data = [];
        let id = '{{ $id }}';
        let simpan_ba = document.getElementById("btn-submit_file");

        $(document).on("click", ".btn-view", function(e) {
            e.preventDefault();

            var url = $(this).data('url');
            var isi = $(this).data('isi');

            if (isi) {
                $('#iframes').contents().find('body').html('<embed src="' + url +
                    '" type="application/pdf" width="100%" height="100%">');

                if ((isi)) {
                    $("#documentPreviewModal1").find("h5.modal-title").html("Lihat File <br><small>" + isi +
                        "</small>");
                }

                $('#documentPreviewModal1').modal('show');
            } else {
                toastr.warning("File tidak ditemukan!", "Galat");
            }
        });
        simpan_ba.addEventListener("click", function() {
            // let inputNomor = $('#inputNomor').val();
            let file = $('.form-file #file_ba').val();
            $('.form-file #file_ba').prop('required', true);
            // let form_input = $('.form-input')[0];
            console.log(file);
            // inputNomor.validate();
            if (file.length > 0) {
                var form = new FormData();
                $('#btn-submit_file').prop('disabled', true);

                form.append("id", id);
                form.append("file_ba", $('input[type=file]')[0].files[0]);
                form.append("_token", "{{ csrf_token() }}");

                $.ajax({
                    type: "POST",
                    url: "{{ route('perencanaan.editrow') }}",
                    data: form,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(r) {
                        // console.log(r);

                        if (r.status == 1) {
                            toastr.success("Berhasil", "Data Berhasil Dibuat");
                            // $("#modal-file").modal("hide");
                            location.reload();

                            $('#btn-submit_file').prop('disabled', false);
                        } else {
                            $('#btn-submit_file').prop('disabled', false);
                            toastr.error("Galat!", "Data Gagal Dibuat");
                        }
                    },
                    error: function(x, e) {
                        console.log(x);
                        $('#btn-submit-file').prop('disabled', false);
                        toastr.error("Galat!", "Data Gagal Dibuat");
                    }
                });
            } else {
                toastr.error("Galat!", "Ada form yang kosong! mohon dicek ulang");
            }
        });



        function tab_value(params) {
            $('#kode_tab').val(params);
            if (params == 1) {

            } else if (params == 2) {
                $(document).ready(function() {
                    if ($('#table_perencanaan').length) {
                        tableapproval.ajax.reload();
                        tableapproval.columns.adjust().draw();
                    } else {
                        $('.t_per').attr('id', 'table_perencanaan');
                        tableperencanaan();
                    }

                })

            }
        }

        function tableperencanaan(params) {
            tableapproval = $('#table_perencanaan').DataTable({
                pageLength: 10,
                orderCellsTop: true,
                searching: true,
                processing: true,
                serverSide: true,
                dom: "Bfrtip",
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
                        "text": "<span class=\"icon-sync mr-1\"></span> RELOAD",
                        "className": "btn btn-secondary buttons-copy buttons-html5 btn-warning",
                        "action": function(e, dt, node, config) {
                            tableapproval.ajax.reload();
                            tableapproval.columns.adjust().draw();
                        }
                    }
                ],
                ajax: {
                    "url": "{{ route('perencanaan.datatable_approval') }}",
                    "type": "post",
                    "data": function(d) {
                        d.id = id;
                    },
                    "headers": {
                        "X-CSRF-TOKEN": token
                    },
                    "complete": function() {}
                },
                columns: [{
                        "targets": 0,
                        "data": "no"
                    },
                    {
                        "targets": 1,
                        "data": "nama"
                    },
                    {
                        "targets": 2,
                        "data": "jabatan"
                    },
                    {
                        "targets": 3,
                        "data": "status"
                    },
                    {
                        "targets": 4,
                        "data": "catatan"
                    },
                    {
                        "targets": 5,
                        "data": "tanggal"
                    },
                ],
            });
        }
    </script>
@endsection
