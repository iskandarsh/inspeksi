@extends('layouts.auth')
<!-- Main Content -->
@section('content')
  <div class="main-content">
    <section class="section">
      <div class="section-header d-flex justify-content-between">
        <h1>Inspeksi</h1>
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
          <div class="card-body">
            
            <h5 class="card-title">Jadwal Inspeksi</h5>
              <div id="calendar"></div>
            {{-- <a href="#" class="btn btn-primary">Join Event</a> --}}
          </div>
        </div>
      </div>
    </div>
    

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
                      <th>Wilayah</th>
                      <th>Tanggal</th>
                      @if (auth()->user()->level == 'admin')
                      <th>Status</th>
                      @endif
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @if ($inspeksi->count() > 0)
                      @foreach ($inspeksi as $p)
                        @php
                         $no = $loop->iteration;
                        @endphp
                        <tr>
                          <td class="font-weight-600 text-center">{{ $no }}</td>
                          <td class="font-weight-600 text-center">{{ $p->user->name ?? '-' }}</td>
                          <td class="font-weight-600 text-center">{{ $p->kategori->nama_kategori }}</td>
                          <td class="font-weight-600 text-center">{{ $p->tanggal }}</td>
                          @if (auth()->user()->level !== 'admin')
                          {{-- 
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
                            --}}
                            
                          <td class="text-center">
                            <button type="button" class="btn btn-success m-1" title="Lihat"
                                    onclick="detail({{$p->user_id}},{{$p->id}})"><i
                                      class="fas fa-eye"></i></button>
                          </td>

                          @else
                          <td class="text-center">
                          @if ($status[$no-1]->status == "complete")
                          <b>Selesai</b>
                          @else
                          <b>Belum Selesai</b>
                          @endif
                          </td>
                          <td class="text-center" id="dnr">
                          <button type="button" class="btn btn-warning m-1" title="Lihat"
                                    onclick="detail({{$p->user_id}},{{$p->id}})"><i
                                      class="fas fa-eye"></i></button>

                          @if ($status[$no-1]->status == "complete")
                                <button type="button" class="btn btn-success m-1">
                                  <i class="fas fa-check"></i>
                                </button>
                                <form action="/inspeksi/{{ $p->id }}" method="post">
                                  @method('delete')
                                  @csrf
                                  <button type="submit" class="btn btn-danger m-1"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><i
                                      class="fas fa-trash-alt"></i></button>
                                </form>
                          @endif

                          </td>
                          @endif
                        </tr>
                        @php
                          $no = $no++;
                        @endphp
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
                    columns: [0,1,2,3,4],
                    //rows: ":not('.dnr')" //to exclude rows with class="dnr"
                }},
          {extend: 'excelHtml5',
                exportOptions: {
                    columns: [0,1,2,3,4],
                }},
          {extend: 'csvHtml5',
                exportOptions: {
                    columns: [0,1,2,3,4],
                }},
          {extend: 'pdfHtml5',
                exportOptions: {
                    columns: [0,1,2,3,4],
                },
         }]
      }
  }
      });
    })
  </script>
<script>
    function detail(id,kategori_id) {
        location.href = 'inspeksi/detail/'+id+'/'+kategori_id; // dynamic link
    }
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


  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var calendarEl = document.getElementById('calendar');
      var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
          left: 'prev,next today addEventButton',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        customButtons: {
          addEventButton: {
            text: 'Periksa Laporan',
            click: function() {
              // Handle adding a new event
              alert("Belum terssedia untuk saat ini");
            }
          }
        },
        events: 
        {!! empty($event) ? "" : json_encode($event) !!}
      });
      calendar.render();
    });
  </script>
@endsection
