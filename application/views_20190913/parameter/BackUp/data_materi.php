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
										<a href="#">Data Materi</a>
									</li>
									<li>
										<a href="<?php echo site_url('parameter/add_materi'); ?>">Tambah Data</a>
									</li>
									<li class="active">
										Semua Data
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
						<div id="overFlow">  
							<p><?php echo $this->session->flashdata('message');?></p>
							<div class="row">
								<div class="col-sm-12">
									<div class="card-box">
										<table id="datatable" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>Jenis Materi</th>
														<th>Level Materi</th>
														<th>Judul Materi</th>
														<th>Kode Materi</th>
														<th>Jabatan User</th>
														<th>Isi Materi</th>														
														<th>Proses</th>
													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($getMateri as $rowMateri):?>
												<?php
													$s_id_jenis_materi = $rowMateri->s_id_jenis_materi;
													$s_id_level_materi = $rowMateri->s_id_level_materi;
													$s_id_materi = $rowMateri->s_id_materi;
													$s_judul_materi = $rowMateri->s_judul_materi;
													$s_isi_materi = $rowMateri->s_isi_materi;
													$jabatan_user = $rowMateri->jabatan_user;
													$n_istatus = $rowMateri->n_istatus;
													$desc_jenis_materi = $rowMateri->desc_jenis_materi;
													$desc_level_materi = $rowMateri->desc_level_materi;
													$path_folder = $this->config->item('path_folder');
												?>
													<tr>
														<td><?php echo $no++;; ?></td>
														<td><?php echo $desc_jenis_materi; ?></td>
														<td><?php echo $desc_level_materi; ?></td>
														<td><?php echo $s_judul_materi; ?></td>
														<td><?php echo $s_id_materi; ?></td>
														<td><?php echo $jabatan_user; ?></td>
														<td>
															<button class="btn btn-primary waves-effect waves-light btn-xs" data-toggle="modal" data-target=".bs-example-modal-lg-<?php echo $s_id_materi; ?>">Baca Materi</button>
														</td>															
														<td>
															<a href="<?php echo site_url("parameter/edit_materi/".$this->enc->fogit($s_id_materi)); ?>" class="btn btn-success waves-effect waves-light btn-xs">Edit</a>
															<a href="<?php echo site_url("parameter/delete_materi/".$this->enc->fogit($s_id_materi)); ?>" class="btn btn-danger waves-effect waves-light btn-xs" onclick="return confirm('Hapus Data?')">Delete</a>
															<?php if($n_istatus == 1){ ?>
															<a href="<?php echo site_url("parameter/status_materi/".$this->enc->fogit($s_id_materi).'/'.$this->enc->fogit($n_istatus)); ?>" class="btn btn-warning waves-effect waves-light btn-xs" onclick="return confirm('Non Aktifkan Materi?')">Deactive</a>
															<?php }else{ ?>
															<a href="<?php echo site_url("parameter/status_materi/".$this->enc->fogit($s_id_materi).'/'.$this->enc->fogit($n_istatus)); ?>" class="btn btn-warning btn-custom waves-effect waves-light btn-xs" onclick="return confirm('Aktifkan Materi?')">Activate</a>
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
                    
					<!--  Modal content for the above example -->
					<?php foreach($getMateri as $popUp):?>
					<?php
						$s_judul_materi = $popUp->s_judul_materi;
						$s_id_materi = $popUp->s_id_materi;
						$path_folder = $this->config->item('path_folder');
						$s_isi_materi = $popUp->s_isi_materi;
					?>
					<div class="modal fade bs-example-modal-lg-<?php echo $s_id_materi; ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel-<?php echo $s_id_materi; ?>" aria-hidden="true" style="display: none;">
						<div class="modal-dialog modal-lg">
							<div class="modal-content">
								<div class="modal-header">
									<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
									<h4 class="modal-title" id="myLargeModalLabel-<?php echo $s_id_materi; ?>"><?php echo $s_judul_materi; ?></h4>
								</div>
								<div class="modal-body">
									<object data="<?php echo site_url($path_folder).$s_isi_materi; ?>" type="application/pdf" width="100%" height="400">
										<a href="<?php echo site_url($path_folder).$s_isi_materi; ?>"><?php echo $s_judul_materi; ?></a>
									</object>
								</div>
							</div><!-- /.modal-content -->
						</div><!-- /.modal-dialog -->
					</div><!-- /.modal -->
					<?php endforeach; ?>	
                </div> <!-- content -->

                <footer class="footer">
                    2015 © Ubold.
                </footer>

            </div>