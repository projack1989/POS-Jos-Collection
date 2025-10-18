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
										<a href="<?php echo site_url('report/cekUnrecord'); ?>">Data</a>
									</li>
									<li class="active">
										Unrecord vs Payment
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
									<form method="post" action="<?php echo site_url('report/validatePembayaranLazada'); ?>" role="form"/>
									<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                                    <!--
                                    <div class="col-sm-12 form-group">
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAdd"><i class="fa fa-plus"></i> Add </button>
                                    </div>-->
										<table id="datatable" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>Lazada Payment Number</th>
														<th>No.Pesanan</th>
													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($viewUnrecord as $row1):?>
												<?php
													//$s_id_pesanan = $this->enc->fogit($row1->s_id_pesanan);
													$lazada_number = $row1->lazada_number;
													$s_no_pesanan = $row1->s_no_pesanan;
												?>
													<tr>
														<td><?php echo $no++;; ?></td>
														<td><?php echo $lazada_number; ?></td>
														<td><?php echo $s_no_pesanan; ?></td>
													</tr>
												<?php endforeach; ?>	
												</tbody>
											</table>
											<button type="submit" class="btn btn-primary">
											<i class="fa fa-floppy-o"></i>	
												Simpan
											</button>
											<button type="reset" class="btn btn-danger">
											<i class="fa fa-trash-o"></i>	
												Reset
											</button>
											</form>
									</div>
								</div>
							</div>
                        </div>
                    </div> <!-- container -->
                               
                </div> <!-- content -->
                <footer class="footer">
                    <?php //echo date('Y'); ?> © Ubold.
                </footer>
            </div>
