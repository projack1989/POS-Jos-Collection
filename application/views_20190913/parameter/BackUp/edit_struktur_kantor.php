<div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">

                        <!-- Page-Title -->
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="page-title">Master</h4>
                                <ol class="breadcrumb">
                                    <li><a href="#">Level Materi</a></li>
                                    <li><a href="<?php echo site_url('parameter/data_materi'); ?>">Data Level Materi</a></li>
                                    <li class="active">Tambah</li>
                                </ol>
                            </div>
                        </div>
                        <p><?php echo $this->session->flashdata('message');?></p>
                        <div class="row">
							<div class="col-lg-12">
								<div class="card-box">
									<form method="post" action="<?php echo site_url('parameter/save_edit_struktur_kantor'); ?>">
									<?php foreach($getDetail as $row): ?>
									<?php 
										$s_id_struktur_kantor = $this->enc->fogit($row->s_id_struktur_kantor);
										$s_desc = $row->s_desc;
										
									?>
									<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">  
									<input type="hidden" name="s_id_struktur_kantor" value="<?php echo $s_id_struktur_kantor; ?>">  
										<div class="form-group">
											<label for="userName">Level*</label>
											<input type="text" name="s_desc" parsley-trigger="change"  class="form-control" id="s_desc" value="<?php echo $s_desc; ?>">
											<?php echo form_error('s_desc'); ?>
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
            </div>