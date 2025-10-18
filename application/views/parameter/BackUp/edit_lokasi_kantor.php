<div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">

                        <!-- Page-Title -->
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="page-title">Parameter</h4>
                                <ol class="breadcrumb">
                                    <li><a href="#">Struktur Kantor</a></li>
                                    <li><a href="<?php echo site_url('parameter/struktur_kantor'); ?>">Data Struktur Kantor</a></li>
                                    <li class="active">Tambah</li>
                                </ol>
                            </div>
                        </div>
                        <p><?php echo $this->session->flashdata('message');?></p>
                        <div class="row">
							<div class="col-lg-12">
								<div class="card-box">
									<form method="post" action="<?php echo site_url('parameter/save_edit_lokasi_kantor'); ?>">
									<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">  
										<?php
											foreach($getDetail as $detail): 
											$s_id_detail = $this->enc->fogit($detail->s_id_detail);											
											$s_id_struktur_kantor = $detail->s_id_struktur_kantor;											
											$s_desc = $detail->s_desc;											
										?>
										<input type="hidden" name="s_id_detail" value="<?php echo $s_id_detail; ?>">  
										<div class="form-group">
											<label for="emailAddress">Struktur Kantor*</label>
											<select class="form-control select2" name="s_id_struktur_kantor" id="s_id_struktur_kantor">
												<option value="">--Pilih--</option>
												<?php foreach($getData as $rowStruktur): ?>
												<option value="<?php echo $rowStruktur->s_id_struktur_kantor; ?>" <?php if($s_id_struktur_kantor == $rowStruktur->s_id_struktur_kantor){ echo ' selected'; } ?>><?php echo $rowStruktur->s_desc; ?></option>
												<?php endforeach; ?>
		                                    </select>
											<?php echo form_error('s_id_struktur_kantor'); ?>
										</div>
										<div class="form-group">
											<label for="userName">Lokasi Kantor*</label>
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
            </div>