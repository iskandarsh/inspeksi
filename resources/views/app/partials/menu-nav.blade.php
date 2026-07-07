        <div class="header header-fixed header-auto-show header-logo-app">
            <a href="index.html" class="header-title">Djalaluddin Inspection App</a>
            <a href="#" data-menu="menu-main" class="header-icon header-icon-1"><i class="fas fa-bars"></i></a>
            <a href="#" data-toggle-theme class="header-icon header-icon-2 show-on-theme-dark"><i
                    class="fas fa-sun"></i></a>
            <a href="#" data-toggle-theme class="header-icon header-icon-2 show-on-theme-light"><i
                    class="fas fa-moon"></i></a>
            <a href="#" data-menu="menu-highlights" class="header-icon header-icon-3"><i class="fas fa-brush"></i></a>
        </div>
        <div id="footer-bar" class="footer-bar-5">
            <a href="{{ route('app-index') }}"><i data-feather="heart" data-feather-line="1" data-feather-size="21"
                    data-feather-color="red-dark" data-feather-bg="red-fade-light"></i><span>Profil</span></a>
            <a href="{{ route('app-forms') }}" class="{{Request::is('apps/inspeksi') ? 'active-nav' : ''}}"><i data-feather="image" data-feather-line="1" data-feather-size="21"
                    data-feather-color="green-dark" data-feather-bg="green-fade-light"></i><span>Inspeksi</span></a>
            <a href="{{ route('app-index') }}" class="{{Request::is('apps/home') ? 'active-nav' : ''}}"><i data-feather="home" data-feather-line="1"
                    data-feather-size="21" data-feather-color="blue-dark"
                    data-feather-bg="blue-fade-light"></i><span>Beranda</span></a>
            <a href="{{ route('app-pengaduan-harian') }}" class="{{Request::is('apps/pengaduan-harian') ? 'active-nav' : ''}}"><i data-feather="file" data-feather-line="1" data-feather-size="21"
                    data-feather-color="brown-dark" data-feather-bg="brown-fade-light"></i><span>Laporan</span></a>
            <a href="{{ route('app-profile') }}"><i data-feather="settings" data-feather-line="1" data-feather-size="21"
                    data-feather-color="dark-dark" data-feather-bg="gray-fade-light"></i><span>Pengaturan</span></a>
        </div>