<?php
get_view_header();
?>

<!--.............................................
..............Banner Area...............
.............................................-->
<style>
    
    .item{
        padding:10px !important;
        margin-top:0px !important;
        box-shadow:none !important;
    }
    .item img{
        margin-bottom:0px;
    }
    
</style>


<div class="banner-container">
    <img src="<?php echo WB_STYLE_URL; ?>assets/img/about_banner.jpg" alt=" " class="img-responsive">
</div>


<!--.............................................
..............About Area...............
.............................................-->

<div class="banner-container pgebanner"> <img src="/inc/images/wimages/1742094721159497058767d64181d2796.jpg" alt=" " class="img-responsive">
	<h1 class="banner-caption font-weight-bold display-4 display-md-5 mb-2  pt-5 pb-5 text-center">Photographs</h1>
</div>


<div class="about-area-page" style="margin-bottom:30px">
    <div class="container">
        <div class="col-md-12">
        	<div class="gallery-areas">
                    <div class="menu" style="width:100%">
                        <div class="col-md-12">
                            <div id="pg">
                              <div id="pg0" class="pg"> 
                              <div class="about-page">
                              			<h1></h1>
                              			</div>
                              			
   
                
                 <?php
                    getgallerycatg();
                    while($row_g = mysqli_fetch_array($getgallerycatg)) {
                    ?>
                 <div class="col-md-3" style="padding-left:5px; padding-right:5px;">
                            <li class="col-xs-12 col-sm-6 col-md-12" style="text-align:center; box-shadow: 0px 0px 10px #CCC; padding-top:15px;list-style-type: none;">
                                <a style="min-height:180px; max-height:180px; overflow:hidden;float: none;display: inline-block;" href="<?php echo WB_URL.'gallery_v?req='.base64_encode(urlencode($row_g['id'])); ?>"><img style="width:100%; min-height: 180px;"class="img-responsive" src="<?php echo WB_UPLOAD_PICS_URL_WEB.''.$row_g['images']; ?>"></a>
                                <h4 style="margin:0px;font-size: 15px;padding: 15px 0px;"><a href="<?php echo WB_URL.'gallery_v?req='.base64_encode(urlencode($row_g['id'])); ?>"><?php echo $row_g['name']; ?></a></h4>
                                <!--<a href="<?php echo WB_URL.'gallery_v?req='.base64_encode(urlencode($row_g['id'])); ?>" style="margin-bottom:5px; width:100%" class="btn btn-info mt-3"><i class="fa fa-eye"></i> &nbsp;View Gallery</a>-->
                            </li>
                        </div>
                <?php
                    }
                ?>

               <?php /* ?>
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal1.jpg" class="img-responsive">
                </div> 
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal2.jpg" class="img-responsive">
                </div>
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal3.jpg" class="img-responsive">
                </div> 
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal4.jpg" class="img-responsive">
                </div> 
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal5.jpg" class="img-responsive">
                </div> 
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal6.jpg" class="img-responsive">
                </div> 
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal7.jpg" class="img-responsive">
                </div> 
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal8.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal9.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal10.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal11.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal12.jpg" class="img-responsive">
                </div> <!--item-->
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal13.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal14.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal15.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal16.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal17.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal18.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal26.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal19.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal20.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal21.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal22.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal23.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal24.jpg" class="img-responsive">
                </div> <!--item-->  
                
                 <div class="item col-md-3">
                	<img src="<?php echo WB_STYLE_URL; ?>assets/img/gallery/gal25.jpg" class="img-responsive">
                </div> <!--item--> 
                
                <?php */ ?>

                            </div>
                         </div>
                    </div>
                </div>
        	</div>
        </div>        
        </div>
    </div>
</div>
<?php 
get_view_footer();
?>
