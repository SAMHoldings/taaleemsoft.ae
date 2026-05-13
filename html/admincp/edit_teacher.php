<?php
require_once("header.php");
require_once("sidebar.php");

if (isset($ACTION[2])){
		 $teacherid = $ACTION[2];
	} else {
		$_SESSION['err'] =  "Unknown Request";
		header ('location:'.WB_URL.$adminPath.'');
		exit();
	}	
getTeacherDetails($teacherid);

$mi = 0;	 
$images = "<table width=270 cellspacing=0 cellpadding=0 align=left><tr>";

if(!empty($teacher_images))
{
	$MyImages = explode("|", $teacher_images);

	while(list(,$vi) = each($MyImages))
	{
		$images .= "<td align=center style=\"padding-bottom:15\"><img src=\"".WB_UPLOAD_PICS_URL."$vi\" width=100 height=100><br><a class=RedLink href=\"".WB_URL."conf/deleteimageTeacher/$teacherid/$vi/"."\" >delete</a></td>";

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
								<h3>Edit Teacher</h3>
							</div>
							<div class="module-body">
 <form method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'conf/manageTeacher/' ?>"> 
  
  <input type="hidden" name="action" value="Edit_Teacher">
  <input type="hidden" name="e_id" value="<?php echo $teacherid?>">
          
<table width="80%" border="0" cellspacing="0" cellpadding="0">
  <tbody>
  
 
   <tr>
    <td><label>Name:</label></td>
    <td><input required size="40" maxlength="255" name="name" type="text" value="<?php echo $name; ?>" /> </td>
  </tr>
  
  <tr>
    <td><label>Designation:</label></td>
    <td><input required size="40" maxlength="255" name="designation" type="text" value="<?php echo $designation; ?>" /></td>
  </tr>
  
  <tr>
   <td><label>Images:</label></td>
    <td><?php echo $images; ?></td>
    <input type=hidden name=OldImages value="<?php echo $teacher_images; ?>">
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
