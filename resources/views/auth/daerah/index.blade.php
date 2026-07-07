@extends('layouts.auth')
<!-- Main Content -->
@section('content')
  <div class="main-content">
    <section class="section">
      <div class="section-header d-flex justify-content-between">
        <h1>Daerah</h1>
      </div>

      <div class="row">
        <div class="col-md-8">
          <div class="card">
            <div class="card-header">
              <h4>List Daerah</h4>
              <div class="card-header-action">
                <a href="/daerah" class="btn btn-danger">Refresh <i class="fas fa-refresh"></i></a>
              </div>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-striped" id="table-daerah">
                  <thead>
                    <tr class="text-center">
                      <th>ID</th>
                      <th>Nama Daerah</th>
                      <th>Wilayah</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($daerah as $k)
                      <tr class="text-center">
                        <td class="font-weight-600">{{ $loop->iteration }}</td>
                        <td class="font-weight-600">{{ $k->nama_daerah }}</td>
                        <td class="font-weight-600">{{ $k->kategori->nama_kategori }}</td>
                        <td class="d-inline text-center">
                          <form action="/daerah/{{ $k->id }}" method="post">
                            @method('delete')
                            @csrf
                            <a href="/daerah/{{ $k->id }}/edit" class="btn btn-dark mb-2"><i
                                class="fas fa-edit"></i></a>
                            <button type="submit" class="btn btn-danger mb-2"
                              onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><i
                                class="fas fa-trash-alt"></i></button>
                          </form>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card">
            <div class="card-header">
              <h4>Input Daerah</h4>
            </div>
            <div class="card-body pb-0">
              <form action="/daerah" method="post">
                @csrf
                <div class="form-group">
                  <label for="nama_daerah" class="form-label">Nama Daerah</label>
                  <input type="text" class="form-control @error('nama_daerah') is-invalid @enderror" id="nama_daerah"
                    name="nama_daerah" placeholder="Nama Daerah" value="{{ old('nama_daerah') }}"
                    autocomplete="off">
                  @error('nama_daerah')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                  @enderror
                </div>
                <div class="form-group">
                  <label for="kategori_id" class="form-label">Kategori</label>
                  <select class="form-control @error('kategori_id') is-invalid @enderror" id="kategori_id" name="kategori_id" style="cursor: pointer;">
                      @if ($kategori->count() > 0)
                        <option value="" selected disabled>Pilih opsi</option>
                        @foreach ($kategori as $k)
                          <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                      @else
                        <option value="" selected disabled>Tidak ada data</option>
                      @endif
                  </select>
                  <small class="text-muted">Penulisan kategori->nama_kategori harus dengan huruf kecil dan dipisahkan dengan tanda strip
                    (-)</small>
                  @error('kategori_id')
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

@section('scripts')
<script>
  $(document).ready(function() {
      $('#table-daerah').dataTable({
        "ordering": false
      });
    })
</script>
  @if (session()->has('delete'))
    <script>
      $(document).ready(function() {
        toastr.options = {
          "closeButton": true,
          "positionClass": "toast-top-right",
          "preventDuplicates": false,
          "showDuration": "300",
          "hideDuration": "1000",
          "timeOut": "5000",
          "extendedTimeOut": "1000",
          "showEasing": "swing",
          "hideEasing": "linear",
          "showMethod": "fadeIn",
          "hideMethod": "fadeOut"
        };

        toastr["success"]("Data berhasil dihapus!");
      });
    </script>
  @elseif (session()->has('success'))
    <script>
      $(document).ready(function() {
        toastr.options = {
          "closeButton": true,
          "positionClass": "toast-top-right",
          "preventDuplicates": false,
          "showDuration": "300",
          "hideDuration": "1000",
          "timeOut": "5000",
          "extendedTimeOut": "1000",
          "showEasing": "swing",
          "hideEasing": "linear",
          "showMethod": "fadeIn",
          "hideMethod": "fadeOut"
        };

        toastr["success"]("Data berhasil disimpan!");
      });
    </script>
  @endif
@endsection
