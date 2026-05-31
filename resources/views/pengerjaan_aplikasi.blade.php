@extends("layouts.app")
@section("content")
@yield('css')
<style>
     #table_perencanaan > tbody > tr { cursor: pointer; }
     #table_perencanaan > tbody > tr:hover { background-color: #00000030; }
     .scroller { height: 1px; }
     .scroll-wrapper1 { border: none; overflow-x: auto; overflow-y: hidden; }
     .scroll-wrapper2 { overflow-x: auto; }
     table.dataTable {
       clear: both;
       margin-top: 0px !important;
       margin-bottom: 0px !important;
       max-width: none !important;
       border-collapse: separate !important;
       width: 3000px !important;
   }
   table.dataTable > thead > tr > th{
    text-align: center;
   }
   .dtfh-floatingparenthead{
            top:70px !important;
            overflow-x: auto !important;
            display: block !important;
            height: max-content !important;
        }
</style>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedheader/3.2.4/css/fixedHeader.bootstrap4.min.css">
<div class="main-content">
    {!! Toastr::message() !!}
    <div class="page-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Filter</h4>
                        <div class="row">
                            <div class="col-md-4">
                                <div>
                                    <label class="form-label">Nomor</label>
                                    <input class="form-control" value="" name="nomor" id="nomor" type="text" placeholder="nomor">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div>
                                    <label class="form-label">Periode</label>
                                    <select name="periode" id="periode" class="form-select">
                                        <option value="0">Semua</option>
                                        @foreach ($periode as $val)
                                        <option value="{{$val->id}}">{{$val->nama}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div>
                                    <label class="form-label">Jenis Aplikasi</label>
                                    <select name="jenis" id="jenis" class="form-select">
                                        <option value="0">Semua</option>
                                        @foreach (typeaplikasi() as $key=>$val)
                                        <option value="{{$key}}">{{$val}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4" >
                            <div class="col-md-4">
                                <div>
                                    <label class="form-label">Status</label>
                                    <select name="status_id" id="status_id" class="form-select">
                                        <option value="0">Semua</option>
                                        @foreach (arr_status_perencanaan('',true) as $key=>$val)
                                            <option value="{{$key}}">{{$val}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div>
                                    <label class="form-label">Jenis Ajuan</label>
                                    <select name="ajuan" id="ajuan" class="form-select">
                                        <option value="0">Semua</option>
                                        @foreach (jenisajuan('') as $key =>$v2 )
                                        <option value="{{$key}}">{{$v2}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div>
                                    <label class="form-label">Prioritas</label>
                                    <select name="prioritas" id="prioritas" class="form-select">
                                        <option value="0">Semua</option>
                                        @foreach(prioritas_array('') as $key =>$v2 )
                                        <option value="{{$key}}">{{$v2}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button type="button" id="btn-submit" class="btn btn-primary waves-effect waves-light mt-4" style="float: right;">
                            <i class="bx bx-search-alt font-size-16 align-middle me-2"></i> Filter
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">List Data</h4>
                        <div class='table-responsive'>
                            <table class="table table-bordered table-striped " id='table_perencanaan'>
                                <thead>
                                    <tr>
                                        <th >Aksi</th>
                                        <th >No</th>
                                        <th >Nomor</th>
                                        <th >Nama Aplikasi</th>
                                        <th >Status</th>
                                        <th >Periode</th>
                                        <th >Nama PIC</th>
                                        <th >Departemen</th>
                                        <th >kompartemen</th>
                                        <th >Jenis Aplikasi</th>
                                        <th >Kategori ITMP</th>
                                        <th >Tgl Pengajuan</th>
                                        <th >Jenis Ajuan</th>
                                        <th >Catatan</th>
                                        <th >User Entry </th>
                                        <th >File Ba </th>
                                        <th >Prioritas </th>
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
@endsection