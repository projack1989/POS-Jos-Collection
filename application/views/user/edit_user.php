<div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">

                        <!-- Page-Title -->
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="page-title">User</h4>
                                <ol class="breadcrumb">
                                    <li><a href="#">Form</a></li>
                                    <li class="active">Edit User</li>
                                </ol>
                            </div>
                        </div>
                        <p><?php echo $this->session->flashdata('message');?></p>
                        <div class="row">
							<div class="col-lg-12">
								<div class="card-box">
									<form method="post" action="<?php echo site_url('user/save_edit_user'); ?>">
									<?php foreach($editUser as $editUser): ?>
									<?php 
										$s_id_user = $editUser->s_id_user;
										$s_nama_user = $editUser->s_nama_user;
										//$s_id_jabatan_user = $editUser->s_id_jabatan_user;
										//$s_id_struktur_kantor = $editUser->s_id_struktur_kantor;
										$s_id_group_user = $editUser->s_id_group_user;
										$s_email_user = $editUser->s_email_user;
										//$lokasi_cabang = $editUser->lokasi_cabang;
										//$s_nik = $editUser->s_nik;
									?>
									<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">  
									<input type="hidden" name="s_id_user" value="<?php echo $this->enc->fogit($s_id_user); ?>">  
										<div class="form-group">
											<label for="userName">Nama User*</label>
											<input type="text" name="s_nama_user" parsley-trigger="change"  class="form-control" id="s_nama_user" value="<?php echo $s_nama_user; ?>">
											<?php echo form_error('s_nama_user'); ?>
										</div>
										<div class="form-group">
											<label for="passWord2">Email *</label>
											<input type="text" name="s_email_user" parsley-trigger="change"  class="form-control" id="s_email_user" value="<?php echo $s_email_user; ?>">
											<?php echo form_error('s_email_user'); ?>
										</div>
										<div class="form-group">
											<label for="pass1">Group User*</label>
											<select class="form-control select2" name="s_id_group_user">
												<option value="">--Pilih--</option>
												<?php foreach($getGroup as $rowGroup): ?>
												<option value="<?php echo $rowGroup->s_id_group_user; ?>" <?php if($s_id_group_user == $rowGroup->s_id_group_user){ echo ' selected'; } ?> /><?php echo $rowGroup->s_desc; ?></option>
												<?php endforeach; ?>
		                                    </select>
											<?php echo form_error('s_id_group_user'); ?>
										</div>										
										
										<div class="form-group">
											<label for="passWord2">* wajib diisi</label>
										</div>
										<div class="form-group text-right m-b-0">
											<button class="btn btn-primary waves-effect waves-light" type="submit">
												Submit
											</button>
											<button type="reset" class="btn btn-default waves-effect waves-light m-l-5">
												Cancel
											</button>
										</div>
										<?php endforeach; ?>
									</form>
								</div>
							</div>
					
						</div>
                   
            		</div> <!-- container -->
                               
                </div> <!-- content -->
            </div>