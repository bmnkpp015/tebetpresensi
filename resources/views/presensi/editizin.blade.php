@extends('layouts.presensi')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<div class="izin-container">

    <div class="izin-card">

        {{-- HEADER --}}
        <div class="izin-form-header">

            <div class="header-icon">

                <ion-icon name="create-outline"></ion-icon>

            </div>

            <div class="header-text">

                <h2>Edit Pengajuan</h2>

                <p>Perbarui data pengajuan izin/sakit Anda</p>

            </div>

        </div>


        {{-- FORM --}}
        <form
            method="POST"
            action="{{ route('presensi.updateizin', $dataizin->id) }}"
            id="formEditIzin">

            @csrf

            @method('PUT')


            {{-- ================= TANGGAL MULAI ================= --}}
            <div class="modern-input">

                <label for="tgl_izin">
                    Tgl Mulai
                </label>

                <div class="input-box">

                    <ion-icon name="calendar-outline"></ion-icon>

                    <input
                        type="text"
                        name="tgl_izin"
                        id="tgl_izin"
                        value="{{ $dataizin->tgl_izin }}"
                        placeholder="Pilih tgl mulai"
                        autocomplete="off"
                        required>

                </div>

            </div>


            {{-- ================= TANGGAL SELESAI ================= --}}
            <div class="modern-input">

                <label for="tgl_selesai">
                    Tgl Selesai
                </label>

                <div class="input-box">

                    <ion-icon name="calendar-outline"></ion-icon>

                    <input
                        type="text"
                        name="tgl_selesai"
                        id="tgl_selesai"
                        value="{{ $dataizin->tgl_selesai }}"
                        placeholder="Pilih tgl selesai"
                        autocomplete="off"
                        required>

                </div>

            </div>


            {{-- ================= JENIS IZIN ================= --}}
            <div class="modern-input">

                <label for="status">
                    Jenis Izin
                </label>

                <div class="input-box select-box">

                    <ion-icon name="document-text-outline"></ion-icon>

                    <select
                        name="status"
                        id="status"
                        required>

                        <option value="">
                            Pilih Jenis
                        </option>

                        <option
                            value="cuti_penting"
                            {{ $dataizin->status == 'cuti_penting' ? 'selected' : '' }}>
                            Izin Cuti Alasan Penting
                        </option>

                        <option
                            value="lupa_absen_masuk"
                            {{ $dataizin->status == 'lupa_absen_masuk' ? 'selected' : '' }}>
                            Izin Lupa Absen Masuk
                        </option>

                        <option
                            value="lupa_absen_pulang"
                            {{ $dataizin->status == 'lupa_absen_pulang' ? 'selected' : '' }}>
                            Izin Lupa Absen Pulang
                        </option>

                        <option
                            value="masuk_terlambar"
                            {{ $dataizin->status == 'masuk_terlambat' ? 'selected' : '' }}>
                            Izin Masuk Terlambat
                        </option>

                        <option
                            value="pulang_lebih_awal"
                            {{ $dataizin->status == 'pulang_lebih_awal' ? 'selected' : '' }}>
                            Izin Pulang Lebih Awal
                        </option>

                        <option
                            value="sakit"
                            {{ $dataizin->status == 'sakit' ? 'selected' : '' }}>
                            Izin Sakit
                        </option>

                        <option
                            value="tukar_jadwal"
                            {{ $dataizin->status == 'tukar_jadwal' ? 'selected' : '' }}>
                            Izin Tukar Jadwal
                        </option>

                        <option
                            value="backup_jaga"
                            {{ $dataizin->status == 'backup_jaga' ? 'selected' : '' }}>
                            Izin Backup Jaga
                        </option>

                        <option
                            value="alasan_sudah_disetujui_suki"
                            {{ $dataizin->status == 'alasan_sudah_disetujui_suki' ? 'selected' : '' }}>
                            Izin Sudah Disetujui SUKI
                        </option>

                    </select>

                    <ion-icon
                        name="chevron-down-outline"
                        class="select-arrow">
                    </ion-icon>

                </div>

            </div>


            {{-- ================= KETERANGAN ================= --}}
            <div class="modern-input">

                <label for="keterangan">
                    Keterangan
                </label>

                <div class="input-box textarea-box">

                    <textarea
                        name="keterangan"
                        id="keterangan"
                        rows="5"
                        placeholder="Masukkan keterangan"
                        required>{{ $dataizin->keterangan }}</textarea>

                </div>

            </div>


            {{-- ================= TOMBOL ================= --}}
            <div class="editizin-actions">

                <a
                    href="{{ url('/presensi/izin') }}"
                    class="btn-cancel-izin">

                    <ion-icon name="arrow-back-outline"></ion-icon>

                    Batal

                </a>


                <button
                    type="submit"
                    class="btn-save-izin">

                    <ion-icon name="save-outline"></ion-icon>

                    Simpan Perubahan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection


@push('myscript')

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {


        // =========================================================
        // DATEPICKER TANGGAL SELESAI
        // =========================================================

        let pickerSelesai = flatpickr("#tgl_selesai", {

            locale: "id",

            dateFormat: "Y-m-d",

            altInput: true,

            altFormat: "d F Y",

            disableMobile: true,

        });


        // =========================================================
        // DATEPICKER TANGGAL MULAI
        // =========================================================

        let pickerMulai = flatpickr("#tgl_izin", {

            locale: "id",

            dateFormat: "Y-m-d",

            altInput: true,

            altFormat: "d F Y",

            disableMobile: true,


            onChange: function(selectedDates) {

                if (selectedDates.length > 0) {

                    // Tanggal selesai minimal sama dengan
                    // tanggal mulai

                    pickerSelesai.set(
                        "minDate",
                        selectedDates[0]
                    );


                    // Jika tanggal selesai sebelumnya
                    // lebih kecil dari tanggal mulai,
                    // maka dikosongkan

                    if (
                        pickerSelesai.selectedDates.length > 0 &&
                        pickerSelesai.selectedDates[0] < selectedDates[0]
                    ) {

                        pickerSelesai.clear();

                    }

                }

            }

        });


        // =========================================================
        // SET MINIMUM TANGGAL SELESAI
        // =========================================================

        if (pickerMulai.selectedDates.length > 0) {

            pickerSelesai.set(
                "minDate",
                pickerMulai.selectedDates[0]
            );

        }


        // =========================================================
        // KONFIRMASI SIMPAN
        // =========================================================

        const form = document.getElementById('formEditIzin');


        form.addEventListener('submit', function(e) {

            e.preventDefault();


            const tglMulai = document.getElementById('tgl_izin').value;

            const tglSelesai = document.getElementById('tgl_selesai').value;


            // Validasi tanggal mulai

            if (tglMulai === "") {

                Swal.fire({

                    title: 'Oops !',

                    text: 'Tanggal mulai harus diisi!',

                    icon: 'warning'

                });

                return;

            }


            // Validasi tanggal selesai

            if (tglSelesai === "") {

                Swal.fire({

                    title: 'Oops !',

                    text: 'Tanggal selesai harus diisi!',

                    icon: 'warning'

                });

                return;

            }


            // Validasi tanggal selesai >= tanggal mulai

            if (tglSelesai < tglMulai) {

                Swal.fire({

                    title: 'Oops !',

                    text: 'Tanggal selesai tidak boleh sebelum tanggal mulai!',

                    icon: 'warning'

                });

                return;

            }


            // Konfirmasi

            Swal.fire({

                title: 'Simpan Perubahan?',

                text: 'Data pengajuan akan diperbarui dan diajukan kembali untuk persetujuan.',

                icon: 'question',

                showCancelButton: true,

                confirmButtonText: 'Ya, Simpan',

                cancelButtonText: 'Batal',

                confirmButtonColor: '#1554b8',

                cancelButtonColor: '#9ca3af'

            }).then((result) => {

                if (result.isConfirmed) {

                    form.submit();

                }

            });

        });


    });
</script>

@endpush
