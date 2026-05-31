<style>


</style>

<div class="row">
    <div class="col-xl-12">

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-6">
                        <div id="container_total" class="highcharts-light"></div>
                    </div>
                    <div class="col-xl-6">
                        <div id="container_aplikasi" class="highcharts-light"></div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</div>
<script src="https://code.highcharts.com/highcharts-3d.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

<script>
    var chart_aplikasi = null;
    var chart_total = null;
    var token2 = "{{csrf_token()}}";
    function requestData2() {
        var tahun = $("#year").val();
        $.ajax({
            "url": "{{ route("dashboard.type_aplikasi") }}",
            "type": "POST",
            "dataType": "json",
            "data" : {"_token": token2,'tahun':tahun},
            "success": function(data) {
                chart_aplikasi.series[0].setData(data);
            },
            "cache": false
        });
    }
    function requestData3() {
        var tahun = $("#year").val();
        $.ajax({
            "url": "{{ route("dashboard.jenis") }}",
            "type": "POST",
            "dataType": "json",
            "data" : {"_token": "{{csrf_token()}}",'tahun':tahun},
            "success": function(data) {
                chart_total.series[0].setData(data);
            },
            "cache": false
        });
    }
    $(document).ready ( function(){

        requestData2();
        requestData3();
        // Build the chart
        chart_aplikasi = Highcharts.chart('container_aplikasi', {
            chart: {
                type: 'pie',
                options3d: {
                    enabled: true,
                    alpha: 45
                }
            },
            title: {
                text: 'Jumlah Permintaan Bedasarkan Tipe Aplikasi'
            },
            subtitle: {
                text: 'Tipe Aplikasi'
            },
            plotOptions: {
                pie: {
                    innerSize: 100,
                    depth: 45,
                    dataLabels: {
                        enabled: true,
                        format: '<b>{point.name}</b>: {point.y} ',
                    }
                }
            },
            credits: {
                enabled: false
            },
            series: [{
                name: 'Jumlah',
                data: [
                ]
            }]
        });


        chart_total = Highcharts.chart('container_total', {
            chart: {
                type: 'pie',
                options3d: {
                    enabled: true,
                    alpha: 45,
                    beta: 0
                }
            },
            title: {
                text: 'Jenis Permintaan Bedasarkan Jenis Ajuan'
            },
            accessibility: {
                point: {
                    valueSuffix: '%'
                }
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.y}</b>'
            },
            credits: {
            enabled: false
             },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    depth: 35,
                    dataLabels: {
                        enabled: true,
                        format: '<b>{point.name}</b>: {point.y} ',
                    }
                }
            },
            series: [{
                type: 'pie',
                name: 'jumlah',
                data: [

                ]
            }]
        });

    })
</script>