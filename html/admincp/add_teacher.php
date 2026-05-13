<?php
require_once("header.php");
require_once("sidebar.php");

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
								<h3>Add Teacher</h3>
							</div>
							<div class="module-body">


 <form method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'conf/manageTeacher/' ?>"> 
          
 <input type="hidden" name="action" value="Add_Teacher">

  
   
  <div class="control-group">
	    <label class="control-label" for="basicinput">Name:</label>
	   <div class="controls">
       <input size="40" maxlength="255" name="name" required type="text" value="" />
       </div>
  </div>
  
  <div class="control-group">
	    <label class="control-label" for="basicinput">Designation:</label>
	   <div class="controls">
       <input size="40" maxlength="255" name="designation" required type="text" value="" />
       </div>
  </div>
  
  
  <div class="control-group">
	    <label class="control-label" for="basicinput">Images:</label>
	   <div class="controls">
        <input type=file name="images[]">
       </div>
  </div>
  
  <div class="control-group">
        <div class="controls">
            <button type="submit" class="btn">Submit</button>
        </div>
    </div>
  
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

