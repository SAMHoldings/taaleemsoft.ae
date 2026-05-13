<?php
require_once("header.php");

if (isset($ACTION[2])){
		 $bid = $ACTION[2];
	} else {
		$_SESSION['err'] =  "Unknown Request";
		header ('location:'.WB_URL.$adminPath.'/banner'.'');
		exit();
	}	
getBannerDetails($bid);
	 
$mi = 0;	 
$images = "<table width=270 cellspacing=0 cellpadding=0 align=left><tr>";

if(!empty($banner_images))
{
	$MyImages = explode("|", $banner_images);

	while(list(,$vi) = each($MyImages))
	{
		$images .= "<td align=center style=\"padding-bottom:15\"><img src=\"".WB_UPLOAD_PICS_URL."$vi\" width=100 height=100><br><a class=RedLink href=\"".WB_URL."conf/deleteimageBanner/$bid/$vi/"."\" >delete</a></td>";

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

<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>datepicker/jquery-ui.css">
  <script src="<?php echo WB_STYLE_URL; ?>datepicker/jquery-1.10.2.js"></script>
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
								<h3>Edit Banner</h3>
							</div>
							<div class="module-body">
                                    
                                    <form method="post" class="form-horizontal row-fluid" name="frm" enctype="multipart/form-data" action="<?php echo WB_URL.'conf/manageBanner/' ?>" onsubmit='return validateForm()'> 
  
								       <input type="hidden" name="action" value="Edit_Banner">
									   <input type="hidden" name="b_id" value="<?php echo $bid?>">
                                        
                                        <div class="control-group">
											<label class="control-label" for="basicinput">Heading:</label>
											<div class="controls">
											<input type="text" id="basicinput" name="heading" value="<?php echo $banner_heading; ?>" />	
											</div>
										</div>
                                        
                                        
                                        <div class="control-group" style="display:none;">
											<label class="control-label" for="basicinput">Content:</label>
											<div class="controls">
                                                <textarea rows="10" cols="95" name="content" id="content"><?php echo htmlspecialchars_decode($banner_content); ?></textarea>
												<script type="text/javascript">
												//<![CDATA[
												CKEDITOR.replace( 'content',
												{
													filebrowserBrowseUrl : 'data/ckfinder/ckfinder.html',
													filebrowserImageBrowseUrl : 'data/ckfinder/ckfinder.html?type=Images',
													filebrowserFlashBrowseUrl : 'data/ckfinder/ckfinder.html?type=Flash',
													filebrowserUploadUrl : 'data/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
													filebrowserImageUploadUrl : 'data/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
													filebrowserFlashUploadUrl : 'data/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
												});
												//]]>
												</script>
											</div>
										</div>
                                        
                                        <div class="control-group" style="display:none;">
											<label class="control-label" for="basicinput">URL :</label>
											<div class="controls">
											http://<input type="text" id="basicinput" name="url" value="<?php echo htmlspecialchars_decode($banner_url); ?>" />	
											</div>
										</div>
                                        
                                        <div class="control-group" style="display:none;">
											<label class="control-label" for="basicinput">Expiry Date :</label>
											<div class="controls">
											<input type="text" id="datepicker" name="expiry_date" value="<?php echo date('m/d/Y', strtotime($banner_expiry)) ?>" />	
											</div>
										</div>
                                        
                                        
                                        <div class="control-group">
											<label class="control-label" for="basicinput">Image:</label>
											<div class="controls">
											    <?php echo $images; ?>
											    <input type=hidden name=OldImages value="<?php echo $banner_images; ?>">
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


