@extends('layouts.presensi')

@section('content')

<div class="row" style="margin-top:4rem">
    <div class="col">
        @php
        $messagesuccess = Session::get('success');
        $messageerror = Session::get('error');
        @endphp

        @if(Session::get('success'))
        <div class="alert alert-success">
            {{ $messagesuccess }}
        </div>
        @endif

        @if(Session::get('error'))
        <div class="alert alert-danger">
            {{ $messageerror }}
        </div>
        @endif
    </div>
</div>

<div class="profile-card">

    <form action="/presensi/{{ $karyawan->nik }}/updateprofile"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="profile-header">

            <div class="profile-image">

                @if($karyawan->foto)
                <img src="{{ asset('storage/uploads/karyawan/'.$karyawan->foto) }}"
                    id="preview"
                    class="profile-avatar">
                @else
                <img src="{{ asset('assets/img/default.png') }}"
                    id="preview"
                    class="profile-avatar">
                @endif

                <label for="fileuploadInput" class="camera-btn">
                    <ion-icon name="camera"></ion-icon>
                </label>

            </div>

            <h3>{{ $karyawan->nama_lengkap }}</h3>

            <span>{{ $karyawan->jabatan }}</span>

        </div>

        <input
            type="file"
            id="fileuploadInput"
            name="foto"
            accept=".jpg,.jpeg,.png"
            hidden>

        <!-- Nama -->

        <div class="modern-input">

            <label>Nama Lengkap</label>

            <div class="input-box">

                <ion-icon name="person-outline"></ion-icon>

                <input
                    type="text"
                    name="nama_lengkap"
                    value="{{ $karyawan->nama_lengkap }}"
                    placeholder="Nama Lengkap">

            </div>

        </div>

        <!-- Nomor HP -->

        <div class="modern-input">

            <label>Nomor HP</label>

            <div class="input-box">

                <ion-icon name="call-outline"></ion-icon>

                <input
                    type="text"
                    name="no_hp"
                    value="{{ $karyawan->no_hp }}"
                    placeholder="Nomor HP">

            </div>

        </div>

        <!-- Password -->

        <div class="modern-input">

            <label>Password Baru</label>

            <div class="input-box">

                <ion-icon name="lock-closed-outline"></ion-icon>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Kosongkan jika tidak diganti">

                <ion-icon
                    name="eye-outline"
                    id="togglePassword"
                    class="password-toggle">
                </ion-icon>

            </div>

        </div>

        <!-- Simpan -->

        <button type="submit" class="btn-update">

            <ion-icon name="save-outline"></ion-icon>

            Simpan Profil

        </button>

        <!-- Logout -->

        <div class="logout-section">

            <a href="javascript:void(0)"
                id="btnLogout"
                class="btn-logout">

                <ion-icon name="log-out-outline"></ion-icon>

                Keluar

            </a>

        </div>

    </form>

</div>

@endsection


@push('myscript')

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('btnLogout').addEventListener('click', function() {

        Swal.fire({

            title: 'Logout',

            html: `
                <div style="font-size:15px;">
                    Apakah Anda yakin ingin keluar dari aplikasi?
                    <br><br>
                    <b>{{ $karyawan->nama_lengkap }}</b> - <b>{{ $karyawan->jabatan }}</b>
                </div>
            `,

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#EF4444',

            cancelButtonColor: '#0B4DBB',

            confirmButtonText: 'Ya, Logout',

            cancelButtonText: 'Batal',

            reverseButtons: true,

            allowOutsideClick: false,

            allowEscapeKey: false

        }).then((result) => {

            if (result.isConfirmed) {

                Swal.fire({

                    icon: 'success',

                    title: 'Logout Berhasil',

                    text: 'Sampai jumpa kembali',

                    timer: 1200,

                    showConfirmButton: false

                }).then(() => {

                    window.location.href = "/proseslogout";

                });

            }

        });

    });
</script>

@endpush