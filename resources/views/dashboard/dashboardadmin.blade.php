@extends('layouts.admin.AdminLTEMaster')

@section('content')

<!-- =========================================================
     CONTENT
========================================================= -->

<div class="app-content">

    <div class="container-fluid">


        <!-- =================================================
             WELCOME
        ================================================== -->

        <div class="card mb-4">

            <div class="card-body">

                <div class="d-flex align-items-center">

                    <div class="me-3">

                        <div
                            class="d-flex align-items-center justify-content-center"
                            style="width:64px;height:64px;">

                            <img
                                src="{{ asset('assets/img/login/logoTtepat2.png') }}"
                                alt="Logo TEPAT Presensi"
                                style="
                                    width:58px;
                                    height:58px;
                                    object-fit:contain;
                                ">

                        </div>

                    </div>


                    <div>

                        <h3 class="mb-1">
                            Selamat Datang di TEPAT Presensi
                        </h3>


                        <p class="text-secondary mb-0">

                            Data Dashboard per hari ini

                            {{ \Carbon\Carbon::now('Asia/Jakarta')
                                ->locale('id')
                                ->translatedFormat('l, d F Y') }},

                            pukul

                            {{ \Carbon\Carbon::now('Asia/Jakarta')
                                ->format('H:i') }}

                            WIB.

                        </p>

                    </div>

                </div>

            </div>

        </div>



        <!-- =================================================
             STATISTICS
        ================================================== -->

        <div class="row">


            <!-- TOTAL KARYAWAN -->

            <div class="col-lg-3 col-md-6 col-12">

                <div class="small-box text-bg-primary">

                    <div class="inner">

                        <h3>
                            {{ $totalKaryawan ?? 0 }}
                        </h3>

                        <p>
                            Total Karyawan
                        </p>

                    </div>

                    <i class="small-box-icon bi bi-people"></i>

                    <a
                        href="{{ url('/karyawan') }}"
                        class="small-box-footer">

                        Data Karyawan

                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>



            <!-- BELUM ABSEN MASUK -->

            <div class="col-lg-3 col-md-6 col-12">

                <div class="small-box text-bg-success">

                    <div class="inner">

                        <h3>

                            {{
                                ($totalKaryawan ?? 0)
                                -
                                ($sudahAbsenHariIni ?? 0)
                            }}

                        </h3>

                        <p>
                            Belum Absen Masuk
                        </p>

                    </div>

                    <i class="small-box-icon bi bi-person-x"></i>

                    <a
                        href="{{ url('/presensi/monitoring') }}"
                        class="small-box-footer">

                        Monitoring

                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>



            <!-- BELUM ABSEN PULANG -->

            <div class="col-lg-3 col-md-6 col-12">

                <div class="small-box text-bg-warning">

                    <div class="inner">

                        <h3>
                            {{ $belumAbsenPulang ?? 0 }}
                        </h3>

                        <p>
                            Belum Absen Pulang
                        </p>

                    </div>

                    <i class="small-box-icon bi bi-clock-history"></i>

                    <a
                        href="{{ url('/presensi/monitoring') }}"
                        class="small-box-footer">

                        Lihat Absensi

                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>



            <!-- MENUNGGU PERSETUJUAN -->

            <div class="col-lg-3 col-md-6 col-12">

                <div class="small-box text-bg-danger">

                    <div class="inner">

                        <h3>
                            {{ $menungguPersetujuan ?? 0 }}
                        </h3>

                        <p>
                            Menunggu Persetujuan
                        </p>

                    </div>

                    <i class="small-box-icon bi bi-clipboard-check"></i>

                    <a
                        href="{{ url('/presensi/persetujuanizin') }}"
                        class="small-box-footer">

                        Proses Persetujuan

                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>

        </div>



        <!-- =================================================
             MAIN CARDS
        ================================================== -->

        <div class="row">


            <!-- =============================================
                 MONITORING ABSENSI
            ============================================== -->

            <div class="col-lg-8">

                <div class="card mb-4">


                    <!-- HEADER -->

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="bi bi-person-check me-2"></i>

                            Monitoring Absensi Hari Ini

                        </h3>


                        <div class="card-tools">

                            <a
                                href="{{ url('/presensi/monitoring') }}"
                                class="btn btn-sm btn-primary">

                                Buka Monitoring

                            </a>

                        </div>

                    </div>



                    <!-- BODY -->

                    <div class="card-body p-0">

                        <div class="table-responsive">

                            <table
                                class="table table-hover mb-0"
                                id="tableMonitoring">

                                <!-- TABLE HEADER -->

                                <thead>

                                    <tr>

                                        <th>
                                            Nama
                                        </th>

                                        <th class="text-center">
                                            Shift
                                        </th>

                                        <th class="text-center">
                                            Jam Masuk
                                        </th>

                                        <th class="text-center">
                                            Jam Pulang
                                        </th>

                                        <th class="text-center">
                                            Durasi
                                        </th>

                                        <th class="text-center">
                                            Status
                                        </th>

                                    </tr>

                                </thead>



                                <!-- TABLE BODY -->

                                <tbody id="monitoringTableBody">


                                    @forelse(
                                    ($monitoringAbsensi ?? [])
                                    as $absen
                                    )

                                    <tr class="monitoring-row">


                                        <!-- NAMA -->

                                        <td>

                                            {{ $absen->nama ?? '-' }}

                                        </td>



                                        <!-- SHIFT -->

                                        <td class="text-center">

                                            @if($absen->shift)

                                            <span class="badge text-bg-info">

                                                {{ $absen->shift }} Jam

                                            </span>

                                            @else

                                            -

                                            @endif

                                        </td>



                                        <!-- JAM MASUK -->

                                        <td class="text-center">

                                            {{ $absen->jam_masuk ?? '-' }}

                                        </td>



                                        <!-- JAM PULANG -->

                                        <td class="text-center">

                                            {{ $absen->jam_pulang ?? '-' }}

                                        </td>



                                        <!-- DURASI -->

                                        <td class="text-center">

                                            @if(
                                            isset($absen->durasi) &&
                                            $absen->durasi !== '-'
                                            )

                                            <span class="fw-semibold">

                                                {{ $absen->durasi }}

                                            </span>

                                            @else

                                            -

                                            @endif

                                        </td>



                                        <!-- STATUS -->

                                        <td class="text-center">


                                            @if(
                                            ($absen->status ?? '')
                                            === 'Hadir'
                                            )

                                            <span
                                                class="badge text-bg-success">

                                                <i class="bi bi-check-circle me-1"></i>

                                                Hadir

                                            </span>


                                            @elseif(
                                            ($absen->status ?? '')
                                            === 'Belum Pulang'
                                            )

                                            <span
                                                class="badge text-bg-warning">

                                                <i class="bi bi-clock me-1"></i>

                                                Belum Pulang

                                            </span>


                                            @else

                                            <span
                                                class="badge text-bg-secondary">

                                                {{ $absen->status ?? 'Belum Absen' }}

                                            </span>

                                            @endif


                                        </td>


                                    </tr>


                                    @empty


                                    <tr id="emptyMonitoringRow">

                                        <td
                                            colspan="6"
                                            class="text-center text-secondary py-4">

                                            <i class="bi bi-calendar-x me-2"></i>

                                            Belum ada data monitoring hari ini.

                                        </td>

                                    </tr>


                                    @endforelse


                                </tbody>

                            </table>

                        </div>


                        <!-- =================================================
                             PAGINATION MONITORING
                        ================================================== -->

                        @if(count($monitoringAbsensi ?? []) > 0)

                        <div
                            class="d-flex justify-content-between align-items-center px-3 py-3 border-top"
                            id="monitoringPaginationWrapper">

                            <div class="text-secondary small">

                                Menampilkan

                                <span id="monitoringStart">
                                    1
                                </span>

                                sampai

                                <span id="monitoringEnd">
                                    10
                                </span>

                                dari

                                <span id="monitoringTotal">
                                    {{ count($monitoringAbsensi ?? []) }}
                                </span>

                                data

                            </div>


                            <div
                                class="d-flex align-items-center gap-1"
                                id="monitoringPagination">
                            </div>

                        </div>

                        @endif


                    </div>

                </div>

            </div>



            <!-- =============================================
                 PERSETUJUAN
            ============================================== -->

            <div class="col-lg-4">

                <div class="card mb-4">


                    <!-- HEADER -->

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="bi bi-clipboard-check me-2"></i>

                            Persetujuan

                        </h3>

                    </div>



                    <!-- BODY -->

                    <div class="card-body">


                        <!-- =================================
                             PENGAJUAN IZIN
                        ================================== -->

                        <a
                            href="{{ url('/presensi/persetujuanizin') }}"
                            class="btn btn-outline-primary w-100 mb-3 d-flex justify-content-between align-items-center">

                            <span>

                                <i
                                    class="bi bi-calendar-check me-2">
                                </i>

                                Pengajuan Izin

                            </span>


                            <span
                                class="badge text-bg-primary">

                                {{ $pengajuanIzin ?? 0 }}

                            </span>

                        </a>



                        <!-- =================================
                             PENGAJUAN SAKIT
                        ================================== -->

                        <a
                            href="{{ url('/presensi/persetujuanizin') }}"
                            class="btn btn-outline-danger w-100 mb-3 d-flex justify-content-between align-items-center">

                            <span>

                                <i
                                    class="bi bi-hospital me-2">
                                </i>

                                Pengajuan Sakit

                            </span>


                            <span
                                class="badge text-bg-danger">

                                {{ $pengajuanSakit ?? 0 }}

                            </span>

                        </a>



                        <!-- =================================
                             TOTAL MENUNGGU
                        ================================== -->

                        <div
                            class="alert alert-light border mb-3">

                            <div
                                class="d-flex justify-content-between align-items-center">

                                <div>

                                    <i
                                        class="bi bi-hourglass-split me-2 text-warning">
                                    </i>

                                    <strong>
                                        Total Menunggu
                                    </strong>

                                </div>


                                <span
                                    class="badge bg-warning text-dark">

                                    {{ $menungguPersetujuan ?? 0 }}

                                </span>

                            </div>

                        </div>



                        <!-- =================================
                             BUTTON SEMUA PENGAJUAN
                        ================================== -->

                        <a
                            href="{{ url('/presensi/persetujuanizin') }}"
                            class="btn btn-primary w-100">

                            <i class="bi bi-eye me-2"></i>

                            Lihat Semua Pengajuan

                        </a>

                    </div>

                </div>

            </div>


        </div>


    </div>

</div>



<!-- =========================================================
     STYLE PAGINATION
========================================================= -->

<style>
    #monitoringPagination .monitoring-page-btn {

        min-width: 34px;
        height: 34px;

        padding: 4px 9px;

        border: 1px solid #dee2e6;

        background-color: #ffffff;

        color: #495057;

        border-radius: 5px;

        font-size: 13px;

        cursor: pointer;

        transition: all 0.2s ease;

    }


    #monitoringPagination .monitoring-page-btn:hover {

        background-color: #f1f5f9;

    }


    #monitoringPagination .monitoring-page-btn.active {

        background-color: #0d6efd;

        border-color: #0d6efd;

        color: #ffffff;

        font-weight: 600;

    }


    #monitoringPagination .monitoring-page-btn.disabled {

        opacity: 0.45;

        cursor: not-allowed;

    }


    #monitoringPagination .monitoring-page-info {

        padding: 0 5px;

        font-size: 13px;

        color: #6c757d;

    }


    @media (max-width: 576px) {

        #monitoringPaginationWrapper {

            flex-direction: column;

            gap: 10px;

            align-items: flex-start !important;

        }

    }
</style>



<!-- =========================================================
     SCRIPT PAGINATION MONITORING
========================================================= -->

<script>
    document.addEventListener('DOMContentLoaded', function() {


        const rows = Array.from(
            document.querySelectorAll(
                '#monitoringTableBody .monitoring-row'
            )
        );


        const paginationContainer =
            document.getElementById(
                'monitoringPagination'
            );


        const startElement =
            document.getElementById(
                'monitoringStart'
            );


        const endElement =
            document.getElementById(
                'monitoringEnd'
            );


        const totalElement =
            document.getElementById(
                'monitoringTotal'
            );


        /*
        |--------------------------------------------------------------------------
        | JIKA DATA KOSONG
        |--------------------------------------------------------------------------
        */

        if (
            !rows.length ||
            !paginationContainer
        ) {

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | KONFIGURASI
        |--------------------------------------------------------------------------
        */

        const rowsPerPage = 10;

        let currentPage = 1;

        const totalRows = rows.length;

        const totalPages =
            Math.ceil(
                totalRows / rowsPerPage
            );


        /*
        |--------------------------------------------------------------------------
        | TAMPILKAN DATA
        |--------------------------------------------------------------------------
        */

        function displayRows() {


            const startIndex =
                (currentPage - 1) *
                rowsPerPage;


            const endIndex =
                Math.min(
                    startIndex + rowsPerPage,
                    totalRows
                );


            rows.forEach(function(row, index) {

                if (
                    index >= startIndex &&
                    index < endIndex
                ) {

                    row.style.display = '';

                } else {

                    row.style.display = 'none';

                }

            });


            /*
            |--------------------------------------------------------------------------
            | INFORMASI DATA
            |--------------------------------------------------------------------------
            */

            if (startElement) {

                startElement.textContent =
                    startIndex + 1;

            }


            if (endElement) {

                endElement.textContent =
                    endIndex;

            }


            if (totalElement) {

                totalElement.textContent =
                    totalRows;

            }


            renderPagination();

        }


        /*
        |--------------------------------------------------------------------------
        | BUAT PAGINATION
        |--------------------------------------------------------------------------
        */

        function renderPagination() {


            paginationContainer.innerHTML = '';


            /*
            |--------------------------------------------------------------------------
            | TOMBOL PREVIOUS
            |--------------------------------------------------------------------------
            */

            const previousButton =
                document.createElement('button');


            previousButton.type = 'button';

            previousButton.className =
                'monitoring-page-btn';


            previousButton.innerHTML =
                '<i class="bi bi-chevron-left"></i>';


            if (currentPage === 1) {

                previousButton.classList.add(
                    'disabled'
                );

            }


            previousButton.addEventListener(
                'click',
                function() {

                    if (currentPage > 1) {

                        currentPage--;

                        displayRows();

                    }

                }
            );


            paginationContainer.appendChild(
                previousButton
            );



            /*
            |--------------------------------------------------------------------------
            | NOMOR HALAMAN
            |--------------------------------------------------------------------------
            */

            for (
                let page = 1; page <= totalPages; page++
            ) {


                const pageButton =
                    document.createElement('button');


                pageButton.type = 'button';

                pageButton.className =
                    'monitoring-page-btn';


                pageButton.textContent =
                    page;


                if (page === currentPage) {

                    pageButton.classList.add(
                        'active'
                    );

                }


                pageButton.addEventListener(
                    'click',
                    function() {

                        currentPage = page;

                        displayRows();

                    }
                );


                paginationContainer.appendChild(
                    pageButton
                );

            }



            /*
            |--------------------------------------------------------------------------
            | TOMBOL NEXT
            |--------------------------------------------------------------------------
            */

            const nextButton =
                document.createElement('button');


            nextButton.type = 'button';

            nextButton.className =
                'monitoring-page-btn';


            nextButton.innerHTML =
                '<i class="bi bi-chevron-right"></i>';


            if (
                currentPage === totalPages
            ) {

                nextButton.classList.add(
                    'disabled'
                );

            }


            nextButton.addEventListener(
                'click',
                function() {

                    if (
                        currentPage < totalPages
                    ) {

                        currentPage++;

                        displayRows();

                    }

                }
            );


            paginationContainer.appendChild(
                nextButton
            );

        }


        /*
        |--------------------------------------------------------------------------
        | JALANKAN PAGINATION
        |--------------------------------------------------------------------------
        */

        displayRows();

    });
</script>

@endsection