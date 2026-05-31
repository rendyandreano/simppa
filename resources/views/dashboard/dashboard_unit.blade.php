
<div class="row">
    <div class="col-xl-12">

        <div class="card">
            <div class="card-body">
                <div id="container_unit" class="highcharts-light"></div>
            </div>
        </div>
    </div>
</div>
{{-- <script src="https://code.highcharts.com/highcharts.js"></script> --}}
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

<script>
   var chartunit = null;

$('.btn-search').on('click', function () {
    cek_unit();
})

$(document).ready(function () {
    Highcharts.setOptions({
        colors: Highcharts.map(Highcharts.getOptions().colors, function (color) {
            return {
                radialGradient: {
                    cx: 0.5,
                    cy: 0.3,
                    r: 0.7
                },
                stops: [
                    [0, color],
                    [1, Highcharts.color(color).brighten(-0.3).get('rgb')] // darken
                ]
            };
        }),
    });

    // Build the chart
    cek_unit();
})

function cek_unit() {
    var data = [];
    var tahun = $("#year").val();
    $.ajax({
        url: '{{route('unit_pengajuan')}}',
        type: 'POST',
        data: {
            "_token": "{{csrf_token()}}",
            'tahun': tahun
        },
        dataType: 'json',
        success: function (res) {
            if (res.length === 0) {
                chartunit.series[0].update({
                    name: 'Unit Kerja',
                    data: []
                }, false);
                chartunit.redraw();
            } else {
                data = res.map(function (item) {
                    return [item.unitName, item.jumlah];
                });
                chartunit.series[0].update({
                    name: 'Unit Kerja',
                    data: data
                }, false);
                chartunit.redraw();
            }
        }
    });

    chartunit = Highcharts.chart('container_unit', {

        chart: {
            type: 'column',
            styledMode: true
        },

        title: {
            text: 'Data Perencanaan Unit Kerja'
        },

        plotOptions: {
            column: {
                borderRadius: 5,
                dataLabels: {
                    enabled: true
                }
            },
        },

        credits: {
            enabled: false
        },

        xAxis: {
            type: 'category'
        },

        series: [{
            name: '',
            data: data
        }]

    });

}

</script>