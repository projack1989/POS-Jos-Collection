<script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.min.js"></script>
<script type="text/javascript" src="https://code.highcharts.com/stock/highstock.js"></script>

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
                                <p class="text-muted page-title-alt">Welcome to Semangat Jaya admin panel !</p>
                            </div>
                        </div>
						
						<div class="row">
							<div class="col-lg-4">
								<div class="card-box">
									<div class="bar-widget">
										<div class="table-box">
											<div class="table-detail">
												<div class="iconbox bg-info">
													<i class="icon-layers"></i>
												</div>
											</div>

											<div class="table-detail">
											   <h4 class="m-t-0 m-b-5"><b>Rp <?php echo number_format($getTotPenjualan,0,".","."); ?></b></h4>
											   <p class="text-muted m-b-0 m-t-0">Penjualan</p>
											</div>
                                            <div class="table-detail text-right">
                                                <span data-plugin="peity-pie" data-colors="#5fbeaa,#ebeff2" data-width="50" data-height="45"></span>
                                            </div>

										</div>
									</div>
								</div>
							</div>

                            <div class="col-lg-4">
								<div class="card-box">
									<div class="bar-widget">
										<div class="table-box">
											<div class="table-detail">
												<div class="iconbox bg-custom">
													<i class="icon-layers"></i>
												</div>
											</div>

											<div class="table-detail">
											   <h4 class="m-t-0 m-b-5">
											   <b>
											   	<?php 
											   	if(!empty($getBarangTerjual)){
											   		echo $getBarangTerjual;
											   	}else{
											   		echo"0";
											   	} 
											   	?>
											   	</b>
											   	</h4>
											   <p class="text-muted m-b-0 m-t-0">Barang Terjual</p>
											</div>
                                            <div class="table-detail text-right">
                                                <span data-plugin="peity-pie" data-colors="#5fbeaa,#ebeff2" data-width="50" data-height="45"></span>
                                            </div>

										</div>
									</div>
								</div>
							</div>

                            <div class="col-lg-4">
								<div class="card-box">
									<div class="bar-widget">
										<div class="table-box">
											<div class="table-detail">
												<div class="iconbox bg-danger">
													<i class="icon-layers"></i>
												</div>
											</div>

											<div class="table-detail">
											   <h4 class="m-t-0 m-b-5">
											   <b>
											   	<?php 
											   	if(!empty($getCustomer)){
											   		echo $getCustomer;
											   	}else{
											   		echo"0";
											   	} 
											   	?>
											   	</b>
											   	</h4>
											   <p class="text-muted m-b-0 m-t-0">Pelanggan</p>
											</div>
                                            <div class="table-detail text-right">
                                                <span data-plugin="peity-donut" data-colors="#f05050,#ebeff2" data-width="50" data-height="45"></span>
                                            </div>

										</div>
									</div>
								</div>
							</div>
						</div>
                        <!-- end row -->
						
						<!-- Start Grafik Penjualan -->
						<div class="row">
		                    <div class="col-lg-12">
		                        <div class="portlet"><!-- /primary heading -->
		                            <div class="portlet-heading">
		                                <div class="clearfix"></div>
		                            </div>
		                            <div id="portlet2" class="panel-collapse collapse in">
		                                <div class="portlet-body">
		                                	<script type="text/javascript">
												var chart1; // globally available
												$(document).ready(function() {
													chart1 = new Highcharts.Chart({
														chart: {
															renderTo: 'container',
															type: 'column'
														},   
														title: {
															text: 'Grafik Penjualan Harian'
														},
														xAxis: {
															categories: ['Barang']
														},
														 yAxis: {
															title: {
															   text: 'Jumlah terjual'
															}
														 },
															  series:             
															[
															<?php 
															foreach($getGrafik as $grafik){      
															$s_jenis_barang = $grafik->s_jenis_barang;
															$n_jumlah = $grafik->n_jumlah;
																  ?>
																  {
																	  name: '<?php echo $s_jenis_barang; ?>',
																	  data: [<?php echo $n_jumlah; ?>]
																  },
																  <?php } ?>
															]
													  });
												   });	
											</script>
											<div id='container'></div>
		                                </div>
		                            </div>
		                        </div>
		                    </div> <!-- end col -->
		                </div>
						<!-- End Grafik Penjualan -->
						
						<!-- Start Grafik Stok Barang 
						<div class="row">
		                    <div class="col-lg-12">
		                        <div class="portlet">
		                            <div class="portlet-heading">
		                                <div class="clearfix"></div>
		                            </div>
		                            <div id="portlet2" class="panel-collapse collapse in">
		                                <div class="portlet-body">
		                                	<script type="text/javascript">
												var chart1; // globally available
												$(document).ready(function() {
													chart1 = new Highcharts.Chart({
														chart: {
															renderTo: 'container2',
															type: 'bar',
															marginLeft: 150
														},   
														title: {
															text: 'Grafik Stock Barang Harian'
														},
														xAxis: {
															type: 'category',
        title: {
            text: null
        },
        min: 0,
        max: 4,
        scrollbar: {
            enabled: true
        },
        tickLength: 0
														},
														 yAxis: {
															min: 0,
        max: 1200,
        title: {
            text: 'Votes',
            align: 'high'
        }
														 },
														 legend: {
        enabled: false
    },
    credits: {
        enabled: false
    },
														 

															  series:             
															[
															<?php 
															foreach($getStok as $stok){      
															$s_jenis_barang = $stok->s_jenis_barang;
															$n_jumlah_barang = $stok->n_jumlah_barang;
																  ?>
																  {
																	  name: 'Stok',
																	  data: ['<?php echo $s_jenis_barang; ?>',<?php echo $n_jumlah_barang; ?>]
																  },
																  <?php } ?>
															]
													  });
												   });	
											</script>
											<div id='container2'></div>
		                                </div>
		                            </div>
		                        </div>
		                    </div> 
		                </div>
		                End Grafig Stok Barang -->
                    </div> <!-- container -->
                               
                </div> <!-- content -->

                <footer class="footer text-right">
                    <?php date('Y'); ?> © Ubold.
                </footer>

            </div>