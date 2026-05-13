<?php
require_once("header.php");
?>

<style>
@media
	only screen and (max-width: 991px){
		.footer .container{
			text-align:center !important;
			}
         .span3 {
            width: 100%;
			margin-left:0;
		 }
		 .span9
		 {
            width: 100%;
			margin-left:0;
		 }
}
</style>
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
                                    
                                    <form method="post" class="form-horizontal row-fluid" name="frm" enctype="multipart/form-data" action="<?php echo WB_URL.'conf/adminSelf/' ?>" onsubmit='return validateForm()'> 
  
								       <input type="hidden" name="action" value="change_pass">
                                        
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
												<button type="submit" class="btn">Change</button>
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

