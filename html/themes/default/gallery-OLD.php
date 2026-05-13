<?php
get_view_header();
?>


<div class="textc-area">
<div class="structure">
<div class="container">
  
 <div class="left-panel"> 
      
      <?php if($action_type == 'add') { ?>
      <h2>Gallery</h2>
 
     <form class="inp-form" method="post" name="member" enctype="multipart/form-data" action="<?php echo WB_URL.'users/manageGallery/' ?>">
		<input type="hidden" name="action" value="add_gallery" />
        <input type="hidden" name="userid" value="<?php echo $userid; ?>" />
    	<fieldset>
        
        
         <div class="control-group">
            <label for="name">Choose Image : </label>
            <div class="control">
             <input type="file" name="images[]" />
             </div>
        </div>

        <div class="controls">
            <button type="submit" class="inp-button">Upload</button>
        </div>
    	</fieldset>    
    </form>
    <?php } ?>
    
    
      <?php if($action_type == 'view') { ?>
      <h2>Gallery</h2>
 
     <?php 
			 $count = 0;
			 $count1 = 1;
			 $g_count = 0;
			 get_gallery($userid); 
			 $g_count = mysqli_num_rows($getgallery);
			 while($row_g = mysqli_fetch_array($getgallery)) {
				
			 
             
		 if($count == 0 || $count%4 == 0)
		 {
		 ?>
		 <div class="row">
		 <?php
		 }
		 ?>
            <div class="col-md-3">
            <?php
			   $user_img = '';
			  if(!empty($row_g['images']))
			  {
			     $MyImages = explode("|", $row_g['images']);
				 $user_img = $MyImages[0];
			  }
			?> 
            <?php if(!empty($user_img)) { ?>
            <img style="border:1px solid #ddd;" src="<?php echo WB_UPLOAD_PICS_URL."".$user_img ?>" class="img-responsive" alt="images">
            <?php }  ?>
            
            
            <div class="rating" style="text-align: center;">
            <p><a href="<?php echo WB_URL.'users/manageGallery/Delete_Gallery/'.$row_g['id']; ?>">Delete</a></p>
            
            </div>
            </div>
        
        <?php if($g_count == $count1 || $count1%4 == 0) { ?>
        </div>
        <?php } ?>
        
        <?php $count++; $count1++; } ?>
     
    
    <?php } ?>
      
 </div> 
 
 <div class="right-panel"> 
    <?php require_once("sidebar.php"); ?>
 </div>
  
</div>
</div>
</div>    



<?php 
get_view_footer();
?>
