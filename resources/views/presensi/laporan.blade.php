@extends('layouts.admin.AdminLTEMaster')

@section('content')

<div class="container-fluid">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                <i class="bi bi-file-earmark-bar-graph me-2"></i>

                Laporan Presensi

            </h3>

            <div class="text-muted">

                Rekapitulasi presensi karyawan

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- FILTER LAPORAN --}}
    {{-- ========================================================= --}}

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-primary text-white">

            <strong>

                <i class="bi bi-funnel me-2"></i>

                Filter Laporan

            </strong>

        </div>


        <div class="card-body">

            <form
                action="{{ url('/presensi/laporan') }}"
                method="GET">

                <div class="row g-3">


                    {{-- ================================================= --}}
                    {{-- TANGGAL DARI --}}
                    {{-- ================================================= --}}

                    <div class="col-md-3">

                        <label
                            for="tanggal_dari"
                            class="form-label fw-semibold">

                            Tanggal Dari

                        </label>

                        <input
                            type="date"
                            name="tanggal_dari"
                            id="tanggal_dari"
                            class="form-control"
                            value="{{ $tanggalDari }}">

                    </div>


                    {{-- ================================================= --}}
                    {{-- TANGGAL SAMPAI --}}
                    {{-- ================================================= --}}

                    <div class="col-md-3">

                        <label
                            for="tanggal_sampai"
                            class="form-label fw-semibold">

                            Tanggal Sampai

                        </label>

                        <input
                            type="date"
                            name="tanggal_sampai"
                            id="tanggal_sampai"
                            class="form-control"
                            value="{{ $tanggalSampai }}">

                    </div>


                    {{-- ================================================= --}}
                    {{-- JABATAN --}}
                    {{-- ================================================= --}}

                    <div class="col-md-3">

                        <label
                            for="jabatan"
                            class="form-label fw-semibold">

                            Jabatan

                        </label>

                        <select
                            name="jabatan"
                            id="jabatan"
                            class="form-select">

                            <option value="">

                                Semua Jabatan

                            </option>


                            @foreach($daftarJabatan as $item)

                            <option
                                value="{{ $item }}"
                                {{ $jabatan == $item ? 'selected' : '' }}>

                                {{ $item }}

                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- ================================================= --}}
                    {{-- KARYAWAN --}}
                    {{-- ================================================= --}}

                    <div class="col-md-3">

                        <label
                            for="nik"
                            class="form-label fw-semibold">

                            Karyawan

                        </label>

                        <select
                            name="nik"
                            id="nik"
                            class="form-select">

                            <option value="">

                                Semua Karyawan

                            </option>


                            @foreach($daftarKaryawan as $karyawan)

                            <option
                                value="{{ $karyawan->nik }}"
                                data-jabatan="{{ $karyawan->jabatan }}"
                                {{ $nik == $karyawan->nik ? 'selected' : '' }}>

                                {{ $karyawan->nama_lengkap }}
                                -
                                {{ $karyawan->nik }}

                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- ================================================= --}}
                    {{-- BUTTON FILTER --}}
                    {{-- ================================================= --}}

                    <div class="col-12 d-flex align-items-center gap-2">


                        {{-- TAMPILKAN --}}

                        <button
                            type="submit"
                            class="btn btn-primary">

                            <i class="bi bi-search me-1"></i>

                            Tampilkan

                        </button>


                        {{-- RESET --}}

                        <a
                            href="{{ url('/presensi/laporan') }}"
                            class="btn btn-secondary"
                            title="Reset Filter">

                            <i class="bi bi-arrow-clockwise me-1"></i>

                            Reset

                        </a>


                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- INFORMASI PERIODE + DOWNLOAD PDF --}}
    {{-- ========================================================= --}}

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <div
                class="d-flex justify-content-between align-items-center flex-wrap gap-3">


                {{-- ================================================= --}}
                {{-- INFORMASI FILTER --}}
                {{-- ================================================= --}}

                <div>


                    {{-- PERIODE --}}

                    <div>

                        <strong>

                            <i class="bi bi-calendar3 me-1"></i>

                            Periode:

                        </strong>

                        {{ \Carbon\Carbon::parse($tanggalDari)->format('d/m/Y') }}

                        s/d

                        {{ \Carbon\Carbon::parse($tanggalSampai)->format('d/m/Y') }}

                    </div>


                    {{-- JABATAN --}}

                    @if($jabatan)

                    <div class="mt-1">

                        <strong>

                            <i class="bi bi-person-badge me-1"></i>

                            Jabatan:

                        </strong>

                        {{ $jabatan }}

                    </div>

                    @endif


                    {{-- KARYAWAN --}}

                    @if($nik)

                    @php

                        $karyawanTerpilih = $daftarKaryawan
                            ->firstWhere('nik', $nik);

                    @endphp

                    <div class="mt-1">

                        <strong>

                            <i class="bi bi-person me-1"></i>

                            Karyawan:

                        </strong>

                        @if($karyawanTerpilih)

                            {{ $karyawanTerpilih->nama_lengkap }}
                            -
                            {{ $karyawanTerpilih->nik }}

                        @else

                            {{ $nik }}

                        @endif

                    </div>

                    @endif


                </div>


                {{-- ================================================= --}}
                {{-- DOWNLOAD PDF --}}
                {{-- ================================================= --}}

                <div>

                    <a
                        href="{{ url('/presensi/laporan/download') }}?tanggal_dari={{ urlencode($tanggalDari) }}&tanggal_sampai={{ urlencode($tanggalSampai) }}&jabatan={{ urlencode($jabatan ?? '') }}&nik={{ urlencode($nik ?? '') }}"
                        class="btn btn-danger">

                        <i class="bi bi-file-earmark-pdf me-2"></i>

                        Download PDF

                    </a>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- TABLE LAPORAN --}}
    {{-- ========================================================= --}}

    <div class="card shadow-sm border-0">


        {{-- ========================================================= --}}
        {{-- CARD HEADER --}}
        {{-- ========================================================= --}}

        <div
            class="card-header d-flex justify-content-between align-items-center">

            <strong>

                <i class="bi bi-table me-2"></i>

                Data Presensi

            </strong>


            @if($laporan->total() > 0)

            <span class="badge bg-primary">

                {{ $laporan->total() }} Data

            </span>

            @endif

        </div>


        {{-- ========================================================= --}}
        {{-- CARD BODY --}}
        {{-- ========================================================= --}}

        <div class="card-body p-0">


            {{-- ===================================================== --}}
            {{-- TABLE --}}
            {{-- ===================================================== --}}

            <div class="table-responsive">

                <table
                    class="table table-bordered table-hover align-middle mb-0">


                    {{-- ================================================= --}}
                    {{-- HEADER TABLE --}}
                    {{-- ================================================= --}}

                    <thead class="table-light">

                        <tr>

                            <th
                                class="text-center"
                                style="width: 60px;">

                                No

                            </th>


                            <th>

                                NIK

                            </th>


                            <th>

                                Nama Karyawan

                            </th>


                            <th>

                                Jabatan

                            </th>


                            <th
                                class="text-center"
                                style="width: 100px;">

                                Shift

                            </th>


                            <th>

                                Tanggal Masuk

                            </th>


                            <th>

                                Jam Masuk

                            </th>


                            <th>

                                Tanggal Pulang

                            </th>


                            <th>

                                Jam Pulang

                            </th>


                            <th
                                class="text-center"
                                style="width: 120px;">

                                Durasi

                            </th>


                            <th
                                class="text-center"
                                style="min-width: 150px;">

                                Status

                            </th>

                        </tr>

                    </thead>


                    {{-- ================================================= --}}
                    {{-- BODY TABLE --}}
                    {{-- ================================================= --}}

                    <tbody>


                        @forelse($laporan as $item)


                        <tr>


                            {{-- ===================================== --}}
                            {{-- NOMOR --}}
                            {{-- ===================================== --}}

                            <td class="text-center">

                                {{ $laporan->firstItem() + $loop->index }}

                            </td>


                            {{-- ===================================== --}}
                            {{-- NIK --}}
                            {{-- ===================================== --}}

                            <td>

                                {{ $item->nik }}

                            </td>


                            {{-- ===================================== --}}
                            {{-- NAMA --}}
                            {{-- ===================================== --}}

                            <td>

                                <strong>

                                    {{ $item->nama_lengkap }}

                                </strong>

                            </td>


                            {{-- ===================================== --}}
                            {{-- JABATAN --}}
                            {{-- ===================================== --}}

                            <td>

                                {{ $item->jabatan }}

                            </td>


                            {{-- ===================================== --}}
                            {{-- SHIFT --}}
                            {{-- ===================================== --}}

                            <td class="text-center">

                                @if($item->shift)

                                <span
                                    class="badge bg-info text-dark">

                                    {{ $item->shift }} Jam

                                </span>

                                @else

                                -

                                @endif

                            </td>


                            {{-- ===================================== --}}
                            {{-- TANGGAL MASUK --}}
                            {{-- ===================================== --}}

                            <td>

                                @if($item->tgl_presensi)

                                {{ \Carbon\Carbon::parse($item->tgl_presensi)->format('d/m/Y') }}

                                @else

                                -

                                @endif

                            </td>


                            {{-- ===================================== --}}
                            {{-- JAM MASUK --}}
                            {{-- ===================================== --}}

                            <td>

                                @if($item->jam_in)

                                {{ $item->jam_in }}

                                @else

                                -

                                @endif

                            </td>


                            {{-- ===================================== --}}
                            {{-- TANGGAL PULANG --}}
                            {{-- ================================================= --}}

                            <td>

                                @if($item->tgl_out)

                                {{ \Carbon\Carbon::parse($item->tgl_out)->format('d/m/Y') }}

                                @else

                                -

                                @endif

                            </td>


                            {{-- ===================================== --}}
                            {{-- JAM PULANG --}}
                            {{-- ===================================== --}}

                            <td>

                                @if($item->jam_out)

                                {{ $item->jam_out }}

                                @else

                                -

                                @endif

                            </td>


                            {{-- ===================================== --}}
                            {{-- DURASI --}}
                            {{-- ===================================== --}}

                            <td class="text-center">

                                @if($item->durasi_kerja !== '-')

                                <span class="fw-semibold">

                                    {{ $item->durasi_kerja }}

                                </span>

                                @else

                                <span class="text-muted">

                                    -

                                </span>

                                @endif

                            </td>


                            {{-- ===================================== --}}
                            {{-- STATUS --}}
                            {{-- ===================================== --}}

                            <td class="text-center">


                                {{-- ================================= --}}
                                {{-- MEMENUHI --}}
                                {{-- ================================= --}}

                                @if($item->status_jam_kerja === 'Memenuhi')

                                <span class="badge bg-success">

                                    <i
                                        class="bi bi-check-circle me-1"></i>

                                    Memenuhi

                                </span>


                                @if($item->kelebihan_jam)

                                <div
                                    class="small text-success fw-semibold mt-1">

                                    +{{ $item->kelebihan_jam }}

                                </div>

                                @endif


                                {{-- ================================= --}}
                                {{-- KURANG --}}
                                {{-- ================================= --}}

                                @elseif($item->status_jam_kerja === 'Kurang')

                                <span
                                    class="badge bg-warning text-dark">

                                    <i
                                        class="bi bi-exclamation-circle me-1"></i>

                                    Kurang

                                </span>


                                @if($item->kekurangan_jam)

                                <div
                                    class="small text-danger fw-semibold mt-1">

                                    -{{ $item->kekurangan_jam }}

                                </div>

                                @endif


                                {{-- ================================= --}}
                                {{-- BELUM PULANG --}}
                                {{-- ================================= --}}

                                @elseif($item->status_jam_kerja === 'Belum Pulang')

                                <span class="badge bg-primary">

                                    <i
                                        class="bi bi-clock me-1"></i>

                                    Belum Pulang

                                </span>


                                {{-- ================================= --}}
                                {{-- BELUM MASUK --}}
                                {{-- ================================= --}}

                                @else

                                <span class="badge bg-secondary">

                                    <i
                                        class="bi bi-dash-circle me-1"></i>

                                    Belum Masuk

                                </span>

                                @endif

                            </td>

                        </tr>


                        @empty


                        {{-- ========================================= --}}
                        {{-- DATA KOSONG --}}
                        {{-- ========================================= --}}

                        <tr>

                            <td
                                colspan="11"
                                class="text-center py-5 text-muted">

                                <i
                                    class="bi bi-inbox fs-1 d-block mb-3"></i>

                                <div class="fw-semibold">

                                    Tidak ada data presensi.

                                </div>

                                <div class="small">

                                    Silakan ubah periode, jabatan,
                                    atau karyawan.

                                </div>

                            </td>

                        </tr>


                        @endforelse


                    </tbody>

                </table>

            </div>


            {{-- ===================================================== --}}
            {{-- PAGINATION --}}
            {{-- ===================================================== --}}

            @if($laporan->total() > 0)

            <div class="border-top p-3">


                <div
                    class="d-flex justify-content-between align-items-center flex-wrap gap-3">


                    {{-- INFORMASI DATA --}}

                    <div class="text-muted small">

                        Menampilkan

                        <strong>

                            {{ $laporan->firstItem() }}

                        </strong>

                        sampai

                        <strong>

                            {{ $laporan->lastItem() }}

                        </strong>

                        dari

                        <strong>

                            {{ $laporan->total() }}

                        </strong>

                        data

                    </div>


                    {{-- PAGINATION --}}

                    <div>

                        {{ $laporan
                            ->onEachSide(1)
                            ->links('pagination::bootstrap-5')
                        }}

                    </div>

                </div>

            </div>

            @endif


        </div>

    </div>

</div>


{{-- =============================================================== --}}
{{-- STYLE TAMBAHAN --}}
{{-- =============================================================== --}}

<style>

    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

    .pagination {

        margin-bottom: 0;

    }


    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    .table th {

        white-space: nowrap;

        vertical-align: middle;

    }


    .table td {

        vertical-align: middle;

    }


    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    .badge {

        font-weight: 500;

    }


    /*
    |--------------------------------------------------------------------------
    | FILTER
    |--------------------------------------------------------------------------
    */

    .form-label {

        margin-bottom: 6px;

    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 768px) {

        .card-body {

            overflow-x: auto;

        }

    }

</style>


{{-- =============================================================== --}}
{{-- JAVASCRIPT FILTER JABATAN → KARYAWAN --}}
{{-- =============================================================== --}}

<script>

    document.addEventListener('DOMContentLoaded', function () {

        const jabatanSelect =
            document.getElementById('jabatan');

        const karyawanSelect =
            document.getElementById('nik');


        if (!jabatanSelect || !karyawanSelect) {

            return;

        }


        jabatanSelect.addEventListener('change', function () {

            const jabatanDipilih =
                this.value;


            const semuaOption =
                Array.from(
                    karyawanSelect.options
                );


            /*
            |--------------------------------------------------------------------------
            | OPTION SEMUA KARYAWAN
            |--------------------------------------------------------------------------
            */

            const optionSemua =
                semuaOption.find(function (option) {

                    return option.value === '';

                });


            /*
            |--------------------------------------------------------------------------
            | RESET PILIHAN KARYAWAN
            |--------------------------------------------------------------------------
            */

            karyawanSelect.value = '';


            /*
            |--------------------------------------------------------------------------
            | FILTER KARYAWAN BERDASARKAN JABATAN
            |--------------------------------------------------------------------------
            */

            semuaOption.forEach(function (option) {


                /*
                | Semua Karyawan
                */

                if (option.value === '') {

                    option.hidden = false;

                    return;

                }


                /*
                | Semua Jabatan
                */

                if (jabatanDipilih === '') {

                    option.hidden = false;

                    return;

                }


                /*
                | Jabatan tertentu
                */

                if (
                    option.dataset.jabatan ===
                    jabatanDipilih
                ) {

                    option.hidden = false;

                } else {

                    option.hidden = true;

                }

            });


            /*
            |--------------------------------------------------------------------------
            | PASTIKAN SEMUA KARYAWAN TERPILIH
            |--------------------------------------------------------------------------
            */

            if (optionSemua) {

                optionSemua.selected = true;

            }

        });

    });

</script>

@endsection