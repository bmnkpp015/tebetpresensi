<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Laporan Presensi</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px 30px 30px 30px;
        }


        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #000;
            margin: 0;
            padding: 0;
        }


        /* =========================================================
           JUDUL
           ========================================================= */

        .judul {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
        }


        /* =========================================================
           IDENTITAS
           ========================================================= */

        .identitas {
            width: 100%;
            margin-bottom: 20px;
        }


        .identitas table {
            border-collapse: collapse;
        }


        .identitas td {
            padding: 3px 0;
            font-size: 11px;
            vertical-align: top;
        }


        .identitas .label {
            width: 110px;
            font-weight: bold;
        }


        .identitas .separator {
            width: 15px;
            text-align: center;
            font-weight: bold;
        }


        /* =========================================================
           TABEL PRESENSI
           ========================================================= */

        .table-presensi {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }


        .table-presensi th {
            border: 1px solid #000;
            background-color: #eeeeee;
            text-align: center;
            vertical-align: middle;
            padding: 6px 4px;
            font-size: 9px;
            font-weight: bold;
        }


        .table-presensi td {
            border: 1px solid #000;
            padding: 5px 4px;
            font-size: 9px;
            vertical-align: middle;
        }


        /* =========================================================
           LEBAR KOLOM
           ========================================================= */

        .col-no {
            width: 35px;
        }


        .col-nama {
            width: 130px;
        }


        .col-shift {
            width: 55px;
        }


        .col-tanggal {
            width: 85px;
        }


        .col-jam {
            width: 70px;
        }


        .col-durasi {
            width: 85px;
        }


        .col-status {
            width: 155px;
        }


        /* =========================================================
           ALIGNMENT
           ========================================================= */

        .text-center {
            text-align: center;
        }


        .text-left {
            text-align: left;
        }


        /* =========================================================
           STATUS
           ========================================================= */

        .status {
            font-weight: bold;
        }


        .selisih {
            font-weight: bold;
            margin-top: 2px;
        }


        /* =========================================================
           DATA KOSONG
           ========================================================= */

        .data-kosong {
            text-align: center;
            padding: 15px;
        }


        /* =========================================================
           TANDA TANGAN
           ========================================================= */

        .signature-wrapper {
            width: 100%;
            margin-top: 35px;
        }


        .signature {
            width: 300px;
            margin-left: auto;
            text-align: center;
        }


        .signature-jabatan {
            font-weight: bold;
            line-height: 1.4;
        }


        /*
        |--------------------------------------------------------------------------
        | Spasi 7 baris
        |--------------------------------------------------------------------------
        */

        .signature-space {
            height: 105px;
        }


        .signature-electronic {
            font-size: 10px;
        }
    </style>

</head>


<body>


    {{-- =========================================================
         JUDUL
         ========================================================= --}}

    <div class="judul">

        LAPORAN PRESENSI

    </div>



    {{-- =========================================================
         IDENTITAS KARYAWAN
         ========================================================= --}}

    <div class="identitas">

        <table>

            {{-- NAMA --}}

            <tr>

                <td class="label">
                    Nama
                </td>

                <td class="separator">
                    :
                </td>

                <td>

                    @if(isset($karyawanTerpilih) && $karyawanTerpilih)

                    {{ $karyawanTerpilih->nama_lengkap }}

                    @else

                    -

                    @endif

                </td>

            </tr>


            {{-- NIK --}}

            <tr>

                <td class="label">
                    NIK
                </td>

                <td class="separator">
                    :
                </td>

                <td>

                    @if(isset($karyawanTerpilih) && $karyawanTerpilih)

                    {{ $karyawanTerpilih->nik }}

                    @else

                    -

                    @endif

                </td>

            </tr>


            {{-- JABATAN --}}

            <tr>

                <td class="label">
                    Jabatan
                </td>

                <td class="separator">
                    :
                </td>

                <td>

                    @if(isset($karyawanTerpilih) && $karyawanTerpilih)

                    {{ $karyawanTerpilih->jabatan }}

                    @elseif(isset($jabatan) && $jabatan)

                    {{ $jabatan }}

                    @else

                    Semua Jabatan

                    @endif

                </td>

            </tr>


            {{-- PERIODE --}}

            <tr>

                <td class="label">
                    Periode Presensi
                </td>

                <td class="separator">
                    :
                </td>

                <td>

                    {{ \Carbon\Carbon::parse($tanggalDari)->format('d/m/Y') }}

                    s/d

                    {{ \Carbon\Carbon::parse($tanggalSampai)->format('d/m/Y') }}

                </td>

            </tr>

        </table>

    </div>



    {{-- =========================================================
         TABEL PRESENSI
         ========================================================= --}}

    <table class="table-presensi">

        <thead>

            <tr>

                {{-- NO --}}

                <th class="col-no">
                    No.
                </th>


                {{-- =================================================
                     NAMA
                     HANYA MUNCUL JIKA TIDAK MEMILIH KARYAWAN TERTENTU
                     ================================================= --}}

                @if(empty($nik))

                <th class="col-nama">
                    Nama
                </th>

                @endif


                {{-- SHIFT --}}

                <th class="col-shift">
                    Shift
                </th>


                {{-- TANGGAL MASUK --}}

                <th class="col-tanggal">
                    Tgl Masuk
                </th>


                {{-- JAM MASUK --}}

                <th class="col-jam">
                    Jam Masuk
                </th>


                {{-- TANGGAL PULANG --}}

                <th class="col-tanggal">
                    Tgl Pulang
                </th>


                {{-- JAM PULANG --}}

                <th class="col-jam">
                    Jam Pulang
                </th>


                {{-- DURASI --}}

                <th class="col-durasi">
                    Durasi Kerja
                </th>


                {{-- STATUS --}}

                <th class="col-status">
                    Status
                </th>

            </tr>

        </thead>


        <tbody>


            @forelse($laporan as $item)

            <tr>


                {{-- =================================================
                         NO
                         ================================================= --}}

                <td class="text-center">

                    {{ $loop->iteration }}

                </td>


                {{-- =================================================
                         NAMA
                         MUNCUL HANYA JIKA SEMUA KARYAWAN
                         ================================================= --}}

                @if(empty($nik))

                <td class="text-left">

                    {{ $item->nama_lengkap }}

                </td>

                @endif


                {{-- =================================================
                         SHIFT
                         ================================================= --}}

                <td class="text-center">

                    @if($item->shift)

                    {{ $item->shift }} Jam

                    @else

                    -

                    @endif

                </td>


                {{-- =================================================
                         TANGGAL MASUK
                         ================================================= --}}

                <td class="text-center">

                    @if($item->tgl_presensi)

                    {{ \Carbon\Carbon::parse($item->tgl_presensi)->format('d/m/Y') }}

                    @else

                    -

                    @endif

                </td>


                {{-- =================================================
                         JAM MASUK
                         ================================================= --}}

                <td class="text-center">

                    @if($item->jam_in)

                    {{ $item->jam_in }}

                    @else

                    -

                    @endif

                </td>


                {{-- =================================================
                         TANGGAL PULANG
                         ================================================= --}}

                <td class="text-center">

                    @if($item->tgl_out)

                    {{ \Carbon\Carbon::parse($item->tgl_out)->format('d/m/Y') }}

                    @else

                    -

                    @endif

                </td>


                {{-- =================================================
                         JAM PULANG
                         ================================================= --}}

                <td class="text-center">

                    @if($item->jam_out)

                    {{ $item->jam_out }}

                    @else

                    -

                    @endif

                </td>


                {{-- =================================================
                         DURASI KERJA
                         ================================================= --}}

                <td class="text-center">

                    {{ $item->durasi_kerja ?? '-' }}

                </td>


                {{-- =================================================
                         STATUS
                         ================================================= --}}

                <td class="text-center">


                    {{-- MEMENUHI JAM KERJA --}}

                    @if($item->status_jam_kerja === 'Memenuhi Jam Kerja')

                    <div class="status">

                        Memenuhi Jam Kerja

                    </div>


                    @if($item->kelebihan_jam)

                    <div class="selisih">

                        {{ $item->kelebihan_jam }}

                    </div>

                    @endif


                    {{-- KURANG JAM KERJA --}}

                    @elseif($item->status_jam_kerja === 'Kurang')

                    <div class="status">

                        Kurang

                    </div>


                    @if($item->kekurangan_jam)

                    <div class="selisih">

                        {{ $item->kekurangan_jam }}

                    </div>

                    @endif


                    {{-- BELUM PULANG --}}

                    @elseif($item->status_jam_kerja === 'Belum Pulang')

                    <div>

                        Belum Pulang

                    </div>


                    {{-- BELUM MASUK --}}

                    @else

                    <div>

                        Belum Masuk

                    </div>

                    @endif


                </td>


            </tr>

            @empty


            {{-- =================================================
                     DATA KOSONG
                     ================================================= --}}

            <tr>

                <td
                    colspan="{{ empty($nik) ? 9 : 8 }}"
                    class="data-kosong">

                    Tidak ada data presensi.

                </td>

            </tr>


            @endforelse


        </tbody>

    </table>



    {{-- =========================================================
         TANDA TANGAN
         ========================================================= --}}

    <div class="signature-wrapper">

        <div class="signature">


            {{-- JABATAN --}}

            <div class="signature-jabatan">

                Kepala Subbagian Umum dan<br>

                Kepatuhan Internal

            </div>


            {{-- SPASI 7 BARIS --}}

            <div class="signature-space">

                &nbsp;

            </div>


            {{-- KETERANGAN ELEKTRONIK --}}

            <div class="signature-electronic">

                ditandatangani secara elektronik

            </div>


        </div>

    </div>


</body>

</html>