<?php
require_once("header.php");

if (isset($ACTION[2])){
		 $xid = $ACTION[2];
		 $xid = str_replace("%20"," ",$xid);
			xtractPID($xid);
	} else {
		$_SESSION['err'] =  "Unknown Request";
		header ('location:'.WB_URL.$adminPath.'/page'.'');
		exit();
	}	
getPageDetails($pid);
	 
$mi = 0;	 
$images = "<table width=270 cellspacing=0 cellpadding=0 align=left><tr>";

if(!empty($page_images))
{
	$MyImages = explode("|", $page_images);

	while(list(,$vi) = each($MyImages))
	{
		$images .= "<td align=center style=\"padding-bottom:15\"><img src=\"".WB_UPLOAD_PICS_URL."$vi\" width=100 height=100><br><a class=RedLink href=\"".WB_URL."conf/deleteimagePage/$pid/$vi/"."\" >delete</a></td>";

		$mi++;
	}
}

	$images .= "</tr>\n";

for($im2 = '1'; $im2 <= (2 - $mi); $im2++)
{
	$images .= "<tr>\n\t<td colspan=3><input type=file name=\"images[]\"></td>\n</tr>\n";
}

$images .= "</table>";


$mi = 0;	 
$imagespdf = "<table width=270 cellspacing=0 cellpadding=0 align=left><tr>";

if(!empty($page_imagespdf))
{
	$MyImagespdf = explode("|", $page_imagespdf);

	while(list(,$vi) = each($MyImagespdf))
	{
		$imagespdf .= "<td align=center style=\"padding-bottom:15\">$vi<br><a class=RedLink href=\"".WB_URL."conf/deleteimagePagepdf/$pid/$vi/"."\" >delete</a></td>";

		$mi++;
	}
}

	$imagespdf .= "</tr>\n";

for($im2 = '1'; $im2 <= (1 - $mi); $im2++)
{
	$imagespdf .= "<tr>\n\t<td colspan=3><input type=file name=\"imagespdf[]\"></td>\n</tr>\n";
}

$imagespdf .= "</table>";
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
		 .form-horizontal .control-label{
			float:left;
			width:100%;
			padding:0;
			text-align:left;
		}
		.form-horizontal .controls{
			margin-left:0;
			float:left;
			width:100%;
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
								<h3>Edit Page</h3>
							</div>
							<div class="module-body">
                                    
                                    <form method="post" class="form-horizontal row-fluid" name="frm" enctype="multipart/form-data" action="<?php echo WB_URL.'conf/managePages/' ?>" onsubmit='return validateForm()'> 
  
								       <input type="hidden" name="page" value="Edit_Page">
									   <input type="hidden" name="p_id" value="<?php echo $pid?>">

										
                                        <div class="control-group">
											<label class="control-label" for="basicinput">Name:</label>
											<div class="controls">
											<input type="text" id="basicinput" name="name" value="<?php echo $page_name; ?>" />	
											</div>
										</div>
                                        
                                        <div class="control-group">
											<label class="control-label" for="basicinput">Title:</label>
											<div class="controls">
											<input type="text" id="basicinput" name="heading" value="<?php echo $page_heading; ?>" />	
											</div>
										</div>
                                        
                                        
                                        <div class="control-group">
											<label class="control-label" for="basicinput">Content:</label>
											<div class="controls">
                                            
                                    <textarea rows="10" cols="95" name="content" id="content"><?php echo htmlspecialchars_decode($page_content); ?></textarea>
<script type="text/javascript">
//<![CDATA[
	CKEDITOR.replace( 'content',
		{
filebrowserBrowseUrl : 'http://localhost/sjvk/admincp/data/ckfinder/ckfinder.html',
filebrowserImageBrowseUrl : 'http://localhost/sjvk/admincp/data/ckfinder/ckfinder.html?type=Images',
filebrowserFlashBrowseUrl : 'http://localhost/sjvk/admincp/data/ckfinder/ckfinder.html?type=Flash',
filebrowserUploadUrl : '<?php echo WB_URL.'admin/data/ckfinder/core/connector/php/connector?command=QuickUpload&type=Files'; ?>',
filebrowserImageUploadUrl : '<?php echo WB_URL.'admin/data/ckfinder/core/connector/php/connector?command=QuickUpload&type=Images'; ?>',
filebrowserFlashUploadUrl : '<?php echo WB_URL.'admin/data/ckfinder/core/connector/php/connector?command=QuickUpload&type=Flash'; ?>'
		});
//]]>
</script>
											</div>
										</div>
                                        
                                        
                                        
                                        <div class="control-group">
											<label class="control-label" for="basicinput">Image:</label>
											<div class="controls">
											    <?php echo $images; ?>
											    <input type=hidden name=OldImages value="<?php echo $page_images; ?>">
											</div>
										</div>
                                        
                                        <div class="control-group">
											<label class="control-label" for="basicinput">Pdf Files:</label>
											<div class="controls">
											    <?php echo $imagespdf; ?>
											    <input type=hidden name=OldImagespdf value="<?php echo $page_imagespdf; ?>">
											</div>
										</div>
                                        
                                        <div class="control-group">
											<label class="control-label" for="basicinput">Visible:</label>
											<div class="controls">
												<label class="radio inline">
													<input type="radio" name="active" class="active" id="optionsRadios1" value="Y" <?php if($page_active == "Y") { echo 'checked="checked"'; } ?> >
													Yes
												</label> 
												<label class="radio inline">
													<input type="radio" name="active" class="active" id="optionsRadios2" value="N" <?php if($page_active == "N") { echo 'checked="checked"'; } ?> >
													No
												</label> 
											</div>
										</div>
                                        
                                        
                                        
										<div class="control-group">
											<div class="controls">
												<button type="submit" class="btn">Update</button>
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
  var name =document.forms[0]["name"].value;
  
  if (name == '')
  {
  alert("Please enter Name");
  return false;
  }
}
</script>

