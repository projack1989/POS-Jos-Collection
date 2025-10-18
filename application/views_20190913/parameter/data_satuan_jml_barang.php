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
										<a href="<?php echo site_url('parameter/add_satuan_jml_barang'); ?>" data-toggle="modal" data-target="#modalAdd">Tambah Data</a>
									</li>
									<li class="active">
										Data Satuan Jumlah Barang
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
									<div class="col-sm-12 form-group">
										<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAdd"><i class="fa fa-plus"></i> Add </button>
									</div>
										<table id="datatable" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>Deskripsi</th>
														<th>Proses</th>
													</tr>
												</thead>
												<tbody>
												<?php $no = 1; ?>
												<?php foreach($getSatuanJmlBarang as $row1):?>
												<?php
													$s_id_satuan_total_jumlah_barang = $this->enc->fogit($row1->s_id_satuan_total_jumlah_barang);
													$s_desc = $row1->s_desc;
													$id = $row1->s_id_satuan_total_jumlah_barang;
												?>
													<tr>
														<td><?php echo $no++;; ?></td>
														<td><?php echo $s_desc; ?></td>
														<td>
															<a class="btn btn-success waves-effect waves-light btn-xs" data-toggle="modal" data-target="#modalEdit<?php echo $id; ?>">Edit</a>
															<a href="<?php echo site_url("parameter/delete_data_satuan_jml_barang/".$s_id_satuan_total_jumlah_barang); ?>" class="btn btn-danger waves-effect waves-light btn-xs" onclick="return confirm('Hapus Data?')">Delete</a>
														</td>
													</tr>
												<?php endforeach; ?>	
												</tbody>
											</table>
									</div>
								</div>
							</div>
                        </div>


                        <!-- Modal tambah data -->
						<div id="modalAdd" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                	<form class="form-horizontal" role="form" method="post" action="<?php echo site_url('parameter/save_satuan_jml_barang'); ?>">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                                        <h4 class="modal-title" id="myModalLabel">Form Tambah Satuan Jumlah Barang</h4>
                                    </div>
                    				<div class="modal-body">
                    						<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> 
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">Deskripsi</label>
                                                <div class="col-md-8">
                                                    <input type="text" name="s_desc" class="form-control" placeholder="" ="Input satuan barang .." >
                                                </div>
                                            </div>
                    				</div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary waves-effect waves-light">Save changes</button>
                                    </div>
                                    </form>
                                </div><!-- /.modal-content -->
                            </div><!-- /.modal-dialog -->
                        </div><!-- /.modal -->
                        <!-- End modal tambah data-->
                        <!-- Modal edit data -->
                            <?php foreach($getSatuanJmlBarang as $row2):?>
							<?php
								$s_id_satuan_total_jumlah_barang2 = $this->enc->fogit($row2->s_id_satuan_total_jumlah_barang);
								$s_desc2 = $row2->s_desc;
								$id2 = $row2->s_id_satuan_total_jumlah_barang;
							?>
							<div id="modalEdit<?php echo $id2; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                    	<form class="form-horizontal" role="form" method="post" action="<?php echo site_url('parameter/update_satuan_jml_barang'); ?>">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                                            <h4 class="modal-title" id="myModalLabel">Update Satuan Jumlah Barang</h4>
                                        </div>
                        				<div class="modal-body">
                        						<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>"> 
                        						<input type="hidden" name="s_id_satuan_total_jumlah_barang2" value="<?php echo $s_id_satuan_total_jumlah_barang2; ?>">
	                                            <div class="form-group">
	                                                <label class="col-md-2 control-label">Satuan</label>
	                                                <div class="col-md-10">
	                                                    <input type="text" name="s_desc" class="form-control" placeholder="" ="Input satuan barang .." value="<?php echo $s_desc2; ?>">
	                                                </div>
	                                            </div>
                        				</div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary waves-effect waves-light">Update</button>
                                        </div>
                                        </form>
                                    </div><!-- /.modal-content -->
                                </div><!-- /.modal-dialog -->
                            </div><!-- /.modal -->
                            <!-- End modal edit data-->
	                        <?php endforeach; ?>
                        </div>
                    </div> <!-- container -->
                               
                </div> <!-- content -->

                <footer class="footer">
                    2015 © Ubold.
                </footer>

            </div>