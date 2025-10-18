<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container">

            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <h4 class="page-title">Transaksi</h4>
                    <ol class="breadcrumb">
                        <li><a href="<?php echo site_url('stock/dataStock'); ?>">Stock Barang</a></li>
                        <li><a href="<?php echo site_url('scanner/cetakBarcode'); ?>" target="_blank">Cetak Barcode</a></li>
                        <li><a href="<?php echo site_url('scanner/clearBarcode'); ?>">Clear Barcode</a></li>
						<li><a href="<?php echo site_url('scanner/tempBarcode'); ?>" target="_blank">Temporary Barcode</a></li>
                        <li class="active">Import Barcode</li>
                    </ol>
                </div>
            </div>
            <p><?php echo $this->session->flashdata('message');?></p>

			<div class="row">
				<div class="col-sm-12">
					<div class="card-box">
							<form method="post" action="<?php echo site_url('scanner/prosesImportBarcode'); ?>" role="form" enctype="multipart/form-data"/>
							<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
							<div class="row">
								<div class="col-lg-12">

										<div class="form-group">
											<label class="col-sm-2 control-label">Import Barcode</label>
											<div class="col-sm-10">
												<input type="file" name="s_import_file" class="form-control"  id="s_import_file" >
												<?php echo form_error('s_import_file'); ?>
											</div>
										</div>

										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>

								</div>

								<div class="col-lg-6">
									<div class="form-group">
										<label class="col-sm-3 control-label"></label>
										<div class="col-sm-9">&nbsp;
										</div>
									</div>

									<div class="form-group">
										<button type="submit" class="btn btn-primary">
										<i class="fa fa-floppy-o"></i>
											Simpan
										</button>
										<button type="reset" class="btn btn-danger">
										<i class="fa fa-trash-o"></i>
											Reset
										</button>
									</div>
								</div>
							</form>
					</div>
				</div>
			</div>

		</div> <!-- container -->

    </div> <!-- content -->
</div>
