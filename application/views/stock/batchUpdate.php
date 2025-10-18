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
										<a href="#">Data</a>
									</li>
									<li class="active">
										Update Batch Stock Barang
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
										<form method="post" action="<?php echo site_url('stock/prosesBatchUpdate'); ?>" role="form"/>
										<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
										<table class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>Merek</th>
														<th>Model</th>
														<th>Warna</th>
														<th>Ukuran</th>
														<th>Stock Sekarang</th>
													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($batchUpdate as $listStock):?>
												<?php
													$s_id_stock_barang = $listStock->s_id_stock_barang;
                                                    $s_barcode = $listStock->s_barcode;
													$s_desc_kode_merek = $listStock->s_desc_kode_merek;
													$merek = $listStock->merek;
													$s_kode_model = $listStock->s_kode_model;
													$warna = $listStock->warna;
													$s_kode_ukuran = $listStock->s_kode_ukuran;
													$n_jumlah = $listStock->n_jumlah;

												?>
													<tr>
														<td><?php echo $no++; ?>
														<td><?php echo $merek; ?></td>
														<td><?php echo $s_kode_model; ?></td>
														<td><?php echo $warna; ?></td>
														<td><?php echo $s_kode_ukuran; ?></td>
														<td>
															<input type="text" name="s_barcode[]" value="<?php echo $s_barcode; ?>"/>
															<input type="text" name="s_id_stock_barang[]" value="<?php echo $s_id_stock_barang; ?>" />
															<input type="hidden" name="jumlahStock[]" value="<?php echo $n_jumlah; ?>" />
														</td>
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
