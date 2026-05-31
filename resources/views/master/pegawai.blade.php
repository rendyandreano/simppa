@extends("layouts.app")
@section("content")
<style>
    .dt-buttons{
        /* float: right; */
    }
</style>

<div class="main-content">
    {!! Toastr::message() !!}
<div class="page-content">
<div class="container-fluid">
<div class="page-title-box d-sm-flex align-items-center justify-content-between">
    <h4 class="mb-sm-0 font-size-18">{{$title}}</h4>
 </div>
 <div class="col-xl-6">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title mb-4">Reset Password</h4>

            <form action='javascript:;' class='form form-password' method="POST" autocomplate="off">
                <div class="mb-3">
                    <label class="form-label">Nama Pegawai</label>
                    <select name="nama" class="form-select" id="nama_select">

                    </select>
                </div>
                <div class="form-group mb-4">
                    <label for="input-date1">New Password</label>
                    <div class="input-group auth-pass-inputgroup">
                        <input type="password" id="new_password" minlength="8" name="new_password" class="form-control" autocomplete="false" placeholder="Masukkan Kata Sandi" aria-label="Password" aria-describedby="password-addon" required>
                        <button class="btn btn-info" type="button" id="password-addon"><i class="mdi mdi-eye-outline"></i></button>
                    </div>
                    {{-- <small class="pesan"></small> --}}
                </div>
                <div class="form-group mb-4">
                    <label for="formrow-firstname-input" class="form-label">Confirm New Password</label>
                    <div class="input-group auth-pass-inputgroup">
                        <input type="password" id="new_password_confrim" minlength="8" name="new_password_confrim" autocomplete="false" class="form-control" placeholder="Masukkan Kata Sandi" required>
                        <button class="btn btn-info password_" type="button" id="password_"><i class="mdi mdi-eye-outline " id='chage_icon'></i></button>
                    </div>
                    <div class="pesan">

                    </div>
                </div>

                <div  class="mt-4" style=" text-align:right">
                    <button type="submit" id="btn-simpan-pegawai" class="btn btn-primary w-md btn_simpan">Simpan</button>
                </div>
            </form>
        </div>
        <!-- end card body -->
    </div>
    <!-- end card -->
</div>


@include("layouts.footer")
@endsection
@section("js")
    <script>
        let btn_submit = document.getElementById("btn-simpan-pegawai");
        var token_2 = "{{ csrf_token() }}";
        $(".password_" ).on( "click", function(e) {
            e.preventDefault();
            var input = $(this).parent().find('input');
            if (input.attr('type')==="text"){
                $('#chage_icon').removeClass('mdi-eye-off').addClass('mdi-eye-outline');
            }else{
                $('#chage_icon').removeClass("mdi-eye-outline").addClass( "mdi-eye-off" );
            }
            // console.log(input.attr('type'));
            input.attr('type') === 'password' ? input.attr('type','text') : input.attr('type','password');
        });
        $(document).on('keyup','#new_password',function (params) {
          let password = $(this).val();
          let confrim_password = $('#new_password_confrim').val();
          if (confrim_password==password) {
            $('.btn_simpan').attr('disabled',false);
            $('.pesan').html("<small style='font-weight: 700;color:green;'>Password cocok</small>");
          }else{
            $('.btn_simpan').attr('disabled',true);
            $('.pesan').html("<small style='font-weight: 700;color:red;'>Password tidak cocok, tolong dicek lagi</small>");
          }
          
        });
        $(document).on('keyup','#new_password_confrim',function (params) {
          let confrim_password = $(this).val();
          let password = $('#new_password').val();

          if (confrim_password==password) {
            $('.btn_simpan').attr('disabled',false);
            $('.pesan').html("<small style='font-weight: 700;color:green;'>Password cocok</small>");
          }else{
            $('.btn_simpan').attr('disabled',true);
            $('.pesan').html("<small style='font-weight: 700;color:red;'>Password tidak cocok, tolong dicek lagi</small>");
          }
        //   console.log(isi);
          
        });
        $(document).ready(function() {
          $('#nama_select').select2({
            placeholder: "Pilih...",
            allowClear: true,
            minimumInputLength: 2,
            ajax: {
                method: "post",
                url: "{{ route("pegawai.getdata") }}",
                data: function (params) {
                  return {
                    "search": $.trim(params.term),
                    "_token": "{{ csrf_token() }}"
                  };
              },
                dataType: "json",
                processResults: function (r) {
                  var res = [];
                  // console.log(r.data);

                    $.each(r.data, function(i, v) {
                      res.push({
                        "id": v.nik,
                        "text": v.nama+' ('+v.nik+')',
                        // "text": v.id_parent+'. '+v.nama,
                      });
                                });
                  return {results:res};
                },
                cache: true
              }
            // dirimu gae ajax op html seh ?? gae ajax. iku mau mek jajal , tp lho ajax e gak enek..
          });
      });

      btn_submit.addEventListener("click", function () {
        let nama_select = $('#nama_select').val();
        let new_password = $('#new_password').val();
		    let new_password_confrim = $('#new_password_confrim').val();
        $('#nama_select').prop('required',true);
        $('#new_password').prop('required',true);
        $('#new_password_confrim').prop('required',true);
        if (nama_select.length){
            var form = new FormData();
            $('#btn-submit').prop('disabled',true);
            // console.log(form);
            form.append("nik", nama_select);
            form.append("new_password", new_password);
            form.append("_token", token_2);
            $.ajax({
              type : "POST",
              url : "{{ route('pegawai.simpan') }}",
              data : form,
              cache : false,
              contentType : false,
              processData : false,
              success : function (r) {
                // console.log(r);
                if (r.status == 1) {
                  toastr.success("Berhasil","Data Berhasil Dibuat");
                  location.reload();
                  $('.btn-simpan-pegawai').prop('disabled',false);
                } else {
                  $('.btn-simpan-pegawai').prop('disabled',false);
                  toastr.error("Galat!", "Data Gagal Dibuat");
                }
              },
              error	: function (x, e) {
                // console.log(x);
                $('.btn-simpan-pegawai').prop('disabled',false);
                toastr.error("Galat!", "Data Gagal Dibuat");
              }
            });
        }

      });
    </script>
@endsection