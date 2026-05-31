@extends('layouts.app')
@section('content')
    <style>
        .dt-buttons {
            margin-bottom: 20px;
        }

        #table-bobot_filter {
            display: none !important;
        }
    </style>
    <div class="main-content">
        {!! Toastr::message() !!}
        <div class="page-content">
            <div class="container-fluid">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    {{-- <h4 class="mb-sm-0 font-size-18">{{$title}}</h4> --}}
                </div>
                <div class="row">
                    <div class="card">
                        <div class="card-body">
                            <input type="hidden" name="kode_tab" value="1" id="kode_tab">
                            <div class="mb-3">
                                <h4 class="card-title">List Data Detail Kategori</h4>
                                {{-- @if (roleWhatNew(auth()->user()->roles_id) == 'lead-business-analyst' or roleWhatNew(auth()->user()->roles_id) == 'admin-ti') --}}
                                {{-- <button id="btn-create-aplikasi" class="btn btn-sm btn-primary text-uppercase btn-buat" data-bs-target="#staticBackdrop">Tambah bobot</button> --}}
                                <div class="row">
                                    <div class="col-sm-12">
                                        <button type="button" id="btn-edit-aplikasi"
                                            class="btn btn-sm btn-warning text-uppercase btn-buat float-end mx-2"
                                            data-bs-toggle="modal" data-bs-target="#modal-edit-bobot">Edit bobot</button>
                                        <button type="button" id="btn-create-aplikasi"
                                            class="btn btn-sm btn-primary text-uppercase btn-buat float-end mx-2"
                                            data-bs-toggle="modal" data-bs-target="#modal-tambah-bobot">Tambah
                                            bobot</button>
                                    </div>
                                </div>
                                {{-- @endif --}}
                            </div>
                            <div class='table-responsive'>
                                <table class="table table-bordered dt-responsive nowrap w-100 " id='table-bobot'
                                    width="100%">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama detail kategori</th>
                                            <th>Deliverable</th>
                                            <th>confident Level</th>
                                            <th>Bobot</th>
                                            <th>Jenis Pengadaan</th>
                                            <th>Prioritas</th>
                                            <th>Aksi</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th data-type='text' data-name='nama_activity'></th>
                                            <th data-type='text' data-name='deliverable'></th>
                                            <th data-type='select' data-name='confident_level'></th>
                                            <th data-type='number' data-name='bobot'></th>
                                            <th data-type='select' data-name='jenis_pengadaan'></th>
                                            <th data-type='select' data-name='prioritas'></th>
                                            <th></th>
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
    <div class="modal fade" id="modal-tambah-bobot" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <form action="" id="form_bobot" methot="post">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content" style="max-height: 80vh">
                    <div class="modal-header">
                        <h5 class="modal-title" id="title-modal">Modal title</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="type" value="" id="type">
                        <input type="hidden" name="id" id="id">

                        <div class="col" id="div-tambah-bobot">
                            <table class="table table-striped" id="table1">
                                <thead id="thead1">
                                    <tr>
                                        <th>Nama activity</th>
                                        <th>Deliverable</th>
                                        <th>Confident Level</th>
                                        <th>Bobot</th>
                                        <th>Jenis Pengadaan</th>
                                    </tr>

                                    <tr>
                                        <td class="nama_activity" id="td-nama_activity">
                                            <input type='text' name='nama_activity'
                                                class='form-control nama_activity_input' id='nama'
                                                placeholder='Nama Activity'>
                                        </td>
                                        <td class="deliverable" id="td-deliverable">
                                            <input type='text' name='deliverable' class='form-control deliverable_input'
                                                id='deliverable' placeholder='Deliverable'>
                                        </td>
                                        <td class="confident_level" id="td-confident_level">
                                            <select name="confident_level" id="confident_level"
                                                class="form-control confident_level_input">
                                                <option value="">-pilih-</option>
                                                {{-- @foreach ($kecamatans as $data) --}}
                                                <option value="Hight">Hight</option>
                                                <option value="Medium">Medium</option>
                                                <option value="Low">Low</option>
                                                {{-- @endforeach --}}
                                            </select>
                                        </td>
                                        <td class="bobot" id="td-bobot">
                                            <input type='number' name='bobot' class='form-control bobot_input'
                                                id='bobot0' placeholder='Bobot' onkeyup="tambahSumBobot(0)">
                                        </td>
                                        <td class="jenis_pengadaan" id="td-jenis_pengadaan">
                                            <select name="jenis_pengadaan" id="jenis_pengadaan"
                                                class="form-control jenis_pengadaan_input">
                                                <option value="">-pilih-</option>
                                                {{-- @foreach ($kecamatans as $data) --}}
                                                <option value="All">All</option>
                                                <option value="Vendor">Vendor</option>
                                                <option value="Internal">Internal</option>
                                                {{-- @endforeach --}}
                                            </select>
                                        </td>
                                        <td class="prioritas" id="td-prioritas">
                                            <input type='number' name='prioritas' class='form-control prioritas_input'
                                                id='prioritas' placeholder='prioritas'>
                                        </td>
                                        <td><button class="btn btn-danger" id="hapus" type="button">-</button></td>
                                    </tr>
                                </thead>
                            </table>
                            <button class="btn btn-primary" id="tambah" type="button">+</button>
                            <button class="btn btn-warning" id="hitung" type="button">Hitung</button>
                            <button class="btn btn-primary" id="simpan" type="button"
                                disabled="true">Simpan</button>
                            <div class="alert alert-info fade show mb-0 mt-4 mb-4" id="alert_bobot" role="alert">
                                <i class="mdi mdi-alert-circle-outline me-2"></i>
                                Silahkan klik hitung untuk menyimpan
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="modal fade" id="modal-edit-bobot" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <form action="" id="form_edit_bobot" methot="post">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content" style="min-height: 60vh">
                    <div class="modal-header">
                        <h5 class="modal-title" id="title-modal">Modal title</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="type" value="" id="type">
                        <input type="hidden" name="id" id="id">

                        <div class="col">
                            <table class="table table-striped" id="table2">
                                <thead id="edit_bobot">
                                    {{-- <tr>
                                    <th>Nama activity</th>
                                    <th>Deliverable</th>
                                    <th>Convident Level</th>
                                    <th>Bobot</th>
                                </tr> --}}
                                    <tr>
                                        <input type="hidden" name="id" class="form-control id_edit"
                                            value="">
                                        <td class="nama_activity2">
                                            <label for="exampleFormControlInput1" class="form-label">Nama Activity</label>
                                            <input type='text' name='nama_activity2'
                                                class='form-control nama_activity_edit' id='nama_activity_edit'
                                                placeholder='Nama Activity' value=''>
                                        </td>
                                        <td class="deliverable2">
                                            <label for="exampleFormControlInput1" class="form-label">Deliverable</label>
                                            <input type='text' name='deliverable2'
                                                class='form-control deliverable_edit' id='deliverable_edit'
                                                placeholder='Deliverable' value=''>
                                        </td>
                                        <td class="confident_level2">
                                            <label for="exampleFormControlInput1" class="form-label">Confident
                                                level</label>
                                            <input type='text' name='confident_level2'
                                                class='form-control confident_level_edit' id='confident_level_edit'
                                                placeholder='confident' value=''>
                                        </td>
                                        <td class="bobot2">
                                            <label for="exampleFormControlInput1" class="form-label">Bobot</label>
                                            <input type='text' name='bobot2' class='form-control bobot_edit'
                                                id='bobot_edit_id' placeholder='Bobot' value=''>
                                        </td>
                                        <td class="jenis_pengadaan2">
                                            <label for="exampleFormControlInput1" class="form-label">Jenis
                                                Pengadaan</label>
                                            <select name="jenis_pengadaan2" id="jenis_pengadaan_edit"
                                                class="form-control jenis_pengadaan_edit">
                                                <option value="">-pilih-</option>
                                                {{-- @foreach ($kecamatans as $data) --}}
                                                <option value="All">All</option>
                                                <option value="Vendor">Vendor</option>
                                                <option value="Internal">Internal</option>
                                                {{-- @endforeach --}}
                                            </select>
                                        </td>
                                        <td class="confident_level2">
                                            <label for="exampleFormControlInput1" class="form-label">Prioritas</label>
                                            <input type='number' name='prioritas2'
                                                class='form-control prioritas_level_edit' id='prioritas_edit'
                                                placeholder='prioritas' value=''>
                                        </td>
                                    </tr>
                                    <br>
                                </thead>
                            </table>
                            <button class="btn btn-warning" id="hitung_edit" type="button">Hitung</button>
                            <button class="btn btn-primary" id="simpan_edit" type="button"
                                disabled="true">Simpan</button>
                            <div class="alert alert-info fade show mb-0 mt-4 mb-4" id="alert_bobot_edit" role="alert">
                                <i class="mdi mdi-alert-circle-outline me-2"></i>
                                Silahkan klik hitung untuk mengedit
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    </div>
    </div>
@endsection
@section('js')
    <script>
        let token = "{{ csrf_token() }}";
        let databobot = '';
        let btn_submit = document.getElementById("btn-simpan");
        let baris = 1;
        var sum_default = 0;
        var sum = 0;

        $(document).ready(function() {
            let token = "{{ csrf_token() }}";
            $.ajax({
                url: "{{ route('bobot.sumbobot') }}",
                headers: {
                    'X-CSRF-TOKEN': token
                },
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    // console.log(data);
                    sum = sum + parseFloat(data);
                    sum_default = sum_default + parseFloat(data);

                    if (sum <= 100) {
                        $('#alert_bobot').html(
                            '<i class="mdi mdi-check-all me-2">Jumlah Bobotnya Adalah ' + sum + '%');
                        // $('#simpan_edit').attr('disabled', true);
                    } else {
                        $('#alert_bobot').html(
                            ' <i class="mdi mdi-alert-outline me-2"></i>Jumlah Bobotnya Adalah ' +
                            sum + '%,<br> Harap Periksa Kembali, Jumlah Bobot Harus 100%');
                        // $('#simpan_edit').attr('disabled', false);
                    }
                }
            });

            var i = 1;
            $(document).on('click', '#tambah', function() {
                baris = baris + 1
                var html = "<tr class='baris_new' id='baris'" + baris + " >"
                html +=
                    " <td class='nama_activity'> <input type='text' name='nama_activity' class='form-control nama_activity_input' id='nama' placeholder='Nama Activity' ></td>"
                html +=
                    " <td class='deliverable'> <input type='text' name='deliverable' class='form-control deliverable_input' id='deliverable' placeholder='Deliverable'></td>"
                html +=
                    " <td class='confident_level'><select name='confident_level' id='confident_level' class='form-control confident_level_input'><option value=''>-pilih-</option><option value='Hight'>Hight</option><option value='Medium'>Medium</option><option value='Low'>Low</option></select></td>"
                html +=
                    " <td class='bobot'><input type='text' name='bobot' class='form-control bobot_input' id='bobot" +
                    (i) + "' placeholder='Bobot' onkeyup='tambahSumBobot();'></td>"
                html +=
                    " <td class='jenis_pengadaan'><select name='jenis_pengadaan' id='jenis_pengadaan' class='form-control jenis_pengadaan_input'><option value=''>-pilih-</option><option value='All'>All</option><option value='Vendor'>Vendor</option><option value='Internal'>Internal</option></select></td>"
                html +=
                    " <td class='prioritas'> <input type='text' name='prioritas' class='form-control prioritas_input' id='prioritas' placeholder='prioritas' ></td>"
                html += " <td><button class='btn btn-danger' id='hapus' type='button'>-</button></td>"
                html += "</tr>"
                $('#thead1').append(html)
                sumBobot(i);
                i++;
            });
            sumBobot(0);

            $(document).on('click', '#hapus', function(e) {
                e.preventDefault();
                $(this).parent('td').parent('tr').remove();
                tambahSumBobot();
                // $('#' + hapus).remove();
            });

            dataperiode = $('#table-bobot').DataTable({
                orderCellsTop: false,
                pageLength: 10,
                ordering: false,
                searching: true,
                deferRender: true,
                processing: true,
                scrollCollapse: true,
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
                            export_excel_bobot();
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
                            dataperiode.ajax.reload();
                            dataperiode.columns.adjust().draw();
                        }
                    }
                ],
                ajax: {
                    "url": "{{ route('bobot.getbobot') }}",
                    "type": "get",
                    // "data": function(d) {
                    //       d.id=1;
                    //     },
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
                        "data": "nama_activity"
                    },
                    {
                        "targets": 2,
                        "data": "deliverable"
                    },
                    {
                        "targets": 3,
                        "data": "confident_level",
                        "className": "text-center"
                    },
                    {
                        "targets": 4,
                        "data": "bobot",
                        "className": "text-center"
                    },
                    {
                        "targets": 5,
                        "data": "jenis_pengadaan",
                        "className": "text-center"
                    },
                    {
                        "targets": 6,
                        "data": "prioritas",
                        "className": "text-center"
                    },
                    {
                        "targets": 7,
                        "data": "aksi",
                        "className": "text-center"
                    },
                ],

                initComplete: function(settings, json) {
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
                            $('.dataTables_scrollBody').scrollLeft($(this)
                        .scrollLeft());
                        });
                    });

                    $('#table-bobot').DataTable().columns.adjust()

                    this.api().columns().every(function() {
                        var data_type = this.header().getAttribute('data-type');
                        var iName = this.header().getAttribute('data-name');
                        var column = this

                        if (data_type == "text") {
                            var input = document.createElement("input");
                            input.className = "form-control"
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
                            input.className = "form-control";
                            var options = "";

                            if (iName == 'confident_level') {
                                options += '<option value="">All</option>';
                                options += '<option value="low">low</option>';
                                options += '<option value="medium">medium</option>';
                                options += '<option value="high">high</option>';
                            }
                            if (iName == 'jenis_pengadaan') {
                                options += '<option value="">All</option>';
                                options += '<option value="Vendor">Vendor</option>';
                                options += '<option value="internal">Internal</option>';
                            }

                            input.innerHTML = options
                            $(input).appendTo($(column.header()).empty())
                                .on('keyup change clear', function() {
                                    column.search($(this).val(), false, false, true).draw();
                                });
                        } else if (data_type == "number") {
                            var input = document.createElement("input");
                            input.type = 'number';
                            input.className = "form-control";
                            $(input).appendTo($(column.header()).empty())
                                .on('keyup change clear', function() {
                                    column.search($(this).val(), false, false, true).draw();
                                });
                        }

                    });
                },
            });

            function export_excel_bobot() {
                $.ajax({
                    type: 'GET',
                    url: "{{ route('bobot.export') }}",
                    success: function(respon) {
                        window.location.href = "{{ route('bobot.export') }}";
                    }
                })
            }

            //button tambah modal
            $(document).on('click', '#btn-create-aplikasi', function(params) {
                $('#type').val('1');
                $('#nama_activity').val('');
                $('#deliverable').val('');
                $('#confident_level').val('');
                $('#bobot').val('');
                $('#jenis_pengadaan').val('');
                $('#prioritas').val('');
                // $('#aktif').prop('checked', false);
                // $("input[type='checkbox']").val('');
                $('#title-modal').html('Tambah Bobot');
                $('#modal-bobot').modal('show');

                // console.log(nama_activity);
            });


            // button close tambah modal
            $('#modal-tambah-bobot').on('hide.bs.modal', function() {
                $('.baris_new').remove();
                $('#nama').val('');
                $('#deliverable').val('');
                $('#confident_level').val('');
                $('#bobot0').val('');
                $('#jenis_pengadaan').val('');
                $('#prioritas').val('');

            })

            function sumBobot(i) {
                $('#bobot' + i + '').off('keyup').on('keyup', function(e) {
                    tambahSumBobot();
                });
            }


            // buttom simpan tambah data
            function tambahSumBobot() {
                sum = sum_default;
                $('.bobot_input').each(function() {
                    value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        sum = sum + value;
                        console.log(sum);
                    }
                });
                if (sum <= 100) {
                    $('#simpan').removeClass('btn-secondary');
                    $('#simpan').addClass('btn-primary');
                    $('#alert_bobot').removeClass('alert-info');
                    $('#alert_bobot').removeClass('alert-warning');
                    $('#alert_bobot').addClass('alert-success');
                    $('#alert_bobot').html('<i class="mdi mdi-check-all me-2">Jumlah Bobotnya Adalah ' + sum + '%');
                    $('#simpan').attr('disabled', false);
                } else {
                    $('#simpan').removeClass('btn-primary');
                    $('#simpan').addClass('btn-secondary');
                    $('#alert_bobot').removeClass('alert-info');
                    $('#alert_bobot').removeClass('alert-warning');
                    $('#alert_bobot').addClass('alert-warning');
                    $('#alert_bobot').html(' <i class="mdi mdi-alert-outline me-2"></i>Jumlah Bobotnya Adalah ' +
                        sum + '%,<br> Harap Periksa Kembali, Jumlah Bobot Harus 100%');
                    $('#simpan').attr('disabled', true);
                }
            }



            //button edit modal
            $(document).on('click', '#btn-edit-aplikasi', function(params) {
                $.ajax({
                    url: "{{ route('bobot.edit') }}",
                    //csrf
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    type: 'get',
                    dataType: 'json',
                    // beforeSend: function(){
                    //     $('#btn-edit-aplikasi').attr('disabled', true);
                    //     $('#btn-edit-bobot').html('<i class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i> Loading...');
                    // },
                    success: function(data) {
                        console.log(data);
                        $("#edit_bobot").empty();
                        $.each(data.data, function(key, value) {
                            // var row = (key < value.count / 2) ? 1 : 2;
                            var id = value.id;
                            var nama_activity = value.nama_activity;
                            var deliverable = value.deliverable;
                            var confident_level = value.confident_level;
                            var bobot = value.bobot;
                            var jenis_pengadaan = value.jenis_pengadaan;
                            var prioritas = value.prioritas;
                            var tr = `<tr>
                        <input type='hidden' name='id' class='form-control id_edit' value='' >
                        <td class='nama_activity2'>
                            <label for='exampleFormControlInput1' class='form-label'>Nama Activity</label>
                            <input type='text' name='nama_activity2' class='form-control nama_activity_edit' id='nama_activity_edit' placeholder='Nama Activity' value=''>
                        </td>
                        <td class='deliverable2'>
                            <label for='exampleFormControlInput1' class='form-label'>Deliverable</label>
                            <input type='text' name='deliverable2' class='form-control deliverable_edit' id='deliverable_edit' placeholder='Deliverable' value=''>
                        </td>
                        <td class='confident_level2'>
                            <label for='exampleFormControlInput1' class='form-label'>Confident level</label>
                            <select class='form-control confident_level_edit' name='confident_level2' id='confident_level_edit' class='form-control confident_level_edit'>
                                <option value='low'>Low</option>
                                <option value='medium'>Medium</option>
                                <option value='high'>High</option>
                            </select>
                        </td>
                        <td class='bobot2'>
                            <label for='exampleFormControlInput1' class='form-label'>Bobot</label>
                            <input type='text' name='bobot2' class='form-control bobot_edit bobot_input' id='bobot_edit' placeholder='Bobot' value=''>
                        </td>
                        <td class='jenis_pengadaan2'>
                            <label for='exampleFormControlInput1' class='form-label'>Jenis Pengadaan</label>
                            <select class='form-control jenis_pengadaan_edit' name='jenis_pengadaan2' id='jenis_pengadaan_edit' class='form-control jenis_pengadaan_edit'>
                                <option value='all'>All</option>
                                <option value='vendor'>Vendor</option>
                                <option value='internal'>Internal</option>
                            </select>
                        </td>
                        <td class='prioritas2'>
                            <label for='exampleFormControlInput1' class='form-label'>Prioritas</label>
                            <input type='number' name='prioritas2' class='form-control prioritas_edit prioritas_input' id='prioritas_edit' placeholder='Prioritas' value=''>
                        </td>
                        </tr>`;
                            $("#edit_bobot").append(tr);
                            $('.id_edit').last().val(id);
                            $('.nama_activity_edit').last().val(nama_activity);
                            $('.deliverable_edit').last().val(deliverable);
                            $('.confident_level_edit').last().val(confident_level)
                                .trigger('change');
                            $('.bobot_edit').last().val(bobot);
                            $('.prioritas_edit').last().val(prioritas);
                            $('.jenis_pengadaan_edit').last().val(jenis_pengadaan)
                                .trigger('change');
                        });
                        edit_bobot();
                        $('#alert_bobot_edit').html(
                            '<i class="mdi mdi-alert-circle-outline me-2"></i> Total bobot activity adalah ' +
                            data.sum + '%');

                    },
                    error: function(data) {
                        toastr.error("Data Gagal Diambil!", "Error");
                    }
                })
            });

            function edit_bobot() {
                $('.bobot_edit').off('keyup').on('keyup', function(e) {
                    editSumBobot();
                });

            }

            //hitung jumlah edit data
            function editSumBobot() {
                // alert('test');

                // $('.bobot_edit').off('keyup').on('keyup', function (params) {
                //     $.ajax({
                //         url : "{{ route('bobot.sumbobot') }}",
                //         headers : {'X-CSRF-TOKEN' : token},
                //         type : 'GET',
                //         dataType : 'json',
                //         success : function(data){

                //             sum = 0;
                //             sum  = sum + parseFloat(data);

                //         }
                //     });
                $('.bobot_edit').each(function() {
                    value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        sum = sum + value;
                    }
                });

                if (sum <= 100) {
                    $('#simpan_edit').removeClass('btn-secondary');
                    $('#simpan_edit').addClass('btn-primary');
                    $('#alert_bobot_edit').removeClass('alert-info');
                    $('#alert_bobot_edit').removeClass('alert-warning');
                    $('#alert_bobot_edit').addClass('alert-success');
                    $('#alert_bobot_edit').html('<i class="mdi mdi-check-all me-2">Jumlah Bobotnya Adalah ' + sum +
                        '%');
                    $('#simpan_edit').attr('disabled', false);
                } else {
                    $('#simpan_edit').removeClass('btn-primary');
                    $('#simpan_edit').addClass('btn-secondary');
                    $('#alert_bobot_edit').removeClass('alert-info');
                    $('#alert_bobot_edit').removeClass('alert-warning');
                    $('#alert_bobot_edit').addClass('alert-warning');
                    $('#alert_bobot_edit').html(
                        ' <i class="mdi mdi-alert-outline me-2"></i>Jumlah Bobotnya Adalah ' + sum +
                        '%,<br> Harap Periksa Kembali, Jumlah Bobot Harus 100%');
                    $('#simpan_edit').attr('disabled', true);
                }

                sum = 0;


            }

        });

        // simpan tambah data
        $(document).on('click', '#simpan', function() {
            var nama_activity = [];
            var deliverable = [];
            var confident_level = [];
            var bobot = [];
            var jenis_pengadaan = [];
            var prioritas = [];

            var token = "{{ csrf_token() }}";
            $('.nama_activity_input').each(function() {
                nama_activity.push($(this).val())
            })
            $('.deliverable_input').each(function() {
                deliverable.push($(this).val())
            })
            $('.confident_level_input').each(function() {
                confident_level.push($(this).val())
            })
            $('.bobot_input').each(function() {
                bobot.push($(this).val())
            })
            $('.jenis_pengadaan_input').each(function() {
                jenis_pengadaan.push($(this).val())
            })
            $('.prioritas_input').each(function() {
                prioritas.push($(this).val())
            })
            $.ajax({
                type: "POST",
                headers: {
                    "X-CSRF-TOKEN": token
                },
                url: "{{ route('bobot.store') }}",
                data: {
                    nama_activity: nama_activity,
                    deliverable: deliverable,
                    bobot: bobot,
                    confident_level: confident_level,
                    jenis_pengadaan: jenis_pengadaan,
                    prioritas: prioritas
                },
                dataType: "json",
                success: function(r) {
                    if (r.status == 1) {
                        toastr.success("Berhasil", "Data Berhasil Dibuat");
                        $("#modal-tambah-bobot").modal("hide");
                        $('#form_bobot')[0].reset();
                        // location.reload();
                        dataperiode.ajax.reload();
                        // $('#btn-submit').prop('disabled',false);
                    } else {
                        $('#btn-submit').prop('disabled', false);
                        toastr.error("Galat!", "Data Gagal Dibuat");
                    }
                },
                error: function(x, e) {
                    // console.log(x);
                }
            });
        });

        // simpan edit data
        $(document).on('click', '#simpan_edit', function(params) {
            var id = $('.id_edit');
            var nama_activity = $('.nama_activity_edit');
            var deliverable = $('.deliverable_edit');
            var confident_level = $('.confident_level_edit');
            var bobot = $('.bobot_edit');
            var jenis_pengadaan = $('.jenis_pengadaan_edit');
            var prioritas = $('.prioritas_edit');
            var values_id = id.map(function() {
                return $(this).val();
            }).get();
            var values_nama_activity = nama_activity.map(function() {
                return $(this).val();
            }).get();
            var values_deliverable = deliverable.map(function() {
                return $(this).val();
            }).get();
            var values_confident_level = confident_level.map(function() {
                return $(this).val();
            }).get();
            var values_bobot = bobot.map(function() {
                return $(this).val();
            }).get();
            var values_jenis_pengadaan = jenis_pengadaan.map(function() {
                return $(this).val();
            }).get();
            var values_prioritas = prioritas.map(function() {
                return $(this).val();
            }).get();

            var result = [];
            for (var i = 0; i < values_bobot.length; i++) {
                result.push([values_id[i], values_nama_activity[i], values_bobot[i], values_confident_level[i],
                    values_deliverable[i], values_jenis_pengadaan[i], values_prioritas[i]
                ]);
            }
            // console.log(result);
            $.ajax({
                type: "POST",
                url: "{{ route('bobot.update') }}",
                headers: {
                    "X-CSRF-TOKEN": token
                },
                data: {
                    data: result
                },
                dataType: 'json',
                // data : {nama_activity: values_nama_activity, deliverable: values_deliverable, bobot: values_bobot, confident_level: values_confident_level, jenis_pengadaan: values_jenis_pengadaan},
                // cache : false,
                // contentType : false,
                // processData : false,
                success: function(r) {
                    if (r.status == 1) {
                        toastr.success("Berhasil", "Data Berhasil Dibuat");
                        $("#modal-edit-bobot").modal("hide");
                        sum = parseFloat(r.bobot);
                        sum_default = parseFloat(r.bobot);
                        if (sum <= 100) {
                            $('#alert_bobot').html(
                                '<i class="mdi mdi-check-all me-2">Jumlah Bobotnya Adalah ' + sum +
                                '%');
                            // $('#simpan_edit').attr('disabled', true);
                        } else {
                            $('#alert_bobot').html(
                                ' <i class="mdi mdi-alert-outline me-2"></i>Jumlah Bobotnya Adalah ' +
                                sum + '%,<br> Harap Periksa Kembali, Jumlah Bobot Harus 100%');
                            // $('#simpan_edit').attr('disabled', false);
                        }

                        // location.reload();
                        dataperiode.ajax.reload();
                        // $('#btn-submit').prop('disabled',false);
                    } else {
                        $('#btn-submit').prop('disabled', false);
                        toastr.error("Galat!", "Data Gagal Dibuat");
                    }
                },
                error: function(x, e) {
                    // console.log(x);
                }
            });



        });


        $(document).on('click', '#btn-delete-activity', function(params) {
            Swal.fire({
                    title: 'Are you sure?',
                    text: "Delete this data!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                })
                .then(isConfirm => {
                    if (isConfirm.isConfirmed) {
                        $.ajax({
                            url: '{{ route('bobot.hapus') }}',
                            method: 'post',
                            data: {
                                "id": $(this).data('id'),
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(res) {
                                if (res.status == 1) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Your work has been saved',
                                        showConfirmButton: false,
                                        timer: 1500
                                    })
                                    dataperiode.ajax.reload();
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Your work has been saved',
                                        showConfirmButton: false,
                                        timer: 1500
                                    })
                                }

                                // tableOpd.ajax.reload()
                            }
                        })

                    }
                });

        });



        // $(document).ready(function() {
        // var max_fields = 10;
        // var wrapper = $(".container1");
        // var add_button = $(".add_form_field");
        // var i= 0;

        // $(add_button).click(function(e) {
        //     e.preventDefault();
        //     ++i;
        //     $("#dynamicAddRemove").append('<tr><td><input type="text" name="nama_activity[' + i +
        //         '][subject]'
        //         );
        //     $(wrapper).append('<div><input type="text" name="nama_activity[]"/><a href="#" class="delete">Delete</a></div>'); //add input box


        // });
    </script>
@endsection
