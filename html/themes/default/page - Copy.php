<?php
get_view_header();

$side_image = '';
if(!empty($page_images))
{
	$MyImages = explode("|", $page_images);

	while(list(,$vi) = each($MyImages))
	{
		$side_image .= "<img style=\"margin-bottom:10px\" width=\"300\" src=\"".WB_UPLOAD_PICS_URL."$vi\"/><br/>";
	}
}
?>

<section class="page-container cf">
        <div class="page-headers">
            <div class="container">
                 <h1><?php echo $page_heading; ?></h1>
            </div>
        </div>
        <div class="page-middle" style="min-height:280px;">
            <div class="container">
                <div class="middle">
                    <div class="col-md-12">
                           
                                  <?php 
								  if($pid == 8)
								  {
								  ?>
                            <div class="col-md-9">
                               <p><?php echo $page_content; ?></p>
                            </div>          
                            
                            <div class="col-md-3">
								  <form method=post action="<?php echo WB_URL.'users/email/' ?>" onsubmit="return validateForm();" name=je class="smart-green">
								
								<h1>Contact Form <span>Please fill all the texts in the fields.</span>
									</h1>
									<input type="hidden" name="action" value="send_mail" />
									<label>
										<span>Your Name :</span>
										<input id="name" type="text" name="name" placeholder="Your Full Name" />
									</label>
									
									<label>
										<span>Phone No. :</span>
										<input id="phone" type="text" name="phone" placeholder="Your Phone No." />
									</label>
									
									<label>
										<span>Email :</span>
										<input id="email" type="email" name="email" placeholder="Valid Email Address" />
									</label>
									
									 <label>
										<span>Message :</span>
										<textarea id="message" name="message" placeholder="Your Message to Us"></textarea>
									</label> 
									 
									 <label>
										<span>&nbsp;</span> 
										<input type="submit" class="button" value="Send" name="submit" /> 
									</label>    
								
								
									</form>
                                    </div>
								  <?php } else if($pid==32)  { ?>
                                  <div class="col-md-12">
									   <ul class="gallerypage">
										<?php getgallerycatg(); while($row = mysqli_fetch_array($getgallerycatg)) { ?>
                                        <li class="col-md-3" style="background: #f47c20; padding: 30px;border-right: 5px solid #f2f2f1; text-align:center; color:#fff;"><a style="color: #fff;" class="example-image-link" href="<?php echo WB_URL.'view_gallery?req='.$row['id']; ?>"><?php echo $row['name']; ?></a></li>
                                        <?php } ?>
                                       </ul>
                                  </div>      
								<?php  } else if($pid==26) { 
								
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
									  <?php
									  }
									  ?>
                                      
                                      
                                      
 <?php  } else if($pid==37) { 
								
get_active_application_link();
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
	border:4px solid #d6ab05;-webkit-box-shadow: #878787 0px 2px 2px ;-moz-box-shadow: #878787 0px 2px 2px ; box-shadow: #878787 0px 2px 2px ; -webkit-border-radius: 23px; -moz-border-radius: 23px;border-radius: 23px;font-size:13px;font-family:arial, helvetica, sans-serif; padding: 10px 20px 10px 20px; text-decoration:none; display:inline-block;text-shadow: 2px 2px 0 rgba(0,0,0,0.3);font-weight:bold; color: #FFFFFF;
 background-color: #d6ab05; background-image: -webkit-gradient(linear, left top, left bottom, from(#3093C7), to(#1C5A85));
 background-image: -webkit-linear-gradient(top, #fdcc10, #d6ab05);
 background-image: -moz-linear-gradient(top, #fdcc10, #d6ab05);
 background-image: -ms-linear-gradient(top, #fdcc10, #d6ab05);
 background-image: -o-linear-gradient(top, #fdcc10, #d6ab05);
 background-image: linear-gradient(to bottom, #fdcc10, #d6ab05);filter:progid:DXImageTransform.Microsoft.gradient(GradientType=0,startColorstr=#3093C7, endColorstr=#1C5A85);
}
.adm span:hover{
	
	border:4px solid #fdcc10;-webkit-box-shadow: #878787 0px 2px 2px ;-moz-box-shadow: #878787 0px 2px 2px ; box-shadow: #878787 0px 2px 2px ; -webkit-border-radius: 23px; -moz-border-radius: 23px;border-radius: 23px;font-size:13px;font-family:arial, helvetica, sans-serif; padding: 10px 20px 10px 20px; text-decoration:none; display:inline-block;text-shadow: 2px 2px 0 rgba(0,0,0,0.3);font-weight:bold; color: #FFFFFF;
 background-color: #d6ab05; background-image: -webkit-gradient(linear, left top, left bottom, from(#d6ab05), to(#fdcc10));
 background-image: -webkit-linear-gradient(top, #d6ab05, #fdcc10);
 background-image: -moz-linear-gradient(top, #d6ab05, #fdcc10);
 background-image: -ms-linear-gradient(top, #d6ab05, #fdcc10);
 background-image: -o-linear-gradient(top, #d6ab05, #fdcc10);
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
<a style="color:#fff; width:100%; float:none; display:inline-block;"  href="<?php echo WB_URL.'newapplication?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>"><img src="<?php echo WB_STYLE_URL; ?>assets/img/ad.jpg" alt=" " class="img-responsive"></a><a style="color:#fff; float:none; display:inline-block;" href="<?php echo WB_URL.'e_application?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>"><span><?php echo $row_ac_app['title']; ?></span></a><br/><br/>
                                        
<p style="background:#003399; padding-left:0px;">
<span2>Help Desk</span2>

<span1>loyolajsr@gmail.com, info@3scs.in</span1>
<span1>0657-2231795</span1>
</p>
                                          </div>
									  <?php
									  }
									  ?>          
                                
<?php  

//----------------------------end else
} else { ?>

<div class="col-md-12">
	<p><?php echo $page_content; ?></p>

	<?php if(!empty($page_imagespdf)) { ?>  
	<br/>
	
	<object data="<?php echo WB_UPLOAD_PICS_URL.''.$page_imagespdf; ?>" type="application/pdf" width="100%" height="580">
	  <p>Alternative text - include a link <a href="myfile.pdf">to the PDF!</a></p>
	</object>
	<?php } ?>  
	
	
</div>

<?php } ?>
                            
                    </div>
                </div>
            </div>
        </div>
    </section>

<!--end / container-->

<script>
function validateForm()
{
  var name =document.forms[0]["name"].value;
  var phone =document.forms[0]["phone"].value;
  var email =document.forms[0]["email"].value;
  
var x=document.forms[0]["email"].value;
var atpos=x.indexOf("@");
var dotpos=x.lastIndexOf(".");

  if (name == '')
  {
  alert("Please enter Name");
  return false;
  }
  else if (phone == '')
  {
  alert("Please enter Phone");
  return false;
  }
  else if (email == '')
  {
  alert("Please enter e-mail address");
  return false;
  }
  else if (atpos<1 || dotpos<atpos+2 || dotpos+2>=x.length)
  {
  alert("Please enter valid e-mail address");
  return false;
  }
}
</script>

<?php 
get_view_footer();
?>
