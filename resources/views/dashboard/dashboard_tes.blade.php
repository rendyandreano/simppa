@extends('layouts.app')
@section('content')
    {!! Toastr::message() !!}
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Dashboard</h4>
                        </div>
                    </div>
                </div>
                {{--                @if (auth()->user()->role == 'Admin TI') --}}
                @include('dashboard.dashboard_pie')
                @include('dashboard.dashboard_pie_aplikasi')
                @include('dashboard.dashboard_unit')
                {{--                @endif --}}
                <!-- end page title -->
                @if (auth()->user()->pegawai->unit_id != 'PBD200')
                    @if (auth()->user()->grade > '20F' or auth()->user()->grade > 'xx')
                        {{--        User --}}
                        <div class="row">
                            <div class="col-xl-4">
                                <div class="card overflow-hidden">
                                    <div class="bg-primary-cus-soft bg-soft">
                                        <div class="row">
                                            <div class="col-7">
                                                <div class="text-primary-cus p-3">
                                                    <h5 class="text-primary-cus">Selamat Datang !</h5>
                                                    <p>SIMAPP Dashboard</p>
                                                </div>
                                            </div>
                                            <div class="col-5 align-self-end">
                                                <img src="{{ asset('assets/images/profile-img.png') }}" alt=""
                                                    class="img-fluid">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-0">
                                        <div class="row">
                                            <div class="col-sm-12 pb-4">
                                                <div class="avatar-md profile-user-wid mb-4">
                                                    @if (is_null(auth()->user()->pegawai->foto))
                                                        <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @else
                                                        <img src="{{ auth()->user()->pegawai->foto }}"
                                                            onerror="this.onerror=null;this.src='{{ asset('assets/images/users/avatar-1.jpg') }}'"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @endif

                                                </div>
                                                <h5 class="font-size-15 text-truncate">{{ auth()->user()->nama }}</h5>
                                                <p class="text-muted mb-0 text-truncate">
                                                    {{ auth()->user()->role == 'Bpo' ? 'BPO/Business Process Owner' : auth()->user()->role }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-8">
                                <div class="row">
                                    @if (env('FITUR_MIGRASI') == 'Down')
                                        <div class="col-md-4">
                                            <a href="{{ route('coming_soon') }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Sedang Dalam Proses
                                                                    Pengerjaan</p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_sedang_dikerjakan == null ? '0' : $data_sedang_dikerjakan }}
                                                                </h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                                    <span class="avatar-title">
                                                                        <i class="bx bx-copy-alt font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('coming_soon') }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Sedang Dalam Proses
                                                                    Persetujuan</p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_dalam_proses == null ? '0' : $data_dalam_proses }}
                                                                </h4>
                                                            </div>
                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-purchase-tag-alt font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('coming_soon') }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Telah Mendapat Persetujuan
                                                                </p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_selesai == null ? '0' : $data_selesai }}</h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center ">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-archive-in font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @else
                                        <div class="col-md-4">
                                            <a href="{{ route('sp-bpo', ['data' => 'default']) }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Sedang Dalam Proses
                                                                    Pengerjaan</p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_sedang_dikerjakan == null ? '0' : $data_sedang_dikerjakan }}
                                                                </h4>
                                                            </div>
                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-pen font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('sp-bpo', ['data' => 'dalam_proses']) }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Sedang Sedang Dalam Proses
                                                                    Persetujuan</p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_dalam_proses == null ? '0' : $data_dalam_proses }}
                                                                </h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                                    <span class="avatar-title">
                                                                        <i class="bx bx-copy-alt font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('sp-bpo', ['data' => 'data_done']) }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Telah Mendapat Persetujuan
                                                                </p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_selesai == null ? '0' : $data_selesai }}</h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center ">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-check-double font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                                <div class="card bg-primary-cus-soft bg-soft">
                                    <div>
                                        <div class="row">
                                            <div class="col-7">
                                                <div class="text-primary-cus p-3">
                                                    <h5 class="text-primary-cus">Mulailah Berinovasi !</h5>
                                                    <p><strong>SIMAPP</strong> Sebagai Wadah Untuk Mengelola Perencanaan
                                                        <Aplikasi></Aplikasi> di <br> <strong>PT PETROKIMIA GRESIK</strong>
                                                    </p>

                                                </div>
                                            </div>
                                            <div class="col-5 align-self-end">
                                                <img src="{{ asset('assets/images/verification-img.png') }}"
                                                    alt="" class="img-fluid" style="width: 41%;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end row -->

                            </div>
                            <div class="col-xl-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start">
                                            <div class="me-2">
                                                <h5 class="card-title mb-4">Status Pengajuan</h5>
                                            </div>
                                        </div>
                                        <div data-simplebar class="mt-2" style="max-height: 280px;">
                                            <ul class="verti-timeline list-unstyled">
                                                @php
                                                    $index = true;
                                                @endphp
                                                @foreach ($data_log as $items)
                                                    @if ($index)
                                                        @if (env('FITUR_MIGRASI') == 'Down')
                                                            <li class="event-list active">
                                                                <div class="event-timeline-dot">
                                                                    <i
                                                                        class="bx bxs-right-arrow-circle font-size-18 bx-fade-right"></i>
                                                                </div>
                                                                <div class="d-flex">
                                                                    <div class="flex-shrink-0 me-3">
                                                                        <h5 class="font-size-14">
                                                                            {{ date_format(date_create($items->created_at), 'D, d M h:i A') }}<i
                                                                                class="bx bx-right-arrow-alt font-size-16 text-primary-cus align-middle ms-2"></i>
                                                                        </h5>
                                                                    </div>
                                                                    <div class="flex-grow-1">
                                                                        <div>
                                                                            @if ($items->status == 1)
                                                                                {{ $items->nama }} <span
                                                                                    class="fw-semibold"
                                                                                    style="color: #50a5f1;">
                                                                                    Menyetujui</span> Formulir dengan Nama
                                                                                Aplikasi: <span
                                                                                    class="fw-semibold">{{ $items->nama_aplikasi }}</span>
                                                                                <a href="{{ route('coming_soon') }}">
                                                                                    Lihat Detail Formulir</a>
                                                                            @elseif($items->status == 0)
                                                                                {{ $items->nama }} <span
                                                                                    class="fw-semibold"
                                                                                    style="color: #f1b44c;"> Menolak</span>
                                                                                Formulir dengan Nama Aplikasi: <span
                                                                                    class="fw-semibold">{{ $items->nama_aplikasi }}</span>
                                                                                <a href="{{ route('coming_soon') }}">
                                                                                    Lihat Detail Formulir</a>
                                                                            @elseif($items->status == 2)
                                                                                {{ $items->nama }} <span
                                                                                    class="fw-semibold"
                                                                                    style="color: #74788d;">
                                                                                    Disposisi</span> Formulir dengan Nama
                                                                                Aplikasi: <span
                                                                                    class="fw-semibold">{{ $items->nama_aplikasi }}</span>
                                                                                <a href="{{ route('coming_soon') }}">
                                                                                    Lihat Detail Formulir</a>
                                                                            @elseif($items->status == 3)
                                                                                {{ $items->nama }} <span
                                                                                    class="fw-semibold"
                                                                                    style="color: #f46a6a;"> Remedial
                                                                                    Test</span> Formulir dengan Nama
                                                                                Aplikasi: <span
                                                                                    class="fw-semibold">{{ $items->nama_aplikasi }}</span>
                                                                                <a href="{{ route('coming_soon') }}">
                                                                                    Lihat Detail Formulir</a>
                                                                            @elseif($items->status == 4)
                                                                                {{ $items->nama }} <span
                                                                                    class="fw-semibold"
                                                                                    style="color: #343a40;"> Revisi
                                                                                    Khusus</span> Formulir dengan Nama
                                                                                Aplikasi: <span
                                                                                    class="fw-semibold">{{ $items->nama_aplikasi }}</span>
                                                                                <a href="{{ route('coming_soon') }}">
                                                                                    Lihat Detail Formulir</a>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        @else
                                                            <li class="event-list active">
                                                                <div class="event-timeline-dot">
                                                                    <i
                                                                        class="bx bxs-right-arrow-circle font-size-18 bx-fade-right"></i>
                                                                </div>
                                                                <div class="d-flex">
                                                                    <div class="flex-shrink-0 me-3">
                                                                        <h5 class="font-size-14">
                                                                            {{ date_format(date_create($items->created_at), 'D, d M h:i A') }}<i
                                                                                class="bx bx-right-arrow-alt font-size-16 text-primary-cus align-middle ms-2"></i>
                                                                        </h5>
                                                                    </div>
                                                                    <div class="flex-grow-1">
                                                                        <div>
                                                                            @if ($items->status == 1)
                                                                                {{ $items->nama }} <span
                                                                                    class="fw-semibold"
                                                                                    style="color: #50a5f1;">
                                                                                    Menyetujui</span> Formulir dengan Nama
                                                                                Aplikasi: <span
                                                                                    class="fw-semibold">{{ $items->nama_aplikasi }}</span>
                                                                                <a
                                                                                    href="{{ route('detail-sp-bpo', $items->kode_formulir) }}">
                                                                                    Lihat Detail Formulir</a>
                                                                            @elseif($items->status == 0)
                                                                                {{ $items->nama }} <span
                                                                                    class="fw-semibold"
                                                                                    style="color: #f1b44c;"> Menolak</span>
                                                                                Formulir dengan Nama Aplikasi: <span
                                                                                    class="fw-semibold">{{ $items->nama_aplikasi }}</span>
                                                                                <a
                                                                                    href="{{ route('detail-sp-bpo', $items->kode_formulir) }}">
                                                                                    Lihat Detail Formulir</a>
                                                                            @elseif($items->status == 2)
                                                                                {{ $items->nama }} <span
                                                                                    class="fw-semibold"
                                                                                    style="color: #74788d;">
                                                                                    Disposisi</span> Formulir dengan Nama
                                                                                Aplikasi: <span
                                                                                    class="fw-semibold">{{ $items->nama_aplikasi }}</span>
                                                                                <a
                                                                                    href="{{ route('detail-sp-bpo', $items->kode_formulir) }}">
                                                                                    Lihat Detail Formulir</a>
                                                                            @elseif($items->status == 3)
                                                                                {{ $items->nama }} <span
                                                                                    class="fw-semibold"
                                                                                    style="color: #f46a6a;"> Remedial
                                                                                    Test</span> Formulir dengan Nama
                                                                                Aplikasi: <span
                                                                                    class="fw-semibold">{{ $items->nama_aplikasi }}</span>
                                                                                <a
                                                                                    href="{{ route('detail-sp-bpo', $items->kode_formulir) }}">
                                                                                    Lihat Detail Formulir</a>
                                                                            @elseif($items->status == 4)
                                                                                {{ $items->nama }} <span
                                                                                    class="fw-semibold"
                                                                                    style="color: #343a40;"> Revisi
                                                                                    Khusus</span> Formulir dengan Nama
                                                                                Aplikasi: <span
                                                                                    class="fw-semibold">{{ $items->nama_aplikasi }}</span>
                                                                                <a
                                                                                    href="{{ route('detail-sp-bpo', $items->kode_formulir) }}">
                                                                                    Lihat Detail Formulir</a>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        @endif

                                                        @php
                                                            $index = false;
                                                        @endphp
                                                    @else
                                                        <li class="event-list">
                                                            <div class="event-timeline-dot">
                                                                <i class="bx bx-right-arrow-circle font-size-18"></i>
                                                            </div>
                                                            <div class="d-flex">
                                                                <div class="flex-shrink-0 me-3">
                                                                    <h5 class="font-size-14">
                                                                        {{ date_format($items->created_at, 'D, d M h:i A') }}<i
                                                                            class="bx bx-right-arrow-alt font-size-16 text-primary-cus align-middle ms-2"></i>
                                                                    </h5>
                                                                </div>
                                                                <div class="flex-grow-1">
                                                                    <div>
                                                                        @if ($items->status == 1)
                                                                            {{ $items->nama }} <span class="fw-semibold"
                                                                                style="color: #50a5f1;"> Menyetujui</span>
                                                                            Formulir dengan Nama Aplikasi: <span
                                                                                class="fw-semibold">{{ $items->nama_aplikasi }}</span>
                                                                        @elseif($items->status == 0)
                                                                            {{ $items->nama }} <span class="fw-semibold"
                                                                                style="color: #f1b44c;"> Menolak</span>
                                                                            Formulir dengan Nama Aplikasi: <span
                                                                                class="fw-semibold">{{ $items->nama_aplikasi }}</span>
                                                                        @elseif($items->status == 2)
                                                                            {{ $items->nama }} <span class="fw-semibold"
                                                                                style="color: #74788d;"> Disposisi</span>
                                                                            Formulir dengan Nama Aplikasi: <span
                                                                                class="fw-semibold">{{ $items->nama_aplikasi }}</span>
                                                                        @elseif($items->status == 3)
                                                                            {{ $items->nama }} <span class="fw-semibold"
                                                                                style="color: #f46a6a;"> Remedial
                                                                                Test</span> Formulir dengan Nama Aplikasi:
                                                                            <span
                                                                                class="fw-semibold">{{ $items->nama_aplikasi }}</span>
                                                                        @elseif($items->status == 4)
                                                                            {{ $items->nama }} <span class="fw-semibold"
                                                                                style="color: #343a40;"> Revisi
                                                                                Khusus</span> Formulir dengan Nama Aplikasi:
                                                                            <span
                                                                                class="fw-semibold">{{ $items->nama_aplikasi }}</span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    @endif
                                                @endforeach

                                            </ul>
                                        </div>
                                        @if (env('FITUR_MIGRASI') == 'Down')
                                            <div class="text-center mt-4"><a href="{{ route('coming_soon') }}"
                                                    class="btn btn-primary waves-effect waves-light btn-sm">Lihat Detail
                                                    Pengajuan <i class="mdi mdi-arrow-right ms-1"></i></a></div>
                                        @else
                                            <div class="text-center mt-4"><a href="{{ route('sp-bpo') }}"
                                                    class="btn btn-primary waves-effect waves-light btn-sm">Lihat Detail
                                                    Pengajuan <i class="mdi mdi-arrow-right ms-1"></i></a></div>
                                        @endif


                                    </div>
                                </div>
                                <!-- end card -->
                            </div>

                        </div>
                    @elseif(auth()->user()->grade >= '20' and auth()->user()->grade <= '21')
                        {{--        VP UNIT KERJA --}}
                        <div class="row">
                            <div class="col-xl-4">
                                <div class="card overflow-hidden">
                                    <div class="bg-primary-cus-soft bg-soft">
                                        <div class="row">
                                            <div class="col-7">
                                                <div class="text-primary-cus p-3">
                                                    <h5 class="text-primary-cus">Selamat Datang !</h5>
                                                    <p>SIMAPP Dashboard</p>
                                                </div>
                                            </div>
                                            <div class="col-5 align-self-end">
                                                <img src="{{ asset('assets/images/profile-img.png') }}" alt=""
                                                    class="img-fluid">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-0">
                                        <div class="row">
                                            <div class="col-sm-12 pb-4">
                                                <div class="avatar-md profile-user-wid mb-4">
                                                    @if (is_null(auth()->user()->pegawai->foto))
                                                        <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @else
                                                        <img src="{{ auth()->user()->pegawai->foto }}"
                                                            onerror="this.onerror=null;this.src='{{ asset('assets/images/users/avatar-1.jpg') }}'"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @endif

                                                </div>
                                                <h5 class="font-size-15 text-truncate">{{ auth()->user()->nama }}</h5>
                                                <p class="text-muted mb-0 text-truncate">
                                                    {{ auth()->user()->role == 'Bpo' ? 'BPO/Business Process Owner' : auth()->user()->role }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-3">Presentase Kinerja</h4>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div id="radialBar-chart" class="apex-charts"></div>
                                            </div>
                                        </div>
                                        <p class="text-muted mb-0">Kami membuat pemikiran digital, grafis, dan dimensional.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-8">
                                <div class="row">
                                    @if (env('FITUR_MIGRASI') == 'Down')
                                        <div class="col-md-4">
                                            <a href="{{ route('coming_soon') }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Sedang Dalam Proses
                                                                    Pengerjaan</p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_sedang_dikerjakan == null ? '0' : $data_sedang_dikerjakan }}
                                                                </h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                                    <span class="avatar-title">
                                                                        <i class="bx bx-copy-alt font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('coming_soon') }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Sedang Dalam Proses
                                                                    Persetujuan</p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_dalam_proses == null ? '0' : $data_dalam_proses }}
                                                                </h4>
                                                            </div>
                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-purchase-tag-alt font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('coming_soon') }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Telah Mendapat Persetujuan
                                                                </p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_selesai == null ? '0' : $data_selesai }}</h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center ">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-archive-in font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @else
                                        <div class="col-md-4">
                                            <a href="{{ route('sp-vp-migrasi', ['data' => 'default']) }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Sedang Dalam Proses
                                                                    Pengerjaan</p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_sedang_dikerjakan == null ? '0' : $data_sedang_dikerjakan }}
                                                                </h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                                    <span class="avatar-title">
                                                                        <i class="bx bx-copy-alt font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('sp-vp-migrasi', ['data' => 'dalam_proses']) }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Sedang Dalam Proses
                                                                    Persetujuan</p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_dalam_proses == null ? '0' : $data_dalam_proses }}
                                                                </h4>
                                                            </div>
                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-purchase-tag-alt font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('sp-vp-migrasi', ['data' => 'data_done']) }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Telah Mendapat Persetujuan
                                                                </p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_selesai == null ? '0' : $data_selesai }}</h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center ">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-archive-in font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                                <!-- end row -->

                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-sm-flex flex-wrap">
                                            <h4 class="card-title mb-4">Formulir Pengajuan</h4>
                                            <div class="ms-auto">
                                                <ul class="nav nav-pills">
                                                    <li class="">
                                                        <select class="nav-link" style="outline: none;" name=""
                                                            id="data_year">
                                                            @foreach ($tahun as $items)
                                                                <option class="nav-item" value="{{ $items->year }}"
                                                                    {{ \Carbon\Carbon::now()->format('Y') == $items->year ? 'selected' : '' }}>
                                                                    {{ $items->year }}</option>
                                                                {{--                                                                <option class="nav-item" value="{{$items}}" {{\Carbon\Carbon::now()->format("Y") == $items? "selected":""}}>{{$items}}</option> --}}
                                                            @endforeach
                                                        </select>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div id="stacked-column-chart" class="apex-charts" dir="ltr"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(auth()->user()->grade >= '10' and auth()->user()->grade < '11')
                        {{--        SVP UNIT KERJA --}}
                        <div class="row">
                            <div class="col-xl-4">
                                <div class="card overflow-hidden">
                                    <div class="bg-primary-cus-soft bg-soft">
                                        <div class="row">
                                            <div class="col-7">
                                                <div class="text-primary-cus p-3">
                                                    <h5 class="text-primary-cus">Selamat Datang !</h5>
                                                    <p>SIMAPP Dashboard</p>
                                                </div>
                                            </div>
                                            <div class="col-5 align-self-end">
                                                <img src="{{ asset('assets/images/profile-img.png') }}" alt=""
                                                    class="img-fluid">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-0">
                                        <div class="row">
                                            <div class="col-sm-12 pb-4">
                                                <div class="avatar-md profile-user-wid mb-4">
                                                    @if (is_null(auth()->user()->pegawai->foto))
                                                        <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @else
                                                        <img src="{{ auth()->user()->pegawai->foto }}"
                                                            onerror="this.onerror=null;this.src='{{ asset('assets/images/users/avatar-1.jpg') }}'"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @endif

                                                </div>
                                                <h5 class="font-size-15 text-truncate">{{ auth()->user()->nama }}</h5>
                                                <p class="text-muted mb-0 text-truncate">
                                                    {{ auth()->user()->role == 'Bpo' ? 'BPO/Business Process Owner' : auth()->user()->role }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-3">Presentase Kinerja</h4>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div id="radialBar-chart" class="apex-charts"></div>
                                            </div>
                                        </div>
                                        <p class="text-muted mb-0">Kami membuat pemikiran digital, grafis, dan dimensional.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-8">
                                <div class="row">
                                    @if (env('FITUR_MIGRASI') == 'Down')
                                        <div class="col-md-4">
                                            <a href="{{ route('coming_soon') }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Menunggu Persetujuan</p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_sedang_dikerjakan == null ? '0' : $data_sedang_dikerjakan }}
                                                                </h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                                    <span class="avatar-title">
                                                                        <i class="bx bx-copy-alt font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('coming_soon') }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Sedang Dalam Proses
                                                                    Persetujuan</p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_dalam_proses == null ? '0' : $data_dalam_proses }}
                                                                </h4>
                                                            </div>
                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-purchase-tag-alt font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('coming_soon') }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Formulir Telah Disetujui
                                                                </p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_selesai == null ? '0' : $data_selesai }}</h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center ">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-archive-in font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @else
                                        <div class="col-md-4">
                                            <a href="{{ route('sp-svp-migrasi', ['data' => 'default']) }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Menunggu Persetujuan</p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_sedang_dikerjakan == null ? '0' : $data_sedang_dikerjakan }}
                                                                </h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                                    <span class="avatar-title">
                                                                        <i class="bx bx-copy-alt font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('sp-svp-migrasi', ['data' => 'dalam_proses']) }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Sedang Dalam Proses
                                                                    Persetujuan</p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_dalam_proses == null ? '0' : $data_dalam_proses }}
                                                                </h4>
                                                            </div>
                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-purchase-tag-alt font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('sp-svp-migrasi', ['data' => 'data_done']) }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Formulir Telah Disetujui
                                                                </p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_selesai == null ? '0' : $data_selesai }}</h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center ">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-archive-in font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif


                                </div>
                                <!-- end row -->

                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-sm-flex flex-wrap">
                                            <h4 class="card-title mb-4">Formulir Pengajuan</h4>
                                            <div class="ms-auto">
                                                <ul class="nav nav-pills">
                                                    <li class="">
                                                        <select class="nav-link" style="outline: none;" name=""
                                                            id="data_year">
                                                            @foreach ($tahun as $items)
                                                                <option class="nav-item" value="{{ $items->year }}"
                                                                    {{ \Carbon\Carbon::now()->format('Y') == $items->year ? 'selected' : '' }}>
                                                                    {{ $items->year }}</option>
                                                                {{--                                                                <option class="nav-item" value="{{$items}}" {{\Carbon\Carbon::now()->format("Y") == $items? "selected":""}}>{{$items}}</option> --}}
                                                            @endforeach
                                                        </select>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div id="stacked-column-chart" class="apex-charts" dir="ltr"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @else
                    @if (auth()->user()->role == 'Super Admin')
                        {{--        Super Admin --}}
                        <div class="row">
                            <div class="col-xl-4">
                                <div class="card overflow-hidden">
                                    <div class="bg-primary-cus-soft bg-soft">
                                        <div class="row">
                                            <div class="col-7">
                                                <div class="text-primary-cus p-3">
                                                    <h5 class="text-primary-cus">Selamat Datang !</h5>
                                                    <p>SIMAPP Dashboard</p>
                                                </div>
                                            </div>
                                            <div class="col-5 align-self-end">
                                                <img src="assets/images/profile-img.png" alt=""
                                                    class="img-fluid">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-0">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div class="avatar-md profile-user-wid mb-4">
                                                    @if (is_null(auth()->user()->pegawai->foto))
                                                        <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @else
                                                        <img src="{{ auth()->user()->pegawai->foto }}"
                                                            onerror="this.onerror=null;this.src='{{ asset('assets/images/users/avatar-1.jpg') }}'"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @endif

                                                </div>
                                                <h5 class="font-size-15 text-truncate">{{ auth()->user()->nama }}</h5>
                                                <p class="text-muted mb-0 text-truncate">
                                                    {{ auth()->user()->role == 'Bpo' ? 'BPO/Business Process Owner' : auth()->user()->role }}
                                                </p>
                                            </div>

                                            <div class="col-sm-8">
                                                <div class="pt-4">

                                                    <div class="row">
                                                        <div class="col-6">
                                                            <h5 class="font-size-15">
                                                                {{ $data->pengajuan == null ? '0' : $data->pengajuan }}
                                                            </h5>
                                                            <p class="text-muted mb-0">Pengajuan Formulir</p>
                                                        </div>
                                                        <div class="col-6">
                                                            <h5 class="font-size-15">$1245</h5>
                                                            <p class="text-muted mb-0">Revenue</p>
                                                        </div>
                                                    </div>
                                                    <div class="mt-4">
                                                        <a href="javascript: void(0);"
                                                            class="btn btn-primary waves-effect waves-light btn-sm">View
                                                            Profile <i class="mdi mdi-arrow-right ms-1"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-3">Presentase Kinerja</h4>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                {{--                                                <p class="text-muted d-flex justify-content-center">Status Kinerja</p> --}}
                                                <div id="radialBar-chart" class="apex-charts"></div>
                                            </div>

                                        </div>
                                        <p class="text-muted mb-0">Kami membuat pemikiran digital, grafis, dan dimensional.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-8">
                                <div class="row">
                                    <div class="col-md-4">
                                        <a href="">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Menunggu Persetujuan</p>
                                                            <h4 class="mb-0">
                                                                {{ $data_sedang_dikerjakan == null ? '0' : $data_sedang_dikerjakan }}
                                                            </h4>
                                                        </div>

                                                        <div class="flex-shrink-0 align-self-center">
                                                            <div
                                                                class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                                <span class="avatar-title">
                                                                    <i class="bx bx-copy-alt font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Disetujui</p>
                                                            <h4 class="mb-0">
                                                                {{ $data_selesai == null ? '0' : $data_selesai }}</h4>
                                                        </div>

                                                        <div class="flex-shrink-0 align-self-center ">
                                                            <div
                                                                class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                <span class="avatar-title rounded-circle bg-primary-cus">
                                                                    <i class="bx bx-archive-in font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Revisi</p>
                                                            <h4 class="mb-0">
                                                                {{ $data->revisi == null ? '0' : $data->revisi }}</h4>
                                                        </div>
                                                        <div class="flex-shrink-0 align-self-center">
                                                            <div
                                                                class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                <span class="avatar-title rounded-circle bg-primary-cus">
                                                                    <i class="bx bx-purchase-tag-alt font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <!-- end row -->

                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-sm-flex flex-wrap">
                                            <h4 class="card-title mb-4">Formulir Pengajuan</h4>
                                            <div class="ms-auto">
                                                <ul class="nav nav-pills">
                                                    <li class="nav-item">
                                                        <a class="nav-link active" href="#">Tahunan</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div id="stacked-column-chart" class="apex-charts" dir="ltr"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(auth()->user()->role == 'Admin TI')
                        {{--        ADMIN TI --}}
                        <div class="row">
                            <div class="col-xl-4">
                                <div class="card overflow-hidden">
                                    <div class="bg-primary-cus-soft bg-soft">
                                        <div class="row">
                                            <div class="col-7">
                                                <div class="text-primary-cus p-3">
                                                    <h5 class="text-primary-cus">Selamat Datang !</h5>
                                                    <p>SIMAPP Dashboard</p>
                                                </div>
                                            </div>
                                            <div class="col-5 align-self-end">
                                                <img src="{{ asset('assets/images/profile-img.png') }}" alt=""
                                                    class="img-fluid">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-0">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="avatar-md profile-user-wid mb-4">
                                                    @if (is_null(auth()->user()->pegawai->foto))
                                                        <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @else
                                                        <img src="{{ auth()->user()->pegawai->foto }}"
                                                            onerror="this.onerror=null;this.src='{{ asset('assets/images/users/avatar-1.jpg') }}'"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @endif

                                                </div>
                                                <h5 class="font-size-15 text-truncate">{{ auth()->user()->nama }}</h5>
                                                <p class="text-muted mb-0 text-truncate">
                                                    {{ auth()->user()->role == 'Bpo' ? 'BPO/Business Process Owner' : auth()->user()->role }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-3">Presentase Kinerja</h4>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div id="radialBar-chart" class="apex-charts"></div>
                                            </div>
                                        </div>
                                        <p class="text-muted mb-0">Kami membuat pemikiran digital, grafis, dan dimensional.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-8">
                                <div class="row">
                                    <div class="col-md-4">
                                        <a href="#">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Sedang Dalam Proses Pengerjaan
                                                            </p>
                                                            <h4 class="mb-0">
                                                                {{ $data_sedang_dikerjakan == null ? '0' : $data_sedang_dikerjakan }}
                                                            </h4>
                                                        </div>

                                                        <div class="flex-shrink-0 align-self-center">
                                                            <div
                                                                class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                                <span class="avatar-title">
                                                                    <i class="bx bx-copy-alt font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="#">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Sedang Dalam Proses Pengerjaan
                                                            </p>
                                                            <h4 class="mb-0">
                                                                {{ $data_dalam_proses == null ? '0' : $data_dalam_proses }}
                                                            </h4>
                                                        </div>
                                                        <div class="flex-shrink-0 align-self-center">
                                                            <div
                                                                class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                <span class="avatar-title rounded-circle bg-primary-cus">
                                                                    <i class="bx bx-purchase-tag-alt font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="#">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Telah Mendapat Persetujuan</p>
                                                            <h4 class="mb-0">
                                                                {{ $data_selesai == null ? '0' : $data_selesai }}</h4>
                                                        </div>

                                                        <div class="flex-shrink-0 align-self-center ">
                                                            <div
                                                                class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                <span class="avatar-title rounded-circle bg-primary-cus">
                                                                    <i class="bx bx-archive-in font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <!-- end row -->

                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-sm-flex flex-wrap">
                                            <h4 class="card-title mb-4">Formulir Pengajuan</h4>
                                            <div class="ms-auto">
                                                <ul class="nav nav-pills">
                                                    <li class="">
                                                        <select class="nav-link" style="outline: none;" name=""
                                                            id="data_year">
                                                            @foreach ($tahun as $items)
                                                                <option class="nav-item" value="{{ $items->year }}"
                                                                    {{ \Carbon\Carbon::now()->format('Y') == $items->year ? 'selected' : '' }}>
                                                                    {{ $items->year }}</option>
                                                                {{--                                                                <option class="nav-item" value="{{$items}}" {{\Carbon\Carbon::now()->format("Y") == $items? "selected":""}}>{{$items}}</option> --}}
                                                            @endforeach
                                                        </select>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div id="stacked-column-chart" class="apex-charts" dir="ltr"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(auth()->user()->grade >= '20' and auth()->user()->grade < '21')
                        {{--        VP TI --}}
                        <div class="row">
                            <div class="col-xl-4">
                                <div class="card overflow-hidden">
                                    <div class="bg-primary-cus-soft bg-soft">
                                        <div class="row">
                                            <div class="col-7">
                                                <div class="text-primary-cus p-3">
                                                    <h5 class="text-primary-cus">Selamat Datang !</h5>
                                                    <p>SIMAPP Dashboard</p>
                                                </div>
                                            </div>
                                            <div class="col-5 align-self-end">
                                                <img src="{{ asset('assets/images/profile-img.png') }}" alt=""
                                                    class="img-fluid">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-0">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="avatar-md profile-user-wid mb-4">
                                                    @if (is_null(auth()->user()->pegawai->foto))
                                                        <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @else
                                                        <img src="{{ auth()->user()->pegawai->foto }}"
                                                            onerror="this.onerror=null;this.src='{{ asset('assets/images/users/avatar-1.jpg') }}'"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @endif
                                                </div>
                                                <h5 class="font-size-15 text-truncate">{{ auth()->user()->nama }}</h5>
                                                <p class="text-muted mb-0 text-truncate">
                                                    {{ auth()->user()->role == 'Bpo' ? 'BPO/Business Process Owner' : auth()->user()->role }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-3">Presentase Kinerja</h4>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                {{--                                                <p class="text-muted d-flex justify-content-center">Status Kinerja</p> --}}
                                                <div id="radialBar-chart" class="apex-charts"></div>
                                            </div>
                                        </div>
                                        <p class="text-muted mb-0">Kami membuat pemikiran digital, grafis, dan dimensional.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-8">
                                <div class="row">
                                    <div class="col-md-4">
                                        <a href="{{ route('sp-vp-ti-migrasi', ['data' => 'default']) }}">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Sedang Dalam Proses Pengerjaan
                                                            </p>
                                                            <h4 class="mb-0">
                                                                {{ $data_sedang_dikerjakan == null ? '0' : $data_sedang_dikerjakan }}
                                                            </h4>
                                                        </div>

                                                        <div class="flex-shrink-0 align-self-center">
                                                            <div
                                                                class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                                <span class="avatar-title">
                                                                    <i class="bx bx-copy-alt font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="{{ route('sp-vp-ti-migrasi', ['data' => 'dalam_proses']) }}">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Sedang Dalam Proses Persetujuan
                                                            </p>
                                                            <h4 class="mb-0">
                                                                {{ $data_dalam_proses == null ? '0' : $data_dalam_proses }}
                                                            </h4>
                                                        </div>
                                                        <div class="flex-shrink-0 align-self-center">
                                                            <div
                                                                class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                <span class="avatar-title rounded-circle bg-primary-cus">
                                                                    <i class="bx bx-purchase-tag-alt font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="{{ route('sp-vp-ti-migrasi', ['data' => 'data_done']) }}">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Telah Mendapat Persetujuan</p>
                                                            <h4 class="mb-0">
                                                                {{ $data_selesai == null ? '0' : $data_selesai }}</h4>
                                                        </div>

                                                        <div class="flex-shrink-0 align-self-center ">
                                                            <div
                                                                class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                <span class="avatar-title rounded-circle bg-primary-cus">
                                                                    <i class="bx bx-archive-in font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                </div>
                                <!-- end row -->

                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-sm-flex flex-wrap">
                                            <h4 class="card-title mb-4">Formulir Pengajuan</h4>
                                            <div class="ms-auto">
                                                <ul class="nav nav-pills">
                                                    <li class="nav-item">
                                                        <select class="nav-link" style="outline: none;" name=""
                                                            id="data_year">
                                                            @foreach ($tahun as $items)
                                                                <option class="nav-item" value="{{ $items->year }}"
                                                                    {{ \Carbon\Carbon::now()->format('Y') == $items->year ? 'selected' : '' }}>
                                                                    {{ $items->year }}</option>
                                                                {{--                                                                <option class="nav-item" value="{{$items}}" {{\Carbon\Carbon::now()->format("Y") == $items? "selected":""}}>{{$items}}</option> --}}
                                                            @endforeach
                                                        </select>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div id="stacked-column-chart" class="apex-charts" dir="ltr"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(auth()->user()->role == 'Lead Business Analyst')
                        {{--        LBA --}}
                        <div class="row">
                            <div class="col-xl-4">
                                <div class="card overflow-hidden">
                                    <div class="bg-primary-cus-soft bg-soft">
                                        <div class="row">
                                            <div class="col-7">
                                                <div class="text-primary-cus p-3">
                                                    <h5 class="text-primary-cus">Selamat Datang !</h5>
                                                    <p>SIMAPP Dashboard</p>
                                                </div>
                                            </div>
                                            <div class="col-5 align-self-end">
                                                <img src="{{ asset('assets/images/profile-img.png') }}" alt=""
                                                    class="img-fluid">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-0">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="avatar-md profile-user-wid mb-4">
                                                    @if (is_null(auth()->user()->pegawai->foto))
                                                        <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @else
                                                        <img src="{{ auth()->user()->pegawai->foto }}"
                                                            onerror="this.onerror=null;this.src='{{ asset('assets/images/users/avatar-1.jpg') }}'"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @endif

                                                </div>
                                                <h5 class="font-size-15 text-truncate">{{ auth()->user()->nama }}</h5>
                                                <p class="text-muted mb-0 text-truncate">
                                                    {{ auth()->user()->role == 'Bpo' ? 'BPO/Business Process Owner' : auth()->user()->role }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-3">Presentase Kinerja</h4>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div id="radialBar-chart" class="apex-charts"></div>
                                            </div>
                                        </div>
                                        <p class="text-muted mb-0">Kami membuat pemikiran digital, grafis, dan dimensional.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-8">
                                <div class="row">
                                    <div class="col-md-4">
                                        <a href="{{ route('sp-lba-migrasi', ['data' => 'default']) }}">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Sedang Dalam Proses Pengerjaan
                                                            </p>
                                                            <h4 class="mb-0">
                                                                {{ $data_sedang_dikerjakan == null ? '0' : $data_sedang_dikerjakan }}
                                                            </h4>
                                                        </div>

                                                        <div class="flex-shrink-0 align-self-center">
                                                            <div
                                                                class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                                <span class="avatar-title">
                                                                    <i class="bx bx-copy-alt font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="{{ route('sp-lba-migrasi', ['data' => 'dalam_proses']) }}">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Sedang Dalam Proses Pengerjaan
                                                            </p>
                                                            <h4 class="mb-0">
                                                                {{ $data_dalam_proses == null ? '0' : $data_dalam_proses }}
                                                            </h4>
                                                        </div>
                                                        <div class="flex-shrink-0 align-self-center">
                                                            <div
                                                                class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                <span class="avatar-title rounded-circle bg-primary-cus">
                                                                    <i class="bx bx-purchase-tag-alt font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="{{ route('sp-lba-migrasi', ['data' => 'data_done']) }}">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Telah Mendapat Persetujuan</p>
                                                            <h4 class="mb-0">
                                                                {{ $data_selesai == null ? '0' : $data_selesai }}</h4>
                                                        </div>

                                                        <div class="flex-shrink-0 align-self-center ">
                                                            <div
                                                                class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                <span class="avatar-title rounded-circle bg-primary-cus">
                                                                    <i class="bx bx-archive-in font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <!-- end row -->

                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-sm-flex flex-wrap">
                                            <h4 class="card-title mb-4">Formulir Pengajuan</h4>
                                            <div class="ms-auto">
                                                <ul class="nav nav-pills">
                                                    <li class="">
                                                        <select class="nav-link" style="outline: none;" name=""
                                                            id="data_year">
                                                            @foreach ($tahun as $items)
                                                                <option class="nav-item" value="{{ $items->year }}"
                                                                    {{ \Carbon\Carbon::now()->format('Y') == $items->year ? 'selected' : '' }}>
                                                                    {{ $items->year }}</option>
                                                                {{--                                                                <option class="nav-item" value="{{$items}}" {{\Carbon\Carbon::now()->format("Y") == $items? "selected":""}}>{{$items}}</option> --}}
                                                            @endforeach
                                                        </select>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div id="stacked-column-chart" class="apex-charts" dir="ltr"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(auth()->user()->role == 'Business Analyst')
                        {{--        BA --}}
                        <div class="row">
                            <div class="col-xl-4">
                                <div class="card overflow-hidden">
                                    <div class="bg-primary-cus-soft bg-soft">
                                        <div class="row">
                                            <div class="col-7">
                                                <div class="text-primary-cus p-3">
                                                    <h5 class="text-primary-cus">Selamat Datang !</h5>
                                                    <p>SIMAPP Dashboard</p>
                                                </div>
                                            </div>
                                            <div class="col-5 align-self-end">
                                                <img src="{{ asset('assets/images/profile-img.png') }}" alt=""
                                                    class="img-fluid">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-0">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="avatar-md profile-user-wid mb-4">
                                                    @if (is_null(auth()->user()->pegawai->foto))
                                                        <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @else
                                                        <img src="{{ auth()->user()->pegawai->foto }}"
                                                            onerror="this.onerror=null;this.src='{{ asset('assets/images/users/avatar-1.jpg') }}'"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @endif

                                                </div>
                                                <h5 class="font-size-15 text-truncate">{{ auth()->user()->nama }}</h5>
                                                <p class="text-muted mb-0 text-truncate">
                                                    {{ auth()->user()->role == 'Bpo' ? 'BPO/Business Process Owner' : auth()->user()->role }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-3">Presentase Kinerja</h4>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                {{--                                                <p class="text-muted d-flex justify-content-center">Status Kinerja</p> --}}
                                                <div id="radialBar-chart" class="apex-charts"></div>
                                            </div>
                                        </div>
                                        <p class="text-muted mb-0">Kami membuat pemikiran digital, grafis, dan dimensional.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-8">
                                <div class="row">
                                    <div class="col-md-4">
                                        <a href="{{ route('sp-ba-migrasi', ['data' => 'default']) }}">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Menunggu Persetujuan</p>
                                                            <h4 class="mb-0">
                                                                {{ $data_sedang_dikerjakan == null ? '0' : $data_sedang_dikerjakan }}
                                                            </h4>
                                                        </div>

                                                        <div class="flex-shrink-0 align-self-center">
                                                            <div
                                                                class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                                <span class="avatar-title">
                                                                    <i class="bx bx-copy-alt font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="{{ route('sp-ba-migrasi', ['data' => 'dalam_proses']) }}">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Total Pengajuan Formulir</p>
                                                            <h4 class="mb-0">
                                                                {{ $data_dalam_proses == null ? '0' : $data_dalam_proses }}
                                                            </h4>
                                                        </div>
                                                        <div class="flex-shrink-0 align-self-center">
                                                            <div
                                                                class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                <span class="avatar-title rounded-circle bg-primary-cus">
                                                                    <i class="bx bx-purchase-tag-alt font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="{{ route('sp-ba-migrasi', ['data' => 'data_done']) }}">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Formulir Telah Disetujui</p>
                                                            <h4 class="mb-0">
                                                                {{ $data_selesai == null ? '0' : $data_selesai }}</h4>
                                                        </div>

                                                        <div class="flex-shrink-0 align-self-center ">
                                                            <div
                                                                class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                <span class="avatar-title rounded-circle bg-primary-cus">
                                                                    <i class="bx bx-archive-in font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                </div>
                                <!-- end row -->

                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-sm-flex flex-wrap">
                                            <h4 class="card-title mb-4">Formulir Pengajuan</h4>
                                            <div class="ms-auto">
                                                <ul class="nav nav-pills">
                                                    <li class="nav-item">
                                                        <select class="nav-link" style="outline: none;" name=""
                                                            id="data_year">
                                                            @foreach ($tahun as $items)
                                                                <option class="nav-item" value="{{ $items->year }}"
                                                                    {{ \Carbon\Carbon::now()->format('Y') == $items->year ? 'selected' : '' }}>
                                                                    {{ $items->year }}</option>
                                                                {{--                                                                <option class="nav-item" value="{{$items}}" {{\Carbon\Carbon::now()->format("Y") == $items? "selected":""}}>{{$items}}</option> --}}
                                                            @endforeach
                                                        </select>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div id="stacked-column-chart" class="apex-charts" dir="ltr"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(auth()->user()->role == 'IT Pentester' or auth()->user()->role == 'IT Load Tester')
                        {{--        IT INFRASTRUKTUR --}}
                        <div class="row">
                            <div class="col-xl-4">
                                <div class="card overflow-hidden">
                                    <div class="bg-primary-cus-soft bg-soft">
                                        <div class="row">
                                            <div class="col-7">
                                                <div class="text-primary-cus p-3">
                                                    <h5 class="text-primary-cus">Selamat Datang !</h5>
                                                    <p>SIMAPP Dashboard</p>
                                                </div>
                                            </div>
                                            <div class="col-5 align-self-end">
                                                <img src="{{ asset('assets/images/profile-img.png') }}" alt=""
                                                    class="img-fluid">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-0">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="avatar-md profile-user-wid mb-4">
                                                    @if (is_null(auth()->user()->pegawai->foto))
                                                        <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @else
                                                        <img src="{{ auth()->user()->pegawai->foto }}"
                                                            onerror="this.onerror=null;this.src='{{ asset('assets/images/users/avatar-1.jpg') }}'"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @endif

                                                </div>
                                                <h5 class="font-size-15 text-truncate">{{ auth()->user()->nama }}</h5>
                                                <p class="text-muted mb-0 text-truncate">
                                                    {{ auth()->user()->role == 'Bpo' ? 'BPO/Business Process Owner' : auth()->user()->role }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-3">Presentase Kinerja</h4>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                {{--                                                <p class="text-muted d-flex justify-content-center">Status Kinerja</p> --}}
                                                <div id="radialBar-chart" class="apex-charts"></div>
                                            </div>
                                        </div>
                                        <p class="text-muted mb-0">Kami membuat pemikiran digital, grafis, dan dimensional.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-8">
                                <div class="row">
                                    @if (auth()->user()->role == 'IT Pentester')
                                        <div class="col-md-4">
                                            <a href="{{ route('sp-iti-bast-migrasi', ['data' => 'default']) }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Sedang Dalam Proses
                                                                    Pengerjaan</p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_sedang_dikerjakan == null ? '0' : $data_sedang_dikerjakan }}
                                                                </h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                                    <span class="avatar-title">
                                                                        <i class="bx bx-copy-alt font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('sp-iti-bast-migrasi', ['data' => 'dalam_proses']) }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Sedang Dalam Proses
                                                                    Persetujuan</p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_dalam_proses == null ? '0' : $data_dalam_proses }}
                                                                </h4>
                                                            </div>
                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-purchase-tag-alt font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('sp-iti-bast-migrasi', ['data' => 'data_done']) }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Telah Mendapat Persetujuan
                                                                </p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_selesai == null ? '0' : $data_selesai }}</h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center ">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-archive-in font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @elseif(auth()->user()->role == 'IT Load Tester')
                                        <div class="col-md-4">
                                            <a href="{{ route('sp-iti-production', ['data' => 'default']) }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Pengujian Load Production
                                                                </p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_sedang_dikerjakan == null ? '0' : $data_sedang_dikerjakan }}
                                                                </h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                                    <span class="avatar-title">
                                                                        <i class="bx bx-copy-alt font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('sp-iti-production', ['data' => 'dalam_proses']) }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Total Pengajuan Formulir
                                                                </p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_dalam_proses == null ? '0' : $data_dalam_proses }}
                                                                </h4>
                                                            </div>
                                                            <div class="flex-shrink-0 align-self-center">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-purchase-tag-alt font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="{{ route('sp-iti-production', ['data' => 'data_done']) }}">
                                                <div class="card mini-stats-wid">
                                                    <div class="card-body">
                                                        <div class="d-flex">
                                                            <div class="flex-grow-1">
                                                                <p class="text-muted fw-medium">Formulir Telah Disetujui
                                                                </p>
                                                                <h4 class="mb-0">
                                                                    {{ $data_selesai == null ? '0' : $data_selesai }}</h4>
                                                            </div>

                                                            <div class="flex-shrink-0 align-self-center ">
                                                                <div
                                                                    class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-primary-cus">
                                                                        <i class="bx bx-archive-in font-size-24"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif

                                </div>
                                <!-- end row -->

                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-sm-flex flex-wrap">
                                            <h4 class="card-title mb-4">Formulir Pengajuan</h4>
                                            <div class="ms-auto">
                                                <ul class="nav nav-pills">
                                                    <li class="nav-item">
                                                        <select class="nav-link" style="outline: none;" name=""
                                                            id="data_year">
                                                            @foreach ($tahun as $items)
                                                                <option class="nav-item" value="{{ $items->year }}"
                                                                    {{ \Carbon\Carbon::now()->format('Y') == $items->year ? 'selected' : '' }}>
                                                                    {{ $items->year }}</option>
                                                            @endforeach
                                                        </select>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div id="stacked-column-chart" class="apex-charts" dir="ltr"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(auth()->user()->role == 'Lead IT Infrastructure')
                        {{--       LEAD IT INFRASTRUKTUR --}}
                        <div class="row">
                            <div class="col-xl-4">
                                <div class="card overflow-hidden">
                                    <div class="bg-primary-cus-soft bg-soft">
                                        <div class="row">
                                            <div class="col-7">
                                                <div class="text-primary-cus p-3">
                                                    <h5 class="text-primary-cus">Selamat Datang !</h5>
                                                    <p>SIMAPP Dashboard</p>
                                                </div>
                                            </div>
                                            <div class="col-5 align-self-end">
                                                <img src="{{ asset('assets/images/profile-img.png') }}" alt=""
                                                    class="img-fluid">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-0">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="avatar-md profile-user-wid mb-4">
                                                    @if (is_null(auth()->user()->pegawai->foto))
                                                        <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @else
                                                        <img src="{{ auth()->user()->pegawai->foto }}"
                                                            onerror="this.onerror=null;this.src='{{ asset('assets/images/users/avatar-1.jpg') }}'"
                                                            alt="" class="img-thumbnail rounded-circle">
                                                    @endif
                                                </div>
                                                <h5 class="font-size-15 text-truncate">{{ auth()->user()->nama }}</h5>
                                                <p class="text-muted mb-0 text-truncate">
                                                    {{ auth()->user()->role == 'Bpo' ? 'BPO/Business Process Owner' : auth()->user()->role }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-3">Presentase Kinerja</h4>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <p class="text-muted d-flex justify-content-center">Status Kinerja</p>
                                                <div id="radialBar-chart" class="apex-charts"></div>
                                            </div>
                                        </div>
                                        <p class="text-muted mb-0">Kami membuat pemikiran digital, grafis, dan
                                            dimensional.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-8">
                                <div class="row">
                                    <div class="col-md-4">
                                        <a href="{{ route('sp-lii-pengajuan', ['data' => 'default']) }}">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Sedang Dalam Proses Pengerjaan
                                                            </p>
                                                            <h4 class="mb-0">
                                                                {{ $data_sedang_dikerjakan == null ? '0' : $data_sedang_dikerjakan }}
                                                            </h4>
                                                        </div>

                                                        <div class="flex-shrink-0 align-self-center">
                                                            <div
                                                                class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                                <span class="avatar-title">
                                                                    <i class="bx bx-copy-alt font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="{{ route('sp-lii-pengajuan', ['data' => 'dalam_proses']) }}">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Sedang Dalam Proses
                                                                Persetujuan</p>
                                                            <h4 class="mb-0">
                                                                {{ $data_dalam_proses == null ? '0' : $data_dalam_proses }}
                                                            </h4>
                                                        </div>

                                                        <div class="flex-shrink-0 align-self-center ">
                                                            <div
                                                                class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                <span class="avatar-title rounded-circle bg-primary-cus">
                                                                    <i class="bx bx-archive-in font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="{{ route('sp-lii-pengajuan', ['data' => 'data_done']) }}">
                                            <div class="card mini-stats-wid">
                                                <div class="card-body">
                                                    <div class="d-flex">
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted fw-medium">Telah Mendapat Persetujuan</p>
                                                            <h4 class="mb-0">
                                                                {{ $data_selesai == null ? '0' : $data_selesai }}</h4>
                                                        </div>
                                                        <div class="flex-shrink-0 align-self-center">
                                                            <div
                                                                class="avatar-sm rounded-circle bg-primary-cus mini-stat-icon">
                                                                <span class="avatar-title rounded-circle bg-primary-cus">
                                                                    <i class="bx bx-purchase-tag-alt font-size-24"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                </div>
                                <!-- end row -->

                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-sm-flex flex-wrap">
                                            <h4 class="card-title mb-4">Formulir Pengajuan</h4>
                                            <div class="ms-auto">
                                                <ul class="nav nav-pills">
                                                    <li class="nav-item">
                                                        <select class="nav-link" style="outline: none;" name=""
                                                            id="data_year">
                                                            @foreach ($tahun as $items)
                                                                <option class="nav-item" value="{{ $items->year }}"
                                                                    {{ \Carbon\Carbon::now()->format('Y') == $items->year ? 'selected' : '' }}>
                                                                    {{ $items->year }}</option>
                                                            @endforeach
                                                        </select>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div id="stacked-column-chart" class="apex-charts" dir="ltr"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
                <!-- end row -->

            </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

        <!-- Transaction Modal -->



        @include('layouts.footer')

    </div>
@endsection
@section('js')
    <!-- apexcharts -->
    <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            @if (auth()->user()->pegawai->unit_id != 'PBD200')
                @if (auth()->user()->grade >= '20' and auth()->user()->grade <= '21')
                    datachange("{{ route('data_crm_vp') }}")
                @elseif (auth()->user()->grade >= '10' and auth()->user()->grade < '11')
                    datachange("{{ route('data_crm_svp') }}")
                @endif
            @else
                @if (auth()->user()->role == 'Super Admin')
                    datachange()
                @elseif (auth()->user()->grade >= '20' and auth()->user()->grade < '21')
                    datachange("{{ route('data_crm_vp-ti') }}")
                @elseif (auth()->user()->role == 'Lead Business Analyst')
                    datachange("{{ route('data_crm_lba') }}");
                @elseif (auth()->user()->role == 'Business Analyst')
                    datachange("{{ route('data_crm_ba') }}")
                @elseif (auth()->user()->role == 'Developer')
                    datachange()
                @elseif (auth()->user()->role == 'IT Pentester')
                    datachange("{{ route('data_crm_ti_pent_infra') }}")
                @elseif (auth()->user()->role == 'IT Load Tester')
                    datachange("{{ route('data_crm_ti_infra') }}")
                @elseif (auth()->user()->role == 'Lead IT Infrastructure')
                    datachange("{{ route('data_crm_lii') }}")
                @endif
            @endif


            const chartColumn = new ApexCharts(document.querySelector("#stacked-column-chart"), {
                chart: {
                    height: 360,
                    type: "bar",
                    stacked: !0,
                    toolbar: {
                        show: !1
                    },
                    zoom: {
                        enabled: !0
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: !1,
                        columnWidth: "15%",
                        endingShape: "rounded"
                    }
                },
                series: [],
                dataLabels: {
                    enabled: !1
                },
                xaxis: {
                    categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct",
                        "Nov", "Dec"
                    ]
                },
                colors: ["#556ee6", "#34c38f"],
                legend: {
                    position: "bottom"
                },
                fill: {
                    opacity: 1
                }
            });
            chartColumn.render();

            let chartRadialOption = {
                chart: {
                    height: 200,
                    type: "radialBar",
                    offsetY: -10
                },
                plotOptions: {
                    radialBar: {
                        startAngle: -135,
                        endAngle: 135,
                        dataLabels: {
                            name: {
                                fontSize: "13px",
                                color: void 0,
                                offsetY: 60
                            },
                            value: {
                                offsetY: 22,
                                fontSize: "16px",
                                color: void 0,
                                formatter: function(e) {
                                    return e + "%"
                                }
                            }
                        }
                    }
                },
                @if (auth()->user()->role != 'IT Pentester' and auth()->user()->role != 'IT Load Tester')
                    @if (
                        $data_sedang_dikerjakan == null
                            ? 0
                            : intval((($data->pengajuan - $data_sedang_dikerjakan) / $data->pengajuan) * 100) >= 80)
                        colors: ["#009E3C"],
                    @elseif (
                        $data_sedang_dikerjakan == null
                            ? 0
                            : (intval((($data->pengajuan - $data_sedang_dikerjakan) / $data->pengajuan) * 100) < 80 and
                                intval((($data->pengajuan - $data_sedang_dikerjakan) / $data->pengajuan) * 100) >= 50))
                        colors: ["#FFD200"],
                    @elseif (
                        $data_sedang_dikerjakan == null
                            ? 0
                            : intval((($data->pengajuan - $data_sedang_dikerjakan) / $data->pengajuan) * 100) < 50)
                        @if ($data_sedang_dikerjakan == 0)
                            colors: ["#009E3C"],
                        @else
                            colors: ["#FA666D"],
                        @endif
                    @endif
                @else
                    @if ($data->dev == null ? 0 : intval((($data->pengajuan - $data->dev) / $data->pengajuan) * 100) >= 80)
                        colors: ["#009E3C"],
                    @elseif (
                        $data->dev == null
                            ? 0
                            : (intval((($data->pengajuan - $data->dev) / $data->pengajuan) * 100) < 80 and
                                intval((($data->pengajuan - $data->dev) / $data->pengajuan) * 100) >= 50))
                        colors: ["#FFD200"],
                    @elseif ($data->dev == null ? 0 : intval((($data->pengajuan - $data->dev) / $data->pengajuan) * 100) < 50)
                        @if ($data->dev == 0)
                            colors: ["#009E3C"],
                        @else
                            colors: ["#FA666D"],
                        @endif
                    @endif
                @endif
                fill: {
                    type: "gradient",
                    gradient: {
                        shade: "dark",
                        shadeIntensity: .15,
                        inverseColors: !1,
                        opacityFrom: 1,
                        opacityTo: 1,
                        stops: [0, 50, 65, 91]
                    }
                },
                stroke: {
                    dashArray: 4
                },
                series: [
                    {{ auth()->user()->role != ['IT Load Tester', 'IT Pentester'] ? ($data_sedang_dikerjakan == 0 ? 100 : intval((($data->pengajuan - $data_sedang_dikerjakan) / $data->pengajuan) * 100)) : intval((($data->pengajuan - $data_sedang_dikerjakan) / $data->pengajuan) * 100) }}
                ],
                labels: ["Rate"],

            };
            const chartRadial = new ApexCharts(document.querySelector("#radialBar-chart"), chartRadialOption);
            chartRadial.render();

            $('#data_year').on('change', check);

            function check() {
                @if (auth()->user()->pegawai->unit_id != 'PBD200')
                    @if (auth()->user()->grade >= '20' and auth()->user()->grade <= '21')
                        datachange("{{ route('data_crm_vp') }}")
                    @elseif (auth()->user()->grade >= '10' and auth()->user()->grade < '11')
                        datachange("{{ route('data_crm_svp') }}")
                    @endif
                @else
                    @if (auth()->user()->role == 'Super Admin')
                        datachange()
                    @elseif (auth()->user()->grade >= '20' and auth()->user()->grade < '21')
                        datachange("{{ route('data_crm_vp-ti') }}")
                    @elseif (auth()->user()->role == 'Lead Business Analyst')
                        datachange("{{ route('data_crm_lba') }}");
                    @elseif (auth()->user()->role == 'Business Analyst')
                        datachange("{{ route('data_crm_ba') }}")
                    @elseif (auth()->user()->role == 'Developer')
                        datachange()
                    @elseif (auth()->user()->role == 'IT Pentester' or auth()->user()->role == 'IT Load Tester')
                        datachange("{{ route('data_crm_ti_infra') }}")
                    @elseif (auth()->user()->role == 'Lead IT Infrastructure')
                        datachange("{{ route('data_crm_lii') }}")
                    @endif
                @endif
            }

            function datachange(route) {
                let value = document.getElementById("data_year").value;
                $.ajax({
                    url: route,
                    data: {
                        data_push: value
                    },
                    dataType: "json",
                    success: function(res) {
                        chartColumn.updateSeries([{
                                name: 'Pengajuan Formulir',
                                data: res[0]
                            },
                            {
                                name: 'Formulir Telah Disetujui',
                                data: res[1]
                            }
                        ]);
                    }

                });
            }
        });
    </script>
@endsection
