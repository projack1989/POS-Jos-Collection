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
                                    <li class="active">Tambah</li>
                                </ol>
                            </div>
                        </div>
                        <p><?php echo $this->session->flashdata('message');?></p>
                        <div class="row">
							<div class="col-lg-12">
								<div class="card-box">
									<form method="post" action="<?php echo site_url('user/save_user'); ?>">
									<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">  
										<div class="form-group">
											<label for="userName">Nama User*</label>
											<input type="text" name="s_nama_user" parsley-trigger="change"  class="form-control" id="s_nama_user" value="<?php echo set_value('s_nama_user'); ?>">
											<?php echo form_error('s_nama_user'); ?>
										</div>
										<div class="form-group">
											<label for="passWord2">Email *</label>
											<input type="text" name="s_email_user" parsley-trigger="change"  class="form-control" id="s_email_user" value="<?php echo set_value('s_email_user'); ?>">
											<?php echo form_error('s_email_user'); ?>
										</div>
										<div class="form-group">
											<label for="pass1">Group User*</label>
											<select class="form-control select2" name="s_id_group_user" id="s_id_group_user">
												<option value="">--Pilih--</option>
												<?php foreach($getGroup as $rowGroup): ?>
												<option value="<?php echo $rowGroup->s_id_group_user; ?>"><?php echo $rowGroup->s_desc; ?></option>
												<?php endforeach; ?>
		                                    </select>
											<?php echo form_error('s_id_group_user'); ?>
										</div>
										
										<div class="form-group">
											<label for="passWord2">Password *</label>
											<input type="password" name="s_password" parsley-trigger="change"  class="form-control" id="s_password" value="<?php echo set_value('s_password'); ?>">
											<?php echo form_error('s_password'); ?>
										</div>
										<div class="form-group">
											<label for="passWord2">Konfirmasi Password *</label>
											<input type="password" name="s_confirm_password" parsley-trigger="change"  class="form-control" id="s_confirm_password" value="<?php echo set_value('s_confirm_password'); ?>">
											<?php echo form_error('s_confirm_password'); ?>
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
										
									</form>
								</div>
							</div>
					
						</div>
                   
            		</div> <!-- container -->
                               
                </div> <!-- content -->
            </div>