@extends('layouts.presensi')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<div class="izin-container">

    <div class="izin-card">

        <div class="izin-header">

            <div class="izin-icon">
                <ion-icon name="document-text-outline"></ion-icon>
            </div>

            <div>
                <h3>Pengajuan Izin</h3>
                <p>Silakan isi data berikut</p>
            </div>

        </div>


        <form method="POST" action="{{ route('presensi.storeizin') }}" id="frmIzin">


            @csrf


            <!-- =================== TANGGAL MULAI =================== -->

            <div class="modern-input">

                <label>Tgl Mulai</label>

                <div class="input-box">

                    <ion-icon name="calendar-outline"></ion-icon>

                    <input
                        type="text"
                        id="tgl_izin"
                        name="tgl_izin"
                        placeholder="Pilih tgl Mulai"
                        autocomplete="off">

                </div>

            </div>


            <!-- =================== TANGGAL SELESAI =================== -->

            <div class="modern-input">

                <label>Tgl Selesai</label>

                <div class="input-box">

                    <ion-icon name="calendar-outline"></ion-icon>

                    <input
                        type="text"
                        id="tgl_selesai"
                        name="tgl_selesai"
                        placeholder="Pilih tgl Selesai"
                        autocomplete="off">

                </div>

            </div>


            <!-- =================== STATUS =================== -->

            <div class="modern-input">

                <label>Jenis Izin</label>

                <div class="input-box select-box">

                    <ion-icon name="medkit-outline"></ion-icon>

                    <select
                        name="status"
                        id="status">

                        <option value="">Pilih Jenis</option>

                        <option value="cuti_penting">
                            Izin Cuti Alasan Penting
                        </option>

                        <option value="lupa_absen_masuk">
                            Izin Lupa Absen Masuk
                        </option>

                        <option value="lupa_absen_pulang">
                            Izin Lupa Absen Pulang
                        </option>

                        <option value="masuk_terlambat">
                            Izin Masuk Terlambat
                        </option>
                        
                        <option value="pulang_lebih_awal">
                            Izin Pulang Lebih Awal
                        </option>

                        <option value="sakit">
                            Izin Sakit
                        </option>

                        <option value="tukar_jadwal">
                            Izin Tukar Jadwal
                        </option>

                        <option value="backup_jaga">
                            Izin Backup Jaga
                        </option>

                        <option value="alasan_sudah_disetujui_suki">
                            Izin sudah disetujui SUKI
                        </option>

                    </select>

                    <ion-icon
                        name="chevron-down-outline"
                        class="select-arrow">
                    </ion-icon>

                </div>

            </div>


            <!-- =================== KETERANGAN =================== -->

            <div class="modern-input">

                <label>Keterangan</label>

                <textarea
                    id="keterangan"
                    name="keterangan"
                    rows="5"
                    placeholder="Masukkan alasan/keterangan"></textarea>

            </div>


            <!-- =================== BUTTON =================== -->

            <button
                type="submit"
                class="btn-submit-izin">

                <ion-icon name="send-outline"></ion-icon>

                Kirim Pengajuan

            </button>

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


                    // Jika sebelumnya tanggal selesai
                    // lebih kecil dari tanggal mulai,
                    // otomatis dikosongkan.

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
        // VALIDASI FORM
        // =========================================================

        $("#frmIzin").on("submit", function(e) {

            var tgl_izin = $("#tgl_izin").val();
            var tgl_selesai = $("#tgl_selesai").val();
            var status = $("#status").val();
            var keterangan = $("#keterangan").val();

            if (tgl_izin == "") {

                e.preventDefault();

                Swal.fire({
                    title: 'Oops !',
                    text: 'Tanggal mulai harus diisi!',
                    icon: 'warning'
                });

                return;
            }

            if (tgl_selesai == "") {

                e.preventDefault();

                Swal.fire({
                    title: 'Oops !',
                    text: 'Tanggal selesai harus diisi!',
                    icon: 'warning'
                });

                return;
            }

            if (tgl_selesai < tgl_izin) {

                e.preventDefault();

                Swal.fire({
                    title: 'Oops !',
                    text: 'Tanggal selesai tidak boleh sebelum tanggal mulai!',
                    icon: 'warning'
                });

                return;
            }

            if (status == "") {

                e.preventDefault();

                Swal.fire({
                    title: 'Oops !',
                    text: 'Jenis Izin harus diisi!',
                    icon: 'warning'
                });

                return;
            }

            if (keterangan.trim() == "") {

                e.preventDefault();

                Swal.fire({
                    title: 'Oops !',
                    text: 'Keterangan harus diisi!',
                    icon: 'warning'
                });

                return;
            }

            // Jika semua valid:
            // jangan e.preventDefault()
            // biarkan form dikirim secara POST
        });

    });
</script>

@endpush
