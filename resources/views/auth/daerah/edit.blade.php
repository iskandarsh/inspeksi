@extends('layouts.auth')
<!-- Main Content -->
@section('content')
  <div class="main-content">
    <section class="section">
      <div class="section-header d-flex justify-content-between">
        <h1>Daerah</h1>
      </div>

      <div class="row">
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              <h4>Edit Daerah</h4>
              <div class="card-header-action">
                <a href="/daerah" class="btn btn-danger"><i class="fas fa-chevron-left"></i> Kembali</a>
              </div>
            </div>
            <div class="card-body pb-0">
              <form action="/daerah/{{ $daerah->id }}" method="post">
                @method('put')
                @csrf
                <div class="form-group">
                  <label for="nama_daerah" class="form-label">Nama Daerah</label>
                  <input type="text" class="form-control @error('nama_daerah') is-invalid @enderror" id="nama_daerah"
                    name="nama_daerah" placeholder="Alat Elektronik"
                    value="{{ old('nama_daerah', $daerah->nama_daerah) }}" autocomplete="off">
                  @error('nama_daerah')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                  @enderror
                </div>
                <div class="form-group">
                  <label for="kategori->nama_kategori" class="form-label">Wilayah</label>
                  <input type="text" class="form-control @error('kategori->nama_kategori') is-invalid @enderror" id="kategori->nama_kategori" name="kategori_id"
                    placeholder="alat-elektronik" value="{{ old('kategori->nama_kategori', $daerah->kategori->nama_kategori) }}" autocomplete="off">
                  <small class="text-muted">Penulisan kategori->nama_kategori harus dengan huruf kecil dan dipisahkan dengan tanda strip
                    (-)</small>
                  @error('kategori->nama_kategori')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                  @enderror
                </div>
                <div class="form-group">
                  <button type="submit" class="btn btn-success mr-2">Simpan</button>
                  <button type="reset" class="btn btn-outline-danger">Reset</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
@endsection
