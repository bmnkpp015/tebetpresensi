@if($histori->count() == 0)

<div class="empty-history">

    <ion-icon name="calendar-outline"></ion-icon>

    <h5>Tidak Ada Riwayat Presensi</h5>

    <p>Tidak ditemukan data pada bulan yang dipilih.</p>

</div>

@else

@foreach($histori as $d)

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
| VARIABEL JAM KERJA
|--------------------------------------------------------------------------
*/

$jamKerja = 0;
$menitKerja = 0;
$statusJam = false;
$kurangJam = 0;
$kurangMenit = 0;


/*
|--------------------------------------------------------------------------
| HITUNG JAM KERJA
|--------------------------------------------------------------------------
*/

if ($d->jam_in && $d->jam_out && $d->tgl_out) {

/*
|--------------------------------------------------------------------------
| DATETIME MASUK
|--------------------------------------------------------------------------
*/

$jamMasuk = \Carbon\Carbon::createFromFormat(
'Y-m-d H:i:s',
$d->tgl_presensi . ' ' . $d->jam_in
);


/*
|--------------------------------------------------------------------------
| DATETIME PULANG
|--------------------------------------------------------------------------
*/

$jamPulang = \Carbon\Carbon::createFromFormat(
'Y-m-d H:i:s',
$d->tgl_out . ' ' . $d->jam_out
);


/*
|--------------------------------------------------------------------------
| TOTAL MENIT
|--------------------------------------------------------------------------
*/

$totalMenit = $jamMasuk->diffInMinutes($jamPulang);


/*
|--------------------------------------------------------------------------
| CEGAH NILAI NEGATIF
|--------------------------------------------------------------------------
*/

if ($totalMenit < 0) {

    $totalMenit=0;

    }


    /*
    |--------------------------------------------------------------------------
    | KONVERSI JAM + MENIT
    |--------------------------------------------------------------------------
    */

    $jamKerja=intdiv($totalMenit, 60);

    $menitKerja=$totalMenit % 60;


    /*
    |--------------------------------------------------------------------------
    | CEK TARGET SHIFT
    |--------------------------------------------------------------------------
    */

    if ($totalMenit>= $targetMenit) {

    $statusJam = true;

    $kurangJam = 0;

    $kurangMenit = 0;

    } else {

    $statusJam = false;


    /*
    |--------------------------------------------------------------------------
    | HITUNG KEKURANGAN
    |--------------------------------------------------------------------------
    */

    $kurangTotal = $targetMenit - $totalMenit;

    $kurangJam = intdiv($kurangTotal, 60);

    $kurangMenit = $kurangTotal % 60;

    }

    }

    @endphp


    {{-- =========================================================
             KARTU RIWAYAT
        ========================================================= --}}

    <div style="
            background:#ffffff;
            border-radius:18px;
            padding:15px;
            margin-bottom:14px;
            box-shadow:0 3px 12px rgba(15,23,42,0.06);
            border:1px solid #eef2f7;
        ">


        {{-- =================================================
                 HEADER TANGGAL
            ================================================== --}}

        <div style="
                display:flex;
                align-items:center;
                justify-content:space-between;
                margin-bottom:11px;
            ">

            <div style="
                    display:flex;
                    align-items:center;
                    gap:6px;
                ">

                <ion-icon
                    name="calendar-outline"
                    style="
                            font-size:16px;
                            color:#64748b;
                        ">
                </ion-icon>

                <span style="
                        font-size:14px;
                        font-weight:700;
                        color:#1e293b;
                    ">

                    {{ \Carbon\Carbon::parse($d->tgl_presensi)->translatedFormat('d F Y') }}

                </span>

            </div>


            {{-- HARI INI --}}

            @if($d->tgl_presensi == date('Y-m-d'))

            <span style="
                        padding:5px 9px;
                        border-radius:20px;
                        background:#0b3d91;
                        color:#ffffff;
                        font-size:10px;
                        font-weight:700;
                    ">

                Hari Ini

            </span>

            @endif

        </div>



        {{-- =================================================
                 SHIFT
            ================================================== --}}

        <div style="
                margin-bottom:11px;
            ">

            {{-- SHIFT 24 JAM --}}

            @if($shift == 24)

            <span style="
                        display:inline-flex;
                        align-items:center;
                        padding:6px 10px;
                        border-radius:8px;
                        background:#edf4ff;
                        color:#1d4ed8;
                        font-size:10px;
                        font-weight:700;
                    ">

                Shift 24 Jam

            </span>


            {{-- SHIFT 9 JAM --}}

            @elseif($shift == 9)

            <span style="
                        display:inline-flex;
                        align-items:center;
                        padding:6px 10px;
                        border-radius:8px;
                        background:#fff7d6;
                        color:#946200;
                        font-size:10px;
                        font-weight:700;
                    ">

                Shift 9 Jam

            </span>


            {{-- SHIFT 12 JAM --}}

            @else

            <span style="
                        display:inline-flex;
                        align-items:center;
                        padding:6px 10px;
                        border-radius:8px;
                        background:#f1f5f9;
                        color:#475569;
                        font-size:10px;
                        font-weight:700;
                    ">

                Shift 12 Jam

            </span>

            @endif

        </div>



        {{-- =================================================
                 JAM MASUK & PULANG
            ================================================== --}}

        <div style="
                display:grid;
                grid-template-columns:1fr 1fr;
                gap:10px;
                margin-bottom:11px;
            ">


            {{-- =================================================
                     MASUK
                ================================================== --}}

            <div style="
                    background:#f8fafc;
                    border:1px solid #e4eaf2;
                    border-radius:12px;
                    padding:11px 10px;
                    min-height:84px;
                ">

                <div style="
                        display:flex;
                        align-items:center;
                        gap:5px;
                        font-size:10px;
                        color:#64748b;
                        margin-bottom:6px;
                        font-weight:500;
                    ">

                    <ion-icon
                        name="log-in-outline"
                        style="font-size:13px;">
                    </ion-icon>

                    Jam Masuk

                </div>


                <div style="
                        font-size:19px;
                        line-height:1.1;
                        font-weight:800;
                        color:#164a9c;
                    ">

                    {{ $d->jam_in ? substr($d->jam_in, 0, 5) : '--' }}

                </div>


                {{-- TANGGAL MASUK --}}

                @if($d->tgl_presensi)

                <div style="
                            margin-top:6px;
                            font-size:9px;
                            color:#94a3b8;
                            font-weight:500;
                        ">

                    {{ \Carbon\Carbon::parse($d->tgl_presensi)->translatedFormat('d M Y') }}

                </div>

                @endif

            </div>



            {{-- =================================================
                     PULANG
                ================================================== --}}

            <div style="
                    background:#fffaf0;
                    border:1px solid #f4dfa0;
                    border-radius:12px;
                    padding:11px 10px;
                    min-height:84px;
                ">

                <div style="
                        display:flex;
                        align-items:center;
                        gap:5px;
                        font-size:10px;
                        color:#64748b;
                        margin-bottom:6px;
                        font-weight:500;
                    ">

                    <ion-icon
                        name="log-out-outline"
                        style="font-size:13px;">
                    </ion-icon>

                    Jam Pulang

                </div>


                <div style="
                        font-size:19px;
                        line-height:1.1;
                        font-weight:800;
                        color:#f2a900;
                    ">

                    @if($d->jam_out)

                    {{ substr($d->jam_out, 0, 5) }}

                    @else

                    --

                    @endif

                </div>


                {{-- TANGGAL PULANG --}}

                @if($d->jam_out && $d->tgl_out)

                <div style="
                            margin-top:6px;
                            font-size:9px;
                            color:#94a3b8;
                            font-weight:500;
                        ">

                    {{ \Carbon\Carbon::parse($d->tgl_out)->translatedFormat('d M Y') }}

                </div>

                @endif

            </div>

        </div>



        {{-- =================================================
                 TOTAL JAM KERJA
            ================================================== --}}

        @if($d->jam_out && $d->tgl_out)

        <div style="
                    background:#f8fafc;
                    border-radius:12px;
                    padding:11px 12px;
                    margin-bottom:11px;
                    border:1px solid #edf1f5;
                ">

            <div style="
                        display:flex;
                        align-items:center;
                        justify-content:space-between;
                    ">


                {{-- TOTAL --}}

                <div>

                    <div style="
                                display:flex;
                                align-items:center;
                                gap:5px;
                                font-size:10px;
                                color:#64748b;
                                margin-bottom:4px;
                            ">

                        <ion-icon
                            name="time-outline"
                            style="font-size:13px;">
                        </ion-icon>

                        Total Jam Kerja

                    </div>


                    <div style="
                                font-size:16px;
                                font-weight:800;
                                color:#164a9c;
                            ">

                        {{ $jamKerja }}
                        Jam

                        {{ $menitKerja }}
                        Menit

                    </div>

                </div>



                {{-- STATUS --}}

                <div style="
                            text-align:right;
                            max-width:48%;
                        ">

                    @if($statusJam)

                    <div style="
                                    display:flex;
                                    align-items:center;
                                    justify-content:flex-end;
                                    gap:4px;
                                    color:#16a34a;
                                    font-size:10px;
                                    font-weight:700;
                                ">

                        <ion-icon
                            name="checkmark-circle-outline"
                            style="font-size:13px;">
                        </ion-icon>

                        Memenuhi Jam Kerja

                    </div>

                    @else

                    <div style="
                                    display:flex;
                                    align-items:center;
                                    justify-content:flex-end;
                                    gap:4px;
                                    color:#dc2626;
                                    font-size:10px;
                                    font-weight:700;
                                ">

                        <ion-icon
                            name="warning-outline"
                            style="font-size:13px;">
                        </ion-icon>

                        Pulang Lebih Awal

                    </div>


                    <div style="
                                    margin-top:4px;
                                    font-size:9px;
                                    color:#94a3b8;
                                ">

                        Kurang
                        {{ $kurangJam }}
                        Jam
                        {{ $kurangMenit }}
                        Menit

                    </div>

                    @endif

                </div>

            </div>

        </div>

        @endif



        {{-- =================================================
                 FOTO
            ================================================== --}}

        <div style="
                display:grid;
                grid-template-columns:1fr 1fr;
                gap:10px;
            ">


            {{-- =================================================
                     FOTO MASUK
                ================================================== --}}

            <div>

                <div style="
                        text-align:center;
                        font-size:10px;
                        color:#64748b;
                        font-weight:600;
                        margin-bottom:6px;
                    ">

                    Foto Masuk

                </div>


                @if($d->foto_in)

                <img
                    src="{{ asset('storage/uploads/absensi/'.$d->foto_in) }}"
                    alt="Foto Masuk"
                    style="
                                width:100%;
                                height:100px;
                                object-fit:cover;
                                border-radius:11px;
                                display:block;
                            ">

                @else

                <img
                    src="{{ asset('assets/img/no-image.png') }}"
                    alt="Foto Masuk Tidak Tersedia"
                    style="
                                width:100%;
                                height:100px;
                                object-fit:cover;
                                border-radius:11px;
                                display:block;
                            ">

                @endif

            </div>



            {{-- =================================================
                     FOTO PULANG
                ================================================== --}}

            <div>

                <div style="
                        text-align:center;
                        font-size:10px;
                        color:#64748b;
                        font-weight:600;
                        margin-bottom:6px;
                    ">

                    Foto Pulang

                </div>


                @if($d->foto_out)

                <img
                    src="{{ asset('storage/uploads/absensi/'.$d->foto_out) }}"
                    alt="Foto Pulang"
                    style="
                                width:100%;
                                height:100px;
                                object-fit:cover;
                                border-radius:11px;
                                display:block;
                            ">

                @else

                <img
                    src="{{ asset('assets/img/no-image.png') }}"
                    alt="Belum Absen Pulang"
                    style="
                                width:100%;
                                height:100px;
                                object-fit:cover;
                                border-radius:11px;
                                display:block;
                            ">

                @endif

            </div>

        </div>

    </div>

    @endforeach

    @endif