<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container">

            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <h4 class="page-title">Transaksi</h4>
                    <ol class="breadcrumb">
                        <li><a href="<?php echo site_url('transaksi/dataPenjualan'); ?>">Data Penjualan</a></li>
                        <li class="active">Import Lazada Manifest</li>
                    </ol>
                </div>
            </div>
            <p><?php echo $this->session->flashdata('message');?></p>

			<div class="row">
				<div class="col-sm-12">
					<div class="card-box">
							<form method="post" action="<?php echo site_url('transaksi/prosesImportManifestLazada'); ?>" role="form" enctype="multipart/form-data"/>
							<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
							<div class="row">
								<div class="col-lg-12">
										<div class="form-group">
											<label class="col-sm-2 control-label">Tanggal Manifest</label>
											<div class="col-sm-10">
												<input type="text" name="d_tanggal_manifest" class="form-control datepicker-autoclose"  id="d_tanggal_manifest" >
												<?php echo form_error('d_tanggal_manifest'); ?>
											</div>
										</div>

										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>

										<div class="form-group">
											<label class="col-sm-2 control-label">Import Data</label>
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
