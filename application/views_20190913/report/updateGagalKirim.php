<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container">

            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <h4 class="page-title">Laporan</h4>
                    <ol class="breadcrumb">
                        <li><a href="<?php echo site_url('parameter/data_jenis_materi'); ?>">Data Transaksi</a></li>
                        <li class="active">Gagal Kirim</li>
                    </ol>
                </div>
            </div>
            <p><?php echo $this->session->flashdata('message');?></p>

			<div class="row">
				<div class="col-sm-12">
					<div class="card-box">
							<form method="post" action="<?php echo site_url('transaksi/updateStatusPesanan'); ?>" role="form"/>
							<?php foreach($updateGagalKirim as $row1):?>
							<?php
								$s_id_pesanan = $this->enc->fogit($row1->s_id_pesanan);
								$s_id_mp = $row1->s_id_mp;
                                $s_no_pesanan = $row1->s_no_pesanan;
								$d_tanggal_pesanan = $row1->d_tanggal_pesanan;
								$s_nama_pembeli = $row1->s_nama_pembeli;
                                $s_no_telp = $row1->s_no_telp;
                                $d_harga_ritel = $row1->d_harga_ritel;
                                $n_jumlah_pesanan = $row1->n_jumlah_pesanan;
                                $metode_pembayaran = $row1->metode_pembayaran;
                                $status_pesanan = $row1->status_pesanan;
                                $s_id_metode = $row1->s_id_metode;
                                $s_id_status_pesanan = $row1->s_id_status_pesanan;
							?>
							<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
							<input type="hidden" name="s_id_pesanan" value="<?php echo $s_id_pesanan; ?>">
							<div class="row">
								<div class="col-lg-6">

										<div class="form-group">
											<label class="col-sm-3 control-label">No. Pesanan</label>
											<div class="col-sm-9">
												<input type="text" name="s_no_pesanan" class="form-control" placeholder="No. Invoice" autofocus="true" id="s_no_pesanan" value="<?php echo $s_no_pesanan; ?>" disabled>
												<?php echo form_error('s_no_pesanan'); ?>
											</div>
										</div>

										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>

										<div class="form-group">
											<label class="col-sm-3 control-label">Nama Pembeli</label>
											<div class="col-sm-9">
												<input type="text" name="s_nama_pembeli" class="form-control" placeholder="Nama Pembeli" autofocus="true" id="s_nama_pembeli" value="<?php echo $s_nama_pembeli; ?>" disabled>
												<?php echo form_error('s_nama_pembeli'); ?>
											</div>
										</div>

										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>

										<div class="form-group">
											<label class="col-sm-3 control-label">Metode Pembayaran*</label>
											<div class="col-sm-9">
												<select class="form-control" name="s_id_metode" disabled>

												<?php foreach ($getMetodePembayaran as $list): ?>
												<option value="<?php echo $list->s_id_metode; ?>" <?php if($s_id_metode == $list->s_id_metode){echo"selected";} ?> />
													<?php echo $list->s_desc; ?></option>
												<?php endforeach; ?>
												</select>
												<?php echo form_error('s_id_metode'); ?>
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label">Status*</label>
											<div class="col-sm-9">
												<select class="form-control" name="s_id_status_pesanan" disabled>
												<?php foreach ($getStatusPesanan as $data): ?>
												<option value="<?php echo $data->s_id_status_pesanan; ?>" <?php if($s_id_status_pesanan == $data->s_id_status_pesanan){echo"selected";} ?> /><?php echo $data->s_desc; ?></option>										
												<?php endforeach; ?>
												</select>
												<?php echo form_error('s_id_status_pesanan'); ?>
											</div>
										</div>
								</div>
							
								<div class="col-lg-6">
										<div class="form-group">
											<label class="col-sm-3 control-label">Jumlah Pesanan</label>
											<div class="col-sm-9">
												<input type="text" name="n_jumlah_pesanan" class="form-control" placeholder="Jumlah Pesanan" autofocus="true" id="n_jumlah_pesanan" value="<?php echo $n_jumlah_pesanan; ?>" disabled>
												<?php echo form_error('n_jumlah_pesanan'); ?>
											</div>
										</div>

										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>

										<div class="form-group">
											<label class="col-sm-3 control-label">No. Telp</label>
											<div class="col-sm-9">
												<input type="text" name="s_no_telp" class="form-control" placeholder="No. Telp" id="s_no_telp" value="<?php echo $s_no_telp; ?>" disabled>
												<?php echo form_error('s_no_telp'); ?>
											</div>
										</div>

										<div class="form-group">

											<div class="form-group">
												<label class="col-sm-3 control-label"></label>
												<div class="col-sm-9">&nbsp;
												</div>
											</div>

											<label class="col-sm-3 control-label">Harga Retail*</label>
											<div class="col-sm-9">
												<input type="text" name="d_harga_ritel" class="form-control" placeholder="Harga Retail" value="<?php echo $d_harga_ritel; ?>" disabled>
												<?php echo form_error('d_harga_ritel'); ?>
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label">Tanggal Pesanan*</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="d_tanggal_pesanan" placeholder="yyyy-mm-dd" value="<?php echo $d_tanggal_pesanan; ?>" disabled>
												<?php echo form_error('d_tanggal_pesanan'); ?>
											</div>
										</div>
										
								</div>
								<div class="col-lg-12">
									<div class="form-group">
										<label class="col-sm-3 control-label"></label>
										<div class="col-sm-9">&nbsp;
										</div>
									</div>
									<div class="form-group">
											<label class="col-sm-3 control-label">Tanggal Update Pesanan*</label>
											<div class="col-sm-9">
												<input type="text" class="form-control datepicker-autoclose" name="d_tanggal_update_pesanan" placeholder="yyyy-mm-dd">
												<?php echo form_error('d_tanggal_update_pesanan'); ?>
											</div>
										</div>
								</div>
							<?php endforeach;?>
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

