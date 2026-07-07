@extends('layouts.auth')
<!-- Main Content -->
@section('content')
  <div class="main-content">
    <section class="section">
      <div class="section-header d-flex justify-content-between">
        <h1>Detail Inspeksi {{Str::upper(auth()->user()->name)}}</h1>
        @if (auth()->user()->level == 'admin')
          <a href="/inspeksi/create" class="btn btn-success rounded-pill has-icon"><i class="fas fa-plus-circle mr-1"></i>
            Buat
            Inspeksi</a>
        @endif
      </div>

      @if (session()->has('message'))
        <div class="row">
          <div class="col-12">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('message') }}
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
              <h4>Daftar Inspeksi</h4>
              <div class="card-header-action">
                <a href="/inspeksi" class="btn btn-danger">Refresh <i class="fas fa-refresh"></i></a>
              </div>
            </div>
            <div class="card-body p-3">
              <div class="table-responsive">
                <table class="table table-striped" id="table-inspeksi">
                  <thead>
                    <tr class="text-center">
                      <th>No. Inspeksi</th>
                      <th>Nama Petugas</th>
                      <th>Kategori</th>
                      <th>Daerah</th>
                      <th>Tanggal</th>
                      <th>Catatan</th>
                      <th>Foto</th>
                    </tr>
                  </thead>
                  <tbody>
                    @if ($inspeksi->count() > 0)
                      @foreach ($inspeksi as $p)
                        <tr>
                          <td class="font-weight-600 text-center">{{ $loop->iteration }}</td>
                          <td class="font-weight-600 text-center">{{ $p->nama ?? '-' }}</td>
                          <td class="font-weight-600 text-center">{{ $p->nama_kategori }}</td>
                          <td class="font-weight-600 text-center">{{ $p->nama_daerah }}</td>
                          <td class="font-weight-600 text-center">{{ $p->inspeksi_tanggal }}</td>
                          {{-- @if (auth()->user()->level == 'teknisi' || auth()->user()->level == 'user')
                            <td class="text-center d-flex">
                              @if ($p->status != 'Selesai' && $p->user_id == auth()->user()->id)
                                <form action="/inspeksi/{{ $p->no_inspeksi }}/selesai" method="post">
                                  @method('put')
                                  @csrf
                                  <button type="submit" class="btn btn-success m-1" title="Ubah status menjadi 'Selesai'"
                                    onclick="return confirm('Apakah Anda yakin ingin mengubah status dari data inspeksi ini?')"><i
                                      class="fas fa-check"></i></button>
                                </form>
                              @endif
                              @if (auth()->user()->level == 'teknisi')
                                <a href="/inspeksi/{{ $p->no_inspeksi }}/edit" class="btn btn-dark m-1"><i
                                    class="fas fa-magnifying-glass"></i></a>
                              @endif
                              @if ((auth()->user()->level == 'user' && $p->user_id == auth()->user()->id) || auth()->user()->level == 'teknisi')
                                <form action="/inspeksi/{{ $p->no_inspeksi }}" method="post">
                                  @method('delete')
                                  @csrf
                                  <button type="submit" class="btn btn-danger m-1"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><i
                                      class="fas fa-trash-alt"></i></button>
                                </form>
                              @endif
                            </td> 
                          @endif--}}
                            <td class="font-weight-600 text-center">
                            @if (empty($p->deskripsi))
                                -
                            @else
                             {{ $p->deskripsi }}
                            @endif
                            </td>
                            <td class="font-weight-600 text-center">
                            @if (empty($p->foto))
                                Tidak Tersedia
                            @else
                             <img class="img-fluid" src="{{ asset("images/inspeksi/".$p->foto) }}" base="{{ base64_encode(file_get_contents(asset("images/inspeksi/".$p->foto))) }}">
                            @endif
                            </td>

                        </tr>
                      @endforeach
                    @else
                      <tr>
                        <td class="text-center font-weight-bold" colspan="7">Belum ada laporan inspeksi</td>
                      </tr>
                    @endif
                  </tbody>
                </table>
              </div>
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
      $('#table-inspeksi').dataTable({
        "ordering": false,

        layout: {
        topStart: {
        buttons: [{ 
          extend: 'copyHtml5',
                exportOptions: {
                    columns: [0,1,2,3,4,5,6],
                    //rows: ":not('.dnr')" //to exclude rows with class="dnr"
                }},
          {extend: 'excelHtml5',
                exportOptions: {
                    columns: [0,1,2,3,4,5,6],
                }},
          {extend: 'csvHtml5',
                exportOptions: {
                    columns: [0,1,2,3,4,5,6],
                }},
          {extend: 'pdfHtml5',
                title:'Hasil Rekap Inspeksi Bandara Djalaluddin',
                exportOptions: {
                    columns: [0,1,2,3,4,5,6],
                },
                "customize": function(doc) {
                  //doc.content[1].layout = 'lightHorizontalLines'; {{--'lightHorizontalLines','lightVerticalLines','lightGrid','lightMix','noBorders','headerLineOnly' --}}
                  doc.styles.title = {
                    color: 'black',
                    fontSize: '20',
                    alignment: 'center'
                  }   
                  var toImg64 = [];
                  $('#table-inspeksi tbody tr').each(function() {
                    var imgTag = $(this).find('td:eq(6) img');
                    if (imgTag.length > 0 && imgTag.attr('base')) {
                      toImg64.push(imgTag.attr('base'));
                    } else {
                      toImg64.push(null); // Add a null value for rows without an image
                    }
                  });

                  // Update the table body with the images
                  for (var i = 1; i < doc.content[1].table.body.length; i++) {
                    var base64Url = toImg64[i - 1];
                    if (base64Url) {
                      doc.content[1].table.body[i][6] = {
                        image: 'data:image/jpg;base64,'+base64Url,
                        fit: [70, 70]
                      };
                    } else {
                      doc.content[1].table.body[i][6] = 'Belum Tersedia'; // Replace with an empty string for rows without an image
                    }
                  }
                }
                
         }]
      }
  }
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
  @endif
@endsection
