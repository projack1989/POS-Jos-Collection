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
                                    <li class="active">Edit Supervisor</li>
                                </ol>
                            </div>
                        </div>
                        <p><?php echo $this->session->flashdata('message');?></p>
                        <div class="row">
							<div class="col-lg-12">
								<div class="card-box">
									<form method="post" action="<?php echo site_url('user/save_manage_supervisor'); ?>">
									<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">  
									<input type="hidden" name="s_id_user" value="<?php echo $s_id_user; ?>">  
									<input type="hidden" name="s_id_detail" value="<?php echo $s_id_detail; ?>">  
										<div class="form-group">
											<label for="userName">Nama User*</label>
											<input type="text" name="s_nama_user" parsley-trigger="change"  class="form-control" id="s_nama_user" value="<?php echo $s_nama_user; ?>" readonly>
											<?php echo form_error('s_nama_user'); ?>
										</div>
										<div class="form-group">
											<label for="emailAddress">Pilih Supervisor*</label>
											<select class="form-control select2" name="s_supervisor">
												<option value="">--Pilih--</option>
												<?php foreach($detail as $row): ?>
												<option value="<?php echo $row->s_id_user; ?>" <?php if($getSupervisor == $row->s_id_user){ echo ' selected'; } ?>><?php echo $row->s_nama_user; ?></option>
												<?php endforeach; ?>
		                                    </select>
											<?php echo form_error('s_supervisor'); ?>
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