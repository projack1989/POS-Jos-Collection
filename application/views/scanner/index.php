<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container">

            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <h4 class="page-title">Transaksi</h4>
                    <ol class="breadcrumb">
                        <li><a href="#">Form</a></li>
                        <li><a href="<?php echo site_url('scanner/dataTempPenjualan'); ?>">Data Temp Penjualan</a></li>
						<li><a href="" data-toggle="modal" data-target="#con-close-modal">Import Data Temp Penjualan</a></li>
                        <li class="active">Scanner</li>
                    </ol>
                </div>
            </div>

			<!--  Modal content for the above example -->
			<div id="con-close-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
				<div class="modal-dialog"> 
					<form method="post" action="<?php echo site_url('scanner/importTempPenjualan'); ?>" role="form" enctype="multipart/form-data">
					<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
					<div class="modal-content"> 
						<div class="modal-header"> 
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button> 
							<h4 class="modal-title">Import File Excel ke sini</h4> 
						</div> 
						<div class="modal-body"> 
							<div class="row"> 
								
								<div class="col-md-12"> 
									<div class="form-group">
										<label class="col-sm-2 control-label">Import Excel</label>
										<div class="col-sm-10">
											<input type="file" name="s_import_temp_penjualan" class="form-control"  id="s_import_temp_penjualan" >
											<?php echo form_error('s_import_temp_penjualan'); ?>
										</div>
									</div>
								</div>
								
							</div> 
						</div> 
						<div class="modal-footer"> 
							<a href="<?php echo site_url(); ?>assets/templateImport/templateImportTempPenjualan.ods" class="btn btn-default waves-effect">Download Template</a> 
							<button type="submit" class="btn btn-info waves-effect waves-light">Import</button> 
						</div> 
					</div> 
					</form>
				</div>
			</div><!-- /.modal -->

            <p><?php echo $this->session->flashdata('message');?></p>
            <div class="row">

								<div class="card-box">
									<!--<form method="post" action="<?php echo site_url('user/save_user'); ?>">-->
									<form id="submitBarcode">
									<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
										<div class="form-group">
											<label for="userName">Scan Barcode Di sini*</label>
											<input type="text" name="s_barcode" parsley-trigger="change"  class="form-control" id="s_barcode" autofocus="true" onmouseover="this.focus();" >
											<?php echo form_error('s_barcode'); ?>
										</div>
										<!--
										<div class="form-group text-right m-b-0">
											<button class="btn btn-primary waves-effect waves-light" type="submit">
												Submit
											</button>
											<button type="reset" class="btn btn-default waves-effect waves-light m-l-5">
												Cancel
											</button>
										</div>
										-->
									</form>
								</div>
							</div>

						</div>

						<div id="overFlow1">

						<div class="col-lg-12">

							<div class="alert btn-inverse waves-effect waves-light alert-dismissible" id="success" style="display:none;">
							<a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
							</div>

							<div class="alert btn-danger waves-effect waves-light alert-dismissible"" id="error" style="display:none;">
							<a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
						</div>

							<div class="row">
								<div class="col-sm-12">
									<div class="card-box">
										<table id="dataTempPenjualan" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>Tanggal Transaksi</th>
														<th>Barcode</th>
														<th>Stock Akhir</th>
														<th>Terjual</th>

														<th>Merek</th>
														<th>Model</th>
														<th>Warna</th>
														<th>Ukuran</th>
													</tr>
												</thead>
												<tbody>
												</tbody>
											</table>
											<a href="<?php echo site_url("scanner/dataTempPenjualan"); ?>" class="btn btn-primary">
											<i class="fa fa-floppy-o"></i>
												Proses Transaksi
											</a>
									</div>
								</div>
						</div>

		       </div> <!-- container -->

    </div> <!-- content -->
</div>
