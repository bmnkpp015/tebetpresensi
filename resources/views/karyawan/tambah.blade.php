@extends('layouts.admin.AdminLTEMaster')

@section('content')

{{-- HEADER --}}
<div class="app-content-header">
    <div class="container-fluid">

        <div class="row">

            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Tambah Karyawan</h1>
            </div>

            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end mb-0">

                        <li class="breadcrumb-item">
                            <a href="{{ url('/panel/dashboardadmin') }}">
                                Home
                            </a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ url('/karyawan') }}">
                                Data Karyawan
                            </a>
                        </li>

                        <li class="breadcrumb-item active" aria-current="page">
                            Tambah Karyawan
                        </li>

                    </ol>
                </nav>
            </div>

        </div>

    </div>
</div>


{{-- CONTENT --}}
<div class="app-content">

    <div class="container-fluid">

        <div class="row justify-content-center">

            <div class="col-lg-8 col-xl-7">

                <div class="card card-primary">

                    {{-- CARD HEADER --}}
                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="bi bi-person-plus me-1"></i>
                            Form Tambah Karyawan
                        </h3>

                    </div>


                    {{-- FORM --}}
                    <form
                        action="{{ url('/karyawan/store') }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="card-body">


                            {{-- NIK --}}
                            <div class="mb-3">

                                <label for="nik" class="form-label">
                                    NIK
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    class="form-control @error('nik') is-invalid @enderror"
                                    id="nik"
                                    name="nik"
                                    value="{{ old('nik') }}"
                                    maxlength="16"
                                    placeholder="Masukkan NIK"
                                    autocomplete="off"
                                    required>

                                @error('nik')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>


                            {{-- NAMA LENGKAP --}}
                            <div class="mb-3">

                                <label for="nama_lengkap" class="form-label">
                                    Nama Lengkap
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    class="form-control @error('nama_lengkap') is-invalid @enderror"
                                    id="nama_lengkap"
                                    name="nama_lengkap"
                                    value="{{ old('nama_lengkap') }}"
                                    placeholder="Masukkan nama lengkap"
                                    autocomplete="off"
                                    required>

                                @error('nama_lengkap')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>


                            {{-- JABATAN --}}
                            <div class="mb-3">

                                <label for="jabatan" class="form-label">
                                    Jabatan
                                    <span class="text-danger">*</span>
                                </label>

                                <select
                                    class="form-select @error('jabatan') is-invalid @enderror"
                                    id="jabatan"
                                    name="jabatan"
                                    required>

                                    <option value="">
                                        -- Pilih Jabatan --
                                    </option>

                                    <option
                                        value="Satpam"
                                        {{ old('jabatan') == 'Satpam' ? 'selected' : '' }}>
                                        Satpam
                                    </option>

                                    <option
                                        value="Driver"
                                        {{ old('jabatan') == 'Driver' ? 'selected' : '' }}>
                                        Driver
                                    </option>

                                    <option
                                        value="OB"
                                        {{ old('jabatan') == 'OB' ? 'selected' : '' }}>
                                        Pramubakti
                                    </option>

                                    <option
                                        value="Teknisi"
                                        {{ old('jabatan') == 'Teknisi' ? 'selected' : '' }}>
                                        Teknisi
                                    </option>

                                    <option
                                        value="Pengarah Layanan"
                                        {{ old('jabatan') == 'Pengarah Layanan' ? 'selected' : '' }}>
                                        Pengarah Layanan
                                    </option>

                                    <option
                                        value="Magang/PKL"
                                        {{ old('jabatan') == 'Magang/PKL' ? 'selected' : '' }}>
                                        Magang/PKL
                                    </option>
                                </select>

                                @error('jabatan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>


                            {{-- NOMOR HP --}}
                            <div class="mb-3">

                                <label for="no_hp" class="form-label">
                                    Nomor HP
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    class="form-control @error('no_hp') is-invalid @enderror"
                                    id="no_hp"
                                    name="no_hp"
                                    value="{{ old('no_hp') }}"
                                    maxlength="13"
                                    placeholder="Contoh: 081234567890"
                                    autocomplete="off"
                                    required>

                                @error('no_hp')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>


                            {{-- FOTO --}}
                            <div class="mb-3">

                                <label for="foto" class="form-label">
                                    Foto Karyawan
                                </label>

                                <input
                                    type="file"
                                    class="form-control @error('foto') is-invalid @enderror"
                                    id="foto"
                                    name="foto"
                                    accept=".jpg,.jpeg,.png">

                                <div class="form-text">
                                    Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                                </div>

                                @error('foto')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>


                            {{-- PASSWORD --}}
                            <div class="mb-3">

                                <label for="password" class="form-label">
                                    Password
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    id="password"
                                    name="password"
                                    placeholder="Masukkan password"
                                    autocomplete="new-password"
                                    required>

                                @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>


                        </div>


                        {{-- CARD FOOTER --}}
                        <div class="card-footer">

                            <div class="d-flex justify-content-end gap-2">

                                <a
                                    href="{{ url('/karyawan') }}"
                                    class="btn btn-secondary">

                                    <i class="bi bi-arrow-left me-1"></i>
                                    Batal

                                </a>

                                <button
                                    type="submit"
                                    class="btn btn-primary">

                                    <i class="bi bi-save me-1"></i>
                                    Simpan Karyawan

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- SWEETALERT VALIDASI GAGAL --}}
@if ($errors->any())

<script>
    document.addEventListener('DOMContentLoaded', function() {

        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ $errors->first() }}',
            confirmButtonText: 'OK',
            confirmButtonColor: '#123f91'
        });

    });
</script>

@endif

@endsection