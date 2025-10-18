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
										<a>Data</a>
									</li>
									<li class="active">
										Group User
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
														<th>Group User</th>														
														<th>Tanggal Update</th>														
														<th>Updated By</th>														
														<th>Proses</th>
													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($getGroupUser as $rowMateri):?>
												<?php
													$s_id_group_user = $rowMateri->s_id_group_user;
													$s_desc = $rowMateri->s_desc;
													$d_updated_on = $rowMateri->d_updated_on;
													$s_updated_by = $rowMateri->s_updated_by;
												?>
													<tr>
														<td><?php echo $no++;; ?></td>
														<td><?php echo $s_desc; ?></td>
														<td><?php echo $d_updated_on; ?></td>
														<td><?php echo $s_updated_by; ?></td>								
														<td>
															<a href="<?php echo site_url("parameter/edit_group_user/".$this->enc->fogit($s_id_group_user)); ?>" class="btn btn-success waves-effect waves-light btn-xs">Edit</a>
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