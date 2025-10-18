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
										Edit Visi Misi
									</li>
								</ol>
							</div>
						</div>
                        <p><?php echo $this->session->flashdata('message');?></p>
                        <div class="row">
							<div class="col-lg-12">
								<div class="card-box">
									<form method="post" action="<?php echo site_url('parameter/save_edit_marquee'); ?>">
									<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">  
										<?php
											foreach($getDetail as $detail): 
											$s_id_marquee = $this->enc->fogit($detail->s_id_marquee);										
											$s_desc = $detail->s_desc;											
										?>
										<input type="hidden" name="s_id_marquee" value="<?php echo $s_id_marquee; ?>">  
										
										<div class="form-group">
											<label for="userName">Content*</label>
											<input type="text" name="s_desc" parsley-trigger="change"  class="form-control" id="s_desc" value="<?php echo $s_desc; ?>">
											<?php echo form_error('s_desc'); ?>
										</div>
										<div class="form-group">
											<label for="userName">* wajib diisi</label>
										</div>
										<?php endforeach; ?>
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
            </div>