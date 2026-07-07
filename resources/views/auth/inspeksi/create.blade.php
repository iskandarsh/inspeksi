@extends('layouts.auth')
<!-- Main Content -->
@section('content')
  <div class="main-content">
    <section class="section">
      <div class="section-header">
        <h1>Inspeksi</h1>
      </div>

      @if (session()->has('error'))
        <div class="row">
          <div class="col-12">
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
              {{ session('error') }}
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          </div>
        </div>
      @endif

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4>Buat Inspeksi</h4>
            </div>
            <div class="card-body p-4">
              <form action="/inspeksi" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                  <div class="col-sm-4 col-md-4 mb-3">
                    <label for="tgl_inspeksi">Tanggal</label>
                    <input type="date" class="form-control" style="cursor: default;" id="tgl_inspeksi"
                      name="tgl_inspeksi" value="{{ date('d-m-Y') }}">
                  </div>
                  <div class="col-sm-6 col-md-4 mb-3">
                    <label for="kategori_id">Nama Kategori</label>
                    <select class="form-control" id="kategori_id" name="kategori_id" style="cursor: pointer;">
                      @if ($kategori->count() > 0)
                        <option value="" selected disabled>Pilih opsi</option>
                        @foreach ($kategori as $k)
                          <option value="{{ $k->id }}">{{ $loop->iteration }} - {{ $k->nama_kategori }}</option>
                        @endforeach
                      @else
                        <option value="" selected disabled>Tidak ada data</option>
                      @endif
                    </select>
                    @error('kategori_id')
                      <p class="text-danger">{{ $message }}</p>
                    @enderror
                  </div>
                </div>
                <div class="row">
                  <div class="col-sm-4 col-md-4 mb-3">
                    <label>Nama Lengkap</label>
                    <select class="form-control" id="user_id" name="user_id" style="cursor: pointer;">
                      @if ($user->count() > 0)
                        <option value="" selected disabled>Pilih opsi</option>
                        @foreach ($user as $u)
                          <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                      @else
                        <option value="" selected disabled>Tidak ada data</option>
                      @endif
                    </select>
                  </div>
                  
                </div>
                {{-- <div class="row">
                  <div class="col-sm-6 col-md-4 mb-3">
                    <label for="gambar">Foto/Gambar</label>
                    <img class="img-preview img-fluid mb-3 col-8">
                    <input type="file" name="gambar" id="gambar" accept=".png, .jpg, .jpeg" class="form-control-file"
                      onchange="previewImage()">
                    @error('gambar')
                      <p class="text-danger">{{ $message }}</p>
                    @enderror
                  </div>
                  <div class="col-12 mb-3">
                    <label for="isi">Isi</label>
                    <input id="isi" value="{{ old('isi') }}" type="hidden" name="isi">
                    <trix-editor input="isi" class="trix-content"></trix-editor>
                    @error('isi')
                      <p class="text-danger">{{ $message }}</p>
                    @enderror
                  </div>
                </div> --}}
                <div class="row justify-content-center align-items-center">
                  <button type="reset" class="btn btn-lg btn-outline-danger text-uppercase rounded-pill mr-3"
                    style="letter-spacing: 2px;">Reset</button>
                  <button type="submit" class="btn btn-lg btn-primary text-uppercase rounded-pill"
                    style="letter-spacing: 2px;"><i class="fas fa-message mr-1"></i> Kirim</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
@endsection

@section('scripts')
  <script>
    document.addEventListener('trix-file-accept', function(e) {
      e.preventDefault();
    })

    function previewImage() {
      const image = document.querySelector('#gambar');
      const imgPreview = document.querySelector('.img-preview');

      imgPreview.style.display = 'block';

      const oFReader = new FileReader();
      oFReader.readAsDataURL(image.files[0]);
      oFReader.onload = function(e) {
        imgPreview.src = e.target.result;
      }
    }
  </script>
@endsection
