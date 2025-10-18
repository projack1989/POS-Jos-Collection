<div class="content-page">
				<!-- Start content -->
				<div class="content">
					<div class="container">
						<!-- Page-Title -->
						<div class="row">
							<div class="col-sm-12">
								<h4 class="page-title">Laporan</h4>
								<ol class="breadcrumb">
									<li>
										<a href="<?php echo site_url('parameter/add_satuan_jml_barang'); ?>" data-toggle="modal" data-target="#modalAdd">Transaksi</a>
									</li>
									<li class="active">
										Transaksi Selesai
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
									<form/>
									<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                                    <!--
                                    <div class="col-sm-12 form-group">
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAdd"><i class="fa fa-plus"></i> Add </button>
                                    </div>-->
										<table id="datatable" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>Status Pesanan</th>
														<th>No. Pesanan by Lazada</th>
														<th>No. Pesanan Transaksi</th>
														<th>Nama Pembeli</th>
                                                        <th>Periode Pembayaran Awal</th>
                                                        <th>Periode Pembayaran Akhir</th>
                                                        <th>Jumlah Pesanan</th>
                                                        <th>Nominal</th>
													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($paymentLazada as $row1):?>
												<?php
													//$s_id_pesanan = $this->enc->fogit($row1->s_id_pesanan);
													$s_order_number = $row1->s_order_number;
                                                    //$s_no_pesanan = $row1->s_no_pesanan;
													$s_periode_pembayaran_awal = $row1->s_periode_pembayaran_awal;
													$s_periode_pembayaran_akhir = $row1->s_periode_pembayaran_akhir;
                                                    $subTotal = $row1->subTotal;
                                                    $jumlahPembelian = $row1->jumlahPembelian;
                                                    $s_nama_pembeli = $row1->s_nama_pembeli;
                                                    $status_pesanan = $row1->status_pesanan;
                                                    $s_no_pesanan = $row1->s_no_pesanan;
												?>
													<tr>
														<td><?php echo $no++;; ?></td>
														<td><?php echo $status_pesanan; ?></td>
														<td><?php echo $s_order_number; ?></td>
														<td><?php echo $s_no_pesanan; ?></td>
														<td><?php echo $s_nama_pembeli; ?></td>
                                                        <td><?php echo $s_periode_pembayaran_awal; ?></td>
                                                        <td><?php echo $s_periode_pembayaran_akhir; ?></td>
                                                        <td><?php echo $jumlahPembelian; ?></td>
                                                        <td><?php echo $subTotal; ?></td>            
                                                    
													</tr>
												<?php endforeach; ?>	
												</tbody>
											</table>
											</form>
									</div>
								</div>
							</div>
                        </div>
                    </div> <!-- container -->
                               
                </div> <!-- content -->
                <footer class="footer">
                    <?php echo date('Y'); ?> © Ubold.
                </footer>
            </div>
