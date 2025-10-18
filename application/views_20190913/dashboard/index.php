<!-- ============================================================== -->
			<!-- Start right Content here -->
			<!-- ============================================================== -->
			<div class="content-page">
				<!-- Start content -->
				<div class="content">
					<div class="container">
						
						<!-- Page-Title -->
						<div class="row">
							<div class="col-sm-12">
								<h4 class="page-title">Dashboard</h4>
								<ol class="breadcrumb">
									<li>
										<a href="#">User</a>
									</li>
									<li class="active">
										<?php
											$s_nama_user = $this->session->userdata('s_nama_user');
										?>
										Welcome <?php echo ucfirst($s_nama_user); ?>
									</li>
								</ol>
							</div>
						</div>

                       

					<p><?php echo $this->session->flashdata('message');?></p>
					
                    </div> <!-- container -->
                               
                </div> <!-- content -->

                <footer class="footer">
                    2015 © Ubold.
                </footer>

            </div>
            <!-- ============================================================== -->
            <!-- End Right content here -->
            <!-- ============================================================== -->