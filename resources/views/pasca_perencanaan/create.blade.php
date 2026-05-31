@extends('layouts.app')
@section('content')
    <style>
        .dt-buttons {
            /* float: right; */
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #198754;
            color: white;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: white;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            color: white;
        }

        .select2-container--default .select2-selection--single {
            border: 1px solid #ced4da;
            border-radius: .25rem;
        }

        .select2 .select2-container {
            width: 100% !important;
        }
    </style>
    <div class="main-content">
        {!! Toastr::message() !!}
        <div class="page-content">
            <div class="container-fluid">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Create Pasca Perencanaan</h4>
                </div>
                <div class="row">
                    <div class="card">
                        <div class="card_body p-4">
                            <input type="hidden" name="id" value="{{ $id }}" id="id">
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Nama Aplikasi
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    {{-- <input type="text" disabled class="form-control" name='nama' value="{{$perencanaan->nama_aplikasi}}" id="inputNama"> --}}
                                    <textarea name="nama" id="nama" disabled rows="3" class="form-control">{{ $perencanaan->nama_aplikasi }}</textarea>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Jenis Aplikasi
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select name="jenis_aplikasi" disabled class="form-control select2" id="jenis_aplikasi">
                                        <option {{ $perencanaan->type_aplikasi == 1 ? 'selected' : '' }} value="1">
                                            Aplikasi
                                            Website</option>
                                        <option {{ $perencanaan->type_aplikasi == 2 ? 'selected' : '' }} value="2">
                                            Aplikasi
                                            Mobile</option>
                                        <option {{ $perencanaan->type_aplikasi == 3 ? 'selected' : '' }} value="3">
                                            Aplikasi
                                            Website dan Mobile</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Status
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select name="status1" class="form-select select2" id="status1">
                                        <option value="">Pilih Status</option>
                                        <option value="Baru" selected>Baru</option>
                                        <option value="Enhancement">Enhancement</option>
                                        <option value="Change Request">Change Request</option>
                                        <option value="Carry Over">Carry Over</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Stackholder
                                    <strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select name="bpo" class="form-control select2" id="bpo">
                                        <option value="">Pilih Stackholder</option>
                                        @foreach ($bpo as $item)
                                            <option value="{{ $item->unitId }}">{{ $item->unitName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">BA TI
                                    PG<strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select name="ba" class="form-control select2" id="ba">
                                        <option value="">Pilih BA TI PG</option>
                                        @foreach ($ba_ti as $item)
                                            <option value="{{ $item->nik }}">{{ $item->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Project
                                    Manager<strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select name="pm" class="form-control select2" id="pm">
                                        <option value="">Pilih PM</option>
                                        @foreach ($pm as $item)
                                            <option value="{{ $item->nik }}">{{ $item->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Quality
                                    Assurance<strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select name="qa" class="form-control select2" id="qa">
                                        <option value="">Pilih QA</option>
                                        @foreach ($qa as $item)
                                            <option value="{{ $item->nik }}">{{ $item->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Jenis
                                    Pengadaan<strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select name="vendor" class="form-select select2" id="vendor">
                                        <option value="">Pilih Jenis Pengadaan</option>
                                        <option value="Internal">Internal</option>
                                        <option value="Vendor">Vendor</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Anggota
                                    Tim<strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <input class="form-control" type="text" name="anggota_tim" id="anggota_tim"
                                        placeholder="3-6">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Tanggal
                                    Mulai<strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <div class="input-group" id="datepicker2">
                                        <input type="text" class="form-control" placeholder="dd M, yyyy"
                                            data-date-format="dd M, yyyy" data-date-container='#datepicker2'
                                            data-provide="datepicker" data-date-autoclose="true" name="tanggal_mulai"
                                            id="tanggal_mulai">

                                        <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                    </div><!-- input-group -->
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Tanggal
                                    Selesai<strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <div class="input-group" id="datepicker2">
                                        <input type="text" class="form-control" placeholder="dd M, yyyy"
                                            data-date-format="dd M, yyyy" data-date-container='#datepicker2'
                                            data-provide="datepicker" data-date-autoclose="true" name="tanggal_selesai"
                                            id="tanggal_selesai">

                                        <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                    </div><!-- input-group -->
                                </div>
                            </div>
                            <div class="mb-3 row d-none" id="select_vendor">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Nama
                                    Vendor<strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select name="vendor_id" class="form-control select2" id="vendor_id">
                                        <option value="">Pilih Vendor</option>
                                        @foreach ($vendor as $item)
                                            <option value="{{ $item->id }}">{{ $item->nama_vendor }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row" id="select_internal">
                                <label for="inputPassword" class="col-sm-4 col-form-label">Nama
                                    Developer<strong><code>*</code></strong></label>
                                <div class="col-sm-8">
                                    <select name="internal_id[]" class="form-control select2" id="internal_id"
                                        multiple="multiple">
                                        <option value="">Pilih Developer</option>
                                        @foreach ($internal as $item)
                                            <option value="{{ $item->id }}">{{ $item->nama_internal }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center">
                                <a href="{{ route('pasca-perencanaan.aplikasi') }}"
                                    class="btn btn-secondary font-weight-bold m-4"><i
                                        class="fa fa-times p-1"></i>Cancel</a>
                                <button class="btn btn-primary font-weight-bold m-4 btn-create-pasca"><i
                                        class="fa fa-save p-1"></i>Save Changes</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (session('error'))
            <script>
                $(document).ready(function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Data Gagal Disimpan!',
                    })
                });
            </script>
        @endif

        @include('layouts.footer')
    @endsection
    @section('js')
        <script>
            $(document).ready(function() {
                $("#vendor").change(function() {
                    var vendor = $(this).val();
                    if (vendor == "Vendor") {
                        $("#select_vendor").removeClass("d-none");
                        $("#select_internal").addClass("d-none");
                        $('#vendor_id').select2({
                            placeholder: 'Pilih Vendor',
                            allowClear: true
                        });
                    } else {
                        $("#select_vendor").addClass("d-none");
                        $("#select_internal").removeClass("d-none");
                        $('#internal_id').select2({
                            placeholder: 'Pilih Developer',
                        });
                    }
                });

                $('.select2').select2({
                    placeholder: 'Pilih',
                });

                $(document).on('click', '.btn-create-pasca', function() {
                    // take all the inputs and select value
                    var id = $("#id").val();
                    var status1 = $("#status1").val();
                    var bpo = $("#bpo").val();
                    var ba = $("#ba").val();
                    var pm = $("#pm").val();
                    var qa = $("#qa").val();
                    var anggota_tim = $("#anggota_tim").val();
                    var tanggal_mulai = $("#tanggal_mulai").val();
                    var tanggal_selesai = $("#tanggal_selesai").val();
                    var vendor = $("#vendor").val();
                    var vendor_id = $("#vendor_id").val();
                    var internal_id = $("#internal_id").val();
                    // check if the value is null or not
                    if (id == '' || id == null) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Form tidak valid!, Silahkan Kembali Ke Halaman Sebelumnya',
                        })
                        return false;
                    }
                    if (status1 == '' || bpo == '' || ba == '' || pm == '' || qa == '' || anggota_tim == '' ||
                        tanggal_mulai == '' || tanggal_selesai == '' || vendor == '') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Data Tidak Boleh Kosong!',
                        })
                        return false;
                    }
                    if (vendor == "Vendor") {
                        if (vendor_id == "") {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Data Tidak Boleh Kosong!',
                            })
                            return false;
                        }
                    } else {
                        if (internal_id == "") {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Data Tidak Boleh Kosong!',
                            })
                            return false;
                        }
                    }
                    if (new Date(tanggal_mulai) > new Date(tanggal_selesai)) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Tanggal Selesai Tidak Boleh Lebih Kecil Dari Tanggal Mulai!',
                        })
                        return false;
                    }
                    $.ajax({
                        url: "{{ route('pasca-perencanaan.simpan') }}",
                        type: "POST",
                        data: {
                            "_token": "{{ csrf_token() }}",
                            id: id,
                            status1: status1,
                            bpo: bpo,
                            ba: ba,
                            pm: pm,
                            qa: qa,
                            anggota_tim: anggota_tim,
                            tanggal_mulai: tanggal_mulai,
                            tanggal_selesai: tanggal_selesai,
                            vendor: vendor,
                            vendor_id: vendor_id,
                            internal_id: internal_id,
                        },
                        beforeSend: function() {
                            $(".btn-create-pasca").attr("disabled", true);
                            $(".btn-create-pasca").html(
                                `<i class="fa fa-spinner fa-spin"></i> Loading ...`);
                        },
                        success: function(response) {
                            $(".btn-create-pasca").attr("disabled", false);
                            $(".btn-create-pasca").html(
                                `<i class="fa fa-save p-1"></i>Save Changes`);
                            if (response.status == true) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: response.message,
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.href =
                                            "{{ route('pasca-perencanaan.aplikasi') }}";
                                    }
                                })
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: response.message,
                                })
                            }
                        },
                        error: function(xhr) {
                            $(".btn-create-pasca").attr("disabled", false);
                            $(".btn-create-pasca").html(
                                `<i class="fa fa-save p-1"></i>Save Changes`);
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: xhr.responseJSON.message,
                            })
                        }
                    });
                });
            });
        </script>
    @endsection
