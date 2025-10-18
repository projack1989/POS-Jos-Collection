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
									<form method="post" action="<?php echo site_url('parameter/save_lokasi_kantor'); ?>">
									<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">  
										<div class="form-group">
											<label for="emailAddress">Struktur Kantor*</label>
											<select class="form-control select2" name="s_id_struktur_kantor" id="s_id_struktur_kantor">
												<option value="">--Pilih--</option>
												<?php foreach($getData as $rowStruktur): ?>
												<option value="<?php echo $rowStruktur->s_id_struktur_kantor; ?>"><?php echo $rowStruktur->s_desc; ?></option>
												<?php endforeach; ?>
		                                    </select>
											<?php echo form_error('s_id_struktur_kantor'); ?>
										</div>
										<div class="form-group">
											<label for="userName">Struktur Kantor*</label>
											<input type="text" name="s_desc" parsley-trigger="change"  class="form-control" id="s_desc" value="<?php echo set_value('s_desc'); ?>">
											<?php echo form_error('s_desc'); ?>
										</div>
										<div class="form-group">
											<label for="userName">* wajib diisi</label>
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
            </div>