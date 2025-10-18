<div class="content-page">
				<!-- Start content -->
				<div class="content">
					<div class="container">

						<!-- Page-Title -->
						<div class="row">
							<div class="col-sm-12">
								<h4 class="page-title">User</h4>
								<ol class="breadcrumb">
									<li>
										<a href="#">Data</a>
									</li>
									<li class="active">
										All User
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
														<th>Nama</th>
														<th>Group</th>
														<th>Email</th>
														<th>Proses</th>
													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($getUser as $rowUser):?>
												<?php
													$s_id_user = $rowUser->s_id_user;
													$s_nama_user = $rowUser->s_nama_user;
													$group_user = $rowUser->group_user;
													$s_email_user = $rowUser->s_email_user;
												?>
													<tr>
														<td><?php echo $no++; ?>
														<td><?php echo $s_nama_user; ?></td>
														<td><?php echo $group_user; ?></td>
														<td><?php echo $s_email_user; ?></td>
														<td>
															<div class="btn-group">
																<button type="button" class="btn btn-primary dropdown-toggle waves-effect waves-light btn-xs" data-toggle="dropdown" aria-expanded="false">Action <span class="caret"></span></button>
																<ul class="dropdown-menu" role="menu">
																	<li><a href="<?php echo site_url("user/edit_user/".$this->enc->fogit($s_id_user)); ?>"><font class="text-muted m-b-30 font-13">Edit</font></a></li>
																	<li><a href="<?php echo site_url("user/delete_user/".$this->enc->fogit($s_id_user)); ?>" onclick="return confirm('Hapus Data?')"><font class="text-muted m-b-30 font-13">Delete</font></a></li>
																	<li><a href="<?php echo site_url("user/ganti_password/".$this->enc->fogit($s_id_user).'/'.$this->enc->fogit($s_nama_user)); ?>"><font class="text-muted m-b-30 font-13">Ganti Password</font></a></li>
																	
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
                        </div>


                    </div> <!-- container -->

                </div> <!-- content -->

                <footer class="footer">
                    2015 © Ubold.
                </footer>

            </div>
