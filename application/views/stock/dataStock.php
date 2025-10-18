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
									<!--
									<li>
										<a href="<?php echo site_url("stock/batchUpdate/"); ?>">Batch Update</a>
									</li>
									-->
									<li>
										<a href="<?php echo site_url("stock/multipleUpdate/"); ?>">Multiple Update</a>
									</li>
									<li class="active">
										All Stock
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
										<table id="datatable" class="table table-striped table-bordered" style="width:100%">
												<thead>
													<tr>
														<th>No</th>
														<th>Merek</th>
														<th>Model</th>
														<th>Warna</th>
														<th>Barcode</th>
														<th>Ukuran</th>
														<th>Stock</th>
														<th>Action</th>
													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($dataStock as $listStock):?>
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
														<td><?php //echo $s_id_stock_barang; ?><?php echo $no++; ?>
														<td><?php echo $merek; ?></td>
														<td><?php echo $s_kode_model; ?></td>
														<td><?php echo $warna; ?></td>
														<td><?php echo $s_barcode; ?></td>
														<td><?php echo $s_kode_ukuran; ?></td>
														<td><?php echo $n_jumlah; ?></td>
														<td>
															<div class="btn-group">
																<button type="button" class="btn btn-primary dropdown-toggle waves-effect waves-light btn-xs" data-toggle="dropdown" aria-expanded="false">Action <span class="caret"></span></button>
																<ul class="dropdown-menu" role="menu">
																	<li><a href="<?php echo site_url("stock/updateStock/".$this->enc->fogit($s_id_stock_barang)); ?>"><font class="text-muted m-b-30 font-13">Update Stock</font></a></li>
																	<!--
																	<li><a href="<?php echo site_url("stock/updateProduk/".$this->enc->fogit($s_id_stock_barang)); ?>"><font class="text-muted m-b-30 font-13">Update Produk</font></a></li>
																	-->
																</ul>
															</div>
														</td>
													</tr>
												<?php endforeach; ?>
												</tbody>
											</table>
									</div>
								</div>
							</div>


							<div class="row">
								<div class="col-sm-12">
									<div class="card-box">
											<!-- Server Side Data Stock -->
											<table id="serverSideDataStock" class="table table-striped table-bordered">
												<thead>
													<tr>
														<!--<th>No</th>--> 
														<th>Merek</th>
														<th>Model</th>
														<th>Warna</th>
														<th>Barcode</th>
														<th>Ukuran</th>
														<th>Stock</th>
														<th>Action</th> 
													</tr>
												</thead>
												<tbody>
												</tbody>
											</table>
											<!-- End of Server Side Data Stock --> 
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
