<footer class="main-footer">
  <div class="footer-left">
    Copyright &copy; Djalaluddin Inspection App {{ date('Y') }}
  </div>
  <div class="footer-right">
    v2.0
  </div>
</footer>
</div>
</div>

<script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/plugins/fontawesome/js/all.min.js') }}"></script>
<script src="{{ asset('assets/plugins/jquery-nicescroll/jquery.nicescroll.min.js') }}"></script>
<script src="{{ asset('assets/plugins/bootstrap4/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/template/js/stisla.js') }}"></script>
<script src="{{ asset('assets/template/js/scripts.js') }}"></script>
<script src="{{ asset('assets/template/js/custom.js') }}"></script>
<script src="{{ asset('assets/plugins/toastr/toastr.min.js') }}"></script>
<script src="{{ asset('assets/plugins/trix-editor/trix.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables/datatables.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.4/index.global.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.2/js/dataTables.buttons.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.dataTables.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.html5.min.js"></script>
@yield('scripts')
</body>

</html>
