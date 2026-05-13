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

<style>
.error-inline
{
	color: #f00;
    margin-left: 5px;
    font-size: 14px;
	margin-top:3px;
}
</style>


     <div id="loginbox">            
            <form id="loginform" name="loginform" class="form-vertical" method="post" action="<?php echo WB_URL.'users/teacherSelf/' ?>" onSubmit="return validateform()" >
                 <input type="hidden" name="action" value="f_change_pwd" />
				 <div class="control-group normal_text"> <?php /*?><h3><!--<img src="img/logo.png" alt="Logo" />--><?php echo $site_title; ?></h3><?php */?>
                    <h3>Please change password</h3>
                 </div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                            <span class="add-on bg_lg"><i class="icon-lock"> </i></span><input type="password" name="new_password" placeholder="New Password" />
                            <span for="new_password" generated="true" class="error-inline" id="error_newpwd" style="display:none;"></span>
                        </div>
                    </div>
                </div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                            <span class="add-on bg_ly"><i class="icon-lock"></i></span><input type="password" name="confirm_password" placeholder="Confirm Password" />
                            <span for="confirm_password" generated="true" class="error-inline" id="error_pwd" style="display:none;"></span>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <span class="pull-right"><button type="submit" class="btn btn-success">Change</button></span>
                </div>
            </form>
        </div>
        
<script>
function validateform()
{
	var new_password = document.forms["loginform"]["new_password"].value;
	var confirm_password = document.forms["loginform"]["confirm_password"].value;
	
	if(new_password == '')
	{
		document.forms["loginform"]["new_password"].style.outline = 'solid 1px red';
		document.getElementById('error_newpwd').innerHTML  = "Please enter New Password";
		document.getElementById('error_newpwd').style.display = 'inline-block';
	}
	else
	{
		if(new_password.length < 6)
		{
			
			document.forms["loginform"]["new_password"].style.outline = 'solid 1px red';
			document.getElementById('error_newpwd').innerHTML  = "Password must have at least 6 characters";
			document.getElementById('error_newpwd').style.display = 'inline-block';
		}
		else 
		{
			document.forms["loginform"]["new_password"].style.outline = 'none';
			document.getElementById('error_newpwd').innerHTML  = "";
			document.getElementById('error_newpwd').style.display = 'none';
		}
	}
	
	if(confirm_password == '')
	{
		document.forms["loginform"]["confirm_password"].style.outline = 'solid 1px red';
		document.getElementById('error_pwd').innerHTML  = "Please enter Confirm Password";
		document.getElementById('error_pwd').style.display = 'inline-block';
	}
	else
	{
		document.forms["loginform"]["confirm_password"].style.outline = 'none';
		document.getElementById('error_pwd').innerHTML  = "";
		document.getElementById('error_pwd').style.display = 'none';
	}
	
	if(new_password != '' && confirm_password != '')
	{
		if(new_password != confirm_password)
		{
			document.forms["loginform"]["confirm_password"].style.outline = 'solid 1px red';
			document.getElementById('error_pwd').innerHTML  = "Password doesn't match";
			document.getElementById('error_pwd').style.display = 'inline-block';
		}
		else
		{
			document.forms["loginform"]["confirm_password"].style.outline = 'none';
			document.getElementById('error_pwd').innerHTML  = "";
			document.getElementById('error_pwd').style.display = 'none';
		}
	}
	
	if(new_password == '' || confirm_password == '' || new_password != confirm_password || new_password.length < 6)
	{
		return false;
	}
}
</script>
        
  <script src="<?php echo WB_STYLE_URL; ?>js/jquery.min.js"></script>  
  <script src="<?php echo WB_STYLE_URL; ?>js/matrix.login.js"></script> 
  
  <script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/alertify.min.js"></script>
   <?php globalAlerts();?>      
  
</body>
</html>
