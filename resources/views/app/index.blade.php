<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="viewport"
        content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
    <title>Djalaluddin Inspection App</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('/'); }}styles/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('/'); }}styles/style.css">
    <link
        href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900|Roboto:300,300i,400,400i,500,500i,700,700i,900,900i&amp;display=swap"
        rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('/'); }}fonts/css/fontawesome-all.min.css">
    <link rel="manifest" href="{{ asset('/'); }}_manifest.json" data-pwa-version="set_in_manifest_and_pwa_js">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('/'); }}app/icons/icon-192x192.png">
</head>

<body class="theme-light" data-highlight="blue2">

    <div id="preloader">
        <div class="spinner-border color-highlight" role="status"></div>
    </div>

    <div id="page">

        <!-- header and footer bar go here-->
        @include('app.partials.menu-nav')

        <div class="page-content">

            <div class="page-title page-title-large">
                <h2 data-username="{{ auth()->user()->name }}" class="greeting-text"></h2>
                <a href="#" data-menu="menu-main" class="bg-fade-highlight-light shadow-xl preload-img"
                    data-src="{{ asset('/'); }}images/avatars/5s.png"></a>
            </div>
            <div class="card header-card shape-rounded" data-card-height="210">
                <div class="card-overlay bg-highlight opacity-95"></div>
                <div class="card-overlay dark-mode-tint"></div>
                <div class="card-bg preload-img" data-src="{{ asset('/'); }}images/pictures/20s.jpg"></div>
            </div>


            <!-- Homepage Slider-->

            <div class="card preload-img" data-src="{{ asset('/'); }}images/pictures/20s.jpg">
                <div class="card-body">
                    <h4 class="color-white">Aplikasi Inspeksi</h4>
                    <p class="color-white">
                       Lakukan inspeksi secara berkala, baik di Darat, maupun di Udara
                    </p>
                    <div class="card card-style ms-0 me-0 bg-theme">
                        <div class="row mt-3 pt-1 mb-3">
                            <div class="col-6">
                                <i class="float-start ms-3 me-3" data-feather="user" data-feather-line="1"
                                    data-feather-size="35" data-feather-color="brown-dark"
                                    data-feather-bg="brown-fade-light">
                                </i>
                                <h5 class="color-theme float-start font-13 font-500 line-height-s pb-3 mb-3">
                                    Pemeriksaan<br>Harian</h5>
                            </div>
                            <div class="col-6">
                                <i class="float-start ms-3 me-3" data-feather="globe" data-feather-line="1"
                                    data-feather-size="35" data-feather-color="blue-dark"
                                    data-feather-bg="blue-fade-light">
                                </i>
                                <h5 class="color-theme float-start font-13 font-500 line-height-s pb-3 mb-3">
                                    Inspeksi<br>Utama</h5>
                            </div>
                            <div class="col-6" onclick="laporanharian()">
                                <i class="float-start ms-3 me-3" data-feather="smartphone" data-feather-line="1"
                                    data-feather-size="35" data-feather-color="dark-dark"
                                    data-feather-bg="dark-fade-light">
                                </i>
                                <h5 class="color-theme float-start font-13 font-500 line-height-s">Pelaporan<br>Harian
                                </h5>
                            </div>
                            <script type="text/javascript">
                                function laporanharian() {
                                    location.href = '{{route('app-pengaduan-harian')}}'; // dynamic link
                                }
                            </script>
                            <div class="col-6">
                                <i class="float-start ms-3 me-3" data-feather="box" data-feather-line="1"
                                    data-feather-size="35" data-feather-color="green-dark"
                                    data-feather-bg="green-fade-light">
                                </i>
                                <h5 class="color-theme float-start font-13 font-500 line-height-s">Status<br>Pemeriksaan</h5>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="card-overlay bg-highlight opacity-90"></div>
                <div class="card-overlay dark-mode-tint"></div>
            </div>


            <div class="content mt-0">
                <div class="row">
                    <div class="col-6">
                        <a href="#"
                            class="btn btn-full btn-m rounded-s text-uppercase font-900 shadow-xl bg-highlight">Darat</a>
                    </div>
                    <div class="col-6">
                        <a href="#"
                            class="btn btn-full btn-border btn-m rounded-s text-uppercase font-900 shadow-l border-highlight color-highlight">Udara</a>
                    </div>
                </div>
            </div>

            <div class="content mb-2">
                <h5 class="float-start font-16 font-500">Jumlah Laporan</h5>
                <a class="float-end font-12 color-highlight mt-n1" href="#">Tampilkan Lainnya</a>
                <div class="clearfix"></div>
            </div>
            <div class="row mb-0">
                <div class="col-6">
                    <div class="card card-style bg-10 me-0" data-card-height="250">
                        <div class="card-center text-uppercase ps-3">
                            <h1 class="color-white fa-5x pb-3">3</h1>
                            <h6 class="color-white pt-1">Total<br>Kerusakan</h6>
                        </div>
                        <div class="card-bottom ps-3">
                            <p class="color-white mb-0 pb-2 font-11"> / Bulan</p>
                        </div>
                        <div class="card-overlay bg-black opacity-90"></div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card card-style bg-16 ms-0" data-card-height="250">
                        <div class="card-center text-uppercase ps-3">
                            <h1 class="color-white fa-5x pb-3">6</h1>
                            <h6 class="color-white pt-1">Total<br>Perbaikan</h6>
                        </div>
                        <div class="card-bottom ps-3">
                            <p class="color-white mb-0 pb-2 font-11"> / Bulan</p>
                        </div>
                        <div class="card-overlay bg-black opacity-90"></div>
                    </div>
                </div>
            </div>

            <div class="card card-style">
                <div class="content text-center">
                    <h2>Tahapan Inspeksi</h2>
                    <p class="boxed-text-xl">
                        Aplikasi ini berbasis <i><b>Progressif Web App</b></i> yang akan digunakan untuk melakukan inspeksi fasilitas sisi darat dan udara Bandara DJalaluddin. 
                    </p>
                </div>
                <div class="divider divider-small mb-3 bg-highlight"></div>

                <div class="content">
                    <div class="d-flex mb-4 pb-3">
                        <div>
                            {{-- <i class="far fa-star color-yellow-dark fa-3x pt-3 icon-80 text-center ms-n2 me-2"></i> --}}
                            <i style="color: #3173a5;" class="fa fa-camera fa-3x pt-3 icon-80 text-center ms-n2 me-2"></i>
                        </div>
                        <div>
                            <h5 class="font-16 font-600">Lakukan Pemeriksaan</h5>
                            <p>
                                Pemeriksaan dilakukan dengan mengambil foto sebagai bukti yang akan disertakan.
                            </p>
                        </div>
                    </div>
                    <div class="d-flex mb-4 pb-3">
                        <div>
                            <i class="fa fa-mobile-alt color-blue-dark fa-3x pt-3 icon-80 text-center ms-n2 me-2"></i>
                        </div>
                        <div>
                            <h5 class="font-16 font-600">Kirim Laporan</h5>
                            <p>
                                Pemeriksaan yang telah dilakukan akan dikirim kepada admin sebagai bentuk laporan.
                            </p>
                        </div>
                    </div>
                    <div class="d-flex mb-2">
                        <div>
                            <i
                                class="far fa-check-circle color-green-light fa-3x pt-3 icon-80 text-center ms-n2 me-2"></i>
                        </div>
                        <div>
                            <h5 class="font-16 font-600">Periksa Status Laporan</h5>
                            <p>
                                Detail dan hasil dari pemeriksaan yang telah dikirimkan dapat di tinjau kembali.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-style preload-img" data-src="{{ asset('/'); }}images/pictures/20s.jpg"
                data-card-height="350">
                <div class="card-center text-center">
                    <p class="line-height-xl font-19 font-300 color-white ps-3 pe-3 mb-2">
                        Tujuan analisa kebutuhan pada penelitian ini yaitu untuk memberikan rangkuman kebutuhan dan hal apa saja yang diperlukan oleh sistem aplikasi perangkat lunak dalam menjalankan sistemnya.
                        
                    </p>
                    <p class="opacity-50 color-white">Tim Pengembang</p>
                    <a href="#"
                        class="btn btn-m rounded-s btn-border color-white border-white text-uppercase font-900">Selengkapnya</a>
                </div>
                <div class="card-overlay bg-highlight opacity-90"></div>
            </div>

            <div class="card card-style">
                <div class="content">
                    <h5 class="float-start font-16 font-600">Staf Teknisi</h5>
                    <a class="float-end font-12 color-highlight mt-n1" href="#">Tampilkan Lainnya</a>
                    <div class="clearfix"></div>
                    <p class="pt-2">
                        Staf Teknisi merupakan personel dengan keahlian di bidangnya yang ditunjuk oleh kepala bandar udara.
                    </p>
                </div>
                <div class="splide user-slider slider-no-arrows slider-no-dots" id="user-slider-1">
                    <div class="splide__track">
                        <div class="splide__list">

                            @foreach($teknisi as $teknis)
                            <div class="splide__slide">
                                <div class="text-center">
                                    <img src="{{ asset('/'); }}images/avatars/2s.png" width="55" height="55"
                                        class="rounded-xl shadow-l gradient-brown">
                                    <p>{{ $teknis->name }}</p>
                                </div>
                            </div>
                            @endforeach    
                            {{-- <div class="splide__slide">
                                <div class="text-center">
                                    <img src="{{ asset('/'); }}images/avatars/2s.png" width="55" height="55"
                                        class="rounded-xl shadow-l gradient-red">
                                    <p>Craig</p>
                                </div>
                            </div>
                            <div class="splide__slide">
                                <div class="text-center">
                                    <img src="{{ asset('/'); }}images/avatars/1s.png" width="55" height="55"
                                        class="rounded-xl shadow-l gradient-green">
                                    <p>Jane</p>
                                </div>
                            </div>
                            <div class="splide__slide">
                                <div class="text-center">
                                    <img src="{{ asset('/'); }}images/avatars/2s.png" width="55" height="55"
                                        class="rounded-xl shadow-l gradient-brown">
                                    <p>Craig</p>
                                </div>
                            </div> 
                            <div class="splide__slide">
                                <div class="text-center">
                                    <img src="{{ asset('/'); }}images/avatars/1s.png" width="55" height="55"
                                        class="rounded-xl shadow-l gradient-blue">
                                    <p>Jane</p>
                                </div>
                            </div> --}}

                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-style mt-4 shadow-l" data-card-height="300">
                <div class="card-center ps-3 pe-3">
                    <h4 class="color-white">Taukah Anda?</h4>
                    <p class="color-white mb-0 opacity-60">
                        Menurut (Ruswa Dwipa, 2020).“Inspeksi didapat dari kata inspection dalam bahasa inggris, yang secara salah kaprah diterjemahkan sebagai memeriksa atau pemeriksaan. Inspection merupakan suatu petunjuk terdiri dari kegiatan-kegiatan, 
                        baik yang bersifat operasional maupun managerial, yang terdiri dari kegiatan : <i>review, survey, check, measure, detection,examination, data collection,  analyze, documetation, reporting, test, recording, dan auditing atau verification.</i>
                    </p>
                </div>
                <div class="card-overlay bg-highlight opacity-90"></div>
            </div>


            <!-- footer and footer card-->
            {{-- <div class="footer" data-menu-load="{{ route('menu-footer') }}"></div> --}}
        </div>
        <!-- end of page content-->


        <div id="menu-share" class="menu menu-box-bottom menu-box-detached rounded-m"
            data-menu-load="{{ route('menu-share') }}" data-menu-height="420" data-menu-effect="menu-over">
        </div>

        <div id="menu-highlights" class="menu menu-box-bottom menu-box-detached rounded-m"
            data-menu-load="{{ route('menu-colors') }}" data-menu-height="510" data-menu-effect="menu-over">
        </div>

        <div id="menu-main" class="menu menu-box-right menu-box-detached rounded-m" data-menu-width="260"
            data-menu-load="{{ route('menu-main') }}" data-menu-active="nav-welcome" data-menu-effect="menu-over">
        </div>

        <!-- Be sure this is on your main visiting page, for example, the index.html page-->
        <!-- Install Prompt for Android -->
        <div id="menu-install-pwa-android" class="menu menu-box-bottom menu-box-detached rounded-l"
            data-menu-height="350" data-menu-effect="menu-parallax">
            <div class="boxed-text-l mt-4">
                <img class="rounded-l mb-3" src="{{ asset('/'); }}app/icons/icon-128x128.png" alt="img" width="90">
                <h4 class="mt-3">Djalaluddin Inspection App on your Home Screen</h4>
                <p>
                    Install Djalaluddin Inspection App on your home screen, and access it just like a regular app. It
                    really is that simple!
                </p>
                <a href="#"
                    class="pwa-install btn btn-s rounded-s shadow-l text-uppercase font-900 bg-highlight mb-2">Add to
                    Home Screen</a><br>
                <a href="#"
                    class="pwa-dismiss close-menu color-gray2-light text-uppercase font-900 opacity-60 font-10">Maybe
                    later</a>
                <div class="clear"></div>
            </div>
        </div>

        <!-- Install instructions for iOS -->
        <div id="menu-install-pwa-ios" class="menu menu-box-bottom menu-box-detached rounded-l" data-menu-height="320"
            data-menu-effect="menu-parallax">
            <div class="boxed-text-xl mt-4">
                <img class="rounded-l mb-3" src="{{ asset('/'); }}app/icons/icon-128x128.png" alt="img" width="90">
                <h4 class="mt-3">Djalaluddin Inspection App on your Home Screen</h4>
                <p class="mb-0 pb-3">
                    Install Djalaluddin Inspection App on your home screen, and access it just like a regular app. Open
                    your Safari menu and tap "Add to Home Screen".
                </p>
                <div class="clear"></div>
                <a href="#"
                    class="pwa-dismiss close-menu color-highlight font-800 opacity-80 text-center text-uppercase">Maybe
                    later</a><br>
                <i class="fa-ios-arrow fa fa-caret-down font-40"></i>
            </div>
        </div>


    </div>



    <script type="text/javascript" src="{{ asset('scripts/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('scripts/custom.js') }}"></script>
</body>