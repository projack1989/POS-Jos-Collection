<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container">

            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <h4 class="page-title">Stock</h4>
                    <ol class="breadcrumb">
                        <li><a href="<?php echo site_url('stock/dataStock'); ?>">Data Stocks</a></li>
                        <li class="active">Tambah Stock</li>
                    </ol>
                </div>
            </div>
            <p><?php echo $this->session->flashdata('message');?></p>

			<div class="row">
				<div class="col-sm-12">
					<div class="card-box">
            <form method="post" action="<?php echo site_url('stock/prosesUpdateStock'); ?>">
            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
							<div class="row">
                <?php foreach($updateStock as $listStock):?>
                <?php
                  $s_id_stock_barang = $listStock->s_id_stock_barang;

                  $s_desc_kode_merek = $listStock->s_desc_kode_merek;
                  $merek = $listStock->merek;
                  $s_kode_model = $listStock->s_kode_model;
                  $warna = $listStock->warna;
                  $s_kode_ukuran = $listStock->s_kode_ukuran;
                  $n_jumlah = $listStock->n_jumlah;
                  $s_id_kode_merek = $listStock->s_id_kode_merek;
                  $s_id_warna = $listStock->s_id_warna;
                  $s_id_kode_model = $listStock->s_id_kode_model;
                  $s_id_ukuran = $listStock->s_id_ukuran;
                  $s_barcode = $listStock->s_barcode;
                ?>
              	<div class="col-lg-6">
                  <input type="hidden" name="s_id_stock_barang" value="<?php echo $this->enc->fogit($s_id_stock_barang); ?>">
                  <div class="form-group">
                    <label class="col-sm-3 control-label">Merek</label>
                    <div class="col-sm-9">
                      <select class="form-control" name="s_id_kode_merek" disabled>
                      <?php foreach ($getMerek as $listMerek): ?>
                      <option value="<?php echo $listMerek->s_id_kode_merek; ?>"<?php if($s_id_kode_merek == $listMerek->s_id_kode_merek){ echo ' selected'; } ?>/>
                        <?php echo $listMerek->s_desc_kode_merek; ?> - <?php echo $listMerek->s_desc; ?></option>
                      <?php endforeach; ?>
                      </select>
                      <?php echo form_error('s_id_kode_merek'); ?>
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
                        <select class="form-control" name="s_id_warna" disabled>
                            <?php foreach ($getWarna as $listWarna): ?>
                            <option value="<?php echo $listWarna->s_id_warna; ?>"<?php if($s_id_warna == $listWarna->s_id_warna){ echo ' selected'; } ?>/>
                            <?php echo $listWarna->s_desc; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php echo form_error('s_id_warna'); ?>
                      </div>
                    </div>

										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>

                    <div class="form-group">
                      <label class="col-sm-3 control-label">Stock Sekarang</label>
                      <div class="col-sm-9">
                        <input type="text" name="n_Stock_sekarang" class="form-control" value="<?php echo $n_jumlah; ?>" disabled>
												<?php echo form_error('n_Stock_sekarang'); ?>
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
                        <input type="text" name="s_barcode" class="form-control" value="<?php echo $s_barcode; ?>">
												<?php echo form_error('s_barcode'); ?>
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
                    <label class="col-sm-3 control-label">Model</label>
                    <div class="col-sm-9">
                      <select class="form-control" name="s_id_kode_model" disabled>
                          <?php foreach ($getModel as $listModel): ?>
                          <option value="<?php echo $listModel->s_id_kode_model; ?>"<?php if($s_id_kode_model == $listModel->s_id_kode_model){ echo ' selected'; } ?>/>
                          <?php echo $listModel->s_kode_model; ?></option>
                          <?php endforeach; ?>
                      </select>
                      <?php echo form_error('s_id_kode_model'); ?>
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
                        <select class="form-control" name="s_id_ukuran" disabled>
                            <?php foreach ($getUkuran as $listUkuran): ?>
                            <option value="<?php echo $listUkuran->s_id_kode_ukuran; ?>"<?php if($s_id_ukuran == $listUkuran->s_id_kode_ukuran){ echo ' selected'; } ?>/>
                            <?php echo $listUkuran->s_kode_ukuran; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php echo form_error('s_id_ukuran'); ?>
                      </div>
                    </div>

										<div class="form-group">

											<div class="form-group">
												<label class="col-sm-3 control-label"></label>
												<div class="col-sm-9">&nbsp;
												</div>
											</div>

											<label class="col-sm-3 control-label">Jumlah</label>
											<div class="col-sm-9">
												<input type="text" name="n_jumlah" class="form-control" value="<?php echo set_value('n_jumlah'); ?>">
												<?php echo form_error('n_jumlah'); ?>
											</div>
										</div>

										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>
                    
                    <div class="form-group">
                      <label class="col-sm-3 control-label">Proses</label>
                      <div class="col-sm-9">
                        <select class="form-control" name="s_id_proses">
                          <option value="1"/>Tambahkan</option>
                          <option value="2"/>Kurangi</option>
                        </select>
                        <?php echo form_error('s_id_metode'); ?>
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
                  <?php endforeach; ?>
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
