@extends("layouts.app")
@section("content")
@yield("css")
<style>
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
        .table{
            /* width: 3000px !important; */
        }
        table.dataTable > thead > tr > th{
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

    .dt-buttons{
        margin-bottom: 10px !important;
    }

    #datatable_hari_libur_filter{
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
                            <h4 class="card-title mb-4">{{ $title }}</h4>

                            <div class="row">
                                <div class="col-sm-12">
                                    {{-- btn tambah --}}
                                    <button class="btn btn-primary btn-sm mb-4 btn-tambah-hari_libur float-end mx-2">
                                        <i class="fas fa-plus mr-1 mx-1"></i> Tambah Hari Libur
                                    </button>

                                    {{-- btn synchronize --}}
                                    <button class="btn btn-info btn-sm mb-4 btn-sync-hari_libur float-end mx-2">
                                        <i class="fas fa-sync mr-1 mx-1"></i> Sync
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="datatable_hari_libur" class="table table-bordered table-striped" style="width: 100%">
                                    <thead>
                                        <tr style="text-align: center">
                                            <th scope="col">No</th>
                                            <th scope="col">Nama Hari Libur</th>
                                            <th scope="col">Deskripsi</th>
                                            <th scope="col">Tanggal</th>
                                            <th scope="col">Aksi</th>
                                        </tr>
                                        <tr>
                                            <th scope="col"></th>
                                            <th scope="col" data-type='text'></th>
                                            <th scope="col" data-type='text'></th>
                                            <th scope="col" data-type="date"></th>
                                            <th scope="col" class="filterhead"></th>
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
</div>

<!-- Modal Tambah Hari Libur -->
<div class="modal fade" id="modal-tambah-hari_libur" data-bs-backdrop="static" data-bs-keyboard="false"  aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="title-modal_hari_libur">Tambah Hari Libur</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <input type="hidden" name="id_hari_libur" id="id_hari_libur" value="">
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label for="nama_hari_libur" class="form-label">Nama Hari Libur <strong><code>*</code></strong></label>
                    <input type="text" class="form-control" id="tambah_nama_hari_libur" name="nama_hari_libur" placeholder="Nama Hari Libur" autocomplete="off">
                </div>
                <div class="mb-3">
                     <label for="deskripsi_hari_libur" class="form-label">Deskripsi<strong><code>*</code></strong></label>
                    <textarea name="deskripsi" id="tambah_keterangan_hari_libur" cols="10" rows="5" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label for="tanggal_hari_libur" class="form-label">Tanggal <strong><code>*</code></strong></label>
                    <div class="input-group" id="datepicker_tanggal_hari_libur">
                        <input type="text" class="form-control datepicker_hari_libur" placeholder="dd M, yyyy"
                            data-date-format="dd M, yyyy" data-date-container='#datepicker_tanggal_hari_libur' data-provide="datepicker"
                            data-date-autoclose="true" name='tanggal_hari_libur' value="" id="tambah_tanggal_hari_libur">

                        <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                    </div><!-- input-group -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="btn-simpan-hari_libur" class="btn btn-primary btn-simpan">simpan</button>
            </div>
        </div>
    </div>
</div>

@endsection
@section("js")

<script>
    let token = "{{ csrf_token() }}";

    $(document).ready(function () {
        
        var table_hari_libur = $('#datatable_hari_libur').DataTable({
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
            buttons: [
                {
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
                    action: function (e, dt, node, config) {
                        export_excel_hari_libur();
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
                    "action": function (e, dt, node, config) {
                        table_hari_libur.ajax.reload();
                        table_hari_libur.columns.adjust().draw();
                    }
                }
            ],
            ajax:{
                "url": "{{route('hari-libur.getTable')}}",
                "type": "get",
                "headers": {"X-CSRF-TOKEN": token},
                "complete": function () {
                    $('.dtfh-floatingparenthead').on('scroll', function () {
                        //    console.log('ssss');
                        $('.dataTables_scrollBody').scrollLeft($(this).scrollLeft());
                    });
                }
            },
            columns: [
                {"targets": 0,"data":"no", "width": "5%", className: "text-center"},
                {"targets": 1,"data":"nama_hari_libur", "width": "20%"},
                {"targets": 2,"data":"keterangan_hari_libur", "width": "50%"},
                {"targets": 3,"data":"tanggal_hari_libur", "width": "15%", className: "text-center"},
                {"targets": 4,"data":"aksi", "width": "10%", className: "text-center"},
            ],
            initComplete: function (settings, json) {

                $("#data_test").on('scroll', function () {
                    // console.log('data');
                });

                $('.dataTables_scrollHead').css('overflow', 'auto');
                $('.dataTables_scrollHead').on('scroll', function () {
                    // console.log('data')
                    $('.dataTables_scrollBody').scrollLeft($(this).scrollLeft());
                });

                $(document).on('scroll', function () {
                    $('.dtfh-floatingparenthead').on('scroll', function () {
                        // console.log('data')
                        $('.dataTables_scrollBody').scrollLeft($(this).scrollLeft());
                    });
                })

                $('#datatable_hari_libur').DataTable().columns.adjust()
                this.api().columns().every(function (index) {
                    var data_type = this.header().getAttribute('data-type');
                    var iName = this.header().getAttribute('data-name');
                    var column = this


                    if (data_type == "text") {
                        var input = document.createElement("input");
                        input.className = "form-control"
                        $(input).appendTo($(column.header()).empty())
                            .on('keyup change clear', function () {
                                column.search($(this).val(), false, false, true).draw();
                            });
                    } else if(data_type == "date"){
                        var input = document.createElement("input");
                        console.log(input);
                        input.type = 'text';
                        // auto complete off
                        input.autocomplete = 'off';
                        //  newDate.id = "date";
                        input.className = "form-control";
                        bindDp(input);

                        $(input).appendTo($(column.header()).empty())
                            .on('keyup change clear', function () {
                                column.search($(this).val(), false, false, true).draw();
                            });
                    }
                })
            },
        });

        function export_excel_hari_libur(){
            $.ajax({
                type:'GET',
                // set url route pasca-perencanaan.export_timeline with id
                url:'/hari_libur-export',
                success:function (respon) {
                    window.location.href = "/hari_libur-export";
                }
            })
        }

        function bindDp(element) {
            $(element).datepicker({
                language: 'en',
                dateformat: 'yyyy-mm-dd',
                autoclose: true,
                clearButton: true,
                dateFormat: "dd/mm/yy",
                todayHighlight: true,
                orientation: "bottom",
            });
        }

        $('.btn-tambah-hari_libur').on('click', function () {
            // reset all input
            $('#id_hari_libur').val('');
            $('#title-modal_hari_libur').html('Tambah Hari Libur');
            $('#tambah_nama_hari_libur').val('');
            $('#tambah_keterangan_hari_libur').val('');
            $('#tambah_tanggal_hari_libur').datepicker('setDate', null);
            $('#modal-tambah-hari_libur').modal('show');
        })

        $('#datatable_hari_libur').on('click', '.btn-edit-hari_libur', function () {
            $('#title-modal_hari_libur').html('Edit Hari Libur');
            $.ajax({
                url: "{{route('hari-libur.show')}}",
                type: "post",
                data: {
                    id_hari_libur: $(this).data('id'),
                    _token: token
                },
                success: function (response) {
                    var date = new Date(response.data.tanggal_hari_libur);
                    $('#id_hari_libur').val(response.data.id);
                    $('#tambah_nama_hari_libur').val(response.data.nama_hari_libur);
                    $('#tambah_keterangan_hari_libur').val(response.data.keterangan_hari_libur);
                    $('#tambah_tanggal_hari_libur').datepicker('setDate', date);
                    $('#modal-tambah-hari_libur').modal('show');
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Terjadi Kesalahan, Silahkan Coba Beberapa Saat Lagi',
                    })
                }
            })
        });

        $('#btn-simpan-hari_libur').on('click', function () {
            let nama_hari_libur = $('#tambah_nama_hari_libur').val();
            let keterangan_hari_libur = $('#tambah_keterangan_hari_libur').val();
            let tanggal_hari_libur = $('#tambah_tanggal_hari_libur').val();

            if (nama_hari_libur == '') {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Nama Hari Libur Tidak Boleh Kosong',
                })
            } else if (keterangan_hari_libur == '') {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Keterangan Hari Libur Tidak Boleh Kosong',
                })
            } else if (tanggal_hari_libur == '') {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Tanggal Hari Libur Tidak Boleh Kosong',
                })
            } else {
                if($('#id_hari_libur').val() == ''){
                    var url = "{{route('hari-libur.store')}}";
                }else{
                    var url = "{{route('hari-libur.update')}}";
                }

                $.ajax({
                    url: url,
                    type: "post",
                    data: {
                        id_hari_libur: $('#id_hari_libur').val(),
                        nama_hari_libur: nama_hari_libur,
                        keterangan_hari_libur: keterangan_hari_libur,
                        tanggal_hari_libur: tanggal_hari_libur,
                        _token: token
                    },
                    beforeSend: function () {
                        $('#btn-simpan-hari_libur').attr('disabled', true);
                        $('#btn-simpan-hari_libur').html('<i class="fa fa-spin fa-spinner"></i> Menyimpan...');
                    },
                    success: function (response) {
                        $('#btn-simpan-hari_libur').removeAttr('disabled');
                        $('#btn-simpan-hari_libur').html('Simpan');
                        if (response.status == true) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message,
                            })
                            $('#modal-tambah-hari_libur').modal('hide');
                            table_hari_libur.ajax.reload();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: response.message,
                            })
                        }
                    },
                    error: function (xhr) {
                        $('#btn-simpan-hari_libur').removeAttr('disabled');
                        $('#btn-simpan-hari_libur').html('Simpan');
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: xhr.responseText,
                        })
                    }
                })
            }
        })

        // sync data
        $('.btn-sync-hari_libur').on('click', function () {
            $.ajax({
                url: "{{route('hari-libur.sync')}}",
                type: "post",
                data: {
                    _token: token
                },
                beforeSend: function () {
                    Swal.fire({
                        title: 'Mohon Tunggu',
                        text: "Sedang Mensinkronisasi Data",
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        onBeforeOpen: () => {
                            Swal.showLoading()
                        },
                    })
                },
                success: function (response) {
                    if (response.status == true) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.message,
                        })
                        table_hari_libur.ajax.reload();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: response.message,
                        })
                    }
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: xhr.responseText,
                    })
                }
            })
        })

        // hapus data
        $('#datatable_hari_libur').on('click', '.btn-hapus-hari_libur', function () {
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
                            url: "{{route('hari-libur.delete')}}", // the url where we want to POST
                            headers: {
                                "X-CSRF-TOKEN": token
                            },
                            data: {
                                id: $(this).data('id')
                            },
                            success: function(res) {
                                if (res.status == true) {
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
                                        title: 'Oops...',
                                        text: res.message,
                                        showConfirmButton: false,
                                        timer: 1500
                                    });
                                }
                            }
                        })
                    }
                });
        })
    })

</script>

@endsection