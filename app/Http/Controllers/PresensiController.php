<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Models\Karyawan;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;


class PresensiController extends Controller
{
    public function create()
    {
        $hariini = date("Y-m-d");
        $kemarin = date("Y-m-d", strtotime("-1 day"));
        $sekarang = date("Y-m-d H:i:s");
        $nik = Auth::guard('karyawan')->user()->nik;
        $lokasi_kantor = DB::table('konfigurasi_lokasi')->where('id', 1)->first();
        /*
    |--------------------------------------------------------------------------
    | AMBIL PRESENSI HARI INI
    |--------------------------------------------------------------------------
    */

        $presensihariini = DB::table('presensi')
            ->where('tgl_presensi', $hariini)
            ->where('nik', $nik)
            ->first();


        /*
    |--------------------------------------------------------------------------
    | AMBIL SHIFT 24 KEMARIN
    |--------------------------------------------------------------------------
    */

        $presensishift24kemarin = DB::table('presensi')
            ->where('tgl_presensi', $kemarin)
            ->where('nik', $nik)
            ->where('shift', 24)
            ->first();


        /*
    |--------------------------------------------------------------------------
    | TENTUKAN PRESENSI AKTIF
    |--------------------------------------------------------------------------
    */

        $presensiaktif = null;


        /*
    |--------------------------------------------------------------------------
    | 1. PRIORITAS PRESENSI HARI INI
    |--------------------------------------------------------------------------
    */

        if ($presensihariini != null) {

            $presensiaktif = $presensihariini;
        }


        /*
    |--------------------------------------------------------------------------
    | 2. JIKA TIDAK ADA HARI INI
    |    CEK SHIFT 24 KEMARIN
    |--------------------------------------------------------------------------
    */ elseif ($presensishift24kemarin != null) {

            /*
        |--------------------------------------------------------------------------
        | BATAS SHIFT 24
        |
        | Contoh:
        | Masuk 08 Agustus
        | Batas pulang 09 Agustus 23:59:59
        |--------------------------------------------------------------------------
        */

            $batasPulangShift24 = date(
                "Y-m-d 23:59:59",
                strtotime($hariini)
            );


            /*
        |--------------------------------------------------------------------------
        | Karena sekarang masih berada pada hari berikutnya,
        | Shift 24 kemarin masih bisa digunakan.
        |--------------------------------------------------------------------------
        */

            if ($sekarang <= $batasPulangShift24) {

                $presensiaktif = $presensishift24kemarin;
            }
        }


        /*
    |--------------------------------------------------------------------------
    | TENTUKAN STATUS
    |--------------------------------------------------------------------------
    */

        if ($presensiaktif == null) {

            $status = 'belum_masuk';
        } else {

            /*
        |--------------------------------------------------------------------------
        | SHIFT 24 DARI HARI KEMARIN
        |--------------------------------------------------------------------------
        */

            if (
                $presensiaktif->shift == 24 &&
                $presensiaktif->tgl_presensi == $kemarin
            ) {

                $batasPulang = strtotime(
                    $hariini . " 23:59:59"
                );
            }

            /*
        |--------------------------------------------------------------------------
        | SHIFT 12 ATAU SHIFT 24 HARI INI
        |--------------------------------------------------------------------------
        */ else {

                $batasPulang = strtotime(
                    $hariini . " 23:59:59"
                );
            }


            /*
        |--------------------------------------------------------------------------
        | MASIH DALAM WAKTU ABSEN PULANG
        |--------------------------------------------------------------------------
        */

            if (time() <= $batasPulang) {

                $status = 'belum_pulang';
            } else {

                $status = 'selesai';
            }
        }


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
    | RETURN VIEW
    |--------------------------------------------------------------------------
    */

        return view('presensi.create', compact(
            'presensiaktif',
            'status',
            'jabatan',
            'lokasi_kantor'
        ));
    }

    public function store(Request $request)
    {
        /*
    |--------------------------------------------------------------------------
    | DATA USER
    |--------------------------------------------------------------------------
    */

        $nik = Auth::guard('karyawan')->user()->nik;

        $hariini = date("Y-m-d");
        $kemarin = date("Y-m-d", strtotime("-1 day"));

        $jam = date("H:i:s");

        $sekarangTimestamp = time();


        /*
    /*
|--------------------------------------------------------------------------
| DATA LOKASI KANTOR
|--------------------------------------------------------------------------
*/

        $konfigurasiLokasi = DB::table('konfigurasi_lokasi')
            ->where('id', 1)
            ->first();

        if (!$konfigurasiLokasi) {

            echo "error|Konfigurasi lokasi kantor belum tersedia.|lokasi";

            return;
        }


        /*
|--------------------------------------------------------------------------
| KOORDINAT KANTOR
|--------------------------------------------------------------------------
*/

        $lokasiKantor = explode(
            ',',
            $konfigurasiLokasi->lokasi_kantor
        );

        $latitudekantor = (float) trim($lokasiKantor[0]);
        $longitudekantor = (float) trim($lokasiKantor[1]);


        /*
|--------------------------------------------------------------------------
| RADIUS KANTOR
|--------------------------------------------------------------------------
*/

        $radiusKantor = (int) $konfigurasiLokasi->radius;

        $lokasi = $request->lokasi;


        /*
    |--------------------------------------------------------------------------
    | VALIDASI GPS
    |--------------------------------------------------------------------------
    */

        if (empty($lokasi)) {

            echo "error|Lokasi GPS tidak ditemukan. Silakan aktifkan GPS anda.|lokasi";

            return;
        }


        $lokasiuser = explode(",", $lokasi);


        if (count($lokasiuser) < 2) {

            echo "error|Lokasi GPS tidak valid.|lokasi";

            return;
        }


        $latitudeuser = trim($lokasiuser[0]);
        $longitudeuser = trim($lokasiuser[1]);


        /*
    |--------------------------------------------------------------------------
    | HITUNG JARAK
    |--------------------------------------------------------------------------
    */

        $jarak = $this->distance(
            $latitudekantor,
            $longitudekantor,
            $latitudeuser,
            $longitudeuser
        );


        $radius = round($jarak["meters"]);


        /*
    |--------------------------------------------------------------------------
    | CEK RADIUS
    |--------------------------------------------------------------------------
    */

        if ($radius > $radiusKantor) {

            echo "error|Maaf anda berada diluar Radius, Jarak anda adalah "
                . $radius .
                " meter dari Kantor. Radius maksimal adalah "
                . $radiusKantor .
                " meter.|radius";

            return;
        }


        /*
    |--------------------------------------------------------------------------
    | DATA FOTO
    |--------------------------------------------------------------------------
    */

        $image = $request->image;


        if (empty($image)) {

            echo "error|Foto tidak ditemukan. Silakan coba lagi.|foto";

            return;
        }


        $folderPath = "uploads/absensi/";


        $image_parts = explode(";base64,", $image);


        if (count($image_parts) < 2) {

            echo "error|Format foto tidak valid.|foto";

            return;
        }


        $image_base64 = base64_decode(
            $image_parts[1],
            true
        );


        if ($image_base64 === false) {

            echo "error|Data foto tidak valid.|foto";

            return;
        }


        /*
    |--------------------------------------------------------------------------
    | DATA KARYAWAN
    |--------------------------------------------------------------------------
    */

        $karyawan = DB::table('karyawan')
            ->where('nik', $nik)
            ->first();


        if (!$karyawan) {

            echo "error|Data karyawan tidak ditemukan.|user";

            return;
        }


        /*
    |--------------------------------------------------------------------------
    | NORMALISASI JABATAN
    |--------------------------------------------------------------------------
    */

        $jabatan = strtolower(
            trim($karyawan->jabatan ?? '')
        );


        /*
    |--------------------------------------------------------------------------
    | CEK APAKAH SATPAM
    |--------------------------------------------------------------------------
    */

        $isSatpam = ($jabatan === 'satpam');


        /*
    |--------------------------------------------------------------------------
    | CARI PRESENSI YANG MASIH BERADA DALAM PERIODE AKTIF
    |--------------------------------------------------------------------------
    |
    | PERHATIAN:
    |
    | Kita TIDAK menggunakan:
    |
    |     whereNull('jam_out')
    |
    | karena meskipun jam_out sudah terisi, user masih boleh
    | melakukan Absen Pulang kembali sampai batas waktu.
    |
    */


        $presensiAktif = null;


        /*
    |--------------------------------------------------------------------------
    | SATPAM
    |--------------------------------------------------------------------------
    */

        if ($isSatpam) {

            $presensiAktif = DB::table('presensi')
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
                    )


                        /*
                    |--------------------------------------------------------------------------
                    | ATAU PRESENSI SHIFT 24 KEMARIN
                    |--------------------------------------------------------------------------
                    */

                        ->orWhere(function ($query) use ($kemarin) {

                            $query->where(
                                'tgl_presensi',
                                $kemarin
                            )
                                ->where(
                                    'shift',
                                    24
                                );
                        });
                })
                ->orderBy('tgl_presensi', 'desc')
                ->orderBy('id', 'desc')
                ->first();
        } else {

            /*
        |--------------------------------------------------------------------------
        | PEGAWAI BIASA
        |--------------------------------------------------------------------------
        |
        | Pegawai biasa hanya memiliki periode aktif pada tanggal
        | mereka melakukan Absen Masuk.
        |
        */

            $presensiAktif = DB::table('presensi')
                ->where('nik', $nik)
                ->where(
                    'tgl_presensi',
                    $hariini
                )
                ->orderBy('id', 'desc')
                ->first();
        }


        /*
    |--------------------------------------------------------------------------
    | JIKA ADA PRESENSI
    |--------------------------------------------------------------------------
    */

        if ($presensiAktif) {

            $shiftAktif = (int) $presensiAktif->shift;


            /*
        |--------------------------------------------------------------------------
        | TENTUKAN BATAS ABSEN PULANG
        |--------------------------------------------------------------------------
        */

            if ($shiftAktif === 24) {

                /*
            |--------------------------------------------------------------------------
            | SHIFT 24
            |--------------------------------------------------------------------------
            |
            | Contoh:
            |
            | Absen masuk:
            | 15 Agustus 07:00
            |
            | Batas pulang:
            | 16 Agustus 23:59:59
            |
            */

                $tanggalBatasPulang = date(
                    "Y-m-d",
                    strtotime(
                        $presensiAktif->tgl_presensi . " +1 day"
                    )
                );
            } else {

                /*
            |--------------------------------------------------------------------------
            | SHIFT 12
            |--------------------------------------------------------------------------
            |
            | Contoh:
            |
            | Absen masuk:
            | 15 Agustus 07:00
            |
            | Batas pulang:
            | 15 Agustus 23:59:59
            |
            */

                $tanggalBatasPulang =
                    $presensiAktif->tgl_presensi;
            }


            /*
        |--------------------------------------------------------------------------
        | TIMESTAMP BATAS PULANG
        |--------------------------------------------------------------------------
        */

            $batasPulang = strtotime(
                $tanggalBatasPulang . " 23:59:59"
            );


            /*
        |--------------------------------------------------------------------------
        | CEK APAKAH MASIH DALAM PERIODE ABSEN PULANG
        |--------------------------------------------------------------------------
        */

            if ($sekarangTimestamp <= $batasPulang) {

                /*
            |--------------------------------------------------------------------------
            | MASIH DALAM PERIODE ABSEN PULANG
            |--------------------------------------------------------------------------
            |
            | WALAU jam_out SUDAH TERISI,
            | USER MASIH BOLEH MELAKUKAN ABSEN PULANG LAGI.
            |
            */


                /*
            |--------------------------------------------------------------------------
            | NAMA FILE FOTO
            |--------------------------------------------------------------------------
            */

                $fileName =
                    $nik .
                    "-" .
                    $presensiAktif->tgl_presensi .
                    "-out.png";


                $file =
                    $folderPath .
                    $fileName;


                /*
            |--------------------------------------------------------------------------
            | DATA ABSEN PULANG
            |--------------------------------------------------------------------------
            |
            | Data lama akan diperbarui dengan data terbaru.
            |
            */

                $data_pulang = [

                    /*
                | Tanggal aktual melakukan absen pulang
                */

                    'tgl_out' => $hariini,


                    /*
                | Jam terbaru
                */

                    'jam_out' => $jam,


                    /*
                | Foto terbaru
                */

                    'foto_out' => $fileName,


                    /*
                | Lokasi terbaru
                */

                    'lokasi_out' => $lokasi

                ];


                /*
            |--------------------------------------------------------------------------
            | UPDATE RECORD
            |--------------------------------------------------------------------------
            */

                $update = DB::table('presensi')
                    ->where(
                        'id',
                        $presensiAktif->id
                    )
                    ->update($data_pulang);


                /*
            |--------------------------------------------------------------------------
            | BERHASIL
            |--------------------------------------------------------------------------
            */

                if ($update) {

                    /*
                |--------------------------------------------------------------------------
                | SIMPAN FOTO
                |--------------------------------------------------------------------------
                */

                    Storage::disk('public')->put(
                        $file,
                        $image_base64
                    );


                    echo "success|Absen Pulang Berhasil, Hati-hati dijalan!|out";
                } else {

                    echo "error|Maaf Gagal Absen Pulang, Hubungi SubbagUmum!|out";
                }


                return;
            }


            /*
        |--------------------------------------------------------------------------
        | BATAS PULANG SUDAH BERAKHIR
        |--------------------------------------------------------------------------
        |
        | Jika sampai sini berarti:
        |
        | Shift 12:
        |   sudah lewat 23:59:59 tanggal masuk
        |
        | Shift 24:
        |   sudah lewat 23:59:59 hari berikutnya
        |
        | Maka user BOLEH melakukan Absen Masuk kembali.
        |
        */
        }


        /*
    |--------------------------------------------------------------------------
    | TENTUKAN SHIFT UNTUK ABSEN MASUK BARU
    |--------------------------------------------------------------------------
    */

        $isSatpam = in_array(strtolower(trim($karyawan->jabatan)), [
            'satpam',
            'petugas keamanan',
        ]);

        $jabatan = strtolower(trim($karyawan->jabatan));

        if ($isSatpam) {

            /*
    |--------------------------------------------------------------------------
    | SATPAM
    |--------------------------------------------------------------------------
    | Satpam dapat memilih shift 12 atau 24 jam.
    */

            $shift = (int) $request->shift;

            if (!in_array($shift, [12, 24])) {

                return response(
                    'error|Silakan pilih shift 12 jam atau 24 jam terlebih dahulu.'
                );
            }
        } elseif (
            $jabatan === 'magang/pkl' ||
            $jabatan === 'pengarah layanan'
        ) {

            /*
    |--------------------------------------------------------------------------
    | MAGANG/PKL + PENGARAH LAYANAN
    |--------------------------------------------------------------------------
    | Keduanya memiliki target kerja 9 jam.
    */

            $shift = 9;
        } else {

            /*
    |--------------------------------------------------------------------------
    | TEKNISI/OB + PENGELOLA KEUANGAN + LAINNYA
    |--------------------------------------------------------------------------
    */

            $shift = 12;
        }


        /*
    |--------------------------------------------------------------------------
    | ABSEN MASUK BARU
    |--------------------------------------------------------------------------
    |
    | Jika periode presensi sebelumnya sudah selesai,
    | user boleh membuat record presensi baru.
    |
    */


        /*
    |--------------------------------------------------------------------------
    | NAMA FILE FOTO MASUK
    |--------------------------------------------------------------------------
    */

        $fileName =
            $nik .
            "-" .
            $hariini .
            "-in.png";


        $file =
            $folderPath .
            $fileName;


        /*
    |--------------------------------------------------------------------------
    | DATA ABSEN MASUK
    |--------------------------------------------------------------------------
    */

        $data = [

            'nik' =>
            $nik,

            'tgl_presensi' =>
            $hariini,

            'jam_in' =>
            $jam,

            'foto_in' =>
            $fileName,

            'lokasi_in' =>
            $lokasi,

            'shift' =>
            $shift

        ];


        /*
    |--------------------------------------------------------------------------
    | INSERT PRESENSI BARU
    |--------------------------------------------------------------------------
    */

        $simpan = DB::table('presensi')
            ->insert($data);


        /*
    |--------------------------------------------------------------------------
    | HASIL INSERT
    |--------------------------------------------------------------------------
    */

        if ($simpan) {

            /*
        |--------------------------------------------------------------------------
        | SIMPAN FOTO ABSEN MASUK
        |--------------------------------------------------------------------------
        */

            Storage::disk('public')->put(
                $file,
                $image_base64
            );
            echo "success|Absen Masuk Berhasil, Selamat Bekerja!|in";
        } else {
            echo "error|Maaf Gagal Absen, Hubungi SubbagUmum!|in";
        }
    }
    //Menghitung Jarak
    public function distance($lat1, $lon1, $lat2, $lon2)
    {
        $theta = $lon1 - $lon2;
        $miles = (sin(deg2rad($lat1)) * sin(deg2rad($lat2))) + (cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta)));
        $miles = acos($miles);
        $miles = rad2deg($miles);
        $miles = $miles * 60 * 1.1515;
        $feet = $miles * 5280;
        $yards = $feet / 3;
        $kilometers = $miles * 1.609344;
        $meters = $kilometers * 1000;
        return compact('meters');
    }
    public function editprofile()
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $karyawan = DB::table('karyawan')->where('nik', $nik)->first();
        return view('presensi.editprofile', compact('karyawan'));
    }
    public function updateprofile(Request $request)
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $karyawan = DB::table('karyawan')
            ->where('nik', $nik)
            ->first();
        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'no_hp' => $request->no_hp
        ];
        // Password
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        // Upload Foto
        if ($request->hasFile('foto')) {
            $foto = $nik . '.' . $request->foto->getClientOriginalExtension();
            Storage::disk('public')->putFileAs(
                'uploads/karyawan',
                $request->file('foto'),
                $foto
            );

            $data['foto'] = $foto;
        }

        DB::table('karyawan')
            ->where('nik', $nik)
            ->update($data);

        return back()->with(
            'success',
            'Profil berhasil diperbarui'
        );
    }

    public function histori()
    {
        $namabulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        return view('presensi.histori', compact('namabulan'));
    }

    public function gethistori(Request $request)
    {
        $bulan = $request->bulan;

        $tahun = $request->tahun;

        $nik = Auth::guard('karyawan')->user()->nik;


        /*
    |--------------------------------------------------------------------------
    | AMBIL DATA HISTORI
    |--------------------------------------------------------------------------
    */

        $histori = DB::table('presensi')
            ->whereRaw(
                'MONTH(tgl_presensi)=?',
                [$bulan]
            )
            ->whereRaw(
                'YEAR(tgl_presensi)=?',
                [$tahun]
            )
            ->where(
                'nik',
                $nik
            )
            ->orderBy(
                'tgl_presensi',
                'desc'
            )
            ->get();


        /*
    |--------------------------------------------------------------------------
    | HITUNG JAM KERJA SETIAP RECORD
    |--------------------------------------------------------------------------
    */

        foreach ($histori as $d) {

            /*
        |--------------------------------------------------------------------------
        | DEFAULT
        |--------------------------------------------------------------------------
        */

            $d->jamKerja = 0;

            $d->menitKerja = 0;

            $d->statusJam = false;

            $d->kurangJam = 0;

            $d->kurangMenit = 0;


            /*
        |--------------------------------------------------------------------------
        | JIKA SUDAH ABSEN PULANG
        |--------------------------------------------------------------------------
        */

            if (
                $d->jam_in != null &&
                $d->jam_out != null &&
                $d->tgl_out != null
            ) {

                /*
            |--------------------------------------------------------------------------
            | DATETIME MASUK
            |--------------------------------------------------------------------------
            */

                $datetimeMasuk = strtotime(
                    $d->tgl_presensi
                        . ' '
                        . $d->jam_in
                );


                /*
            |--------------------------------------------------------------------------
            | DATETIME PULANG
            |--------------------------------------------------------------------------
            */

                $datetimePulang = strtotime(
                    $d->tgl_out
                        . ' '
                        . $d->jam_out
                );


                /*
            |--------------------------------------------------------------------------
            | TOTAL MENIT KERJA
            |--------------------------------------------------------------------------
            */

                $totalMenitKerja = floor(
                    ($datetimePulang - $datetimeMasuk) / 60
                );


                /*
            |--------------------------------------------------------------------------
            | CEGAH NILAI NEGATIF
            |--------------------------------------------------------------------------
            */

                if ($totalMenitKerja < 0) {

                    $totalMenitKerja = 0;
                }


                /*
            |--------------------------------------------------------------------------
            | KONVERSI JAM DAN MENIT
            |--------------------------------------------------------------------------
            */

                $d->jamKerja = intdiv(
                    $totalMenitKerja,
                    60
                );

                $d->menitKerja =
                    $totalMenitKerja % 60;


                /*
            |--------------------------------------------------------------------------
            | TARGET SESUAI SHIFT
            |--------------------------------------------------------------------------
            */

                if (strtolower(trim($d->jabatan ?? '')) === 'magang/pkl') {

                    $targetMenit = 9 * 60;
                } elseif ((int) $d->shift === 24) {

                    $targetMenit = 24 * 60;
                } else {

                    $targetMenit = 12 * 60;
                }
                /*
            |--------------------------------------------------------------------------
            | STATUS JAM KERJA
            |--------------------------------------------------------------------------
            */

                if (
                    $totalMenitKerja >= $targetMenit
                ) {

                    $d->statusJam = true;

                    $d->kurangJam = 0;

                    $d->kurangMenit = 0;
                } else {

                    $d->statusJam = false;


                    /*
                |--------------------------------------------------------------------------
                | HITUNG KEKURANGAN
                |--------------------------------------------------------------------------
                */

                    $selisihKurang =
                        $targetMenit - $totalMenitKerja;


                    $d->kurangJam = intdiv(
                        $selisihKurang,
                        60
                    );


                    $d->kurangMenit =
                        $selisihKurang % 60;
                }
            }
        }


        /*
    |--------------------------------------------------------------------------
    | TAMPILKAN HISTORI
    |--------------------------------------------------------------------------
    */

        return view(
            'presensi.gethistori',
            compact('histori')
        );
    }

    public function izin()
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $dataizin = DB::table('pengajuan_izin')->where('nik', $nik)->get();
        return view('presensi.izin', compact('dataizin'));
    }

    public function buatizin()
    {
        return view('presensi.buatizin');
    }

    public function storeizin(Request $request)
    {
        // Ambil NIK karyawan yang sedang login
        $nik = Auth::guard('karyawan')->user()->nik;


        // =========================================================
        // VALIDASI DATA
        // =========================================================

        $request->validate([

            'tgl_izin' => 'required|date',

            'tgl_selesai' => 'required|date|after_or_equal:tgl_izin',

            'status' => 'required',

            'keterangan' => 'required|string|max:255',

        ]);


        // =========================================================
        // SIMPAN DATA
        // =========================================================

        $data = [

            'nik' => $nik,

            'tgl_izin' => $request->tgl_izin,

            'tgl_selesai' => $request->tgl_selesai,

            'status' => $request->status,

            'keterangan' => $request->keterangan,

            'status_approved' => 0,

        ];


        $simpan = DB::table('pengajuan_izin')->insert($data);


        // =========================================================
        // REDIRECT
        // =========================================================

        if ($simpan) {

            return redirect('/presensi/izin')
                ->with([
                    'success' => 'Pengajuan izin berhasil dikirim.'
                ]);
        } else {

            return redirect('/presensi/izin')
                ->with([
                    'error' => 'Pengajuan izin gagal disimpan.'
                ]);
        }
    }

    public function editizin($id)
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $dataizin = DB::table('pengajuan_izin')
            ->where('id', $id)
            ->where('nik', $nik)
            ->first();
        if (!$dataizin) {
            return redirect('/presensi/izin')
                ->with('error', 'Data pengajuan tidak ditemukan.');
        }
        // Pengajuan yang sudah disetujui tidak boleh diedit
        if ($dataizin->status_approved == 1) {

            return redirect('/presensi/izin')
                ->with('error', 'Pengajuan yang sudah disetujui tidak dapat diubah.');
        }
        return view('presensi.editizin', compact('dataizin'));
    }
    public function updateizin(Request $request, $id)
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $dataizin = DB::table('pengajuan_izin')
            ->where('id', $id)
            ->where('nik', $nik)
            ->first();
        if (!$dataizin) {
            return redirect('/presensi/izin')
                ->with('error', 'Data pengajuan tidak ditemukan.');
        }
        // Tidak boleh mengubah pengajuan yang sudah disetujui
        if ($dataizin->status_approved == 1) {
            return redirect('/presensi/izin')
                ->with('error', 'Pengajuan yang sudah disetujui tidak dapat diubah.');
        }
        // Validasi
        $request->validate([
            'tgl_izin' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_izin',
            'status' => 'required',
            'keterangan' => 'required|string|max:255',
        ]);
        DB::table('pengajuan_izin')
            ->where('id', $id)
            ->where('nik', $nik)
            ->update([
                'tgl_izin' => $request->tgl_izin,
                'tgl_selesai' => $request->tgl_selesai,
                'status' => $request->status,
                'keterangan' => $request->keterangan,

                // Kembali menunggu persetujuan
                'status_approved' => 0,

            ]);

        return redirect('/presensi/izin')
            ->with(
                'success',
                'Pengajuan berhasil diperbarui dan menunggu persetujuan kembali.'
            );
    }

    public function monitoring(Request $request)
    {
        /*
    |--------------------------------------------------------------------------
    | DEFAULT TANGGAL
    |--------------------------------------------------------------------------
    */

        $tanggalDari = $request->tanggal_dari ?? date('Y-m-d');
        $tanggalSampai = $request->tanggal_sampai ?? date('Y-m-d');


        /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

        $search = $request->search;


        /*
    |--------------------------------------------------------------------------
    | FILTER JABATAN
    |--------------------------------------------------------------------------
    */

        $jabatan = $request->jabatan;


        /*
    |--------------------------------------------------------------------------
    | FILTER STATUS
    |--------------------------------------------------------------------------
    */

        $status = $request->status;


        /*
    |--------------------------------------------------------------------------
    | QUERY KARYAWAN + PRESENSI
    |--------------------------------------------------------------------------
    */

        $query = Karyawan::leftJoin('presensi', function ($join) use ($tanggalDari, $tanggalSampai) {

            $join->on(
                'karyawan.nik',
                '=',
                'presensi.nik'
            )
                ->whereBetween(
                    'presensi.tgl_presensi',
                    [
                        $tanggalDari,
                        $tanggalSampai
                    ]
                );
        });


        /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

        if ($search) {

            $query->where(function ($q) use ($search) {

                $q->where(
                    'karyawan.nik',
                    'like',
                    '%' . $search . '%'
                )
                    ->orWhere(
                        'karyawan.nama_lengkap',
                        'like',
                        '%' . $search . '%'
                    );
            });
        }


        /*
    |--------------------------------------------------------------------------
    | FILTER JABATAN
    |--------------------------------------------------------------------------
    */

        if ($jabatan) {

            $query->where(
                'karyawan.jabatan',
                $jabatan
            );
        }


        /*
    |--------------------------------------------------------------------------
    | FILTER STATUS
    |--------------------------------------------------------------------------
    */

        if ($status === 'belum_masuk') {

            $query->whereNull(
                'presensi.jam_in'
            );
        } elseif ($status === 'belum_pulang') {

            $query->whereNotNull(
                'presensi.jam_in'
            )
                ->whereNull(
                    'presensi.jam_out'
                );
        }


        /*
    |--------------------------------------------------------------------------
    | SELECT DATA
    |--------------------------------------------------------------------------
    */

        $query->select(

            'karyawan.nik',

            'karyawan.nama_lengkap',

            'karyawan.jabatan',

            'karyawan.foto',

            'presensi.tgl_presensi',

            'presensi.tgl_out',

            'presensi.jam_in',

            'presensi.jam_out',

            'presensi.shift',

            'presensi.foto_in',

            'presensi.foto_out',

            'presensi.lokasi_in',

            'presensi.lokasi_out'

        );


        /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

        $karyawan = $query

            ->orderBy(
                'karyawan.nama_lengkap'
            )

            ->paginate(10)

            ->withQueryString();


        /*
    |--------------------------------------------------------------------------
    | HITUNG DURASI & JAM KERJA
    |--------------------------------------------------------------------------
    |
    | Shift 12 = target 12 jam
    | Shift 24 = target 24 jam
    |
    */

        $karyawan->getCollection()->transform(function ($item) {

            /*
        |--------------------------------------------------------------------------
        | DEFAULT VALUE
        |--------------------------------------------------------------------------
        */

            $item->target_jam = null;

            $item->durasi_detik = null;

            $item->durasi_kerja = '-';

            $item->status_jam_kerja = '-';

            $item->kelebihan_jam = null;

            $item->kekurangan_jam = null;


            /*
        |--------------------------------------------------------------------------
        | TENTUKAN TARGET JAM BERDASARKAN SHIFT
        |--------------------------------------------------------------------------
        */

            if ((string) $item->shift === '12') {

                $item->target_jam = 12;
            } elseif ((string) $item->shift === '24') {

                $item->target_jam = 24;
            }


            /*
        |--------------------------------------------------------------------------
        | HITUNG HANYA JIKA SUDAH MASUK DAN SUDAH PULANG
        |--------------------------------------------------------------------------
        */

            if (
                $item->tgl_presensi &&
                $item->jam_in &&
                $item->tgl_out &&
                $item->jam_out
            ) {

                try {

                    /*
                |--------------------------------------------------------------------------
                | WAKTU MASUK
                |--------------------------------------------------------------------------
                */

                    $waktuMasuk = Carbon::parse(
                        $item->tgl_presensi .
                            ' ' .
                            $item->jam_in
                    );


                    /*
                |--------------------------------------------------------------------------
                | WAKTU PULANG
                |--------------------------------------------------------------------------
                |
                | Menggunakan tgl_out.
                |
                | Ini sangat penting untuk shift 24 / overnight.
                |
                */

                    $waktuPulang = Carbon::parse(
                        $item->tgl_out .
                            ' ' .
                            $item->jam_out
                    );


                    /*
                |--------------------------------------------------------------------------
                | DURASI DALAM DETIK
                |--------------------------------------------------------------------------
                */

                    $durasiDetik =
                        $waktuPulang->timestamp -
                        $waktuMasuk->timestamp;


                    /*
                |--------------------------------------------------------------------------
                | JIKA TERJADI NILAI NEGATIF
                |--------------------------------------------------------------------------
                */

                    if ($durasiDetik < 0) {

                        $durasiDetik = 0;
                    }


                    $item->durasi_detik =
                        $durasiDetik;


                    /*
                |--------------------------------------------------------------------------
                | KONVERSI DURASI
                |--------------------------------------------------------------------------
                */

                    $jam =
                        floor(
                            $durasiDetik / 3600
                        );


                    $menit =
                        floor(
                            ($durasiDetik % 3600) / 60
                        );


                    /*
                |--------------------------------------------------------------------------
                | FORMAT DURASI
                |--------------------------------------------------------------------------
                */

                    $item->durasi_kerja =
                        sprintf(
                            '%02dj %02dm',
                            $jam,
                            $menit
                        );


                    /*
                |--------------------------------------------------------------------------
                | BANDINGKAN DENGAN TARGET
                |--------------------------------------------------------------------------
                */

                    if ($item->target_jam !== null) {

                        $targetDetik =
                            $item->target_jam * 3600;


                        $selisihDetik =
                            $durasiDetik -
                            $targetDetik;


                        /*
                    |--------------------------------------------------------------------------
                    | MEMENUHI JAM KERJA
                    |--------------------------------------------------------------------------
                    */

                        if ($selisihDetik >= 0) {

                            $lebihJam =
                                floor(
                                    $selisihDetik / 3600
                                );


                            $lebihMenit =
                                floor(
                                    ($selisihDetik % 3600) / 60
                                );


                            $item->status_jam_kerja =
                                'Memenuhi jam kerja';


                            $item->kelebihan_jam =
                                sprintf(
                                    '%02dj %02dm',
                                    $lebihJam,
                                    $lebihMenit
                                );
                        }


                        /*
                    |--------------------------------------------------------------------------
                    | KURANG JAM KERJA
                    |--------------------------------------------------------------------------
                    */ else {

                            $kurangDetik =
                                abs($selisihDetik);


                            $kurangJam =
                                floor(
                                    $kurangDetik / 3600
                                );


                            $kurangMenit =
                                floor(
                                    ($kurangDetik % 3600) / 60
                                );


                            $item->status_jam_kerja =
                                'Kurang jam kerja';


                            $item->kekurangan_jam =
                                sprintf(
                                    '%02dj %02dm',
                                    $kurangJam,
                                    $kurangMenit
                                );
                        }
                    }
                } catch (\Exception $e) {

                    /*
                |--------------------------------------------------------------------------
                | JIKA DATA TANGGAL/JAM TIDAK VALID
                |--------------------------------------------------------------------------
                */

                    $item->durasi_detik = null;

                    $item->durasi_kerja = '-';

                    $item->status_jam_kerja = '-';

                    $item->kelebihan_jam = null;

                    $item->kekurangan_jam = null;
                }
            }


            /*
        |--------------------------------------------------------------------------
        | RETURN DATA
        |--------------------------------------------------------------------------
        */

            return $item;
        });


        /*
    |--------------------------------------------------------------------------
    | DAFTAR JABATAN
    |--------------------------------------------------------------------------
    */

        $daftarJabatan = Karyawan::query()

            ->whereNotNull('jabatan')

            ->where(
                'jabatan',
                '!=',
                ''
            )

            ->select('jabatan')

            ->distinct()

            ->orderBy('jabatan')

            ->pluck('jabatan');


        /*
    |--------------------------------------------------------------------------
    | RINGKASAN
    |--------------------------------------------------------------------------
    */

        $totalKaryawan =
            Karyawan::count();


        /*
    |--------------------------------------------------------------------------
    | SUDAH ABSEN MASUK
    |--------------------------------------------------------------------------
    */

        $sudahAbsen =
            Presensi::whereBetween(
                'tgl_presensi',
                [
                    $tanggalDari,
                    $tanggalSampai
                ]
            )

            ->whereNotNull(
                'jam_in'
            )

            ->distinct('nik')

            ->count('nik');


        /*
    |--------------------------------------------------------------------------
    | BELUM ABSEN MASUK
    |--------------------------------------------------------------------------
    */

        $belumAbsen =
            max(
                $totalKaryawan -
                    $sudahAbsen,
                0
            );


        /*
    |--------------------------------------------------------------------------
    | SELESAI ABSEN
    |--------------------------------------------------------------------------
    */

        $selesaiAbsen =
            Presensi::whereBetween(
                'tgl_presensi',
                [
                    $tanggalDari,
                    $tanggalSampai
                ]
            )

            ->whereNotNull(
                'jam_in'
            )

            ->whereNotNull(
                'jam_out'
            )

            ->distinct('nik')

            ->count('nik');


        /*
    |--------------------------------------------------------------------------
    | BELUM ABSEN PULANG
    |--------------------------------------------------------------------------
    */

        $belumPulang =
            Presensi::whereBetween(
                'tgl_presensi',
                [
                    $tanggalDari,
                    $tanggalSampai
                ]
            )

            ->whereNotNull(
                'jam_in'
            )

            ->whereNull(
                'jam_out'
            )

            ->distinct('nik')

            ->count('nik');


        /*
    |--------------------------------------------------------------------------
    | RETURN VIEW
    |--------------------------------------------------------------------------
    */

        return view(
            'presensi.monitoring',
            compact(

                'karyawan',

                'tanggalDari',

                'tanggalSampai',

                'search',

                'jabatan',

                'status',

                'daftarJabatan',

                'totalKaryawan',

                'sudahAbsen',

                'belumAbsen',

                'selesaiAbsen',

                'belumPulang'

            )
        );
    }
    public function detail($nik, $tanggal)
    {
        $data = Karyawan::leftJoin('presensi', function ($join) use ($tanggal) {
            $join->on('karyawan.nik', '=', 'presensi.nik')
                ->where('presensi.tgl_presensi', $tanggal);
        })
            ->where('karyawan.nik', $nik)
            ->select(
                'karyawan.nik',
                'karyawan.nama_lengkap',
                'karyawan.jabatan',
                'karyawan.foto',
                'presensi.tgl_presensi',
                'presensi.tgl_out',
                'presensi.jam_in',
                'presensi.jam_out',
                'presensi.shift',
                'presensi.foto_in',
                'presensi.foto_out',
                'presensi.lokasi_in',
                'presensi.lokasi_out'
            )
            ->firstOrFail();
        return response()->json($data);
    }
    public function konfigurasiLokasi()
    {
        $lokasi = DB::table('konfigurasi_lokasi')
            ->where('id', 1)
            ->first();

        return view(
            'presensi.konfigurasilokasi',
            compact('lokasi')
        );
    }
    public function updateKonfigurasiLokasi(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'required|integer|min:1|max:10000',
        ]);
        $lokasiKantor =
            $request->latitude . ',' . $request->longitude;
        DB::table('konfigurasi_lokasi')
            ->where('id', 1)
            ->update([
                'lokasi_kantor' => $lokasiKantor,
                'radius' => $request->radius,
            ]);
        return back()->with(
            'success',
            'Konfigurasi lokasi kantor berhasil diperbarui.'
        );
    }
    public function laporan(Request $request)
    {
        /*
    |--------------------------------------------------------------------------
    | FILTER TANGGAL
    |--------------------------------------------------------------------------
    */

        $tanggalDari = $request->tanggal_dari ?? date('Y-m-d');
        $tanggalSampai = $request->tanggal_sampai ?? date('Y-m-d');


        /*
    |--------------------------------------------------------------------------
    | FILTER JABATAN
    |--------------------------------------------------------------------------
    */

        $jabatan = $request->jabatan;


        /*
    |--------------------------------------------------------------------------
    | FILTER KARYAWAN
    |--------------------------------------------------------------------------
    */

        $nik = $request->nik;


        /*
    |--------------------------------------------------------------------------
    | QUERY DATA
    |--------------------------------------------------------------------------
    */

        $query = Karyawan::leftJoin('presensi', function ($join) use (
            $tanggalDari,
            $tanggalSampai
        ) {

            $join->on(
                'karyawan.nik',
                '=',
                'presensi.nik'
            )
                ->whereBetween(
                    'presensi.tgl_presensi',
                    [
                        $tanggalDari,
                        $tanggalSampai
                    ]
                );
        });


        /*
    |--------------------------------------------------------------------------
    | FILTER JABATAN
    |--------------------------------------------------------------------------
    */

        if ($jabatan) {

            $query->where(
                'karyawan.jabatan',
                $jabatan
            );
        }


        /*
    |--------------------------------------------------------------------------
    | FILTER KARYAWAN
    |--------------------------------------------------------------------------
    */

        if ($nik) {

            $query->where(
                'karyawan.nik',
                $nik
            );
        }


        /*
    |--------------------------------------------------------------------------
    | SELECT DATA
    |--------------------------------------------------------------------------
    */

        $query->select(
            'karyawan.nik',
            'karyawan.nama_lengkap',
            'karyawan.jabatan',
            'karyawan.foto',

            'presensi.tgl_presensi',
            'presensi.tgl_out',
            'presensi.jam_in',
            'presensi.jam_out',
            'presensi.shift',

            'presensi.foto_in',
            'presensi.foto_out',

            'presensi.lokasi_in',
            'presensi.lokasi_out'
        );


        /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

        $laporan = $query
            ->orderBy(
                'karyawan.nama_lengkap'
            )
            ->orderBy(
                'presensi.tgl_presensi'
            )
            ->paginate(10)
            ->withQueryString();


        /*
    |--------------------------------------------------------------------------
    | HITUNG DURASI DAN STATUS
    |--------------------------------------------------------------------------
    */

        $laporan->getCollection()->transform(
            function ($item) {

                /*
            |--------------------------------------------------------------------------
            | DEFAULT
            |--------------------------------------------------------------------------
            */

                $item->durasi_detik = null;

                $item->durasi_kerja = '-';

                $item->status_jam_kerja = 'Belum Masuk';

                $item->kekurangan_jam = null;

                $item->kelebihan_jam = null;


                /*
            |--------------------------------------------------------------------------
            | BELUM ABSEN MASUK
            |--------------------------------------------------------------------------
            */

                if (
                    empty($item->tgl_presensi) ||
                    empty($item->jam_in)
                ) {

                    $item->status_jam_kerja =
                        'Belum Masuk';

                    return $item;
                }


                /*
            |--------------------------------------------------------------------------
            | SUDAH MASUK TETAPI BELUM PULANG
            |--------------------------------------------------------------------------
            */

                if (
                    empty($item->tgl_out) ||
                    empty($item->jam_out)
                ) {

                    $item->status_jam_kerja =
                        'Belum Pulang';

                    return $item;
                }


                /*
            |--------------------------------------------------------------------------
            | HITUNG DATETIME
            |--------------------------------------------------------------------------
            */

                try {

                    $waktuMasuk = Carbon::parse(
                        $item->tgl_presensi .
                            ' ' .
                            $item->jam_in
                    );


                    $waktuPulang = Carbon::parse(
                        $item->tgl_out .
                            ' ' .
                            $item->jam_out
                    );


                    /*
                |--------------------------------------------------------------------------
                | HITUNG DURASI
                |--------------------------------------------------------------------------
                */

                    $durasiDetik =
                        $waktuPulang->timestamp -
                        $waktuMasuk->timestamp;


                    /*
                |--------------------------------------------------------------------------
                | CEGAH DURASI NEGATIF
                |--------------------------------------------------------------------------
                */

                    if ($durasiDetik < 0) {

                        $durasiDetik = 0;
                    }


                    $item->durasi_detik =
                        $durasiDetik;


                    /*
                |--------------------------------------------------------------------------
                | KONVERSI DURASI
                |--------------------------------------------------------------------------
                */

                    $jam = floor(
                        $durasiDetik / 3600
                    );

                    $menit = floor(
                        ($durasiDetik % 3600) / 60
                    );


                    /*
                |--------------------------------------------------------------------------
                | FORMAT DURASI
                |--------------------------------------------------------------------------
                */

                    $item->durasi_kerja =
                        sprintf(
                            '%02dj %02dm',
                            $jam,
                            $menit
                        );


                    /*
                |--------------------------------------------------------------------------
                | TARGET JAM KERJA SESUAI SHIFT
                |--------------------------------------------------------------------------
                |
                | Shift 9  = Magang/PKL + Pengarah Layanan
                | Shift 12 = Teknisi/OB + Pengelola Keuangan + Satpam 12 Jam
                | Shift 24 = Satpam 24 Jam
                |
                */

                    if ((int) $item->shift === 24) {

                        $targetDetik = 24 * 3600;
                    } elseif ((int) $item->shift === 9) {

                        $targetDetik = 9 * 3600;
                    } else {

                        $targetDetik = 12 * 3600;
                    }


                    /*
                |--------------------------------------------------------------------------
                | HITUNG SELISIH DENGAN TARGET
                |--------------------------------------------------------------------------
                */

                    $selisihDetik =
                        $durasiDetik -
                        $targetDetik;


                    /*
                |--------------------------------------------------------------------------
                | MEMENUHI JAM KERJA
                |--------------------------------------------------------------------------
                */

                    if ($selisihDetik >= 0) {

                        $lebihJam =
                            floor(
                                $selisihDetik / 3600
                            );

                        $lebihMenit =
                            floor(
                                ($selisihDetik % 3600) / 60
                            );


                        $item->status_jam_kerja =
                            'Memenuhi';


                        $item->kelebihan_jam =
                            sprintf(
                                '%02dj %02dm',
                                $lebihJam,
                                $lebihMenit
                            );


                        $item->kekurangan_jam =
                            null;
                    } else {

                        /*
                    |--------------------------------------------------------------------------
                    | KURANG JAM KERJA
                    |--------------------------------------------------------------------------
                    */

                        $kurangDetik =
                            abs($selisihDetik);


                        $kurangJam =
                            floor(
                                $kurangDetik / 3600
                            );


                        $kurangMenit =
                            floor(
                                ($kurangDetik % 3600) / 60
                            );


                        $item->status_jam_kerja =
                            'Kurang';


                        $item->kekurangan_jam =
                            sprintf(
                                '%02dj %02dm',
                                $kurangJam,
                                $kurangMenit
                            );


                        $item->kelebihan_jam =
                            null;
                    }
                } catch (\Exception $e) {

                    $item->durasi_detik = null;

                    $item->durasi_kerja = '-';

                    $item->status_jam_kerja =
                        'Belum Masuk';

                    $item->kekurangan_jam = null;

                    $item->kelebihan_jam = null;
                }


                return $item;
            }
        );


        /*
    |--------------------------------------------------------------------------
    | DAFTAR JABATAN
    |--------------------------------------------------------------------------
    */

        $daftarJabatan = Karyawan::query()
            ->whereNotNull('jabatan')
            ->where(
                'jabatan',
                '!=',
                ''
            )
            ->select('jabatan')
            ->distinct()
            ->orderBy('jabatan')
            ->pluck('jabatan');


        /*
    |--------------------------------------------------------------------------
    | DAFTAR KARYAWAN
    |--------------------------------------------------------------------------
    */

        $daftarKaryawan = Karyawan::query()
            ->select(
                'nik',
                'nama_lengkap',
                'jabatan'
            )
            ->when(
                $jabatan,
                function ($query) use ($jabatan) {

                    $query->where(
                        'jabatan',
                        $jabatan
                    );
                }
            )
            ->orderBy('nama_lengkap')
            ->get();


        /*
    |--------------------------------------------------------------------------
    | TAMPILKAN VIEW
    |--------------------------------------------------------------------------
    */

        return view(
            'presensi.laporan',
            compact(
                'laporan',
                'tanggalDari',
                'tanggalSampai',
                'jabatan',
                'nik',
                'daftarJabatan',
                'daftarKaryawan'
            )
        );
    }

    public function downloadLaporan(Request $request)
    {
        /*
    |--------------------------------------------------------------------------
    | FILTER LAPORAN
    |--------------------------------------------------------------------------
    */

        $tanggalDari = $request->tanggal_dari ?? date('Y-m-01');

        $tanggalSampai = $request->tanggal_sampai ?? date('Y-m-d');

        $jabatan = $request->jabatan;

        $nik = $request->nik;


        /*
    |--------------------------------------------------------------------------
    | QUERY DATA PRESENSI
    |--------------------------------------------------------------------------
    */

        $query = \App\Models\Karyawan::leftJoin(
            'presensi',
            function ($join) use (
                $tanggalDari,
                $tanggalSampai
            ) {

                $join->on(
                    'karyawan.nik',
                    '=',
                    'presensi.nik'
                )
                    ->whereBetween(
                        'presensi.tgl_presensi',
                        [
                            $tanggalDari,
                            $tanggalSampai
                        ]
                    );
            }
        );


        /*
    |--------------------------------------------------------------------------
    | FILTER JABATAN
    |--------------------------------------------------------------------------
    */

        if ($jabatan) {

            $query->where(
                'karyawan.jabatan',
                $jabatan
            );
        }


        /*
    |--------------------------------------------------------------------------
    | FILTER NIK
    |--------------------------------------------------------------------------
    */

        if ($nik) {

            $query->where(
                'karyawan.nik',
                $nik
            );
        }


        /*
    |--------------------------------------------------------------------------
    | AMBIL DATA
    |--------------------------------------------------------------------------
    */

        $laporan = $query
            ->select(
                'karyawan.nik',
                'karyawan.nama_lengkap',
                'karyawan.jabatan',
                'presensi.tgl_presensi',
                'presensi.tgl_out',
                'presensi.jam_in',
                'presensi.jam_out',
                'presensi.shift'
            )
            ->orderBy(
                'karyawan.nama_lengkap'
            )
            ->orderBy(
                'presensi.tgl_presensi'
            )
            ->get();


        /*
    |--------------------------------------------------------------------------
    | HITUNG DURASI DAN STATUS JAM KERJA
    |--------------------------------------------------------------------------
    */

        $laporan->transform(function ($item) {

            /*
        |--------------------------------------------------------------------------
        | DEFAULT
        |--------------------------------------------------------------------------
        */

            $item->durasi_detik = 0;

            $item->durasi_kerja = '-';

            $item->status_jam_kerja = 'Belum Masuk';

            $item->kekurangan_jam = null;

            $item->kelebihan_jam = null;


            /*
        |--------------------------------------------------------------------------
        | BELUM ABSEN MASUK
        |--------------------------------------------------------------------------
        */

            if (
                empty($item->tgl_presensi) ||
                empty($item->jam_in)
            ) {

                $item->status_jam_kerja =
                    'Belum Masuk';

                return $item;
            }


            /*
        |--------------------------------------------------------------------------
        | SUDAH MASUK TETAPI BELUM PULANG
        |--------------------------------------------------------------------------
        */

            if (
                empty($item->tgl_out) ||
                empty($item->jam_out)
            ) {

                $item->status_jam_kerja =
                    'Belum Pulang';

                return $item;
            }


            /*
        |--------------------------------------------------------------------------
        | HITUNG DURASI
        |--------------------------------------------------------------------------
        */

            try {

                $datetimeMasuk =
                    \Carbon\Carbon::parse(
                        $item->tgl_presensi .
                            ' ' .
                            $item->jam_in
                    );


                $datetimePulang =
                    \Carbon\Carbon::parse(
                        $item->tgl_out .
                            ' ' .
                            $item->jam_out
                    );


                /*
            |--------------------------------------------------------------------------
            | DURASI DALAM DETIK
            |--------------------------------------------------------------------------
            */

                $durasiDetik =
                    $datetimePulang->timestamp -
                    $datetimeMasuk->timestamp;


                /*
            |--------------------------------------------------------------------------
            | CEGAH NILAI NEGATIF
            |--------------------------------------------------------------------------
            */

                if ($durasiDetik < 0) {

                    $durasiDetik = 0;
                }


                $item->durasi_detik =
                    $durasiDetik;


                /*
            |--------------------------------------------------------------------------
            | KONVERSI DURASI
            |--------------------------------------------------------------------------
            */

                $jam =
                    floor(
                        $durasiDetik / 3600
                    );

                $menit =
                    floor(
                        ($durasiDetik % 3600) / 60
                    );


                $item->durasi_kerja =
                    sprintf(
                        '%02dj %02dm',
                        $jam,
                        $menit
                    );


                /*
            |--------------------------------------------------------------------------
            | TARGET JAM KERJA SESUAI SHIFT
            |--------------------------------------------------------------------------
            |
            | Shift 9  = Pengarah Layanan + Magang/PKL
            | Shift 12 = Teknisi/OB dan shift 12 lainnya
            | Shift 24 = Satpam 24 Jam
            |
            */

                if ((int) $item->shift === 24) {

                    $targetDetik =
                        24 * 3600;
                } elseif ((int) $item->shift === 9) {

                    $targetDetik =
                        9 * 3600;
                } else {

                    $targetDetik =
                        12 * 3600;
                }


                /*
            |--------------------------------------------------------------------------
            | HITUNG SELISIH
            |--------------------------------------------------------------------------
            */

                $selisihDetik =
                    $durasiDetik -
                    $targetDetik;


                /*
            |--------------------------------------------------------------------------
            | MEMENUHI JAM KERJA
            |--------------------------------------------------------------------------
            */

                if ($selisihDetik >= 0) {

                    $lebihJam =
                        floor(
                            $selisihDetik / 3600
                        );

                    $lebihMenit =
                        floor(
                            ($selisihDetik % 3600) / 60
                        );


                    $item->status_jam_kerja =
                        'Memenuhi Jam Kerja';


                    $item->kelebihan_jam =
                        sprintf(
                            '+%02dj %02dm',
                            $lebihJam,
                            $lebihMenit
                        );


                    $item->kekurangan_jam =
                        null;
                } else {

                    /*
                |--------------------------------------------------------------------------
                | KURANG JAM KERJA
                |--------------------------------------------------------------------------
                */

                    $kurangDetik =
                        abs($selisihDetik);


                    $kurangJam =
                        floor(
                            $kurangDetik / 3600
                        );


                    $kurangMenit =
                        floor(
                            ($kurangDetik % 3600) / 60
                        );


                    $item->status_jam_kerja =
                        'Kurang';


                    $item->kekurangan_jam =
                        sprintf(
                            '-%02dj %02dm',
                            $kurangJam,
                            $kurangMenit
                        );


                    $item->kelebihan_jam =
                        null;
                }
            } catch (\Exception $e) {

                $item->durasi_detik = 0;

                $item->durasi_kerja = '-';

                $item->status_jam_kerja =
                    'Belum Masuk';

                $item->kekurangan_jam = null;

                $item->kelebihan_jam = null;
            }


            return $item;
        });


        /*
    |--------------------------------------------------------------------------
    | INFORMASI KARYAWAN TERPILIH
    |--------------------------------------------------------------------------
    */

        $karyawanTerpilih = null;

        if ($nik) {

            $karyawanTerpilih =
                \App\Models\Karyawan::where(
                    'nik',
                    $nik
                )->first();
        }


        /*
    |--------------------------------------------------------------------------
    | JUDUL LAPORAN
    |--------------------------------------------------------------------------
    */

        if ($karyawanTerpilih) {

            $judulLaporan =
                'LAPORAN PRESENSI - ' .
                $karyawanTerpilih->nama_lengkap;
        } elseif ($jabatan) {

            $judulLaporan =
                'LAPORAN PRESENSI - ' .
                $jabatan;
        } else {

            $judulLaporan =
                'LAPORAN PRESENSI KARYAWAN';
        }


        /*
    |--------------------------------------------------------------------------
    | INFORMASI PENANDATANGAN
    |--------------------------------------------------------------------------
    */

        $jabatanPenandatangan =
            'Kepala Subbagian Umum dan Kepatuhan Internal';


        /*
    |--------------------------------------------------------------------------
    | GENERATE PDF
    |--------------------------------------------------------------------------
    */

        $pdf =
            \Barryvdh\DomPDF\Facade\Pdf::loadView(
                'presensi.laporan_pdf',
                compact(
                    'laporan',
                    'tanggalDari',
                    'tanggalSampai',
                    'jabatan',
                    'nik',
                    'karyawanTerpilih',
                    'judulLaporan',
                    'jabatanPenandatangan'
                )
            );


        /*
    |--------------------------------------------------------------------------
    | FORMAT KERTAS
    |--------------------------------------------------------------------------
    */

        $pdf->setPaper(
            'A4',
            'landscape'
        );


        /*
    |--------------------------------------------------------------------------
    | NAMA FILE PDF
    |--------------------------------------------------------------------------
    |
    | Format:
    |
    | LapPresensi_Nama_NIK_Jabatan_PeriodPresensi.pdf
    |
    */


        if ($karyawanTerpilih) {

            $namaFile =
                \Illuminate\Support\Str::slug(
                    $karyawanTerpilih->nama_lengkap,
                    '_'
                );

            $nikFile =
                \Illuminate\Support\Str::slug(
                    $karyawanTerpilih->nik,
                    '_'
                );

            $jabatanFile =
                \Illuminate\Support\Str::slug(
                    $karyawanTerpilih->jabatan,
                    '_'
                );

            $periode =
                date(
                    'd-m-Y',
                    strtotime($tanggalDari)
                )
                .
                '_sd_'
                .
                date(
                    'd-m-Y',
                    strtotime($tanggalSampai)
                );


            $namaFile =
                'LapPresensi_' .
                $namaFile .
                '_' .
                $nikFile .
                '_' .
                $jabatanFile .
                '_' .
                $periode .
                '.pdf';
        } else {

            /*
        |--------------------------------------------------------------------------
        | JIKA TIDAK MEMILIH NIK
        |--------------------------------------------------------------------------
        */

            $jabatanFile =
                $jabatan
                ? \Illuminate\Support\Str::slug(
                    $jabatan,
                    '_'
                )
                : 'SemuaJabatan';


            $periode =
                date(
                    'd-m-Y',
                    strtotime($tanggalDari)
                )
                .
                '_sd_'
                .
                date(
                    'd-m-Y',
                    strtotime($tanggalSampai)
                );


            $namaFile =
                'LapPresensi_' .
                'SemuaKaryawan' .
                '_SemuaNIK' .
                '_' .
                $jabatanFile .
                '_' .
                $periode .
                '.pdf';
        }


        /*
    |--------------------------------------------------------------------------
    | DOWNLOAD PDF
    |--------------------------------------------------------------------------
    */

        return $pdf->download(
            $namaFile
        );
    }

    public function persetujuanIzin(Request $request)
    {
        $status = $request->status ?? 'menunggu';

        $query = DB::table('pengajuan_izin')
            ->join(
                'karyawan',
                'pengajuan_izin.nik',
                '=',
                'karyawan.nik'
            )
            ->select(
                'pengajuan_izin.id',
                'pengajuan_izin.nik',
                'pengajuan_izin.tgl_izin',
                'pengajuan_izin.tgl_selesai',
                'pengajuan_izin.status',
                'pengajuan_izin.keterangan',
                'pengajuan_izin.status_approved',
                'karyawan.nama_lengkap',
                'karyawan.jabatan'
            );


        // ==========================================
        // FILTER STATUS
        // ==========================================

        if ($status == 'menunggu') {

            $query->where(
                'pengajuan_izin.status_approved',
                0
            );
        } elseif ($status == 'disetujui') {

            $query->where(
                'pengajuan_izin.status_approved',
                1
            );
        } elseif ($status == 'ditolak') {

            $query->where(
                'pengajuan_izin.status_approved',
                2
            );
        }


        // ==========================================
        // SEARCH
        // ==========================================

        if ($request->search) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where(
                    'karyawan.nama_lengkap',
                    'like',
                    '%' . $search . '%'
                )

                    ->orWhere(
                        'pengajuan_izin.nik',
                        'like',
                        '%' . $search . '%'
                    );
            });
        }


        $dataizin = $query
            ->orderBy(
                'pengajuan_izin.tgl_izin',
                'desc'
            )
            ->paginate(10)
            ->withQueryString();


        // ==========================================
        // JUMLAH STATUS
        // ==========================================

        $jumlahMenunggu = DB::table('pengajuan_izin')
            ->where('status_approved', 0)
            ->count();

        $jumlahDisetujui = DB::table('pengajuan_izin')
            ->where('status_approved', 1)
            ->count();

        $jumlahDitolak = DB::table('pengajuan_izin')
            ->where('status_approved', 2)
            ->count();


        return view(
            'presensi.persetujuanizin',
            compact(
                'dataizin',
                'status',
                'jumlahMenunggu',
                'jumlahDisetujui',
                'jumlahDitolak'
            )
        );
    }
    public function setujuiIzin($id)
    {
        $dataizin = DB::table('pengajuan_izin')
            ->where('id', $id)
            ->first();

        if (!$dataizin) {

            return redirect()
                ->route('presensi.persetujuanizin')
                ->with(
                    'error',
                    'Data pengajuan tidak ditemukan.'
                );
        }


        // Sudah disetujui
        if ($dataizin->status_approved == 1) {

            return redirect()
                ->route('presensi.persetujuanizin')
                ->with(
                    'error',
                    'Pengajuan sudah disetujui sebelumnya.'
                );
        }


        DB::table('pengajuan_izin')
            ->where('id', $id)
            ->update([
                'status_approved' => 1,
            ]);


        return redirect()
            ->route('presensi.persetujuanizin')
            ->with(
                'success',
                'Pengajuan izin berhasil disetujui.'
            );
    }
    public function tolakIzin($id)
    {
        $dataizin = DB::table('pengajuan_izin')
            ->where('id', $id)
            ->first();

        if (!$dataizin) {

            return redirect()
                ->route('presensi.persetujuanizin')
                ->with(
                    'error',
                    'Data pengajuan tidak ditemukan.'
                );
        }


        // Sudah ditolak
        if ($dataizin->status_approved == 2) {

            return redirect()
                ->route('presensi.persetujuanizin')
                ->with(
                    'error',
                    'Pengajuan sudah ditolak sebelumnya.'
                );
        }


        DB::table('pengajuan_izin')
            ->where('id', $id)
            ->update([
                'status_approved' => 2,
            ]);


        return redirect()
            ->route('presensi.persetujuanizin')
            ->with(
                'success',
                'Pengajuan izin berhasil ditolak.'
            );
    }
}
