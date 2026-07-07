<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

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

<body class="theme-light">

    <div id="preloader">
        <div class="spinner-border color-highlight" role="status"></div>
    </div>

    <div id="page">

        <!-- header and footer bar go here-->
        <div class="header header-fixed header-auto-show header-logo-app">
            <a href="#" data-back-button class="header-title header-subtitle">Kembali</a>
            <a href="#" data-back-button class="header-icon header-icon-1"><i class="fas fa-arrow-left"></i></a>
            <a href="#" data-toggle-theme class="header-icon header-icon-2 show-on-theme-dark"><i
                    class="fas fa-sun"></i></a>
            <a href="#" data-toggle-theme class="header-icon header-icon-2 show-on-theme-light"><i
                    class="fas fa-moon"></i></a>
            <a href="#" data-menu="menu-highlights" class="header-icon header-icon-3"><i class="fas fa-brush"></i></a>
            <a href="#" data-menu="menu-main" class="header-icon header-icon-4"><i class="fas fa-bars"></i></a>
        </div>
        <!-- header and footer bar go here-->
        @include('app.partials.menu-nav')

        <div class="page-content" style="min-height:60vh!important">
            <div class="page-title page-title-small">
                <h2><a href="#" data-back-button><i class="fa fa-arrow-left"></i></a>Form Inspeksi</h2>
                <a href="#" data-menu="menu-main" class="bg-fade-highlight-light shadow-xl preload-img"
                    data-src="{{ asset('/'); }}images/avatars/5s.png"></a>
            </div>
            <div class="card header-card shape-rounded" data-card-height="150">
                <div class="card-overlay bg-highlight opacity-95"></div>
                <div class="card-overlay dark-mode-tint"></div>
                <div class="card-bg preload-img" data-src="{{ asset('/'); }}images/pictures/20s.jpg"></div>
            </div>

            <div class="card card-style">
                <p class="content">
                    Lakukan <code>pemeriksaan</code> melalui form ini. Pastikan semua bagian terisi. {{$inspeksi->count()}}
                </p>
            </div>

            {{-- <div class="card card-style">
                <div class="content">
                    <h4>Checkboxes & Radios</h4>
                    <p>
                        Default Checkboxes, styled with FontAwesome
                    </p>
                    <div class="row mb-0">
                        <div class="col-6">
                            <div class="fac fac-checkbox fac-default"><span></span>
                                <input id="box1-fac-checkbox" type="checkbox" value="0" checked>
                                <label for="box1-fac-checkbox">Simple</label>
                            </div>
                            <div class="fac fac-checkbox fac-blue"><span></span>
                                <input id="box2-fac-checkbox" type="checkbox" value="0">
                                <label for="box2-fac-checkbox">Primary</label>
                            </div>
                            <div class="fac fac-checkbox fac-green"><span></span>
                                <input id="box3-fac-checkbox" type="checkbox" value="0">
                                <label for="box3-fac-checkbox">Success</label>
                            </div>
                            <div class="fac fac-checkbox fac-orange"><span></span>
                                <input id="box5-fac-checkbox" type="checkbox" value="0">
                                <label for="box5-fac-checkbox">Warning</label>
                            </div>
                            <div class="fac fac-checkbox fac-red"><span></span>
                                <input id="box6-fac-checkbox" type="checkbox" value="0">
                                <label for="box6-fac-checkbox">Danger</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="fac fac-radio fac-default"><span></span>
                                <input id="box1-fac-radio" type="radio" name="rad" value="1" checked>
                                <label for="box1-fac-radio">Simple</label>
                            </div>
                            <div class="fac fac-radio fac-blue"><span></span>
                                <input id="box2-fac-radio" type="radio" name="rad" value="1">
                                <label for="box2-fac-radio">Primary</label>
                            </div>
                            <div class="fac fac-radio fac-green"><span></span>
                                <input id="box3-fac-radio" type="radio" name="rad" value="1">
                                <label for="box3-fac-radio">Success</label>
                            </div>
                            <div class="fac fac-radio fac-orange"><span></span>
                                <input id="box5-fac-radio" type="radio" name="rad" value="1">
                                <label for="box5-fac-radio">Warning</label>
                            </div>
                            <div class="fac fac-radio fac-red"><span></span>
                                <input id="box6-fac-radio" type="radio" name="rad" value="1">
                                <label for="box6-fac-radio">Danger</label>
                            </div>
                        </div>
                    </div>

                    <div class="divider mt-4"></div>

                    <div class="row mb-0">
                        <div class="col-6">
                            <div class="form-check icon-check">
                                <input class="form-check-input" type="checkbox" value="" id="check1" checked>
                                <label class="form-check-label" for="check1">Checkbox 1</label>
                                <i class="icon-check-1 fa fa-square color-gray-dark font-16"></i>
                                <i class="icon-check-2 fa fa-check-square font-16 color-highlight"></i>
                            </div>
                            <div class="form-check icon-check">
                                <input class="form-check-input" type="checkbox" value="" id="check2">
                                <label class="form-check-label" for="check2">Checkbox 2</label>
                                <i class="icon-check-1 fa fa-circle color-gray-dark font-16"></i>
                                <i class="icon-check-2 fa fa-check-circle font-16 color-highlight"></i>
                            </div>
                            <div class="form-check icon-check">
                                <input class="form-check-input" type="checkbox" value="" id="check3" checked>
                                <label class="form-check-label" for="check3">Checkbox 3</label>
                                <i class="icon-check-1 far fa-square color-gray-dark font-16"></i>
                                <i class="icon-check-2 far fa-check-square font-16 color-highlight"></i>
                            </div>
                            <div class="form-check icon-check">
                                <input class="form-check-input" type="checkbox" value="" id="check4">
                                <label class="form-check-label" for="check4">Checkbox 4</label>
                                <i class="icon-check-1 far fa-circle color-gray-dark font-16"></i>
                                <i class="icon-check-2 far fa-check-circle font-16 color-highlight"></i>
                            </div>
                            <div class="form-check icon-check">
                                <input class="form-check-input" type="checkbox" value="" id="check5" checked>
                                <label class="form-check-label" for="check5">Checkbox 5</label>
                                <i class="icon-check-1 fa fa-thumbs-down color-gray-dark font-16"></i>
                                <i class="icon-check-2 fa fa-thumbs-up font-16 color-highlight"></i>
                            </div>
                            <div class="form-check icon-check">
                                <input class="form-check-input" type="checkbox" value="" id="check6">
                                <label class="form-check-label" for="check6">Checkbox 6</label>
                                <i class="icon-check-1 far fa-frown color-gray-dark font-16"></i>
                                <i class="icon-check-2 far fa-smile font-16 color-highlight"></i>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-check icon-check">
                                <input class="form-check-input" type="radio" name="inlineRadioOptions" value=""
                                    id="radio1">
                                <label class="form-check-label" for="radio1">Radio 1</label>
                                <i class="icon-check-1 fa fa-square color-gray-dark font-16"></i>
                                <i class="icon-check-2 fa fa-check-square font-16 color-highlight"></i>
                            </div>
                            <div class="form-check icon-check">
                                <input class="form-check-input" type="radio" name="inlineRadioOptions" value=""
                                    id="radio2">
                                <label class="form-check-label" for="radio2">Radio 2</label>
                                <i class="icon-check-1 fa fa-circle color-gray-dark font-16"></i>
                                <i class="icon-check-2 fa fa-check-circle font-16 color-highlight"></i>
                            </div>
                            <div class="form-check icon-check">
                                <input class="form-check-input" type="radio" name="inlineRadioOptions" value=""
                                    id="radio3">
                                <label class="form-check-label" for="radio3">Radio 3</label>
                                <i class="icon-check-1 far fa-square color-gray-dark font-16"></i>
                                <i class="icon-check-2 far fa-check-square font-16 color-highlight"></i>
                            </div>
                            <div class="form-check icon-check">
                                <input class="form-check-input" type="radio" name="inlineRadioOptions" value=""
                                    id="radio4">
                                <label class="form-check-label" for="radio4">Radio 4</label>
                                <i class="icon-check-1 far fa-circle color-gray-dark font-16"></i>
                                <i class="icon-check-2 far fa-check-circle font-16 color-highlight"></i>
                            </div>
                            <div class="form-check icon-check">
                                <input class="form-check-input" type="radio" name="inlineRadioOptions" value=""
                                    id="radio5">
                                <label class="form-check-label" for="radio5">Radio 5</label>
                                <i class="icon-check-1 fa fa-thumbs-down color-gray-dark font-16"></i>
                                <i class="icon-check-2 fa fa-thumbs-up font-16 color-highlight"></i>
                            </div>
                            <div class="form-check icon-check">
                                <input class="form-check-input" type="radio" name="inlineRadioOptions" value=""
                                    id="radio6">
                                <label class="form-check-label" for="radio6">Radio 6</label>
                                <i class="icon-check-1 far fa-frown color-gray-dark font-16"></i>
                                <i class="icon-check-2 far fa-smile font-16 color-highlight"></i>
                            </div>
                        </div>
                    </div>


                </div>
            </div> --}}
           @if ($inspeksi->count() > 1)
            
            @foreach ($inspeksi as $inspeksis)
            <div class="card card-style">
                <div class="content mb-0">
                    <h4>Form Inspeksi {{ $inspeksis->kategori->nama_kategori }} - {{ $inspeksis->tanggal }}</h4>
                    <p>
                        Aspek yang perlu untuk di inspeksi pada <b>{{ $inspeksis->kategori->nama_kategori }}</b>
                        
                    </p>
                </div>
                <div class="accordion mt-4" id="accordion-6">
                    @forelse ($daerah as $daerahs)
                    @if(($daerahs->kategori_id == $inspeksis->kategori_id) && ($daerahs->inspeksi_tanggal == $inspeksis->tanggal))

                    <div class="card card-style shadow-0 mb-1" style="background-color:#192f4b;">
                        <button class="btn accordion-btn  color-white no-effect" data-bs-toggle="collapse"
                            data-bs-target="#collapse{{ $daerahs->kategori_id.$daerahs->daerah_id.$daerahs->inspeksi_id }}">
                            <i class="fa fa-camera me-2"></i>
                            
                                @if(!empty($daerahs->foto) && ($daerahs->inspeksi_tanggal == $inspeksis->tanggal) && ($daerahs->inspeksi_id == $inspeksis->id) && ($inspeksis->kategori_id == $daerahs->kategori_id) && ($inspeksis->laporan_inspeksi->count() > 0))
                                <span class="badge bg-warning text-dark">Sukses</span>
                                @else
                                <span class="badge bg-danger text-dark">Kosong</span>
                                @endif
                            {{ $daerahs->nama_daerah }}
                            <i class="fa fa-chevron-down font-10 accordion-icon"></i>
                        </button>
                        <div id="collapse{{ $daerahs->kategori_id.$daerahs->daerah_id.$daerahs->inspeksi_id }}" class="collapse bg-theme" data-bs-parent="#accordion-6">
                            {{-- <button data-bs-toggle="modal" data-bs-target="#cameraModal"
                                class="mb-0 mt-2 btn btn-xxs mb-3 rounded-s text-uppercase font-900 shadow-s border-red-dark  bg-red-light">Ambil
                                Foto </button> --}}
                            <button onclick="openModal('form{{ $daerahs->kategori_id.$daerahs->daerah_id }}')" kid="{{$inspeksis->id}}" tgl="{{$inspeksis->tanggal}}" id="form{{ $daerahs->kategori_id.$daerahs->daerah_id }}"
                                did="{{ $daerahs->daerah_id }}"
                                class="mb-0 mt-2 btn btn-xxs mb-3 rounded-s text-uppercase font-900 shadow-s border-red-dark  bg-red-light">Ambil
                                Foto</button>
                            <div class="content">
                                <div class="card">
                                    @if(!empty($daerahs->foto) && ($daerahs->inspeksi_tanggal == $inspeksis->tanggal) && ($daerahs->inspeksi_id == $inspeksis->id) && ($inspeksis->kategori_id == $daerahs->kategori_id) && ($inspeksis->laporan_inspeksi->count() > 0))
                                    <img src="https://inspeksi.historidho.my.id/images/inspeksi/{{ $daerahs->foto }}?files={{ Illuminate\Support\Str::uuid() }}"
                                        id="form{{ $daerahs->kategori_id.$daerahs->daerah_id }}-preview" class="img-fluid">
                                    <br>
                                    <p id="form{{ $daerahs->kategori_id.$daerahs->daerah_id }}-desc">
                                        <b>{{ !empty($daerahs->deskripsi) ? $daerahs->deskripsi : ''}}</b>
                                    </p>
                                    
                                        <button onclick="deleteImage('image{{ $daerahs->kategori_id.$daerahs->daerah_id }}')" kid="{{$inspeksis->id}}" tgl="{{$inspeksis->tanggal}}" id="image{{ $daerahs->kategori_id.$daerahs->daerah_id }}" did="{{ $daerahs->daerah_id }}"
                                path="{{ $daerahs->foto }}"
                                class="mb-0 mt-2 btn btn-xxs mb-3 rounded-s text-uppercase font-900 shadow-s border-red-dark  bg-red-light">Hapus
                                Foto</button>
                                    @else
                                    <div id="form{{ $daerahs->kategori_id.$daerahs->daerah_id }}-preview">
                                    </div>
                                    <p id="form{{ $daerahs->kategori_id.$daerahs->daerah_id }}-desc">
                                        <b>{{ !empty($daerahs->deskripsi) ? $daerahs->deskripsi : ''}}</b>
                                    </p>
                                    @endif
                                    <div class="content pb-0">
                                        {{-- <p>This is a full width content. It only has 1 column per row. All contents
                                            are styled like this by default</p> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @empty
                    <div class="card card-style bg-red-dark">
                        <button class="btn accordion-btn color-white no-effect" data-bs-toggle="collapse"
                            data-bs-target="#collapse4" aria-expanded="true">
                            <i class="fa fa-cloud me-2"></i>
                             <b>{{ Str::ucfirst(auth()->user()->name) }}</b> - Tidak memiliki data inspeksi
                            <i class="fa fa-arrow-down font-10 accordion-icon"></i>
                        </button>
                        <div id="collapse4" class="collapse bg-theme show" data-bs-parent="#accordion-3">
                            <div class="pt-3 pb-3 color-theme">
                                Silahkan hubungi admin untuk mendapatkan izin akses Wilayah Inspeksi
                            </div>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
            @endforeach
        @endif
            @php
                $fields = false;
            @endphp
            @if($fields)
            <div class="card card-style">
                <div class="content mb-0">
                    <h4>Modern Fields</h4>
                    <p>
                        These boxes will react to them when you type or select a value.
                    </p>

                    <div class="input-style has-borders has-icon validate-field mb-4">
                        <i class="fa fa-user"></i>
                        <input type="name" class="form-control validate-name" id="form1" placeholder="Name">
                        <label for="form1" class="color-highlight">Name</label>
                        <i class="fa fa-times disabled invalid color-red-dark"></i>
                        <i class="fa fa-check disabled valid color-green-dark"></i>
                        <em>(required)</em>
                    </div>

                    {{-- <div class="input-style has-borders no-icon validate-field mb-4">
                        <input type="file" id="camera-input" accept="image/*" capture="user"
                            class="form-control validate-text" id="form44" placeholder="Website">
                        <label for="form44" class="color-highlight">Website</label>
                        <i class="fa fa-times disabled invalid color-red-dark"></i>
                        <i class="fa fa-check disabled valid color-green-dark"></i>
                        <em>(required)</em>
                        <br><br>
                        <img id="preview" src="#" alt="Image Preview"
                            style="display: none; max-width: 100%; height: auto;">
                    </div> --}}
                    <div class="input-style has-borders no-icon mb-4">
                        <label for="form5" class="color-highlight">Select A Value</label>
                        <select id="form5">
                            <option value="default" disabled selected>Select a Value</option>
                            <option value="iOS">iOS</option>
                            <option value="Linux">Linux</option>
                            <option value="MacOS">MacOS</option>
                            <option value="Android">Android</option>
                            <option value="Windows">Windows</option>
                        </select>
                        <span><i class="fa fa-chevron-down"></i></span>
                        <i class="fa fa-check disabled valid color-green-dark"></i>
                        <i class="fa fa-check disabled invalid color-red-dark"></i>
                        <em></em>
                    </div>

                    <div class="input-style has-borders no-icon mb-4">
                        <input type="date" value="2030-12-31" value="2030-12-31" max="2030-01-01" min="2021-01-01"
                            class="form-control validate-text" id="form6" placeholder="Phone">
                        <label for="form6" class="color-highlight">Select Date</label>
                        <i class="fa fa-check disabled valid me-4 pe-3 font-12 color-green-dark"></i>
                        <i class="fa fa-check disabled invalid me-4 pe-3 font-12 color-red-dark"></i>
                    </div>

                    <div class="input-style has-borders no-icon mb-4">
                        <textarea id="form7" placeholder="Enter your message"></textarea>
                        <label for="form7" class="color-highlight">Enter your Message</label>
                        <em class="mt-n3">(required)</em>
                    </div>
                </div>
            </div>
            @endif
            <!-- footer and footer card-->
            <div class="footer" data-menu-load="{{ route('menu-footer') }}"></div>
        </div>
        <!-- end of page content-->

        <div id="menu-share" class="menu menu-box-bottom menu-box-detached rounded-m"
            data-menu-load="{{ route('menu-share') }}" data-menu-height="420" data-menu-effect="menu-over">
        </div>

        <div id="menu-highlights" class="menu menu-box-bottom menu-box-detached rounded-m"
            data-menu-load="{{ route('menu-colors') }}" data-menu-height="510" data-menu-effect="menu-over">
        </div>

        <div id="menu-main" class="menu menu-box-right menu-box-detached rounded-m" data-menu-width="260"
            data-menu-load="{{ route('menu-main') }}" data-menu-active="nav-features" data-menu-effect="menu-over">
        </div>

        <div id="menu-cookie-bottom" class="menu menu-box-bottom menu-box-detached rounded-m" data-menu-height="230"
            data-menu-effect="menu-over" data-menu-select="page-components">
            <!-- add data-cookie-activate above to auto-activate the menu on cookie detection -->
            <div class="boxed-text-xl">
                <h2 class="text-center mt-3 pt-1">We're using cookies</h2>
                <p class="text-center mt-n2 mb-3 color-highlight">To make your experience awesome!</p>
                <p>
                    Our page uses cookies to make your overall experience better, faster and smoother. It's awesome.
                </p>
                <!-- add hide-cookie to the class to delete the cookie-->
                <a href="#"
                    class="close-menu btn btn-sm btn-center-xl rounded-xs shadow-m bg-highlight text-uppercase font-900">Accept</a>
            </div>
        </div>


    </div>

    <!-- Bootstrap Modal -->
    <div class="modal fade" id="cameraModal" tabindex="-1" aria-labelledby="cameraModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cameraModalLabel">Take a Photo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <form id="photo-form">
                        <label for="camera-input" class="form-label">Take a photo:</label>
                        {{-- <input type="file" class="form-control" id="camera-input" accept="image/*" capture="user">
                        --}}
                        <br>
                        <video id="camera-preview" width="100%" height="240" autoplay></video>
                    <div class="input-style has-borders no-icon mb-4">
                        <label for="desc" class="color-highlight">Catatan : </label>
                        <textarea id="desc" placeholder="Tulis Catatan (opsional)"></textarea>
                        <em class="mt-n3">(opsional)</em>
                    </div>
                    </form>
                    <img id="preview-take" src="#" alt="Image Preview"
                        style="display: none; max-width: 100%; height: 200;" class="mt-3">
                    {{-- <button type="button" onclick="captureImage()">Capture Image</button> --}}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="captureImage()">Take</button><br>
                    <button type="button" class="btn btn-warning" onclick="upload()">Upload</button><br>
                    <button type="button" class="btn btn-danger" onclick="clearer()">Cancel</button><br>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><br>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript" src="{{ asset('/'); }}scripts/bootstrap.min.js"></script>
    <script type="text/javascript" src="{{ asset('/'); }}scripts/custom.js"></script>
    <script>
        let mediaStream;
// Request access to the camera
function startCamera() {
  navigator.mediaDevices.getUserMedia({
    //  video: true //Front Camera
    video: {
      facingMode: 'environment' // Use the back camera
    }
    })
    .then((stream) => {
      // Set the video source to the camera stream
      document.getElementById('camera-preview').srcObject = stream;
      mediaStream = stream;
    })
    .catch((error) => {
      console.error('Error accessing the camera:', error);
    });
}

function stopCamera() {
  if (mediaStream) {
    mediaStream.getTracks().forEach((track) => {
      track.stop();
    });
    document.getElementById('camera-preview').srcObject = null;
  }
}
    // Get the video element
const cameraPreview = document.getElementById('camera-preview');
const cameraImageInput = document.getElementById('camera-input');


let formID = '';
let DaerahID = '';
let KategoriID = '';
let Tanggal = '';
let Desc = '';
function openModal(params) {
    formID = params;

    const descElement = document.getElementById(formID+'-desc');
    const bElement = descElement.getElementsByTagName('b')[0];
    const bValue = bElement.textContent;

    descPreview = document.getElementById('desc');
    descPreview.value = bValue;

    DaerahID = document.querySelectorAll('#'+formID)[0].getAttribute('did');
    KategoriID = document.querySelectorAll('#'+formID)[0].getAttribute('kid');
    Tanggal = document.querySelectorAll('#'+formID)[0].getAttribute('tgl');

var myModal = new bootstrap.Modal(document.getElementById('cameraModal'), {
  keyboard: false
});
myModal.show();
}

function uploadImage(file) {
  // Create a FormData object
  Desc = document.getElementById('desc').value;
  const formData = new FormData();
  formData.append('camera-image', file);
  formData.append('id', formID);
  formData.append('uid', '{{ auth()->user()->id }}');
  formData.append('kid', KategoriID);
  formData.append('tgl', Tanggal);
  formData.append('did', DaerahID);
  formData.append('desc', Desc);
  // Send the file to the server using fetch or another method
  fetch('/upload-image', {
    method: 'POST',
    headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
    body: formData,
  })
  .then(response => {
  if (response.ok) {
    return response.json();
  } else {
    return response.json().then(data => {
      throw new Error(`${response.status} - ${data.message}`);
    });
  }
})
.then(data => {
  console.log('Response:', data.message);
  location.reload();
})
.catch((error) => {
  console.error('Error uploading image:', error);
});
}

function deleteImage(formid){
    let button = document.querySelector('#'+formid);
    let from = button.getAttribute('path');
    let daerahid = button.getAttribute('did');
    let kategoriid = button.getAttribute('kid');
    let tgl = button.getAttribute('tgl');

  const formData = new FormData();
  formData.append('path', from);
  formData.append('uid', '{{ auth()->user()->id }}');
  formData.append('did', daerahid);
  formData.append('kid', kategoriid);
  formData.append('tgl', tgl);
  // Send the file to the server using fetch or another method
  fetch('/delete-image', {
    method: 'POST',
    headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
    body: formData,
  })
  .then(response => {
  if (response.ok) {
    return response.json();
  } else {
    return response.json().then(data => {
      throw new Error(`${response.status} - ${data.message}`);
    });
  }
})
.then(data => {
  console.log('Response:', data.message);
  location.reload();
})
.catch((error) => {
  console.error('Error uploading image:', error);
});
}

let capturedImage = null;
function captureImage() {
  // Create a canvas element
  const canvas = document.createElement('canvas');
  const imgpreview = document.createElement('img');
  canvas.width = cameraPreview.videoWidth;
  canvas.height = cameraPreview.videoHeight;

  // Draw the current video frame onto the canvas
  const context = canvas.getContext('2d');
  context.drawImage(cameraPreview, 0, 0, canvas.width, canvas.height);
  
  // create image preview into dropdown images
  const preview = document.getElementById(formID+'-preview');
  imgpreview.src =  canvas.toDataURL('image/jpeg');
  imgpreview.setAttribute("class", "img-fluid");
  preview.append(imgpreview);
  // preview.src = canvas.toDataURL('image/jpeg');
  document.getElementById('preview-take').src = canvas.toDataURL('image/jpeg');
  document.getElementById('preview-take').style.display = 'block';
  // Convert the canvas to a Blob object
  canvas.toBlob((blob) => {
    // Create a file object from the Blob
    capturedImage = new File([blob], formID+'camera-image.jpg', { type: 'image/jpeg' });
  }, 'image/jpeg');
}

function clearer(){
    document.getElementById('preview-take').src = '';
    document.getElementById('preview-take').style.display = 'none';
    document.getElementById(formID+'-preview').innerHTML = "";
}

function upload(){
    if (capturedImage) {
    // Do something with the file, e.g., upload it to a server
    uploadImage(capturedImage);
  } else {
    alert('Belum ada foto yang ditangkap.');
  }
}

// Add event listener for when the modal is shown
var cameraModal = document.getElementById('cameraModal');
cameraModal.addEventListener('shown.bs.modal', function () {
    console.log('The camera modal is now shown.');
    startCamera();
});

cameraModal.addEventListener('hidden.bs.modal', function () {
    console.log('The camera modal is now closed.');
    stopCamera();
});
    </script>
</body>