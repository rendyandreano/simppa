<style>
    .font {
        font-size: 12px !important;
    }
</style>

<header>
    <div class="vertical-menu">

        <div data-simplebar class="h-100">

            <!--- Sidemenu -->
            <div id="sidebar-menu">
                <!-- Left Menu Start -->
                <ul class="metismenu list-unstyled" id="side-menu">
                    <li class="menu-title" key="t-menu">Menu Utama</li>
                    <li>
                        <a href="{{ route('home') }}" class="waves-effect">
                            <i class="bx bx-home-circle"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti' ||
                            roleWhatNew(auth()->user()->roles_id) == 'bpo' ||
                            cek_vp(auth()->user()->grade) == 'VP USER' ||
                            cek_vp(auth()->user()->grade) == 'SVP USER')
                        <li class="menu-title" key="t-apps">Perencanaan Aplikasi</li>
                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="bx bx-file"></i>
                                <span key="t-ui-elements">Perencanaan Aplikasi</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti' ||
                                        roleWhatNew(auth()->user()->roles_id) == 'bpo' ||
                                        cek_vp(auth()->user()->grade) == 'VP USER' ||
                                        cek_vp(auth()->user()->grade) == 'SVP USER')
                                    <li>
                                        <a href="{{ url('perencanaan-aplikasi?group=' . encrypt(auth()->user()->grade)) }}"
                                            class='font' key="t-alerts">
                                            <i class="bx bx-notepad"></i>Pengajuan Aplikasi<span
                                                class="badge rounded-pill bg-danger float-end">{{ countPerencanaan('1') }}</span>
                                        </a>

                                    </li>
                                @endif
                                @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                                    <li>
                                        <a href="{{ route('periode.index') }}" key="t-alerts" class="font">
                                            <i class="bx bx-calendar-event"></i>Periode
                                            {{-- <span class="badge rounded-pill bg-danger float-end">0</span> --}}
                                        </a>

                                    </li>
                                @endif
                                @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                                    <li>
                                        <a href="{{ route('informasi.index') }}" key="t-alerts" class="font">
                                            <i class="bx bx-search-alt-2"></i>Informasi Progres
                                            {{-- <span class="badge rounded-pill bg-danger float-end">0</span> --}}
                                        </a>

                                    </li>
                                @endif
                            </ul>
                            @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                        <li>
                            <a href="{{ route('pegawai.index') }}" key="t-alerts">
                                <i class="bx bx-user-circle"></i>
                                <span key="t-ui-elements">Pegawai</span>
                                {{-- <span class="badge rounded-pill bg-danger float-end">0</span> --}}
                            </a>
                        </li>
                    @endif
                    </li>
                    @endif
                    <li class="menu-title" key="t-menu">Pasca Perencanaan</li>
                    <li>
                        @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti' || roleWhatNew(auth()->user()->roles_id) == 'bpo')
                    <li>
                        <a href="{{ url('pasca-perencanaan-aplikasi?group=' . encrypt(auth()->user()->grade)) }}"
                            key="t-alerts">
                            <i class='bx bx-chart'></i>
                            <span key="t-ui-elements">Pasca Perencanaan</span>
                            {{-- <span class="badge rounded-pill bg-danger float-end">0</span> --}}
                        </a>
                    </li>
                    @endif
                    @if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti')
                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="bx bx-file"></i>
                                <span key="t-ui-elements">Data Master</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li>
                                    <a href="{{ route('recheck.index') }}" key="t-alerts">
                                        <i class='bx bx-chart'></i>
                                        <span key="t-ui-elements">PTS / PGS</span>
                                        {{-- <span class="badge rounded-pill bg-danger float-end">0</span> --}}
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('pasca-perencanaan-bobot?group=' . encrypt(auth()->user()->grade)) }}"
                                        key="t-alerts">
                                        <i class='bx bx-chart'></i>
                                        <span key="t-ui-elements">Bobot</span>
                                        {{-- <span class="badge rounded-pill bg-danger float-end">0</span> --}}
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="{{ url('file-template?group=' . encrypt(auth()->user()->grade)) }} key="t-alerts">
                                        <i class='bx bx-file'></i>
                                        <span key="t-ui-elements">File Template</span>
                                        {{-- <span class="badge rounded-pill bg-danger float-end">0</span> --}}
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="{{ url('hari-libur?group=' . encrypt(auth()->user()->grade)) }} key="t-alerts">
                                        <i class="bx bx-calendar"></i>
                                        <span key="t-ui-elements">Hari Libur</span>
                                        {{-- <span class="badge rounded-pill bg-danger float-end">0</span> --}}
                                    </a>
                                </li>
                                <li class="menu-title" key="t-menu">Kualifikasi Tim Proyek</li>
                                <li>
                                    <a href="{{ url('pasca-perencanaan-developer?group=' . encrypt(auth()->user()->grade)) }}"
                                        key="t-alerts">
                                        <i class='bx bx-user'></i>
                                        <span key="t-ui-elements">Developer</span>
                                        {{-- <span class="badge rounded-pill bg-danger float-end">0</span> --}}
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="{{ url('pasca-perencanaan-vendor?group=' . encrypt(auth()->user()->grade)) }} key="t-alerts">
                                        <i class='bx bx-user'></i>
                                        <span key="t-ui-elements">Vendor</span>
                                        {{-- <span class="badge rounded-pill bg-danger float-end">0</span> --}}
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="{{ url('pasca-perencanaan-pm?group=' . encrypt(auth()->user()->grade)) }} key="t-alerts">
                                        <i class="bx bx-user"></i>
                                        <span key="t-ui-elements">Project Manager</span>
                                        {{-- <span class="badge rounded-pill bg-danger float-end">0</span> --}}
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="{{ url('pasca-perencanaan-qa?group=' . encrypt(auth()->user()->grade)) }} key="t-alerts">
                                        <i class="bx bx-user"></i>
                                        <span key="t-ui-elements">Quality Assurance</span>
                                        {{-- <span class="badge rounded-pill bg-danger float-end">0</span> --}}
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="{{ url('pasca-perencanaan-ba?group=' . encrypt(auth()->user()->grade)) }} key="t-alerts">
                                        <i class="bx bx-user"></i>
                                        <span key="t-ui-elements">Bussines Analys</span>
                                        {{-- <span class="badge rounded-pill bg-danger float-end">0</span> --}}
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif
                    </li>
                    <li class="menu-title" key="t-apps">Migrasi Aplikasi</li>
                    @if (auth()->user()->pegawai->unit_id != 'PBD200')
                        @if (auth()->user()->grade > '20F')
                            @if (env('FITUR_MIGRASI') != 'Down')
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="bx bx-file"></i>
                                        <span key="t-ui-elements">Formulir Pengajuan</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li><a href="{{ route('pf-bpo') }}" key="t-alerts">Aplikasi Website</a></li>
                                        <li><a href="{{ route('pf-mobile-bpo') }}" key="t-alerts">Aplikasi Mobile</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('sp-bpo', ['data' => 'default']) }}"
                                                class="waves-effect">
                                                <span>Status Pengajuan</span>
                                                <span
                                                    class="badge rounded-pill bg-danger float-end">{{ auth()->user()->status_pengajuan() }}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endif
                        @elseif(auth()->user()->grade >= '20' and auth()->user()->grade < '21')
                            @if (env('FITUR_MIGRASI') == 'Down')
                                <li>
                                    <a href="javascript: void(0);"
                                        class="{{ auth()->user()->formulir_pengajuan('vp', 'website') ==null and(auth()->user()->formulir_pengajuan('vp', 'mobile') == null? 'has-arrow waves-effect': 'waves-effect') }}">
                                        <i class="bx bx-file"></i>
                                        <span key="t-ui-elements">Formulir Migrasi</span>
                                        @if (auth()->user()->formulir_pengajuan('vp', 'migrasi') !=
                                                0 or
                                                auth()->user()->formulir_pengajuan('vp', 'migrasi') !=
                                                    0)
                                            <span class="badge rounded-pill bg-success float-end"
                                                key="t-new">New</span>
                                        @endif

                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        {{--                                        <li> --}}
                                        {{--                                            <a href="{{route("coming_soon")}}" key="t-alerts"> --}}
                                        {{--                                                Pembuatan Aplikasi --}}
                                        {{--                                                --}}{{--                                            <span class="badge rounded-pill bg-danger float-end">{{auth()->user()->formulir_pengajuan("vp", "mobile")?auth()->user()->formulir_pengajuan("vp", "mobile"):""}}</span> --}}
                                        {{--                                            </a> --}}
                                        {{--                                        </li> --}}
                                        <li>
                                            <a href="{{ route('coming_soon') }}" key="t-alerts">
                                                Migrasi Aplikasi
                                                <span
                                                    class="badge rounded-pill bg-danger float-end">{{ auth()->user()->formulir_pengajuan('vp', 'migrasi')? auth()->user()->formulir_pengajuan('vp', 'migrasi'): '' }}</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('coming_soon') }}" class="waves-effect">
                                                <span>Pencarian Formulir</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @else
                                <li>
                                    <a href="javascript: void(0);"
                                        class="{{ auth()->user()->formulir_pengajuan('vp', 'website') ==null and(auth()->user()->formulir_pengajuan('vp', 'mobile') == null? 'has-arrow waves-effect': 'waves-effect') }}">
                                        <i class="bx bx-file"></i>
                                        <span key="t-ui-elements">Formulir Pengajuan</span>
                                        @if (auth()->user()->formulir_pengajuan('vp', 'migrasi') !=
                                                0 or
                                                auth()->user()->formulir_pengajuan('vp', 'migrasi') !=
                                                    0)
                                            <span class="badge rounded-pill bg-success float-end"
                                                key="t-new">New</span>
                                        @endif

                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li>
                                            <a href="#" key="t-alerts">
                                                Pembuatan Aplikasi
                                                {{--                                            <span class="badge rounded-pill bg-danger float-end">{{auth()->user()->formulir_pengajuan("vp", "mobile")?auth()->user()->formulir_pengajuan("vp", "mobile"):""}}</span> --}}
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('sp-vp-migrasi', ['data' => 'default']) }}"
                                                key="t-alerts">
                                                Migrasi Aplikasi
                                                <span
                                                    class="badge rounded-pill bg-danger float-end">{{ auth()->user()->formulir_pengajuan('vp', 'migrasi')? auth()->user()->formulir_pengajuan('vp', 'migrasi'): '' }}</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('sp-vp-index-search') }}" class="waves-effect">
                                                <span>Pencarian Formulir</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endif
                        @elseif(auth()->user()->grade >= '10' and auth()->user()->grade < '11')
                            @if (env('FITUR_MIGRASI') == 'Down')
                                <li>
                                    <a href="javascript: void(0);"
                                        class="{{ auth()->user()->formulir_pengajuan('svp', 'website') ==null and(auth()->user()->formulir_pengajuan('svp', 'mobile') == null? 'has-arrow waves-effect': 'waves-effect') }}">
                                        <i class="bx bx-file"></i>
                                        <span key="t-ui-elements">Formulir Migrasi</span>
                                        @if (auth()->user()->formulir_pengajuan('svp', 'migrasi') != 0)
                                            <span class="badge rounded-pill bg-success float-end"
                                                key="t-new">New</span>
                                        @endif
                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        {{--                                        <li> --}}
                                        {{--                                            <a href="{{route("coming_soon")}}" key="t-alerts"> --}}
                                        {{--                                                Pembuatan Aplikasi --}}
                                        {{--                                                --}}{{--                                            <span class="badge rounded-pill bg-danger float-end">{{auth()->user()->formulir_pengajuan("vp", "mobile")?auth()->user()->formulir_pengajuan("vp", "mobile"):""}}</span> --}}
                                        {{--                                            </a> --}}
                                        {{--                                        </li> --}}
                                        <li>
                                            <a href="{{ route('coming_soon') }}" key="t-alerts">
                                                Migrasi Aplikasi
                                                <span
                                                    class="badge rounded-pill bg-danger float-end">{{ auth()->user()->formulir_pengajuan('svp', 'migrasi')? auth()->user()->formulir_pengajuan('svp', 'migrasi'): '' }}</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('coming_soon') }}" class="waves-effect">
                                                <span>Pencarian Formulir</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @else
                                <li>
                                    <a href="javascript: void(0);"
                                        class="{{ auth()->user()->formulir_pengajuan('svp', 'website') ==null and(auth()->user()->formulir_pengajuan('svp', 'mobile') == null? 'has-arrow waves-effect': 'waves-effect') }}">
                                        <i class="bx bx-file"></i>
                                        <span key="t-ui-elements">Pengajuan Migrasi</span>
                                        @if (auth()->user()->formulir_pengajuan('svp', 'migrasi') != 0)
                                            <span class="badge rounded-pill bg-success float-end"
                                                key="t-new">New</span>
                                        @endif
                                    </a>
                                    <ul class="sub-menu" aria-expanded="false">
                                        <li>
                                            <a href="#" key="t-alerts">
                                                Pembuatan Aplikasi
                                                {{--                                            <span class="badge rounded-pill bg-danger float-end">{{auth()->user()->formulir_pengajuan("vp", "mobile")?auth()->user()->formulir_pengajuan("vp", "mobile"):""}}</span> --}}
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('sp-svp-migrasi', ['data' => 'default']) }}"
                                                key="t-alerts">
                                                Migrasi Aplikasi
                                                <span
                                                    class="badge rounded-pill bg-danger float-end">{{ auth()->user()->formulir_pengajuan('svp', 'migrasi')? auth()->user()->formulir_pengajuan('svp', 'migrasi'): '' }}</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('sp-vp-index-search') }}" class="waves-effect">
                                                <span>Pencarian Formulir</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endif

                        @endif
                    @else
                        @if (auth()->user()->role == 'Super Admin')
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="bx bx-file"></i>
                                    <span key="t-ui-elements">Data Formulir</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="{{ route('bahasa-pemrograman-index') }}" key="t-alerts">Bahasa
                                            Pemrograman</a></li>
                                    <li><a href="{{ route('dbms-index') }}" key="t-alerts">DBMS</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="{{ route('log-index') }}" class="waves-effect">
                                    <i class="bx bx bx-key"></i>
                                    <span>Log Aktifitas</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('sp_search_admin') }}" class="waves-effect">
                                    <i class="bx bx-search-alt"></i>
                                    <span>Pencarian Formulir</span>
                                </a>
                            </li>
                        @elseif(auth()->user()->grade >= '20' and auth()->user()->grade < '21')
                            <li>
                                <a href="javascript: void(0);"
                                    class="{{ auth()->user()->formulir_pengajuan('vp_ti', 'website') ==null and(auth()->user()->formulir_pengajuan('vp_ti', 'mobile') == null? 'has-arrow waves-effect': 'waves-effect') }}">
                                    <i class="bx bx-file"></i>
                                    <span key="t-ui-elements">Formulir Pengajuan</span>
                                    @if (auth()->user()->formulir_pengajuan('vp_ti', 'migrasi') != 0)
                                        <span class="badge rounded-pill bg-success float-end"
                                            key="t-new">New</span>
                                    @endif
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li>
                                        <a href="#" key="t-alerts">
                                            Pembuatan Aplikasi
                                            {{--                                            <span class="badge rounded-pill bg-danger float-end">{{auth()->user()->formulir_pengajuan("vp", "mobile")?auth()->user()->formulir_pengajuan("vp", "mobile"):""}}</span> --}}
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('sp-vp-ti-migrasi', ['data' => 'default']) }}"
                                            key="t-alerts">
                                            Migrasi Aplikasi
                                            <span
                                                class="badge rounded-pill bg-danger float-end">{{ auth()->user()->formulir_pengajuan('vp_ti', 'migrasi')? auth()->user()->formulir_pengajuan('vp_ti', 'migrasi'): '' }}</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a href="{{ route('sp-vp-index-search') }}" class="waves-effect">
                                    <i class="bx bx-search-alt"></i>
                                    <span>Pencarian Formulir</span>
                                </a>
                            </li>
                        @elseif(auth()->user()->role == 'Lead Business Analyst')
                            <li>
                                <a href="javascript: void(0);"
                                    class="{{ auth()->user()->formulir_pengajuan('lba', 'website') ==null and(auth()->user()->formulir_pengajuan('lba', 'mobile') == null? 'has-arrow waves-effect': 'waves-effect') }}">
                                    <i class="bx bx-file"></i>
                                    <span key="t-ui-elements">Formulir Pengajuan</span>
                                    @if (auth()->user()->formulir_pengajuan('lba', 'migrasi') !=
                                            0 or
                                            auth()->user()->formulir_pengajuan('lba', 'migrasi') !=
                                                0)
                                        <span class="badge rounded-pill bg-success float-end"
                                            key="t-new">New</span>
                                    @endif
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li>
                                        <a href="#" key="t-alerts">
                                            Pembuatan Aplikasi
                                            {{--                                            <span class="badge rounded-pill bg-danger float-end">{{auth()->user()->formulir_pengajuan("vp", "mobile")?auth()->user()->formulir_pengajuan("vp", "mobile"):""}}</span> --}}
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('sp-lba-migrasi', ['data' => 'default']) }}"
                                            key="t-alerts">
                                            Migrasi Aplikasi
                                            <span
                                                class="badge rounded-pill bg-danger float-end">{{ auth()->user()->formulir_pengajuan('lba', 'migrasi')? auth()->user()->formulir_pengajuan('lba', 'migrasi'): '' }}</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a href="{{ route('sp-vp-index-search') }}" class="waves-effect">
                                    <i class="bx bx-search-alt"></i>
                                    <span>Pencarian Formulir</span>
                                </a>
                            </li>
                        @elseif(auth()->user()->role == 'Business Analyst')
                            <li>
                                <a href="javascript: void(0);"
                                    class="{{ auth()->user()->formulir_pengajuan('ba', 'website') ==null and(auth()->user()->formulir_pengajuan('ba', 'mobile') == null? 'has-arrow waves-effect': 'waves-effect') }}">
                                    <i class="bx bx-file"></i>
                                    <span key="t-ui-elements">Formulir Pengajuan</span>
                                    @if (auth()->user()->formulir_pengajuan('ba', 'migrasi') !=
                                            0 or
                                            auth()->user()->formulir_pengajuan('ba', 'migrasi') !=
                                                0)
                                        <span class="badge rounded-pill bg-success float-end"
                                            key="t-new">New</span>
                                    @endif
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li>
                                        <a href="#" key="t-alerts">
                                            Pembuatan Aplikasi
                                            {{--                                            <span class="badge rounded-pill bg-danger float-end">{{auth()->user()->formulir_pengajuan("vp", "mobile")?auth()->user()->formulir_pengajuan("vp", "mobile"):""}}</span> --}}
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('sp-ba-migrasi', ['data' => 'default']) }}" key="t-alerts">
                                            Migrasi Aplikasi
                                            <span
                                                class="badge rounded-pill bg-danger float-end">{{ auth()->user()->formulir_pengajuan('ba', 'migrasi')? auth()->user()->formulir_pengajuan('ba', 'migrasi'): '' }}</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a href="{{ route('sp-vp-index-search') }}" class="waves-effect">
                                    <i class="bx bx-search-alt"></i>
                                    <span>Pencarian Formulir</span>
                                </a>
                            </li>
                        @elseif(auth()->user()->role == 'Developer')
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="bx bx-file"></i>
                                    <span key="t-ui-elements">Perbaikan Dokumen</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="#" key="t-alerts">Aplikasi Website</a></li>
                                    <li><a href="#" key="t-alerts">Aplikasi Mobile</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="bx bx-code-alt"></i>
                                    <span key="t-ui-elements">Perbaikan Defect</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="#" key="t-alerts">Aplikasi Website</a></li>
                                    <li><a href="#" key="t-alerts">Aplikasi Mobile</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#" class="waves-effect">
                                    <i class="bx bx-badge-check"></i>
                                    <span>Status Pengajuan</span>
                                </a>
                            </li>
                        @elseif(auth()->user()->role == 'IT Pentester' or auth()->user()->role == 'IT Load Tester')
                            @if (auth()->user()->role == 'IT Load Tester')
                                <li>
                                    <a href="{{ route('sp-iti-production', ['data' => 'default']) }}"
                                        class="waves-effect">
                                        <i class="bx bx bx-file"></i>
                                        <span>Load Testing</span>
                                        @if (auth()->user()->formulir_pengajuan('load', 'proses') !=
                                                0 or
                                                auth()->user()->formulir_pengajuan('load', 'remedial') !=
                                                    0 or
                                                auth()->user()->formulir_pengajuan('load', 'revisi') !=
                                                    0)
                                            <span class="badge rounded-pill bg-success float-end"
                                                key="t-new">New</span>
                                        @endif
                                    </a>
                                </li>
                            @elseif(auth()->user()->role == 'IT Pentester')
                                <li>
                                    <a href="{{ route('sp-iti-bast-migrasi', ['data' => 'default']) }}"
                                        class="waves-effect">
                                        <i class="bx bx-book-open"></i>
                                        <span>Penetration Test</span>
                                        @if (auth()->user()->formulir_bast_it_infra('proses') !=
                                                0 or
                                                auth()->user()->formulir_bast_it_infra('remedial') !=
                                                    0 or
                                                auth()->user()->formulir_bast_it_infra('revisi') !=
                                                    0)
                                            <span class="badge rounded-pill bg-success float-end"
                                                key="t-new">New</span>
                                        @endif
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a href="{{ route('sp-vp-index-search') }}" class="waves-effect">
                                    <i class="bx bx-search-alt"></i>
                                    <span>Pencarian Formulir</span>
                                </a>
                            </li>
                        @elseif(auth()->user()->role == 'Lead IT Infrastructure')
                            <li>
                                <a href="{{ route('sp-lii-pengajuan', ['data' => 'default']) }}"
                                    class="waves-effect">
                                    <i class="bx bx-file"></i>
                                    <span>Formulir Pengajuan</span>
                                    @if (auth()->user()->formulir_lii('on_proses') !=
                                            0 or
                                            auth()->user()->formulir_lii('revisi') !=
                                                0)
                                        <span class="badge rounded-pill bg-success float-end"
                                            key="t-new">New</span>
                                    @endif
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('sp-vp-index-search') }}" class="waves-effect">
                                    <i class="bx bx-search-alt"></i>
                                    <span>Pencarian Formulir</span>
                                </a>
                            </li>
                        @endif
                    @endif

                </ul>
            </div>
            <!-- Sidebar -->
        </div>
    </div>
</header>
