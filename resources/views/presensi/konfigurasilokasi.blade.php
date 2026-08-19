@extends('layouts.admin.AdminLTEMaster')

@section('title', 'Konfigurasi Lokasi Kantor')

@section('content')

<!-- =========================================================
     LEAFLET CSS
========================================================= -->

<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    /* =========================================================
       LAYOUT
    ========================================================= */

    .konfigurasi-wrapper {
        padding-bottom: 25px;
    }


    /* =========================================================
       PAGE HEADER
    ========================================================= */

    .page-title {
        font-size: 28px;
        font-weight: 600;
        color: #1f2937;
    }

    .page-subtitle {
        color: #6b7280;
        font-size: 14px;
    }


    /* =========================================================
       CARD
    ========================================================= */

    .config-card {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        margin-bottom: 20px;
    }

    .config-card .card-header {
        background: #0d6efd;
        border-bottom: none;
        padding: 13px 18px;
    }

    .config-card .card-header .card-title {
        font-size: 17px;
        font-weight: 500;
        margin: 0;
        color: #ffffff;
    }

    .config-card .card-body {
        padding: 20px;
    }


    /* =========================================================
       FORM
    ========================================================= */

    .form-label-custom {
        font-weight: 500;
        color: #374151;
        margin-bottom: 6px;
    }

    .form-help {
        display: block;
        margin-top: 5px;
        font-size: 12px;
        color: #6b7280;
    }

    .input-group-text {
        background: #f8f9fa;
    }

    .form-group {
        margin-bottom: 18px;
    }


    /* =========================================================
       INFO BOX
    ========================================================= */

    .location-info {
        background: #eef7ff;
        border: 1px solid #cfe8ff;
        border-radius: 8px;
        padding: 13px 15px;
        margin-top: 18px;
    }

    .location-info-title {
        font-weight: 600;
        color: #0d6efd;
        margin-bottom: 8px;
    }

    .location-info ul {
        padding-left: 20px;
        margin-bottom: 0;
    }

    .location-info li {
        font-size: 13px;
        color: #4b5563;
        margin-bottom: 5px;
    }

    .location-info li:last-child {
        margin-bottom: 0;
    }


    /* =========================================================
       MAP
    ========================================================= */

    .map-wrapper {
        position: relative;
        width: 100%;
        overflow: hidden;
    }

    #mapKonfigurasi {
        width: 100%;
        height: 400px;
    }


    /* =========================================================
       MAP STATUS
    ========================================================= */

    .map-status {
        padding: 9px 16px;
        background: #f8f9fa;
        border-top: 1px solid #e5e7eb;
        font-size: 13px;
        color: #6b7280;
    }

    .map-status strong {
        color: #374151;
    }


    /* =========================================================
       MAP LEGEND
    ========================================================= */

    .map-legend {
        padding: 10px 16px;
        background: #ffffff;
        border-top: 1px solid #e5e7eb;
    }

    .legend-item {
        display: flex;
        align-items: center;
        font-size: 13px;
        color: #4b5563;
    }

    .legend-marker {
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #0d6efd;
        margin-right: 7px;
        flex-shrink: 0;
    }

    .legend-radius {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 2px solid #dc3545;
        background: rgba(220, 53, 69, 0.15);
        margin-right: 7px;
        flex-shrink: 0;
    }


    /* =========================================================
       BUTTON
    ========================================================= */

    .btn-save-location {
        padding: 9px 15px;
        font-weight: 500;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 991.98px) {

        #mapKonfigurasi {
            height: 350px;
        }

    }


    @media (max-width: 767.98px) {

        .page-title {
            font-size: 23px;
        }

        .page-subtitle {
            font-size: 13px;
        }

        #mapKonfigurasi {
            height: 320px;
        }

        .config-card .card-body {
            padding: 15px;
        }

        .legend-item {
            margin-bottom: 5px;
        }

    }
</style>

<!-- =========================================================
     PAGE HEADER
========================================================= -->

<div class="content-header">


    <div class="container-fluid">

        <div class="row align-items-center">

            <div class="col-md-7">

                <h1 class="page-title mb-1">

                    <i class="fas fa-map-marker-alt text-primary mr-2"></i>

                    Konfigurasi Lokasi Kantor

                </h1>

                <div class="page-subtitle">

                    Atur titik lokasi dan radius area yang diperbolehkan
                    untuk melakukan presensi.

                </div>

            </div>


            <div class="col-md-5">

                <ol class="breadcrumb float-md-right mt-2">

                    <li class="breadcrumb-item">

                        <a href="{{ url('/dashboard') }}">

                            Dashboard

                        </a>

                    </li>

                    <li class="breadcrumb-item active">

                        Konfigurasi Lokasi

                    </li>

                </ol>

            </div>

        </div>

    </div>


</div>

<!-- =========================================================
     CONTENT
========================================================= -->

<section class="content">


    <div class="container-fluid konfigurasi-wrapper">


        <!-- =================================================
         BACK BUTTON
    ================================================== -->

        


        <!-- =================================================
         SUCCESS MESSAGE
    ================================================== -->

        @if(session('success'))

        <div
            class="alert alert-success alert-dismissible fade show"
            role="alert">

            <i class="fas fa-check-circle mr-1"></i>

            {{ session('success') }}

            <button
                type="button"
                class="close"
                data-dismiss="alert"
                aria-label="Close">

                <span aria-hidden="true">
                    &times;
                </span>

            </button>

        </div>

        @endif


        <!-- =================================================
         VALIDATION ERROR
    ================================================== -->

        @if($errors->any())

        <div
            class="alert alert-danger alert-dismissible fade show"
            role="alert">

            <strong>

                <i class="fas fa-exclamation-triangle mr-1"></i>

                Terjadi kesalahan:

            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                <li>

                    {{ $error }}

                </li>

                @endforeach

            </ul>

            <button
                type="button"
                class="close"
                data-dismiss="alert"
                aria-label="Close">

                <span aria-hidden="true">
                    &times;
                </span>

            </button>

        </div>

        @endif


        <!-- =================================================
         MAIN ROW
    ================================================== -->

        <div class="row">


            <!-- =================================================
             LEFT : CONFIGURATION
        ================================================== -->

            <div class="col-lg-4">

                <div class="card config-card">


                    <!-- CARD HEADER -->

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-cog mr-2"></i>

                            Pengaturan Lokasi

                        </h3>

                    </div>


                    <!-- FORM -->

                    <form
                        method="POST"
                        action="{{ route('konfigurasi.lokasi.update') }}">

                        @csrf


                        <div class="card-body">


                            <!-- =================================
                             LATITUDE
                        ================================== -->

                            <div class="form-group">

                                <label
                                    for="latitude"
                                    class="form-label-custom">

                                    Latitude Kantor

                                </label>


                                <div class="input-group">

                                    <div class="input-group-prepend">

                                        <span class="input-group-text">

                                            <i class="fas fa-arrows-alt-v"></i>

                                        </span>

                                    </div>


                                    <input
                                        type="text"
                                        class="form-control"
                                        id="latitude"
                                        name="latitude"
                                        value="{{ old('latitude', explode(',', $lokasi->lokasi_kantor)[0]) }}"
                                        required>

                                </div>


                                <small class="form-help">

                                    Koordinat lintang lokasi kantor.

                                </small>

                            </div>


                            <!-- =================================
                             LONGITUDE
                        ================================== -->

                            <div class="form-group">

                                <label
                                    for="longitude"
                                    class="form-label-custom">

                                    Longitude Kantor

                                </label>


                                <div class="input-group">

                                    <div class="input-group-prepend">

                                        <span class="input-group-text">

                                            <i class="fas fa-arrows-alt-h"></i>

                                        </span>

                                    </div>


                                    <input
                                        type="text"
                                        class="form-control"
                                        id="longitude"
                                        name="longitude"
                                        value="{{ old('longitude', explode(',', $lokasi->lokasi_kantor)[1]) }}"
                                        required>

                                </div>


                                <small class="form-help">

                                    Koordinat bujur lokasi kantor.

                                </small>

                            </div>


                            <!-- =================================
                             RADIUS
                        ================================== -->

                            <div class="form-group mb-0">

                                <label
                                    for="radius"
                                    class="form-label-custom">

                                    Radius Presensi

                                </label>


                                <div class="input-group">

                                    <input
                                        type="number"
                                        class="form-control"
                                        id="radius"
                                        name="radius"
                                        value="{{ old('radius', $lokasi->radius) }}"
                                        min="1"
                                        max="10000"
                                        required>


                                    <div class="input-group-append">

                                        <span class="input-group-text">

                                            meter

                                        </span>

                                    </div>

                                </div>


                                <small class="form-help">

                                    Area presensi dihitung dari titik
                                    lokasi kantor. Maksimal 10.000 meter.

                                </small>

                            </div>


                            <!-- =================================
                             PETUNJUK
                        ================================== -->

                            <div class="location-info">

                                <div class="location-info-title">

                                    <i class="fas fa-info-circle mr-1"></i>

                                    Petunjuk Penggunaan

                                </div>


                                <ul>

                                    <li>
                                        Geser marker biru pada peta
                                        untuk mengubah lokasi kantor.
                                    </li>

                                    <li>
                                        Latitude dan longitude akan
                                        diperbarui otomatis.
                                    </li>

                                    <li>
                                        Ubah radius untuk memperbesar
                                        atau memperkecil area presensi.
                                    </li>

                                    <li>
                                        Pastikan posisi kantor sudah
                                        benar sebelum menyimpan.
                                    </li>

                                </ul>

                            </div>


                        </div>


                        <!-- =================================
                         FORM FOOTER
                    ================================== -->

                        <div class="card-footer">

                            <button
                                type="submit"
                                class="btn btn-primary btn-block btn-save-location">

                                <i class="fas fa-save mr-1"></i>

                                Simpan Konfigurasi

                            </button>

                        </div>


                    </form>

                </div>

            </div>


            <!-- =================================================
             RIGHT : MAP
        ================================================== -->

            <div class="col-lg-8">

                <div class="card config-card">


                    <!-- CARD HEADER -->

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-map mr-2"></i>

                            Peta Lokasi Kantor

                        </h3>

                    </div>


                    <!-- MAP -->

                    <div class="map-wrapper">

                        <div id="mapKonfigurasi"></div>

                    </div>


                    <!-- STATUS -->

                    <div class="map-status">

                        <i class="fas fa-location-dot text-primary mr-1"></i>

                        Lokasi:

                        <strong id="koordinatStatus">
                            Memuat...
                        </strong>

                        <span class="mx-2">|</span>

                        Radius:

                        <strong id="radiusStatus">
                            Memuat...
                        </strong>

                    </div>


                    <!-- LEGEND -->

                    <div class="map-legend">

                        <div class="row">

                            <div class="col-md-6 mb-2 mb-md-0">

                                <div class="legend-item">

                                    <span class="legend-marker"></span>

                                    <strong class="mr-1">
                                        Marker
                                    </strong>

                                    = Lokasi Kantor

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="legend-item">

                                    <span class="legend-radius"></span>

                                    <strong class="mr-1">
                                        Lingkaran
                                    </strong>

                                    = Radius Presensi

                                </div>

                            </div>

                        </div>

                    </div>


                </div>

            </div>


        </div>

    </div>


</section>

<!-- =========================================================
     LEAFLET JS
========================================================= -->

<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
</script>

<script>
    document.addEventListener(
        'DOMContentLoaded',
        function() {


            /* =====================================================
               ELEMENT
            ===================================================== */

            var latitudeInput =
                document.getElementById('latitude');

            var longitudeInput =
                document.getElementById('longitude');

            var radiusInput =
                document.getElementById('radius');

            var koordinatStatus =
                document.getElementById('koordinatStatus');

            var radiusStatus =
                document.getElementById('radiusStatus');


            /* =====================================================
               NILAI AWAL
            ===================================================== */

            var latitude =
                parseFloat(latitudeInput.value);

            var longitude =
                parseFloat(longitudeInput.value);

            var radius =
                parseInt(radiusInput.value);


            /* =====================================================
               VALIDASI
            ===================================================== */

            if (
                isNaN(latitude) ||
                latitude < -90 ||
                latitude > 90
            ) {

                latitude = -6.2295481;

            }


            if (
                isNaN(longitude) ||
                longitude < -180 ||
                longitude > 180
            ) {

                longitude = 106.8481772;

            }


            if (
                isNaN(radius) ||
                radius <= 0 ||
                radius > 10000
            ) {

                radius = 1500;

            }


            /* =====================================================
               MAP
            ===================================================== */

            var map =
                L.map('mapKonfigurasi')
                .setView(
                    [
                        latitude,
                        longitude
                    ],
                    16
                );


            /* =====================================================
               OPEN STREET MAP
            ===================================================== */

            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,

                    attribution: '&copy; OpenStreetMap contributors'
                }
            ).addTo(map);


            /* =====================================================
               MARKER
            ===================================================== */

            var marker =
                L.marker(
                    [
                        latitude,
                        longitude
                    ], {
                        draggable: true
                    }
                ).addTo(map);


            marker.bindPopup(
                '<strong>Lokasi Kantor</strong><br>' +
                'Geser marker untuk mengubah lokasi.'
            );


            /* =====================================================
               CIRCLE RADIUS
            ===================================================== */

            var circle =
                L.circle(
                    [
                        latitude,
                        longitude
                    ], {
                        radius: radius,

                        color: '#dc3545',

                        weight: 2,

                        fillColor: '#dc3545',

                        fillOpacity: 0.12
                    }
                ).addTo(map);


            /* =====================================================
               UPDATE STATUS
            ===================================================== */

            function updateStatus() {

                koordinatStatus.textContent =
                    latitude.toFixed(7) +
                    ', ' +
                    longitude.toFixed(7);

                radiusStatus.textContent =
                    radius.toLocaleString('id-ID') +
                    ' meter';

            }


            updateStatus();


            /* =====================================================
               MARKER DRAG
            ===================================================== */

            marker.on(
                'dragend',
                function(event) {


                    var posisi =
                        event.target.getLatLng();


                    latitude =
                        posisi.lat;

                    longitude =
                        posisi.lng;


                    latitudeInput.value =
                        latitude.toFixed(7);

                    longitudeInput.value =
                        longitude.toFixed(7);


                    circle.setLatLng(
                        [
                            latitude,
                            longitude
                        ]
                    );


                    updateStatus();


                    marker.openPopup();

                }
            );


            /* =====================================================
               UPDATE RADIUS
            ===================================================== */

            radiusInput.addEventListener(
                'input',
                function() {


                    var radiusBaru =
                        parseInt(this.value);


                    if (
                        !isNaN(radiusBaru) &&
                        radiusBaru > 0 &&
                        radiusBaru <= 10000
                    ) {

                        radius =
                            radiusBaru;


                        circle.setRadius(
                            radius
                        );


                        updateStatus();

                    }

                }
            );


            /* =====================================================
               UPDATE MAP DARI INPUT
            ===================================================== */

            function updateMapFromInput() {


                var lat =
                    parseFloat(
                        latitudeInput.value
                    );


                var lng =
                    parseFloat(
                        longitudeInput.value
                    );


                if (
                    isNaN(lat) ||
                    isNaN(lng)
                ) {

                    return;

                }


                if (
                    lat < -90 ||
                    lat > 90 ||
                    lng < -180 ||
                    lng > 180
                ) {

                    return;

                }


                latitude =
                    lat;

                longitude =
                    lng;


                marker.setLatLng(
                    [
                        latitude,
                        longitude
                    ]
                );


                circle.setLatLng(
                    [
                        latitude,
                        longitude
                    ]
                );


                map.setView(
                    [
                        latitude,
                        longitude
                    ],
                    16
                );


                updateStatus();

            }


            /* =====================================================
               EVENT LATITUDE
            ===================================================== */

            latitudeInput.addEventListener(
                'change',
                updateMapFromInput
            );


            /* =====================================================
               EVENT LONGITUDE
            ===================================================== */

            longitudeInput.addEventListener(
                'change',
                updateMapFromInput
            );


            /* =====================================================
               FIX LEAFLET SIZE
            ===================================================== */

            setTimeout(
                function() {

                    map.invalidateSize();

                },
                500
            );


        }

    );
</script>

@endsection