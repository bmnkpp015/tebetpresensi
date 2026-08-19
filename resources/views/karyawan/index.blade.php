@extends('layouts.admin.AdminLTEMaster')

@section('content')


<!--begin::Content Header-->
<div class="app-content-header">

    <div class="container-fluid">

        <div class="row">

            <div class="col-sm-6">

                <h1 class="mb-0 fs-3">
                    Data Karyawan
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

                        <li class="breadcrumb-item active"
                            aria-current="page">

                            Data Karyawan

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

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="card-title mb-0">
                            Daftar Karyawan
                        </h3>

                    </div>


                    <div>

                        <a
                            href="{{ url('/karyawan/tambah') }}"
                            class="btn btn-primary">

                            <i class="bi bi-plus-circle me-1"></i>

                            Tambah Karyawan

                        </a>

                    </div>

                </div>

            </div>
            <!--end::Card Header-->



            <!--begin::Card Body-->
            <div class="card-body">


                {{-- ================================================= --}}
                {{-- SEARCH & FILTER --}}
                {{-- ================================================= --}}

                <div class="row g-3 mb-3">


                    {{-- SEARCH --}}

                    <div class="col-md-5">

                        <label class="form-label fw-semibold">
                            Cari Karyawan
                        </label>

                        <form
                            action="{{ url('/karyawan') }}"
                            method="GET">

                            <div class="input-group">

                                <span class="input-group-text bg-white">

                                    <i class="bi bi-search"></i>

                                </span>


                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Cari NIK, nama, atau jabatan..."
                                    value="{{ $search ?? '' }}">


                                {{-- Pertahankan filter jabatan --}}

                                @if (!empty($jabatan))

                                <input
                                    type="hidden"
                                    name="jabatan"
                                    value="{{ $jabatan }}">

                                @endif


                                <button
                                    type="submit"
                                    class="btn btn-primary">

                                    <i class="bi bi-search me-1"></i>

                                    Cari

                                </button>

                            </div>

                        </form>

                    </div>



                    {{-- FILTER JABATAN --}}

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Filter Jabatan
                        </label>

                        <form
                            action="{{ url('/karyawan') }}"
                            method="GET">


                            {{-- Pertahankan search --}}

                            @if (!empty($search))

                            <input
                                type="hidden"
                                name="search"
                                value="{{ $search }}">

                            @endif


                            <select
                                name="jabatan"
                                class="form-select"
                                onchange="this.form.submit()">

                                <option value="">
                                    Semua Jabatan
                                </option>


                                @foreach ($daftarJabatan as $item)

                                <option
                                    value="{{ $item }}"
                                    {{ ($jabatan ?? '') == $item ? 'selected' : '' }}>

                                    {{ $item }}

                                </option>

                                @endforeach

                            </select>

                        </form>

                    </div>



                    {{-- RESET --}}

                    <div class="col-md-3 d-flex align-items-end">

                        @if (!empty($search) || !empty($jabatan))

                        <a
                            href="{{ url('/karyawan') }}"
                            class="btn btn-outline-secondary">

                            <i class="bi bi-arrow-counterclockwise me-1"></i>

                            Reset Filter

                        </a>

                        @endif

                    </div>


                </div>


                {{-- ================================================= --}}
                {{-- INFORMASI HASIL PENCARIAN --}}
                {{-- ================================================= --}}

                <div class="d-flex justify-content-between align-items-center mb-3">


                    <div class="text-muted small">

                        Menampilkan

                        <strong>
                            {{ $karyawan->firstItem() ?? 0 }}
                        </strong>

                        sampai

                        <strong>
                            {{ $karyawan->lastItem() ?? 0 }}
                        </strong>

                        dari

                        <strong>
                            {{ $karyawan->total() }}
                        </strong>

                        karyawan


                        {{-- Informasi Search --}}

                        @if (!empty($search))

                        untuk pencarian

                        <strong>
                            "{{ $search }}"
                        </strong>

                        @endif


                        {{-- Informasi Filter --}}

                        @if (!empty($jabatan))

                        dengan jabatan

                        <strong>
                            "{{ $jabatan }}"
                        </strong>

                        @endif

                    </div>


                </div>



                <!--begin::Table-->
                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">


                        <!--begin::Table Header-->
                        <thead class="table-light">

                            <tr>

                                <th style="width: 60px;">
                                    No
                                </th>

                                <th style="width: 90px;">
                                    Foto
                                </th>

                                <th>
                                    NIK
                                </th>

                                <th>
                                    Nama Lengkap
                                </th>

                                <th>
                                    Jabatan
                                </th>

                                <th>
                                    No. HP
                                </th>

                                <th style="width: 150px;">
                                    Aksi
                                </th>

                            </tr>

                        </thead>
                        <!--end::Table Header-->



                        <!--begin::Table Body-->
                        <tbody>


                            @forelse ($karyawan as $item)


                            <tr>


                                {{-- NOMOR --}}

                                <td>

                                    {{ $karyawan->firstItem() + $loop->index }}

                                </td>



                                {{-- FOTO --}}

                                <td class="text-center">

                                    @if ($item->foto)

                                    <img
                                        src="{{ asset('storage/uploads/karyawan/' . $item->foto) }}"
                                        alt="Foto {{ $item->nik }}"
                                        width="55"
                                        height="55"
                                        class="rounded-circle object-fit-cover">

                                    @else

                                    <div
                                        class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center mx-auto"
                                        style="width:55px;height:55px;">

                                        <i class="bi bi-person-fill"></i>

                                    </div>

                                    @endif

                                </td>



                                {{-- NIK --}}

                                <td>

                                    {{ $item->nik }}

                                </td>



                                {{-- NAMA LENGKAP --}}

                                <td>

                                    <strong>
                                        {{ $item->nama_lengkap }}
                                    </strong>

                                </td>



                                {{-- JABATAN --}}

                                <td>


                                    @if ($item->jabatan == 'Satpam')

                                    <span class="badge text-bg-primary">
                                        Satpam
                                    </span>

                                    @elseif ($item->jabatan == 'Driver')

                                    <span class="badge text-bg-secondary">
                                        Driver
                                    </span>

                                    @elseif ($item->jabatan == 'OB')

                                    <span class="badge text-bg-success">
                                        Pramubakti
                                    </span>

                                    @elseif ($item->jabatan == 'Teknisi')

                                    <span class="badge text-bg-warning">
                                        Teknisi
                                    </span>

                                    @elseif ($item->jabatan == 'Pengarah Layanan')

                                    <span class="badge text-bg-info">
                                        Pengarah Layanan
                                    </span>

                                    @elseif ($item->jabatan == 'Magang/PKL')

                                    <span class="badge text-bg-dark">
                                        Magang/PKL
                                    </span>

                                    @else

                                    <span class="badge text-bg-secondary">
                                        {{ $item->jabatan }}
                                    </span>

                                    @endif


                                </td>



                                {{-- NOMOR HP --}}

                                <td>

                                    {{ $item->no_hp }}

                                </td>



                                {{-- AKSI --}}

                                <td>

                                    <div class="d-flex gap-1">


                                        {{-- EDIT --}}

                                        <a
                                            href="{{ url('/karyawan/edit/' . $item->nik) }}"
                                            class="btn btn-sm btn-warning"
                                            title="Edit">

                                            <i class="bi bi-pencil"></i>

                                        </a>



                                        {{-- HAPUS --}}

                                        <form
                                            action="{{ url('/karyawan/' . $item->nik) }}"
                                            method="POST"
                                            class="form-hapus-karyawan">

                                            @csrf

                                            @method('DELETE')


                                            <button
                                                type="button"
                                                class="btn btn-sm btn-danger btn-hapus"
                                                title="Hapus"
                                                data-nik="{{ $item->nik }}"
                                                data-nama="{{ $item->nama_lengkap }}">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>


                                    </div>

                                </td>


                            </tr>


                            @empty


                            <tr>

                                <td
                                    colspan="7"
                                    class="text-center py-4">

                                    <div class="text-muted">

                                        <i class="bi bi-people fs-2 d-block mb-2"></i>


                                        @if (!empty($search) || !empty($jabatan))

                                        Tidak ditemukan data karyawan
                                        yang sesuai dengan pencarian atau filter.

                                        @else

                                        Belum ada data karyawan.

                                        @endif

                                    </div>

                                </td>

                            </tr>


                            @endforelse


                        </tbody>
                        <!--end::Table Body-->


                    </table>

                </div>
                <!--end::Table-->



                {{-- ================================================= --}}
                {{-- PAGINATION --}}
                {{-- ================================================= --}}

                <div class="d-flex justify-content-between align-items-center mt-3">


                    {{-- INFORMASI DATA --}}

                    <div class="text-muted small">

                        Menampilkan

                        <strong>
                            {{ $karyawan->firstItem() ?? 0 }}
                        </strong>

                        sampai

                        <strong>
                            {{ $karyawan->lastItem() ?? 0 }}
                        </strong>

                        dari

                        <strong>
                            {{ $karyawan->total() }}
                        </strong>

                        karyawan

                    </div>



                    {{-- PAGINATION LARAVEL --}}

                    <div>

                        {{ $karyawan->links() }}

                    </div>


                </div>


            </div>
            <!--end::Card Body-->


        </div>
        <!--end::Card-->


    </div>

</div>
<!--end::Content-->



{{-- ========================================================= --}}
{{-- SWEETALERT --}}
{{-- ========================================================= --}}

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



{{-- ========================================================= --}}
{{-- SWEETALERT BERHASIL --}}
{{-- ========================================================= --}}

@if (session('success'))

<script>
    document.addEventListener('DOMContentLoaded', function() {

        Swal.fire({

            icon: 'success',

            title: 'Berhasil!',

            text: @json(session('success')),

            confirmButtonText: 'OK',

            confirmButtonColor: '#123f91'

        });

    });
</script>

@endif



{{-- ========================================================= --}}
{{-- SWEETALERT GAGAL --}}
{{-- ========================================================= --}}

@if (session('error'))

<script>
    document.addEventListener('DOMContentLoaded', function() {

        Swal.fire({

            icon: 'error',

            title: 'Gagal!',

            text: @json(session('error')),

            confirmButtonText: 'OK',

            confirmButtonColor: '#123f91'

        });

    });
</script>

@endif



{{-- ========================================================= --}}
{{-- KONFIRMASI HAPUS --}}
{{-- ========================================================= --}}

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const tombolHapus =
            document.querySelectorAll('.btn-hapus');


        tombolHapus.forEach(function(button) {

            button.addEventListener('click', function() {


                const form =
                    this.closest('.form-hapus-karyawan');


                const nik =
                    this.dataset.nik;


                const nama =
                    this.dataset.nama;


                Swal.fire({

                    title: 'Hapus Karyawan?',

                    text: 'Data ' +
                        nama +
                        ' akan dihapus dari sistem TEPAT.',

                    icon: 'warning',

                    showCancelButton: true,

                    confirmButtonColor: '#d33',

                    cancelButtonColor: '#6c757d',

                    confirmButtonText: 'Ya, Hapus',

                    cancelButtonText: 'Batal'

                }).then((result) => {


                    if (result.isConfirmed) {

                        form.submit();

                    }

                });

            });

        });

    });
</script>


@endsection