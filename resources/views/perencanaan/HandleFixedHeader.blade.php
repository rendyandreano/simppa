<script>
    // $(document).on('click','.tab_value',function(a){
    //     var id = $(this).data('id');
    //     console.log(id);
    // });
    function tab_value(params) {
        $('#kode_tab').val(params);
       
        if (params==1) {
            // console.log(params);
           
            $(".t_per").css("width",'3050px');
            tableperencanaan.ajax.reload();
            tableperencanaan.columns.adjust().draw();
           
        }else if(params==2){
            $(document).ready(function () {

                if ($('#table_perencanaan2').length){
                    // console.log('1');
                    $(".t_per2").css("width",'3050px');
                    tableperencanaan2.ajax.reload();
                    tableperencanaan2.columns.adjust().draw();
                }else{
                    $(".t_per2").css("width",'3050px');
                    $('.t_per2').attr('id','table_perencanaan2');
                    table_perencanaan2();
                    $("#table_perencanaan2 thead tr").clone(true).appendTo("#table_perencanaan2 thead");
                    clone_table_perencanaan2();
                    
                }

            })
        }else if(params==3 ){
            $(document).ready(function () {
                if ($('#table_perencanaan3').length){
                    $(".t_per3").css("width",'3050px');
                    tableperencanaan3.ajax.reload();
                    tableperencanaan3.columns.adjust().draw();
                    
                }else{
                    $(".t_per3").css("width",'3050px');
                    $('.t_per3').attr('id','table_perencanaan3');
                    table_perencanaan3();
                    $("#table_perencanaan3 thead tr").clone(true).appendTo("#table_perencanaan3 thead");
                    clone_table_perencanaan3();
                }

            })

        }
        // if(activeTab){
        //         $('#tablist a[href="' + activeTab + '"]').tab('show');
        //         location.reload();
        //     }
        // tableperencanaan.columns.adjust().draw();
    }
    function getTableItemInput() {
		var forms = {};
		var inputs, selects = null;

		if ($("table.table.dataTable.no-footer.fixedHeader-floating").length > 0) {
			inputs = $("table.table.dataTable.no-footer.fixedHeader-floating tr:eq(1) th input");
			selects = $("table.table.dataTable.no-footer.fixedHeader-floating thead tr:eq(1) th select");
		} else {
			inputs = $("#table_perencanaan thead tr:eq(1) th input");
			selects = $("#table_perencanaan thead tr:eq(1) th select");
		}

		if (inputs.length > 0) {
			for (var i = inputs.length - 1; i >= 0; i--) {
				var iname = inputs[i].getAttribute("name");
				forms[iname] = $(inputs[i]).val();
			}
		}

		if (selects.length > 0) {
			for (var i = selects.length - 1; i >= 0; i--) {
				var iname = selects[i].getAttribute("name");
				forms[iname] = $(selects[i]).val();
			}
		}
		
		return forms;
	}
     function handleFixedHeader() {
        // console.log($("table.table.dataTable.no-footer.fixedHeader-floating").length);
		if ($("table.table.dataTable.no-footer.fixedHeader-floating").length > 0) {
			let jQthat = $("table.table.dataTable.no-footer.fixedHeader-floating");
			
			if (!jQthat.hasClass("wrapper-added")) {
				jQthat.addClass("wrapper-added");
				jQthat.css("display", "block");
				jQthat.css("overflow-x", "scroll");
				jQthat.css("left", $(".scroll-wrapper2").offset().left);

				if (jQthat.length > 0) {
					jQthat[0].style.removeProperty("min-width");
					jQthat[0].style.removeProperty("width");
				}

				if (!jQthat.hasClass("init-scroll-added")) {
					// console.log('dddds');
					jQthat.addClass("init-scroll-added");
					jQthat.width($(".scroll-wrapper2").width() - 2);
					jQthat.find("thead").width($("#table_perencanaan").width() + 3);
					jQthat.scrollLeft($(".scroll-wrapper2").scrollLeft());
				}

				var isUserScroll = false;

				jQthat.mousedown(function (e) {
					isUserScroll = true;
				}).mouseup(function (e) {
					isUserScroll = false;
				}).mouseout(function (e) {
					isUserScroll = false;
				});

				jQthat.scroll(function() {
					// console.log('sss');
					$(".scroll-wrapper2").scrollLeft(jQthat.scrollLeft());
					$(".scroll-wrapper1").scrollLeft(jQthat.scrollLeft());
				});

				$(".scroll-wrapper2").scroll(function () {
					if (!isUserScroll) {
						// console.log('dd');
						jQthat.scrollLeft($(".scroll-wrapper2").scrollLeft());
					}
				});

				$("#table_perencanaan thead tr").find("th:first-child").removeClass("sticky-left");
			}
		} else {
			$("#table_perencanaan thead tr").find("th:first-child").addClass("sticky-left");
		}
	  } 
      function handleFixedHeader2() {
		if ($("table.table.dataTable.no-footer.fixedHeader-floating").length > 0) {
			let jQthat = $("table.table.dataTable.no-footer.fixedHeader-floating");

			if (!jQthat.hasClass("wrapper-added")) {
				jQthat.addClass("wrapper-added");
				jQthat.css("display", "block");
				jQthat.css("overflow-x", "scroll");
				jQthat.css("left", $(".scroll-wrapper4").offset().left);

				if (jQthat.length > 0) {
					jQthat[0].style.removeProperty("min-width");
					jQthat[0].style.removeProperty("width");
				}

				if (!jQthat.hasClass("init-scroll-added")) {
					jQthat.addClass("init-scroll-added");
					jQthat.width($(".scroll-wrapper2").width() - 2);
					jQthat.find("thead").width($("#table_perencanaan2").width() + 3);
					jQthat.scrollLeft($(".scroll-wrapper4").scrollLeft());
				}

				var isUserScroll = false;

				jQthat.mousedown(function (e) {
					isUserScroll = true;
				}).mouseup(function (e) {
					isUserScroll = false;
				}).mouseout(function (e) {
					isUserScroll = false;
				});

				jQthat.scroll(function() {
					$(".scroll-wrapper4").scrollLeft(jQthat.scrollLeft());
					$(".scroll-wrapper3").scrollLeft(jQthat.scrollLeft());
				});

				$(".scroll-wrapper4").scroll(function () {
					if (!isUserScroll) {
						jQthat.scrollLeft($(".scroll-wrapper4").scrollLeft());
					}
				});

				$("#table_perencanaan2 thead tr").find("th:first-child").removeClass("sticky-left");
			}
		} else {
			$("#table_perencanaan2 thead tr").find("th:first-child").addClass("sticky-left");
		}
	}
      function handleFixedHeader3() {
		if ($("table.table.dataTable.no-footer.fixedHeader-floating").length > 0) {
			let jQthat = $("table.table.dataTable.no-footer.fixedHeader-floating");

			if (!jQthat.hasClass("wrapper-added")) {
				jQthat.addClass("wrapper-added");
				jQthat.css("display", "block");
				jQthat.css("overflow-x", "scroll");
				jQthat.css("left", $(".scroll-wrapper6").offset().left);

				if (jQthat.length > 0) {
					jQthat[0].style.removeProperty("min-width");
					jQthat[0].style.removeProperty("width");
				}

				if (!jQthat.hasClass("init-scroll-added")) {
					jQthat.addClass("init-scroll-added");
					jQthat.width($(".scroll-wrapper6").width() - 2);
					jQthat.find("thead").width($("#table_perencanaan3").width() + 3);
					jQthat.scrollLeft($(".scroll-wrapper6").scrollLeft());
				}

				var isUserScroll = false;

				jQthat.mousedown(function (e) {
					isUserScroll = true;
				}).mouseup(function (e) {
					isUserScroll = false;
				}).mouseout(function (e) {
					isUserScroll = false;
				});

				jQthat.scroll(function() {
					$(".scroll-wrapper6").scrollLeft(jQthat.scrollLeft());
					$(".scroll-wrapper5").scrollLeft(jQthat.scrollLeft());
				});

				$(".scroll-wrapper6").scroll(function () {
					if (!isUserScroll) {
						jQthat.scrollLeft($(".scroll-wrapper6").scrollLeft());
					}
				});

				$("#table_perencanaan3 thead tr").find("th:first-child").removeClass("sticky-left");
			}
		} else {
			$("#table_perencanaan3 thead tr").find("th:first-child").addClass("sticky-left");
		}
	}
</script>