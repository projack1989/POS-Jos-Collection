<div class="content-page">
				<!-- Start content -->
				<div class="content">
					<div class="container">

						<!-- Page-Title -->
						<div class="row">
							<div class="col-sm-12">
								<h4 class="page-title">Master</h4>
								<ol class="breadcrumb">
									<li>
										<a href="<?php echo site_url('parameter/add_struktur_kantor'); ?>">Tambah Data</a>
									</li>
									<li class="active">
										Struktur Kantor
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
										<table id="datatable" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>Struktur Kantor</th>														
																											
														<th>Proses</th>
													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($getStruktur as $list):?>
												<?php
													$s_id_struktur_kantor = $list->s_id_struktur_kantor;
													$s_desc = $list->s_desc;
													$d_created_on = $list->d_created_on;
													$s_created_by = $list->s_created_by;
													$d_updated_on = $list->d_updated_on;
													$s_updated_by = $list->s_updated_by;
												?>
													<tr>
														<td><?php echo $no++;; ?></td>
														<td><?php echo $s_desc; ?></td>							
														<td>
															<a href="<?php echo site_url("parameter/edit_struktur_kantor/".$this->enc->fogit($s_id_struktur_kantor)); ?>" class="btn btn-success waves-effect waves-light btn-xs">Edit</a>
															<a href="<?php echo site_url("parameter/delete_struktur_kantor/".$this->enc->fogit($s_id_struktur_kantor)); ?>" class="btn btn-danger waves-effect waves-light btn-xs" onclick="return confirm('Hapus Data?')">Delete</a>
														</td>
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