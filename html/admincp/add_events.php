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
								<h3>Add Events</h3>
							</div>
							<div class="module-body">


 <form method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'conf/manageEvents/' ?>" onsubmit='return validateForm()'> 
          
 <input type="hidden" name="action" value="Add_Events">

  
   <div class="control-group">
	    <label class="control-label" for="basicinput">Date:</label>
	   <div class="controls">
       <input size="40" maxlength="255" id="datepicker" name="date" type="text" value="<?php echo date('m/d/Y'); ?>" />
      </div>
   </div>
  
  <div class="control-group">
	    <label class="control-label" for="basicinput">Title:</label>
	   <div class="controls">
       <input size="40" maxlength="255" name="heading" type="text" value="" />
       </div>
  </div>
  
  <tr>
    <td><label>Venue:</label></td>
    <td><input size="40" maxlength="255" name="venue" type="text" value="" /> </td>
  </tr>
  
  <tr>
    <td><label>Description:</label></td>
    <td><textarea name="descr" id="content" cols="55" rows="6"></textarea> </td>
  </tr>
  
  <tr>
    <td><label>Images:</label></td>
    <td>
         <input type=file name="images[]">
    </td>
  </tr>
  
  <tr>
    <td></td>
    <td><div style="padding:15px 0 10px 0px; text-align:left">
		<input class="formbut" type="submit" name="submit" value="Submit">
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

<script>
function validateForm()
{
  var heading =document.forms[0]["heading"].value;

  if (heading == '')
  {
  alert("Please enter Title.");
  return false;
  }
}
</script>

