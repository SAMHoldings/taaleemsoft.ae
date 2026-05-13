<?php
require_once("header.php");
require_once("sidebar.php");

	

siteGenSett();

?>

  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>datepicker/jquery-ui.css">

  <script src="<?php echo WB_STYLE_URL; ?>datepicker/jquery-ui.js"></script>
  <script>
  $(function() {
    $("#datepicker").datepicker();
  });
  </script>

<div class="wrapper">
            <div class="container">
                <div class="row">
                    <?php require_once("sidebar.php"); ?>
                    <!--/.span3-->
                    <div class="span9">
                        <div class="content">
                        
                           <div class="module">
							<div class="module-head">
								<h3>Setting</h3>
							</div>
							<div class="module-body">
 <form method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'conf/manageSetting/' ?>"> 
  
  <input type="hidden" name="action" value="Edit_Setting">
          
<table width="80%" border="0" cellspacing="0" cellpadding="0">
  <tbody>
  
  
  
   <tr>
    <td><label>Site Title:</label></td>
    <td><input size="40" maxlength="255" name="title" required type="text" value="<?php echo $site_title; ?>" /> </td>
  </tr>
  
  <tr>
    <td><label>Email:</label></td>
    <td><input size="40" maxlength="255" name="email" type="text" value="<?php echo $site_email; ?>" /> </td>
  </tr>
  
  
  <tr>
    <td></td>
    <td><div style="padding:15px 0 10px 0px; text-align:left">
		<input class="formbut" type="submit" name="submit" value="Update">
        </div>
    </td>
  </tr>
  
  </tbody>
</table>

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


