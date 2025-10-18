<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container">

            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <h4 class="page-title">Transaksi</h4>
                    <ol class="breadcrumb">
                        <li><a href="<?php echo site_url('report/laporanTransaksi'); ?>">Data Penjualan</a></li>
                        <li class="active">Status Pengiriman</li>
                    </ol>
                </div>
            </div>
            <p><?php echo $this->session->flashdata('message');?></p>

			<div class="row">
				<div class="col-sm-12">
					<div class="card-box">
							<form method="post" action="<?php echo site_url('transaksi/updateStatusPesanan2'); ?>" role="form"/>
							<?php foreach($editDataPenjualan2 as $row1):?>
							<?php
								$status_pesanan = $row1->status_pesanan;
                $s_order_number = $row1->s_order_number;
                $s_package_tracking_number = $row1->s_package_tracking_number;
                $n_pieces_number = $row1->n_pieces_number;
                $d_tanggal_manifest = $row1->d_tanggal_manifest;
                $s_id_status_pesanan = $row1->s_id_status_pesanan;
							?>
							<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
							<input type="hidden" name="s_id_pesanan" value="<?php echo $s_order_number; ?>">
							<div class="row">
								<div class="col-lg-6">

										<div class="form-group">
											<label class="col-sm-3 control-label">No. Pesanan</label>
											<div class="col-sm-9">
												<input type="text" name="s_order_number" class="form-control" placeholder="No. Pesanan" autofocus="true" id="s_order_number" value="<?php echo $s_order_number; ?>" readonly>
												<?php echo form_error('s_order_number'); ?>
											</div>
										</div>

										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>

                    <div class="form-group">
											<label class="col-sm-3 control-label">Tracking Number</label>
											<div class="col-sm-9">
												<input type="text" name="s_package_tracking_number" class="form-control" placeholder="No. Pesanan" autofocus="true" id="s_order_number" value="<?php echo $s_package_tracking_number; ?>" disabled>
												<?php echo form_error('s_order_number'); ?>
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
											<label class="col-sm-3 control-label">Jumlah Pesanan</label>
											<div class="col-sm-9">
												<input type="text" name="n_jumlah_pesanan" class="form-control" placeholder="Jumlah Pesanan" autofocus="true" id="n_jumlah_pesanan" value="<?php echo $n_pieces_number; ?>" disabled>
												<?php echo form_error('n_jumlah_pesanan'); ?>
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
												<option value="<?php echo $data->s_id_status_pesanan; ?>" <?php if($s_id_status_pesanan == $data->s_id_status_pesanan){echo"selected";} ?> /><?php echo $data->s_desc; ?></option>
												<?php endforeach; ?>
												</select>
												<?php echo form_error('s_id_status_pesanan'); ?>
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
