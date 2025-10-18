<!-- ========== Left Sidebar Start ========== -->

            <div class="left side-menu">
                <div class="sidebar-inner slimscrollleft">
                    <!--- Divider -->
                    <div id="sidebar-menu">
                        <ul>

                        	<li class="text-muted menu-title">Navigation</li>
							<?php foreach ($getMenu as $listMenu): ?>
							<?php
								$s_id_menu = $listMenu->s_id_menu;
								$s_iclass = $listMenu->s_iclass;
								$s_nama_menu = $listMenu->s_nama_menu;
								$s_url_menu = $listMenu->s_url_menu;
								$n_have_child = $listMenu->n_have_child;
								if($n_have_child == 1){
							?>
								<li class="has_sub">
									<a href="#" class="waves-effect"><i class="<?php echo $s_iclass; ?>" /></i> <span><?php echo $s_nama_menu; ?></span> </a>
									<ul class="list-unstyled">
										<?php $em = mgetChild($s_id_menu); ?>
										<?php foreach($em->result() as $e): ?>
										<?php 
											$s_url_menu = $e->s_url_menu; 
											$s_nama_menu = $e->s_nama_menu; 
										?>
											<li><a href="<?php echo site_url($s_url_menu); ?>"><?php echo $s_nama_menu; ?></a></li>
										<?php endforeach; ?>
									</ul>
								</li>
							<?php }else{ ?>
								<li class="has_sub">
									<a href="<?php echo site_url($s_url_menu); ?>" class="waves-effect"><i class="<?php echo $s_iclass; ?>" /></i><span><?php echo $s_nama_menu; ?></span></a>
								</li>
							<?php } ?>
							<?php endforeach; ?>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
			<!-- Left Sidebar End -->