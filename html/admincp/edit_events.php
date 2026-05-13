<?php
require_once("header.php");
require_once("sidebar.php");

if (isset($ACTION[2])){
		 $eventid = $ACTION[2];
	} else {
		$_SESSION['err'] =  "Unknown Request";
		header ('location:'.WB_URL.$adminPath.'');
		exit();
	}	
getEventDetails($eventid);

$mi = 0;	 
$images = "<table width=270 cellspacing=0 cellpadding=0 align=left><tr>";

if(!empty($event_images))
{
	$MyImages = explode("|", $event_images);

	while(list(,$vi) = each($MyImages))
	{
		$images .= "<td align=center style=\"padding-bottom:15\"><img src=\"".WB_UPLOAD_PICS_URL."$vi\" width=100 height=100><br><a class=RedLink href=\"".WB_URL."conf/deleteimageEvent/$eventid/$vi/"."\" >delete</a></td>";

		$mi++;
	}
}

	$images .= "</tr>\n";

for($im2 = '1'; $im2 <= (1 - $mi); $im2++)
{
	$images .= "<tr>\n\t<td colspan=3><input type=file name=\"images[]\"></td>\n</tr>\n";
}

$images .= "</table>";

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
								<h3>Edit Events</h3>
							</div>
							<div class="module-body">
 <form method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'conf/manageEvents/' ?>" onsubmit='return validateForm()'> 
  
  <input type="hidden" name="action" value="Edit_Events">
  <input type="hidden" name="e_id" value="<?php echo $eventid?>">
          
<table width="80%" border="0" cellspacing="0" cellpadding="0">
  <tbody>
  
  <tr>
    <td><label>Date:</label></td>
    <td><input size="40" maxlength="255" id="datepicker" name="date" type="text" value="<?php echo date('m/d/Y', strtotime($event_date)); ?>" /> </td>
  </tr>
  
   <tr>
    <td><label>Title:</label></td>
    <td><input size="40" maxlength="255" name="heading" type="text" value="<?php echo $event_heading; ?>" /> </td>
  </tr>
  
  <tr>
    <td><label>Venue:</label></td>
    <td><input size="40" maxlength="255" name="venue" type="text" value="<?php echo $event_venue; ?>" /> </td>
  </tr>
  
  <tr>
    <td><label>Description:</label></td>
    <td><textarea name="descr" id="content" cols="55" rows="6"><?php echo $event_descr; ?></textarea> </td>
  </tr>
  
  <tr>
   <td><label>Images:</label></td>
    <td><?php echo $images; ?></td>
    <input type=hidden name=OldImages value="<?php echo $event_images; ?>">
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

<script>
function validateForm()
{
  var heading =document.forms[0]["heading"].value;
  
  if (heading == '')
  {
  alert("Please enter Title");
  return false;
  }
}
</script>

