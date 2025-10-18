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
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.playSound.js"></script>
        <!--
		<script src="<?php echo site_url(); ?>assets/admin/assets/plugins/datatables/jquery.dataTables.min.js"></script>
		-->
		
		<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
		<script src="https://cdn.datatables.net/rowreorder/1.2.6/js/dataTables.rowReorder.min.js"></script>
		<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
		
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
		<script src="<?php echo site_url(); ?>assets/admin/assets/plugins/select2/select2.min.js" type="text/javascript"></script>

		<script>
			$(document).ready(function() {
			// Select2
			$(".select2").select2();
			$(".select2-limiting").select2({
				maximumSelectionLength: 2
			});

                $('#datatable').dataTable( {
 	               "scrollX": true
            		});

					var table = $('#newdatatable').DataTable( {
    					rowReorder: {
    						selector: 'td:nth-child(3)'
    					},
    					responsive: true
    				} );
                //$('.selectpicker').selectpicker();

                 $("#checkAll").click(function () {
					 			 	$('input:checkbox').not(this).prop('checked', this.checked);
								 });

								 $("#checkAll2").click(function () {
					 			 		$('input:checkbox').not(this).prop('checked', this.checked);
								 });
								 $("#checkAll3").click(function () {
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

			  <!-- Server Side Data Stock -->
			  <script type="text/javascript">
					var save_method; //for save method string
					var table;

					$(document).ready(function() {
						//datatables
						table = $('#serverSideDataStock').DataTable({
											'serverSide': true,
											'bProcessing' : true,
											'bServerSide' : true,
											'ordering': true,
											'paging': true,
											'sSearch': true,
											'sAjaxSource' : '<?php echo base_url('stock/serverSideDataStock'); ?>',
											'sServerMethod' : 'POST',

											/*"ajax": {
								"url": '<?php echo site_url('transaksi/jsonDataPenjualan2'); ?>',
								"type": "POST"
							},*/
							//Set column definition initialisation properties.
							"columns": [
									{"data": "merek"},
									{"data": "s_kode_model"},
									{"data": "warna"},
									{"data": 's_barcode'},
									{"data": 's_kode_ukuran'},
									{"data": 'n_jumlah'},
									{"data": "action"},
							],

						});

					});
				</script>
			  <!-- End of Server Side Data Stock --> 

			<script type="text/javascript">
	          var save_method; //for save method string
	          var table;

	          $(document).ready(function() {
	              //datatables
	              table = $('#klaimBarangHilang').DataTable({
							'serverSide': true,
							'bProcessing' : true,
							'bServerSide' : true,
							'ordering': true,
							'paging': true,
							'sSearch': true,
							'sAjaxSource' : '<?php echo base_url('report/dataBarangHilang'); ?>',
							'sServerMethod' : 'POST',

	                  //Set column definition initialisation properties.
	                  "columns": [
							{"data": "s_desc_marketPlace"},
							{"data": "status_pesanan"},
							{"data": "s_order_number"},
							{"data": 's_package_tracking_number'},
							{"data": 'n_pieces_number'},
							{"data": 'd_tanggal_manifest'},
							{"data": 'waktuPengiriman'},
							{"data": "action"},
	                  ],

	              });

	          });
	     	 </script>
	      
	        <!-- table versifikasi pembayaran -->
	        <script type="text/javascript">
	        $(document).ready(function() {
                $('#datatableVerPembayaran').DataTable( {
                    "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]]
                } );
            } );
	        </script>
	        <!-- end table verfikasi pembayaran -->
				<!-- Penambahan Scanner -->
				<script>
				$(document).ready(function() {
					// penambahan fungsi simpan Barcode Shopee
					$("#s_package_tracking_number").keypress(function (e) {
						if (e.which == 13) {
							
							e.preventDefault();
							var $this = $(this);
							var delay = 1000; // 2 seconds delay after last input
							clearTimeout($this.data('timer'));

							var s_package_tracking_number = $('#s_package_tracking_number').val();
							//alert(s_package_tracking_number);die;
							$this.data('timer', setTimeout(function(){
								$this.removeData('timer');
								if(s_package_tracking_number!=""){
									//alert(s_package_tracking_number);die;
									$.ajax({
										url: "<?php echo base_url('scanner/checkLabelShopee'); ?>",
										type:"POST",
										dataType:"json",   
										data: {
											s_package_tracking_number: s_package_tracking_number
										},
										cache: false,
										
										success: function(data){
											//alert(data.statusCode);die;
											//alert(data.statusCode);
											console.log(data);
											//var dataResult = JSON.parse(data);
											//print_r(dataResult);die;
											if(data.statusCode==200){
												//alert('ok');
												//$("#butsave").removeAttr("disabled");
												//$('#fupForm').find('input:text').val('');
												
												$("#success").show();
												$('#success').html(data.infoBarcode);
												$("#success").show().delay(2000).fadeOut();
												$('#s_package_tracking_number').val("");

												// sound
												$.playSound("<?php echo site_url('assets/admin/assets/sound/Success-sound-effect.mp3'); ?>");
												$('#dataLabelShopeeToday').DataTable().ajax.reload();
											}
											else if(data.statusCode==201){
												$("#error").show();
												$('#error').html(data.infoBarcode);
												$("#error").show().delay(2000).fadeOut();
												$('#s_package_tracking_number').val("");
												$('#dataLabelShopeeToday').DataTable().ajax.reload();
												// sound
												$.playSound("<?php echo site_url('assets/admin/assets/sound/Error-sound.mp3'); ?>");
											}
											else if(data.statusCode==202){
												$("#error").show();
												$('#error').html(data.infoBarcode);
												$("#error").show().delay(2000).fadeOut();
												$('#s_package_tracking_number').val("");
												$('#dataLabelShopeeToday').DataTable().ajax.reload();
												// sound
												$.playSound("<?php echo site_url('assets/admin/assets/sound/Error-sound.mp3'); ?>");
											}
											else if(data.statusCode==203){
												$("#error").show();
												$('#error').html(data.infoBarcode);
												$("#error").show().delay(2000).fadeOut();
												$('#s_package_tracking_number').val("");
												$('#dataLabelShopeeToday').DataTable().ajax.reload();
												// sound
												$.playSound("<?php echo site_url('assets/admin/assets/sound/Error-sound.mp3'); ?>");
											}
											else if(data.statusCode==204){
												//alert("sukses 204");
												$("#success").show();
												$('#success').html(data.infoBarcode);
												$("#success").show().delay(2000).fadeOut();
												$('#s_package_tracking_number').val("");
													
												// sound
												$.playSound("<?php echo site_url('assets/admin/assets/sound/Success-sound-effect.mp3'); ?>");
												$('#dataLabelShopeeToday').DataTable().ajax.reload();
											}
										}
										//$("#dataTempPenjualan").ajax.reload()
										,
										error: function (xhr, error) {
											console.debug(xhr); 
											console.debug(error);
										}
									});
								}
							}, delay));
							/*else{
								alert('Please fill all the field !');
							}*/
						}
					});
					// end penambahan fungsi simpan Barcode Shopee

			        //if(window.XDomainRequest) contentType = "text/plain";
					//$("#s_barcode").on("input", function(){
					$("#s_barcode").keypress(function (e) {
						if (e.which == 13) {
							e.preventDefault();
							var $this = $(this);
							var delay = 1000; // 2 seconds delay after last input
							clearTimeout($this.data('timer'));

							var s_barcode = $('#s_barcode').val();
							$this.data('timer', setTimeout(function(){
								$this.removeData('timer');
								if(s_barcode!=""){
									$.ajax({
										url: "<?php echo base_url('scanner/checkBarcode'); ?>",
										type:"POST",
										dataType:"json",   
										data: {
											s_barcode: s_barcode
										},
										cache: false,
										success: function(data){
											//alert(data.statusCode);
											console.log(data);
											//var dataResult = JSON.parse(data);
											//print_r(dataResult);die;
											if(data.statusCode==200){
												//alert('ok');
												//$("#butsave").removeAttr("disabled");
												//$('#fupForm').find('input:text').val('');
												
												$("#success").show();
												$('#success').html(data.infoBarcode + 'berhasil disimpan !');
												$("#success").show().delay(2000).fadeOut();
												$('#s_barcode').val("");

												// sound
												$.playSound("<?php echo site_url('assets/admin/assets/sound/Success-sound-effect.mp3'); ?>");
												$('#dataTempPenjualan').DataTable().ajax.reload();
											}
											else if(data.statusCode==201){
												$("#error").show();
												$('#error').html('Barcode tidak ditemukan ! Ulangi Kembali');
												$("#error").show().delay(2000).fadeOut();
												$('#s_barcode').val("");

												// sound
												$.playSound("<?php echo site_url('assets/admin/assets/sound/Error-sound.mp3'); ?>");
											}
											else if(data.statusCode==202){
												$("#error").show();
												$('#error').html('Barcode gagal disimpan ! Ulangi Kembali');
												$("#error").show().delay(2000).fadeOut();
												$('#s_barcode').val("");

												// sound
												$.playSound("<?php echo site_url('assets/admin/assets/sound/Error-sound.mp3'); ?>");
											}
											else if(data.statusCode==203){
												$("#error").show();
												$('#error').html('Gagal Update Stock ! Ulangi kembali');
												$("#error").show().delay(2000).fadeOut();
												$('#s_barcode').val("");

												// sound
												$.playSound("<?php echo site_url('assets/admin/assets/sound/Error-sound.mp3'); ?>");
											}
											else if(data.statusCode==204){
												//alert("sukses 204");
												$("#success").show();
												$('#success').html(data.infoBarcode + ' berhasil disimpan !');
												$("#success").show().delay(2000).fadeOut();
												$('#s_barcode').val("");

												// sound
												$.playSound("<?php echo site_url('assets/admin/assets/sound/Success-sound-effect.mp3'); ?>");
												$('#dataTempPenjualan').DataTable().ajax.reload();
											}
										}
										//$("#dataTempPenjualan").ajax.reload()
										,
										error: function (xhr, error) {
											console.debug(xhr); 
											console.debug(error);
										}
									});
								}
							}, delay));
							/*else{
								alert('Please fill all the field !');
							}*/
						}
					});
				});
				</script>
				<!-- https://www.studentstutorial.com/ajax/duplicate -->
				<!-- End Penambahan Scanner-->
				<!-- penambahan table getLastStock -->
				<script>
					$(document).ready(function() {
						/*
						$('#getLastStock').dataTable( {
							"lengthMenu": [[-1], ["All"]]
						});
						*/
						var table = $('#getLastStock').DataTable( {
							rowReorder: {
								selector: 'td:nth-child(3)'
							},
							responsive: true,
							"lengthMenu": [[-1], ["All"]]
						} );
					});
				</script>
				<!-- end penambahan getLastStock -->
				<!-- end penambahan getLastStock -->

				<!-- penambahan Data Temp Penjualan -->
				<script type="text/javascript">
					var save_method; //for save method string
					var table;
					
					// penambahan scan label shopee
					$(document).ready(function() {
						//datatables
						table = $('#dataLabelShopeeToday').DataTable({
							'serverSide': true,
							'bProcessing' : true,
							'bServerSide' : true,
							"order": [[ 1, 'desc' ]],
							'paging': false,
							'sSearch': true,
							'sAjaxSource' : '<?php echo base_url('scanner/jsonDataLabelShopeeToday'); ?>',
							'sServerMethod' : 'POST',
							//Set column definition initialisation properties.
							"columns": [
								//{"data": "s_barcode"},
								{"data": "tanggalTransaksi"},
								{"data": "OrderNumber"},
								{"data": 'TrackingNumber'},
								{"data": 'TanggalScan'},
								//{"data": "action"},
							],

						});

					});
					// end penambahan scan label shopee


					$(document).ready(function() {
						//datatables
						table = $('#dataTempPenjualan').DataTable({
							'serverSide': true,
							'bProcessing' : true,
							'bServerSide' : true,
							"order": [[ 0, 'desc' ]],
							'paging': false,
							'sSearch': true,
							'sAjaxSource' : '<?php echo base_url('scanner/jsonDataTempPenjualan'); ?>',
							'sServerMethod' : 'POST',
							//Set column definition initialisation properties.
							"columns": [
								//{"data": "s_barcode"},
								{"data": "tanggalTransaksi"},
								{"data": "s_barcode"},
								{"data": 'stockAkhir'},
								{"data": 'jumlahTerjual'},
								//{"data": 'newCurrentStock'},
								{"data": 'merek'},
								{"data": 's_kode_model'},
								{"data": 'warna'},
								{"data": 's_kode_ukuran'},
								//{"data": "action"},
							],

						});

					});
				</script>
				<!-- End penambahan data temp penjualan --> 
	</body>
</html>
