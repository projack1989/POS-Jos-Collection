<div class="content-page">
				<!-- Start content -->
				<div class="content">
					<div class="container">

						<!-- Page-Title -->
						<div class="row">
							<div class="col-sm-12">
								<h4 class="page-title">Hak Akses</h4>
								<ol class="breadcrumb">
									<li>
										<a href="#">Pengaturan</a>
									</li>
									<li class="active">
										Detail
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
										<form method="post" action="<?php echo site_url('acl/update_acl'); ?>" />
										<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
										<input type="hidden" name="enc_s_group_code" value="<?php echo $enc_s_group_code; ?>">
										<table id="datatable" class="table table-striped table-bordered">
											<thead>
												<tr>
												  <th>Menu Utama</th>
												  <th>Sub Menu</th>
												  <th>Status</th>
												  <th colspan="2"><center>Proses</center></th>
												</tr>
											  </thead>
											  <tbody>
												<?php foreach($getAllMenu as $row): ?>
												<?php
													$s_id_menu = $row->s_id_menu;
													$enc_s_id_menu = $this->enc->fogit($s_id_menu);
													$n_order_id = $row->n_order_id;
													$s_nama_menu = $row->s_nama_menu;
												?>
													<tr>
														<td><?php echo $s_nama_menu; ?></td>
														<td></td>
														<td>
															<center>
															<?php $dataHeader = mgetStatusTmMenu($s_id_menu,$s_group_code); ?>
															<?php foreach($dataHeader->result() as $rowHeader): ?>
															<?php 
																	$jumlah = $rowHeader->jumlah; 
																	if($jumlah > 0 ){
																			echo "<span class='label label-success'>[Show]</span>";
																	}else{
																			echo"<span class='label label-danger'>[Hide]</span>";
																	}
															?>	
															<?php endforeach; ?>
															</center>    
														</td>
														<td></td>
														<td>
															<center>
																<input type="checkbox" name="s_id_menu[]" value="<?php echo $s_id_menu; ?>" <?php if ($jumlah > 0) echo "checked='checked'"; ?> />
															</center>
													</tr>
													<?php $em = mgetSubMenu($s_id_menu); ?>
													<?php foreach($em->result() as $e): ?>
													<?php 
														$s_id_menu_child = $e->s_id_menu_child; 
														$s_nama_menu = $e->s_nama_menu; 
														$n_istatus = $e->n_istatus; 
														$s_id_menu_child = $e->s_id_menu_child; 
														$s_id_menu = $e->s_id_menu; 
													?>
													<tr>
														<td></td>
														<td><?php echo $s_nama_menu; ?></td>
														<td>
															<center>
															<?php $dataDetail = mgetStatusTmAcl($s_id_menu_child,$s_group_code); ?>
															<?php foreach($dataDetail->result() as $rowDetail): ?>
															<?php
																$s_id_menu_child2 = $e->s_id_menu_child;
																$s_id_menu2 = $e->s_id_menu;
															?>
															<?php 
																$jumlahDetail = $rowDetail->jumlah; 
																if($jumlahDetail > 0 ){
																		echo "<span class='label label-warning'>[Show]</span>";
																}else{
																		echo"<span class='label label-info'>[Hide]</span>";
																}
															?>	
															<?php endforeach; ?>
															</center>    
														</td>
														<td>
															<center>
																<input type="checkbox" name="s_id_menu_child[]" value="<?php echo $s_id_menu_child2; ?>" <?php if ($jumlahDetail > 0) echo "checked='checked'"; ?> />
																<input type="hidden" name="s_id_menu2[]" value="<?php echo $s_id_menu2; ?>"/>
															</center>
														</td>
														<td></td>
													</tr>
													<?php endforeach; ?>
												<?php endforeach; ?>
											  </tbody>		
										</table>										
									<div class="form-actions">
										<button type="submit" class="btn btn-success">Proses</button>
									</div>
									</form>	
									</div>
								</div>
							</div>
							

                    </div> <!-- container -->
                               
                </div> <!-- content -->

                <footer class="footer">
                    2015 © Ubold.
                </footer>

            </div>