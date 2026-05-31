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
                            <div class="mb-3">
                                @if (roleWhatNew(auth()->user()->roles_id) == 'lead-business-analyst' or
                                        roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                                    <button id="btn-create-aplikasi"
                                        class="btn btn-sm btn-primary text-uppercase btn-buat">Buat Periode</button>
                                @endif

                            </div>
                            <h4 class="card-titlle">List Periode</h4>
                            <div class='table-responsive'>
                                <table class="table table-bordered dt-responsive nowrap w-100 " id='table-periode'
                                    width="100%">
                                    <thead>
                                        <tr>
                                            @foreach ($column as $key => $item)
                                                @if ($key == 0)
                                                    <th>No</th>
                                                @endif
                                                <th data-name="{{ $item['name'] }}" data-type="{{ $item['type'] }}">
                                                    {{ $item['text'] }}</th>
                                            @endforeach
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
    <div class="modal fade" id="modal-periode" data-bs-backdrop="static" data-bs-keyboard="false"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="title-modal">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="type" value="" id="type">
                    <input type="hidden" name="id" id="id">
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Nama Periode</label>
                        <input type="text" name='nama' class="form-control" id="nama" placeholder="">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlTextarea1" class="form-label">Tanggal Awal</label>
                        <input type="date" name="tgl_awal" id="tgl_awal" class='form-control'>
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlTextarea1" class="form-label">Tanggal Akhir</label>
                        <input type="date" name="tgl_akhir" id="tgl_akhir" class='form-control'>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <label class="form-check-label" for="flexCheckDefault">
                                aktif
                            </label>
                            <input class="form-check-input" name='aktif' type="checkbox" value="0" id="aktif">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="btn-simpan" class="btn btn-primary btn-simpan">simpan</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        let dataperiode = '';
        let btn_submit = document.getElementById("btn-simpan");
        $(document).ready(function() {
            let token = "{{ csrf_token() }}";
            dataperiode = $('#table-periode').DataTable({
                orderCellsTop: true,
                fixedHeader: {
                    "header": true
                },
                pageLength: 10,
                ordering: false,
                searching: true,
                processing: true,
                autoWidth: true,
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
                            dataperiode.ajax.reload();
                            dataperiode.columns.adjust().draw();
                        }
                    }
                ],
                ajax: {
                    "url": "{{ route('periode.getTable') }}",
                    "type": "post",
                    "data": function(d) {
                        d.id = 1;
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
                        "data": "tgl_awal"
                    },
                    {
                        "targets": 3,
                        "data": "tgl_akhir"
                    },
                    {
                        "targets": 4,
                        "data": "aksi"
                    },
                ],
            });

            //button tambah modal
            $(document).on('click', '#btn-create-aplikasi', function(params) {
                $('#type').val('1');
                $('#nama').val('');
                $('#tgl_awal').val('');
                $('#tgl_akhir').val('');
                $('#aktif').prop('checked', false);
                $("input[type='checkbox']").val('');
                $('#title-modal').html('Tambah Periode');
                $('#modal-periode').modal('show');
            });
            $(document).on('click', '.btn-edit', function(params) {
                $('#type').val('2');
                var id = $(this).data('id');
                var nama = $(this).data('nama');
                var tgl_awal = $(this).data('tgl_awal');
                var tgl_akhir = $(this).data('tgl_akhir');
                var aktif = $(this).data('aktif');
                // console.log(aktif);
                if (aktif == 1) {
                    $('#aktif').prop('checked', true);
                } else {
                    $('#aktif').prop('checked', false);
                }
                $('#id').val(id);
                $('#nama').val(nama);
                $('#tgl_awal').val(tgl_awal);
                $('#tgl_akhir').val(tgl_akhir);
                // $('#aktif').val(aktif);
                $('#title-modal').html('Edit Periode');
                $('#modal-periode').modal('show');
            });


        });
        $('input[name="aktif"]').click(function() {
            var checked = $(this).is(':checked');
            var value = checked ? 1 : 0;
            $("#aktif").val(value);
        });
        btn_submit.addEventListener("click", function() {
            let id = $('#id').val();
            let inputNama = $('#nama').val();
            let inputtglawal = $('#tgl_awal').val();
            let inputtglakhir = $('#tgl_akhir').val();
            let aktif = $(" input[type='checkbox']").val();
            let type = $('#type').val();
            $('#nama').prop('required', true);
            $('#tgl_awal').prop('required', true);
            $('#tgl_akhir').prop('required', true);
            $('#aktif').prop('required', true);
            $('#type').prop('required', true);
            if (inputNama.length > 0 && inputtglawal.length > 0 && inputtglakhir.length > 0 && type.length > 0) {
                var form = new FormData();
                $('#btn-submit').prop('disabled', true);
                form.append("inputNama", inputNama);
                form.append("inputtglawal", inputtglawal);
                form.append("inputtglakhir", inputtglakhir);
                form.append("aktif", aktif);
                form.append("id", id);
                form.append("type", type);
                form.append("_token", "{{ csrf_token() }}");
                $.ajax({
                    type: "POST",
                    url: "{{ route('periode.simpan') }}",
                    data: form,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(r) {
                        if (r.status == 1) {
                            toastr.success("Berhasil", "Data Berhasil Dibuat");
                            $("#modal-periode").modal("hide");
                            // location.reload();
                            dataperiode.ajax.reload();
                            $('#btn-submit').prop('disabled', false);
                        } else {
                            $('#btn-submit').prop('disabled', false);
                            toastr.error("Galat!", "Data Gagal Dibuat");
                        }
                    },
                    error: function(x, e) {
                        console.log(x);
                    }
                });

            } else {
                toastr.error("Galat!", "Ada form yang kosong! mohon dicek ulang");
            }

        });
        const deletefunction = (ini) => {
            let elem = $(ini);
            let id = elem.data('id');
            // console.log(id);
            let confirmation = confirm("Apakah Anda Yakin Untuk Menghapus Data ?")
            if (confirmation) {
                let data_form = $('#modaldata').find('input');
                // console.log(data_form);
                let form_send = {};
                // $('#id_hapus').val(id);
                $.when(
                    $.each(data_form, (index, data) => {
                        if ($(data).attr('name')) {
                            form_send[$(data).attr('name')] = $(data).val();
                        }
                    })
                ).done(() => {
                    // console.log(form_send)
                    $.ajax({
                        url: '{{ route('periode.hapus') }}',
                        method: 'post',
                        data: {
                            "id": id,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            if (res.status == 1) {
                                toastr.success("Berhasil", "Data Berhasil Dihapus");
                                dataperiode.ajax.reload();
                            } else {
                                toastr.error("Galat!", "Data Gagal Dihapus");
                            }

                            // tableOpd.ajax.reload()
                        }
                    })
                })
            }
        }
    </script>
@endsection
