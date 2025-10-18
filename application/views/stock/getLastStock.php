<div class="content-page">
				<!-- Start content -->
				<div class="content">
					<div class="container">

						<!-- Page-Title -->
						<div class="row">
							<div class="col-sm-12">
								<h4 class="page-title">Stock</h4>
								<ol class="breadcrumb">
									<li>
									<a href="<?php echo site_url("stock/dataStock"); ?>">Data</a>
									</li>
									<li>
										<a href="<?php echo site_url("stock/multipleUpdate/"); ?>">Update Stock Barang Ukuran <?php echo $s_kode_ukuran; ?></a>
									</li>
								</ol>
							</div>
						</div>
						<style type="text/css">
						#overFlow{
							width:99%;

							overflow:auto;

							padding:2px 2 2 2px;
							font-size:12px;
							margin:10px 0 0 0;
						}
						</style>
						<div id="overFlow1">
							<p><?php echo $this->session->flashdata('message');?></p>
							<div class="row">
								<div class="col-sm-12">
									<div class="card-box">
										<form method="post" action="<?php echo site_url('stock/prosesLastStock'); ?>" role="form"/>
										<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
										<input type="hidden" name="s_status_stock" value="<?php echo $s_status_stock; ?>">
										<input type="hidden" name="s_id_kode_ukuran" value="<?php echo $s_id_kode_ukuran; ?>">
										
										<div class="row">
											<div class="col-lg-12">

													<div class="form-group">
														<label class="col-sm-2 control-label">Tanggal Transaksi</label>
														<div class="col-sm-10">
															<input type="text" name="d_tanggal_transaksi" class="form-control datepicker-autoclose" id="s_tanggal_transaksi">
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
										</div>
										
										<table id="getLastStock" class="table table-striped table-bordered" style="width:100%">
												<thead>
													<tr>
														<th>No</th>
														<th>Model</th>
														<th>Warna</th>
														<th>Stock Sekarang</th>
														<th>
															<?php 
																if($s_status_stock == '0'){
																	echo"Kurangi Stock";
																}else{
																	echo"Tambahkan Stock";
																}
															?>
														</th>
													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($getLastStock as $listStock):?>
												<?php
													$s_id_stock_barang = $listStock->s_id_stock_barang;

													$s_desc_kode_merek = $listStock->s_desc_kode_merek;
													$merek = $listStock->merek;
													$s_kode_model = $listStock->s_kode_model;
													$warna = $listStock->warna;
													$s_kode_ukuran = $listStock->s_kode_ukuran;
													$n_jumlah = $listStock->n_jumlah;

												?>
													<tr>
														<td><?php echo $no++; ?>
														<td><?php echo $s_kode_model; ?></td>
														<td><?php echo $warna; ?></td>
														<td>
															<input type="hidden" name="s_barcode[]"/>
															<input type="hidden" name="s_id_stock_barang[]" value="<?php echo $s_id_stock_barang; ?>" />
															<input type="text" class="form-control" name="lastStock[]" value="<?php echo $n_jumlah; ?>" readonly/>
														</td>
														<td><input type="text" class="form-control" name="jumlahStock[]" value="0" /></td>
													</tr>
												<?php endforeach; ?>
												</tbody>
											</table>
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
											</form>
									</div>
								</div>
							</div>
                        </div>


                    </div> <!-- container -->

                </div> <!-- content -->

                <footer class="footer">
                    2015 © Ubold.
                </footer>

            </div>
