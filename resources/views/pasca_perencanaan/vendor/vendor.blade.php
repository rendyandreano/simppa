@extends('layouts.app')
@section('content')
    @yield('css')
    <style>
        #datatable_vendor>tbody>tr {
            cursor: pointer;
        }

        #table_list_aplikasi>tbody>tr:hover {
            background-color: #00000030;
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
        }

        .dt-buttons {
            margin-bottom: 20px;
        }

        .dropzone {
            border: 2px dashed lightgray;
            border-radius: 5px;
            background: white;
        }

        #datatable_vendor_filter {
            display: none !important;
        }
    </style>
    <div class="main-content">
        {!! Toastr::message() !!}
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card p-4">
                            <div class="card-body">
                                {{-- <h4 class="card-title mb-4">{{ $title }}</h4> --}}
                                <div class="col-sm-12">
                                    <h4 class="card-title" style="margin-bottom: 30px">Vendor</h4>
                                    <button type="button" id="btn-create-vendor"
                                        class="btn btn-sm btn-primary text-uppercase btn-buat float-end mx-2"
                                        data-bs-toggle="modal" data-bs-target="#modal-tambah-bobot">Tambah Vendor</button>
                                </div>
                                <table id="datatable_vendor" class="table table-bordered dt-responsive  nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th data-type='text'>Nama</th>
                                            <th data-type='text'>Perusahaan</th>
                                            <th data-type='text'>Jabatan</th>
                                            <th data-type='text'>No Telepon</th>
                                            <th class="filterhead">Aksi</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th data-type='text'></th>
                                            <th data-type='text'></th>
                                            <th data-type='text'></th>
                                            <th data-type='text'></th>
                                            <th class="filterhead"></th>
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

    <!-- Modal Tambah -->
    <div class="modal fade" id="modal-vendor" data-bs-backdrop="static" data-bs-keyboard="false"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="title-modal">Tambah Vendor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <input type="hidden" name="id_vendor" id="id_vendor" value="">
                    <div class="mb-3">
                        <label for="nama_template" class="form-label">Nama <strong><code>*</code></strong></label>
                        <input type="text" class="form-control nama_vendor_input" id="nama_vendor" name="nama_vendor"
                            placeholder="Nama" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label for="nama_template" class="form-label">Perusahaan <strong><code>*</code></strong></label>
                        <input type="text" class="form-control perusahaan_vendor_input" id="perusahaan" name="perusahaan"
                            placeholder="Perusahaan" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label for="nama_template" class="form-label">Jabatan <strong><code>*</code></strong></label>
                        <input type="text" class="form-control jabatan_vendor_input" id="jabatan" name="jabatan"
                            placeholder="Jabatan" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label for="nama_template" class="form-label">No Tlp <strong><code>*</code></strong></label>
                        <input type="text" class="form-control notlp_vendor_input" id="no_tlp" name="no_tlp"
                            placeholder="No Tlp" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <label class="form-check-label" for="flexCheckDefault">
                                aktif
                            </label>
                            <input class="form-check-input aktif_input" name='aktif' type="checkbox" value="0"
                                id="aktif">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="btn-simpan-vendor" class="btn btn-primary btn-simpan">simpan</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        let token = "{{ csrf_token() }}";

        $(document).ready(function() {
            $('input[name="aktif"]').click(function() {
                var checked = $(this).is(':checked');
                var value = checked ? 1 : 0;
                $("#aktif").val(value);
            });

            var table_vendor = $('#datatable_vendor').DataTable({
                orderCellsTop: false,
                pageLength: 10,
                ordering: false,
                searching: true,
                deferRender: true,
                processing: true,
                scrollCollapse: true,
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
                            export_excel_vendor();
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
                        "text": "<span class=\"icon-sync mr-1\"></span> <i class=\"fas fa-sync\" style=\"margin-right: 5px;\"></i> RELOAD",
                        "className": "btn btn-secondary buttons-copy buttons-html5 btn-warning",
                        "action": function(e, dt, node, config) {
                            table_vendor.ajax.reload();
                            table_vendor.columns.adjust().draw();
                        }
                    }
                ],
                ajax: {
                    "url": "{{ route('vendor.getvendor') }}",
                    "type": "post",
                    "headers": {
                        "X-CSRF-TOKEN": token
                    },
                    "dataType": 'json',
                    "complete": function() {
                        $('.dtfh-floatingparenthead').on('scroll', function() {
                            //    console.log('ssss');
                            $('.dataTables_scrollBody').scrollLeft($(this).scrollLeft());
                        });
                    }
                },
                // console.log('data');
                columns: [{
                        "targets": 0,
                        "data": "no",
                        "width": "10px"
                    },
                    {
                        "targets": 1,
                        "data": "nama_vendor",
                        "width": "300px"
                    },
                    {
                        "targets": 2,
                        "data": "perusahaan",
                        "width": "300px"
                    },
                    {
                        "targets": 3,
                        "data": "jabatan",
                        "width": "300px"
                    },
                    {
                        "targets": 4,
                        "data": "no_tlp",
                        "width": "300px"
                    },
                    {
                        "targets": 5,
                        "data": "aksi",
                        "width": "200px",
                        className: "text-center"
                    },
                ],
                initComplete: function(settings, json) {

                    $("#data_test").on('scroll', function() {});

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
                    })

                    $('#datatable_vendor').DataTable().columns.adjust()
                    this.api().columns().every(function(index) {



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
                        }
                    })
                },
            });

            function export_excel_vendor() {
                $.ajax({
                    type: 'GET',
                    // set url route pasca-perencanaan.export_timeline with id
                    url: '/vendor-export',
                    success: function(respon) {
                        window.location.href = "/vendor-export";
                    }
                })
            }

            //button tambah modal
            $(document).on('click', '#btn-create-vendor', function() {
                $('#id_vendor').val('');
                $('#nama_vendor').val('');
                $('#perusahaan').val('');
                $('#jabatan').val('');
                $('#no_tlp').val('');
                $('#aktif').prop('checked', false);
                $('#title-modal').html('Tambah Vendor');
                $('#modal-vendor').modal('show');
            });

            //button edit modal
            $(document).on('click', '.btn-edit', function(params) {
                $('#title-modal').html('Edit Vendor');
                $('#modal-vendor').modal('show');
                let id = $(this).data('id');
                $.ajax({
                    type: "post",
                    url: "{{ route('vendor.editvendor') }}",
                    data: {
                        id: id,
                    },
                    dataType: "json",
                    headers: {
                        "X-CSRF-TOKEN": token
                    },
                    success: function(data) {
                        if (data.status == 1) {
                            $('#id_vendor').val(data.data.id);
                            $('#nama_vendor').val(data.data.nama_vendor);
                            $('#perusahaan').val(data.data.perusahaan);
                            $('#jabatan').val(data.data.jabatan);
                            $('#no_tlp').val(data.data.no_tlp);
                            $('#aktif').prop('checked', data.data.aktif);
                            $("#modal-vendor").modal("show");
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Data gagal diambil!',
                            });
                        }
                    }
                });
            });

            // //button simpan modal
            $(document).on('click', '#btn-simpan-vendor', function(params) {
                let id_vendor = $('#id_vendor').val();
                let nama_vendor = $('#nama_vendor').val();
                let perusahaan = $('#perusahaan').val();
                let jabatan = $('#jabatan').val();
                let no_tlp = $('#no_tlp').val();
                let aktif = $('#aktif').val();
                if (id_vendor == '' || id_vendor == null || id_vendor == undefined) {
                    var url = "{{ route('vendor.simpanvendor') }}";
                } else {
                    var url = "{{ route('vendor.update') }}";
                }
                $.ajax({
                    type: "post",
                    url: url,
                    data: {
                        id: id_vendor,
                        nama_vendor: nama_vendor,
                        perusahaan: perusahaan,
                        jabatan: jabatan,
                        no_tlp: no_tlp,
                        aktif: aktif,
                        _token: token
                    },
                    beforeSend: function() {
                        $('#btn-simpan-vendor').attr('disabled', true);
                        $('#btn-simpan-vendor').html(
                            '<i class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i> Loading...'
                        );
                    },
                    dataType: "json",
                    success: function(response) {
                        $('#btn-simpan-vendor').removeAttr('disabled');
                        $('#btn-simpan-vendor').html('Simpan');
                        if (response.status == 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message,
                            });
                            $('#modal-vendor').modal('hide');
                            table_vendor.ajax.reload();
                            table_vendor.columns.adjust().draw();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: response.message,
                            });
                        }
                    },
                    error: function(xhr) {
                        $('#btn-simpan-vendor').removeAttr('disabled');
                        $('#btn-simpan-vendor').html('Simpan');
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: xhr.responseText,
                        });
                    }
                });
            });

            // //button hapus
            $(document).on('click', '.btn-hapus', function(params) {
                let id = $(this).data('id');
                Swal.fire({
                    title: 'Apakah anda yakin?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "post",
                            url: "{{ route('vendor.hapusvendor') }}",
                            data: {
                                id: id,
                                _token: token
                            },
                            dataType: "json",
                            success: function(response) {
                                if (response.status == 'success') {
                                    table_vendor.ajax.reload();
                                    table_vendor.columns.adjust().draw();
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: response.message,
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Oops...',
                                        text: response.message,
                                    });
                                }
                            }
                        });
                    }
                });
            });



        });
    </script>
@endsection
