<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | DATA USER
        |--------------------------------------------------------------------------
        */
        $hariini = date("Y-m-d");
        $kemarin = date(
            "Y-m-d",
            strtotime($hariini . " -1 day")
        );
        $bulanini = date("m") * 1;
        $tahunini = date("Y");
        $nik = Auth::guard('karyawan')->user()->nik;
        /*
        |--------------------------------------------------------------------------
        | DATA KARYAWAN
        |--------------------------------------------------------------------------
        */
        $karyawan = DB::table('karyawan')
            ->where('nik', $nik)
            ->first();
        $jabatan = $karyawan->jabatan ?? '';
        /*
        |--------------------------------------------------------------------------
        | PRESENSI DASHBOARD
        |--------------------------------------------------------------------------
        |
        | Prioritas:
        |
        | 1. Presensi hari ini
        |
        | 2. Jika tidak ada presensi hari ini,
        |    ambil Shift 24 dari kemarin.
        |
        */

        $presensihariini = DB::table('presensi')
            ->where('nik', $nik)
            ->where(function ($query) use ($hariini, $kemarin) {

                /*
                |--------------------------------------------------------------------------
                | PRESENSI HARI INI
                |--------------------------------------------------------------------------
                */

                $query->where(
                    'tgl_presensi',
                    $hariini
                );


                /*
                |--------------------------------------------------------------------------
                | SHIFT 24 DARI KEMARIN
                |--------------------------------------------------------------------------
                */

                $query->orWhere(function ($q) use ($kemarin) {

                    $q->where(
                        'tgl_presensi',
                        $kemarin
                    )
                        ->where(
                            'shift',
                            24
                        );
                });
            })
            ->orderByRaw(
                "CASE
                    WHEN tgl_presensi = ? THEN 0
                    ELSE 1
                END",
                [$hariini]
            )
            ->orderBy(
                'tgl_presensi',
                'desc'
            )
            ->orderBy(
                'jam_in',
                'desc'
            )
            ->first();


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
        | TANGGAL MASUK DAN TANGGAL PULANG
        |--------------------------------------------------------------------------
        |
        | tgl_presensi = tanggal Absen Masuk
        |
        | tgl_out = tanggal Absen Pulang
        |
        */

        $tanggalMasuk = null;

        $tanggalPulang = null;


        /*
        |--------------------------------------------------------------------------
        | TENTUKAN TANGGAL MASUK & PULANG
        |--------------------------------------------------------------------------
        */

        if ($presensihariini) {

            /*
            |--------------------------------------------------------------------------
            | TANGGAL MASUK
            |--------------------------------------------------------------------------
            */

            $tanggalMasuk = $presensihariini->tgl_presensi;


            /*
            |--------------------------------------------------------------------------
            | TANGGAL PULANG
            |--------------------------------------------------------------------------
            |
            | Sekarang TIDAK ADA lagi logika +1 hari.
            |
            | Kita langsung mengambil tanggal aktual
            | ketika Absen Pulang dilakukan.
            |
            */

            if (
                $presensihariini->jam_out != null &&
                $presensihariini->tgl_out != null
            ) {

                $tanggalPulang = $presensihariini->tgl_out;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | HITUNG JAM KERJA
        |--------------------------------------------------------------------------
        */

        if (
            $presensihariini &&
            $presensihariini->jam_in &&
            $presensihariini->jam_out &&
            $presensihariini->tgl_out
        ) {

            /*
            |--------------------------------------------------------------------------
            | DATETIME MASUK
            |--------------------------------------------------------------------------
            */

            $datetimeMasuk = strtotime(
                $presensihariini->tgl_presensi
                    . ' '
                    . $presensihariini->jam_in
            );


            /*
            |--------------------------------------------------------------------------
            | DATETIME PULANG
            |--------------------------------------------------------------------------
            */

            $datetimePulang = strtotime(
                $presensihariini->tgl_out
                    . ' '
                    . $presensihariini->jam_out
            );


            /*
            |--------------------------------------------------------------------------
            | HITUNG SELISIH DALAM MENIT
            |--------------------------------------------------------------------------
            */

            $totalMenitKerja = floor(
                ($datetimePulang - $datetimeMasuk) / 60
            );


            /*
            |--------------------------------------------------------------------------
            | PENCEGAHAN DATA NEGATIF
            |--------------------------------------------------------------------------
            */

            if ($totalMenitKerja < 0) {

                $totalMenitKerja = 0;
            }


            /*
            |--------------------------------------------------------------------------
            | KONVERSI MENIT MENJADI JAM + MENIT
            |--------------------------------------------------------------------------
            */

            $jamKerja = intdiv(
                $totalMenitKerja,
                60
            );

            $menitKerja =
                $totalMenitKerja % 60;


            /*
            |--------------------------------------------------------------------------
            | TARGET JAM KERJA
            |--------------------------------------------------------------------------
            |
            | Shift 12 = 12 jam
            | Shift 24 = 24 jam
            |
            */

            if ($presensihariini->shift == 24) {

                $targetMenit = 24 * 60;
            } else {

                $targetMenit = 12 * 60;
            }


            /*
            |--------------------------------------------------------------------------
            | CEK PEMENUHAN JAM KERJA
            |--------------------------------------------------------------------------
            */

            if ($totalMenitKerja >= $targetMenit) {

                /*
                |--------------------------------------------------------------------------
                | MEMENUHI
                |--------------------------------------------------------------------------
                */

                $statusJam = true;

                $kurangJam = 0;

                $kurangMenit = 0;
            } else {

                /*
                |--------------------------------------------------------------------------
                | PULANG LEBIH AWAL
                |--------------------------------------------------------------------------
                */

                $statusJam = false;

                $selisihKurang =
                    $targetMenit - $totalMenitKerja;


                $kurangJam = intdiv(
                    $selisihKurang,
                    60
                );


                $kurangMenit =
                    $selisihKurang % 60;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | HISTORI BULAN INI
        |--------------------------------------------------------------------------
        */

        $historibulanini = DB::table('presensi')
            ->where('nik', $nik)
            ->whereRaw(
                'MONTH(tgl_presensi)=?',
                [$bulanini]
            )
            ->whereRaw(
                'YEAR(tgl_presensi)=?',
                [$tahunini]
            )
            ->orderBy(
                'tgl_presensi',
                'desc'
            )
            ->get();


        /*
        |--------------------------------------------------------------------------
        | REKAP PRESENSI
        |--------------------------------------------------------------------------
        |
        | Shift 12 → target 720 menit
        | Shift 24 → target 1440 menit
        |
        */

        $rekappresensi = DB::table('presensi')
            ->selectRaw('

                COUNT(nik) AS jmlhadir,

                SUM(
                    CASE

                        WHEN jam_in IS NOT NULL
                        AND jam_out IS NOT NULL
                        AND tgl_out IS NOT NULL

                        AND
                        TIMESTAMPDIFF(
                            MINUTE,

                            CONCAT(
                                tgl_presensi,
                                " ",
                                jam_in
                            ),

                            CONCAT(
                                tgl_out,
                                " ",
                                jam_out
                            )
                        )

                        <
                        CASE

                            WHEN shift = 24
                            THEN 1440

                            ELSE 720

                        END

                        THEN 1

                        ELSE 0

                    END
                ) AS jmlterlambat

            ')
            ->where(
                'nik',
                $nik
            )
            ->whereMonth(
                'tgl_presensi',
                $bulanini
            )
            ->whereYear(
                'tgl_presensi',
                $tahunini
            )
            ->first();


        /*
        |--------------------------------------------------------------------------
        | LEADERBOARD
        |--------------------------------------------------------------------------
        */

        $leaderboard = DB::table('presensi')
            ->join(
                'karyawan',
                'presensi.nik',
                '=',
                'karyawan.nik'
            )
            ->where(
                'tgl_presensi',
                $hariini
            )
            ->orderBy(
                'jam_in'
            )
            ->get();


        /*
        |--------------------------------------------------------------------------
        | REKAP IZIN
        |--------------------------------------------------------------------------
        */

        $rekapizin = DB::table('pengajuan_izin')
            ->selectRaw("

                COALESCE(
                    SUM(
                        CASE
                            WHEN status = 'sakit'
                            THEN 1
                            ELSE 0
                        END
                    ),
                    0
                ) AS jmlsakit,

                COALESCE(
                    SUM(
                        CASE
                            WHEN status <> 'sakit'
                            THEN 1
                            ELSE 0
                        END
                    ),
                    0
                ) AS jmlizin

            ")
            ->where(
                'nik',
                $nik
            )
            ->whereMonth(
                'tgl_izin',
                $bulanini
            )
            ->whereYear(
                'tgl_izin',
                $tahunini
            )
            ->first();


        /*
        |--------------------------------------------------------------------------
        | NAMA BULAN
        |--------------------------------------------------------------------------
        */

        $namabulan = [

            "",

            "Januari",

            "Februari",

            "Maret",

            "April",

            "Mei",

            "Juni",

            "Juli",

            "Agustus",

            "September",

            "Oktober",

            "November",

            "Desember"

        ];


        /*
        |--------------------------------------------------------------------------
        | RETURN DASHBOARD
        |--------------------------------------------------------------------------
        */

        return view(
            'dashboard.dashboard',
            compact(

                'presensihariini',

                'historibulanini',

                'namabulan',

                'bulanini',

                'tahunini',

                'rekappresensi',

                'leaderboard',

                'rekapizin',

                'jabatan',

                'jamKerja',

                'menitKerja',

                'statusJam',

                'kurangJam',

                'kurangMenit',

                'tanggalMasuk',

                'tanggalPulang'

            )
        );
    }

    public function dashboardadmin()
    {
        /*
    |--------------------------------------------------------------------------
    | TANGGAL HARI INI
    |--------------------------------------------------------------------------
    */

        $hariini = date('Y-m-d');


        /*
    |--------------------------------------------------------------------------
    | TOTAL KARYAWAN
    |--------------------------------------------------------------------------
    */

        $totalKaryawan = DB::table('karyawan')
            ->count();


        /*
    |--------------------------------------------------------------------------
    | SUDAH ABSEN MASUK HARI INI
    |--------------------------------------------------------------------------
    */

        $sudahAbsenHariIni = DB::table('presensi')
            ->where('tgl_presensi', $hariini)
            ->whereNotNull('jam_in')
            ->count();


        /*
    |--------------------------------------------------------------------------
    | BELUM ABSEN PULANG
    |--------------------------------------------------------------------------
    |
    | Karyawan yang sudah absen masuk tetapi belum absen pulang.
    |
    */

        $belumAbsenPulang = DB::table('presensi')
            ->where('tgl_presensi', $hariini)
            ->whereNotNull('jam_in')
            ->whereNull('jam_out')
            ->count();


        /*
    |--------------------------------------------------------------------------
    | PENGAJUAN IZIN MENUNGGU PERSETUJUAN
    |--------------------------------------------------------------------------
    |
    | status_approved:
    |
    | 0 = Menunggu
    | 1 = Disetujui
    | 2 = Ditolak
    |
    | Pengajuan sakit dipisahkan dari pengajuan izin.
    |
    */

        $pengajuanIzin = DB::table('pengajuan_izin')
            ->where('status_approved', 0)
            ->where('status', '!=', 'sakit')
            ->count();


        /*
    |--------------------------------------------------------------------------
    | PENGAJUAN SAKIT MENUNGGU PERSETUJUAN
    |--------------------------------------------------------------------------
    */

        $pengajuanSakit = DB::table('pengajuan_izin')
            ->where('status_approved', 0)
            ->where('status', 'sakit')
            ->count();


        /*
    |--------------------------------------------------------------------------
    | TOTAL MENUNGGU PERSETUJUAN
    |--------------------------------------------------------------------------
    */

        $menungguPersetujuan =
            $pengajuanIzin +
            $pengajuanSakit;


        /*
    |--------------------------------------------------------------------------
    | MONITORING ABSENSI HARI INI
    |--------------------------------------------------------------------------
    |
    | Data yang dikirim ke dashboard:
    |
    | - Nama
    | - Shift
    | - Jam Masuk
    | - Jam Pulang
    | - Durasi
    | - Status
    |
    */

        $monitoringAbsensi = DB::table('presensi')
            ->leftJoin(
                'karyawan',
                'presensi.nik',
                '=',
                'karyawan.nik'
            )
            ->select(
                'presensi.nik',
                'presensi.tgl_presensi',
                'presensi.tgl_out',

                'presensi.shift',

                'karyawan.nama_lengkap as nama',

                'presensi.jam_in as jam_masuk',
                'presensi.jam_out as jam_pulang'
            )
            ->where(
                'presensi.tgl_presensi',
                $hariini
            )
            ->orderBy(
                'presensi.jam_in',
                'asc'
            )
            ->get();


        /*
    |--------------------------------------------------------------------------
    | HITUNG DURASI DAN STATUS
    |--------------------------------------------------------------------------
    */

        foreach ($monitoringAbsensi as $absen) {

            /*
        |--------------------------------------------------------------------------
        | STATUS
        |--------------------------------------------------------------------------
        */

            if ($absen->jam_masuk && $absen->jam_pulang) {

                $absen->status = 'Hadir';
            } elseif ($absen->jam_masuk && !$absen->jam_pulang) {

                $absen->status = 'Belum Pulang';
            } else {

                $absen->status = 'Belum Absen';
            }


            /*
        |--------------------------------------------------------------------------
        | DURASI
        |--------------------------------------------------------------------------
        */

            $absen->durasi = '-';


            /*
        | Jika sudah masuk dan sudah pulang,
        | hitung durasi berdasarkan tanggal + jam.
        |
        | Ini penting untuk shift 24 jam karena
        | tgl_out dapat berbeda dengan tgl_presensi.
        */

            if (
                $absen->tgl_presensi &&
                $absen->jam_masuk &&
                $absen->tgl_out &&
                $absen->jam_pulang
            ) {

                $datetimeMasuk = \Carbon\Carbon::parse(
                    $absen->tgl_presensi . ' ' . $absen->jam_masuk
                );

                $datetimePulang = \Carbon\Carbon::parse(
                    $absen->tgl_out . ' ' . $absen->jam_pulang
                );


                /*
            |--------------------------------------------------------------------------
            | TOTAL MENIT
            |--------------------------------------------------------------------------
            */

                $totalMenit = $datetimeMasuk->diffInMinutes(
                    $datetimePulang
                );


                /*
            |--------------------------------------------------------------------------
            | KONVERSI MENIT KE JAM : MENIT
            |--------------------------------------------------------------------------
            */

                $jam = floor($totalMenit / 60);

                $menit = $totalMenit % 60;


                $absen->durasi = sprintf(
                    '%02d:%02d',
                    $jam,
                    $menit
                );
            }
        }


        /*
    |--------------------------------------------------------------------------
    | KIRIM DATA KE DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

        return view(
            'dashboard.dashboardadmin',
            compact(
                'totalKaryawan',
                'sudahAbsenHariIni',
                'belumAbsenPulang',
                'menungguPersetujuan',
                'pengajuanIzin',
                'pengajuanSakit',
                'monitoringAbsensi'
            )
        );
    }
}
