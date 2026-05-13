<?php
require_once("header.php");

if (isset($ACTION[2])){
		 $userid = $ACTION[2];
	} else {
		$_SESSION['err'] =  "Unknown Request";
		header ('location:'.WB_URL.$adminPath.'/users'.'');
		exit();
	}	
getUserDetails($userid);
?>
<div class="wrapper">
            <div class="container">
                <div class="row">
                    <?php require_once("sidebar.php"); ?>
                    <!--/.span3-->
                    <div class="span9">
                        <div class="content">
                        
                           <div class="module">
							<div class="module-head">
								<h3>Password Reset</h3>
							</div>
							<div class="module-body">
                                    
                                    <form method="post" class="form-horizontal row-fluid" name="frm" enctype="multipart/form-data" action="<?php echo WB_URL.'conf/manageUser/'.$userid.'/pwd_reset' ?>" onsubmit='return validateForm()'> 
  
								       <input type="hidden" name="action" value="pwd_reset">
									   <input type="hidden" name="u_id" value="<?php echo $userid?>">
                                        
                                        <div class="control-group">
											<label class="control-label" for="basicinput">Email:</label>
											<div class="controls">
											<input type="text" id="basicinput" name="email" class="span8" readonly="readonly" value="<?php echo $user_email; ?>" />	
											</div>
										</div>
                                        
                                        <div class="control-group">
											<label class="control-label" for="basicinput">Name:</label>
											<div class="controls">
											<input type="text" id="basicinput" name="name" class="span8" readonly="readonly" value="<?php echo $user_first_name; ?> <?php echo $user_last_name; ?>" />	
											</div>
										</div>
                                        
                                        <div class="control-group">
											<label class="control-label" for="basicinput">Password:</label>
											<div class="controls">
											<input type="password" id="basicinput" name="password" value="" />	
											</div>
										</div>
                                        
                                        <div class="control-group">
											<label class="control-label" for="basicinput">Confirm Password:</label>
											<div class="controls">
											<input type="password" id="basicinput" name="confirm_password" value="" />	
											</div>
										</div>
                                        
                                        
										<div class="control-group">
											<div class="controls">
												<button type="submit" class="btn">Reset</button>
											</div>
										</div>
									</form>
							</div>
						</div>
                        
                        </div>
                    </div>    
                 </div> 
            </div>
</div>

<?php
require_once("footer.php");
?>

<script>
function validateForm()
{
  var password =document.forms[0]["password"].value;
  var confirm_password =document.forms[0]["confirm_password"].value;
  
  if (password == '')
  {
  alert("Please enter Password");
  return false;
  }
  else if (confirm_password == '')
  {
  alert("Please enter Confirm Password");
  return false;
  }
  else if (password != confirm_password)
  {
  alert("The passwords that you entered do not match.");
  return false;
  }
}
</script>

