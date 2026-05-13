<?php
require_once("header.php");
?>

<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>datepicker/jquery-ui.css">
  <script src="<?php echo WB_STYLE_URL; ?>datepicker/jquery-1.10.2.js"></script>
  <script src="<?php echo WB_STYLE_URL; ?>datepicker/jquery-ui.js"></script>
  <script>
  $(function() {
    $("#datepicker").datepicker();
  });
  </script>
  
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

<div class="content-wrapper">
                    <?php require_once("sidebar.php"); ?>
                    <!--/.span3-->
                    <div class="span9">
                        <div class="content">
                        
                           <div class="module">
							<div class="module-head">
								<h3>Add Banner</h3>
							</div>
							<div class="module-body">
                                    
                                    <form method="post" class="form-horizontal row-fluid" name="frm" enctype="multipart/form-data" action="<?php echo WB_URL.'conf/manageBanner/' ?>" onsubmit='return validateForm()'> 
  
								       <input type="hidden" name="action" value="Add_Banner">
                                        
                                        <div class="control-group">
											<label class="control-label" for="basicinput">Heading:</label>
											<div class="controls">
											<input type="text" id="basicinput" name="heading" value="" />	
											</div>
										</div>
                                        
                                        
                                        <div class="control-group" style="display:none;">
											<label class="control-label" for="basicinput">Content:</label>
											<div class="controls">
                                                <textarea rows="10" cols="95" name="content" id="content"></textarea>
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
											http://<input type="text" id="basicinput" name="url" value="" />	
											</div>
										</div>
                                        
                                         <div class="control-group" style="display:none;">
											<label class="control-label" for="basicinput">Expiry Date :</label>
											<div class="controls">
											<input type="text" id="datepicker" name="expiry_date" value="<?php echo date('m/d/Y', strtotime(date('Y-m-d'). ' + 30 days')); ?>" />	
											</div>
										</div>
                                        
                                        
                                        <div class="control-group">
											<label class="control-label" for="basicinput">Image:</label>
											<div class="controls">
											    <input type="file" name="images[]">
											</div>
										</div>

										<div class="control-group">
											<div class="controls">
												<button type="submit" class="btn">Submit</button>
											</div>
										</div>
									</form>
							</div>
						</div>
                        
                        </div>
                    </div>    
   
</div>


<?php
require_once("footer.php");
?>


