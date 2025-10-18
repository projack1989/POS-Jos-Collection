
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc.">
        <meta name="author" content="Coderthemes">

        <link rel="shortcut icon" href="assets/images/favicon_1.ico">

        <title>POS Semangat Jaya</title>

        <link href="<?php echo site_url(); ?>assets/admin/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo site_url(); ?>assets/admin/assets/css/core.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo site_url(); ?>assets/admin/assets/css/components.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo site_url(); ?>assets/admin/assets/css/icons.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo site_url(); ?>assets/admin/assets/css/pages.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo site_url(); ?>assets/admin/assets/css/responsive.css" rel="stylesheet" type="text/css" />

        <!-- HTML5 Shiv and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
        <![endif]-->

        <script src="assets/js/modernizr.min.js"></script>
         <script>
		  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
		  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
		  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
		  })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

		  ga('create', 'UA-89161214-1', 'auto');
		  ga('send', 'pageview');

		</script>
    </head>
    <body>

        <div class="account-pages"></div>
        <div class="clearfix"></div>
        <div class="wrapper-page">
        	<div class=" card-box">
            <div class="panel-heading"> 
                <h3 class="text-center">Login <strong class="text-custom">POS</strong> </h3>
            </div> 
			<p><?php echo $this->session->flashdata('message');?></p>
            <div class="panel-body">
            <form class="form-horizontal m-t-20" method="post" action="<?php echo site_url('login/proses'); ?>">
                <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">  
                <div class="form-group ">
                    <div class="col-xs-12">
                        <input class="form-control" type="text" placeholder="Email" name="s_email_user" value="<?php echo set_value('s_email_user'); ?>" autofocus>
						<?php echo form_error('s_email_user'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-xs-12">
                        <input class="form-control" type="password" placeholder="Password" name="s_password" value="<?php echo set_value('s_password'); ?>" />
						<?php echo form_error('s_password'); ?>
                    </div>
                </div>
				
                <div class="form-group text-center m-t-40">
                    <div class="col-xs-12">
                        <button class="btn btn-pink btn-block text-uppercase waves-effect waves-light" type="submit">Log In</button>
                    </div>
                </div>
            </form> 
            
            </div>   
            </div>
        </div>
        
        

        
    	<script>
            var resizefunc = [];
        </script>

        <!-- jQuery  -->
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.min.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/bootstrap.min.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/detect.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/fastclick.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.slimscroll.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.blockUI.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/waves.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/wow.min.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.nicescroll.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.scrollTo.min.js"></script>


        <script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.core.js"></script>
        <script src="<?php echo site_url(); ?>assets/admin/assets/js/jquery.app.js"></script>
	
	</body>
</html>