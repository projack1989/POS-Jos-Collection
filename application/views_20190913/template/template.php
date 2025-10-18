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
			var table;
			$(document).ready(function(){
				$('#grandTotal').prop('readonly', true);
				$('#kembalian').prop('readonly', true);
				kolom();
				$("#diskon_persen").on("change", function () {
					// Clear
					$("#diskon_rupiah").val('');
					$("#bayar").val('');
					$("#kembalian").val('');		
					//Get
					var totalHarga = $('#totalHarga').val();
					var diskon_persen = $('#diskon_persen').val();
					var countGrandTotal = totalHarga - (totalHarga * diskon_persen) / 100;
					// Set
					grandTotal = $('#grandTotal').val(countGrandTotal);
				});	
				$("#diskon_rupiah").on("change", function () {
					// Clear
					$("#diskon_persen").val('');
					$("#bayar").val('');
					$("#kembalian").val('');		
					//Get
					var totalHarga = $('#totalHarga').val();
					var diskon_rupiah = $('#diskon_rupiah').val();
					var countGrandTotal = totalHarga - diskon_rupiah;
					// Set
					grandTotal = $('#grandTotal').val(countGrandTotal);					
				});	

				$("#bayar").on("change", function () {
					//Get
					var grandTotal = $('#grandTotal').val();
					var bayar = $('#bayar').val();
					//var diskon_rupiah = $('#diskon_rupiah').val();
					var kembalian = bayar - grandTotal;
					// Set
					$('#kembalian').val(kembalian);					
				});	
				
				$("#kode_barcode").on("change", function () {
			 		//var kode_barcode = $('#kode_barcode').val();
			 		var kode_barcode = $("input#kode_barcode").val();
			 		//alert(kode_barcode);
			 		
			 		$.ajax({
				       	type: "POST",
				       	url: "<?php echo base_url('transaksi/saveTempTransaction/'); ?>",
				       	data:{kode_barcode:kode_barcode},
				       	dataType:"json",
			            success:function(response){
			            	//if(response){
			            	if(response.pesan == 1){
				            	$("#kode_barcode").val('');		
				                kolom();		        
				            }else if(response.pesan == 2){
				            	alert('transaksi gagal, silahkan ulangi');
				            	$("#kode_barcode").val('');		
				                kolom();
				            }else if(response.pesan == 3){
				            	alert('Barang tidak ditemukan');
				            	$("#kode_barcode").val('');		
				                kolom(); 
				            }else if(response.pesan == 4){
				            	alert('Stok Barang Habis');
				            	$("#kode_barcode").val('');		
				                kolom();  
				            }else if(response.pesan == 5){
				            	alert('Harga Jual Barang belum dibuat. Silahkan buat harga jual');
				            	$("#kode_barcode").val('');		
				                kolom();            	 
			            	}else{
			            		alert('Script 500');
			            		$("#kode_barcode").val('');		
				                kolom();	
			            	}
			            },
			            error:function(data){
			            	alert('Barang tidak ditemukan');
			            }
				    });
				    
				});

				function kolom(){
				  	site_url = '<?=site_url()?>';
				  	$.get(site_url+'/transaksi/daftarkeranjang', function(data) {
				    	$(".keranjang").html(data);
				  	});
				}
			});
			
		</script>	
		
	</body>
</html>
