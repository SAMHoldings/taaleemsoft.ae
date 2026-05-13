<?php
require_once("header.php");
require_once("sidebar.php");	
?>

<div class="wrapper">
            <div class="container">
                <div class="row">
                    <?php require_once("sidebar.php"); ?>
                    <!--/.span3-->
                    <div class="span9">
                        <div class="content">
                        
                            <div class="module">
							<div class="module-head">
								<h3>Gallery <a href="<?php echo WB_URL.$adminPath.'/add_gallery' ?>" style="float:right" class="btn btn-primary">Add New</a></h3>
							</div>
							<div class="module-body table">

<ul class="gallery">
<?php getGallery(); while($row = mysqli_fetch_array($getgallery)) { ?>
<li style="width:150px;"><img src="<?php echo WB_UPLOAD_PICS_URL.$row['images'] ?>" style="width:130px; height:100px;" width="130" height="100" />
<?php getGallerycatgDetails($row['catg_id']); ?>
<p style="margin-bottom:5px;"><?php echo $catg_name; ?></p>
<a href="<?php echo WB_URL.'conf/deleteGallery/'.$row['id']; ?>" style="text-align:center;">Delete</a></li>
<?php } ?>
</ul>
                 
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