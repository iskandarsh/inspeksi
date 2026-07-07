
<!DOCTYPE HTML>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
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

<div id="preloader"><div class="spinner-border color-highlight" role="status"></div></div>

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

        <a href="#" class="card card-style mb-3 d-flex" data-card-height="100">
            <div class="d-flex justify-content-between">
                <div class="ps-3 ms-1 align-self-center">
                    <h4 class="font-600 mb-0 pt-4 mt-1">Pengaduan</h4>
                    <p class="color-highlight mt-2 font-11">
                        Laporan pengaduan yang dibuat oleh <b>{{ auth()->user()->name }}</b>
                    </p>
                </div>
                <div class="pe-3 align-self-center">
                    <i data-feather="book"
                       data-feather-line="1"
                       data-feather-size="45"
                       data-feather-color="brown-dark"
                       data-feather-bg="none">
                    </i>
                </div>
            </div>
        </a>

        <div class="card card-style mt-4">
            <div class="content">
                <h4>Daftar Laporan Dan Status Laporan</h4>
                <p>
                    Anda dapat melihat detail laporan dan status laporan dengan memilih salahsatu dari gambar berikut ini.
                </p>
                @if ($data->count() > 0)
                <div class="row">
                    @foreach ($data as $datas)
                    <div class="col-4">
                       <img src="{{asset('images/pengaduan/'.$datas->gambar.'?files='.Illuminate\Support\Str::uuid())}}" data-src="{{asset('images/pengaduan/'.$datas->gambar.'?files='.Illuminate\Support\Str::uuid())}}" class="preload-img shadow-s img-fluid rounded-s entered loaded" alt="img" data-ll-status="loaded"><br>
                       <p class="opacity-90 mt-1 pb-0 mb-0">{{Str::limit('Anda dapat melihat detail laporan dan status laporan dengan memilih salahsatu dari gambar berikut ini.', 37, ' ...');}}</p>
                    </div>
                    @endforeach
                </div>
                @endif
                

                <div class="divider"></div>

                <h3 class="text-center">{{ Carbon\Carbon::now()->toFormattedDateString(); }}</h3>
                <p>
                    Let's say you have a very light text on a dark background. Here is where contrasts are perfect.
                </p>

                <div class="divider mt-4"></div>

                <h3 class="font-700 text-center">Unduh Laporan</h3>
                <p class="">
                    Select the thickness of your font with ease. Add a secondary class that will change weights.
                </p>
                {{-- <div class="row mb-0">
                    <div class="col-4">
                        <ul class="icon-list">
                            <li><i class="fa fa-check color-green-dark"></i>List</li>
                            <li><i class="fa fa-star color-yellow-dark"></i>List</li>
                            <li><i class="fa fa-heart color-red-dark"></i>List</li>
                        </ul>
                    </div>
                    
                    <div class="col-4">
                        <ol>
                            <li>List</li>
                            <li>List</li>
                            <li>List</li>
                        </ol>
                    </div>
                </div> --}}
            </div>
        </div>

        <!-- footer and footer card-->
        {{-- <div class="footer" data-menu-load="menu-footer.html"></div> --}}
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


</div>



<script type="text/javascript" src="{{ asset('scripts/bootstrap.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('scripts/custom.js') }}"></script>
</body>
