<div class="content-page">
				<!-- Start content -->
				<div class="content">
					<div class="container">

						<!-- Page-Title -->
						<div class="row">
							<div class="col-sm-12">
								<h4 class="page-title">Transaksi</h4>
								<ol class="breadcrumb">
									<li>
										<a href="">Data</a>
									</li>
									<li>
										<a href="<?php echo site_url('scanner/testCetak'); ?>" target="_BLANK">Barcode</a>
									</li>
									<li class="active">
										Pilih Stock Barang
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
										<form method="post" action="<?php echo site_url('scanner/prosesCetakBarcode'); ?>" role="form"/>
										<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
										<table id="newdatatable" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th><input type="checkbox" name="all" id="checkAll2"/></th>
														<th>No</th>
														<th>Merek</th>
														<th>Model</th>
														<th>Warna</th>
														<th>Barcode</th>
														<th>Ukuran</th>
														<th>Stock</th>
														<th>Jumlah Barcode</th>
													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($dataStock as $listStock):?>
												<?php
													$s_id_stock_barang = $listStock->s_id_stock_barang;

													$s_desc_kode_merek = $listStock->s_desc_kode_merek;
													$s_barcode = $listStock->s_barcode;
													$merek = $listStock->merek;
													$s_kode_model = $listStock->s_kode_model;
													$warna = $listStock->warna;
													$s_kode_ukuran = $listStock->s_kode_ukuran;
													$n_jumlah = $listStock->n_jumlah;

												?>
													<tr>
														<td><input type="checkbox" name="s_barcode[]" value="<?php echo $s_barcode; ?>"/></td>
														<td><?php echo $no++; ?>
														<td><?php echo $merek; ?></td>
														<td><?php echo $s_kode_model; ?></td>
														<td><?php echo $warna; ?></td>
														<td><?php echo $s_barcode; ?></td>
														<td><?php echo $s_kode_ukuran; ?></td>
														<td><?php echo $n_jumlah; ?></td>
														<td><input type="text" name="n_jumlah_barcode[]" value="<?php echo $s_barcode."-"; ?>"/></td>
													</tr>
												<?php endforeach; ?>
												</tbody>
											</table>
											<button type="submit" class="btn btn-primary">
											<i class="fa fa-floppy-o"></i>
												Proses Barcode
											</button>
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
