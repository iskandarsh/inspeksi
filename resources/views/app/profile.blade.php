
<!DOCTYPE HTML>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
<title>Djalaluddin Inspection App BootStrap</title>
<link rel="stylesheet" type="text/css" href="{{ asset('/'); }}styles/bootstrap.css">
<link rel="stylesheet" type="text/css" href="{{ asset('/'); }}styles/style.css">
<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900|Roboto:300,300i,400,400i,500,500i,700,700i,900,900i&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ asset('/'); }}fonts/css/fontawesome-all.min.css">    
<link rel="manifest" href="{{ asset('/'); }}_manifest.json" data-pwa-version="set_in_manifest_and_pwa_js">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('/'); }}app/icons/icon-192x192.png">
<style>
    .profile-card {
        max-width: 800px;
        margin: auto;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        padding: 20px;
        display: flex;
        align-items: center;
    }
    .profile-card img {
        border-radius: 50%;
        width: 150px;
        height: 150px;
        object-fit: cover;
        margin-right: 20px;
    }
    .profile-card .social-links a {
        margin: 0 10px;
        color: #007bff;
        font-size: 18px;
        transition: color 0.3s;
    }
    .profile-card .social-links a:hover {
        color: #0056b3;
    }
</style>
</head>
    
<body class="theme-light" data-highlight="blue2">
    
<div id="preloader"><div class="spinner-border color-highlight" role="status"></div></div>
    
<div id="page">
    
    <!-- header and footer bar go here-->
    <div class="header header-fixed header-auto-show header-logo-app">
        <a href="index.html" class="header-title">Djalaluddin Inspection App</a>
        <a href="#" data-menu="menu-main" class="header-icon header-icon-1"><i class="fas fa-bars"></i></a>
        <a href="#" data-toggle-theme class="header-icon header-icon-2 show-on-theme-dark"><i class="fas fa-sun"></i></a>
        <a href="#" data-toggle-theme class="header-icon header-icon-2 show-on-theme-light"><i class="fas fa-moon"></i></a>
        <a href="#" data-menu="menu-highlights" class="header-icon header-icon-3"><i class="fas fa-brush"></i></a>
    </div>
    <div id="footer-bar" class="footer-bar-5">
        <a href="{{ route('app-index') }}"><i data-feather="heart" data-feather-line="1" data-feather-size="21" data-feather-color="red-dark" data-feather-bg="red-fade-light"></i><span>Features</span></a>
        <a href="{{ route('app-forms') }}"><i data-feather="image" data-feather-line="1" data-feather-size="21" data-feather-color="green-dark" data-feather-bg="green-fade-light"></i><span>Media</span></a>
        <a href="{{ route('app-index') }}"><i data-feather="home" data-feather-line="1" data-feather-size="21" data-feather-color="blue-dark" data-feather-bg="blue-fade-light"></i><span>Home</span></a>
        <a href="{{ route('app-pengaduan-harian') }}"><i data-feather="file" data-feather-line="1" data-feather-size="21" data-feather-color="brown-dark" data-feather-bg="brown-fade-light"></i><span>Pages</span></a>
        <a href="{{ route('app-profile') }}" class="active-nav"><i data-feather="settings" data-feather-line="1" data-feather-size="21" data-feather-color="dark-dark" data-feather-bg="gray-fade-light"></i><span>Settings</span></a>
    </div>
    
    <div class="page-content">
        
        <div class="page-title page-title-large">
            <h2 data-username="{{ auth()->user()->name }}" class="greeting-text"></h2>
            <a href="#" data-menu="menu-main" class="bg-fade-highlight-light shadow-xl preload-img" data-src="{{ asset('/'); }}images/avatars/5s.png"></a>
        </div>
        
        <div class="card header-card shape-rounded" data-card-height="210">
            
            <div class="card-overlay bg-highlight opacity-95"></div>
            <div class="card-overlay dark-mode-tint"></div>
            <div class="card-bg preload-img" data-src="{{ asset('/'); }}images/pictures/20s.jpg"></div>
        </div>
        
        
        <!-- Homepage Slider-->
        
            <div class="card preload-img" data-src="{{ asset('/'); }}images/pictures/20s.jpg">
                <div class="card-body">
                    <h4 class="color-white">Built For You</h4>
                    <p class="color-white">
                        Our products suit your website, running incredibly fast and provide an unmatched UX and UI.
                    </p>
                    <div class="card card-style">
                        <div class="content text-center">
                            <img src="{{ asset('/'); }}images/pictures/faces/4s.png" class="mx-auto rounded-circle shadow-xl" width="150">
                            <h1 class="mt-4 font-20 font-700">{{ auth()->user()->name }}</h1>
                            <span>
                                <i class="fa fa-star font-18 color-yellow-dark"></i>
                                <i class="fa fa-star font-18 color-yellow-dark"></i>
                                <i class="fa fa-star font-18 color-yellow-dark"></i>
                                <i class="fa fa-star font-18 color-yellow-dark"></i>
                                <i class="fa fa-star font-18 color-yellow-dark"></i>
                                <p class="font-9 mb-2">{{ Carbon\Carbon::now() }}</p>
                                <p class="line-height-xl boxed-text-xl font-18 font-300">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse tempor nisl purus, vitae fringilla enim dictum at. Orci varius natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus.
                                </p>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-overlay bg-highlight opacity-90"></div>
                <div class="card-overlay dark-mode-tint"></div>
            </div>
        <div class="content mt-0">
            <div class="row">
                <div class="col-6">
                    
                    <a href="#" class="btn btn-full btn-m rounded-s text-uppercase font-900 shadow-xl bg-highlight">Detail</a>
                </div>
                <div class="col-6">
                    <a href="#" class="btn btn-full btn-border btn-m rounded-s text-uppercase font-900 shadow-l border-highlight color-highlight">Contact US</a>
                </div>
            </div>
        </div>

        
        
        
        <!-- footer and footer card-->
        {{-- <div class="footer" data-menu-load="{{ route('menu-footer') }}"></div>   --}}
    </div>    
    <!-- end of page content-->
    
    
    <div id="menu-share" 
         class="menu menu-box-bottom menu-box-detached rounded-m" 
         data-menu-load="{{ route('menu-share') }}"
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
         data-menu-active="nav-welcome"
         data-menu-effect="menu-over">  
    </div>
    
    <!-- Be sure this is on your main visiting page, for example, the index.html page-->
    <!-- Install Prompt for Android -->
    <div id="menu-install-pwa-android" class="menu menu-box-bottom menu-box-detached rounded-l"
         data-menu-height="350" 
        data-menu-effect="menu-parallax">
        <div class="boxed-text-l mt-4">
            <img class="rounded-l mb-3" src="{{ asset('/'); }}app/icons/icon-128x128.png" alt="img" width="90">
            <h4 class="mt-3">Djalaluddin Inspection App on your Home Screen</h4>
            <p>
                Install Djalaluddin Inspection App on your home screen, and access it just like a regular app. It really is that simple!
            </p>
            <a href="#" class="pwa-install btn btn-s rounded-s shadow-l text-uppercase font-900 bg-highlight mb-2">Add to Home Screen</a><br>
            <a href="#" class="pwa-dismiss close-menu color-gray2-light text-uppercase font-900 opacity-60 font-10">Maybe later</a>
            <div class="clear"></div>
        </div>
    </div>   

    <!-- Install instructions for iOS -->
    <div id="menu-install-pwa-ios" 
        class="menu menu-box-bottom menu-box-detached rounded-l"
         data-menu-height="320" 
        data-menu-effect="menu-parallax">
        <div class="boxed-text-xl mt-4">
            <img class="rounded-l mb-3" src="{{ asset('/'); }}app/icons/icon-128x128.png" alt="img" width="90">
            <h4 class="mt-3">Djalaluddin Inspection App on your Home Screen</h4>
            <p class="mb-0 pb-3">
                Install Djalaluddin Inspection App on your home screen, and access it just like a regular app.  Open your Safari menu and tap "Add to Home Screen".
            </p>
            <div class="clear"></div>
            <a href="#" class="pwa-dismiss close-menu color-highlight font-800 opacity-80 text-center text-uppercase">Maybe later</a><br>
            <i class="fa-ios-arrow fa fa-caret-down font-40"></i>
        </div>
    </div>

    
</div>    



<script type="text/javascript" src="{{ asset('scripts/bootstrap.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('scripts/custom.js') }}"></script>
</body>
