<?php
get_teacher_header();
?>
<style>
.error-inline
{
	color: #f00;
    margin-left: 5px;
    font-size: 14px;
	margin-top:3px;
}
</style>

<div id="content">
      <div id="content-header">
        <div id="breadcrumb"> <a href="<?php echo WB_URL.'tdashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
        
    </div>
    <h1>Change Password</h1>
  </div>
  
     <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Change Password</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageTChangePwd/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="change_password">

                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Old Password <span class="red">*</span></label>
                                         <input id="old_password" name="old_password" type="password" style="width:200px;"  value="" >
                                        <span for="std" generated="true" class="error-inline" id="error_oldpwd" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">New Password <span class="red">*</span></label>
                                         <input id="new_password" name="new_password" type="password" style="width:200px;"  value="" >
                                        <span for="std" generated="true" class="error-inline" id="error_newpwd" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;"">Confirm Password <span class="red">*</span></label>
                                        <input id="confirm_password" name="confirm_password" type="password" style="width:200px;"  value="" >
                                        <span for="teacher" generated="true" class="error-inline" id="error_pwd" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
    
  				</div>
</div>

<script>
function validateform()
{
	var old_password = document.forms["basic_form"]["old_password"].value;
	var new_password = document.forms["basic_form"]["new_password"].value;
	var confirm_password = document.forms["basic_form"]["confirm_password"].value;

	if(old_password == '')
	{
		document.forms["basic_form"]["old_password"].style.outline = 'solid 1px red';
		document.getElementById('error_oldpwd').innerHTML  = "Please enter Old Password";
		document.getElementById('error_oldpwd').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["old_password"].style.outline = 'none';
		document.getElementById('error_oldpwd').innerHTML  = "";
		document.getElementById('error_oldpwd').style.display = 'none';
	}
	
	if(new_password == '')
	{
		document.forms["basic_form"]["new_password"].style.outline = 'solid 1px red';
		document.getElementById('error_newpwd').innerHTML  = "Please enter New Password";
		document.getElementById('error_newpwd').style.display = 'inline-block';
	}
	else
	{
		if(new_password.length < 6)
		{
			
			document.forms["basic_form"]["new_password"].style.outline = 'solid 1px red';
			document.getElementById('error_newpwd').innerHTML  = "Password must have at least 6 characters";
			document.getElementById('error_newpwd').style.display = 'inline-block';
		}
		else 
		{
			document.forms["basic_form"]["new_password"].style.outline = 'none';
			document.getElementById('error_newpwd').innerHTML  = "";
			document.getElementById('error_newpwd').style.display = 'none';
		}
	}
	
	if(confirm_password == '')
	{
		document.forms["basic_form"]["confirm_password"].style.outline = 'solid 1px red';
		document.getElementById('error_pwd').innerHTML  = "Please enter Confirm Password";
		document.getElementById('error_pwd').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["confirm_password"].style.outline = 'none';
		document.getElementById('error_pwd').innerHTML  = "";
		document.getElementById('error_pwd').style.display = 'none';
	}
	
	if(new_password != '' && confirm_password != '')
	{
		if(new_password != confirm_password)
		{
			document.forms["basic_form"]["confirm_password"].style.outline = 'solid 1px red';
			document.getElementById('error_pwd').innerHTML  = "Password doesn't match";
			document.getElementById('error_pwd').style.display = 'inline-block';
		}
		else
		{
			document.forms["basic_form"]["confirm_password"].style.outline = 'none';
			document.getElementById('error_pwd').innerHTML  = "";
			document.getElementById('error_pwd').style.display = 'none';
		}
	}
	
	if(old_password == '' || new_password == '' || confirm_password == '' || new_password != confirm_password || new_password.length < 6)
	{
		return false;
	}
}
</script>

<?php 
get_teacher_footer();
?>
