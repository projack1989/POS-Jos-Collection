<!DOCTYPE html>
<html>
	<?php include("header.php"); ?>

	<body class="fixed-left">

		<!-- Begin page -->
		<div id="wrapper">

            <?php include("top_bar.php"); ?>

            <?php include("side_bar.php"); ?>
			<!-- ============================================================== -->
			<!-- Start right Content here -->
			<!-- ============================================================== -->
			<?php echo $contents; ?>
            <!-- ============================================================== -->
            <!-- End Right content here -->
            <!-- ============================================================== -->
        </div>
        <!-- END wrapper -->
		<footer class="footer">
		<?php //print_r($this->session->all_userdata()); ?>
		</footer>
        <script>
            var resizefunc = [];
        </script>

        <!-- jQuery  -->
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.min.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/bootstrap.min.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/detect.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/fastclick.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.slimscroll.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.blockUI.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/waves.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/wow.min.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.nicescroll.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.scrollTo.min.js"></script>

		<script src="<?php echo site_url(); ?>assets/admin/assets/plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/plugins/datatables/dataTables.bootstrap.js"></script>
		<script src="<?php echo site_url(); ?>assets/admin/assets/plugins/bootstrap-filestyle/src/bootstrap-filestyle.min.js" type="text/javascript"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.core.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.app.js"></script>

		<script src="<?php echo site_url(); ?>assets/admin/assets/plugins/moment/moment.js"></script>
     	<script src="<?php echo site_url(); ?>assets/admin/assets/plugins/timepicker/bootstrap-timepicker.min.js"></script>
     	<script src="<?php echo site_url(); ?>assets/admin/assets/plugins/mjolnic-bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js"></script>
     	<script src="<?php echo site_url(); ?>assets/admin/assets/plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
     	<script src="<?php echo site_url(); ?>assets/admin/assets/plugins/clockpicker/dist/jquery-clockpicker.min.js"></script>
     	<script src="<?php echo site_url(); ?>assets/admin/assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>
		<script src="<?php echo site_url(); ?>assets/admin/assets/plugins/summernote/dist/summernote.min.js"></script>

		<script>
			$(document).ready(function() {
                $('#datatable').dataTable( {
 	               "scrollX": true
            	});
            	$('#newdatatable').dataTable( {
                    "scrollX": false
        		});
                //$('.selectpicker').selectpicker();

                 $("#checkAll").click(function () {
					 $('input:checkbox').not(this).prop('checked', this.checked);
				 });
            });

			jQuery(document).ready(function() {

                // Date Picker
				jQuery('.datepicker-autoclose').datepicker({
                	autoclose: true,
                	todayHighlight: true,
                	format: "yyyy-mm-dd",
                });


			});

			jQuery(document).ready(function(){

                $('.summernote').summernote({
                    height: 350,                 // set editor height
                    minHeight: null,             // set minimum height of editor
                    maxHeight: null,             // set maximum height of editor
                    focus: false                 // set focus to editable area after initializing summernote
                });

                $('.inline-editor').summernote({
                    airMode: true
                });

            });
		</script>
		<script type="text/javascript">
          var save_method; //for save method string
          var table;

          $(document).ready(function() {
              //datatables
              table = $('#dataManifest').DataTable({
								'serverSide': true,
									'bProcessing' : true,
									'bServerSide' : true,
									'ordering': true,
									'paging': true,
									'sSearch': true,
									'sAjaxSource' : '<?php echo base_url('transaksi/jsonDataPenjualan2'); ?>',
                  'sServerMethod' : 'POST',

								  /*"ajax": {
                      "url": '<?php echo site_url('transaksi/jsonDataPenjualan2'); ?>',
                      "type": "POST"
                  },*/
                  //Set column definition initialisation properties.
                  "columns": [
											{"data": "s_desc_marketPlace"},
											{"data": "status_pesanan"},
                      {"data": "s_order_number"},
                      {"data": 's_package_tracking_number'},
                      {"data": 'n_pieces_number'},
                      {"data": 'd_tanggal_manifest'},
											{"data": "action"},
                  ],

              });

          });
      </script>

			<script type="text/javascript">
	          var save_method; //for save method string
	          var table;

	          $(document).ready(function() {
	              //datatables
	              table = $('#dataTransaksi').DataTable({
									'serverSide': true,
										'bProcessing' : true,
										'bServerSide' : true,
										'ordering': true,
										'paging': true,
										'sSearch': true,
										'sAjaxSource' : '<?php echo base_url('transaksi/jsonDataPenjualan2'); ?>',
	                  'sServerMethod' : 'POST',

									  /*"ajax": {
	                      "url": '<?php echo site_url('transaksi/jsonDataPenjualan2'); ?>',
	                      "type": "POST"
	                  },*/
	                  //Set column definition initialisation properties.
	                  "columns": [
												{"data": "s_desc_marketPlace"},
												{"data": "status_pesanan"},
	                      {"data": "s_order_number"},
	                      {"data": 's_package_tracking_number'},
	                      {"data": 'n_pieces_number'},
	                      {"data": 'd_tanggal_manifest'},
												{"data": "action"},
	                  ],

	              });

	          });
	      </script>

	</body>
</html>
