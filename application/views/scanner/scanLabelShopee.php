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
                        <li><a href="<?php echo site_url('scanner/dataTempPenjualan'); ?>">Data Scan Shopee</a></li>
						<!-- <li><a href="" data-toggle="modal" data-target="#con-close-modal">Import Data Temp Penjualan</a></li>-->
                        <li class="active">Scanner</li>
                    </ol>
                </div>
            </div>

            <p><?php echo $this->session->flashdata('message');?></p>
            <div class="row">

								<div class="card-box">
									<!--<form method="post" action="<?php echo site_url('user/save_user'); ?>">-->
									<form id="submitBarcode">
									<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
										<div class="form-group">
											<label for="userName">Scan Barcode Shopee Di sini*</label>
											<input type="text" name="s_package_tracking_number" parsley-trigger="change"  class="form-control" id="s_package_tracking_number" autofocus="true" onmouseover="this.focus();" >
											<?php echo form_error('s_package_tracking_number'); ?>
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
										<table id="dataLabelShopeeToday" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>Tanggal Transaksi</th>
														<th>OrderNumber</th>
														<th>TrackingNumber</th>
														<th>TanggalScan</th>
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
