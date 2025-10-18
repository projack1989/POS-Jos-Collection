<div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">

                        <!-- Page-Title -->
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="page-title">Parameter</h4>
                                <ol class="breadcrumb">
                                    <li><a href="#">Group User</a></li>
                                    <li class="active">Ganti Group User </li>
                                </ol>
                            </div>
                        </div>
                        <div class="row">
							<div class="col-lg-12">
								<div class="card-box">
									<form method="post" action="<?php echo site_url('parameter/save_edit_jabatan_user'); ?>">
									<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">  
									<input type="hidden" name="s_id_jabatan_user" value="<?php echo $s_id_jabatan_user; ?>">  
									
										<div class="form-group">
											<label for="userName">Desckripsi*</label>
											<input type="text" name="s_desc" parsley-trigger="change"  class="form-control" id="s_desc" value="<?php echo $edit; ?>" />
											<?php echo form_error('s_desc'); ?>
										</div>

										<div class="form-group">
											<label for="passWord2">* wajib diisi</label>
										</div>
										<div class="form-group text-right m-b-0">
											<button class="btn btn-primary waves-effect waves-light" type="submit">
												Submit
											</button>
										</div>
										
									</form>
								</div>
							</div>
					
						</div>
                   
            		</div> <!-- container -->
                               
                </div> <!-- content -->
            </div>