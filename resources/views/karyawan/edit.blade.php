@extends('layouts.admin.AdminLTEMaster')

@section('content')

<!--begin::Content Header-->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">
                    Edit Karyawan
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

                        <li class="breadcrumb-item">
                            <a href="{{ url('/karyawan') }}">
                                Data Karyawan
                            </a>
                        </li>

                        <li class="breadcrumb-item active" aria-current="page">
                            Edit Karyawan
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!--end::Content Header-->


<!--begin::Content-->
<div class="app-content">
    <div class="container-fluid">

        <!--begin::Card-->
        <div class="card">

            <!--begin::Card Header-->
            <div class="card-header">
                <h3 class="card-title mb-0">
                    Form Edit Karyawan
                </h3>
            </div>
            <!--end::Card Header-->


            <!--begin::Card Body-->
            <div class="card-body">

                <form
                    action="{{ url('/karyawan/update/' . $karyawan->nik) }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')


                    <!--begin::NIK-->
                    <div class="mb-3">
                        <label for="nik" class="form-label">
                            NIK
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="nik"
                            value="{{ $karyawan->nik }}"
                            readonly>

                        <div class="form-text">
                            NIK tidak dapat diubah.
                        </div>
                    </div>
                    <!--end::NIK-->


                    <!--begin::Nama Lengkap-->
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">
                            Nama Lengkap
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="nama_lengkap"
                            id="nama_lengkap"
                            class="form-control @error('nama_lengkap') is-invalid @enderror"
                            value="{{ old('nama_lengkap', $karyawan->nama_lengkap) }}"
                            placeholder="Masukkan nama lengkap">

                        @error('nama_lengkap')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <!--end::Nama Lengkap-->


                    <!--begin::Jabatan-->
                    <div class="mb-3">
                        <label for="jabatan" class="form-label">
                            Jabatan
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            name="jabatan"
                            id="jabatan"
                            class="form-select @error('jabatan') is-invalid @enderror">

                            <option value="">
                                -- Pilih Jabatan --
                            </option>

                            <option
                                value="Satpam"
                                {{ old('jabatan', $karyawan->jabatan) == 'Satpam' ? 'selected' : '' }}>
                                Satpam
                            </option>

                            <option
                                value="Driver"
                                {{ old('jabatan', $karyawan->jabatan) == 'Driver' ? 'selected' : '' }}>
                                Driver
                            </option>

                            <option
                                value="OB"
                                {{ old('jabatan', $karyawan->jabatan) == 'OB' ? 'selected' : '' }}>
                                Pramubakti
                            </option>

                            <option
                                value="Teknisi"
                                {{ old('jabatan', $karyawan->jabatan) == 'Teknisi' ? 'selected' : '' }}>
                                Teknisi
                            </option>

                            <option
                                value="Pengarah Layanan"
                                {{ old('jabatan', $karyawan->jabatan) == 'Pengarah Layanan' ? 'selected' : '' }}>
                                Pengarah Layanan
                            </option>

                            <option
                                value="Magang/PKL"
                                {{ old('jabatan', $karyawan->jabatan) == 'Magang/PKL' ? 'selected' : '' }}>
                                Magang/PKL
                            </option>

                        </select>

                        @error('jabatan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <!--end::Jabatan-->


                    <!--begin::Nomor HP-->
                    <div class="mb-3">
                        <label for="no_hp" class="form-label">
                            Nomor HP
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="no_hp"
                            id="no_hp"
                            class="form-control @error('no_hp') is-invalid @enderror"
                            value="{{ old('no_hp', $karyawan->no_hp) }}"
                            maxlength="13"
                            placeholder="Contoh: 081234567890">

                        @error('no_hp')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <!--end::Nomor HP-->


                    <!--begin::Foto Saat Ini-->
                    <div class="mb-3">
                        <label class="form-label">
                            Foto Saat Ini
                        </label>

                        <div>
                            @if ($karyawan->foto)

                            <img
                                src="{{ asset('storage/uploads/karyawan/' . $karyawan->foto) }}"
                                alt="Foto {{ $karyawan->nik }}"
                                width="120"
                                height="120"
                                class="rounded-circle object-fit-cover border">

                            @else

                            <div
                                class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                style="width:120px;height:120px;">

                                <i class="bi bi-person-fill fs-1"></i>

                            </div>

                            @endif
                        </div>
                    </div>
                    <!--end::Foto Saat Ini-->


                    <!--begin::Foto Baru-->
                    <div class="mb-3">
                        <label for="foto" class="form-label">
                            Ganti Foto
                        </label>

                        <input
                            type="file"
                            name="foto"
                            id="foto"
                            class="form-control @error('foto') is-invalid @enderror"
                            accept=".jpg,.jpeg,.png">

                        <div class="form-text">
                            Kosongkan jika tidak ingin mengganti foto.
                            Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                        </div>

                        @error('foto')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <!--end::Foto Baru-->


                    <!--begin::Password-->
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Password Baru
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password baru">

                        <div class="form-text">
                            Kosongkan jika tidak ingin mengganti password.
                        </div>

                        @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <!--end::Password-->


                    <!--begin::Button-->
                    <div class="d-flex justify-content-end gap-2 mt-4">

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
                            Simpan Perubahan

                        </button>

                    </div>
                    <!--end::Button-->

                </form>

            </div>
            <!--end::Card Body-->

        </div>
        <!--end::Card-->

    </div>
</div>
<!--end::Content-->


{{-- SWEETALERT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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