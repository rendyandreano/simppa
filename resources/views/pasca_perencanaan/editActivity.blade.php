<style>
    #overlay{	
    position: fixed;
    top: 0;
    z-index: 100;
    width: 100%;
    height:100%;
    display: none;
    background: rgba(0,0,0,0.6);
    }
    .cv-spinner {
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;  
    }
    .spinner {
    width: 40px;
    height: 40px;
    border: 4px #ddd solid;
    border-top: 4px #2e93e6 solid;
    border-radius: 50%;
    animation: sp-anime 0.8s infinite linear;
    }
    @keyframes sp-anime {
    100% { 
        transform: rotate(360deg); 
    }
    }
    .is-hide{
    display:none;
    }
</style>
<div class="modal fade" id="modal-edit" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
      <div class="modal-content" style="min-height: 60vh">
        <div class="modal-header">
          <h5 class="modal-title" id="modal-title-edit">Edit Activity</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="edit_id_activity" id="edit_id_activity">
            <input type="hidden" name="edit_id_bobot_pasca" id="edit_id_bobot_pasca" value="{{ $id_pasca }}">
            <div class="mb-3 row">
                <label for="inputPassword" class="col-sm-4 col-form-label">Nama Activity <strong><code>*</code></strong></label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name='edit_activity' value="" id="edit_activity">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputPassword" class="col-sm-4 col-form-label">Tanggal Mulai <strong><code>*</code></strong></label>
                <div class="col-sm-8">
                    <div class="input-group" id="datepicker_tgl_mulai_activity">
                        <input type="text" class="form-control" placeholder="dd M, yyyy"
                            data-date-format="dd M, yyyy" data-date-container='#datepicker_tgl_mulai_activity' data-provide="datepicker"
                            data-date-autoclose="true" name='edit_tgl_mulai' value="" id="edit_tgl_mulai">

                        <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                    </div><!-- input-group -->
                    <label class="form-text px-1" style="color: #198754" id="label_act_tgl_mulai"></label>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputPassword" class="col-sm-4 col-form-label">Tanggal Selesai <strong><code>*</code></strong></label>
                <div class="col-sm-8">
                    <div class="input-group" id="datepicker_tgl_selesai_activity">
                        <input type="text" class="form-control" placeholder="dd M, yyyy"
                            data-date-format="dd M, yyyy" data-date-container='#datepicker_tgl_selesai_activity' data-provide="datepicker"
                            data-date-autoclose="true" name='edit_tgl_selesai' value="" id="edit_tgl_selesai">

                        <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                    </div><!-- input-group -->
                    <label class="form-text px-1" style="color: #198754" id="label_act_tgl_selesai"></label>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputPassword" class="col-sm-4 col-form-label">Deliverable <strong><code>*</code></strong></label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name='edit_deliverable' value="" id="edit_deliverable">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputPassword" class="col-sm-4 col-form-label">Convident Level <strong><code>*</code></strong></label>
                <div class="col-sm-8">
                    <select class="form-select" name="edit_convident_level" id="edit_convident_level">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputPassword" class="col-sm-4 col-form-label">Bobot <strong><code>*</code></strong></label>
                <div class="col-sm-6">
                    <input type="text" disabled class="form-control" name='edit_bobot' value="" id="edit_bobot">
                </div>
                <div class="col-sm-2">
                    <button type="button" class="btn btn-warning btn-sm m-2" id="btn-edit-bobot"><i class="fa fa-edit p-1"></i>Edit Bobot</button>
                    <button type="button" class="btn btn-danger btn-sm d-none m-2" id="btn-close-edit"><i class="fas fa-times p-1"></i> Cancel Edit</button>
                </div>
            </div>
            <div id="div_activity" class="d-none">
                <hr>
                <h5 class="modal-title mb-4" id="modal-title-edit">Edit Bobot</h5>
                <div class="row mt-4 div_bobot">
                    <div class="col-md-6">
                        <div class="mb-3 row" id="row-1">

                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3 row" id="row-2">

                        </div>
                    </div>
                </div>
                <div class="alert alert-info fade show" role="alert" id="hasil_sum_bobot">
                    <i class="mdi mdi-alert-circle-outline me-2"></i>
                    Total bobot activity adalah 
                </div>
                <div class="mb-4 mt-4" style="text-align: center">
                    <button class="btn btn-primary btn-sm" id="sum_bobot"><i class='bx bx-calculator m-1'></i>Hitung Bobot</button>
                </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" id='btn-submit-edit-activity' class="btn btn-primary">simpan</button>
        </div>
        </form>
      </div>
    </div>
    {{-- <div id="overlay">
        <div class="cv-spinner">
          <span class="spinner"></span>
        </div>
    </div> --}}
  </div>

  <script>
    $(document).ready(function(){
        $('#edit_tgl_mulai').on('change', function(){
            changeTanggaltoWeek($('#edit_tgl_mulai'), $('#label_act_tgl_mulai'));
        });

        $('#edit_tgl_selesai').on('change', function(){
            changeTanggaltoWeek($('#edit_tgl_selesai'), $('#label_act_tgl_selesai'));
        });


        $(document).on('click', '#btn-edit-activity', function(){ 
        var id = $(this).data('id');
            $.ajax({
                url: "{{route('pasca-perencanaan.editActivity')}}",
                //csrf
                headers: {'X-CSRF-TOKEN': token},
                type: 'POST',
                data: {id: id},
                beforeSend: function(){
                    Swal.fire({
                        html: 'Mohon Tunggu Sebentar, Sedang Mengambil Data',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        },
                    });
                },
                dataType: 'json',
                success: function(data){
                    Swal.close();
                    var tgl_mulai = new Date(data.kategori.tanggal_mulai);
                    var tgl_selesai = new Date(data.kategori.tanggal_selesai);
                    $('#edit_id_activity').val(data.kategori.id);
                    $('#edit_activity').val(data.kategori.nama_activity);
                    $('#edit_tgl_mulai').datepicker('setDate', tgl_mulai);
                    $('#edit_tgl_selesai').datepicker('setDate', tgl_selesai);
                    $('#edit_deliverable').val(data.kategori.deliverable);
                    $('#edit_convident_level').val(data.kategori.convident_level).change();
                    $('#edit_bobot').val(data.kategori.bobot);
                    changeTanggaltoWeek($('#edit_tgl_mulai'), $('#label_act_tgl_mulai'));
                    changeTanggaltoWeek($('#edit_tgl_selesai'), $('#label_act_tgl_selesai'));
                    $('#modal-edit').modal('show');
                    toastr.success("Data Berhasil Diambil!", "Success");
                },
                error: function(data){
                    Swal.close();
                    toastr.error("Data Gagal Diambil!", "Error");
                }
            })
        });

        $(document).on('click', '#btn-submit-edit-activity', function(){  
        var id = $('#edit_id_activity').val();
        var nama_activity = $('#edit_activity').val();
        var tanggal_mulai = $('#edit_tgl_mulai').val();
        var tanggal_selesai = $('#edit_tgl_selesai').val();
        var deliverable = $('#edit_deliverable').val();
        var convident_level = $('#edit_convident_level').val();
        var bobot = $('#edit_bobot').val();
        var values_bobot = $.map($('.edit_bobot_activity'), function (input) {
            var bobot = input.value;

            if (bobot === '' || bobot <= 0 || bobot > 100) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Bobot Activity Tidak Boleh Kosong, Nol, dan Lebih Dari 100!',
                });
                return false;
            }

            return {
                id: input.id,
                value: bobot
            };
        });

            $.ajax({
                url: "{{route('pasca-perencanaan.updateActivity')}}",
                //csrf
                headers: {'X-CSRF-TOKEN': token},
                type: 'POST',
                data: {id: id, nama_activity: nama_activity, tanggal_mulai: tanggal_mulai, tanggal_selesai: tanggal_selesai, deliverable: deliverable, convident_level: convident_level, bobot: bobot, bobot_activity: values_bobot},
                dataType: 'json',
                beforeSend: function(){
                    $('#btn-submit-edit-activity').attr('disabled', true);
                    $('#btn-submit-edit-activity').html('<i class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i> Loading...');
                },
                success: function(data){
                    if(data.status == 'success'){
                        $('#div_activity').toggle();
                        $('#div_activity').addClass('d-none');
                        $('#btn-close-edit').addClass('d-none');
                        $('#btn-edit-bobot').removeClass('d-none');
                        $('#btn-submit-edit-activity').attr('disabled', false);
                        $('.edit_bobot_activity').attr('disabled', true);
                        $('.edit_bobot_activity').val('');
                        $('.edit_nama_activity').text('');
                        $('#row-1').empty();
                        $('#row-2').empty();
                        $('#modal-edit').modal('hide');
                        Swal.fire ({
                            title: "Berhasil!",
                            text: "Data Berhasil Diubah!",
                            icon: "success",
                            showConfirmButton: false,
                            timer: 2000
                        });
                        $('#btn-submit-edit-activity').html('Simpan');
                        $('#btn-submit-edit-activity').attr('disabled', false);
                        
                        if(data.flag == 'true'){
                            $('#progress_mingguan').removeClass('d-none');
                            $('#upload_ba').removeClass('d-none');
                            $('#weight_factor').removeClass('d-none');
                            $('#alert_bobot_not_100').addClass('d-none');
                        } else {
                            $('#progress_mingguan').addClass('d-none');
                            $('#upload_ba').addClass('d-none');
                            $('#weight_factor').addClass('d-none');
                            $('#alert_bobot_not_100').removeClass('d-none');
                        }
                        
                        tableapproval.ajax.reload();
                        tableapproval.columns.adjust().draw();
                        table_timeline.ajax.reload(function_timeline);
                        table_timeline.columns.adjust().draw();
                    }else{
                        $('#btn-submit-edit-activity').attr('disabled', false);
                        $('#btn-submit-edit-activity').html('Simpan');
                        toastr.error("Data Gagal Diubah!", "Error");
                    }
                },
                error: function(data){
                    $('#btn-submit-edit-activity').attr('disabled', false);
                    $('#btn-submit-edit-activity').html('Simpan');
                    toastr.error("Data Gagal Diubah!", "Error");
                }
            })
        });


        $('#btn-edit-bobot').click(function(){
            $('#div_activity').toggle();
            $.ajax({
            url: "{{route('pasca-perencanaan.showbobot')}}",
            //csrf
            headers: {'X-CSRF-TOKEN': token},
            type: 'POST',
            data: {id: $('#edit_id_bobot_pasca').val()},
            dataType: 'json',
            beforeSend: function(){
                $('#btn-edit-bobot').attr('disabled', true);
                $('#btn-edit-bobot').html('<i class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i> Loading...');
            },
            success: function(data){
                $.each(data, function(key, value){
                    var row = (key < value.count / 2) ? 1 : 2;
                    var nama_activity = value.nama_activity;
                    var bobot_activity = value.bobot;
                    var id_activity = value.id;
                    var div = '<div class="mb-3 row"><div class="col-sm-7"><label for="inputPassword" class="col-form-label edit_nama_activity"><strong><code>*</code></strong></label></div><div class="col-sm-4"><input type="number" min="0" max="100" class="form-control edit_bobot_activity" name="edit_bobot_activity[]" value="" id="edit_bobot" disabled></div></div>';
                    $("#row-" + row).append(div);
                    $('.edit_nama_activity').last().text(nama_activity);
                    $('.edit_bobot_activity').last().val(bobot_activity);
                    $('.edit_bobot_activity').last().attr('id', id_activity);
                    $('#hasil_sum_bobot').html('<i class="mdi mdi-alert-circle-outline me-2"></i> Total bobot activity adalah ' + value.sum + '%');
                });
                $('#btn-edit-bobot').attr('disabled', false);
                $('#btn-edit-bobot').html('<i class="bx bx-edit-alt me-1"></i> Edit Bobot');
                $('#div_activity').removeClass('d-none');
                $('#div_activity').removeAttr("style");
                $('#btn-edit-bobot').addClass('d-none');
                $('#btn-close-edit').removeClass('d-none');
                $('#btn-submit-edit-activity').attr('disabled', true);
                $('.edit_bobot_activity').attr('disabled', false);
                toastr.success("Data Berhasil Diambil!", "Success");
                inputbobot();
            },
            error: function(data){
                toastr.error("Data Gagal Diambil!", "Error");
            }
            })
        });

        $('#btn-close-edit').click(function(){
            $('#div_activity').toggle();
            $('#div_activity').addClass('d-none');
            $('#div_activity').removeAttr("style");
            $('#btn-close-edit').addClass('d-none');
            $('#btn-edit-bobot').removeClass('d-none');
            $('#btn-submit-edit-activity').attr('disabled', false);
            $('.edit_bobot_activity').attr('disabled', true);
            $('.edit_bobot_activity').val('');
            $('.edit_nama_activity').text('');
            $('#row-1').empty();
            $('#row-2').empty();
        });

        $('#sum_bobot').click(function(){
            sumBobot();
        });

        function inputbobot(){            
            $('.edit_bobot_activity').off('keyup').on('keyup', function (e) {
                sumBobot();
            });
        }

        function sumBobot(){
            var sum = 0;
            $('.edit_bobot_activity').each(function(){
                value = parseFloat($(this).val());
                if (!isNaN(value)) {
                    sum += value;
                }
            });
            if (sum == 100) {
                $('#hasil_sum_bobot').removeClass('alert-info');
                $('#hasil_sum_bobot').removeClass('alert-danger');
                $('#hasil_sum_bobot').addClass('alert-success');
                $('#hasil_sum_bobot').html('<i class="mdi mdi-check-all me-2">Jumlah bobot anda Adalah '+sum+'%');
                $('#btn-submit-edit-activity').attr('disabled', false);
            }else{
                $('#hasil_sum_bobot').removeClass('alert-info');
                $('#hasil_sum_bobot').removeClass('alert-success');
                $('#hasil_sum_bobot').addClass('alert-danger');
                $('#hasil_sum_bobot').html('<i class="mdi mdi-alert-outline me-2"></i>Jumlah bobot anda Adalah '+sum+'%,<br> Harap Periksa Kembali, Jumlah Bobot Harus 100%');
                $('#btn-submit-edit-activity').attr('disabled', true);
            }
        }

        $('#modal-edit').on('hide.bs.modal', function () {
            $('#div_activity').toggle();
            $('#div_activity').addClass('d-none');
            $('#div_activity').removeAttr("style");
            $('#btn-close-edit').addClass('d-none');
            $('#btn-edit-bobot').removeClass('d-none');
            $('#btn-submit-edit-activity').attr('disabled', false);
            $('.edit_bobot_activity').attr('disabled', true);
            $('.edit_bobot_activity').val('');
            $('.edit_nama_activity').text('');
            $('#row-1').empty();
            $('#row-2').empty();
        })
    });
  </script>