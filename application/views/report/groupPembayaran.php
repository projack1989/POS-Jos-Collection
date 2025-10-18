<div class="content-page">
				<!-- Start content -->
				<div class="content">
					<div class="container">
						<!-- Page-Title -->
						<div class="row">
							<div class="col-sm-12">
								<h4 class="page-title">Report</h4>
								<ol class="breadcrumb">
									<li>
										<a href="<?php echo site_url('transaksi/importPaymentLazada'); ?>">Tambah Data</a>
									</li>
									<li class="active">
										Periode Pembayaran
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
                                    <!--
                                    <div class="col-sm-12 form-group">
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAdd"><i class="fa fa-plus"></i> Add </button>
                                    </div>-->
										<table id="datatableVerPembayaran" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>ID Pembayaran</th>
														<th>Periode Awal</th>
														<th>Periode Akhir</th>
													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($groupPembayaran as $row1):?>
												<?php
													//$s_id_pesanan = $this->enc->fogit($row1->s_id_pesanan);
													$s_id_import_payment = $row1->s_id_import_payment;
													$s_periode_pembayaran_akhir = $row1->s_periode_pembayaran_akhir;
                                                    $s_periode_pembayaran_awal = $row1->s_periode_pembayaran_awal;
												?>
													<tr>
														<td><?php echo $no++; ?></td>
														<td><?php echo $s_id_import_payment; ?></td>
														<td><?php echo $s_periode_pembayaran_awal; ?></td>
														<td><?php echo $s_periode_pembayaran_akhir; ?></td>
													</tr>
												<?php endforeach; ?>
												</tbody>
											</table>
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
