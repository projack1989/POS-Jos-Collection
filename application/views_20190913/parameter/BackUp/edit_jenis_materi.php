<div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">

                        <!-- Page-Title -->
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="page-title">Master</h4>
                                <ol class="breadcrumb">
                                    <li><a href="<?php echo site_url('parameter/data_jenis_materi'); ?>">Data Jenis Materi</a></li>
                                    <li class="active">Edit</li>
                                </ol>
                            </div>
                        </div>
                        <p><?php echo $this->session->flashdata('message');?></p>
                        <div class="row">
							<div class="col-lg-12">
								<div class="card-box">
									<form method="post" action="<?php echo site_url('parameter/save_edit_jenis_materi'); ?>">
									<?php foreach($getDetail as $editMateri): ?>
									<?php 
										$s_id_jenis_materi = $editMateri->s_id_jenis_materi;
										$s_desc = $editMateri->s_desc;
									?>
									<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">  
									<input type="hidden" name="s_id_jenis_materi" value="<?php echo $this->enc->fogit($s_id_jenis_materi); ?>">  
										<div class="form-group">
											<label for="userName">Deskripsi*</label>
											<input type="text" name="s_desc" parsley-trigger="change"  class="form-control" id="s_desc" value="<?php echo $s_desc; ?>">
											<?php echo form_error('s_desc'); ?>
										</div>
										
										<div class="form-group text-right m-b-0">
											<button class="btn btn-primary waves-effect waves-light" type="submit">
												Update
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