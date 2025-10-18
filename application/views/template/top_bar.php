<!-- Top Bar Start -->
            <div class="topbar">

                <!-- LOGO -->
                <div class="topbar-left">
                    <div class="text-center">
                        <a class="logo"><i class="icon-magnet icon-c-logo"></i><span>POS Febry Shop</span></a>
                    </div>
                </div>

                <!-- Button mobile view to collapse sidebar menu -->
                <div class="navbar navbar-default" role="navigation">
                    <div class="container">
                        <div class="">
                            <div class="pull-left">
                                <button class="button-menu-mobile open-left">
                                    <i class="ion-navicon"></i>
                                </button>
                                <span class="clearfix"></span>
                            </div>

                            <ul class="nav navbar-nav navbar-right pull-right">
                                <li class="dropdown">
                                    <a href="" class="dropdown-toggle profile" data-toggle="dropdown" aria-expanded="true"><img src="<?php echo base_url('assets/admin/assets/images/icon-user.png'); ?>" alt="user-img" class="img-circle"> </a>
                                    <ul class="dropdown-menu">
										<?php
											$s_id_user = $this->session->userdata('s_id_user');
											$s_nama_user = $this->session->userdata('s_nama_user');
										?>
                                        <li><a href="<?php echo site_url("user/ganti_password_personal/".$this->enc->fogit($s_id_user).'/'.$this->enc->fogit($s_nama_user)); ?>"><i class="ti-user m-r-5"></i> Profile</a></li>
                                        <li><a href="<?php echo site_url('login/logout'); ?>"><i class="ti-power-off m-r-5"></i> Logout</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <!--/.nav-collapse -->
                    </div>
                </div>
            </div>
            <!-- Top Bar End -->
