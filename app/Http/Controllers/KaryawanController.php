<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class KaryawanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR KARYAWAN
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $search = $request->search;
        $jabatan = $request->jabatan;
        $query = Karyawan::query();
        /*
        |--------------------------------------------------------------------------
        | SEARCHING
        |--------------------------------------------------------------------------
        */
        if ($search) {
            $query->where(function ($q) use ($search) {

                $q->where('nik', 'like', '%' . $search . '%')
                    ->orWhere('nama_lengkap', 'like', '%' . $search . '%')
                    ->orWhere('jabatan', 'like', '%' . $search . '%');
            });
        }
        /*
        |--------------------------------------------------------------------------
        | FILTER JABATAN
        |--------------------------------------------------------------------------
        */
        if ($jabatan) {
            $query->where('jabatan', $jabatan);
        }
        /*
        |--------------------------------------------------------------------------
        | DATA KARYAWAN
        |--------------------------------------------------------------------------
        */
        $karyawan = $query
            ->orderBy('nama_lengkap', 'asc')
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | DAFTAR JABATAN
        |--------------------------------------------------------------------------
        |
        | Jabatan diambil langsung dari database.
        |
        | Jadi apabila terdapat:
        |
        | - Pegawai
        | - PPNPN
        | - Satpam
        | - OB
        | - Magang/PKL
        |
        | semuanya akan otomatis muncul pada filter.
        |
        */

        $daftarJabatan = Karyawan::query()
            ->whereNotNull('jabatan')
            ->where('jabatan', '!=', '')
            ->select('jabatan')
            ->distinct()
            ->orderBy('jabatan', 'asc')
            ->pluck('jabatan');

        return view(
            'karyawan.index',
            compact(
                'karyawan',
                'daftarJabatan',
                'search',
                'jabatan'
            )
        );
    }
    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH KARYAWAN
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('karyawan.tambah');
    }
    /*
    |--------------------------------------------------------------------------
    | FORM EDIT KARYAWAN
    |--------------------------------------------------------------------------
    */
    public function edit($nik)
    {
        $karyawan = Karyawan::findOrFail($nik);

        return view(
            'karyawan.edit',
            compact('karyawan')
        );
    }
    /*
    |--------------------------------------------------------------------------
    | SIMPAN KARYAWAN BARU
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $request->validate(
            [
                'nik' => 'required|string|max:16|unique:karyawan,nik',

                'nama_lengkap' => 'required|string|max:100',

                'jabatan' => 'required|string|max:225',

                'no_hp' => 'required|string|max:13',

                'password' => 'required|string',

                'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ],
            [
                'nik.required' => 'NIK wajib diisi.',
                'nik.max' => 'NIK maksimal 16 karakter.',
                'nik.unique' => 'NIK sudah terdaftar.',

                'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
                'nama_lengkap.max' => 'Nama lengkap maksimal 100 karakter.',

                'jabatan.required' => 'Jabatan wajib diisi.',
                'jabatan.max' => 'Jabatan maksimal 225 karakter.',

                'no_hp.required' => 'Nomor HP wajib diisi.',
                'no_hp.max' => 'Nomor HP maksimal 13 karakter.',

                'password.required' => 'Password wajib diisi.',

                'foto.image' => 'File harus berupa gambar.',
                'foto.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
                'foto.max' => 'Ukuran foto maksimal 2 MB.',
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | UPLOAD FOTO
        |--------------------------------------------------------------------------
        */

        $namaFoto = null;

        if ($request->hasFile('foto')) {

            $file = $request->file('foto');

            $extension = $file->getClientOriginalExtension();

            $namaFoto = Str::random(20) . '.' . $extension;

            $file->move(
                public_path('storage/uploads/karyawan'),
                $namaFoto
            );
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN DATA KARYAWAN
        |--------------------------------------------------------------------------
        */

        Karyawan::create([
            'nik' => $request->nik,
            'nama_lengkap' => $request->nama_lengkap,
            'jabatan' => $request->jabatan,
            'no_hp' => $request->no_hp,
            'foto' => $namaFoto,
            'password' => Hash::make($request->password),
        ]);


        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect('/karyawan')
            ->with(
                'success',
                'Data karyawan berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE KARYAWAN
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $nik)
    {
        $karyawan = Karyawan::findOrFail($nik);


        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $request->validate(
            [
                'nama_lengkap' => 'required|string|max:100',

                'jabatan' => 'required|string|max:225',

                'no_hp' => 'required|string|max:13',

                'password' => 'nullable|string',

                'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ],
            [
                'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
                'nama_lengkap.max' => 'Nama lengkap maksimal 100 karakter.',

                'jabatan.required' => 'Jabatan wajib diisi.',
                'jabatan.max' => 'Jabatan maksimal 225 karakter.',

                'no_hp.required' => 'Nomor HP wajib diisi.',
                'no_hp.max' => 'Nomor HP maksimal 13 karakter.',

                'foto.image' => 'File harus berupa gambar.',
                'foto.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
                'foto.max' => 'Ukuran foto maksimal 2 MB.',
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | UPDATE DATA UTAMA
        |--------------------------------------------------------------------------
        */

        $karyawan->nama_lengkap = $request->nama_lengkap;

        $karyawan->jabatan = $request->jabatan;

        $karyawan->no_hp = $request->no_hp;


        /*
        |--------------------------------------------------------------------------
        | UPDATE FOTO
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('foto')) {

            /*
            |--------------------------------------------------------------------------
            | HAPUS FOTO LAMA
            |--------------------------------------------------------------------------
            */

            if (
                $karyawan->foto &&
                file_exists(
                    public_path(
                        'storage/uploads/karyawan/' .
                            $karyawan->foto
                    )
                )
            ) {

                unlink(
                    public_path(
                        'storage/uploads/karyawan/' .
                            $karyawan->foto
                    )
                );
            }


            /*
            |--------------------------------------------------------------------------
            | SIMPAN FOTO BARU
            |--------------------------------------------------------------------------
            */

            $file = $request->file('foto');

            $extension = $file->getClientOriginalExtension();

            $namaFoto = Str::random(20) . '.' . $extension;

            $file->move(
                public_path('storage/uploads/karyawan'),
                $namaFoto
            );

            $karyawan->foto = $namaFoto;
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE PASSWORD
        |--------------------------------------------------------------------------
        */

        if ($request->filled('password')) {

            $karyawan->password = Hash::make(
                $request->password
            );
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN PERUBAHAN
        |--------------------------------------------------------------------------
        */

        $karyawan->save();


        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect('/karyawan')
            ->with(
                'success',
                'Data karyawan berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS KARYAWAN
    |--------------------------------------------------------------------------
    */

    public function destroy($nik)
    {
        $karyawan = Karyawan::findOrFail($nik);


        /*
        |--------------------------------------------------------------------------
        | HAPUS FOTO
        |--------------------------------------------------------------------------
        */

        if (
            $karyawan->foto &&
            file_exists(
                public_path(
                    'storage/uploads/karyawan/' .
                        $karyawan->foto
                )
            )
        ) {

            unlink(
                public_path(
                    'storage/uploads/karyawan/' .
                        $karyawan->foto
                )
            );
        }


        /*
        |--------------------------------------------------------------------------
        | HAPUS DATA KARYAWAN
        |--------------------------------------------------------------------------
        */

        $karyawan->delete();


        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect('/karyawan')
            ->with(
                'success',
                'Data karyawan berhasil dihapus.'
            );
    }
}
