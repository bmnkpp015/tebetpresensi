<!-- ==========================================
        Bottom Navigation
========================================== -->
<div class="bottom-nav">

    <!-- Beranda -->
    <a href="/dashboard"
        class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
        <div class="nav-icon">
            <ion-icon name="home"></ion-icon>
        </div>
        <span>Beranda</span>
    </a>

    <!-- Histori -->
    <a href="/presensi/histori"
        class="nav-item {{ request()->is('presensi/histori*') ? 'active' : '' }}">
        <div class="nav-icon">
            <ion-icon name="time-outline"></ion-icon>
        </div>
        <span>Histori</span>
    </a>

    <!-- Camera -->
    <a href="/presensi/create"
        class="nav-center {{ request()->is('presensi/create') ? 'active-center' : '' }}">
        <div class="camera-button">
            <ion-icon name="camera"></ion-icon>
        </div>
    </a>

    <!-- Izin -->
    <a href="/presensi/izin"
        class="nav-item {{ request()->is('presensi/izin') || request()->is('presensi/buatizin') ? 'active' : '' }}">
        <div class="nav-icon">
            <ion-icon name="document-text-outline"></ion-icon>
        </div>
        <span>Izin</span>
    </a>

    <!-- Akun -->
    <a href="/editprofile"
        class="nav-item {{ request()->is('editprofile*') ? 'active' : '' }}">
        <div class="nav-icon">
            <ion-icon name="person-outline"></ion-icon>
        </div>
        <span>Akun</span>
    </a>

</div>