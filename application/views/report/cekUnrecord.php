<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <div class="container">

            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <h4 class="page-title">Report</h4>
                    <ol class="breadcrumb">
                        <li><a>Data</a></li>
                        <li class="active">Unrecord Payment</li>
                    </ol>
                </div>
            </div>
            <p><?php echo $this->session->flashdata('message');?></p>

			<div class="row">
				<div class="col-sm-12">
					<div class="card-box">
							<form method="post" action="<?php echo site_url('report/viewUnrecord'); ?>" role="form"/>
							<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
							<div class="row">
								<div class="col-lg-12">

										<div class="form-group">
											<label class="col-sm-3 control-label">ID Import</label>
											<div class="col-sm-9">
												<input type="text" name="s_id_import_payment" class="form-control" placeholder="ID Import Payment" autofocus="true" id="s_id_import_payment" >
												<?php echo form_error('s_id_import_payment'); ?>
											</div>
										</div>

										<div class="form-group">
											<label class="col-sm-3 control-label"></label>
											<div class="col-sm-9">&nbsp;
											</div>
										</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group ">
										<label class="col-sm-3 control-label"></label>
										<div class="col-sm-9">&nbsp;
										</div>
									</div>
											
									<div class="form-group">
										<button type="submit" class="btn btn-primary">
										<i class="fa fa-floppy-o"></i>	
											Cari
										</button>
										<button type="reset" class="btn btn-danger">
										<i class="fa fa-trash-o"></i>	
											Reset
										</button>
									</div>
								</div>
							</form>
					</div>
				</div>
			</div>
       
		</div> <!-- container -->
                   
    </div> <!-- content -->
</div>

