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
										<a href="<?php echo site_url('transaksi/penjualan'); ?>">Tambah Data</a>
									</li>
									<li class="active">
										Data Penjualan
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
										<table id="datatable" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>Status Akhir</th>
														<th>No. Pesanan</th>
                                                        <th>Nama Pembeli</th>
														<th>Metode Pembayaran</th>
                                                        <th>Jumlah Pesanan</th>

                                                        <th>No. Telp</th>
                                                        <th>Harga Retail</th>
                                                        <th>Tanggal Pesanan</th>
                                                        <th>Status Pesanan</th>
                                                        
														<!--<th>Proses</th>-->
													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($dataPenjualan as $row1):?>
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
                                                    $statusAkhir = $row1->statusAkhir;
                                                    if($statusAkhir == 1){
														$sDescStatusAkhir ="Dalam Proses";
													}else if ($statusAkhir == 2){
														$sDescStatusAkhir ="Finish";
													}else{
														$sDescStatusAkhir ="Undifined";
													}
												?>
													<tr>
														
														<td><?php echo $no++;; ?></td>
														<td><?php echo $sDescStatusAkhir; ?></td>
														<td><?php echo $s_no_pesanan; ?></td>
                                                        <td><?php echo $s_nama_pembeli; ?></td>
                                                        <td><?php echo $metode_pembayaran; ?></td>
                                                        <td><?php echo $n_jumlah_pesanan; ?></td>
                                                        <td><?php echo $s_no_telp; ?></td>
                                                        <td><?php echo $d_harga_ritel; ?></td>
                                                        <td><?php echo $d_tanggal_pesanan; ?></td>
                                                        <td>
                                                            <a href="<?php echo site_url("transaksi/editStatusPesanan/".$s_id_pesanan); ?>" class="btn btn-warning waves-effect waves-light btn-xs">
                                                                <?php echo $status_pesanan; ?>
                                                            </a>
                                                        </td>
                                                        
														<!--
														<td>
															<a href="<?php echo site_url("parameter/edit_customer/".$s_id_pesanan); ?>" class="btn btn-success waves-effect waves-light btn-xs">Edit</a>
															<a href="<?php echo site_url("parameter/delete_customer/".$s_id_pesanan); ?>" class="btn btn-danger waves-effect waves-light btn-xs" onclick="return confirm('Hapus Data?')">Delete</a>
														</td>
														-->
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
