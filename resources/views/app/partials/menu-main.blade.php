<div class="menu-header">
    <a href="#" data-toggle-theme class="border-right-0"><i class="fa font-12 color-yellow-dark fa-lightbulb"></i></a>
    {{-- <a href="#" data-menu="menu-highlights" class="border-right-0"><i class="fa font-12 color-green-dark fa-brush"></i></a> --}}
    <a href="#" data-menu="" class="border-right-0"><i class="fa font-12 color-green-dark fa-brush"></i></a>
    <a href="#" data-menu="menu-share" class="border-right-0"><i class="fa font-12 color-red-dark fa-share-alt"></i></a>
    <a href="{{ route('app-profile') }}" class="border-right-0"><i class="fa font-12 color-blue-dark fa-cog"></i></a>
    <a href="#" class="close-menu border-right-0"><i class="fa font-12 color-red-dark fa-times"></i></a>
</div>

<div class="menu-logo text-center">
    <a href="#"><img class="rounded-circle bg-highlight" width="80" src="{{ asset('images/avatars/5s.png') }}"></a>
    <h1 class="pt-3 font-800 font-28 text-uppercase">Djalaluddin Inspection App</h1>
    <p class="font-11 mt-n2">Put a little <span class="color-highlight">color</span> in your life.</p>
</div>

<div class="menu-items mb-4">
    <h5 class="text-uppercase opacity-20 font-12 pl-3">Menu</h5>
    <a id="nav-welcome" href="{{ route('app-index') }}">
        <i data-feather="home" data-feather-line="1" data-feather-size="16" data-feather-color="blue-dark" data-feather-bg="blue-fade-light"></i>
        <span>Beranda</span>
        <em class="badge bg-highlight color-white">Utama</em>
        <i class="fa fa-circle"></i>
    </a>
    {{-- <a id="nav-starters" href="{{ route('app-index') }}">
        <i data-feather="star" data-feather-line="1" data-feather-size="16" data-feather-color="yellow-dark" data-feather-bg="yellow-fade-light"></i>
        <span>Starters</span>
        <i class="fa fa-circle"></i>
    </a>
    <a id="nav-features" href="{{ route('app-index') }}">
        <i data-feather="heart" data-feather-line="1" data-feather-size="16" data-feather-color="red-dark" data-feather-bg="red-fade-light"></i>
        <span>Features</span>
        <i class="fa fa-circle"></i>
    </a> --}}
    <a id="nav-pages" href="{{ route('app-index') }}">
        <i data-feather="file" data-feather-line="1" data-feather-size="16" data-feather-color="brown-dark" data-feather-bg="brown-fade-light"></i>
        <span>Laporan</span>
        <em class="badge bg-warning color-white">Segera Periksa</em>
        <i class="fa fa-circle"></i>
    </a>
    {{-- <a id="nav-media" href="{{ route('app-index') }}">
        <i data-feather="image" data-feather-line="1" data-feather-size="16" data-feather-color="green-dark" data-feather-bg="green-fade-light"></i>
        <span>Inspeksi</span>
        <strong class="badge bg-highlight color-white">4</strong>
        <i class="fa fa-circle"></i>
    </a> --}}
    {{-- <a id="nav-shapes" href="{{ route('app-index') }}">
        <i data-feather="hexagon" data-feather-line="1" data-feather-size="16" data-feather-color="magenta-dark" data-feather-bg="magenta-fade-light"></i>
        <span>Shapes</span>
        <i class="fa fa-circle"></i>
    </a> --}}
    <a href="#" data-submenu="sub-contact">
        <i data-feather="image" data-feather-line="1" data-feather-size="16" data-feather-color="blue-dark" data-feather-bg="blue-fade-light"></i>
        <span>Inspeksi</span>
        <strong class="badge bg-highlight color-white"></strong>
        <i class="fa fa-circle"></i>
    </a>
    <div id="sub-contact" class="submenu">
        <a href="#" id="nav-contact"><i class="fa fa-envelope color-blue2-dark font-16 opacity-50"></i><span>Harian</span><i class="fa fa-circle"></i></a>
        <a href="#"><i class="fa fa-envelope color-blue2-dark font-16 opacity-80"></i><span>Mingguan</span><i class="fa fa-circle"></i></a>
        <a href="#"><i class="fa fa-envelope color-blue2-dark font-16 opacity-100"></i></i><span>Bulanan</span><i class="fa fa-circle"></i></a>
    </div>
    <a id="nav-settings" href="{{ route('app-index') }}">
        <i data-feather="settings" data-feather-line="1" data-feather-size="16" data-feather-color="gray-light" data-feather-bg="gray-fade-light"></i>
        <span>Settings</span>
        <i class="fa fa-circle"></i>
    </a>
    <a href="#" class="close-menu">
        <i data-feather="x" data-feather-line="3" data-feather-size="16" data-feather-color="red-dark" data-feather-bg="red-fade-dark"></i>
        <span>Close</span>
        <i class="fa fa-circle"></i>
    </a>
    <a href="{{ route('app-logout') }}" class="close-menu">
        <i data-feather="x" data-feather-line="3" data-feather-size="16" data-feather-color="red-dark" data-feather-bg="red-fade-dark"></i>
        <span>Logout</span>
        <i class="fa fa-circle"></i>
    </a>
</div>

<div class="text-center">
    <a href="#" class="icon icon-xs mr-1 rounded-s bg-facebook"><i class="fab fa-facebook"></i></a>
    <a href="#" class="icon icon-xs mr-1 rounded-s bg-twitter"><i class="fab fa-twitter"></i></a>
    <a href="#" class="icon icon-xs mr-1 rounded-s bg-instagram"><i class="fab fa-instagram"></i></a>
    <a href="#" class="icon icon-xs mr-1 rounded-s bg-linkedin"><i class="fab fa-linkedin-in"></i></a>
    <a href="#" class="icon icon-xs rounded-s bg-whatsapp"><i class="fab fa-whatsapp"></i></a>
    <p class="mb-0 pt-3 font-10 opacity-30">Copyright <span class="copyright-year"></span> Enabled. All rights reserved</p>
</div>
