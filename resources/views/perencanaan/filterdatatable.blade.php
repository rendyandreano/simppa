<script>
    // untuk datatable yg on progres
    // alert('dd');
    function clone_table_perencanaan2() {
        $("#table_perencanaan2 thead tr:eq(1) th").each(function (i,datas) {
        // console.log(i);

        var iName = this.hasAttribute("data-name") ? this.getAttribute("data-name").trim().toLowerCase() : "";
        let data_type = $(datas).data('type');
        if (data_type == "text") {
            var placeholder = $(this).text();
            $(this).html('<form autocomplate="off" autofill="off"><input type="text" class="form-control"/></form>');
            $("input", this).on("keyup change clear", function () {
                if (tableperencanaan2 instanceof $.fn.dataTable.Api) {
                    if (tableperencanaan2.column(i).search() !== this.value) {
                        // clearTimeout(typingTimeout);

                        let iValue = this.value;

                        typingTimeout = setTimeout(function () {
                            tableperencanaan2.column(i).search(iValue).draw();
                        }, 700);
                    }
                }
            });
        }else if(data_type == "number"){
            var placeholder = $(this).text();
            $(this).html('<input type="text" class="form-control"/>');
            $("input", this).on("keyup change clear", function () {
                if (tableperencanaan2 instanceof $.fn.dataTable.Api) {
                    if (tableperencanaan2.column(i).search() !== this.value) {
                        // clearTimeout(typingTimeout);

                        let iValue = this.value;

                        typingTimeout = setTimeout(function () {
                            tableperencanaan2.column(i).search(iValue).draw();
                        }, 700);
                    }
                }
            });
        }else if(data_type == "date"){
            var placeholder = $(this).text();
            $(this).html('<div class="form-inline justify-content-center"><form autocomplate="off" autofill="off"><input type="text" class="form-control datepicker-here datatable-input" data-column="'+ i +'"/></form></div>');
            $("input", this).on("keyup change clear", function () {
                if (tableperencanaan2 instanceof $.fn.dataTable.Api) {
                    if (tableperencanaan2.column(i).search() !== this.value) {
                        // clearTimeout(typingTimeout);

                        let iValue = this.value;

                        typingTimeout = setTimeout(function () {
                            tableperencanaan2.column(i).search(iValue).draw();
                        }, 700);
                    }
                }
            });
            $(".datepicker-here").datepicker({
                language: 'en',
                dateformat: 'yyyy-mm-dd',
                autoclose: true,
                clearButton: true,
                onSelect: function (formattedDate, date, inst) {
                    if (tableperencanaan2 instanceof $.fn.dataTable.Api) {
                        if (tableperencanaan2.column(i).search() !== formattedDate) {
                            tableperencanaan2.column(i).search(formattedDate).draw();
                        }
                    }
                }
            });
        }else if(data_type == "select"){
            var placeholder = $(this).text();
            var options = "";
            if (iName=='jenis_aplikasi') {
                options += '<option value="">Semua</option>';
					@foreach (typeaplikasi() as $k1 => $v1)
						options += '<option value="{{ $k1 }}">{{ ucwords($v1) }}</option>';
					@endforeach
            }else if(iName=='periode'){
                options += '<option value="">Semua</option>';
                @if ($periode)
                    @foreach ($periode_array as $k => $v)
						options += '<option value="{{ $v->id }}">{{ ucwords($v->nama) }}</option>';
					@endforeach
                @endif

            }else if(iName=='status'){
                options += '<option value="">Semua</option>';
                @if (arr_status_perencanaan('',true))
                    @foreach (arr_status_perencanaan('',true) as $key =>$v2 )
                        options += '<option value="{{ $key }}">{{ ucwords($v2) }}</option>';
                    @endforeach

                @endif
            }else if(iName=='jenis_ajuan'){
                    options += '<option value="">Semua</option>';
                    @if (jenisajuan(''))
                        @foreach (jenisajuan('') as $key =>$v2 )
                            options += '<option value="{{ $key }}">{{ ucwords($v2) }}</option>';
                        @endforeach

                    @endif
            }else if(iName=='kategoriitmp'){
                    options += '<option value="">Semua</option>';
                    @if ($itmp_array)
                        @foreach ($itmp_array as $key =>$v2 )
                            options += '<option value="{{ $v2->id }}">{{ ucwords($v2->nama) }}</option>';
                        @endforeach

                    @endif
            }else if(iName=='prioritas'){
                    options += '<option value="">Semua</option>';
                   
                    @foreach(prioritas_array('') as $key =>$v2 )
                        options += '<option value="{{ $key }}">{{ ucwords($v2) }}</option>';
                    @endforeach
                }
            $(this).html('<div class="form-inline justify-content-center"><select class="form-select" name="'+ iName +'">'+ options + '</select></div>');
            // $(this).html('<input type="text" class="form-control"/>');
            $("select", this).on("change", function (e) {
				if (tableperencanaan2 instanceof $.fn.dataTable.Api) {
					if (tableperencanaan2.column(i).search() !== this.value) {
						tableperencanaan2.column(i).search(this.value).draw();
					}
				}
			});
        }else{
            // $(this).css({"display":"none"});
            // show_hide_column();
            $(this).html('');
            // $(this).attr("disabled",true);
         }
        });
    }



    //untuk datatable final

    function clone_table_perencanaan3() {
        $("#table_perencanaan3 thead tr:eq(1) th").each(function (i,datas) {
        // console.log(i);
            var iName = this.hasAttribute("data-name") ? this.getAttribute("data-name").trim().toLowerCase() : "";
            let data_type = $(datas).data('type');
            if (data_type == "text") {
                var placeholder = $(this).text();
                $(this).html('<form autocomplate="off" autofill="off"><input type="text" class="form-control"/></form>');
                $("input", this).on("keyup change clear", function () {
                    if (tableperencanaan3 instanceof $.fn.dataTable.Api) {
                        if (tableperencanaan3.column(i).search() !== this.value) {
                            // clearTimeout(typingTimeout);

                            let iValue = this.value;

                            typingTimeout = setTimeout(function () {
                                tableperencanaan3.column(i).search(iValue).draw();
                            }, 700);
                        }
                    }
                });
            }else if(data_type == "number"){
                var placeholder = $(this).text();
                $(this).html('<input type="text" class="form-control"/>');
                $("input", this).on("keyup change clear", function () {
                    if (tableperencanaan3 instanceof $.fn.dataTable.Api) {
                        if (tableperencanaan3.column(i).search() !== this.value) {
                            // clearTimeout(typingTimeout);

                            let iValue = this.value;

                            typingTimeout = setTimeout(function () {
                                tableperencanaan3.column(i).search(iValue).draw();
                            }, 700);
                        }
                    }
                });
            }else if(data_type == "date"){
                var placeholder = $(this).text();
                $(this).html('<div class="form-inline justify-content-center"><form autocomplate="off" autofill="off"><input type="text" class="form-control datepicker-here datatable-input" data-column="'+ i +'"/></form></div>');
                $("input", this).on("keyup change clear", function () {
                    if (tableperencanaan3 instanceof $.fn.dataTable.Api) {
                        if (tableperencanaan3.column(i).search() !== this.value) {
                            // clearTimeout(typingTimeout);

                            let iValue = this.value;

                            typingTimeout = setTimeout(function () {
                                tableperencanaan3.column(i).search(iValue).draw();
                            }, 700);
                        }
                    }
                });
                $(".datepicker-here").datepicker({
                    language: 'en',
                    dateformat: 'yyyy-mm-dd',
                    autoclose: true,
                    clearButton: true,
                    onSelect: function (formattedDate, date, inst) {
                        if (tableperencanaan3 instanceof $.fn.dataTable.Api) {
                            if (tableperencanaan3.column(i).search() !== formattedDate) {
                                tableperencanaan3.column(i).search(formattedDate).draw();
                            }
                        }
                    }
                });
            }else if(data_type == "select"){
                var placeholder = $(this).text();
                var options = "";
                if (iName=='jenis_aplikasi') {
                    options += '<option value="">Semua</option>';
                        @foreach (typeaplikasi() as $k1 => $v1)
                            options += '<option value="{{ $k1 }}">{{ ucwords($v1) }}</option>';
                        @endforeach
                }else if(iName=='periode'){
                    options += '<option value="">Semua</option>';
                    @if ($periode)
                        @foreach ($periode_array as $k => $v)
                            options += '<option value="{{ $v->id }}">{{ ucwords($v->nama) }}</option>';
                        @endforeach
                    @endif

                }else if(iName=='status'){
                    options += '<option value="">Semua</option>';
                    @if (arr_status_perencanaan('',true))
                        @foreach (arr_status_perencanaan('',true) as $key =>$v2 )
                            options += '<option value="{{ $key }}">{{ ucwords($v2) }}</option>';
                        @endforeach

                    @endif
                }else if(iName=='jenis_ajuan'){
                    options += '<option value="">Semua</option>';
                    @if (jenisajuan(''))
                        @foreach (jenisajuan('') as $key =>$v2 )
                            options += '<option value="{{ $key }}">{{ ucwords($v2) }}</option>';
                        @endforeach

                    @endif
                }else if(iName=='kategoriitmp'){
                    options += '<option value="">Semua</option>';
                    @if ($itmp_array)
                        @foreach ($itmp_array as $key =>$v2 )
                            options += '<option value="{{ $v2->id }}">{{ ucwords($v2->nama) }}</option>';
                        @endforeach

                    @endif
                }else if(iName=='prioritas'){
                    options += '<option value="">Semua</option>';
                   
                    @foreach(prioritas_array('') as $key =>$v2 )
                        options += '<option value="{{ $key }}">{{ ucwords($v2) }}</option>';
                    @endforeach
                }
                $(this).html('<div class="form-inline justify-content-center"><select class="form-select" name="'+ iName +'">'+ options + '</select></div>');
                // $(this).html('<input type="text" class="form-control"/>');
                $("select", this).on("change", function (e) {
                    if (tableperencanaan3 instanceof $.fn.dataTable.Api) {
                        if (tableperencanaan3.column(i).search() !== this.value) {
                            tableperencanaan3.column(i).search(this.value).draw();
                        }
                    }
                });
            }else{
                // $(this).css({"display":"none"});
                // show_hide_column();
                $(this).html('');
                // $(this).attr("disabled",true);
            }
        });
    }



</script>
