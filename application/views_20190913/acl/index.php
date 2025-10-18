<div class="content-page">
				<!-- Start content -->
				<div class="content">
					<div class="container">

						<!-- Page-Title -->
						<div class="row">
							<div class="col-sm-12">
								<h4 class="page-title">Acl</h4>
								<ol class="breadcrumb">
									<li>
										<a href="#">Group</a>
									</li>
									<li class="active">
										All Group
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
							<p><?php echo $this->session->flashdata('message');?></p>
							<div class="row">
								<div class="col-sm-12">
									<div class="card-box">
										<table id="datatable" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>Jabatan</th>
														<th><center>Proses</center></th>
													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($getGroups as $row):?>
												<?php
													$s_id_group_user = $row->s_id_group_user;
													$s_desc = $row->s_desc;
												?>
													<tr>
														<td><?php echo $no++; ?> </td>
														<td><?php echo $s_desc; ?></td>
														<td>
															<center>
																<a href="<?php echo site_url('acl/detail_acl/'.$this->enc->fogit($s_id_group_user)); ?>" /><span class="label label-primary">Detail</span></a>
															</center>	
														</td>
													</tr>
												<?php endforeach; ?>	
												</tbody>
											</table>
									</div>
								</div>
							</div>


                    </div> <!-- container -->
                               
                </div> <!-- content -->

                <footer class="footer">
                    2015 © Ubold.
                </footer>

            </div>