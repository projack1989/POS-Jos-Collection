<div class="content-page">
				<!-- Start content -->
				<div class="content">
					<div class="container">

						<!-- Page-Title -->
						<div class="row">
							<div class="col-sm-12">
								<h4 class="page-title">Parameter</h4>
								<ol class="breadcrumb">
									<li>
										<a>Visi Misi</a>
									</li>
									<li class="active">
										Data Visi Misi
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
														<th>Status</th>							
														<th>Content</th>							
														<th>Proses</th>
													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($getMarquee as $list):?>
												<?php
													$s_id_marquee = $list->s_id_marquee;
													$s_desc = $list->s_desc;
													$n_istatus = $list->n_istatus;
													
												?>
													<tr>
														<td><?php echo $no++;; ?></td>						
														<td>
															<?php
																if($n_istatus == 1){
																	$status = "Aktif";
																	echo $status;
																}else{
																	$status ="Tidak Aktif";
																	echo $status;
																}	
															?>
														</td>							
														<td><?php echo $s_desc; ?></td>							
														<td>
															<a href="<?php echo site_url("parameter/edit_marquee/".$this->enc->fogit($s_id_marquee)); ?>" class="btn btn-success waves-effect waves-light btn-xs">Edit</a>
															<?php 
																if($n_istatus == 1){
															?>
															<a href="<?php echo site_url("parameter/delete_marquee/".$this->enc->fogit($s_id_marquee).'/3'); ?>" class="btn btn-danger waves-effect waves-light btn-xs" onclick="return confirm('Hide Data?')">Hide</a>
																<?php }else{ ?>
															<a href="<?php echo site_url("parameter/delete_marquee/".$this->enc->fogit($s_id_marquee).'/1'); ?>" class="btn btn-danger waves-effect waves-light btn-xs" onclick="return confirm('Show Data?')">Show</a>
																<?php } ?>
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