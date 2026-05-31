<style>
    .textarea_input {
        resize: none;
        overflow: hidden;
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

    .scroller {
        height: 1px;
    }

    .scroll-wrapper1 {
        border: none;
        overflow-x: auto;
        overflow-y: hidden;
    }

    .scroll-wrapper2 {
        overflow-x: auto;
    }

    .scroller2 {
        height: 1px;
    }

    .scroll-wrapper3 {
        border: none;
        overflow-x: auto;
        overflow-y: hidden;
    }

    .scroll-wrapper4 {
        overflow-x: auto;
    }

    .scroller3 {
        height: 1px;
    }

    .scroll-wrapper5 {
        border: none;
        overflow-x: auto;
        overflow-y: hidden;
    }

    .scroll-wrapper6 {
        overflow-x: auto;
    }

    table.dataTable {
        clear: both;
        margin-top: 0px !important;
        margin-bottom: 0px !important;
        max-width: none !important;
        border-collapse: separate !important;
        /* width: 3000px !important; */
    }

    .table {
        /* width: 3000px !important; */
    }

    table.dataTable>thead>tr>th {
        text-align: center;
    }

    /* .sticky-left {
             position:-webkit-sticky;position:sticky;top:0px;left:0px;opacity: 1;background: rgb(255,255,255);
         }
         th.sticky-left {
             z-index:9;
         } */
    .dtfh-floatingparenthead {
        top: 70px !important;
        overflow-x: auto !important;
        display: block !important;
        height: max-content !important;
        background-color: #ffffff !important;
        box-shadow: 0 1px 1px rgba(0, 0, 0, .05) !important;
    }

    .dt-buttons .btn-group .flex-wrap {
        margin-bottom: 1.5rem !important;
    }

    #table_progres_filter {
        display: none !important;
    }

    .dot {
        height: 5px;
        width: 5px;
        margin-right: 10px;
        background-color: #ff0000;
        border-radius: 50%;
        display: inline-block;
    }
</style>
<div class="tab-pane fade" id="tab_progress_mingguan" role="tabpanel">
    <h4 class="card-title" style="margin-bottom: 30px">Progres Mingguan</h4>
    <div class="row">
        <div class="col-sm-12"></div>
        <div class="col-sm-12">
            <div class="card text-right">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <button class="btn btn-sm btn-info float-end" id="btn_view_progres"><i
                                    class="bx bx-revision"></i> Reload</button>
                            <h4 class="mb-3">Progres Aplikasi</h4>
                            <div class="mb-4" style="background-color: rgba(128, 128, 128, 0.562)">
                                <div class="progress-bar progress-bar-striped bg-primary progress-bar-animated"
                                    role="progressbar" style="width: {{ $progress }}%;"
                                    aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"
                                    id="progres_aplikasi">{{ $progress }}%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                <div class="row">
                    <div class="col-sm-12">
                        <button type="button" class="btn btn-primary btn-sm mb-4 mx-2 float-end" data-bs-toggle="modal"
                            data-bs-target="#tambah_progres" id="btn_tambah_progres">
                            <i class="fas fa-plus"></i> Tambah Progres
                        </button>
                    </div>
                </div>
            @endif
            <div class='table-responsive'>
                <table class="table table-bordered table-striped t_prog" style="width: 3030px">
                    <thead>
                        <tr style="text-align: center">
                            <th scope="col">No</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Bulan</th>
                            <th scope="col">Minggu</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Keterangan Progres</th>
                            <th scope="col">Rencana Progres Selanjutnya</th>
                            <th scope="col">Status</th>
                            <th scope="col">PIC</th>
                            <th scope="col">Progres</th>
                            <th scope="col">Aksi</th>
                        </tr>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col" data-type="select" data-name="kategori"></th>
                            <th scope="col" data-type="month"></th>
                            <th scope="col" data-type="select" data-name="minggu"></th>
                            <th scope="col" data-type="date"></th>
                            <th scope="col" data-type="text"></th>
                            <th scope="col" data-type="text"></th>
                            <th scope="col" data-type="select" data-name="status"></th>
                            <th scope="col"></th>
                            <th scope="col" data-type="text"></th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="tambah_progres" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <input type="hidden" value="{{ $id_pasca }}" id="id_pasca_progres_input">
    <form id="form_upload_progres">
        <input type="hidden" value="" id="id_progress">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content" style="min-height: 60vh">
                <div class="modal-header">
                    <h5 class="modal-title" id="title-modal-tambah">Tambah Progres</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="alert alert-primary fade show" role="alert" id="alert_progres">
                            <i class="mdi mdi-bullseye-arrow me-2"></i>
                            <strong>Info!</strong> Rencana progres hari ini adalah <strong><code>0</code></strong>
                        </div>
                        <div class="mb-3 row">
                            <label for="nama_pic"
                                class="col-sm-4 col-form-label">Kategori<strong><code>*</code></strong></label>
                            <div class="col-sm-8">
                                <select class="form-select select2" name="kategori_progres"
                                    id="kategori_progres_input" autocomplete="new-kategori">
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($kategori as $item)
                                        <option value="{{ $item->id }}">{{ $item->nama_activity }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="inputPassword" class="col-sm-4 col-form-label"> Keterangan
                                Progres<strong><code>*</code></strong></label>
                            <div class="col-sm-8">
                                <textarea name="keterangan_progress" required class="form-control textarea_input" id="keterangan_progres_input"
                                    rows="1" oninput="autowidth_textarea(this)" maxlength="255"></textarea>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="inputPassword" class="col-sm-4 col-form-label"> Rencana Progres
                                Selanjutnya<strong><code>*</code></strong></label>
                            <div class="col-sm-8">
                                <textarea name="rencana_progress" required class="form-control textarea_input" id="rencana_progress_input"
                                    rows="1" oninput="autowidth_textarea(this)" maxlength="255"></textarea>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="nama_pic"
                                class="col-sm-4 col-form-label">Status<strong><code>*</code></strong></label>
                            <div class="col-sm-8">
                                <select class="form-select status_progres select2" name="status_progres"
                                    id="status_progres_input">
                                    <option value="">Pilih Status</option>
                                    <option value="Tepat Waktu">Tepat Waktu</option>
                                    <option value="Berpotensi Terlambat">Berpotensi Terlambat</option>
                                    <option value="Melebihi Batas">Melebihi Batas</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="tanggal" class="col-sm-4 col-form-label">Tanggal
                                <strong><code>*</code></strong></label>
                            <div class="col-sm-8">
                                <div class="input-group" id="datepicker2">
                                    <input type="text" class="form-control" placeholder="dd M, yyyy"
                                        data-date-format="dd M, yyyy" data-date-container='#datepicker2'
                                        data-provide="datepicker" data-date-autoclose="true"
                                        name='tanggal_progres_input' value="" id="tanggal_progres_input">

                                    <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                </div><!-- input-group -->
                                <label class="form-text px-1" style="color: #198754" id="label_week"></label>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="nama_pic" class="col-sm-4 col-form-label">Nama
                                PIC<strong><code>*</code></strong></label>
                            <div class="col-sm-8">
                                <select class="form-select nama_pic select2" name="nama_pic[]"
                                    id="nama_pic_progres_input" multiple="multiple">
                                    <optgroup label="Project Manager">
                                        <option value="{{ $pasca_perencanaan->nik_pm }}_pm">
                                            {{ $pasca_perencanaan->nama_pm }}</option>
                                    </optgroup>
                                    <optgroup label="Business Analyst">
                                        <option value="{{ $pasca_perencanaan->nik_ba }}_ba">
                                            {{ $pasca_perencanaan->nama_ba }}</option>
                                    </optgroup>
                                    <optgroup label="Stackholder">
                                        <option value="{{ $pasca_perencanaan->unitName }}_bpo">
                                            {{ $pasca_perencanaan->unitName }}</option>
                                    </optgroup>
                                    <optgroup label="Quality Assurance">
                                        <option value="{{ $pasca_perencanaan->nik_qa }}_qa">
                                            {{ $pasca_perencanaan->nama_qa }}</option>
                                    </optgroup>
                                    @if ($pasca_perencanaan->vendor_id != null)
                                        <optgroup label="Vendor">
                                            <option value="{{ $pasca_perencanaan->vendor_id }}_vendor">
                                                {{ $pasca_perencanaan->nama_vendor }}</option>
                                        </optgroup>
                                    @else
                                        <optgroup label="Internal">
                                            @foreach ($internal as $item)
                                                <option value="{{ $item->id }}_internal">
                                                    {{ $item->nama_internal }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="mb-1 row">
                            <label for="progres_bar"
                                class="col-sm-4 col-form-label">Progres<strong><code>*</code></strong></label>
                            <div class="col-sm-6">
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="progress"
                                        id="progres_input" min="0" max="100">
                                    <div class="input-group-text text-white" style="background-color: #198754">%</div>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                {{-- button calculate --}}
                                <button type="button" class="btn btn btn-primary" id="btn_calculate"
                                    style="background-color: #198754;"><i class="bx bx-calculator"></i>
                                    Hitung</button>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-sm-4"></div>
                            <div class="col-sm-8">
                                <div class="mb-1">
                                    <label for="" class="col-form-label">Total progress sampai saat ini
                                        :</label>
                                </div>
                                <div style="background-color: rgba(128, 128, 128, 0.562)">
                                    <div class="progress-bar progress-bar-striped bg-primary progress-bar-animated"
                                        id="progres_kategori" role="progressbar" style="width: 100%;"
                                        aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">Silahkan pilih
                                        kategori</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" id="btn_submit_progress" class="btn btn-primary" disabled><i
                            class="bx bxs-save"></i> Simpan</button>
                </div>
            </div>
        </div>
    </form>
</div>


<script>
    function autowidth_textarea(element) {
        element.style.height = "1px";
        element.style.height = (element.scrollHeight) + "px";
    }

    $(document).ready(function() {

        $('#btn_view_progres').on('click', function() {
            $.ajax({
                url: "{{ route('pasca-perencanaan.getProgressAplikasi') }}",
                type: "POST",
                data: {
                    id: $('#id_pasca').val(),
                    _token: "{{ csrf_token() }}",
                },
                beforeSend: function() {
                    $('#progres_aplikasi').css('width', '100%').attr(
                        'aria-valuenow', '100').text('Loading...');
                    $('#progres_aplikasi').removeClass('bg-primary').addClass('bg-warning');
                },
                success: function(data) {
                    $('#progres_aplikasi').removeClass('bg-warning').addClass('bg-primary');
                    $('#progres_aplikasi').css('width', data + '%').attr(
                        'aria-valuenow', data).text(data + '%');
                }
            })
        })
        // on modal show
        $('#btn_tambah_progres').on('click', function(e) {
            $('#title-modal-tambah').html('Tambah Progress')
            e.preventDefault();
            $('#btn_submit_progress').attr('disabled', true);
            var id_pasca = $('#id_pasca').val();
            $.ajax({
                url: "{{ route('pasca-perencanaan.getRencanaProgress') }}",
                type: "POST",
                data: {
                    id_pasca: id_pasca,
                    _token: "{{ csrf_token() }}"
                },
                success: function(data) {
                    if (data == '' || data == null || data == undefined) {
                        if (!$('#alert_progres').hasClass('d-none')) {
                            $('#alert_progres').addClass('d-none');
                        }
                    } else {
                        if ($('#alert_progres').hasClass('d-none')) {
                            $('#alert_progres').removeClass('d-none');
                        }
                        $('#alert_progres').html(
                            '<i class="mdi mdi-bullseye-arrow me-2"></i><strong>Info!</strong> Rencana progres hari ini adalah <strong>' +
                            data + '</strong>');
                    }
                    // Dapatkan tanggal hari ini dalam format objek JavaScript Date
                    var today = new Date();

                    // Buat objek untuk menyimpan nama bulan dalam format tiga huruf dan nomor bulan
                    var monthMap = {
                        0: "Jan",
                        1: "Feb",
                        2: "Mar",
                        3: "Apr",
                        4: "May",
                        5: "Jun",
                        6: "Jul",
                        7: "Aug",
                        8: "Sep",
                        9: "Oct",
                        10: "Nov",
                        11: "Dec"
                    };

                    // Dapatkan bulan saat ini dan konversi ke format tiga huruf
                    var monthNumber = today.getMonth();
                    var monthName = monthMap[monthNumber];

                    // Dapatkan hari dan tahun saat ini
                    var day = today.getDate();
                    var year = today.getFullYear();

                    // Buat string tanggal dengan format "01 Jan, 2023"
                    var dateString = ("0" + day).slice(-2) + " " + monthName + ", " + year;

                    // Set nilai input dengan string tanggal baru
                    $('#tanggal_progres_input').val(dateString);
                    changeTanggaltoWeek($('#tanggal_progres_input'), $('#label_week'));
                    $('#tambah_progres').modal('show');
                }
            });
        })


        $(document).on('click', '.btn-delete-progress', function() {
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
                            url: '/pasca-perencanaan/hapusProgress/', // the url where we want to POST
                            headers: {
                                "X-CSRF-TOKEN": token
                            },
                            data: {
                                id: $(this).data('id')
                            },
                            success: function(res) {
                                if (res == 1) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Data Berhasil dihapus!',
                                        showConfirmButton: false,
                                        timer: 1500
                                    });
                                    tableprogres.ajax.reload();
                                    tableprogres.columns.adjust().draw();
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

        //edit progress
        $(document).on("click", ".btn-edit-progress", function() {
            $("#title-modal-tambah").html("Edit Progress");
            $('#alert_progres').addClass('d-none');
            let id = $(this).data("id");
            $.ajax({
                url: "{{ route('pasca-perencanaan.editProgress') }}",
                type: "POST",
                data: {
                    id_progressmingguan: id,
                    _token: "{{ csrf_token() }}"

                },
                DataType: "JSON",
                headers: {
                    "X-CSRF-TOKEN": token
                },
                success: function(data) {
                    if (data.status == "success") {
                        $("#id_progress").val(data.data.id);
                        // $("#id_pasca_progres_input").val(data.data.id_pasca_perencanaan);
                        $("#kategori_progres_input").val(data.data.id_kategori).trigger(
                            'change');
                        $("#keterangan_progres_input").val(data.data.keterangan_progress);
                        $("#rencana_progress_input").val(data.data
                            .rencana_progress_selanjutnya);
                        $("#status_progres_input").val(data.data.status).trigger('change');
                        $("#tanggal_progres_input").val(data.data.tanggal);
                        $("#nama_pic_progres_input").val(data.data.pic).trigger('change');
                        $("#progres_input").val(data.data.progress);
                        changeTanggaltoWeek($('#tanggal_progres_input'), $('#label_week'));
                        // console.log(data.sum);
                        if (data.sum == 0) {
                            $('#progres_kategori').css('width', '100%').attr(
                                'aria-valuenow',
                                100).text('Belum ada progres');
                            $('#progres_kategori').removeClass('bg-warning').removeClass(
                                'bg-danger').removeClass('bg-success').removeClass(
                                'bg-primary');
                            $('#progres_kategori').addClass('bg-danger');
                        } else {
                            $('#progres_kategori').css('width', data.sum + '%').attr(
                                'aria-valuenow', data.sum).text(data.sum + '%');
                            $('#progres_kategori').removeClass('bg-warning').removeClass(
                                'bg-danger').removeClass('bg-success').removeClass(
                                'bg-primary');
                            $('#progres_kategori').addClass('bg-success');
                        }
                        $("#tambah_progres").modal("show");
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Data gagal diambil!',
                        });
                    }
                }
            })
        });

        $(document).on("click", "#btn-edit-tambah-progress", function() {
            let id = $("#id_progress").val();
            let id_pasca = $("#id_pasca_progres_input").val();
            let id_kategori = $("#kategori_progres_input").val();
            let tanggal = $("#tanggal_progres_input").val();
            let keterangan_progress = $("#keterangan_progres_input").val();
            let rencana_progress_selanjutnya = $("#rencana_progress_input").val();
            let status = $("#status_progres_input").val();
            let pic = $("#nama_pic_progres_input").val();
            let progress = $("#progres_input").val();


            if (nama_activity == "" || bulan == "" || minggu == "" || tanggal == "" ||
                keterangan_progress == "" || rencana_progress_selanjutnya == "" ||
                status == "" || pic == "" || progress == "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Data tidak boleh kosong!',
                });
            } else {
                $.ajax({
                    url: "{{ route('pasca-perencanaan.updateProgress') }}",
                    type: "POST",
                    data: {
                        id_progressmingguan: id_progressmingguan, //////bener taaa
                        nama_activity: nama_activity,
                        bulan: bulan,
                        minggu: minggu,
                        tanggal: tanggal,
                        keterangan_progress: keterangan_progress,
                        rencana_progress_selanjutnya: rencana_progress_selanjutnya,
                        status: status,
                        pic: pic,
                        progress: progress,


                    },
                    headers: {
                        "X-CSRF-TOKEN": token
                    },
                    beforeSend: function() {
                        $("#btn-edit-tambah-progress").html(
                            "<i class='fa fa-spinner fa-spin'></i> Loading");
                        $("#btn-edit-tambah-progress").prop("disabled", true);
                    },
                    success: function(data) {
                        if (data.status == "success") {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Data berhasil disimpan!',
                            });
                            $("#btn-edit-tambah-progress").html("Simpan");
                            $("#btn-edit-tambah-progress").prop("disabled", false);
                            $("#modal-edit-progress").modal("hide");
                            $("#btn_view_progres").click();
                            tableprogres.ajax.reload();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Data gagal disimpan!',
                            });
                            $("#btn-edit-tambah-progress").html("Simpan");
                            $("#btn-edit-tambah-progress").prop("disabled", false);
                        }
                    }
                });
            }
        })

        // if modal close, make all input empty in modal
        $('#tambah_progres').on('hidden.bs.modal', function() {
            // Reset form and hide alert
            $('#form_upload_progres')[0].reset();

            // Reset select2 fields
            $('#kategori_progres_input').val(null).trigger('change');
            $('#status_progres_input').val(null).trigger('change');
            $('#nama_pic_progres_input').val(null).trigger('change');
        });

        $('.select2').select2({
            width: '100%',
            dropdownParent: $('#tambah_progres'),
        });

        $('#tanggal_progres_input').on('change', function() { // mengambil input date
            changeTanggaltoWeek($('#tanggal_progres_input'), $('#label_week'));
        });


        $(document).on('change', '#kategori_progres_input', function() {
            if ($('#id_progress').val() == null || $('#id_progress').val() == "") {
                var id = $(this).val();
                if (id == '' || id == null) {
                    $('#progres_kategori').css('width', '100%').attr('aria-valuenow', '100').text(
                        'Silahkan pilih kategori');
                    $('#progres_kategori').removeClass('bg-warning').removeClass('bg-danger')
                        .removeClass('bg-success').removeClass('bg-primary');
                    $('#progres_kategori').addClass('bg-primary');
                    return false;
                }
                $.ajax({
                    url: "{{ route('pasca-perencanaan.getProgress') }}",
                    type: "POST",
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}"
                    },
                    beforeSend: function() {
                        $('#progres_kategori').css('width', '100%').attr('aria-valuenow',
                                '100')
                            .text('Loading...');
                        $('#progres_kategori').removeClass('bg-warning').removeClass(
                            'bg-danger').removeClass('bg-success').removeClass(
                            'bg-primary');
                        $('#progres_kategori').addClass('bg-warning');
                    },
                    success: function(data) {

                        if ($('#id_progress').val() == '' || $('#id_progress').val() ==
                            null || $('#id_progress').val() == undefined) {
                            $('#progres_input').val(0);
                            $('#keterangan_progres_input').val('');
                            $('#rencana_progress_input').val('');
                            $('#status_progres_input').val('');
                            $('#nama_pic_progres_input').val('').trigger('change');
                        }

                        if (data == 0) {
                            $('#progres_kategori').css('width', '100%').attr(
                                'aria-valuenow', 100).text('Belum ada progres');
                            $('#progres_kategori').removeClass('bg-warning').removeClass(
                                'bg-danger').removeClass('bg-success').removeClass(
                                'bg-primary');
                            $('#progres_kategori').addClass('bg-danger');
                        } else {
                            $('#progres_kategori').css('width', data + '%').attr(
                                'aria-valuenow', data).text(data + '%');
                            $('#progres_kategori').removeClass('bg-warning').removeClass(
                                'bg-danger').removeClass('bg-success').removeClass(
                                'bg-primary');
                            $('#progres_kategori').addClass('bg-success');
                        }
                        var new_value = Math.min(100 - data, $('#progres_input').val());
                        $('#progres_input').val(new_value);

                        if ('#progres_input'.val() < 0) {
                            $('#progres_input').val(0);
                        }

                        $('#progres_input').attr('max', 100 - data).attr('maxlength', 3 -
                            data.toString().length);
                    }
                });
            }
        });

        $(document).on('click', '#btn_calculate', function() {
            var progres = $('#progres_input').val();
            if (progres == "" || progres == null || progres <= 0) {
                progres = 0;
            }
            var id = $('#kategori_progres_input').val();
            var id_progress = $('#id_progress').val();
            if (id == "") {
                $('#progres_kategori').css('width', '100%').attr('aria-valuenow', '100').text(
                    'Silahkan pilih kategori');
                $('#progres_kategori').removeClass('bg-warning').removeClass('bg-danger').removeClass(
                    'bg-success').removeClass('bg-primary');
                $('#progres_kategori').addClass('bg-primary');
                return false;
            }
            $.ajax({
                url: "{{ route('pasca-perencanaan.getProgress') }}",
                type: "POST",
                data: {
                    id: id,
                    id_progress: id_progress,
                    _token: "{{ csrf_token() }}"
                },
                beforeSend: function() {
                    $('#progres_kategori').css('width', '100%').attr('aria-valuenow', '100')
                        .text('Loading...');
                    $('#progres_kategori').removeClass('bg-warning').removeClass(
                        'bg-danger').removeClass('bg-success').removeClass('bg-primary');
                    $('#progres_kategori').addClass('bg-warning');
                },
                success: function(data) {
                    var sum = 0;
                    sum = parseFloat(data) + parseFloat(progres);
                    if (sum == 0) {
                        sum = 100;
                        $('#progres_kategori').css('width', sum + '%').attr('aria-valuenow',
                            sum).text('Belum ada progres');
                        $('#progres_kategori').removeClass('bg-warning').removeClass(
                            'bg-danger').removeClass('bg-success').removeClass(
                            'bg-primary');
                        $('#progres_kategori').addClass('bg-danger');
                        $('#progres_input').val(0);
                    } else {
                        if (sum > 100) {
                            sum = 100;
                        }
                        $('#progres_kategori').css('width', sum + '%').attr('aria-valuenow',
                            sum).text(sum + '%');
                        $('#progres_kategori').removeClass('bg-warning').removeClass(
                            'bg-danger').removeClass('bg-success').removeClass(
                            'bg-primary');
                        $('#progres_kategori').addClass('bg-success');
                    }
                    var new_value = Math.min(100 - data, $('#progres_input').val());
                    $('#progres_input').val(new_value);
                    $('#progres_input').attr('max', 100 - data).attr('maxlength', 3 - data
                        .toString().length);
                    $('#btn_submit_progress').removeAttr('disabled');
                }
            });
        });

        $(document).on('keyup', '#progres_input', function() {
            $('#btn_submit_progress').attr('disabled', 'disabled');
        })

        $(document).on('click', '#btn_submit_progress', function(e) {
            e.preventDefault();
            //cek all input is not empty
            if ($('#kategori_progres_input').val() == '' || $('#keterangan_progres_input').val() ==
                '' || $('#rencana_progress_input').val() == '' || $('#status_progres_input').val() ==
                '' || $('#tanggal_progres_input').val() == '' || $('#nama_pic_progres_input').val() ==
                '' || $('#progres_input').val() == '') {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Silahkan lengkapi data terlebih dahulu!',
                });
                return false;
            }
            var id = $("#id_progress").val();
            var id_pasca = $('#id_pasca_progres_input').val();
            var kategori = $('#kategori_progres_input').val();
            var keterangan = $('#keterangan_progres_input').val();
            var rencana = $('#rencana_progress_input').val();
            var status = $('#status_progres_input').val();
            var tanggal = $('#tanggal_progres_input').val();
            var pic = $('#nama_pic_progres_input').val();
            var progres = $('#progres_input').val();
            var week = $('#label_week').text();
            if (progres <= 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Progres tidak boleh 0 atau kurang!',
                });
                return false;
            }
            if (id == '' || id == null || id == undefined) {
                var url = "{{ route('pasca-perencanaan.storeProgress') }}";
            } else {
                var url = "{{ route('pasca-perencanaan.updateProgress') }}";
            }

            $.ajax({
                url: url,
                type: "POST",
                data: {
                    id: id,
                    kategori: kategori,
                    keterangan: keterangan,
                    rencana: rencana,
                    status: status,
                    tanggal: tanggal,
                    pic: pic,
                    progres: progres,
                    week: week,
                    id_pasca: id_pasca,
                    _token: "{{ csrf_token() }}"
                },
                beforeSend: function() {
                    $('#btn_submit_progress').attr('disabled', 'disabled');
                    $('#btn_submit_progress').html(
                        '<i class="fa fa-spinner fa-spin"></i> Loading...');
                },
                success: function(data) {
                    $('#btn_submit_progress').removeAttr('disabled');
                    $('#btn_submit_progress').html('<i class="fa fa-save"></i> Simpan');
                    if (data == 'success') {
                        $('#kategori_progres_input').val('').trigger('change');
                        $('#keterangan_progres_input').val('');
                        $('#rencana_progress_input').val('');
                        $('#status_progres_input').val('').trigger('change');
                        $('#tanggal_progres_input').val('');
                        $('#nama_pic_progres_input').val('').trigger('change');
                        $('#progres_input').val('');
                        $('#progres_kategori').css('width', '100%').attr('aria-valuenow',
                            '100').text('Silahkan pilih kategori');
                        $('#tambah_progres').modal('hide');

                        Swal.fire({
                            icon: 'success',
                            title: 'Data Berhasil disimpan!',
                            showConfirmButton: false,
                            timer: 1500

                        });
                        // reload progres_aplikasi
                        $.ajax({
                            url: "{{ route('pasca-perencanaan.getProgressAplikasi') }}",
                            type: "POST",
                            data: {
                                id: id_pasca,
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(data) {
                                $('#progres_aplikasi').css('width', data + '%')
                                    .attr('aria-valuenow', data).text(data +
                                        '%');
                            }
                        });

                        tableprogres.ajax.reload();
                        tableprogres.columns.adjust().draw();
                    } else if (data == 'failed') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Data gagal disimpan!',
                        });
                    } else if (data == 'over') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Progres melebihi 100%!',
                        })
                    }
                }
            });
        });

    });

    function tableprogres() {
        tableprogres = $('#table_progres').DataTable({
            scrollX: true,
            orderCellsTop: false,
            pageLength: 10,
            ordering: false,
            searching: true,
            deferRender: true,
            processing: true,
            scrollCollapse: true,
            responsive: false,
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
                        export_excel_progres_mingguan();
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
                        tableprogres.ajax.reload();
                        tableprogres.columns.adjust().draw();
                    }
                }
            ],
            ajax: {
                "url": "{{ route('pasca-perencanaan.tabelProgress') }}",
                "type": "post",
                "data": function(d) {
                    d.id = $('#id_pasca_progres_input').val();
                },
                "headers": {
                    "X-CSRF-TOKEN": token
                },
                "complete": function() {}
            },
            columns: [{
                    "targets": 0,
                    "data": "no",
                    "width": "50px",
                    "className": "text-center align-middle",
                },
                {
                    "targets": 1,
                    "data": "kategori",
                    "width": "300px",
                    "className": "align-middle",
                },
                {
                    "targets": 2,
                    "data": "bulan",
                    "className": "text-center align-middle",
                    "width": "100px",
                },
                {
                    "targets": 3,
                    "data": "minggu",
                    "className": "text-center align-middle",
                    "render": function(data, type, row) {
                        return "Minggu ke-" + data;
                    },
                    "width": "100px",
                },
                {
                    "targets": 4,
                    "data": "tanggal",
                    "className": "text-center align-middle",
                    "width": "100px",
                },
                {
                    "targets": 5,
                    "data": "keterangan_progress",
                    "width": "300px",
                    "className": "align-middle",
                },
                {
                    "targets": 6,
                    "data": "rencana_progress_selanjutnya",
                    "width": "300px",
                    "className": "align-middle",
                },
                {
                    "targets": 7,
                    "data": "status",
                    "className": "text-center align-middle",
                    "render": function(data, type, row) {
                        if (data == 'Tepat Waktu') {
                            return '<h5><span class="badge bg-success">Tepat Waktu</span></h5>';
                        } else if (data == 'Berpotensi Terlambat') {
                            return '<h5><span class="badge bg-warning">Berpotensi Terlambat</span></h5>';
                        } else {
                            return '<h5><span class="badge bg-danger">Melebihi Batas</span></h5>';
                        }
                    },
                    "width": "100px",
                },
                {
                    "targets": 8,
                    "data": "pic",
                    "className": "text-center align-middle",
                    "width": "200px",
                },
                {
                    "targets": 9,
                    "data": "progress",
                    "className": "text-center align-middle",
                    "render": function(data, type, row) {
                        return '<h5><span class="badge bg-primary">' + data + '%</span></h5>';
                    },
                    "width": "100px",
                },
                {
                    "targets": 10,
                    "data": "aksi",
                    "className": "text-center align-middle",
                    "width": "100px",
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

                $('#table_progres').DataTable().columns.adjust()
                this.api().columns().every(function(index) {
                    var data_type = this.header().getAttribute('data-type');
                    var iName = this.header().getAttribute('data-name');
                    var column = this


                    if (data_type == "text") {
                        var input = document.createElement("input");
                        input.className = "form-control"
                        // data ignore true
                        $(input).appendTo($(column.header()).empty())
                            .on('keyup change clear', function() {
                                column.search($(this).val(), false, false, true).draw();
                            });
                    } else if (data_type == "month") {
                        var input = document.createElement("input");
                        input.type = 'text';
                        //  newDate.id = "date";
                        input.className = "form-control";
                        month(input);

                        $(input).appendTo($(column.header()).empty())
                            .on('keyup change clear', function() {
                                column.search($(this).val(), false, false, true).draw();
                            });
                    } else if (data_type == "date") {
                        var input = document.createElement("input");
                        input.type = 'text';
                        //  newDate.id = "date";
                        input.className = "form-control";
                        bindDp(input);

                        $(input).appendTo($(column.header()).empty())
                            .on('keyup change clear', function() {
                                column.search($(this).val(), false, false, true).draw();
                            });
                    } else if (data_type == "select") {
                        var input = document.createElement("select");
                        input.className = "form-control select_table";
                        var options = "";

                        if (iName == "minggu") {
                            options = '<option value="">Semua Minggu</option>';
                            options += '<option value="1">Minggu ke-1</option>';
                            options += '<option value="2">Minggu ke-2</option>';
                            options += '<option value="3">Minggu ke-3</option>';
                            options += '<option value="4">Minggu ke-4</option>';
                        } else if (iName == "status") {
                            options = '<option value="">Semua Status</option>';
                            options += '<option value="Tepat Waktu">Tepat Waktu</option>';
                            options +=
                                '<option value="Berpotensi Terlambat">Berpotensi Terlambat</option>';
                            options += '<option value="Melebihi Batas">Melebihi Batas</option>';
                        } else if (iName == "kategori") {
                            options = '<option value="">Semua Kategori</option>';
                            @foreach ($kategori as $k)
                                options +=
                                    '<option value="{{ $k->id }}">{{ $k->nama_activity }}</option>';
                            @endforeach
                        }

                        input.innerHTML = options
                        $(input).appendTo($(column.header()).empty())
                            .on('keyup change clear', function() {
                                column.search($(this).val(), false, false, true).draw();
                            });
                    }
                })

                $('.select_table').select2({
                    placeholder: 'Pilih',
                    allowClear: true
                });
            }
        });

        function export_excel_progres_mingguan() {
            var id = $('#id_pasca_progres_input').val();
            $.ajax({
                type: 'GET',
                // set url route pasca-perencanaan.export_timeline with id
                url: '/pasca-perencanaan-export_progres_mingguan/' + id,
                success: function(respon) {
                    window.location.href = '/pasca-perencanaan-export_progres_mingguan/' + id;
                }
            });
        }

        // add margin bottom to table button
        $('.dt-buttons').addClass('mb-4');

        function month(input) {
            $(input).datepicker({
                format: "MM yyyy",
                viewMode: "months",
                minViewMode: "months",
                autoclose: true,
                todayHighlight: true,
            });
        }

        function bindDp(element) {
            $(element).datepicker({
                format: "dd MM yyyy",
                autoclose: true,
                todayHighlight: true,
            });
        }
    }
</script>
