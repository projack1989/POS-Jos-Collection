<div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">

                        <!-- Page-Title -->
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="page-title">Stock</h4>
                                <ol class="breadcrumb">
                                    <li><a href="#">Form</a></li>
                                    <li class="active">Pilih Kategori</li>
                                </ol>
                            </div>
                        </div>
                        <p><?php echo $this->session->flashdata('message');?></p>
                        <div class="row">
							<div class="col-lg-12">
								<div class="card-box">
									<form method="post" action="<?php echo site_url('stock/getLastStock'); ?>">
									<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">  
										
										<div class="form-group">
											<label for="pass1">Ukuran*</label>
											<select class="form-control select2" name="s_id_kode_ukuran" id="s_id_kode_ukuran">
												<option value="">--Pilih--</option>
												<?php foreach($getUkuran as $rowUkuran): ?>
												<option value="<?php echo $rowUkuran->s_id_kode_ukuran; ?>"><?php echo $rowUkuran->s_kode_ukuran; ?></option>
												<?php endforeach; ?>
		                                    </select>
											<?php echo form_error('s_id_kode_ukuran'); ?>
										</div>

										<div class="form-group">
											<label for="pass1">Status Stock*</label>
											<select class="form-control select2" name="s_status_stock" id="s_status_stock">
												<option value="">--Pilih--</option>
												<option value="0">Kurangi (-)</option>
												<option value="1">Tambahkan (+)</option>
		                                    </select>
											<?php echo form_error('s_status_stock'); ?>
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