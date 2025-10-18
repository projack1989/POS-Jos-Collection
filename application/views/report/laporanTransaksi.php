<div class="content-page">
				<!-- Start content -->
				<div class="content">
					<div class="container">
						<!-- Page-Title -->
						<div class="row">
							<div class="col-sm-12">
								<h4 class="page-title">Laporan</h4>
								<ol class="breadcrumb">
									<li>
										<a href="<?php echo site_url('transaksi/importManifest'); ?>">Import Manifest</a>
									</li>
									<li class="active">
										Laporan Transaksi
									</li>
								</ol>
							</div>
						</div>
						<style type="text/css">
						#overFlow{
							width:99%;
							overflow:auto;
							padding:2px 2 2 2px;
							font-size:12px;
							margin:10px 0 0 0;
						}
						</style>
						<div id="overFlow1">
							<p><?php echo $this->session->flashdata('message');?></p>
							<div class="row">
								<div class="col-sm-12">
									<div class="card-box">
										<table id="dataTransaksi" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>Market Place</th>
														<th>Status Pesanan</th>
														<th>Order Number</th>
														<th>Tracking Number</th>
                           								 <th>Jumlah Pesanan</th>
														<th>Tanggal Manifest</th>
														<th>Action</th>
													</tr>
												</thead>
												<tbody>
												</tbody>
											</table>
									</div>
								</div>
							</div>
            </div>
        	</div> <!-- container -->

        </div> <!-- content -->
        <footer class="footer">
            2015 © Ubold.
        </footer>
    </div>
