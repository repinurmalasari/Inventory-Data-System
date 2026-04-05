<footer class="main-footer">
    <strong>&copy; 2025 <a href="https://adminlte.io">Inventory Data Sytem</a>.</strong>
    Developed by Repi Nurmalasari
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 3.2.0
    </div>
</footer>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
</aside>
<!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="assets-template/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="assets-template/plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="assets-template/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="assets-template/plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="assets-template/plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="assets-template/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="assets-template/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="assets-template/plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="assets-template/plugins/moment/moment.min.js"></script>
<script src="assets-template/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="assets-template/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="assets-template/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="assets-template/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>

<!-- DataTables & Plugins -->
<script src="assets-template/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="assets-template/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="assets-template/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="assets-template/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="assets-template/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="assets-template/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="assets-template/plugins/jszip/jszip.min.js"></script>
<script src="assets-template/plugins/pdfmake/pdfmake.min.js"></script>
<script src="assets-template/plugins/pdfmake/vfs_fonts.js"></script>
<script src="assets-template/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="assets-template/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="assets-template/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

<!-- FontAwesome -->
<script defer src="https://use.fontawesome.com/releases/v5.15.4/js/all.js" 
integrity="sha384-rOA1PnstxnOBLzCLMcre8ybwbTmemjzdNlILg8O7z1lUkLXozs4DHonlDtnE7fpc" 
crossorigin="anonymous"></script>

<!-- CKEditor -->
<script src="https://cdn.ckeditor.com/4.20.2/full/ckeditor.js"></script>
<script src="assets/ckfinder/ckfinder.js"></script>

<!-- AdminLTE App -->
<script src="assets-template/dist/js/adminlte.js"></script>
<!-- AdminLTE demo -->
<script src="assets-template/dist/js/demo.js"></script>

<!-- Initialize Scripts -->
<script>
  $(function () {
    // Initialize DataTable hanya jika element ada
    if ($("#example2").length) {
      $("#example2").DataTable({
        "responsive": true,
        "lengthChange": true,
        "autoWidth": false,
        "pageLength": 10,
        "language": {
          "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
        }
      });
    }
    
    if ($('#example').length) {
      $('#example').DataTable({
        "responsive": true,
        "lengthChange": true,
        "autoWidth": false,
        "pageLength": 10,
        "language": {
          "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
        }
      });
    }
    
    // Initialize CKEditor hanya jika element ada
    if ($('#alamat').length && typeof CKEDITOR !== 'undefined') {
      CKEDITOR.replace('alamat', {
          filebrowserBrowseUrl: 'assets/ckfinder/ckfinder.html',
          filebrowserUploadUrl: 'assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
          height: '400px'
      });
    }

    //DataTables Serverside
    if ($('#serverside').length) {
        $('#serverside').DataTable({
        processing: true,
        serverSide: true,
        "responsive": true,
        "lengthChange": true,
        "autoWidth": false,
        "pageLength": 10,
        ajax: {
          url: 'mahasiswa-serverside.php?action=table_data',
          type: 'POST'
        },
        "dataType": "json",
        columns: [
            { data: 'no' },
            { data: 'nama' },
            { data: 'prodi' },
            { data: 'jk' },
            { data: 'telepon' },
            { data: 'aksi' }
        ]
    });
}
  });
</script>

</body>
</html>