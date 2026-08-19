@extends('layouts.presensi')

@section('header')

<style>
    .webcam-capture,
    .webcam-capture video {
        display: inline-block;
        width: 100% !important;
        margin: auto;
        height: auto !important;
        border-radius: 15px;
    }

    #map {
        height: 200px;
        width: 100%;
        border-radius: 12px;
    }
</style>

<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
</script>

@endsection


@section('content')


<!-- ==========================================
     CAMERA
=========================================== -->

<div class="row" style="margin-top: 70px">

    <div class="col">

        <input
            type="hidden"
            id="lokasi">

        <div class="camera-container">

            <div class="webcam-capture"></div>

            <button
                type="button"
                id="switchCamera"
                class="camera-switch">

                <ion-icon name="camera-reverse-outline"></ion-icon>

            </button>

        </div>

    </div>

</div>


<!-- ==========================================
     TOMBOL ABSEN
=========================================== -->

<div class="row mt-1">

    <div class="col px-3">

        @if($status == 'belum_pulang')

        <button
            id="takeabsen"
            class="btn btn-pulang btn-lg w-100">

            <ion-icon name="log-out-outline"></ion-icon>

            Absen Pulang

        </button>


        @elseif($status == 'belum_masuk')

        <button
            id="takeabsen"
            class="btn btn-djp btn-lg w-100">

            <ion-icon name="log-in-outline"></ion-icon>

            Absen Masuk

        </button>


        @else

        <button
            type="button"
            class="btn btn-secondary btn-lg w-100"
            disabled>

            <ion-icon name="checkmark-circle-outline"></ion-icon>

            Presensi Hari Ini Selesai

        </button>

        @endif

    </div>

</div>


<!-- ==========================================
     LOKASI PRESENSI
=========================================== -->

<div class="row mt-3">

    <div class="col px-3">

        <div class="location-card">

            <div class="location-header">

                <div>

                    <h5>

                        <ion-icon name="location-outline"></ion-icon>

                        Lokasi Presensi

                    </h5>

                </div>

                <span class="gps-badge">

                    GPS

                </span>

            </div>


            <div class="map-wrapper">

                <div id="map"></div>

            </div>

        </div>

    </div>

</div>


@endsection


@push('myscript')

<script>
    /*
|--------------------------------------------------------------------------
| WEBCAM
|--------------------------------------------------------------------------
*/

    Webcam.set({

        height: 450,

        width: 640,

        image_format: 'jpeg',

        jpeg_quality: 80

    });


    Webcam.attach('.webcam-capture');


    /*
    |--------------------------------------------------------------------------
    | GPS
    |--------------------------------------------------------------------------
    */

    var lokasi =
        document.getElementById('lokasi');


    if (navigator.geolocation) {

        navigator.geolocation.getCurrentPosition(
            successCallback,
            errorCallback
        );

    } else {

        console.log(
            "Browser tidak mendukung GPS."
        );

    }


    /*
    |--------------------------------------------------------------------------
    | GPS SUCCESS
    |--------------------------------------------------------------------------
    */

    function successCallback(position) {

        /*
        |--------------------------------------------------------------------------
        | SIMPAN LOKASI USER
        |--------------------------------------------------------------------------
        */

        lokasi.value =
            position.coords.latitude +
            "," +
            position.coords.longitude;


        /*
        |--------------------------------------------------------------------------
        | KOORDINAT USER
        |--------------------------------------------------------------------------
        */

        var latitudeUser =
            position.coords.latitude;

        var longitudeUser =
            position.coords.longitude;


        /*
        |--------------------------------------------------------------------------
        | MAP
        |--------------------------------------------------------------------------
        */

        var map =
            L.map('map').setView(
                [
                    latitudeUser,
                    longitudeUser
                ],
                15
            );


        /*
        |--------------------------------------------------------------------------
        | OPEN STREET MAP
        |--------------------------------------------------------------------------
        */

        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,

                attribution: '&copy; OpenStreetMap contributors'
            }
        ).addTo(map);


        /*
        |--------------------------------------------------------------------------
        | LOKASI KANTOR DARI DATABASE
        |--------------------------------------------------------------------------
        */

        var lokasi_kantor =
            "{{ $lokasi_kantor->lokasi_kantor }}";


        var koordinatKantor =
            lokasi_kantor.split(',');


        var latitudeKantor =
            parseFloat(
                koordinatKantor[0]
            );


        var longitudeKantor =
            parseFloat(
                koordinatKantor[1]
            );


        /*
        |--------------------------------------------------------------------------
        | RADIUS KANTOR DARI DATABASE
        |--------------------------------------------------------------------------
        */

        var radiusKantor = {{ $lokasi_kantor -> radius }};


        /*
        |--------------------------------------------------------------------------
        | VALIDASI KOORDINAT KANTOR
        |--------------------------------------------------------------------------
        */

        if (
            isNaN(latitudeKantor) ||
            isNaN(longitudeKantor)
        ) {

            console.error(
                "Koordinat kantor tidak valid:",
                lokasi_kantor
            );

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | MARKER USER
        |--------------------------------------------------------------------------
        */

        var markerUser =
            L.marker([
                latitudeUser,
                longitudeUser
            ])
            .addTo(map)
            .bindPopup(
                '<strong>Lokasi Anda</strong>'
            );


        /*
        |--------------------------------------------------------------------------
        | MARKER KANTOR
        |--------------------------------------------------------------------------
        */

        var markerKantor =
            L.marker([
                latitudeKantor,
                longitudeKantor
            ])
            .addTo(map)
            .bindPopup(
                '<strong>Lokasi Kantor</strong>'
            );


        /*
        |--------------------------------------------------------------------------
        | RADIUS KANTOR
        |--------------------------------------------------------------------------
        */

        var circle =
            L.circle(
                [
                    latitudeKantor,
                    longitudeKantor
                ], {

                    color: 'red',

                    fillColor: '#f03',

                    fillOpacity: 0.20,

                    radius: radiusKantor

                }
            )
            .addTo(map);


        /*
        |--------------------------------------------------------------------------
        | FIT MAP
        |--------------------------------------------------------------------------
        */

        var group =
            L.featureGroup([
                markerUser,
                markerKantor,
                circle
            ]);


        map.fitBounds(
            group.getBounds(), {
                padding: [20, 20]
            }
        );


        /*
        |--------------------------------------------------------------------------
        | PERBAIKI UKURAN MAP
        |--------------------------------------------------------------------------
        */

        setTimeout(
            function() {

                map.invalidateSize();

            },
            500
        );

    }


    /*
    |--------------------------------------------------------------------------
    | GPS ERROR
    |--------------------------------------------------------------------------
    */

    function errorCallback(error) {

        console.log(
            "GPS Error:",
            error
        );


        Swal.fire({

            title: 'GPS Tidak Aktif',

            text: 'Lokasi Anda tidak dapat diperoleh. Silakan aktifkan GPS dan izinkan akses lokasi.',

            icon: 'warning',

            confirmButtonColor: '#0B4DB8'

        });

    }


    /*
    |--------------------------------------------------------------------------
    | TOMBOL ABSEN
    |--------------------------------------------------------------------------
    */

    $("#takeabsen").click(
        function(e) {
            e.preventDefault();

            /*
            |--------------------------------------------------------------------------
            | CEK STATUS ABSEN
            |--------------------------------------------------------------------------
            */

            @if($status == 'belum_masuk')

            /*
            |--------------------------------------------------------------------------
            | SATPAM
            |--------------------------------------------------------------------------
            | Satpam wajib memilih shift 12 atau 24 jam.
            */

            @if(in_array(strtolower(trim($jabatan)), ['satpam', 'petugas keamanan']))

            Swal.fire({
                title: 'Pilih Shift Kerja',
                text: 'Silakan pilih shift kerja Anda sebelum melakukan Absen Masuk.',
                icon: 'question',

                showCancelButton: true,
                showDenyButton: true,

                confirmButtonText: 'Shift 12 Jam',
                denyButtonText: 'Shift 24 Jam',
                cancelButtonText: 'Batal',

                confirmButtonColor: '#0B4DB8',
                denyButtonColor: '#F5B400',
                cancelButtonColor: '#6c757d',

                reverseButtons: true

            }).then((result) => {

                /*
                |--------------------------------------------------------------------------
                | SHIFT 12 JAM
                |--------------------------------------------------------------------------
                */

                if (result.isConfirmed) {

                    prosesAbsen(12);

                }

                /*
                |--------------------------------------------------------------------------
                | SHIFT 24 JAM
                |--------------------------------------------------------------------------
                */
                else if (result.isDenied) {

                    prosesAbsen(24);

                }

            });


            /*
            |--------------------------------------------------------------------------
            | MAGANG / PKL
            |--------------------------------------------------------------------------
            | Magang/PKL otomatis mendapat shift 9 jam.
            */

            @elseif(
                strtolower(trim($jabatan)) === 'magang/pkl' ||
                strtolower(trim($jabatan)) === 'pengarah layanan'
            )

            prosesAbsen(9);

            @else

            prosesAbsen(12);

            @endif


            @elseif($status == 'belum_pulang')

            /*
            |--------------------------------------------------------------------------
            | ABSEN PULANG
            |--------------------------------------------------------------------------
            | Tidak perlu memilih shift lagi.
            | Shift diambil dari data presensi yang sudah tersimpan.
            */

            prosesAbsen(null);


            @else

            Swal.fire({
                title: 'Presensi Selesai',
                text: 'Anda sudah menyelesaikan presensi untuk periode kerja ini.',
                icon: 'info',
                confirmButtonColor: '#0B4DB8'
            });

            @endif
        }
    );


    /*
    |--------------------------------------------------------------------------
    | FUNCTION PROSES ABSEN
    |--------------------------------------------------------------------------
    */

    function prosesAbsen(shift) {

        var image = '';


        /*
        |--------------------------------------------------------------------------
        | CEK GPS
        |--------------------------------------------------------------------------
        */

        var lokasi =
            $("#lokasi").val();


        if (!lokasi) {

            Swal.fire({

                title: 'GPS Belum Siap',

                text: 'Lokasi Anda belum berhasil diperoleh. Silakan aktifkan GPS dan coba lagi.',

                icon: 'warning',

                confirmButtonColor: '#0B4DB8'

            });

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | AMBIL FOTO
        |--------------------------------------------------------------------------
        */

        Webcam.snap(
            function(uri) {

                image = uri;

            }
        );


        /*
        |--------------------------------------------------------------------------
        | AJAX
        |--------------------------------------------------------------------------
        */

        $.ajax({

            type: 'POST',

            url: '/presensi/store',

            data: {

                _token: "{{ csrf_token() }}",

                image: image,

                lokasi: lokasi,

                shift: shift

            },

            cache: false,


            /*
            |--------------------------------------------------------------------------
            | SUCCESS
            |--------------------------------------------------------------------------
            */

            success: function(respond) {

                console.log(
                    "Response:",
                    respond
                );


                var status =
                    respond.split("|");


                /*
                |--------------------------------------------------------------------------
                | ABSEN BERHASIL
                |--------------------------------------------------------------------------
                */

                if (
                    status[0] == "success"
                ) {

                    Swal.fire({

                        title: 'Berhasil!',

                        text: status[1],

                        icon: 'success',

                        confirmButtonColor: '#0B4DB8',

                        allowOutsideClick: false

                    });


                    /*
                    |--------------------------------------------------------------------------
                    | REDIRECT
                    |--------------------------------------------------------------------------
                    */

                    setTimeout(
                        function() {

                            location.href =
                                '/dashboard';

                        },
                        3000
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | ABSEN GAGAL
                |--------------------------------------------------------------------------
                */
                else {

                    /*
                    |--------------------------------------------------------------------------
                    | ERROR SHIFT
                    |--------------------------------------------------------------------------
                    */

                    if (
                        status[2] == "shift"
                    ) {

                        Swal.fire({

                            title: 'Shift Belum Dipilih',

                            text: status[1],

                            icon: 'warning',

                            confirmButtonColor: '#0B4DB8'

                        });

                        return;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | ERROR LAINNYA
                    |--------------------------------------------------------------------------
                    */

                    Swal.fire({

                        title: 'Gagal!',

                        text: status[1],

                        icon: 'error',

                        confirmButtonColor: '#0B4DB8'

                    });

                }

            },


            /*
            |--------------------------------------------------------------------------
            | ERROR AJAX
            |--------------------------------------------------------------------------
            */

            error: function(xhr) {

                console.log(
                    "AJAX Error:",
                    xhr.responseText
                );


                Swal.fire({

                    title: 'Terjadi Kesalahan',

                    text: 'Tidak dapat menghubungi server. Silakan coba lagi.',

                    icon: 'error',

                    confirmButtonColor: '#0B4DB8'

                });

            }

        });

    }
</script>

@endpush