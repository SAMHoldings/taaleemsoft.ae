<?php
get_view_header();

$req = base64_decode(urldecode($_REQUEST['req']));
getGallerycatgDetails($req);
?>

<!--.............................................
..............Banner Area...............
.............................................-->



<div class="banner-container pgebanner"> <img src="/inc/images/wimages/1742094721159497058767d64181d2796.jpg" alt=" " class="img-responsive">
	<h1 class="banner-caption font-weight-bold display-4 display-md-5 mb-2  pt-5 pb-5 text-center"><?php echo $catg_name; ?></h1>
</div>



<!--.............................................
..............About Area...............
.............................................-->
<style>

span1{
    padding: 10px 20px;
    float: none;
	width:40%;
    display: inline-block;
    text-align: center;
	color:#fff;
	background: #fdcc10;
}
span2{
    padding: 10px 20px;
    float: none;
	width:19%;
	background:#003399;
	color:#fff;
    display: inline-block;
    text-align: center;
}
.page-headers {
    padding: 1vw 0px;
    background: #003399;
}
.shadow {
    box-shadow: 0px 0px 19px -4px #cdc;
    padding: 30px;
    display: inline-block;
    padding-left: 30px !important;
    padding-right: 30px !important;
}
@media (max-width: 991px) {
	span2{width:100%;}
	span1{width:100%;}
	.col-md-4{float:left; width:100%;}
	.footer-bottom p{text-align:center;}
	.adm div{width:100% !important;}
	
	.mobile{
	    padding:0px !important;
	}
	}
.demo-gallery{
    float:none;
    display:inline-block;
    width:100%;
}
.demo-gallery > ul > li {
    float: left;
    margin-bottom: 0px;
    padding: 0;
    margin-right: 0px;
    display: inline-block;
    text-align: center;
	box-shadow:0px 0px 1px 0px;
	margin-bottom:40px;
}
.demo-gallery > ul > li img{
	width:100%;
	padding:2px;
	}
.gallery-menu{
	float:none;
	display:inline-block;
	text-align:center;
	width:100%;
	}
.gallery-menu ul{
	float:none;
	display:inline-block;
	text-align:center;
	margin-top:30px;
	margin-bottom:30px;
	background:#185430;
	width:100%;
	border:1px solid #ccc;
	}
.gallery-menu ul li{
	float:left;
	display:inline-block;
	text-align:center;
	}
.gallery-menu ul li a{
	float:none;
	display:block;
	text-align:center;
	padding:8px 20px;
	background:#ca5707;
	font-size:14px;
	text-align:center;
	width:190px;
	border-right:1px solid #ccc;
	color:#fff;
	}
iframe{
    width:100% !important;
}
#lightgallery2{
	display:none;
	}
#lightgallery3{
	display:none;
	}
#lightgallery4{
	display:none;
	}
.demo-gallery > ul > li h2{
	float:none;
	display:block;
	padding:8px 20px;
	background:#fff;
	font-size:16px;
	text-align:left;
	margin:0px;
	font-weight:normal;
	width:100%;
	border:1px solid #ccc;
	border-right:0px;
	border-bottom:0px;
	border-left:0px;
	color:#ca5707;
	display: flex;
    min-height: 53px;
    align-items: center;
	}
.demo-gallery > ul > li h2 span{
	float:right;
	font-size:14px;
	}

</style>

<div class="about-area-page">
    <div class="container">
        <div class="col-md-12">
        	<div class="gallery-page">
                    <div class="menu" style="width:100%">
                        <div class="col-md-12">
                            <div id="pg">
                              <div id="pg0" class="pg"> 
                              			<h1></h1>
                              			
      <div class="demo-gallery">
        <ul id="lightgallery" class="list-unstyled">
            
            <?php
            getGallery_oncatg($req);
            while($row_g = mysqli_fetch_array($getgallery)) {
            ?>
            <li class="col-xs-12 col-sm-6 col-md-3"  style="text-align:center; box-shadow: 0px 0px 10px #CCC; padding:10px;list-style-type: none;" data-responsive="<?php echo WB_UPLOAD_PICS_URL_WEB.''.$row_g['images']; ?> 375, <?php echo WB_UPLOAD_PICS_URL_WEB.''.$row_g['images']; ?> 480, <?php echo WB_UPLOAD_PICS_URL_WEB.''.$row_g['images']; ?> 800" data-src="<?php echo WB_UPLOAD_PICS_URL_WEB.''.$row_g['images']; ?>" data-sub-html="">
            <a href="#"><img  style="width:100%; min-height: 180px; max-height:180px; object-fit:cover; overflow:hidden;" class="img-responsive" src="<?php echo WB_UPLOAD_PICS_URL_WEB.''.$row_g['images']; ?>"></a>
            </li>

           
            
            
            
            <?php
            }
            ?>
            
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22.jpg"></a>-->
            <!--</li>-->
            
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22_1.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22_1.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22_1.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_1.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_1.jpg"></a>-->
            <!--</li>-->
            
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22_2.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22_2.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22_2.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_2.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_2.jpg"></a>-->
            <!--</li>-->
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22_3.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22_3.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22_3.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_3.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_3.jpg"></a>-->
            <!--</li>-->
            
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22_4.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22_4.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22_4.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_4.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_4.jpg"></a>-->
            <!--</li>-->
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22_5.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22_5.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22_5.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_5.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_5.jpg"></a>-->
            <!--</li>-->
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22_6.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22_6.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22_6.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_6.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_6.jpg"></a>-->
            <!--</li>-->
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22_7.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22_7.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22_7.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_7.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_7.jpg"></a>-->
            <!--</li>-->
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22_8.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22_8.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22_8.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_8.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_8.jpg"></a>-->
            <!--</li>-->
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22_9.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22_9.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22_9.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_9.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_9.jpg"></a>-->
            <!--</li>-->
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22_10.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22_10.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22_10.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_10.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_10.jpg"></a>-->
            <!--</li>-->
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22_7.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22_7.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22_7.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_7.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_7.jpg"></a>-->
            <!--</li>-->
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22_11.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22_11.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22_11.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_11.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_11.jpg"></a>-->
            <!--</li>-->
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22_12.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22_12.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22_12.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_12.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_12.jpg"></a>-->
            <!--</li>-->
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22_13.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22_13.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22_13.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_13.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_13.jpg"></a>-->
            <!--</li>-->
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/15aug22_14.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/15aug22_14.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/15aug22_14.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_14.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/15aug22_14.jpg"></a>-->
            <!--</li>-->
            <!--<li class="col-xs-3 col-sm-3 col-md-3" data-responsive="<?php echo WB_STYLE_URL; ?>v_img/cyclothon22_1.jpg 375, <?php echo WB_STYLE_URL; ?>v_img/cyclothon22_1.jpg 480, <?php echo WB_STYLE_URL; ?>v_img/cyclothon22_1.jpg 800" data-src="<?php echo WB_STYLE_URL; ?>v_img/cyclothon22_1.jpg" data-sub-html="">-->
            <!--<a href=""><img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>v_img/cyclothon22_1.jpg"></a>-->
            <!--</li>-->
        </ul>
    </div> 
                                        
                    
                                        
            
										
                            </div>
                         </div>
                    </div>
                </div>
        	</div>
        </div>        
        </div>
    </div>
</div>

<script>
$(document).ready(() => {
  $("#lightgallery").lightGallery({
    pager: true
  });
});
</script>
<link href="dist/css/lightgallery.css" rel="stylesheet">
<script src="https://use.fontawesome.com/ff258fed17.js"></script>
<script src="https://cdn.jsdelivr.net/picturefill/2.3.1/picturefill.min.js"></script>
        <script src="https://cdn.rawgit.com/sachinchoolur/lightgallery.js/master/dist/js/lightgallery.js"></script>
        <script src="https://cdn.rawgit.com/sachinchoolur/lg-pager.js/master/dist/lg-pager.js"></script>
        <script src="https://cdn.rawgit.com/sachinchoolur/lg-autoplay.js/master/dist/lg-autoplay.js"></script>
        <script src="https://cdn.rawgit.com/sachinchoolur/lg-fullscreen.js/master/dist/lg-fullscreen.js"></script>
        <script src="https://cdn.rawgit.com/sachinchoolur/lg-zoom.js/master/dist/lg-zoom.js"></script>
        <script src="https://cdn.rawgit.com/sachinchoolur/lg-hash.js/master/dist/lg-hash.js"></script>
        <script src="https://cdn.rawgit.com/sachinchoolur/lg-share.js/master/dist/lg-share.js"></script>
        <script src="../demo/js/lg-rotate.js"></script>
        <script>
            lightGallery(document.getElementById('lightgallery'));
        </script>
<?php 
get_view_footer();
?>
