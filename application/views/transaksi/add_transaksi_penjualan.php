<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container">

            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <h4 class="page-title">Transaksi</h4>
                    <ol class="breadcrumb">
                        <li><a href="<?php echo site_url('transaksi/dataPenjualan'); ?>">Data Transaksi</a></li>
                        <li class="active">Tambah Transaksi</li>
                    </ol>
                </div>
            </div>
            <p><?php echo $this->session->flashdata('message');?></p>

			<div class="row">
				<div class="col-sm-12">
					<div class="card-box">
							<form method="post" action="<?php echo site_url('transaksi/proses_transaksi'); ?>" role="form"/>
							<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
							<div class="row">
								<div class="col-lg-6">

										<div class="form-group">
											<label class="col-sm-3 control-label">No. Pesanan</label>
											<div class="col-sm-9">
												<input type="text" name="s_no_pesanan" class="form-control" placeholder="No. Invoice" autofocus="true" id="s_no_pesanan" >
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
												<input type="text" name="s_nama_pembeli" class="form-control" placeholder="Nama Pembeli" autofocus="true" id="s_nama_pembeli" >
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
												<select class="form-control" name="s_id_metode">

												<?php foreach ($getMetodePembayaran as $list): ?>
												<option value="<?php echo $list->s_id_metode; ?>">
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
												<select class="form-control" name="s_id_status_pesanan">
												<?php foreach ($getStatusPesanan as $data): ?>
												<option value="<?php echo $data->s_id_status_pesanan; ?>"><?php echo $data->s_desc; ?></option>										
												<?php endforeach; ?>
												</select>
												<?php echo form_error('s_id_status_pesanan'); ?>
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label">Tanggal Kirim</label>
											<div class="col-sm-9">
												<input type="text" class="form-control datepicker-autoclose" name="d_tanggal_kirim" placeholder="yyyy-mm-dd" >
												<?php echo form_error('d_tanggal_kirim'); ?>
											</div>
										</div>
								</div>
							
								<div class="col-lg-6">
										<div class="form-group">
											<label class="col-sm-3 control-label">Jumlah Pesanan</label>
											<div class="col-sm-9">
												<input type="text" name="n_jumlah_pesanan" class="form-control" placeholder="Jumlah Pesanan" autofocus="true" id="n_jumlah_pesanan" >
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
												<input type="text" name="s_no_telp" class="form-control" placeholder="No. Telp" id="s_no_telp" >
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
												<input type="text" name="d_harga_ritel" class="form-control" placeholder="Harga Retail">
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
												<input type="text" class="form-control datepicker-autoclose" name="d_tanggal_pesanan" placeholder="yyyy-mm-dd" >
												<?php echo form_error('d_tanggal_pesanan'); ?>
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>
										<div class="form-group">
											<label class="col-sm-3 control-label">Catatan</label>
											<div class="col-sm-9">
												<textarea class="form-control" name="s_catatan" placeholder="Catatan" ></textarea>
												<?php echo form_error('s_catatan'); ?>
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

