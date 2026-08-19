@extends('layouts.admin.AdminLTEMaster')

@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">

            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">
                    Monitoring Presensi
                </h1>
            </div>

            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end mb-0">

                        <li class="breadcrumb-item">
                            <a href="{{ url('/panel/dashboardadmin') }}">
                                Home
                            </a>
                        </li>

                        <li class="breadcrumb-item active" aria-current="page">
                            Monitoring Presensi
                        </li>

                    </ol>
                </nav>
            </div>

        </div>
    </div>
</div>


<div class="app-content">

    <div class="container-fluid">

        <div class="card">

            {{-- =========================================================
                HEADER
            ========================================================== --}}

            <div class="card-header">

                <div class="d-flex justify-content-between align-items-center">

                    <h3 class="card-title mb-0">
                        Monitoring Presensi Karyawan
                    </h3>

                    <span class="text-muted small">

                        <i class="bi bi-calendar3 me-1"></i>

                        {{ now()->locale('id')->translatedFormat('l, d F Y') }}

                    </span>

                </div>

            </div>


            <div class="card-body">


                {{-- =========================================================
                    FILTER
                ========================================================== --}}

                <form action="{{ url('/presensi/monitoring') }}" method="GET">

                    <div class="row g-3 mb-4">


                        {{-- DARI TANGGAL --}}

                        <div class="col-md-2">

                            <label class="form-label fw-semibold">
                                Dari Tanggal
                            </label>

                            <input
                                type="date"
                                name="tanggal_dari"
                                class="form-control"
                                value="{{ $tanggalDari ?? date('Y-m-d') }}">

                        </div>


                        {{-- SAMPAI TANGGAL --}}

                        <div class="col-md-2">

                            <label class="form-label fw-semibold">
                                Sampai Tanggal
                            </label>

                            <input
                                type="date"
                                name="tanggal_sampai"
                                class="form-control"
                                value="{{ $tanggalSampai ?? date('Y-m-d') }}">

                        </div>


                        {{-- SEARCH --}}

                        <div class="col-md-3">

                            <label class="form-label fw-semibold">
                                Cari Karyawan
                            </label>

                            <div class="input-group">

                                <span class="input-group-text bg-white">
                                    <i class="bi bi-search"></i>
                                </span>

                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="NIK atau nama..."
                                    value="{{ $search ?? '' }}">

                            </div>

                        </div>


                        {{-- JABATAN --}}

                        <div class="col-md-2">

                            <label class="form-label fw-semibold">
                                Jabatan
                            </label>

                            <select
                                name="jabatan"
                                class="form-select">

                                <option value="">
                                    Semua Jabatan
                                </option>

                                @foreach ($daftarJabatan ?? [] as $itemJabatan)

                                <option
                                    value="{{ $itemJabatan }}"
                                    {{ ($jabatan ?? '') == $itemJabatan ? 'selected' : '' }}>

                                    {{ $itemJabatan }}

                                </option>

                                @endforeach

                            </select>

                        </div>


                        {{-- STATUS --}}

                        <div class="col-md-2">

                            <label class="form-label fw-semibold">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-select">

                                <option value="">
                                    Semua Status
                                </option>

                                <option
                                    value="belum_masuk"
                                    {{ ($status ?? '') == 'belum_masuk' ? 'selected' : '' }}>

                                    Belum Absen Masuk

                                </option>

                                <option
                                    value="belum_pulang"
                                    {{ ($status ?? '') == 'belum_pulang' ? 'selected' : '' }}>

                                    Belum Absen Pulang

                                </option>

                            </select>

                        </div>


                        {{-- BUTTON --}}

                        <div class="col-md-1 d-flex align-items-end">

                            <div class="d-flex gap-2 w-100">

                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                    title="Terapkan Filter">

                                    <i class="bi bi-search"></i>

                                </button>


                                <a
                                    href="{{ url('/presensi/monitoring') }}"
                                    class="btn btn-outline-secondary"
                                    title="Reset Filter">

                                    <i class="bi bi-arrow-counterclockwise"></i>

                                </a>

                            </div>

                        </div>

                    </div>

                </form>



                {{-- =========================================================
                    RINGKASAN
                ========================================================== --}}

                <div class="row g-3 mb-4">


                    {{-- TOTAL --}}

                    <div class="col-md">

                        <div class="card border shadow-sm h-100">

                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>

                                        <div class="text-muted small">
                                            Total Karyawan
                                        </div>

                                        <h3 class="mb-0">
                                            {{ $totalKaryawan ?? 0 }}
                                        </h3>

                                    </div>

                                    <div class="text-primary fs-2">
                                        <i class="bi bi-people-fill"></i>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- SUDAH MASUK --}}

                    <div class="col-md">

                        <div class="card border shadow-sm h-100">

                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>

                                        <div class="text-muted small">
                                            Sudah Absen Masuk
                                        </div>

                                        <h3 class="mb-0 text-success">
                                            {{ $sudahAbsen ?? 0 }}
                                        </h3>

                                    </div>

                                    <div class="text-success fs-2">
                                        <i class="bi bi-box-arrow-in-right"></i>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- BELUM MASUK --}}

                    <div class="col-md">

                        <div class="card border shadow-sm h-100">

                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>

                                        <div class="text-muted small">
                                            Belum Absen Masuk
                                        </div>

                                        <h3 class="mb-0 text-danger">
                                            {{ $belumAbsen ?? 0 }}
                                        </h3>

                                    </div>

                                    <div class="text-danger fs-2">
                                        <i class="bi bi-x-circle-fill"></i>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- SELESAI --}}

                    <div class="col-md">

                        <div class="card border shadow-sm h-100">

                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>

                                        <div class="text-muted small">
                                            Sudah Absen Pulang
                                        </div>

                                        <h3 class="mb-0 text-primary">
                                            {{ $selesaiAbsen ?? 0 }}
                                        </h3>

                                    </div>

                                    <div class="text-primary fs-2">
                                        <i class="bi bi-check2-all"></i>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- BELUM PULANG --}}

                    <div class="col-md">

                        <div class="card border shadow-sm h-100">

                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>

                                        <div class="text-muted small">
                                            Belum Absen Pulang
                                        </div>

                                        <h3 class="mb-0 text-warning">
                                            {{ $belumPulang ?? 0 }}
                                        </h3>

                                    </div>

                                    <div class="text-warning fs-2">
                                        <i class="bi bi-clock-fill"></i>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                {{-- =========================================================
                    TABEL MONITORING
                ========================================================== --}}

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">

                            <tr>

                                <th style="width:60px">
                                    No
                                </th>

                                <th style="width:80px">
                                    Foto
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

                                <th>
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

                                {{-- BARU --}}
                                <th>
                                    Durasi Kerja
                                </th>

                                {{-- BARU --}}
                                <th>
                                    Jam Kerja
                                </th>

                                <th>
                                    Status
                                </th>

                                <th style="width:100px">
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($karyawan as $item)

                            @php

                            /*
                            |--------------------------------------------------------------------------
                            | TARGET JAM KERJA
                            |--------------------------------------------------------------------------
                            */

                            /*
                            |--------------------------------------------------------------------------
                            | TARGET JAM KERJA SESUAI SHIFT
                            |--------------------------------------------------------------------------
                            | Shift 9 = Magang/PKL
                            | Shift 12 = Teknisi/OB/Satpam 12 jam
                            | Shift 24 = Satpam 24 jam
                            |--------------------------------------------------------------------------
                            */

                            $targetJam = null;

                            if ((int) $item->shift === 24) {

                            $targetJam = 24;

                            } elseif ((int) $item->shift === 9) {

                            $targetJam = 9;

                            } elseif ((int) $item->shift === 12) {

                            $targetJam = 12;

                            }


                            /*
                            |--------------------------------------------------------------------------
                            | DURASI KERJA
                            |--------------------------------------------------------------------------
                            */

                            $durasiMenit = null;
                            $durasiText = '-';
                            $keteranganJam = '-';
                            $statusJamClass = 'secondary';


                            if (
                            $item->tgl_presensi &&
                            $item->jam_in &&
                            $item->tgl_out &&
                            $item->jam_out
                            ) {

                            try {

                            $waktuMasuk = \Carbon\Carbon::parse(
                            $item->tgl_presensi . ' ' . $item->jam_in
                            );

                            $waktuPulang = \Carbon\Carbon::parse(
                            $item->tgl_out . ' ' . $item->jam_out
                            );

                            $durasiMenit = $waktuMasuk->diffInMinutes(
                            $waktuPulang
                            );


                            /*
                            |--------------------------------------------------------------------------
                            | FORMAT DURASI
                            |--------------------------------------------------------------------------
                            */

                            $durasiHari = intdiv($durasiMenit, 1440);

                            $sisaMenit = $durasiMenit % 1440;

                            $durasiJam = intdiv($sisaMenit, 60);

                            $durasiMenitSisa = $sisaMenit % 60;


                            $durasiText = '';

                            if ($durasiHari > 0) {

                            $durasiText .= $durasiHari . ' hari ';

                            }

                            $durasiText .= $durasiJam . ' jam ' .
                            $durasiMenitSisa . ' menit';


                            /*
                            |--------------------------------------------------------------------------
                            | EVALUASI JAM KERJA
                            |--------------------------------------------------------------------------
                            */

                            if ($targetJam !== null) {

                            $targetMenit = $targetJam * 60;


                            if ($durasiMenit >= $targetMenit) {

                            $selisihMenit =
                            $durasiMenit - $targetMenit;


                            $selisihJam =
                            intdiv($selisihMenit, 60);

                            $selisihMenitSisa =
                            $selisihMenit % 60;


                            if ($selisihMenit > 0) {

                            $keteranganJam =
                            'Memenuhi +' .
                            $selisihJam .
                            ' jam ' .
                            $selisihMenitSisa .
                            ' menit';

                            } else {

                            $keteranganJam =
                            'Memenuhi jam kerja';

                            }

                            $statusJamClass = 'success';

                            } else {

                            $kurangMenit =
                            $targetMenit - $durasiMenit;


                            $kurangJam =
                            intdiv($kurangMenit, 60);

                            $kurangMenitSisa =
                            $kurangMenit % 60;


                            $keteranganJam =
                            'Kurang ' .
                            $kurangJam .
                            ' jam ' .
                            $kurangMenitSisa .
                            ' menit';

                            $statusJamClass = 'danger';

                            }

                            } else {

                            $keteranganJam =
                            'Target tidak diketahui';

                            $statusJamClass = 'secondary';

                            }

                            } catch (\Exception $e) {

                            $durasiText = '-';

                            $keteranganJam =
                            'Data waktu tidak valid';

                            $statusJamClass = 'danger';

                            }

                            } elseif ($item->jam_in) {

                            $durasiText =
                            'Belum pulang';

                            $keteranganJam =
                            'Belum dapat dihitung';

                            $statusJamClass = 'warning';

                            }

                            @endphp


                            <tr>


                                {{-- NO --}}

                                <td>
                                    {{ $karyawan->firstItem() + $loop->index }}
                                </td>


                                {{-- FOTO --}}

                                <td class="text-center">

                                    @if ($item->foto)

                                    <img
                                        src="{{ asset('storage/uploads/karyawan/' . $item->foto) }}"
                                        alt="Foto {{ $item->nik }}"
                                        width="45"
                                        height="45"
                                        class="rounded-circle object-fit-cover">

                                    @else

                                    <div
                                        class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center mx-auto"
                                        style="width:45px;height:45px;">

                                        <i class="bi bi-person-fill"></i>

                                    </div>

                                    @endif

                                </td>


                                {{-- NIK --}}

                                <td>
                                    {{ $item->nik }}
                                </td>


                                {{-- NAMA --}}

                                <td>

                                    <strong>
                                        {{ $item->nama_lengkap }}
                                    </strong>

                                </td>


                                {{-- JABATAN --}}

                                <td>

                                    @if ($item->jabatan == 'Satpam')

                                    <span class="badge text-bg-primary">
                                        Satpam
                                    </span>

                                    @elseif ($item->jabatan == 'OB')

                                    <span class="badge text-bg-success">
                                        OB
                                    </span>

                                    @elseif ($item->jabatan == 'Teknisi')

                                    <span class="badge text-bg-warning">
                                        Teknisi
                                    </span>

                                    @elseif ($item->jabatan == 'Pengarah Layanan')

                                    <span class="badge text-bg-info">
                                        Pengarah Layanan
                                    </span>

                                    @else

                                    <span class="badge text-bg-secondary">
                                        {{ $item->jabatan }}
                                    </span>

                                    @endif

                                </td>


                                {{-- SHIFT --}}

                                <td>

                                    @if ($item->shift)

                                    <span class="badge text-bg-dark">

                                        {{ $item->shift }}

                                        jam

                                    </span>

                                    @else

                                    -

                                    @endif

                                </td>


                                {{-- TANGGAL MASUK --}}

                                <td>

                                    @if ($item->tgl_presensi)

                                    {{ \Carbon\Carbon::parse($item->tgl_presensi)->format('d-m-Y') }}

                                    @else

                                    -

                                    @endif

                                </td>


                                {{-- JAM MASUK --}}

                                <td>

                                    @if ($item->jam_in)

                                    <span class="text-success fw-semibold">

                                        {{ $item->jam_in }}

                                    </span>

                                    @else

                                    -

                                    @endif

                                </td>


                                {{-- TANGGAL PULANG --}}

                                <td>

                                    @if ($item->tgl_out)

                                    {{ \Carbon\Carbon::parse($item->tgl_out)->format('d-m-Y') }}

                                    @else

                                    -

                                    @endif

                                </td>


                                {{-- JAM PULANG --}}

                                <td>

                                    @if ($item->jam_out)

                                    <span class="text-primary fw-semibold">

                                        {{ $item->jam_out }}

                                    </span>

                                    @else

                                    -

                                    @endif

                                </td>


                                {{-- =================================================
                                        DURASI KERJA
                                    ================================================== --}}

                                <td>

                                    @if ($durasiText !== '-')

                                    <span class="fw-semibold text-dark">

                                        <i class="bi bi-hourglass-split me-1"></i>

                                        {{ $durasiText }}

                                    </span>

                                    @else

                                    <span class="text-muted">
                                        -
                                    </span>

                                    @endif

                                </td>


                                {{-- =================================================
                                        KETERANGAN JAM KERJA
                                    ================================================== --}}

                                <td>

                                    @if ($statusJamClass == 'success')

                                    <span class="badge text-bg-success">

                                        <i class="bi bi-check-circle me-1"></i>

                                        {{ $keteranganJam }}

                                    </span>

                                    @elseif ($statusJamClass == 'danger')

                                    <span class="badge text-bg-danger">

                                        <i class="bi bi-exclamation-circle me-1"></i>

                                        {{ $keteranganJam }}

                                    </span>

                                    @elseif ($statusJamClass == 'warning')

                                    <span class="badge text-bg-warning">

                                        <i class="bi bi-clock me-1"></i>

                                        {{ $keteranganJam }}

                                    </span>

                                    @else

                                    <span class="text-muted small">

                                        {{ $keteranganJam }}

                                    </span>

                                    @endif

                                </td>


                                {{-- STATUS --}}

                                <td>

                                    @if (!$item->jam_in)

                                    <span class="badge text-bg-danger">

                                        <i class="bi bi-x-circle me-1"></i>

                                        Belum Absen Masuk

                                    </span>

                                    @elseif ($item->jam_in && !$item->jam_out)

                                    <span class="badge text-bg-warning">

                                        <i class="bi bi-clock me-1"></i>

                                        Belum Pulang

                                    </span>

                                    @else

                                    <span class="badge text-bg-success">

                                        <i class="bi bi-check-circle me-1"></i>

                                        Selesai

                                    </span>

                                    @endif

                                </td>


                                {{-- AKSI --}}

                                <td>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary btn-detail-presensi"
                                        data-nik="{{ $item->nik }}"
                                        data-tanggal="{{ $item->tgl_presensi ?: $tanggalDari }}"
                                        title="Detail">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                </td>

                            </tr>


                            @empty

                            <tr>

                                <td
                                    colspan="14"
                                    class="text-center py-5 text-muted">

                                    <i class="bi bi-people fs-1 d-block mb-3"></i>

                                    Tidak ada data karyawan.

                                </td>

                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>



                {{-- =========================================================
                    MODAL DETAIL PRESENSI
                ========================================================== --}}

                <div
                    class="modal fade"
                    id="modalDetailPresensi"
                    tabindex="-1"
                    aria-labelledby="modalDetailPresensiLabel"
                    aria-hidden="true">

                    <div
                        class="modal-dialog modal-xl modal-dialog-scrollable">

                        <div class="modal-content">


                            {{-- HEADER --}}

                            <div class="modal-header">

                                <h5
                                    class="modal-title"
                                    id="modalDetailPresensiLabel">

                                    <i class="bi bi-person-vcard me-2"></i>

                                    Detail Presensi

                                </h5>

                                <button
                                    type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"
                                    aria-label="Close"></button>

                            </div>


                            {{-- BODY --}}

                            <div class="modal-body">


                                {{-- LOADING --}}

                                <div
                                    id="detailLoading"
                                    class="text-center py-5">

                                    <div
                                        class="spinner-border text-primary"
                                        role="status"></div>

                                    <div class="mt-3 text-muted">
                                        Memuat data presensi...
                                    </div>

                                </div>


                                {{-- ERROR --}}

                                <div
                                    id="detailError"
                                    class="text-center py-5"
                                    style="display:none;">

                                    <i
                                        class="bi bi-exclamation-triangle text-danger"
                                        style="font-size:50px;"></i>

                                    <h5 class="mt-3 text-danger">
                                        Gagal memuat data
                                    </h5>

                                    <div
                                        id="detailErrorMessage"
                                        class="text-muted"></div>

                                </div>


                                {{-- CONTENT --}}

                                <div
                                    id="detailContent"
                                    style="display:none;">


                                    {{-- =================================================
                                        IDENTITAS
                                    ================================================== --}}

                                    <div class="card border-0 bg-light mb-4">

                                        <div class="card-body">

                                            <div class="row align-items-center">


                                                <div class="col-md-2 text-center">

                                                    <img
                                                        id="detailFotoKaryawan"
                                                        src=""
                                                        alt="Foto Karyawan"
                                                        class="rounded-circle shadow-sm"
                                                        style="
                                                            width:110px;
                                                            height:110px;
                                                            object-fit:cover;
                                                        ">

                                                </div>


                                                <div class="col-md-10">

                                                    <h4
                                                        id="detailNama"
                                                        class="fw-bold mb-2"></h4>

                                                    <div class="row">

                                                        <div class="col-md-4">

                                                            <small class="text-muted d-block">
                                                                NIK
                                                            </small>

                                                            <strong id="detailNik">
                                                                -
                                                            </strong>

                                                        </div>


                                                        <div class="col-md-4">

                                                            <small class="text-muted d-block">
                                                                Jabatan
                                                            </small>

                                                            <strong id="detailJabatan">
                                                                -
                                                            </strong>

                                                        </div>


                                                        <div class="col-md-4">

                                                            <small class="text-muted d-block">
                                                                Shift
                                                            </small>

                                                            <strong id="detailShift">
                                                                -
                                                            </strong>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    {{-- =================================================
                                        RINGKASAN JAM KERJA
                                    ================================================== --}}

                                    <div class="card border mb-4">

                                        <div class="card-header">

                                            <h5 class="mb-0">

                                                <i class="bi bi-clock-history me-2"></i>

                                                Ringkasan Jam Kerja

                                            </h5>

                                        </div>


                                        <div class="card-body">

                                            <div class="row g-3">


                                                {{-- TARGET --}}

                                                <div class="col-md-4">

                                                    <div class="border rounded p-3 h-100">

                                                        <small class="text-muted d-block">
                                                            Target Jam Kerja
                                                        </small>

                                                        <strong
                                                            id="detailTargetJam"
                                                            class="fs-5">

                                                            -

                                                        </strong>

                                                    </div>

                                                </div>


                                                {{-- DURASI --}}

                                                <div class="col-md-4">

                                                    <div class="border rounded p-3 h-100">

                                                        <small class="text-muted d-block">
                                                            Durasi Kerja
                                                        </small>

                                                        <strong
                                                            id="detailDurasiKerja"
                                                            class="fs-5">

                                                            -

                                                        </strong>

                                                    </div>

                                                </div>


                                                {{-- KETERANGAN --}}

                                                <div class="col-md-4">

                                                    <div class="border rounded p-3 h-100">

                                                        <small class="text-muted d-block">
                                                            Keterangan Jam Kerja
                                                        </small>

                                                        <span
                                                            id="detailKeteranganJam"
                                                            class="fs-6">

                                                            -

                                                        </span>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    {{-- =================================================
                                        ABSEN MASUK
                                    ================================================== --}}

                                    <div class="card mb-4">

                                        <div class="card-header bg-success text-white">

                                            <h5 class="mb-0">

                                                <i class="bi bi-box-arrow-in-right me-2"></i>

                                                Absen Masuk

                                            </h5>

                                        </div>


                                        <div class="card-body">

                                            <div class="row g-4">


                                                {{-- INFORMASI --}}

                                                <div class="col-lg-4">

                                                    <div class="mb-4">

                                                        <small class="text-muted d-block">
                                                            Tanggal Masuk
                                                        </small>

                                                        <strong id="detailTanggalMasuk">
                                                            -
                                                        </strong>

                                                    </div>


                                                    <div class="mb-4">

                                                        <small class="text-muted d-block">
                                                            Jam Masuk
                                                        </small>

                                                        <strong
                                                            id="detailJamMasuk"
                                                            class="text-success fs-5">

                                                            -

                                                        </strong>

                                                    </div>


                                                    <div class="mb-4">

                                                        <small class="text-muted d-block">
                                                            Lokasi
                                                        </small>

                                                        <span
                                                            id="detailKoordinatIn"
                                                            class="text-muted small">

                                                            -

                                                        </span>

                                                    </div>


                                                    <div>

                                                        <small class="text-muted d-block">
                                                            Status
                                                        </small>

                                                        <span id="detailStatus">
                                                            -
                                                        </span>

                                                    </div>

                                                </div>


                                                {{-- FOTO MASUK --}}

                                                <div class="col-lg-4">

                                                    <h6 class="fw-bold mb-3">

                                                        <i class="bi bi-camera me-1"></i>

                                                        Foto Absen Masuk

                                                    </h6>


                                                    <div
                                                        id="detailFotoInContainer"
                                                        class="text-center border rounded p-2"
                                                        style="
                                                            min-height:300px;
                                                            display:flex;
                                                            align-items:center;
                                                            justify-content:center;
                                                        ">

                                                        <div
                                                            id="detailFotoInPlaceholder"
                                                            class="text-muted text-center">

                                                            <i class="bi bi-image fs-1 d-block mb-2"></i>

                                                            Foto belum tersedia

                                                        </div>


                                                        <img
                                                            id="detailFotoIn"
                                                            src=""
                                                            alt="Foto Absen Masuk"
                                                            class="img-fluid rounded"
                                                            style="
                                                                max-height:280px;
                                                                width:100%;
                                                                object-fit:contain;
                                                                display:none;
                                                            ">

                                                    </div>

                                                </div>


                                                {{-- PETA MASUK --}}

                                                <div class="col-lg-4">

                                                    <h6 class="fw-bold mb-3">

                                                        <i class="bi bi-geo-alt me-1"></i>

                                                        Lokasi Absen Masuk

                                                    </h6>


                                                    <div
                                                        id="detailMapIn"
                                                        class="rounded border overflow-hidden"
                                                        style="height:300px;">

                                                        <div
                                                            class="h-100 d-flex align-items-center justify-content-center text-muted">

                                                            <div class="text-center">

                                                                <i class="bi bi-geo-alt fs-1 d-block mb-2"></i>

                                                                Data lokasi belum tersedia

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    {{-- =================================================
                                        ABSEN PULANG
                                    ================================================== --}}

                                    <div class="card mb-3">

                                        <div class="card-header bg-primary text-white">

                                            <h5 class="mb-0">

                                                <i class="bi bi-box-arrow-right me-2"></i>

                                                Absen Pulang

                                            </h5>

                                        </div>


                                        <div class="card-body">

                                            <div class="row g-4">


                                                {{-- INFORMASI --}}

                                                <div class="col-lg-4">

                                                    <div class="mb-4">

                                                        <small class="text-muted d-block">
                                                            Tanggal Pulang
                                                        </small>

                                                        <strong id="detailTanggalPulang">
                                                            -
                                                        </strong>

                                                    </div>


                                                    <div class="mb-4">

                                                        <small class="text-muted d-block">
                                                            Jam Pulang
                                                        </small>

                                                        <strong
                                                            id="detailJamPulang"
                                                            class="text-primary fs-5">

                                                            -

                                                        </strong>

                                                    </div>


                                                    <div>

                                                        <small class="text-muted d-block">
                                                            Lokasi
                                                        </small>

                                                        <span
                                                            id="detailKoordinatOut"
                                                            class="text-muted small">

                                                            -

                                                        </span>

                                                    </div>

                                                </div>


                                                {{-- FOTO PULANG --}}

                                                <div class="col-lg-4">

                                                    <h6 class="fw-bold mb-3">

                                                        <i class="bi bi-camera me-1"></i>

                                                        Foto Absen Pulang

                                                    </h6>


                                                    <div
                                                        id="detailFotoOutContainer"
                                                        class="text-center border rounded p-2"
                                                        style="
                                                            min-height:300px;
                                                            display:flex;
                                                            align-items:center;
                                                            justify-content:center;
                                                        ">

                                                        <div
                                                            id="detailFotoOutPlaceholder"
                                                            class="text-muted text-center">

                                                            <i class="bi bi-image fs-1 d-block mb-2"></i>

                                                            Foto belum tersedia

                                                        </div>


                                                        <img
                                                            id="detailFotoOut"
                                                            src=""
                                                            alt="Foto Absen Pulang"
                                                            class="img-fluid rounded"
                                                            style="
                                                                max-height:280px;
                                                                width:100%;
                                                                object-fit:contain;
                                                                display:none;
                                                            ">

                                                    </div>

                                                </div>


                                                {{-- PETA PULANG --}}

                                                <div class="col-lg-4">

                                                    <h6 class="fw-bold mb-3">

                                                        <i class="bi bi-geo-alt me-1"></i>

                                                        Lokasi Absen Pulang

                                                    </h6>


                                                    <div
                                                        id="detailMapOut"
                                                        class="rounded border overflow-hidden"
                                                        style="height:300px;">

                                                        <div
                                                            class="h-100 d-flex align-items-center justify-content-center text-muted">

                                                            <div class="text-center">

                                                                <i class="bi bi-geo-alt fs-1 d-block mb-2"></i>

                                                                Data lokasi belum tersedia

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>


                                </div>

                            </div>


                            {{-- FOOTER --}}

                            <div class="modal-footer">

                                <button
                                    type="button"
                                    class="btn btn-secondary"
                                    data-bs-dismiss="modal">

                                    <i class="bi bi-x-circle me-1"></i>

                                    Tutup

                                </button>

                            </div>

                        </div>

                    </div>

                </div>



                {{-- =========================================================
                    JAVASCRIPT DETAIL
                ========================================================== --}}

                <script>
                    document.addEventListener('DOMContentLoaded', function() {


                        /* =====================================================
                            MODAL
                        ===================================================== */

                        const modalElement =
                            document.getElementById('modalDetailPresensi');

                        const modal =
                            new bootstrap.Modal(modalElement);



                        /* =====================================================
                            FORMAT TANGGAL
                        ===================================================== */

                        function formatTanggal(tanggal) {

                            if (!tanggal) {
                                return '-';
                            }

                            const parts =
                                String(tanggal).split('-');

                            if (parts.length !== 3) {
                                return tanggal;
                            }

                            return `${parts[2]}-${parts[1]}-${parts[0]}`;

                        }



                        /* =====================================================
                            FORMAT DURASI
                        ===================================================== */

                        function hitungDurasi(
                            tanggalMasuk,
                            jamMasuk,
                            tanggalPulang,
                            jamPulang
                        ) {

                            if (
                                !tanggalMasuk ||
                                !jamMasuk ||
                                !tanggalPulang ||
                                !jamPulang
                            ) {

                                return null;

                            }


                            const masuk =
                                new Date(
                                    `${tanggalMasuk}T${jamMasuk}`
                                );

                            const pulang =
                                new Date(
                                    `${tanggalPulang}T${jamPulang}`
                                );


                            if (
                                Number.isNaN(masuk.getTime()) ||
                                Number.isNaN(pulang.getTime())
                            ) {

                                return null;

                            }


                            const selisihMs =
                                pulang.getTime() -
                                masuk.getTime();


                            if (selisihMs < 0) {

                                return null;

                            }


                            const totalMenit =
                                Math.floor(
                                    selisihMs / 60000
                                );


                            const hari =
                                Math.floor(
                                    totalMenit / 1440
                                );


                            const sisaSetelahHari =
                                totalMenit % 1440;


                            const jam =
                                Math.floor(
                                    sisaSetelahHari / 60
                                );


                            const menit =
                                sisaSetelahHari % 60;


                            let text = '';


                            if (hari > 0) {

                                text += hari + ' hari ';

                            }


                            text += jam + ' jam ' +
                                menit + ' menit';


                            return {
                                totalMenit: totalMenit,
                                text: text
                            };

                        }



                        /* =====================================================
                            EVALUASI JAM KERJA
                        ===================================================== */

                        /* =====================================================
   EVALUASI JAM KERJA
===================================================== */

                        function evaluasiJamKerja(
                            shift,
                            durasiMenit
                        ) {

                            if (
                                !shift ||
                                durasiMenit === null
                            ) {

                                return {
                                    target: null,

                                    html: `
                <span class="text-muted">
                    Belum dapat dihitung
                </span>
            `
                                };

                            }


                            const targetJam =
                                parseInt(shift);


                            /*
                            |--------------------------------------------------------------------------
                            | VALIDASI SHIFT
                            |--------------------------------------------------------------------------
                            | 9  = Magang/PKL
                            | 12 = Teknisi/OB/Satpam
                            | 24 = Satpam 24 Jam
                            |--------------------------------------------------------------------------
                            */

                            if (
                                Number.isNaN(targetJam) ||
                                (
                                    targetJam !== 9 &&
                                    targetJam !== 12 &&
                                    targetJam !== 24
                                )
                            ) {

                                return {
                                    target: null,

                                    html: `
                <span class="text-muted">
                    Target tidak diketahui
                </span>
            `
                                };

                            }


                            /*
                            |--------------------------------------------------------------------------
                            | TARGET MENIT
                            |--------------------------------------------------------------------------
                            */

                            const targetMenit =
                                targetJam * 60;


                            /*
                            |--------------------------------------------------------------------------
                            | MEMENUHI JAM KERJA
                            |--------------------------------------------------------------------------
                            */

                            if (
                                durasiMenit >= targetMenit
                            ) {

                                const lebih =
                                    durasiMenit -
                                    targetMenit;


                                const lebihJam =
                                    Math.floor(
                                        lebih / 60
                                    );


                                const lebihMenit =
                                    lebih % 60;


                                let text =
                                    'Memenuhi jam kerja';


                                if (lebih > 0) {

                                    text =
                                        'Memenuhi +' +
                                        lebihJam +
                                        ' jam ' +
                                        lebihMenit +
                                        ' menit';

                                }


                                return {

                                    target: targetJam,

                                    html: `
                <span class="badge text-bg-success">

                    <i class="bi bi-check-circle me-1"></i>

                    ${text}

                </span>
            `
                                };

                            }


                            /*
                            |--------------------------------------------------------------------------
                            | KURANG JAM KERJA
                            |--------------------------------------------------------------------------
                            */

                            const kurang =
                                targetMenit -
                                durasiMenit;


                            const kurangJam =
                                Math.floor(
                                    kurang / 60
                                );


                            const kurangMenit =
                                kurang % 60;


                            return {

                                target: targetJam,

                                html: `
            <span class="badge text-bg-danger">

                <i class="bi bi-exclamation-circle me-1"></i>

                Kurang
                ${kurangJam}
                jam
                ${kurangMenit}
                menit

            </span>
        `
                            };

                        }



                        /* =====================================================
                            TAMPILKAN FOTO
                            FOLDER:
                            /public/storage/uploads/absensi
                        ===================================================== */

                        function tampilkanFoto(
                            elementId,
                            placeholderId,
                            filename
                        ) {

                            const img =
                                document.getElementById(elementId);

                            const placeholder =
                                document.getElementById(
                                    placeholderId
                                );


                            if (!img) {
                                return;
                            }


                            if (!filename) {

                                img.src = '';

                                img.style.display =
                                    'none';


                                if (placeholder) {

                                    placeholder.style.display =
                                        'block';

                                }

                                return;

                            }


                            const url =
                                `/storage/uploads/absensi/${encodeURIComponent(filename)}`;


                            img.onload = function() {

                                img.style.display =
                                    'block';


                                if (placeholder) {

                                    placeholder.style.display =
                                        'none';

                                }

                            };


                            img.onerror = function() {

                                img.src = '';

                                img.style.display =
                                    'none';


                                if (placeholder) {

                                    placeholder.style.display =
                                        'block';

                                }

                            };


                            img.src = url;

                        }



                        /* =====================================================
                            PARSE LOKASI
                        ===================================================== */

                        function parseLokasi(lokasi) {

                            if (!lokasi) {
                                return null;
                            }


                            const text =
                                String(lokasi).trim();


                            const match =
                                text.match(
                                    /^\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)\s*$/
                                );


                            if (!match) {
                                return null;
                            }


                            const lat =
                                parseFloat(match[1]);

                            const lng =
                                parseFloat(match[2]);


                            if (
                                Number.isNaN(lat) ||
                                Number.isNaN(lng)
                            ) {

                                return null;

                            }


                            if (
                                lat < -90 ||
                                lat > 90 ||
                                lng < -180 ||
                                lng > 180
                            ) {

                                return null;

                            }


                            return {
                                lat: lat,
                                lng: lng
                            };

                        }



                        /* =====================================================
                            TAMPILKAN PETA
                        ===================================================== */

                        function tampilkanPeta(
                            elementId,
                            lokasi
                        ) {

                            const element =
                                document.getElementById(
                                    elementId
                                );


                            if (!element) {
                                return;
                            }


                            const koordinat =
                                parseLokasi(lokasi);


                            if (!koordinat) {

                                element.innerHTML = `

                                    <div
                                        class="h-100 d-flex
                                        align-items-center
                                        justify-content-center
                                        text-muted">

                                        <div class="text-center">

                                            <i class="bi bi-geo-alt fs-1 d-block mb-2"></i>

                                            Data lokasi belum tersedia

                                        </div>

                                    </div>

                                `;

                                return;

                            }


                            const query =
                                `${koordinat.lat},${koordinat.lng}`;


                            const encodedQuery =
                                encodeURIComponent(query);


                            element.innerHTML = `

                                <iframe

                                    src="https://www.google.com/maps?q=${encodedQuery}&output=embed"

                                    width="100%"

                                    height="300"

                                    style="border:0;"

                                    allowfullscreen=""

                                    loading="lazy"

                                    referrerpolicy="no-referrer-when-downgrade">

                                </iframe>

                            `;


                            const wrapper =
                                document.createElement('div');


                            wrapper.className =
                                'mt-2 text-center';


                            wrapper.innerHTML = `

                                <a

                                    href="https://www.google.com/maps/search/?api=1&query=${encodedQuery}"

                                    target="_blank"

                                    class="btn btn-sm btn-outline-primary">

                                    <i class="bi bi-map me-1"></i>

                                    Buka di Google Maps

                                </a>

                            `;


                            element.appendChild(wrapper);

                        }



                        /* =====================================================
                            BUTTON DETAIL
                        ===================================================== */

                        document
                            .querySelectorAll(
                                '.btn-detail-presensi'
                            )
                            .forEach(function(button) {


                                button.addEventListener(
                                    'click',
                                    function() {


                                        const nik =
                                            this.dataset.nik;


                                        const tanggal =
                                            this.dataset.tanggal;


                                        if (
                                            !nik ||
                                            !tanggal
                                        ) {

                                            console.error(
                                                'NIK atau tanggal tidak tersedia.', {
                                                    nik: nik,
                                                    tanggal: tanggal
                                                }
                                            );

                                            return;

                                        }


                                        /* =================================================
                                            RESET
                                        ================================================== */

                                        document
                                            .getElementById(
                                                'detailLoading'
                                            )
                                            .style.display =
                                            'block';


                                        document
                                            .getElementById(
                                                'detailContent'
                                            )
                                            .style.display =
                                            'none';


                                        document
                                            .getElementById(
                                                'detailError'
                                            )
                                            .style.display =
                                            'none';


                                        document
                                            .getElementById(
                                                'detailErrorMessage'
                                            )
                                            .textContent =
                                            '';


                                        modal.show();



                                        /* =================================================
                                            FETCH
                                        ================================================= */

                                        fetch(
                                                `/presensi/monitoring/detail/${encodeURIComponent(nik)}/${encodeURIComponent(tanggal)}`, {
                                                    method: 'GET',

                                                    headers: {
                                                        'Accept': 'application/json',

                                                        'X-Requested-With': 'XMLHttpRequest'
                                                    }
                                                }
                                            )

                                            .then(function(response) {


                                                if (!response.ok) {

                                                    throw new Error(
                                                        `HTTP ${response.status}`
                                                    );

                                                }


                                                return response.json();

                                            })


                                            .then(function(data) {


                                                console.log(
                                                    'DATA DETAIL:',
                                                    data
                                                );


                                                /* =================================================
                                                    IDENTITAS
                                                ================================================== */

                                                document
                                                    .getElementById(
                                                        'detailNik'
                                                    )
                                                    .textContent =
                                                    data.nik ?? '-';


                                                document
                                                    .getElementById(
                                                        'detailNama'
                                                    )
                                                    .textContent =
                                                    data.nama_lengkap ?? '-';


                                                document
                                                    .getElementById(
                                                        'detailJabatan'
                                                    )
                                                    .textContent =
                                                    data.jabatan ?? '-';


                                                document
                                                    .getElementById(
                                                        'detailShift'
                                                    )
                                                    .textContent =
                                                    data.shift ?
                                                    data.shift + ' jam' :
                                                    '-';



                                                /* =================================================
                                                    FOTO KARYAWAN
                                                ================================================== */

                                                const
                                                    detailFotoKaryawan =
                                                    document.getElementById(
                                                        'detailFotoKaryawan'
                                                    );


                                                if (data.foto) {

                                                    detailFotoKaryawan.src =
                                                        `/storage/uploads/karyawan/${encodeURIComponent(data.foto)}`;

                                                } else {

                                                    detailFotoKaryawan.src =
                                                        `/assets/img/default-user.png`;

                                                }



                                                /* =================================================
                                                    DATA MASUK
                                                ================================================== */

                                                document
                                                    .getElementById(
                                                        'detailTanggalMasuk'
                                                    )
                                                    .textContent =
                                                    formatTanggal(
                                                        data.tgl_presensi
                                                    );


                                                document
                                                    .getElementById(
                                                        'detailJamMasuk'
                                                    )
                                                    .textContent =
                                                    data.jam_in ?? '-';


                                                document
                                                    .getElementById(
                                                        'detailKoordinatIn'
                                                    )
                                                    .textContent =
                                                    data.lokasi_in ?? '-';


                                                tampilkanFoto(
                                                    'detailFotoIn',
                                                    'detailFotoInPlaceholder',
                                                    data.foto_in
                                                );



                                                /* =================================================
                                                    DATA PULANG
                                                ================================================== */

                                                document
                                                    .getElementById(
                                                        'detailTanggalPulang'
                                                    )
                                                    .textContent =
                                                    formatTanggal(
                                                        data.tgl_out
                                                    );


                                                document
                                                    .getElementById(
                                                        'detailJamPulang'
                                                    )
                                                    .textContent =
                                                    data.jam_out ?? '-';


                                                document
                                                    .getElementById(
                                                        'detailKoordinatOut'
                                                    )
                                                    .textContent =
                                                    data.lokasi_out ?? '-';


                                                tampilkanFoto(
                                                    'detailFotoOut',
                                                    'detailFotoOutPlaceholder',
                                                    data.foto_out
                                                );



                                                /* =================================================
                                                    STATUS
                                                ================================================== */

                                                const
                                                    detailStatus =
                                                    document.getElementById(
                                                        'detailStatus'
                                                    );


                                                if (!data.jam_in) {

                                                    detailStatus.innerHTML = `

                                                        <span class="badge text-bg-danger">

                                                            <i class="bi bi-x-circle me-1"></i>

                                                            Belum Absen Masuk

                                                        </span>

                                                    `;

                                                } else if (
                                                    data.jam_in &&
                                                    !data.jam_out
                                                ) {

                                                    detailStatus.innerHTML = `

                                                        <span class="badge text-bg-warning">

                                                            <i class="bi bi-clock me-1"></i>

                                                            Belum Pulang

                                                        </span>

                                                    `;

                                                } else {

                                                    detailStatus.innerHTML = `

                                                        <span class="badge text-bg-success">

                                                            <i class="bi bi-check-circle me-1"></i>

                                                            Selesai

                                                        </span>

                                                    `;

                                                }



                                                /* =================================================
                                                    DURASI + EVALUASI JAM KERJA
                                                ================================================== */

                                                const durasi =
                                                    hitungDurasi(
                                                        data.tgl_presensi,
                                                        data.jam_in,
                                                        data.tgl_out,
                                                        data.jam_out
                                                    );


                                                const evaluasi =
                                                    durasi ?
                                                    evaluasiJamKerja(
                                                        data.shift,
                                                        durasi.totalMenit
                                                    ) :
                                                    evaluasiJamKerja(
                                                        data.shift,
                                                        null
                                                    );


                                                document
                                                    .getElementById(
                                                        'detailTargetJam'
                                                    )
                                                    .textContent =
                                                    evaluasi.target ?
                                                    evaluasi.target +
                                                    ' jam' :
                                                    '-';


                                                document
                                                    .getElementById(
                                                        'detailDurasiKerja'
                                                    )
                                                    .textContent =
                                                    durasi ?
                                                    durasi.text :
                                                    (
                                                        data.jam_in ?
                                                        'Belum pulang' :
                                                        '-'
                                                    );


                                                document
                                                    .getElementById(
                                                        'detailKeteranganJam'
                                                    )
                                                    .innerHTML =
                                                    evaluasi.html;



                                                /* =================================================
                                                    PETA MASUK
                                                ================================================== */

                                                tampilkanPeta(
                                                    'detailMapIn',
                                                    data.lokasi_in
                                                );



                                                /* =================================================
                                                    PETA PULANG
                                                ================================================== */

                                                tampilkanPeta(
                                                    'detailMapOut',
                                                    data.lokasi_out
                                                );



                                                /* =================================================
                                                    SHOW CONTENT
                                                ================================================== */

                                                document
                                                    .getElementById(
                                                        'detailLoading'
                                                    )
                                                    .style.display =
                                                    'none';


                                                document
                                                    .getElementById(
                                                        'detailContent'
                                                    )
                                                    .style.display =
                                                    'block';

                                            })


                                            .catch(function(error) {


                                                console.error(
                                                    'Detail presensi:',
                                                    error
                                                );


                                                document
                                                    .getElementById(
                                                        'detailLoading'
                                                    )
                                                    .style.display =
                                                    'none';


                                                document
                                                    .getElementById(
                                                        'detailError'
                                                    )
                                                    .style.display =
                                                    'block';


                                                document
                                                    .getElementById(
                                                        'detailErrorMessage'
                                                    )
                                                    .textContent =
                                                    'Data detail presensi gagal dimuat. ' +
                                                    error.message;

                                            });

                                    }

                                );

                            });

                    });
                </script>



                {{-- =========================================================
                    PAGINATION
                ========================================================== --}}

                @if ($karyawan->hasPages())

                <div class="d-flex justify-content-between align-items-center mt-3">

                    <div class="text-muted small">

                        Menampilkan

                        {{ $karyawan->firstItem() ?? 0 }}

                        -

                        {{ $karyawan->lastItem() ?? 0 }}

                        dari

                        {{ $karyawan->total() }}

                        data

                    </div>


                    <div>

                        {{ $karyawan->links() }}

                    </div>

                </div>

                @endif


            </div>

        </div>

    </div>

</div>

@endsection