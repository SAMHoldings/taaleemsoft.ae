<?php admin_base_header($site_title,$ACTION[1]);?>

<link rel="shortcut icon" type="image/x-icon" href="<?php echo WB_STYLE_URL; ?>images/favicon.png">
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>admin/css/login.css">

<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.core.css">
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.default.css">

</head>
<body>  
  <form id="login" method="post" action="<?php echo WB_URL.'conf/adminSelf/' ?>">
    <h1><?php echo $site_title; ?></h1>
    <fieldset id="inputs">
    <input type="hidden" name="action" value="login">
        <input id="username" name="admin_email" type="text" placeholder="Username" autofocus required>   
        <input id="password" name="admin_pass" type="password" placeholder="Password" required>
    </fieldset>
    <fieldset id="actions">
        <input type="submit" id="submit" name="sub_commit" value="Log in">
        <!--<a href="">Forgot your password?</a><a href="">Register</a>-->
    </fieldset>
  </form>
 
  <script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.10.2.min.js"></script>
  <script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/alertify.min.js"></script>
   <?php globalAlerts();?>
</body>
</html>


	
