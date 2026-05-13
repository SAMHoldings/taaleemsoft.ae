<?php
get_view_header();
?>

<section class="page-container cf">
        <div class="page-headers">
            <div class="container">
                 <h1>Admission Form</h1>
            </div>
        </div>
        <div class="page-middle" style="min-height:280px;">
            <div class="container">
                <div class="middle">
                    <div class="col-md-12">

<?php
								
get_active_application_link();
$rows_count = mysqli_num_rows($getactiveapplicationlink);

if($rows_count <= 0)
{
	?>
      <div class="adm">
         <p style="    text-align: center;
    font-size: 18px;
    color: #042e4a;
    font-family: cursive;">Admission Forms have to be filled online only from 26th November 2018 12:00 AM to 30th November 2018 11:59 PM</p>
      </div>
    <?php
}

while($row_ac_app = mysqli_fetch_array($getactiveapplicationlink))
{
?>
<div class="adm">
<style>

.adm{
float:none; display:inline-block; text-align:center; width:100%;}
.adm img{
float:none; display:inline-block; text-align:center; width:auto; max-width:100%; width:20%}
/*.adm span{
float:none; display:inline-block; text-align:center; background:#ff7d03; color:#fff; padding:10px 77px;}*/

.adm span {
    color: #fff;
    background: #ff7d03;
    background-image: linear-gradient(#c3b507, #ff7d03);
    padding: 14px 15px;
    text-decoration: none;
    border-radius: 10px;
    font-size: 15px;
    float: none;
    min-width: 224px;
	margin-top:20px;
	margin-bottom:20px;
	display:inline-block;
    text-align: center;
	border:4px solid #003399;-webkit-box-shadow: #878787 0px 2px 2px ;-moz-box-shadow: #878787 0px 2px 2px ; box-shadow: #878787 0px 2px 2px ; -webkit-border-radius: 23px; -moz-border-radius: 23px;border-radius: 23px;font-size:13px;font-family:arial, helvetica, sans-serif; padding: 10px 20px 10px 20px; text-decoration:none; display:inline-block;text-shadow: 2px 2px 0 rgba(0,0,0,0.3);font-weight:bold; color: #FFFFFF;
 background-color: #d6ab05; background-image: -webkit-gradient(linear, left top, left bottom, from(#3093C7), to(#1C5A85));
 background-image: -webkit-linear-gradient(top, #0f54de, #003399);
 background-image: -moz-linear-gradient(top, #0f54de, #003399);
 background-image: -ms-linear-gradient(top, #0f54de, #003399);
 background-image: -o-linear-gradient(top, #0f54de, #003399);
 background-image: linear-gradient(to bottom, #0f54de, #003399);filter:progid:DXImageTransform.Microsoft.gradient(GradientType=0,startColorstr=#0f54de, endColorstr=#003399);
}
.adm span:hover{
	
	border:4px solid #003399;-webkit-box-shadow: #878787 0px 2px 2px ;-moz-box-shadow: #878787 0px 2px 2px ; box-shadow: #878787 0px 2px 2px ; -webkit-border-radius: 23px; -moz-border-radius: 23px;border-radius: 23px;font-size:13px;font-family:arial, helvetica, sans-serif; padding: 10px 20px 10px 20px; text-decoration:none; display:inline-block;text-shadow: 2px 2px 0 rgba(0,0,0,0.3);font-weight:bold; color: #FFFFFF;
 background-color: #d6ab05; background-image: -webkit-gradient(linear, left top, left bottom, from(#003399), to(#0f54de));
 background-image: -webkit-linear-gradient(top, #003399, #0f54de);
 background-image: -moz-linear-gradient(top, #003399, #0f54de);
 background-image: -ms-linear-gradient(top, #003399, #0f54de);
 background-image: -o-linear-gradient(top, #003399, #0f54de);
 background-image: line
 
	    background-color: #d6ab05;
	}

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
</style>
<a style="color:#fff; width:100%; float:none; display:inline-block;"  href="<?php echo WB_URL.'newapplication?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>"><img src="<?php echo WB_STYLE_URL; ?>assets/img/ad.jpg" alt=" " class="img-responsive"></a><a style="color:#fff; float:none; display:inline-block;" href="<?php echo WB_URL.'newapplication?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>"><span><?php echo $row_ac_app['title']; ?></span></a><br/><br/>
                                        
<p style="background:#a78609; padding-left:0px;">
<span2>Help Desk</span2>

<span1 style="background:#a78609;">loyolajsr@gmail.com, info@3scs.in</span1>
<span1 style="background:#a78609;">0657-2231795, +91 9065298889 (11am - 5pm)</span1>
</p>
                                          </div>
									
                                      
                                      
 <?php  } ?>
 
 </div>
                </div>
            </div>
        </div>
    </section>
 
<?php 
get_view_footer();
?>
