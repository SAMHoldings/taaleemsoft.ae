<?php
get_view_header();

$req= $_REQUEST['req'];
getActivityDetails($req);
?>
<!--.............................................
..............Banner Area...............
.............................................-->

<div class="banner-container">
    <img src="<?php echo WB_STYLE_URL; ?>assets/img/about_banner.jpg" alt=" " class="img-responsive">
</div>
<style>
.about-page h1 {
    color: #00388e;
    font-size: 40px;
    text-transform: none;
    font-family: 'Oswald', sans-serif;
    padding-bottom: 15px;
	background-position:bottom center;
    margin-bottom: 0px;
    font-weight: 400;
    text-align: center;
}
.about-page h2 {
    color: #00388e;
    font-size: 19px;
    text-transform: none;
    font-family: 'Oswald', sans-serif;
    margin-bottom: 20px;
    font-weight: 400;
    margin-top: 12px;
    float: none;
    width: 100%;
    text-align: center;
}
.box-shadow{
	float:left;
	width:100%;
	box-shadow:0px 0px 5px 0px #ccc;
	}
.box-shadow p{
	padding:0px 10px;
	}
</style>
<!--.............................................
..............About Area...............
.............................................-->

<div class="about-area-page">
    <div class="container">
        <div class="col-md-12">
        	<div class="about-page">
                    <div class="menu">
                    <h1><?php echo $activity_title; ?></h1>
                        <h2>[<?php echo date('d M Y', strtotime($activity_date)); ?>]</h2>
                    
                    <?php
					    $Images = explode("|", $activity_images);
						while(list(,$v) = each($Images))
						{
					?>   
                       <div class="col-md-4">
                       <div class="box-shadow">
							<?php if($activity_images != '') 
                            {
                            ?>
                            <img src="<?php echo WB_UPLOAD_PICS_URL_WEB.''.$v; ?>" alt=" " class="img-responsive ">
                            <?php
                            }
                            ?>  
                        </div>
                      </div>
                   <?php } ?> 
                   
                   <div class="col-md-12"> 
                    <p><?php echo $activity_content; ?></p>
                   </div> 
               </div>
                    
                    
           </div>                     
        </div>
    </div>
</div>
<?php 
get_view_footer();
?>
