<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container">

            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <h4 class="page-title">Stock</h4>
                    <ol class="breadcrumb">
                        <li><a href="<?php echo site_url('stock/dataStock'); ?>">Data Stock</a></li>
                        <li class="active">Tambah Stock</li>
                    </ol>
                </div>
            </div>
            <p><?php echo $this->session->flashdata('message');?></p>

			<div class="row">
				<div class="col-sm-12">
					<div class="card-box">
            <form method="post" action="<?php echo site_url('scanner/prosesUpdateStock'); ?>">
            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
              <?php 
                  foreach($editTempStock as $row):
                    $s_barcode = $row->s_barcode;
                    $tanggalTransaksi = $row->tanggalTransaksi;
                    $stockAkhir = $row->stockAkhir;
                    $jumlahTerjual = $row->jumlahTerjual;
                    $s_id_stock_barang = $row->s_id_stock_barang;
                    $merek = $row->merek;
                    $s_kode_model = $row->s_kode_model;
                    $warna = $row->warna;
                    $s_kode_ukuran = $row->s_kode_ukuran;
                    $newCurrentStock = $stockAkhir - $jumlahTerjual;
                    $value = $s_barcode.'-'.$jumlahTerjual.'-'.$newCurrentStock;
              ?>
							<div class="row">
								<div class="col-lg-6">
                  <input type="hidden" name="s_barcode" value="<?php echo $this->enc->fogit($s_barcode); ?>">
                  <div class="form-group">
                    <label class="col-sm-3 control-label">Tanggal Transaksi</label>
                    <div class="col-sm-9">
												<input type="text" name="n_jumlah" class="form-control" value="<?php echo $tanggalTransaksi; ?>" disabled>
												<?php echo form_error('n_jumlah'); ?>
											</div>
                  </div>

										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>

                    <div class="form-group">
                      <label class="col-sm-3 control-label">Barcode</label>
                      <div class="col-sm-9">
												<input type="text" name="n_jumlah" class="form-control" value="<?php echo $s_barcode; ?>" disabled>
												<?php echo form_error('n_jumlah'); ?>
											</div>
                    </div>

										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>

                    <div class="form-group">
                      <label class="col-sm-3 control-label">Stock Akhir</label>
                      <div class="col-sm-9">
												<input type="text" name="n_jumlah" class="form-control" value="<?php echo $stockAkhir; ?>" disabled>
												<?php echo form_error('n_jumlah'); ?>
											</div>
                    </div>
										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>

                    <div class="form-group">
                      <label class="col-sm-3 control-label">Terjual</label>
                      <div class="col-sm-9">
												<input type="text" name="n_jumlah" class="form-control" value="<?php echo $jumlahTerjual; ?>">
												<?php echo form_error('n_jumlah'); ?>
											</div>
                    </div>
										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>

								</div>

								<div class="col-lg-6">
                    <!--
                  <div class="form-group">
                    <label class="col-sm-3 control-label">Stock Terbaru</label>
                    <div class="col-sm-9">
												<input type="text" name="n_jumlah" class="form-control" value="<?php echo $newCurrentStock; ?>">
												<?php echo form_error('n_jumlah'); ?>
											</div>
                  </div>

										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>
                    -->
                    <div class="form-group">
                      <label class="col-sm-3 control-label">Merek</label>
                      <div class="col-sm-9">
												<input type="text" name="n_jumlah" class="form-control" value="<?php echo $merek; ?>" disabled>
												<?php echo form_error('n_jumlah'); ?>
											</div>
                    </div>

										<div class="form-group">

											<div class="form-group">
												<label class="col-sm-3 control-label"></label>
												<div class="col-sm-9">&nbsp;
												</div>
											</div>

											<label class="col-sm-3 control-label">Model</label>
											<div class="col-sm-9">
												<input type="text" name="n_jumlah" class="form-control" value="<?php echo $s_kode_model; ?>" disabled>
												<?php echo form_error('n_jumlah'); ?>
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>

                    <div class="form-group">
                    <label class="col-sm-3 control-label">Warna</label>
                    <div class="col-sm-9">
												<input type="text" name="n_jumlah" class="form-control" value="<?php echo $warna; ?>" disabled>
												<?php echo form_error('n_jumlah'); ?>
											</div>
                  </div>

										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>

                    <div class="form-group">
                    <label class="col-sm-3 control-label">Ukuran</label>
                    <div class="col-sm-9">
												<input type="text" name="n_jumlah" class="form-control" value="<?php echo $s_kode_ukuran; ?>" disabled>
												<?php echo form_error('n_jumlah'); ?>
											</div>
                  </div>

										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>


								</div>
								<div class="col-lg-12">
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
											Update
										</button>
										<button type="reset" class="btn btn-danger">
										<i class="fa fa-trash-o"></i>
											Reset
										</button>
									</div>
								</div>
                  <?php endforeach; ?>
							</form>
					</div>
				</div>
			</div>

		</div> <!-- container -->

    </div> <!-- content -->
</div>
