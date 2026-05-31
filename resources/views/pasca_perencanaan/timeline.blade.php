<style>
    .table-responsive-timeline {
        overflow-y: auto;
        max-height: 500px;
    }

    .table-responsive-timeline::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .table-responsive-timeline::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .table-responsive-timeline::-webkit-scrollbar-thumb {
        background: #bebcbc;
    }

    .table-responsive-timeline::-webkit-scrollbar-thumb:hover {
        background: #b0aeae;
    }

    #data_timeline td:first-child,
    #data_timeline td:nth-child(2),
    #data_timeline td:nth-child(3) {
        position: sticky;
        left: 0;
        z-index: 1;
        background-color: white;
    }

    #data_timeline td:nth-child(2) {
        left: 30px;
    }

    #data_timeline td:nth-child(3) {
        left: 180px;
        box-shadow: 1px 0px 2px -1px rgba(0, 0, 0, 0.2);
    }

    .table-responsive-timeline thead th:first-child,
    .table-responsive-timeline thead th:nth-child(2),
    .table-responsive-timeline thead th:nth-child(3) {
        position: sticky;
        left: 0;
        z-index: 2;
        background-color: white;
    }

    .table-responsive-timeline thead th:nth-child(2) {
        left: 30px;
    }

    .table-responsive-timeline thead th:nth-child(3) {
        left: 180px;
    }

    .table-responsive-timeline thead th:first-child,
    #column_time-1 th:first-child {
        position: sticky;
        left: 0;
        z-index: 1;
        background-color: white;
    }

    /* .table-responsive-timeline thead th:first-child{
        left: -10px !important;
    } */

    #column_time-1 th:not(:first-child) {
        position: static;
    }

    .table-responsive-timeline tbody td:first-child {
        border: 1px solid #eff2f7;
    }

    .table-responsive-timeline tbody td:nth-child(2),
    .table-responsive-timeline tbody td:nth-child(3) {
        border: 1px solid #eff2f7;
    }

    .table-responsive-timeline thead th {
        border: 1px solid #eff2f7;
    }

    #table_timeline thead {
        position: sticky;
        top: 0;
        background-color: white;
        z-index: 2;
        box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.2);
    }

    .not_sticky {
        left: -7px !important;
    }

    #table_perencanaan_filter {
        display: none !important;
    }
</style>
<div class="tab-pane fade" id="tab_on_progres" role="tabpanel">
    <h4 class="card-title">Timeline {{ $nama_aplikasi }}</h4>
    {{-- alert warning --}}
    <div class="alert alert-warning alert-dismissible fade show d-none" role="alert" id="alert_bobot_not_100">
        <i class="mdi mdi-alert-outline mr-2"></i>
        <strong>Perhatian!</strong> <br>
        <label class="text-dark">Total bobot anda saat ini adalah <b>{{ $cek_bobot }}%</b>, mohon untuk segera
            melakukan perubahan!!</label>
    </div>

    <div class="row">
        <div class="col-sm-6">
            <?php
            $start_date = $pasca_perencanaan->tanggal_mulai;
            $new_start_date = date_create($start_date);
            $formatted_start_date = date_format($new_start_date, 'j F Y');
            $end_date = $pasca_perencanaan->tanggal_selesai;
            $new_end_date = date_create($end_date);
            $formatted_end_date = date_format($new_end_date, 'j F Y');
            $month_later = clone $new_end_date;
            $month_later->add(new DateInterval('P1M'));
            
            echo "<div class='row mb-2 mt-2'>
                                                                        <div class='col-3'>
                                                                            <label class='text-dark'>Start Date</label>
                                                                        </div>
                                                                        <div class='col-9'>
                                                                            <label class='text-dark'> : " .
                $formatted_start_date .
                "</label>
                                                                        </div>
                                                                        <div class='col-3'>
                                                                            <label class='text-dark'>End Date</label>
                                                                        </div>
                                                                        <div class='col-9'>
                                                                            <label class='text-dark'> : " .
                $formatted_end_date .
                "</label>
                                                                        </div>
                                                                        </div>";
            ?>
        </div>
        <div class="col-sm-6">
            <div class="row text-right mt-4 mb-2" style="padding-left: 60%">
                <div class="col-sm-12">
                    <i class="bx bxs-rectangle text-warning"></i>
                    <label class="text-dark">: Rencana</label>
                </div>
                <div class="col-sm-12">
                    <i class="bx bxs-rectangle" style="color: #009E3C"></i>
                    <label class="text-dark">: Realisasi</label>
                </div>
            </div>
        </div>
    </div>

    {{-- button reload --}}
    <div class="row mb-2">
        <div class="col-sm-12 text-right">
            <button type="button" class="btn btn-info btn-sm" id="btn_reload_timeline">
                <i class="bx bx-revision"></i>
                RELOAD
            </button>
        </div>
    </div>

    <div class="table-responsive mb-4 table-responsive-timeline">
        <table class="table table-bordered dt-responsive nowrap w-100" id="table_timeline" style="width: 100%">
            <thead>
                <tr id="column_time-1">
                    <th scope="col" colspan="3" class="not_sticky">List Activity</th>
                </tr>
                <tr id="column_time-2">
                    <th scope="col">No</th>
                    <th scope="col">Aktivitas</th>
                    <th scope="col">Progress</th>
                </tr>
            </thead>
            <tbody id="data_timeline">
            </tbody>
        </table>
    </div>

    <h4 class="card-title mt-4">Detail Timeline</h4>
    <div class='table-responsive'>
        <table class="table table-bordered table-striped nowrap w-100 t_per"
            style="width: 100%; border-collapse: collapse;">
            <thead style="position: sticky; top: 0; background-color: #fff;">
                <tr>
                    <th>No</th>
                    <th>Aktivitas</th>
                    <th>Durasi</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Deliverable</th>
                    <th>Convident Level</th>
                    <th>Bobot</th>
                    <th>Aksi</th>
                </tr>
                <tr>
                    <th></th>
                    <th data-type="select" data-name="aktivitas"></th>
                    <th></th>
                    <th data-type="date" data-name="tanggal_mulai"></th>
                    <th data-type="date" data-name="tanggal_selesai"></th>
                    <th data-type="text" data-name="deliverable"></th>
                    <th data-type="select" data-name="convident_level"></th>
                    <th data-type="number" data-name="bobot"></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/fixedcolumns/3.3.3/js/dataTables.fixedColumns.min.js"></script>
<script>
    $(document).ready(function() {
        $(document).on('click', '#btn_reload_timeline', function() {
            destroyTimeColumn();
            addTimeColumn();
            table_timeline.ajax.reload(function_timeline);
            table_timeline.columns.adjust().draw();
        });
        $('.select2').select2();
    });

    function destroyTimeColumn(params) {
        $('#column_time-1').empty();
        $('#column_time-2').empty();
        $('.dynamic_td').remove();
        $('#column_time-1').append('<th scope="col" colspan="3" class="not_sticky">List Activity</th>');
        $('#column_time-2').append('<th scope="col">No</th>');
        $('#column_time-2').append('<th scope="col">Aktivitas</th>');
        $('#column_time-2').append('<th scope="col">Progress</th>');
    }

    function addTimeColumn(params) {
        var column_time1 = $('#column_time-1');
        var column_time2 = $('#column_time-2');
        $.ajax({
            url: "{{ route('pasca-perencanaan.add_time_column') }}",
            //csrf
            headers: {
                'X-CSRF-TOKEN': token
            },
            type: 'POST',
            data: {
                id: $('#id_pasca').val()
            },
            dataType: 'json',
            success: function(data) {
                // alert('ok');
                var start_date = data.pasca_perencanaan.tanggal_mulai;
                var end_date = data.pasca_perencanaan.tanggal_selesai;
                // console.log(data.count);
                count_row = data.count;
                var startDate = new Date(start_date);
                var endDate = new Date(end_date);
                // endDate + 1 month
                endDate.setMonth(endDate.getMonth() + 1);

                var months = [];

                // Loop through each month between start and end dates
                while (startDate <= endDate) {
                    // Get the month name and year
                    var monthName = startDate.toLocaleString('default', {
                        month: 'long'
                    });
                    var year = startDate.getFullYear();

                    // Add the month name and year to the array
                    months.push(monthName + ' ' + year);

                    // Move to the next month
                    startDate.setMonth(startDate.getMonth() + 1);
                }

                //looping months and add to column_time1
                var count = 0;
                var week = 1;

                for (var i = 0; i < months.length; i++) {
                    count++;
                    column_time1.append('<th colspan="4" class="text-center">' + months[i] + '</th>');
                    for (var j = 0; j < 4; j++) {
                        column_time2.append('<th class="text-center" id="' + months[i] + '[' + j +
                            ']">Week ' + week + '</th>');
                        week++;
                    }
                    week = 1;
                }

                jumlah_column = count * 4;
                console.log(jumlah_column);
            },
        })
    }

    var function_timeline = function() {
        for (var i = 0; i < count_row; i++) {
            console.log(jumlah_column);
            var row = $('#row_' + i);
            for (var j = 0; j < jumlah_column; j++) {
                row.append('<td class="dynamic_td"></td>');
            }
        }

        $.ajax({
            url: "{{ route('pasca-perencanaan.test') }}",
            type: "post",
            data: {
                id: $('#id_pasca').val(),
            },
            headers: {
                "X-CSRF-TOKEN": token
            },
            success: function(data) {
                // console.log(data);
                var array = Object.entries(data);
                // sort array by data[i][0]
                array.sort(function(a, b) {
                    return a[0] - b[0];
                });
                // var start = false;
                // console.log(array);
                for (i = 0; i < count_row; i++) {
                    // console.log(array[0]);
                    var split = array[i][0].split('|');
                    id_row = split[0];
                    var row = $('#' + id_row);
                    for (j = 0; j < jumlah_column; j++) {
                        if (array[i][1][j] == 'true') {
                            // console.log(array[i][1][j]);
                            // console.log(row.children().eq(j+2));
                            console.log(split[1]);
                            if (split[1] == 'rencana') {
                                row.children().eq(j + 3).addClass("highlight-rencana");
                            } else if (split[1] == 'realisasi') {
                                row.children().eq(j + 3).addClass("highlight-realisasi");
                                // start = true;
                            }
                        }
                        // else if(id_row == 'row_1' && split[1] == 'realisasi' && start == false){
                        //     row.children().eq(j+3).addClass("highlight-realisasi");
                        // }
                    }
                }
            }
        });
    }

    function table_timeline(params) {
        table_timeline = $('#table_timeline').DataTable({
            processing: true,
            serverSide: true,
            dom: "Bfrtip",
            fnCreatedRow: function(nRow, aData, iDataIndex) {
                $(nRow).attr('id', 'row_' + iDataIndex); // or whatever you choose to set as the id
            },
            paging: false,
            searching: false,
            info: false,
            autoWidth: false,
            ordering: false,
            language: {
                processing: '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span> '
            },
            buttons: [],
            initComplete: function_timeline,
            ajax: {
                "url": "{{ route('pasca-perencanaan.datatable_timeline') }}",
                "type": "post",
                "data": function(d) {
                    d.id = $('#id_pasca').val();
                },
                "headers": {
                    "X-CSRF-TOKEN": token
                },
                "complete": function() {

                }
            },
            rowsGroup: [0, 1, 2],
            columns: [{
                    "targets": 0,
                    "data": "no",
                    "width": "10px"
                },
                {
                    "targets": 1,
                    "data": "aktivitas",
                    "width": "200px",
                },
                {
                    "targets": 2,
                    "data": "progress",
                    "width": "20px",
                    "className": "text-center"
                }
            ],
        });
    }


    function tableperencanaan(params) {
        tableapproval = $('#table_perencanaan').DataTable({
            orderCellsTop: false,
            pageLength: 10,
            ordering: false,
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
                        export_excel_timeline();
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
                        tableapproval.ajax.reload();
                        tableapproval.columns.adjust().draw();
                    }
                }
            ],
            ajax: {
                "url": "{{ route('pasca-perencanaan.datatable_activity') }}",
                "type": "post",
                "data": function(d) {
                    d.id = $('#id_pasca').val();
                },
                "headers": {
                    "X-CSRF-TOKEN": token
                },
                "complete": function() {}
            },
            columns: [{
                    "targets": 0,
                    "data": "no",
                    "className": "text-center",
                    "width": "5%"
                },
                {
                    "targets": 1,
                    "data": "aktivitas",
                    "width": "20%",
                },
                {
                    "targets": 2,
                    "data": "networkdays",
                    "width": "10%",
                },
                {
                    "targets": 3,
                    "data": "tanggal_mulai",
                    "width": "10%",
                },
                {
                    "targets": 4,
                    "data": "tanggal_selesai",
                    "width": "10%",
                },
                {
                    "targets": 5,
                    "data": "deliverable",
                    "width": "20%",
                },
                {
                    "targets": 6,
                    "data": "convident_level",
                    "className": "text-center",
                    "width": "10%",
                },
                {
                    "targets": 7,
                    "data": "bobot",
                    "className": "text-center",
                    "width": "10%",
                },
                {
                    "targets": 8,
                    "data": "aksi",
                    "className": "text-center",
                    "width": "10%",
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
                        $('.dataTables_scrollBody').scrollLeft($(this).scrollLeft());
                    });
                });

                $('#table_perencanaan').DataTable().columns.adjust()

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
                        input.className = "form-control select_table";

                        var options = "";

                        if (iName == 'convident_level') {
                            options += '<option value="">Semua</option>';
                            options += '<option value="low">low</option>';
                            options += '<option value="medium">medium</option>';
                            options += '<option value="high">high</option>';
                        }

                        if (iName == 'aktivitas') {
                            options += '<option value="">Semua</option>';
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
                $('.select_table').select2({
                    placeholder: 'Pilih',
                    allowClear: true
                });
            },
        });

        function export_excel_timeline() {
            var id = $('#id_pasca').val();
            $.ajax({
                type: 'GET',
                // set url route pasca-perencanaan.export_timeline with id
                url: '/pasca-perencanaan-export_timeline/' + id,
                success: function(respon) {
                    window.location.href = "/pasca-perencanaan-export_timeline/" + id;
                }
            })
        }

        function bindDp(element) {
            $(element).datepicker({
                language: 'en',
                dateformat: 'yyyy-mm-dd',
                autoclose: true,
                clearButton: true,
                dateFormat: "dd/mm/yy"
            });
        }

        tableapproval.columns.adjust().draw();

        // add margin bottom to table button
        $('.dt-buttons').addClass('mb-4');
    }
</script>
