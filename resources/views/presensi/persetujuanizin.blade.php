@extends('layouts.admin.AdminLTEMaster')

@section('content')

<div class="container-fluid">

    {{-- ==========================================
         HEADER
    =========================================== --}}

    <div class="row mb-3">

        <div class="col-12">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h3 class="mb-1">
                        Persetujuan Izin/Sakit
                    </h3>

                    <div class="text-muted">
                        Kelola pengajuan izin dan sakit karyawan
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ==========================================
         SUMMARY
    =========================================== --}}

    <div class="row">

        {{-- MENUNGGU --}}

        <div class="col-md-4">

            <div class="card">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="text-muted mb-1">
                                Menunggu Persetujuan
                            </div>

                            <h3 class="mb-0">
                                {{ $jumlahMenunggu }}
                            </h3>

                        </div>

                        <div>

                            <i class="bi bi-clock-history fs-1 text-warning"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- DISETUJUI --}}

        <div class="col-md-4">

            <div class="card">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="text-muted mb-1">
                                Disetujui
                            </div>

                            <h3 class="mb-0">
                                {{ $jumlahDisetujui }}
                            </h3>

                        </div>

                        <div>

                            <i class="bi bi-check-circle fs-1 text-success"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- DITOLAK --}}

        <div class="col-md-4">

            <div class="card">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="text-muted mb-1">
                                Ditolak
                            </div>

                            <h3 class="mb-0">
                                {{ $jumlahDitolak }}
                            </h3>

                        </div>

                        <div>

                            <i class="bi bi-x-circle fs-1 text-danger"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ==========================================
         FILTER
    =========================================== --}}

    <div class="card mt-3">

        <div class="card-body">

            <form
                method="GET"
                action="{{ route('presensi.persetujuanizin') }}">

                <div class="row align-items-end">


                    {{-- SEARCH --}}

                    <div class="col-md-5">

                        <label class="form-label">
                            Cari Karyawan
                        </label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Nama atau NIK..."
                            value="{{ request('search') }}">

                    </div>


                    {{-- STATUS --}}

                    <div class="col-md-4">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-select">

                            <option
                                value="menunggu"
                                {{ $status == 'menunggu' ? 'selected' : '' }}>
                                Menunggu Persetujuan
                            </option>

                            <option
                                value="disetujui"
                                {{ $status == 'disetujui' ? 'selected' : '' }}>
                                Disetujui
                            </option>

                            <option
                                value="ditolak"
                                {{ $status == 'ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>

                        </select>

                    </div>


                    {{-- BUTTON --}}

                    <div class="col-md-3">

                        <button
                            type="submit"
                            class="btn btn-primary">

                            <i class="bi bi-search"></i>

                            Tampilkan

                        </button>


                        <a
                            href="{{ route('presensi.persetujuanizin') }}"
                            class="btn btn-secondary">

                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- ==========================================
         TABLE
    =========================================== --}}

    <div class="card mt-3">

        <div class="card-header">

            <h3 class="card-title">

                Daftar Pengajuan

            </h3>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th width="50">
                                No.
                            </th>

                            <th>
                                Karyawan
                            </th>

                            <th>
                                Jabatan
                            </th>

                            <th>
                                Jenis Izin
                            </th>

                            <th>
                                Periode
                            </th>

                            <th>
                                Keterangan
                            </th>

                            <th width="130">
                                Status
                            </th>

                            <th width="180">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($dataizin as $d)

                        <tr>

                            {{-- NO --}}

                            <td>

                                {{ $dataizin->firstItem() + $loop->index }}

                            </td>


                            {{-- KARYAWAN --}}

                            <td>

                                <div class="fw-semibold">

                                    {{ $d->nama_lengkap }}

                                </div>

                                <small class="text-muted">

                                    NIK: {{ $d->nik }}

                                </small>

                            </td>


                            {{-- JABATAN --}}

                            <td>

                                {{ $d->jabatan }}

                            </td>


                            {{-- JENIS --}}

                            <td>

                                @php

                                $jenisIzin = [

                                'cuti_penting' =>
                                'Cuti Alasan Penting',

                                'lupa_absen_masuk' =>
                                'Lupa Absen Masuk',

                                'lupa_absen_pulang' =>
                                'Lupa Absen Pulang',

                                'pulang_lebih_awal' =>
                                'Pulang Lebih Awal',

                                'sakit' =>
                                'Sakit',

                                'tukar_jadwal' =>
                                'Tukar Jadwal',

                                'backup_jaga' =>
                                'Backup Jaga',

                                'alasan_sudah_disetujui_suki' =>
                                'Alasan Sudah Disetujui SUKI',

                                ];

                                @endphp

                                {{ $jenisIzin[$d->status] ?? $d->status }}

                            </td>


                            {{-- PERIODE --}}

                            <td>

                                @if(
                                $d->tgl_selesai &&
                                $d->tgl_izin != $d->tgl_selesai
                                )

                                <div>
                                    {{ date('d/m/Y', strtotime($d->tgl_izin)) }}
                                </div>

                                <div class="text-muted">

                                    s/d

                                    {{ date('d/m/Y', strtotime($d->tgl_selesai)) }}

                                </div>

                                @else

                                {{ date('d/m/Y', strtotime($d->tgl_izin)) }}

                                @endif

                            </td>


                            {{-- KETERANGAN --}}

                            <td>

                                <div style="max-width:220px;">

                                    {{ $d->keterangan }}

                                </div>

                            </td>


                            {{-- STATUS --}}

                            <td>

                                @if($d->status_approved == 0)

                                <span class="badge text-bg-warning">

                                    Menunggu

                                </span>

                                @elseif($d->status_approved == 1)

                                <span class="badge text-bg-success">

                                    Disetujui

                                </span>

                                @elseif($d->status_approved == 2)

                                <span class="badge text-bg-danger">

                                    Ditolak

                                </span>

                                @endif

                            </td>


                            {{-- AKSI --}}

                            <td>

                                @if($d->status_approved == 0)

                                <div class="d-flex gap-1">

                                    {{-- SETUJUI --}}

                                    <form
                                        method="POST"
                                        action="{{ route('presensi.setujuiizin', $d->id) }}"
                                        class="form-setujui">

                                        @csrf

                                        @method('PUT')

                                        <button
                                            type="submit"
                                            class="btn btn-success btn-sm">

                                            <i class="bi bi-check-lg"></i>

                                            Setujui

                                        </button>

                                    </form>


                                    {{-- TOLAK --}}

                                    <form
                                        method="POST"
                                        action="{{ route('presensi.tolakizin', $d->id) }}"
                                        class="form-tolak">

                                        @csrf

                                        @method('PUT')

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm">

                                            <i class="bi bi-x-lg"></i>

                                            Tolak

                                        </button>

                                    </form>

                                </div>

                                @elseif($d->status_approved == 1)

                                <span class="text-success">

                                    <i class="bi bi-check-circle"></i>

                                    Selesai

                                </span>

                                @elseif($d->status_approved == 2)

                                <span class="text-danger">

                                    <i class="bi bi-x-circle"></i>

                                    Ditolak

                                </span>

                                @endif

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td
                                colspan="8"
                                class="text-center py-5">

                                <div class="text-muted">

                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>

                                    Tidak ada pengajuan izin/sakit.

                                </div>

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- PAGINATION --}}

        @if($dataizin->hasPages())

        <div class="card-footer">

            {{ $dataizin->links() }}

        </div>

        @endif

    </div>

</div>

@endsection


@push('myscript')

<script>
    document.addEventListener(
        "DOMContentLoaded",
        function() {


            // ==========================================
            // SETUJUI
            // ==========================================

            document.querySelectorAll('.form-setujui')
                .forEach(function(form) {

                    form.addEventListener(
                        'submit',
                        function(e) {

                            e.preventDefault();


                            Swal.fire({

                                title: 'Setujui Pengajuan?',

                                text: 'Pengajuan ini akan disetujui.',

                                icon: 'question',

                                showCancelButton: true,

                                confirmButtonText: 'Ya, Setujui',

                                cancelButtonText: 'Batal',

                                confirmButtonColor: '#198754',

                                cancelButtonColor: '#6c757d'

                            }).then(function(result) {

                                if (result.isConfirmed) {

                                    form.submit();

                                }

                            });

                        }
                    );

                });


            // ==========================================
            // TOLAK
            // ==========================================

            document.querySelectorAll('.form-tolak')
                .forEach(function(form) {

                    form.addEventListener(
                        'submit',
                        function(e) {

                            e.preventDefault();


                            Swal.fire({

                                title: 'Tolak Pengajuan?',

                                text: 'Pengajuan ini akan ditolak.',

                                icon: 'warning',

                                showCancelButton: true,

                                confirmButtonText: 'Ya, Tolak',

                                cancelButtonText: 'Batal',

                                confirmButtonColor: '#dc3545',

                                cancelButtonColor: '#6c757d'

                            }).then(function(result) {

                                if (result.isConfirmed) {

                                    form.submit();

                                }

                            });

                        }
                    );

                });

        }

    );
</script>


{{-- ==========================================
     SUCCESS
=========================================== --}}

@if(Session::has('success'))

<script>
    document.addEventListener(
        "DOMContentLoaded",
        function() {

            Swal.fire({

                icon: 'success',

                title: 'Berhasil',

                text: @json(Session::get('success')),

                confirmButtonColor: '#1554b8',

                timer: 2500,

                timerProgressBar: true

            });

        }
    );
</script>

@endif


{{-- ==========================================
     ERROR
=========================================== --}}

@if(Session::has('error'))

<script>
    document.addEventListener(
        "DOMContentLoaded",
        function() {

            Swal.fire({

                icon: 'error',

                title: 'Tidak Berhasil',

                text: @json(Session::get('error')),

                confirmButtonColor: '#1554b8'

            });

        }
    );
</script>

@endif

@endpush