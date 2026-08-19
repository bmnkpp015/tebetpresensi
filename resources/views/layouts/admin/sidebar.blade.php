<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">

        <a href="{{ url('/panel/dashboardadmin') }}" class="brand-link">

            <img
                src="{{ asset('assets/img/login/logoTtepat2.png') }}"
                alt="Logo TEPAT Presensi"
                style="
                    width: 58px;
                    height: 58px;
                    object-fit: contain;
                ">

        </a>

    </div>
    <!--end::Sidebar Brand-->



    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">

        <nav class="mt-2" aria-label="Main navigation">

            <ul
                class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                data-accordion="false">


                <!-- =====================================================
                     DASHBOARD
                ====================================================== -->

                <li class="nav-item">

                    <a
                        href="{{ url('/panel/dashboardadmin') }}"
                        class="nav-link
                            {{ request()->is('panel/dashboardadmin') ? 'active' : '' }}">

                        <i class="nav-icon bi bi-speedometer2"></i>

                        <p>
                            Dashboard
                        </p>

                    </a>

                </li>



                <!-- =====================================================
                     DATA MASTER
                ====================================================== -->

                @php

                $dataMasterAktif =
                request()->is('karyawan*') ||
                request()->is('presensi/konfigurasilokasi*');

                @endphp


                <li
                    class="nav-item
                        {{ $dataMasterAktif ? 'menu-open' : '' }}">

                    <a
                        href="#"
                        class="nav-link
                            {{ $dataMasterAktif ? 'active' : '' }}">

                        <i class="nav-icon bi bi-database"></i>

                        <p>

                            Data Master

                            <i class="nav-arrow bi bi-chevron-right"></i>

                        </p>

                    </a>



                    <ul class="nav nav-treeview">


                        <!-- DATA KARYAWAN -->

                        <li class="nav-item">

                            <a
                                href="{{ url('/karyawan') }}"
                                class="nav-link
                                    {{ request()->is('karyawan*') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-people"></i>

                                <p>
                                    Data Karyawan
                                </p>

                            </a>

                        </li>



                        <!-- KONFIGURASI LOKASI -->

                        <li class="nav-item">

                            <a
                                href="{{ url('/presensi/konfigurasilokasi') }}"
                                class="nav-link
                                    {{ request()->is('presensi/konfigurasilokasi*') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-geo-alt"></i>

                                <p>
                                    Konfigurasi Lokasi
                                </p>

                            </a>

                        </li>


                    </ul>

                </li>



                <!-- =====================================================
                     MONITORING ABSENSI
                ====================================================== -->

                <li class="nav-item">

                    <a
                        href="{{ url('/presensi/monitoring') }}"
                        class="nav-link
                            {{ request()->is('presensi/monitoring*') ? 'active' : '' }}">

                        <i class="nav-icon bi bi-person-check"></i>

                        <p>
                            Monitoring Presensi
                        </p>

                    </a>

                </li>



                <!-- =====================================================
                     LAPORAN ABSENSI
                ====================================================== -->

                <li class="nav-item">

                    <a
                        href="{{ url('/presensi/laporan') }}"
                        class="nav-link
                            {{ request()->is('presensi/laporan*') ? 'active' : '' }}">

                        <i class="nav-icon bi bi-file-earmark-bar-graph"></i>

                        <p>
                            Laporan Presensi
                        </p>

                    </a>

                </li>



                <!-- =====================================================
                     PERSETUJUAN
                ====================================================== -->

                <li class="nav-item">

                    <a
                        href="{{ url('/presensi/persetujuanizin') }}"
                        class="nav-link
                            {{ request()->is('presensi/persetujuanizin*') ? 'active' : '' }}">

                        <i class="nav-icon bi bi-clipboard-check"></i>

                        <p>
                            Persetujuan Izin/Sakit
                        </p>

                    </a>

                </li>



                <!-- =====================================================
                     KELUAR
                ====================================================== -->

                <li class="nav-item">

                    <a
                        href="{{ url('/proseslogoutadmin') }}"
                        class="nav-link">

                        <i class="nav-icon bi bi-box-arrow-right"></i>

                        <p>
                            Keluar
                        </p>

                    </a>

                </li>


            </ul>

        </nav>

    </div>
    <!--end::Sidebar Wrapper-->

</aside>
<!--end::Sidebar-->