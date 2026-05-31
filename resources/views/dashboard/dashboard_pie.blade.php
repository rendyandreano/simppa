<div class="row">
    <div class="col-xl-12">
      
        <div class="card">
            <form class="row g-3 pt-3 px-3" autocomplete="false">
                
                <div class="col-auto ">
                  <label for="inputPassword2" class="visually-hidden">Tahun</label>
                  {{-- <input type="text" autocomplete="off" class="form-control" id="year" name="year">
                   --}}
                   <select name="year" id="year" class="form-select">
                    <option value="0">Semua</option>
                    @foreach ($periode as $periode)
                    <option value="{{$periode->id}}">{{$periode->nama}}</option>                        
                    @endforeach
                   </select>
                </div>
                <div class="col-auto">
                  <button type="button" class="btn btn-primary mb-3 btn-search">Search</button>
                </div>
              {{-- </form> --}}
            <div class="card-body">
                <h4 class="card-title mb-4">Kategori ITMP</h4>
                <div id="container" class="highcharts-light"></div>
                
                <div id="pie_chart" class="apex-charts" dir="ltr"></div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

<script>
    var chart = null;
    var token = "{{csrf_token()}}";
     function requestData() {    
        var tahun = $("#year").val();
        $.ajax({
				"url": "{{ route("dashboard.itmp") }}",
				"type": "POST",
				"dataType": "json",
				"data" : {"_token": token,'tahun':tahun},
				"success": function(data) {
					chart.series[0].setData(data);
				},
				"cache": false
			});
        }
    $(document).ready ( function(){
       
        // $("#year").datepicker({
        //     format: "yyyy",
        //     viewMode: "years", 
        //     minViewMode: "years",
        //     autoclose: true,
        // });
        requestData();
        $(document).on("click", ".btn-search", function(e) {
				e.preventDefault();
				requestData();
                requestData2();
                requestData3();
			});
   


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
            })
        });

// Build the chart
chart = Highcharts.chart('container', {
        chart: {
            plotBackgroundColor: null,
            plotBorderWidth: null,
            plotShadow: false,
            type: 'pie'
        },
        title: {
            text: 'Jumlah Permintaan Bedasarakan Kategori ITMP, 2023'
        },
        tooltip: {
            pointFormat: '{series.name}: <b>{point.y}</b>'
        },
        accessibility: {
            point: {
                valueSuffix: '%'
            }
        },
        credits: {
            enabled: false
        },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: {
                    enabled: true,
                    format: '<b>{point.name}</b>: {point.y} ',
                    connectorColor: 'silver'
                }
            }
        },
        series: [{
            name: 'jumlah',
            data: [
                // { name: 'Chrome', y: 73.24 },
                // { name: 'Edge', y: 12.93 },
                // { name: 'Firefox', y: 4.73 },
                // { name: 'Safari', y: 2.50 },
                // { name: 'Internet Explorer', y: 1.65 },
                // { name: 'Other', y: 4.93 }
            ]
        }]
    });

    })
</script>