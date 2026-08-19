@extends('layouts.presensi')

@section('content')

{{-- ==========================================
     HEADER
=========================================== --}}
<div class="izin-page-header">

    <div class="header-icon">
        <ion-icon name="document-text-outline"></ion-icon>
    </div>

    <div class="header-text">
        <h2>Daftar Pengajuan</h2>
        <p>Lihat status izin/sakit Anda</p>
    </div>

</div>


{{-- ==========================================
     DAFTAR PENGAJUAN
=========================================== --}}
<div class="izin-list">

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


    {{-- ==========================================
         LOOP DATA PENGAJUAN
    =========================================== --}}

    @forelse($dataizin as $d)

    <div
        class="izin-card-modern"
        id="izin-{{ $d->id }}">

        {{-- ==================================
             BAGIAN ATAS CARD
        =================================== --}}
        <div class="izin-head">

            <div class="izin-left">

                {{-- ICON --}}
                <div class="izin-logo">

                    @if($d->status == 'sakit')

                    <ion-icon
                        name="medkit-outline">
                    </ion-icon>

                    @else

                    <ion-icon
                        name="document-text-outline">
                    </ion-icon>

                    @endif

                </div>


                {{-- JENIS DAN TANGGAL --}}
                <div class="izin-info">

                    <h4>

                        {{ $jenisIzin[$d->status]
                                ?? ucwords(str_replace('_', ' ', $d->status)) }}

                    </h4>


                    {{-- ==================================
                         RENTANG TANGGAL
                    =================================== --}}
                    <small>

                        <ion-icon
                            name="calendar-outline">
                        </ion-icon>


                        {{-- Jika memiliki Tgl Selesai
                             dan berbeda dengan Tgl Mulai --}}
                        @if(
                        $d->tgl_selesai &&
                        $d->tgl_izin != $d->tgl_selesai
                        )

                        {{ date(
                                    'd F Y',
                                    strtotime($d->tgl_izin)
                                ) }}

                        &nbsp;–&nbsp;

                        {{ date(
                                    'd F Y',
                                    strtotime($d->tgl_selesai)
                                ) }}


                        {{-- Jika Tgl Mulai dan Tgl Selesai sama
                             atau data lama belum memiliki Tgl Selesai --}}
                        @else

                        {{ date(
                                    'd F Y',
                                    strtotime($d->tgl_izin)
                                ) }}

                        @endif

                    </small>

                </div>

            </div>


            {{-- ==================================
                 STATUS PENGAJUAN
            =================================== --}}
            <div class="izin-status">

                {{-- MENUNGGU --}}
                @if($d->status_approved == 0)

                <span class="status waiting">

                    <ion-icon
                        name="time-outline">
                    </ion-icon>

                    Menunggu Persetujuan

                </span>


                {{-- DISETUJUI --}}
                @elseif($d->status_approved == 1)

                <span class="status approved">

                    <ion-icon
                        name="checkmark-circle-outline">
                    </ion-icon>

                    Disetujui

                </span>


                {{-- DITOLAK --}}
                @elseif($d->status_approved == 2)

                <span class="status rejected">

                    <ion-icon
                        name="close-circle-outline">
                    </ion-icon>

                    Ditolak

                </span>

                @endif

            </div>

        </div>


        {{-- ==================================
             GARIS PEMISAH
        =================================== --}}
        <div class="izin-divider"></div>


        {{-- ==================================
             KETERANGAN
        =================================== --}}
        <div class="izin-body">

            {{ $d->keterangan }}

        </div>


        {{-- ==================================
             TOMBOL EDIT / PERBAIKI
        =================================== --}}

        @if(
        $d->status_approved == 0 ||
        $d->status_approved == 2
        )

        <div class="izin-action">

            <a
                href="{{ route('presensi.editizin', $d->id) }}"
                class="btn-edit-izin">

                @if($d->status_approved == 2)

                <ion-icon
                    name="refresh-outline">
                </ion-icon>

                Perbaiki Pengajuan

                @else

                <ion-icon
                    name="create-outline">
                </ion-icon>

                Edit Pengajuan

                @endif

            </a>

        </div>

        @endif


        {{-- ==================================
             INFORMASI JIKA SUDAH DISETUJUI
        =================================== --}}

        @if($d->status_approved == 1)

        <div class="izin-approved-info">

            <ion-icon
                name="lock-closed-outline">
            </ion-icon>

            Pengajuan telah disetujui dan
            tidak dapat diubah.

        </div>

        @endif

    </div>


    @empty


    {{-- ==================================
         EMPTY STATE
    =================================== --}}

    <div class="empty-state">

        <div class="empty-icon">

            <ion-icon
                name="document-outline">
            </ion-icon>

        </div>

        <h3>
            Belum ada pengajuan
        </h3>

        <p>

            Belum ada pengajuan izin atau sakit.

            <br>

            Tekan tombol + untuk membuat
            pengajuan baru.

        </p>

    </div>


    @endforelse

</div>


{{-- ==========================================
     FLOATING BUTTON
=========================================== --}}

<a
    href="{{ url('/presensi/buatizin') }}"
    class="fab-modern"
    aria-label="Tambah pengajuan izin">

    <ion-icon
        name="add-outline">
    </ion-icon>

</a>


@endsection


{{-- ==========================================
     JAVASCRIPT
=========================================== --}}
@push('myscript')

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

                confirmButtonText: 'OK',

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

                confirmButtonText: 'OK',

                confirmButtonColor: '#1554b8'

            });

        }
    );
</script>

@endif

@endpush