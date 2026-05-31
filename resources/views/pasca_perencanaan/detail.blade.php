@extends('layouts.app')
@section('content')
    <style>
        .dt-buttons {
            /* float: right; */
        }

        .highlight-rencana {
            background: repeating-linear-gradient(to bottom, transparent 0 10%, #f1b44c 10% 90%, transparent 90% 100%) !important;
        }

        .highlight-realisasi {
            background: repeating-linear-gradient(to bottom, transparent 0 10%, #009E3C 20% 90%, transparent 90% 100%) !important;
        }

        .input-pasca {
            width: 100% !important;
        }

        .select2-container {
            width: 100% !important;
        }
    </style>
    <div class="main-content">
        {!! Toastr::message() !!}
        <div class="page-content">
            <div class="container-fluid">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">{{ $title }} {{ $nama_aplikasi }}</h4>
                </div>
                <div class="row">
                    <div class="card">
                        <div class="card-body">
                            <input type="hidden" name="kode_tab" value="1" id="kode_tab">
                            <button type="button"
                                class='btn btn-secondary buttons-print buttons-copy buttons-html5 btn-back-pasca'><i
                                    class='fas fa-reply-all'></i> Kembali</button>
                            <div class="mb-3">
                            </div>
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item waves-effect waves-light" id="sedang_dikerjakan" onClick="tab_value(1)">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#tap_sedang_dikerjakan"
                                        role="tab" data-state="1">
                                        <span class="d-block d-sm-none"><i class="fas fa-home"></i> <span
                                                class="badge bg-danger rounded-pill">8</span></span>
                                        <span class="d-none d-sm-block">Detail Aplikasi</span>
                                    </a>
                                </li>
                                <li class="nav-item waves-effect waves-light" id="on_progres" onClick="tab_value(2)">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab_on_progres" role="tab"
                                        data-state="2">
                                        <span class="d-block d-sm-none"><i class="far fa-user"></i> <span
                                                class="badge bg-danger rounded-pill"></span></span>
                                        <span class="d-none d-sm-block">Timeline</span>
                                    </a>
                                </li>
                                <li class="nav-item waves-effect waves-light" id="upload_ba" onClick="tab_value(3)">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab_upload_dokumen" role="tab"
                                        data-state="3">
                                        <span class="d-block d-sm-none"><i class="far fa-user"></i> <span
                                                class="badge bg-danger rounded-pill"></span></span>
                                        <span class="d-none d-sm-block">Upload File</span>
                                    </a>
                                </li>
                                <li class="nav-item waves-effect waves-light" id="progress_mingguan" onClick="tab_value(4)">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab_progress_mingguan" role="tab">
                                        <span class="d-block d-sm-none"><i class="far fa-user"></i> <span
                                                class="badge bg-danger rounded-pill"></span></span>
                                        <span class="d-none d-sm-block">Progress Mingguan</span>
                                    </a>
                                </li>
                                <li class="nav-item waves-effect waves-light" id="weight_factor" onClick="tab_value(5)">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab_weight_factor" role="tab"
                                        data-state="5">
                                        <span class="d-block d-sm-none"><i class="far fa-user"></i> <span
                                                class="badge bg-danger rounded-pill"></span></span>
                                        <span class="d-none d-sm-block">Weight Factor</span>
                                    </a>
                                </li>
                            </ul>

                            {{-- tab panel  --}}
                            <div class="tab-content p-3 text-muted">
                                {{-- tap_sedang_dikerjakan --}}
                                <div class="tab-pane fade show active" id="tap_sedang_dikerjakan" role="tabpanel">
                                    <h4 class="card-title mb-4">Detail Aplikasi {{ $nama_aplikasi }}</h4>
                                    <input type="hidden" name="id_pasca" value="{{ $id_pasca }}" id="id_pasca">
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Nama Aplikasi
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" disabled class="form-control input-pasca" name='nomor'
                                                value="{{ $perencanaan->nama_aplikasi }}" id="input_nama_aplikasi">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Jenis Aplikasi
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <select name="jenis_aplikasi" disabled class="form-select select2 select-pasca"
                                                id="input_jenis_aplikasi">
                                                <option {{ $perencanaan->type_aplikasi == 1 ? 'selected' : '' }}
                                                    value="1">
                                                    Aplikasi Website</option>
                                                <option {{ $perencanaan->type_aplikasi == 2 ? 'selected' : '' }}
                                                    value="2">Aplikasi Mobile</option>
                                                <option {{ $perencanaan->type_aplikasi == 3 ? 'selected' : '' }}
                                                    value="3">Aplikasi Website dan Mobile</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Status
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <select name="status1" disabled
                                                class="form-select select2 editable select-pasca" id="input_status">
                                                <option {{ $pasca_perencanaan->status == 'Baru' ? 'selected' : '' }}
                                                    value="Baru" selected>Baru</option>
                                                <option {{ $pasca_perencanaan->status == 'Enhancement' ? 'selected' : '' }}
                                                    value="Enhancement">Enhancement</option>
                                                <option
                                                    {{ $pasca_perencanaan->status == 'Change Request' ? 'selected' : '' }}
                                                    value="Change Request">Change Request</option>
                                                <option {{ $pasca_perencanaan->status == 'Carry Over' ? 'selected' : '' }}
                                                    value="Carry Over">Carry Over</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword"
                                            class="col-sm-4 col-form-label">Stackholder<strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <select name="bpo" disabled
                                                class="form-select select2 editable select-pasca" id="input_bpo">
                                                @foreach ($bpo as $b)
                                                    <option
                                                        {{ $pasca_perencanaan->stackholder == $b->unitId ? 'selected' : '' }}
                                                        value="{{ $b->unitId }}">{{ $b->unitName }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">BA TI PG
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <select name="ba" disabled
                                                class="form-select select2 editable select-pasca" id="input_ba">
                                                @foreach ($ba_ti as $b)
                                                    <option {{ $pasca_perencanaan->ba == $b->nik ? 'selected' : '' }}
                                                        value="{{ $b->nik }}">{{ $b->nama }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Project Manager
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <select name="pm" disabled
                                                class="form-select select2 editable select-pasca" id="input_pm">
                                                @foreach ($pm as $p)
                                                    <option {{ $pasca_perencanaan->pm == $p->nik ? 'selected' : '' }}
                                                        value="{{ $p->nik }}">{{ $p->nama }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Quality Assurance
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <select name="qa" disabled
                                                class="form-select select2 editable select-pasca" id="input_qa">
                                                @foreach ($qa as $q)
                                                    <option {{ $pasca_perencanaan->qa == $q->nik ? 'selected' : '' }}
                                                        value="{{ $q->nik }}">{{ $q->nama }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Jenis Pengadaan
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <select name="vendor" id="input_vendor" disabled
                                                class="form-select select2 editable select-pasca">
                                                <option {{ $pasca_perencanaan->vendor == 'Vendor' ? 'selected' : '' }}
                                                    value="Vendor">Vendor</option>
                                                <option {{ $pasca_perencanaan->vendor == 'Internal' ? 'selected' : '' }}
                                                    value="Internal">Internal</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Anggota Tim
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control editable" disabled
                                                value="{{ $pasca_perencanaan->anggota_tim }}" id="input_anggota_tim">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Tanggal Mulai
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" disabled
                                                value="{{ \Carbon\Carbon::parse($pasca_perencanaan->tanggal_mulai)->isoFormat('D MMMM YYYY') }}"
                                                id="input_tanggal_mulai">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Tanggal Selesai
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control editable input-pasca" disabled
                                                value="{{ \Carbon\Carbon::parse($pasca_perencanaan->tanggal_selesai)->isoFormat('D MMMM YYYY') }}"
                                                id="input_tanggal_selesai">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="inputPassword" class="col-sm-4 col-form-label ">Durasi Pengerjaan
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control input-pasca" disabled
                                                value="{{ $month_count }} Bulan" id="input_durasi_pengerjaan">
                                        </div>
                                    </div>
                                    {{-- @if ($pasca_perencanaan->nama_vendor != null) --}}
                                    <div class="mb-3 row d-none" id="div_input_vendor">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Nama Vendor
                                            <strong><code>*</code></strong></label>
                                        <div class="col-sm-8">
                                            <select name="nama_vendor" disabled
                                                class="form-select select2 editable select-pasca" id="nama_vendor">
                                                @foreach ($all_vendor as $item)
                                                    <option
                                                        {{ $pasca_perencanaan->nama_vendor == $item->id ? 'selected' : '' }}
                                                        value="{{ $item->id }}">{{ $item->nama_vendor }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    {{-- @endif --}}
                                    {{-- @if ($pasca_perencanaan->nama_vendor == null) --}}
                                    <div class="mb-3 row d-none" id="div_input_developer">
                                        <label for="inputPassword" class="col-sm-4 col-form-label">Nama Developer
                                            <strong><code>*</code></strong>
                                        </label>
                                        <div class="col-sm-8">
                                            <select name="nama_developer[]"
                                                class="form-select select2 editable select-pasca" id="nama_developer"
                                                multiple disabled>
                                                @foreach ($all_internal as $item)
                                                    @php
                                                        $internalIds = explode(',', $pasca_perencanaan->internal_id);
                                                        $isSelected = in_array($item->id, $internalIds);
                                                    @endphp
                                                    <option {{ $isSelected ? 'selected' : '' }}
                                                        value="{{ $item->id }}">{{ $item->nama_internal }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    {{-- @endif --}}

                                    @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                                        <div class="mb-4 mt-5 pt-3 row">
                                            <div class="col-sm-12 text-center">
                                                <button class="btn btn-warning btn-edit_pasca_perencanaan">
                                                    <i class="fas fa-edit px-1"></i>
                                                    Edit Data
                                                </button>
                                            </div>
                                            <div class="col-sm-12 text-center">
                                                <button class="btn btn-danger btn-cancel_pasca_perencanaan d-none mx-4">
                                                    <i class="fas fa-times px-1"></i>
                                                    Batal
                                                </button>
                                                <button class="btn btn-primary btn-save_pasca_perencanaan d-none mx-4">
                                                    <i class="fas fa-save px-1"></i>
                                                    Simpan Data
                                                </button>
                                            </div>
                                        </div>
                                    @endif
                                </div>


                                {{-- this panel timeline --}}
                                @include('pasca_perencanaan.timeline')
                                {{-- end panel timeline --}}

                                {{-- this panel upload dokumen --}}
                                @include('pasca_perencanaan.upload_dokumen')
                                {{-- end panel upload dokumen --}}

                                {{-- this panel progres mingguan --}}
                                @include('pasca_perencanaan.progress_mingguan')
                                {{-- end panel progres mingguan --}}

                                @include('pasca_perencanaan.scurve')
                                {{-- this panel upload --}}
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
        @include('pasca_perencanaan.editActivity')
    @endif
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
        let id = $('#id_pasca').val();
        let simpan_ba = document.getElementById("btn-submit_file");
        var jumlah_column = 0;
        var count_row = 0;


        $(document).ready(function() {
            $('.btn-back-pasca').on('click', function() {
                window.location.href = "{{ route('pasca-perencanaan.aplikasi') }}";
                // clear activeTab in localStorage
                localStorage.removeItem('activeTab');
            });

            $('.select-pasca').select2();

            // cek vendor
            if ('{{ $pasca_perencanaan->nama_vendor }}' != '') {
                $('#div_input_vendor').removeClass('d-none');
                $('#div_input_developer').addClass('d-none');
            } else {
                $('#div_input_vendor').addClass('d-none');
                $('#div_input_developer').removeClass('d-none');
            }

            // cek jumlah bobot
            var cek_bobot = {{ $cek_bobot }};
            if (cek_bobot != 100) {
                $('#progress_mingguan').addClass('d-none');
                $('#upload_ba').addClass('d-none');
                $('#weight_factor').addClass('d-none');
                // open tab timeline
                $('.nav-tabs a').removeClass('active');
                $('.nav-item a[href="#tab_on_progres"]').addClass('active');
                $('.tab-pane').removeClass('active');
                $('.tab-pane').removeClass('show');
                $('#tab_on_progres').addClass('active');
                $('#tab_on_progres').addClass('show');
                tab_value(2);
                $('#alert_bobot_not_100').removeClass('d-none');
            }

            // edit data
            $('.btn-edit_pasca_perencanaan').on('click', function() {
                $('.btn-edit_pasca_perencanaan').addClass('d-none');
                $('.btn-cancel_pasca_perencanaan').removeClass('d-none');
                $('.btn-save_pasca_perencanaan').removeClass('d-none');
                $('.editable').removeAttr('disabled');
                var tanggal_mulai = new Date('{{ $pasca_perencanaan->tanggal_mulai }}');
                var tanggal_selesai = new Date('{{ $pasca_perencanaan->tanggal_selesai }}');
                $('#input_tanggal_mulai').datepicker({
                    format: 'dd MM yyyy',
                    autoclose: true,
                    todayHighlight: true,
                });
                $('#input_tanggal_mulai').datepicker('setDate', tanggal_mulai);
                $('#input_tanggal_selesai').datepicker({
                    format: 'dd MM yyyy',
                    autoclose: true,
                    todayHighlight: true,
                });
                $('#input_tanggal_selesai').datepicker('setDate', tanggal_selesai);
                $('#nama_developer').removeAttr('disabled');
            })

            // on change tanggal selesai
            $('#input_tanggal_selesai').on('change', function() {
                var tanggal_mulai = new Date($('#input_tanggal_mulai').val());
                var tanggal_selesai = new Date($('#input_tanggal_selesai').val());
                if (tanggal_mulai > tanggal_selesai) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Tanggal selesai tidak boleh kurang dari tanggal mulai!',
                    })
                    $('#input_tanggal_selesai').datepicker('setDate', tanggal_mulai);
                }

                // set durasi pengerjaan bulan
                var selisihBulan = (tanggal_selesai.getFullYear() - tanggal_mulai.getFullYear()) * 12 + (
                    tanggal_selesai.getMonth() - tanggal_mulai.getMonth());
                // Memeriksa selisih tanggal dalam bulan terakhir
                if (tanggal_selesai.getDate() < tanggal_mulai.getDate()) {
                    selisihBulan--;
                }
                $('#input_durasi_pengerjaan').val(selisihBulan + ' bulan');
            })

            // on change input_vendor
            $('#input_vendor').on('change', function() {
                var vendor = $('#input_vendor').val();
                if (vendor == 'Vendor') {
                    $('#div_input_vendor').removeClass('d-none');
                    $('#div_input_developer').addClass('d-none');
                } else {
                    $('#div_input_vendor').addClass('d-none');
                    $('#div_input_developer').removeClass('d-none');
                }
            })

            // batal edit data
            $('.btn-cancel_pasca_perencanaan').on('click', function() {
                $('.btn-edit_pasca_perencanaan').removeClass('d-none');
                $('.btn-cancel_pasca_perencanaan').addClass('d-none');
                $('.btn-save_pasca_perencanaan').addClass('d-none');
                $('.editable').attr('disabled', 'disabled');
                $('#input_tanggal_mulai').datepicker('destroy');
                $('#input_tanggal_selesai').datepicker('destroy');
                $('#nama_developer').attr('disabled', 'disabled');
                // reset value
                $('#input_nama_aplikasi').val('{{ $perencanaan->nama_aplikasi }}');
                $('#input_jenis_aplikasi').val('{{ $perencanaan->type_aplikasi }}').trigger('change');
                $('#input_status').val('{{ $pasca_perencanaan->status }}').trigger('change');
                $('#input_bpo').val('{{ $pasca_perencanaan->stackholder }}').trigger('change');
                $('#input_ba').val('{{ $pasca_perencanaan->ba }}').trigger('change');
                $('#input_pm').val('{{ $pasca_perencanaan->pm }}').trigger('change');
                $('#input_qa').val('{{ $pasca_perencanaan->qa }}').trigger('change');
                $('#input_vendor').val('{{ $pasca_perencanaan->vendor }}').trigger('change');
                $('#input_anggota_tim').val('{{ $pasca_perencanaan->anggota_tim }}');
                $('#input_tanggal_mulai').val(
                    '{{ \Carbon\Carbon::parse($pasca_perencanaan->tanggal_mulai)->isoFormat('D MMMM YYYY') }}'
                );
                $('#input_tanggal_selesai').val(
                    '{{ \Carbon\Carbon::parse($pasca_perencanaan->tanggal_selesai)->isoFormat('D MMMM YYYY') }}'
                );
                $('#input_durasi_pengerjaan').val('{{ $month_count }} bulan');
                if ('{{ $pasca_perencanaan->nama_vendor }}' != '') {
                    $('#input_nama_vendor').val('{{ $pasca_perencanaan->nama_vendor }}');
                } else {
                    var selectedId = "{{ $pasca_perencanaan->internal_id }}";
                    // Split the selectedIds string into an array
                    var idsArray = selectedId.split(',');

                    // Set the selected options in the select2 multiple select
                    $('#nama_developer').val(idsArray).trigger('change');
                }
            })

            // save data
            $('.btn-save_pasca_perencanaan').on('click', function() {
                var id_pasca = $('#id_pasca').val();
                var nama_aplikasi = $('#input_nama_aplikasi').val();
                var jenis_aplikasi = $('#input_jenis_aplikasi').val();
                var status = $('#input_status').val();
                var bpo = $('#input_bpo').val();
                var ba = $('#input_ba').val();
                var pm = $('#input_pm').val();
                var qa = $('#input_qa').val();
                var vendor = $('#input_vendor').val();
                var anggota_tim = $('#input_anggota_tim').val();
                var tanggal_mulai = $('#input_tanggal_mulai').val();
                var tanggal_selesai = $('#input_tanggal_selesai').val();
                var durasi_pengerjaan = $('#input_durasi_pengerjaan').val();
                var nama_vendor = $('#nama_vendor').val();
                var nama_developer = $('#nama_developer').val();
                var url = '/pasca-perencanaan-update';

                if ('{{ $pasca_perencanaan->vendor }}' != vendor) {
                    Swal.fire({
                        title: 'Anda merubah jenis pengadaan!',
                        text: "Apakah anda yakin ingin merubah jenis pengadaan?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Simpan!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            sendAjaxRequest(url);
                        }
                    });
                } else {
                    sendAjaxRequest(url);
                }

                function sendAjaxRequest(url) {
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            id_pasca: id_pasca,
                            nama_aplikasi: nama_aplikasi,
                            jenis_aplikasi: jenis_aplikasi,
                            status: status,
                            bpo: bpo,
                            ba: ba,
                            pm: pm,
                            qa: qa,
                            vendor: vendor,
                            anggota_tim: anggota_tim,
                            tanggal_mulai: tanggal_mulai,
                            tanggal_selesai: tanggal_selesai,
                            durasi_pengerjaan: durasi_pengerjaan,
                            vendor_id: nama_vendor,
                            internal_id: nama_developer,
                            _token: '{{ csrf_token() }}'
                        },
                        beforeSend: function() {
                            Swal.fire({
                                title: 'Mohon tunggu!',
                                html: 'Sedang memproses permintaan anda.<br/><br/><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>',
                                showConfirmButton: false,
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                allowEnterKey: false
                            });
                        },
                        success: function(data) {
                            if (data.status == true) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: 'Data berhasil disimpan!',
                                    showConfirmButton: false,
                                    timer: 2000
                                }).then(function() {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: 'Data gagal disimpan!',
                                    showConfirmButton: false,
                                    timer: 2000
                                });
                            }
                        },
                        error: function(data) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: data.message,
                                showConfirmButton: false,
                                timer: 2000
                            });
                        }
                    });
                }
            });

        })

        $(document).ready(function() {
            var cek_bobot = {{ $cek_bobot }};
            if (cek_bobot != 100) {
                $('#progress_mingguan').addClass('d-none');
                $('#upload_ba').addClass('d-none');
                $('#weight_factor').addClass('d-none');
                // open tab timeline
                $('.nav-tabs a').removeClass('active');
                $('.nav-item a[href="#tab_on_progres"]').addClass('active');
                $('.tab-pane').removeClass('active');
                $('.tab-pane').removeClass('show');
                $('#tab_on_progres').addClass('active');
                $('#tab_on_progres').addClass('show');
                tab_value(2);
                $('#alert_bobot_not_100').removeClass('d-none');
            }
        })

        function tab_value(params) {
            $('#kode_tab').val(params);
            if (params == 1) {

            } else if (params == 2) {
                $(document).ready(function() {
                    if ($('#table_perencanaan').length) {
                        tableapproval.ajax.reload();
                        tableapproval.columns.adjust().draw();
                        destroyTimeColumn();
                        addTimeColumn();
                        table_timeline.ajax.reload(function_timeline);
                        // table_timeline.columns.adjust().draw();
                    } else {
                        $('.t_per').attr('id', 'table_perencanaan');
                        addTimeColumn();
                        tableperencanaan();
                        table_timeline();
                    }
                })
            } else if (params == 3) {
                $(document).ready(function() {
                    if ($('#table_upload').length) {
                        tableupload.ajax.reload();
                        tableupload.columns.adjust().draw();
                    } else {
                        $('.t_upl').attr('id', 'table_upload');
                        tableupload();
                    }
                })
            } else if (params == 4) {
                $(document).ready(function() {
                    if ($('#table_progres').length) {
                        tableprogres.ajax.reload();
                        // tableprogres.columns.adjust().draw();
                    } else {
                        $('.t_prog').attr('id', 'table_progres');
                        tableprogres();
                    }
                })
            } else if (params == 5) {
                $(document).ready(function() {
                    // cek if chart exist
                    if ($('#chart_scurve').length) {
                        $('#btn_reload_scurve').click(function() {
                            $.ajax({
                                url: "{{ route('pasca-perencanaan.getSCurve') }}",
                                type: 'post',
                                beforeSend: function() {
                                    // add new div with z-index and position fixed to just cover the chart
                                    $('#chart_scurve').append(
                                        '<div id="loader" style="z-index: 10; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255, 255, 255, 0.8) url(\'{{ asset('assets/images/loader.gif') }}\') 60% 50% no-repeat;"></div>'
                                    );
                                },
                                data: {
                                    "_token": "{{ csrf_token() }}",
                                    "id_pasca_perencanaan": id_pasca_perencanaan
                                },
                                dataType: 'json',
                                success: function(data) {
                                    // remove loader
                                    $('#loader').remove();
                                    scurve_chart.series[0].setData(data.rencana_cumulative);
                                    scurve_chart.series[1].setData(data.realisasi_cumulative);
                                    scurve_chart.series[2].setData(data.deviasi_cumulative);
                                }
                            });
                        });
                    } else {
                        $('.scurve_chart').attr('id', 'chart_scurve');
                        scurve_chart();
                    }
                })
            }
        }

        $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
            localStorage.setItem('activeTab', $(e.target).attr('href'));
        });
        var activeTab = localStorage.getItem('activeTab');
        if (activeTab) {
            $('.nav-tabs a').removeClass('active');
            $('.nav-item a[href="' + activeTab + '"]').addClass('active');
            $('.tab-pane').removeClass('active');
            $('.tab-pane').removeClass('show');
            $(activeTab).addClass('active');
            $(activeTab).addClass('show');
            if (activeTab == '#tap_sedang_dikerjakan') {
                tab_value(1);
            } else if (activeTab == '#tab_on_progres') {
                tab_value(2);
            } else if (activeTab == '#tab_upload_dokumen') {
                tab_value(3);
            } else if (activeTab == '#tab_progress_mingguan') {
                tab_value(4);
            } else if (activeTab == '#tab_weight_factor') {
                tab_value(5);
            }
        } else {
            tab_value(1);
        }

        function changeTanggaltoWeek(selector, input) {
            var tanggal = selector.val();
            var tgl_modified = tanggal.split(', ');
            var tgl_year = tgl_modified[0];
            var tgl_week = tgl_year.split(' ');
            var tgl = tgl_week[0];
            var month = tgl_week[1];
            var year = tgl_modified[1];
            if (tgl <= 7) {
                week = 1;
            } else if (tgl <= 14) {
                week = 2;
            } else if (tgl <= 21) {
                week = 3;
            } else {
                week = 4;
            }
            var tanggal = tgl + ' ' + month + ', ' + year + ' - Week ' + week;
            input.html("<i class='bx bx-calendar'></i> " + tanggal);
        }
    </script>
@endsection
