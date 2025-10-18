<div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">

                        <!-- Page-Title -->
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="page-title">Master</h4>
                                <ol class="breadcrumb">
                                    <li><a href="#">Form</a></li>
                                    <li><a href="<?php echo site_url('parameter/data_materi'); ?>">Data Materi</a></li>
                                    <li class="active">Tambah</li>
                                </ol>
                            </div>
                        </div>
                        <p><?php echo $this->session->flashdata('message');?></p>
                        <div class="row">
							<div class="col-lg-12">
								<div class="card-box">
									<form method="post" action="<?php echo site_url('parameter/save_materi'); ?>" enctype="multipart/form-data">
									<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> 
										
										<div class="form-group">
											<label for="pass1">Jenis Materi*</label>
											<select class="form-control select2" name="s_id_jenis_materi">
												<option value="">--Pilih--</option>
												<?php foreach($getJenisMateri as $rowMateri): ?>
												<option value="<?php echo $rowMateri->s_id_jenis_materi; ?>"><?php echo $rowMateri->s_desc; ?></option>
												<?php endforeach; ?>
		                                    </select>
											<?php echo form_error('s_id_jenis_materi'); ?>
										</div>
										
										<div class="form-group">
											<label for="pass1">Level Materi*</label>
											<select class="form-control select2" name="s_id_level_materi">
												<option value="">--Pilih--</option>
												<?php foreach($getLevelMateri as $listLevel): ?>
												<option value="<?php echo $listLevel->s_id_level_materi; ?>"><?php echo $listLevel->s_desc; ?></option>
												<?php endforeach; ?>
		                                    </select>
											<?php echo form_error('s_id_level_materi'); ?>
										</div>
										
										<div class="form-group">
											<label for="pass1">Jabatan User*</label>
											<select class="form-control select2" name="s_id_jabatan_user">
												<option value="">--Pilih--</option>
												<?php foreach($getJabatanUser as $listJabatan): ?>
												<option value="<?php echo $listJabatan->s_id_jabatan_user; ?>"><?php echo $listJabatan->s_desc; ?></option>
												<?php endforeach; ?>
		                                    </select>
											<?php echo form_error('s_id_jabatan_user'); ?>
										</div>
										
										<div class="form-group">
											<label for="userName">Judul Materi*</label>
											<input type="text" name="s_judul_materi" parsley-trigger="change"  class="form-control" id="s_judul_materi" value="<?php echo set_value('s_judul_materi'); ?>">
											<?php echo form_error('s_judul_materi'); ?>
										</div>
										
										<div class="form-group">
											<label for="userName">Upload Materi*</label>
											<input type="file" name="s_isi_materi" class="filestyle" data-input="false">
											<?php echo form_error('s_isi_materi'); ?>
										</div>
										
										<div class="form-group text-right m-b-0">
											<button class="btn btn-primary waves-effect waves-light" type="submit">
												Submit
											</button>
											<button type="reset" class="btn btn-default waves-effect waves-light m-l-5">
												Cancel
											</button>
										</div>
										
									</form>
								</div>
							</div>
					
						</div>
                   
            		</div> <!-- container -->
                               
                </div> <!-- content -->
            </div>