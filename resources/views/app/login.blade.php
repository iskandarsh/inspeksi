
<!DOCTYPE HTML>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
<title>Djalaluddin Inspection App BootStrap</title>
<link rel="stylesheet" type="text/css" href="{{ asset('styles/bootstrap.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('styles/style.css') }}">
<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900|Roboto:300,300i,400,400i,500,500i,700,700i,900,900i&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ asset('fonts/css/fontawesome-all.min.css') }}">
<link rel="manifest" href="{{ asset('_manifest.json') }}" data-pwa-version="set_in_manifest_and_pwa_js">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('app/icons/icon-192x192.png') }}">
</head>

<body class="theme-light">

<div id="preloader"><div class="spinner-border color-highlight" role="status"></div></div>

<div id="page">

    <!-- header and footer bar go here-->
    <div class="header header-fixed header-auto-show header-logo-app">
        <a href="#" data-back-button class="header-title header-subtitle">Kembali</a>
        <a href="#" data-back-button class="header-icon header-icon-1"><i class="fas fa-arrow-left"></i></a>
        <a href="#" data-toggle-theme class="header-icon header-icon-2 show-on-theme-dark"><i class="fas fa-sun"></i></a>
        <a href="#" data-toggle-theme class="header-icon header-icon-2 show-on-theme-light"><i class="fas fa-moon"></i></a>
        <a href="#" data-menu="menu-highlights" class="header-icon header-icon-3"><i class="fas fa-brush"></i></a>
        <a href="#" data-menu="menu-main" class="header-icon header-icon-4"><i class="fas fa-bars"></i></a>
    </div>
    <div id="footer-bar" class="footer-bar-5">
        <a href="{{ route('app-index') }}"><i data-feather="heart" data-feather-line="1" data-feather-size="21" data-feather-color="red-dark" data-feather-bg="red-fade-light"></i><span>Features</span></a>
        <a href="{{ route('app-forms') }}"><i data-feather="image" data-feather-line="1" data-feather-size="21" data-feather-color="green-dark" data-feather-bg="green-fade-light"></i><span>Media</span></a>
        <a href="{{ route('app-index') }}" class="active-nav"><i data-feather="home" data-feather-line="1" data-feather-size="21" data-feather-color="blue-dark" data-feather-bg="blue-fade-light"></i><span>Home</span></a>
        <a href="{{ route('app-login') }}"><i data-feather="file" data-feather-line="1" data-feather-size="21" data-feather-color="brown-dark" data-feather-bg="brown-fade-light"></i><span>Pages</span></a>
        <a href="{{ route('app-profile') }}"><i data-feather="settings" data-feather-line="1" data-feather-size="21" data-feather-color="dark-dark" data-feather-bg="gray-fade-light"></i><span>Settings</span></a>
    </div>

    <div class="page-content">

        <div class="page-title page-title-small">
            <h2><a href="#" data-back-button><i class="fa fa-arrow-left"></i></a>Sign In</h2>
            <a href="#" data-menu="menu-main" class="bg-fade-highlight-light shadow-xl preload-img" data-src="{{ asset('images/avatars/5s.png') }}"></a>
        </div>
        <div class="card header-card shape-rounded" data-card-height="150">
            <div class="card-overlay bg-highlight opacity-95"></div>
            <div class="card-overlay dark-mode-tint"></div>
            <div class="card-bg preload-img" data-src="{{ asset('images/pictures/20s.jpg') }}"></div>
        </div>
        <form method="POST" id="appLogin" action="/apps/auth/login">
        @csrf
        <div class="card card-style bg-24" data-card-height="cover-card">
            <div class="card-center">
                <div class="ms-5 me-5">
                    <h4 class="text-center color-white font-800 fa-4x">LOGIN</h4>
                    <p class="color-highlight font-12 text-center ">Let's get you into your account</p>
                    <div class="mt-2 mb-0">
                    <div class="input-style input-transparent no-borders has-icon validate-field">
                        <i class="fa fa-user"></i>
                        <input type="text" name="username" class="form-control validate-name" id="form1a" placeholder="Name">
                        <label for="form1a" class="color-blue-dark font-10 mt-1">Name</label>
                        <i class="fa fa-times disabled invalid color-red-dark"></i>
                        <i class="fa fa-check disabled valid color-green-dark"></i>
                        <em>(required)</em>
                    </div>

                    <div class="input-style input-transparent no-borders has-icon validate-field mt-4">
                        <i class="fa fa-lock"></i>
                        <input type="password" name="password" class="form-control validate-password" id="form3a" placeholder="Password">
                        <label for="form3a" class="color-blue-dark font-10 mt-1">Password</label>
                        <i class="fa fa-times disabled invalid color-red-dark"></i>
                        <i class="fa fa-check disabled valid color-green-dark"></i>
                        <em>(required)</em>
                    </div>
                        <div class="row">
                            <div class="col-6 pt-3"><a href="system-forgot-2.html" class="color-white opacity-50 font-10">Recover Account</a></div>
                            <div class="col-6 pt-3 text-end"><a href="system-signup-2.html" class="color-white opacity-50 font-10">Create Account</a></div>
                        </div>

                        <a href="#" onclick="submit()" class="btn btn-m mt-2 mb-4 btn-full bg-green-dark rounded-sm text-uppercase font-900">Login</a>

                        <div class="divider bg-white opacity-10"></div>

                        {{-- <a href="#" class="btn btn-icon rounded-sm btn-m btn-full shadow-l bg-facebook text-uppercase font-900 text-start"><i class="fab fa-facebook-f text-center"></i>Login with Facebook</a>
                        <a href="#" class="btn btn-icon rounded-sm btn-m mt-2 btn-full shadow-l bg-twitter text-uppercase font-900 text-start"><i class="fab fa-twitter text-center"></i>Login with Twitter</a> --}}
                    </div>
                </div>
            </div>
            <div class="card-overlay bg-black opacity-85"></div>
        </div>
        </form>                    
         <script>
            function submit() {
                document.getElementById('appLogin').submit();
            }
         </script>                   
        <!-- footer and footer card-->
        <div class="footer" data-menu-load="{{ route('menu-footer') }}"></div>
        {{-- <div class="footer" data-menu-load="@php Blade::include('app.partials.menu-footer', 'input'); @endphp"></div> --}}
    </div>
    <!-- end of page content-->


    <div id="menu-share"
         class="menu menu-box-bottom menu-box-detached rounded-m"
         data-menu-load="{{ route('menu-footer') }}"
         data-menu-height="420"
         data-menu-effect="menu-over">
    </div>

    <div id="menu-highlights"
         class="menu menu-box-bottom menu-box-detached rounded-m"
         data-menu-load="{{ route('menu-colors') }}"
         data-menu-height="510"
         data-menu-effect="menu-over">
    </div>

    <div id="menu-main"
         class="menu menu-box-right menu-box-detached rounded-m"
         data-menu-width="260"
         data-menu-load="{{ route('menu-main') }}"
         data-menu-active="nav-pages"
         data-menu-effect="menu-over">
    </div>


</div>



<script type="text/javascript" src="{{ asset('scripts/bootstrap.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('scripts/custom.js') }}"></script>
</body>
