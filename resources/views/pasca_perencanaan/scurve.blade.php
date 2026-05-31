<div class="tab-pane fade" id="tab_weight_factor" role="tabpanel">
    <div class="row">
        <div class="col-xl-12">
            <div class="card-xl">
                <div class="card-body">
                    <h4 class="card-title mb-4">S-Curve Pengembangan Aplikasi {{ $nama_aplikasi }}</h4>
                    {{-- button reload --}}
                    <div class="row mb-4">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-info btn-sm float-end" id="btn_reload_scurve">
                                <i class="bx bx-revision"></i>
                                RELOAD
                            </button>
                        </div>
                    </div>
                    <div style="overflow-x: auto">
                        <div class="highcharts-light scurve_chart mt-4" style="height: 500px"></div>
                    </div>

                    <div id="report"></div>
                    {{-- <div id="chart-scruve" class="apex-charts" dir="ltr" style="left: 90px"></div>  --}}
                </div>
            </div>
            <!--end card-->
        </div>
    </div>
</div>

<script>
    //document ready
    $(document).ready(function() {
        // create the chart
        var rencana = [];
        var realisasi = [];
        var deviasi = [];
        var rencana_cumulative = [];
        var realisasi_cumulative = [];
        var deviasi_cumulative = [];
        var id_pasca_perencanaan = $('#id_pasca_progres_input').val();

        $('#btn_reload_scurve').click(function() {
            $.ajax({
                url: "{{ route('pasca-perencanaan.getSCurve') }}",
                type: 'post',
                beforeSend: function() {
                    Swal.fire({
                        title: 'Loading',
                        html: 'Mohon Tunggu Sebentar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading()
                        },
                    });
                },
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id_pasca_perencanaan": id_pasca_perencanaan
                },
                dataType: 'json',
                success: function(data) {
                    // remove loader
                    Swal.close();
                    scurve_chart.series[0].setData(data.rencana_cumulative);
                    scurve_chart.series[1].setData(data.realisasi_cumulative);
                    scurve_chart.series[2].setData(data.deviasi_cumulative);
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: xhr.responseJSON.message,
                    });
                }
            });
        });
    });

    function scurve_chart() {


        $.ajax({
            url: "{{ route('pasca-perencanaan.getSCurve') }}",
            type: 'post',
            data: {
                "_token": "{{ csrf_token() }}",
                "id_pasca_perencanaan": $('#id_pasca_progres_input').val(),
            },
            dataType: 'json',
            success: function(data) {
                var scurve_chart = Highcharts.chart('chart_scurve', {
                    chart: {
                        events: {
                            selection: function(event) {
                                var text,
                                    label;
                                if (event.xAxis) {
                                    text = 'min: ' + Highcharts.numberFormat(event.xAxis[0].min,
                                            2) +
                                        ', max: ' + Highcharts.numberFormat(event.xAxis[0].max,
                                            2);
                                } else {
                                    text = 'Selection reset';
                                }
                                label = this.renderer.label(text, 100, 120)
                                    .attr({
                                        fill: Highcharts.getOptions().colors[0],
                                        padding: 10,
                                        r: 5,
                                        zIndex: 8
                                    })
                                    .css({
                                        color: '#FFFFFF'
                                    })
                                    .add();

                                setTimeout(function() {
                                    label.fadeOut();
                                }, 1000);
                            }
                        },
                        zoomType: 'x'
                    },
                    title: {
                        text: 'Grafik S-Curve'
                    },
                    xAxis: {
                        min: 0,
                        categories: [],
                    },
                    yAxis: {
                        max: 100,
                    },
                    scrollbar: {
                        enabled: false
                    },
                    exporting: {
                        enabled: true,
                        sourceWidth: 24 * data.categories.length,
                        sourceHeight: 600,
                        // scale: 2,
                        chartOptions: {
                            title: {
                                text: 'Grafik S-Curve'
                            },
                            subtitle: {
                                text: 'Source: Sistem Informasi Manajemen Proyek'
                            },
                            xAxis: {
                                min: 0,
                                max: 9,
                                categories: data.categories,
                            },
                            scrollbar: {
                                enabled: false,
                            },
                        }
                    },
                    series: [{


                            color: '#f1b44c',
                            name: 'Rencana',
                            data: data.rencana_cumulative,
                        },
                        {

                            name: 'Realisasi',
                            color: '#009E3C',
                            data: data.realisasi_cumulative,
                        },
                        {

                            name: 'Deviasi',
                            color: '#808080',
                            data: data.deviasi_cumulative,
                        }
                    ],
                });
            }
        });
    }
</script>
<style>
    #chart-scruve {
        max-width: 1000px;
        min-width: 900px;
        height: 400px;
        width: 400px;
    }

    /* rect.highcharts-navigator-mask-outside {
    mix-blend-mode: color;
    fill: white !important;
} */


    /* .highcharts-background {
    fill: white !important;
} */
</style>
<script src="https://code.highcharts.com/stock/highstock.js"></script>
<script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
<script src="https://code.highcharts.com/stock/modules/exporting.js"></script>
