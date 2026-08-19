@extends('layouts.presensi')
@section('content')
<!-- App Capsule -->
<div id="appCapsule">
    <div class="header-user" style="
    position:relative;
    width:100%;
    min-height:145px;
    padding:20px 20px 65px;
    box-sizing:border-box;
    display:flex;
    align-items:center;
    overflow:hidden;

    background:
        radial-gradient(
            circle at 92% 8%,
            rgba(255,255,255,0.13),
            transparent 30%
        ),
        radial-gradient(
            circle at 10% 100%,
            rgba(255,213,74,0.08),
            transparent 28%
        ),
        linear-gradient(
            135deg,
            #0B3D91 0%,
            #0F4AA3 48%,
            #1558B8 100%
        );

    border-radius:0 0 28px 28px;

    box-shadow:
        0 8px 20px rgba(15,74,163,0.16);
">

        <!-- DEKORASI HALUS -->
        <div style="
        position:absolute;
        width:170px;
        height:170px;
        right:-80px;
        top:-105px;
        border-radius:50%;
        background:rgba(255,255,255,0.055);
        pointer-events:none;
    "></div>

        <div style="
        position:absolute;
        width:110px;
        height:110px;
        left:-65px;
        bottom:-75px;
        border-radius:50%;
        background:rgba(255,255,255,0.035);
        pointer-events:none;
    "></div>


        <!-- =====================================================
         FOTO PROFIL
         JANGAN UBAH BLOK INI
    ====================================================== -->

        <div class="user-avatar" style="
        position:relative;
        z-index:3;
        flex-shrink:0;
    ">

            @if(!empty(Auth::guard('karyawan')->user()->foto))
            @php
            $path = Storage::url('uploads/karyawan/'.Auth::guard('karyawan')->user()->foto);
            @endphp

            <img src="{{ url($path) }}"
                class="avatar-img"
                alt="">

            @else

            <img src="{{ asset('assets/img/sample/avatar/avatar1.jpg') }}"
                class="avatar-img"
                alt="">

            @endif

        </div>


        <!-- =====================================================
         INFORMASI USER
    ====================================================== -->

        <div class="user-info" style="
        margin-left:13px;
        min-width:0;
        flex:1;

        position:relative;
        z-index:3;

        display:flex;
        flex-direction:column;
        justify-content:center;

        padding:0;
    ">

            <!-- NAMA -->
            <h2 class="username" style="
            margin:0;
            padding:0;

            color:#FFFFFF;

            font-size:19px;
            font-weight:800;

            line-height:1.15;
            letter-spacing:-0.4px;

            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;

            max-width:100%;

            text-shadow:
                0 2px 4px rgba(0,0,0,0.18);
        ">
                {{ Auth::guard('karyawan')->user()->nama_lengkap }}
            </h2>


            <!-- JABATAN + STATUS -->
            <div class="position" style="
            display:flex;
            align-items:center;

            gap:5px;

            margin-top:6px;
            padding:0;

            color:#FFD54A;

            font-size:13px;
            font-weight:600;

            line-height:1.2;

            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;

            max-width:100%;
        ">

                <ion-icon
                    name="briefcase-outline"
                    style="
                    font-size:11px;
                    color:#FFD54A;
                    flex-shrink:0;
                ">
                </ion-icon>

                <span style="
                color:#FFD54A;
                overflow:hidden;
                white-space:nowrap;
                text-overflow:ellipsis;
            ">
                    {{ Auth::guard('karyawan')->user()->jabatan }} - {{ Auth::guard('karyawan')->user()->nik }}
                </span>

            </div>

        </div>

    </div>


    <!-- =========================================================
     CSS TAMBAHAN
     Tempelkan jika CSS avatar Anda belum mengatur ukuran foto.
     Jika avatar sudah tampil benar, bagian ini boleh diabaikan.
========================================================= -->

    <style>
        .header-user .user-avatar {
            width: 58px;
            height: 58px;
        }

        .header-user .avatar-img {
            width: 58px;
            height: 58px;

            display: block;

            object-fit: cover;

            border-radius: 50%;

            border: 2px solid rgba(255, 255, 255, 0.92);

            box-shadow:
                0 4px 12px rgba(0, 0, 0, 0.22);
        }

        @media (max-width:360px) {

            .header-user {
                padding-left: 16px !important;
                padding-right: 16px !important;
            }

            .header-user .user-avatar,
            .header-user .avatar-img {
                width: 54px;
                height: 54px;
            }

            .header-user .username {
                font-size: 17px !important;
            }
        }
    </style>

    <div class="section mt-2" id="presence-section">

        {{-- =====================================================
            CARD UTAMA PRESENSI
        ====================================================== --}}

        <div class="row" style="margin-top:-50px;">

            <div class="col-12">

                {{-- =====================================================
             KOTAK PUTIH LUAR
        ====================================================== --}}

                <div class="card shadow-sm"
                    style="
                background:#ffffff;
                border-radius:20px;
                overflow:hidden;
                margin-bottom:12px;
                border:1px solid #e2e8f0;
                box-shadow:0 6px 20px rgba(0,0,0,0.08);
            ">

                    <div class="card-body"
                        style="
                    padding:12px 14px;
                ">


                        {{-- =================================================
                     BARIS 1 : ABSEN MASUK
                ================================================== --}}

                        <div style="
                    background:linear-gradient(145deg,#1d4fa3,#173f8f);
                    color:#ffffff;
                    border-radius:16px;
                    padding:12px;
                    margin-bottom:8px;
                    box-shadow:0 5px 14px rgba(23,63,143,0.20);
                    position:relative;
                    overflow:hidden;
                ">

                            {{-- EFEK CAHAYA --}}

                            <div style="
                        position:absolute;
                        width:100px;
                        height:100px;
                        border-radius:50%;
                        background:rgba(255,255,255,0.05);
                        top:-55px;
                        right:-40px;
                    "></div>


                            {{-- HEADER MASUK --}}

                            <div style="
                        display:flex;
                        align-items:center;
                        gap:8px;
                        position:relative;
                        z-index:1;
                    ">

                                {{-- IKON --}}

                                <div style="
                            width:32px;
                            height:32px;
                            min-width:32px;
                            border-radius:50%;
                            background:rgba(255,255,255,0.18);
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            box-shadow:
                                inset 0 0 0 1px rgba(255,255,255,0.10),
                                0 2px 5px rgba(0,0,0,0.10);
                        ">

                                    <ion-icon
                                        name="log-in-outline"
                                        style="
                                    font-size:19px;
                                    width:19px;
                                    height:19px;
                                    color:#ffffff;
                                ">
                                    </ion-icon>

                                </div>


                                <div>

                                    <div style="
                                font-size:16px;
                                font-weight:700;
                                line-height:1.1;
                                color:#ffffff;
                            ">

                                        Absen Masuk

                                    </div>


                                    {{-- TANGGAL MASUK --}}

                                    <div style="
                                margin-top:3px;
                                font-size:11px;
                                font-weight:500;
                                color:rgba(255,255,255,0.80);
                            ">

                                        @if($presensihariini != null)

                                        {{ \Carbon\Carbon::parse(
                                    $presensihariini->tgl_presensi
                                )->translatedFormat('d F Y') }}

                                        @else

                                        -

                                        @endif

                                    </div>

                                </div>

                            </div>



                            {{-- FOTO + JAM MASUK --}}

                            <div style="
                        display:flex;
                        align-items:center;
                        justify-content:space-between;
                        gap:12px;
                        margin-top:10px;
                        position:relative;
                        z-index:1;
                    ">


                                {{-- FOTO MASUK --}}

                                <div style="
                            width:62px;
                            height:62px;
                            flex-shrink:0;
                            border-radius:12px;
                            overflow:hidden;
                            background:rgba(255,255,255,0.12);
                            border:1px solid rgba(255,255,255,0.30);
                            box-shadow:0 3px 8px rgba(0,0,0,0.14);
                        ">

                                    @if(
                                    $presensihariini != null &&
                                    $presensihariini->jam_in != null &&
                                    $presensihariini->foto_in
                                    )

                                    @php

                                    $pathMasuk = Storage::url(
                                    'uploads/absensi/' .
                                    $presensihariini->foto_in
                                    );

                                    @endphp

                                    <img
                                        src="{{ $pathMasuk }}"
                                        alt="Foto Masuk"
                                        style="
                                    width:100%;
                                    height:100%;
                                    object-fit:cover;
                                ">

                                    @else

                                    <div style="
                                width:100%;
                                height:100%;
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                color:#ffffff;
                            ">

                                        <ion-icon
                                            name="camera-outline"
                                            style="
                                        font-size:24px;
                                    ">
                                        </ion-icon>

                                    </div>

                                    @endif

                                </div>



                                {{-- JAM MASUK --}}

                                <div style="
                            flex:1;
                            text-align:right;
                        ">

                                    <div style="
                                font-size:11px;
                                font-weight:500;
                                color:rgba(255,255,255,0.70);
                                margin-bottom:3px;
                            ">

                                        Jam Masuk

                                    </div>

                                    <div style="
                                font-size:22px;
                                font-weight:800;
                                line-height:1.1;
                                color:#ffffff;
                                letter-spacing:-0.3px;
                            ">

                                        {{ $presensihariini != null &&
                                   $presensihariini->jam_in != null
                                    ? $presensihariini->jam_in
                                    : '-' }}

                                    </div>

                                </div>

                            </div>

                        </div>



                        {{-- =================================================
                     BARIS 2 : ABSEN PULANG
                ================================================== --}}

                        <div style="
                    background:linear-gradient(145deg,#ffc107,#F4B400);
                    color:#ffffff;
                    border-radius:16px;
                    padding:12px;
                    box-shadow:0 5px 14px rgba(244,180,0,0.20);
                    position:relative;
                    overflow:hidden;
                ">

                            {{-- EFEK CAHAYA --}}

                            <div style="
                        position:absolute;
                        width:100px;
                        height:100px;
                        border-radius:50%;
                        background:rgba(255,255,255,0.07);
                        top:-55px;
                        right:-40px;
                    "></div>


                            {{-- HEADER PULANG --}}

                            <div style="
                        display:flex;
                        align-items:center;
                        gap:8px;
                        position:relative;
                        z-index:1;
                    ">

                                {{-- IKON --}}

                                <div style="
                            width:32px;
                            height:32px;
                            min-width:32px;
                            border-radius:50%;
                            background:rgba(255,255,255,0.18);
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            box-shadow:
                                inset 0 0 0 1px rgba(255,255,255,0.10),
                                0 2px 5px rgba(0,0,0,0.10);
                        ">

                                    <ion-icon
                                        name="log-out-outline"
                                        style="
                                    font-size:19px;
                                    width:19px;
                                    height:19px;
                                    color:#ffffff;
                                ">
                                    </ion-icon>

                                </div>


                                <div>

                                    <div style="
                                font-size:16px;
                                font-weight:700;
                                line-height:1.1;
                                color:#ffffff;
                            ">

                                        Absen Pulang

                                    </div>


                                    {{-- TANGGAL PULANG --}}

                                    <div style="
                                margin-top:3px;
                                font-size:11px;
                                font-weight:500;
                                color:rgba(255,255,255,0.82);
                            ">

                                        @if(
                                        $presensihariini != null &&
                                        $presensihariini->jam_out != null &&
                                        isset($tanggalPulang)
                                        )

                                        {{ \Carbon\Carbon::parse(
                                    $tanggalPulang
                                )->translatedFormat('d F Y') }}

                                        @else

                                        -

                                        @endif

                                    </div>

                                </div>

                            </div>



                            {{-- FOTO + JAM PULANG --}}

                            <div style="
                        display:flex;
                        align-items:center;
                        justify-content:space-between;
                        gap:12px;
                        margin-top:10px;
                        position:relative;
                        z-index:1;
                    ">


                                {{-- FOTO PULANG --}}

                                <div style="
                            width:62px;
                            height:62px;
                            flex-shrink:0;
                            border-radius:12px;
                            overflow:hidden;
                            background:rgba(255,255,255,0.14);
                            border:1px solid rgba(255,255,255,0.30);
                            box-shadow:0 3px 8px rgba(0,0,0,0.14);
                        ">

                                    @if(
                                    $presensihariini != null &&
                                    $presensihariini->jam_out != null &&
                                    $presensihariini->foto_out
                                    )

                                    @php

                                    $pathPulang = Storage::url(
                                    'uploads/absensi/' .
                                    $presensihariini->foto_out
                                    );

                                    @endphp

                                    <img
                                        src="{{ $pathPulang }}"
                                        alt="Foto Pulang"
                                        style="
                                    width:100%;
                                    height:100%;
                                    object-fit:cover;
                                ">

                                    @else

                                    <div style="
                                width:100%;
                                height:100%;
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                color:#ffffff;
                            ">

                                        <ion-icon
                                            name="camera-outline"
                                            style="
                                        font-size:24px;
                                    ">
                                        </ion-icon>

                                    </div>

                                    @endif

                                </div>



                                {{-- JAM PULANG --}}

                                <div style="
                            flex:1;
                            text-align:right;
                        ">

                                    <div style="
                                font-size:11px;
                                font-weight:500;
                                color:rgba(255,255,255,0.74);
                                margin-bottom:3px;
                            ">

                                        Jam Pulang

                                    </div>

                                    <div style="
                                font-size:22px;
                                font-weight:800;
                                line-height:1.1;
                                color:#ffffff;
                                letter-spacing:-0.3px;
                            ">

                                        {{ $presensihariini != null &&
                                   $presensihariini->jam_out != null
                                    ? $presensihariini->jam_out
                                    : '-' }}

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div id="rekappresensi" class="mt-3">
            <div class="rekap-header">
                <div>
                    <h5>Rekap Presensi</h5>
                    <p>{{ $namabulan[$bulanini] }} {{ $tahunini }}</p>
                </div>
                <div class="rekap-badge">
                    <ion-icon name="calendar-clear-outline"></ion-icon>
                </div>
            </div>
            <div class="row">
                <!-- Hadir -->
                <div class="col-3">
                    <div class="rekap-card hadir">
                        <div class="rekap-icon">
                            <ion-icon name="checkmark-circle"></ion-icon>
                        </div>

                        <div class="rekap-angka">
                            {{ $rekappresensi->jmlhadir }}
                        </div>

                        <div class="rekap-text">
                            Hadir
                        </div>
                    </div>
                </div>

                <!-- Izin -->
                <div class="col-3">
                    <div class="rekap-card izin">
                        <div class="rekap-icon">
                            <ion-icon name="document-text"></ion-icon>
                        </div>

                        <div class="rekap-angka">
                            {{ $rekapizin->jmlizin ?? 0}}
                        </div>

                        <div class="rekap-text">
                            Izin
                        </div>
                    </div>
                </div>

                <!-- Sakit -->
                <div class="col-3">
                    <div class="rekap-card sakit">
                        <div class="rekap-icon">
                            <ion-icon name="medkit"></ion-icon>
                        </div>

                        <div class="rekap-angka">
                            {{ $rekapizin->jmlsakit ?? 0}}
                        </div>

                        <div class="rekap-text">
                            Sakit
                        </div>
                    </div>
                </div>

                <!-- Telat -->
                <div class="col-3">
                    <div class="rekap-card telat">
                        <div class="rekap-icon">
                            <ion-icon name="alarm"></ion-icon>
                        </div>

                        <div class="rekap-angka">
                            {{ $rekappresensi->jmlterlambat ?: 0 }}
                        </div>

                        <div class="rekap-text">
                            Telat
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="presencetab mt-2">
            <div class="tab-pane fade show active" id="pilled" role="tabpanel">
                <ul class="nav nav-tabs style1" role="tablist">
                    <li class="nav-item">
                        <a
                            class="nav-link active"
                            data-toggle="tab"
                            href="#home"
                            role="tab">
                            Riwayat Absensi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a
                            class="nav-link"
                            data-toggle="tab"
                            href="#profile"
                            role="tab">
                            Absen Masuk Terawal
                        </a>
                    </li>
                </ul>
            </div>
            <div class="tab-content mt-2" style="margin-bottom: 100px">
                <div class="tab-pane fade show active" id="home" role="tabpanel">

                    @foreach($historibulanini as $d)

                    @php

                    /*
                    |--------------------------------------------------------------------------
                    | SHIFT
                    |--------------------------------------------------------------------------
                    */

                    $shift = (int) ($d->shift ?? 12);

                    if ($shift == 24) {

                    $targetMenit = 24 * 60;

                    } elseif ($shift == 9) {

                    $targetMenit = 9 * 60;

                    } else {

                    $targetMenit = 12 * 60;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | HITUNG TOTAL JAM KERJA
                    |--------------------------------------------------------------------------
                    */

                    $totalMenit = 0;

                    if ($d->jam_in && $d->jam_out) {

                    $jamMasuk = \Carbon\Carbon::createFromFormat(
                    'Y-m-d H:i:s',
                    $d->tgl_presensi . ' ' . $d->jam_in
                    );

                    $jamPulang = \Carbon\Carbon::createFromFormat(
                    'Y-m-d H:i:s',
                    ($d->tgl_out ?? $d->tgl_presensi) . ' ' . $d->jam_out
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | SHIFT 24 JAM
                    |--------------------------------------------------------------------------
                    |
                    | Jika jam pulang lebih kecil dari jam masuk,
                    | berarti pulang pada hari berikutnya.
                    |
                    */

                    if ($jamPulang->lessThan($jamMasuk)) {
                    $jamPulang->addDay();
                    }


                    $totalMenit = $jamMasuk->diffInMinutes($jamPulang);
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | KONVERSI JAM DAN MENIT
                    |--------------------------------------------------------------------------
                    */

                    $jamKerja = intdiv($totalMenit, 60);

                    $menitKerja = $totalMenit % 60;


                    /*
                    |--------------------------------------------------------------------------
                    | STATUS JAM KERJA
                    |--------------------------------------------------------------------------
                    */

                    $statusJam = $totalMenit >= $targetMenit;


                    /*
                    |--------------------------------------------------------------------------
                    | KEKURANGAN JAM
                    |--------------------------------------------------------------------------
                    */

                    $kurangMenit = max(
                    $targetMenit - $totalMenit,
                    0
                    );

                    $kurangJam = intdiv(
                    $kurangMenit,
                    60
                    );

                    $kurangMenitSisa = $kurangMenit % 60;

                    @endphp


                    {{-- ==========================================
             CARD RIWAYAT
        =========================================== --}}

                    <div class="history-card {{ $d->tgl_presensi == date('Y-m-d') ? 'today-card' : '' }}">


                        {{-- TANGGAL --}}

                        <div class="history-date">

                            <ion-icon name="calendar-outline"></ion-icon>

                            {{ date("d F Y", strtotime($d->tgl_presensi)) }}

                            @if($d->tgl_presensi == date('Y-m-d'))

                            <span class="today-badge">
                                Hari Ini
                            </span>

                            @endif

                        </div>


                        {{-- SHIFT --}}

                        <div style="
                display:flex;
                justify-content:flex-start;
                margin-top:5px;
                margin-bottom:8px;
            ">

                            @if($shift == 24)

                            <span style="
        background:#e8f0ff;
        color:#1d4ed8;
        padding:4px 9px;
        border-radius:8px;
        font-size:11px;
        font-weight:600;
    ">
                                Shift 24 Jam
                            </span>

                            @elseif($shift == 9)

                            <span style="
        background:#fff7d6;
        color:#946200;
        padding:4px 9px;
        border-radius:8px;
        font-size:11px;
        font-weight:600;
    ">
                                Shift 9 Jam
                            </span>

                            @else

                            <span style="
        background:#f1f5f9;
        color:#475569;
        padding:4px 9px;
        border-radius:8px;
        font-size:11px;
        font-weight:600;
    ">
                                Shift 12 Jam
                            </span>

                            @endif
                        </div>


                        {{-- MASUK & PULANG --}}

                        <div class="history-line">

                            {{-- MASUK --}}

                            <div class="history-left">

                                <div class="icon-masuk">

                                    <ion-icon
                                        name="log-in-outline">
                                    </ion-icon>

                                </div>

                                <div>

                                    <small>Masuk</small>

                                    <h6>
                                        {{ $d->jam_in ?? '-' }}
                                    </h6>

                                </div>

                            </div>


                            {{-- PULANG --}}

                            <div class="history-right">

                                <div class="icon-pulang">

                                    <ion-icon name="log-out-outline"></ion-icon>

                                </div>

                                <div>

                                    <small>Pulang</small>

                                    <h6>
                                        {{ $d->jam_out ?? 'Belum Absen' }}
                                    </h6>

                                </div>

                            </div>

                        </div>


                        {{-- RINGKASAN JAM KERJA --}}

                        @if($d->jam_out)

                        <div class="history-divider"></div>

                        <div class="work-summary">

                            {{-- TOTAL JAM --}}

                            <div class="work-time">

                                <ion-icon name="time-outline"></ion-icon>

                                <span>
                                    Total Jam Kerja
                                </span>

                                <strong>
                                    {{ $jamKerja }} Jam {{ $menitKerja }} Menit
                                </strong>

                            </div>


                            {{-- STATUS --}}

                            @if($statusJam)

                            <div class="work-status success">

                                <ion-icon name="checkmark-circle"></ion-icon>

                                Memenuhi Jam Kerja

                            </div>

                            @else

                            <div class="work-status danger">

                                <ion-icon name="warning"></ion-icon>

                                Pulang Lebih Awal

                                <small>

                                    Kurang
                                    {{ $kurangJam }} Jam
                                    {{ $kurangMenitSisa }} Menit

                                </small>

                            </div>

                            @endif

                        </div>

                        @endif

                    </div>

                    @endforeach


                </div>

                <div class="tab-pane fade" id="profile" role="tabpanel">

                    <div class="leaderboard-list">

                        @foreach ($leaderboard as $index => $d)

                        @php
                        $badge = $d->jam_in < '07:00:00' ? 'badge-success' : 'badge-danger' ;
                            @endphp

                            <div class="leaderboard-item">

                            <div class="leaderboard-rank">

                                @if($index==0)
                                🥇
                                @elseif($index==1)
                                🥈
                                @elseif($index==2)
                                🥉
                                @else
                                #{{ $index+1 }}
                                @endif

                            </div>

                            <div class="leaderboard-avatar">
                                <img src="{{ asset('assets/img/sample/avatar/avatar1.jpg') }}">
                            </div>

                            <div class="leaderboard-info">
                                <div class="leaderboard-name">
                                    {{ $d->nama_lengkap }}
                                </div>

                                <div class="leaderboard-position">
                                    {{ $d->jabatan }}
                                </div>
                            </div>

                            <div class="leaderboard-time">

                                <span class="leaderboard-badge {{ $badge }}">

                                    <ion-icon name="time-outline"></ion-icon>

                                    {{ date('H:i', strtotime($d->jam_in)) }}

                                </span>

                            </div>

                    </div>

                    @endforeach

                </div>

            </div>
        </div>
    </div>
</div>
</div>
<!-- * App Capsule -->
@endsection