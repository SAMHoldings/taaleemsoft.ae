<?php base_header($site_title,$ACTION[0]);?>

<link rel="shortcut icon" type="image/x-icon" href="<?php echo WB_STYLE_URL; ?>images/favicon.png">
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/login.css">

<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.core.css">
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.default.css">

		<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/bootstrap.min.css" />
		<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/bootstrap-responsive.min.css" />
        <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/matrix-login.css" />
        <link href="<?php echo WB_STYLE_URL; ?>font-awesome/css/font-awesome.css" rel="stylesheet" />
		<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>

</head>
<body>

     <div id="loginbox">            
            <form id="loginform" class="form-vertical" method="post" action="<?php echo WB_URL.'users/userSelf/' ?>">
                 <input type="hidden" name="action" value="login">
				 <div class="control-group normal_text"> <h3><!--<img src="img/logo.png" alt="Logo" />--><?php echo $site_title; ?></h3></div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                            <span class="add-on bg_lg"><i class="icon-user"> </i></span><input type="text" name="admin_email" placeholder="Username" />
                        </div>
                    </div>
                </div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                            <span class="add-on bg_ly"><i class="icon-lock"></i></span><input type="password" name="admin_pass" placeholder="Password" />
                        </div>
                    </div>
                </div>
                <div class="form-actions">
            
                    <span class="pull-right"><button type="submit" class="btn btn-success">Login</button></span>
                </div>
            </form>
            <form id="recoverform" action="#" class="form-vertical">
				<p class="normal_text">Enter your e-mail address below and we will send you instructions how to recover a password.</p>
				
                    <div class="controls">
                        <div class="main_input_box">
                            <span class="add-on bg_lo"><i class="icon-envelope"></i></span><input type="text" placeholder="E-mail address" />
                        </div>
                    </div>
               
                <div class="form-actions">
                    <span class="pull-left"><a href="#" class="flip-link btn btn-success" id="to-login">&laquo; Back to login</a></span>
                    <span class="pull-right"><a class="btn btn-info"/>Reecover</a></span>
                </div>
            </form>
        </div>
        
  <script src="<?php echo WB_STYLE_URL; ?>js/jquery.min.js"></script>  
  <script src="<?php echo WB_STYLE_URL; ?>js/matrix.login.js"></script> 
  
  <script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/alertify.min.js"></script>
   <?php globalAlerts();?>      
  
</body>
</html>
