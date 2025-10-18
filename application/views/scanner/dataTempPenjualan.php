<div class="content-page">
				<!-- Start content -->
				<div class="content">
					<div class="container">

						<!-- Page-Title -->
						<div class="row">
							<div class="col-sm-12">
								<h4 class="page-title">Form</h4>
								<ol class="breadcrumb">
									<li>
										<a href="<?php echo site_url('scanner/index'); ?>">Scan Barcode</a>
									</li>
									<li class="active">
										Data Temp Penjualan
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
										<form method="post" action="<?php echo site_url('scanner/prosesTempPenjualan'); ?>" role="form"/>
										<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
											<div class="form-group">
												<label for="userName">Tanggal Transaksi*</label>
												<input type="text" name="d_tanggal_transaksi" parsley-trigger="change"  class="form-control datepicker-autoclose" id="d_tanggal_transaksi" autofocus="true">
												<?php echo form_error('d_tanggal_transaksi'); ?>
											</div>
									</div>
									<div class="card-box">
										
										<table id="" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th><input type="checkbox" name="all" id="checkAll2"/></th>
														<th>No</th>
														<th>Tanggal Transaksi</th>
														<th>Barcode</th>
														<th>Stock Akhir</th>
														<th>Terjual</th>
														<th>Stock Terbaru</th>

														<th>Merek</th>
														<th>Model</th>
														<th>Warna</th>
														<th>Ukuran</th>
														<th>Proses</th>

													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($dataTempPenjualan as $row):?>
												<?php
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
													<tr>
														<td><input type="checkbox" name="s_barcode[]" value="<?php echo $value; ?>"/></td>
														<td><?php echo $no++; ?>
                            							<td><?php echo $tanggalTransaksi; ?></td>
														<td><?php echo $s_barcode; ?></td>
														<td><?php echo $stockAkhir; ?></td>
                            							<td>
															<input type="text" name="jumlahTerjual[]" value="<?php echo $jumlahTerjual; ?>" disabled/>
															<?php //echo $jumlahTerjual; ?>
														</td>

														<td>
															<input type="hidden" name="newCurrentStock[]" value="<?php echo $newCurrentStock; ?>"/>
															<?php echo $newCurrentStock; ?>
														</td>
														<td><?php echo $merek; ?></td>
														<td><?php echo $s_kode_model; ?></td>
														<td><?php echo $warna; ?></td>
														<td><?php echo $s_kode_ukuran; ?></td>
														<td>
															<div class="btn-group">
																<button type="button" class="btn btn-primary dropdown-toggle waves-effect waves-light btn-xs" data-toggle="dropdown" aria-expanded="false">Action <span class="caret"></span></button>
																<ul class="dropdown-menu" role="menu">
																	<li><a href="<?php echo site_url("scanner/editTempStock/".$this->enc->fogit($s_barcode)); ?>"><font class="text-muted m-b-30 font-13">Edit</font></a></li>
																	<li><a href="<?php echo site_url("scanner/deleteTempStock/".$this->enc->fogit($s_barcode)); ?>" onclick="return confirm('Hapus Data?')"><font class="text-muted m-b-30 font-13">Delete</font></a></li>
																</ul>
															</div>
														</td>
													</tr>
												<?php endforeach; ?>
												</tbody>
											</table>
											<button type="submit" class="btn btn-primary">
											<i class="fa fa-floppy-o"></i>
												Update Stock
											</button>
											<!--
											<button type="reset" class="btn btn-danger">
											<i class="fa fa-trash-o"></i>
												Reset
											</button>
											-->
											</form>
									</div>
								</div>
							</div>
                        </div>


                    </div> <!-- container -->

                </div> <!-- content -->

                <footer class="footer">

                </footer>

            </div>
