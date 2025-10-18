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
										<a>Group Soal</a>
									</li>
									<li>
										<a href="<?php echo site_url('parameter/upload_soal'); ?>">Tambah Data</a>
									</li>
									<li class="active">
										Soal
									</li>
								</ol>
                            </div>
                        </div>
                        
                        <div class="row">
							<div class="col-lg-8">
								<div class="card-box">
									<h4 class="m-t-0 header-title"><b>List Soal</b></h4>
									<p class="text-muted font-13 m-b-30">
										<hr>
	                                </p>
									<?php $no = 1; ?>
									<?php foreach($detail as $list): ?>
									<?php
										$s_id_soal = $list->s_id_soal;
										$s_isi_soal = $list->s_isi_soal;
										$s_jawaban_a = $list->s_jawaban_a;
										$s_jawaban_b = $list->s_jawaban_b;
										$s_jawaban_c = $list->s_jawaban_c;
										$s_jawaban_d = $list->s_jawaban_d;
										$s_jawaban_benar = $list->s_jawaban_benar;
										$s_judul_materi = $list->s_judul_materi;
										$s_isi_materi = $list->s_isi_materi;
										
									?>
									<div class="form-group">
										<label for="userName"><?php echo $no++; ?>. <?php echo $s_isi_soal;?></label>
										<?php 
											//$arr_az = range('A','D'); 
											//foreach($arr_az as $chr) {
										?>
										<p><label for="userName"><?php echo "A"; ?>. <?php echo $s_jawaban_a;?></label></p>
										<p><label for="userName"><?php echo "B"; ?>. <?php echo $s_jawaban_b;?></label></p>
										<p><label for="userName"><?php echo "C"; ?>. <?php echo $s_jawaban_c;?></label></p>
										<p><label for="userName"><?php echo "D"; ?>. <?php echo $s_jawaban_d;?></label></p>
										<?php //} ?>
									</div>
									<div class="form-group">
										<label for="userName">Jawaban Benar <?php echo strtoupper($s_jawaban_benar);?></label>
									</div>
									<?php endforeach; ?>
								</div>
							</div>
							
							<div class="col-lg-4">
								<div class="card-box">
									<h4 class="m-t-0 header-title"><b>Detail Materi</b></h4>
									<p class="text-muted font-13 m-b-30">
	                                    <hr>
	                                </p>
									
	                                <?php foreach($showMateri as $rowMateri): ?>
									<?php
										$s_id_jenis_materi = $rowMateri->s_id_jenis_materi;
										$s_id_level_materi = $rowMateri->s_id_level_materi;
										$s_id_materi = $rowMateri->s_id_materi;
										$s_judul_materi = $rowMateri->s_judul_materi;
										$s_isi_materi = $rowMateri->s_isi_materi;
										$desc_jenis_materi = $rowMateri->desc_jenis_materi;
										$desc_level_materi = $rowMateri->desc_level_materi;
										$path_folder = $this->config->item('path_folder');
									?>
									<form class="form-horizontal" role="form"  data-parsley-validate novalidate>
										<div class="form-group">
											<label for="inputEmail3" class="col-sm-4 control-label">Jenis Materi</label>
											<div class="col-sm-7">
												<input type="email" class="form-control" value="<?php echo $desc_jenis_materi; ?>" disabled />
											</div>
										</div>
										<div class="form-group">
											<label for="hori-pass1" class="col-sm-4 control-label">Level Materi</label>
											<div class="col-sm-7">
												<input type="email" class="form-control" value="<?php echo $desc_level_materi; ?>" disabled />
											</div>
										</div>
										<div class="form-group">
											<label for="hori-pass2"class="col-sm-4 control-label">Judul Materi</label>
											<div class="col-sm-7">
												<input type="email" class="form-control" value="<?php echo $s_judul_materi; ?>" disabled />
											</div>
										</div>
										<div class="form-group">
											<label for="hori-pass2"class="col-sm-4 control-label">Isi Materi</label>
											<div class="col-sm-7">
												<button type="button" class="btn btn-primary" data-toggle="modal" data-target=".bs-example-modal-lg-<?php echo $s_id_materi; ?>">Detail</button>
											</div>
										</div>
									</form>
									<?php endforeach; ?>
									
								</div>
							</div>
							
						</div>
                    
						<!--  Modal content for the above example -->
						<?php foreach($showMateri as $modalMateri): ?>
						<?php
							$s_id_jenis_materi = $rowMateri->s_id_jenis_materi;
							$s_id_level_materi = $rowMateri->s_id_level_materi;
							$s_id_materi = $rowMateri->s_id_materi;
							$s_judul_materi = $rowMateri->s_judul_materi;
							$s_isi_materi = $rowMateri->s_isi_materi;
							$desc_jenis_materi = $rowMateri->desc_jenis_materi;
							$desc_level_materi = $rowMateri->desc_level_materi;
							$path_folder = $this->config->item('path_folder');
						?>
						<div class="modal fade bs-example-modal-lg-<?php echo $s_id_materi; ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
							<div class="modal-dialog modal-lg">
								<div class="modal-content">
									<div class="modal-header">
										<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
										<h4 class="modal-title" id="myLargeModalLabel">Isi Materi..</h4>
									</div>
									<div class="modal-body">
										<!--
										<iframe src="http://docs.google.com/viewer?url=<?php echo site_url('assets/upload/materi/'.$s_isi_materi); ?>&embedded=true" width="600" height="780" style="border: none;"></iframe>
										-->
										<object width="100%" height="700" data="<?php echo site_url('assets/upload/materi/'.$s_isi_materi); ?>"></object>
									</div>
								</div><!-- /.modal-content -->
							</div><!-- /.modal-dialog -->
						</div><!-- /.modal -->
						<?php endforeach; ?>
									
            		</div> <!-- container -->
                               
                </div> <!-- content -->

                <footer class="footer">
                    2015 © Ubold.
                </footer>

            </div>