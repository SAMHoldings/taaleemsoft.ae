<?php
get_view_header();
?>

<style>
.adm{
float:none; display:inline-block; text-align:center; width:100%;}
.adm img{
float:none; display:inline-block; text-align:center; width:auto; max-width:100%; width:50%}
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
</style>


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
     $('#approved_appl_req_details').hide();
	$("#nstd").change(function() {
		
		  var finyear = $('#finyear').val();
		  var std = $('#nstd').val();

		 var divResult = $('#approved_appl_req_details'); 
         divResult.html('');
			var UrlToPass = 'action=get_approved_application_request_details_tra&finyear='+finyear+'&std='+std;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/findApplFunc/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
					 $('#approved_appl_req_details').show();
					
			}
			});
		
		
     });
});
</script>
<!--.............................................
..............Banner Area...............
.............................................-->

<div class="banner-container">
    <!--<img src="<?php echo WB_STYLE_URL; ?>assets/img/about_banner.jpg" alt=" " class="img-responsive">-->
</div>

<!--.............................................
..............About Area...............
.............................................-->




<div class="banner-container pgebanner"> <img src="/inc/images/wimages/1742094721159497058767d64181d2796.jpg" alt=" " class="img-responsive">
	<h1 class="banner-caption font-weight-bold display-4 display-md-5 mb-2  pt-5 pb-5 text-center"><?php echo $page_heading; ?></h1>
</div>
 <section class="page-container cf p-0 mt-7">
    <div class="left pattern-overlay-4 no-bg">
		<div class="container">
			<div class="row all-text-white">
				<div class="col-md-12 align-self-center">
				    <h2><span><?php echo $page_name; ?></span></h2>
				    <p><?php echo $page_content; ?></p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="contact-page" style="margin-top:40px;">
	    <div class="container">
        <?php 
          if($pid == 7)
          {
        ?>
            <div class="col-md-12">
    			<div class="row">
    				<div class="col-md-4 mb-5">
    					<div class="contact-box h-100 bg-overlay-dark-7 px-3 py-4" style="background:url(assets/images/bg/04.jpg) no-repeat; background-size: cover; background-position: center center; ">
    						<!-- Phone -->
    						<div class="contact-info all-text-white">
                                <p><i class="fa fa-map-marker"></i>Address : Loyola School, Baripada, Loyola Nagar, PO Sankhabhanga, Baripada - 757107 Orissa, India </p>
                    			<p><i class="fa fa-phone"></i>+91 7894057007, 7295914127</p>
                                <p><i class="fa fa-envelope"></i>loyolaschoolbaripada@gmail.com</p>
    						</div>
    						<div class="contact-info all-text-white">
                        	<h4>School Hours</h1>
                        	<p>Regular Time : 7:30 a.m - 1:45 p.m</p>
                            <p>Summer Time: 6:30 a.m - 11 a.m</p>
                            
                            <h4>Office Hours</h1>
                        	<p>Regular Session: 7:30 a.m - 2:00 p.m</p>
                            <p>Summer Session : 6:00 a.m - 12:00 p.m</p>
                            <p>Saturdays: 7:30 a.m - 12:00 p.m.</p>
                            
                            
                        </div>
    						
    					</div>
    				</div>
    				<!-- google map -->
    				<div class="col-md-3 mb-5">
    					<div class="h-100">
    						<div class="contact-map overflow-hidden">
    							<div class="map-wrapper"><iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d117732.59651464998!2d86.1596457761675!3d22.760049989014046!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f60811d61c3ddf%3A0x221f5d9c36b48abd!2sLoyola+College+of+Education!5e0!3m2!1sen!2sin!4v1487782462458" width="100%" height="450" frameborder="0" style="border:0" allowfullscreen=""></iframe>
    </div>
    						</div>
    					</div>
    				</div>
    				<!-- contact form -->
    				<div class="col-md-5">
    					<div class="h-100">
    						<h3 style="margin-top:0px;">Have a Question? Let's make something great together!</h3>
    						<p>Get in touch with us to see how we can help you with your question.</p>
    							<div class="row">
    								<form class="contact-form smart-green w-100"  method=post id="contact-form" onsubmit="return validateForm();" name="contactform" action="<?php echo WB_URL.'users/email/' ?>">
    
    								<div class="col-md-12">
    									<!-- name -->
    									<span class="form-group">
    										<input id="con-name" name="name" type="text" class="form-control" placeholder="Name">
    									</span>
    								</div>
    								<div class="col-md-12">
    									<!-- email -->
    									<span class="form-group">
    										<input id="con-email" name="email" type="email" class="form-control" placeholder="E-mail">
    									</span>
    								</div>
    								<div class="col-md-12">
    									<!-- Subject -->
    									<span class="form-group">
    										<input id="con-subject" name="subject" type="text" class="form-control" placeholder="Subject">
    
    									</span>
    								</div>
    								<div class="col-md-12">
    									<!-- Message -->
    									<span class="form-group">
    										<textarea id="con-message" name="message" cols="40" rows="6" class="form-control" placeholder="Message"></textarea>
    									</span>
    								</div>
    								<!-- submit button -->
    								<div class="col-md-4 text-center"><button class="btn btn-dark btn-block">Send Message</button></div>
    							</div>
    							<!-- End main form -->
    						</form>
    					</div>
    				</div>
    			</div>
    		</div>
    		</div>
    		<?php } ?>
    	
    		
    		<?php
    		 if($pid==3) {
                  
                                            
            if($_REQUEST['req'] == "se") { 
                
                get_active_application_link_allstd_finyear('2027');
                $rows_count = mysqli_num_rows($getactiveapplicationlink);
                while($row_ac_app = mysqli_fetch_array($getactiveapplicationlink))
                {
                    ?>
				<!-- left -->
				<div class="col-12 col-md-6 col-lg-5 d-md-flex">
					<div class="w-100 all-text-white">
						<div class="justify-content-center align-items-center">
							<!-- Login Baneer Start -->
							 <img src="<?php echo WB_STYLE_URL; ?>assets/img/kps_admission_form.jpg" class="img-responsive">
							<!-- Login Baneer End -->
						</div>
						
					</div>
				</div>
				<div class="col-md-2"></div>
				<!-- Right -->
				<div class="col-md-4 mx-auto my-5">
					<div class="row h-100">
						<div class="col-12 col-md-12 col-lg-12 text-left mx-auto d-flex align-items-center shadow">
							<div class="w-100">
								<h1 class="font-size-26 font-weight-700 green mb-4">NUR to 8 (2025-26)</h1>
								<!--<h1 class="font-size-26 font-weight-700 green mb-4">Nursery Admission (2024-25)</h1>-->
								<disv class="about">
                                 <p style="color:#1404fe; font-weight:600; padding-bottom:10px;"> From <?php echo date('d-M-Y h:i A', strtotime($row_ac_app['from_date_time'])); ?> to <?php echo date('d-M-Y h:i A', strtotime($row_ac_app['end_date_time'])); ?></p>  
                               
                          
								<div class="form mt-4 ">
								    <!--
									<div class="row no-gutters mt-5">
									   <div class="col-6 col-md-12 text-left"><a href="<?php echo WB_URL.'newapplication?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>" class="btn btn-primary mt-4">Apply Now !</a></div> 
									</div>
									-->
									<form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'users/manageApplication/' ?>">
                                
                                        <input type="hidden" name="finyear" value="<?php echo $row_ac_app['finyear']; ?>" />
                                        <input type="hidden" name="action" value="ApplyApplication">
                                        
                                        <?php
                                        get_application_link_std_active_list($row_ac_app['finyear']);
                                        ?>
									    <select name="std"  id="nstd" required class="col-md-6"style=" padding: 5px 15px;">
									        <option value="">--- Choose Class ---</option>
									        <?php
                                              while($row_sl = mysqli_fetch_array($getapplicationlinkstdlist)) {
                                            ?>
                                             <option value="<?php echo $row_sl['id'] ?>"><?php echo $row_sl['name'] ?></option>
                                             <?php  } ?>
									    </select>
									    
									    <button type="submit" name="submit" class="btn btn-primary col-md-4" style="padding: 5px;">Apply Now!</button>
									    
									    <p id="approved_appl_req_details"  style="background: #d1d41b; padding: 10px;">
									        
									</form>
									
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php
                   }  // end nur to 9
                   ?>
                   
                   
                <?php
                   //-----------XI FORM
                get_active_application_link_std_xi('29');
                $rows_count = mysqli_num_rows($getactiveapplicationlink);
                if($rows_count <= 0)
                {
                    ?>
                     
                         <!--<p style="text-align: center; font-size: 18px; color: #042e4a; font-family: cursive; padding-top:20px; padding-bottom:20px;">-->
                         <!--    <p class="mobile" style="padding: 0px 200px;text-align: center;font-size: 20px;color: blue;font-weight: 700;">Students who could not fill the Std. XI admission form in January 2021. The link will be activated on Saturday, 1st May 2021 at 10.00am. The link will be deactivated on Sunday, 2nd May 2021 at 6.00pm.</p>-->
                             
                         <!--    </p>-->
                             
                             <!--Admission Form Updation will be activate from 15th  April 2021 to 20th April 2021 till 8:00 p.m-->
                             <!--Admission Forms have to be filled online only from 23rd November 2020 12:00 AM to 27th November 2020 11:59 PM-->
                      
                    <?php
                }
                
                while($row_ac_app = mysqli_fetch_array($getactiveapplicationlink))
                    {
                    ?>
                       
        
                  
                   	
				<!-- left -->
				<div class="col-12 col-md-6 col-lg-5 d-md-flex">
					<div class="w-100 all-text-white">
						<div class="justify-content-center align-items-center">
							<!-- Login Baneer Start -->
							 <img src="<?php echo WB_STYLE_URL; ?>assets/img/kps_admission_form.jpg" class="img-responsive">
							<!-- Login Baneer End -->
						</div>
						
					</div>
				</div>
				<div class="col-md-2"></div>
				<!-- Right -->
				<div class="col-md-4 mx-auto my-5">
					<div class="row h-100">
						<div class="col-12 col-md-12 col-lg-12 text-left mx-auto d-flex align-items-center shadow">
							<div class="w-100">
								<h1 class="font-size-26 font-weight-700 green mb-4"><?php echo $row_ac_app['title']; ?></h1>
								<disv class="about">
                               <!--  <p style="color:#1404fe; font-weight:600; padding-bottom:10px;"> From <?php echo $row_ac_app['from_date_time']; ?> to <?php echo $row_ac_app['end_date_time']; ?></p> -->
                               <p style="color:#1404fe; font-weight:600; padding-bottom:10px;">  From <?php echo date('d-M-Y h:i A', strtotime($row_ac_app['from_date_time'])); ?> to <?php echo date('d-M-Y h:i A', strtotime($row_ac_app['end_date_time'])); ?></p>  
                               
								<div class="form mt-4 ">
									<div class="row no-gutters mt-5">
									  <div class="col-6 col-md-12 text-left"><a href="<?php echo WB_URL.'xiapplication?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>" class="btn btn-primary mt-4">Apply Now !</a></div> 
								     <!-- <div class="col-6 col-md-12 text-left"><a href="<?php echo WB_URL.'xiapplication?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>" class="btn btn-primary mt-4">Update Form !</a></div>-->
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php
                   } //--- end xi form
                   
            }
            else if($_REQUEST['req'] == "new")
            {
                //get_active_application_link_std('17');
                
                get_active_application_link_allstd();
               
                $rows_count = mysqli_num_rows($getactiveapplicationlink);
                if($rows_count <= 0)
                {
                    ?>
                     
                         <!--<p style="text-align: center; font-size: 18px; color: #042e4a; font-family: cursive; padding-top:20px; padding-bottom:20px;">-->
                         <!--    <p class="mobile" style="padding: 0px 200px;text-align: center;font-size: 20px;color: blue;font-weight: 700;">Students who could not fill the Std. XI admission form in January 2021. The link will be activated on Saturday, 1st May 2021 at 10.00am. The link will be deactivated on Sunday, 2nd May 2021 at 6.00pm.</p>-->
                             
                         <!--    </p>-->
                             
                             <!--Admission Form Updation will be activate from 15th  April 2021 to 20th April 2021 till 8:00 p.m-->
                             <!--Admission Forms have to be filled online only from 23rd November 2020 12:00 AM to 27th November 2020 11:59 PM-->
                      
                    <?php
                }
                
                
                
                while($row_ac_app = mysqli_fetch_array($getactiveapplicationlink))
                    {
                        
                      
                    ?>
                       
        
                  
                   	
				<!-- left -->
				<div class="col-12 col-md-6 col-lg-5 d-md-flex">
					<div class="w-100 all-text-white">
						<div class="justify-content-center align-items-center">
						 
							<!-- Login Baneer Start -->
							 <img src="<?php echo WB_STYLE_URL; ?>assets/img/kps_admission_form.jpg" class="img-responsive">
							<!-- Login Baneer End -->
						</div>
						
					</div>
				</div>
				<div class="col-md-2"></div>
				<!-- Right -->
				<div class="col-md-4 mx-auto my-5">
					<div class="row h-100">
						<div class="col-12 col-md-12 col-lg-12 text-left mx-auto d-flex align-items-center shadow">
							<div class="w-100">
								<h1 class="font-size-26 font-weight-700 green mb-4">Online Admission Form 2006-27</h1>
								<disv class="about">
                                 <p style="color:#1404fe; font-weight:600; padding-bottom:10px;"> From <?php echo date('d-M-Y h:i A', strtotime($row_ac_app['from_date_time'])); ?> to <?php echo date('d-M-Y h:i A', strtotime($row_ac_app['end_date_time'])); ?></p>  
                               
                                <!--<h4 style="font-family: 'Oswald', sans-serif; color:#00388e; padding-bottom:10px;">Help Desk</h4>-->
                                <!--<p><strong><i class="fa fa-envelope-o"></i> &nbsp; Email - </strong>kpskadma1996@gmail.com</p>-->
                                <!--<p><strong><i class="fa fa-phone"></i> &nbsp; Phone - </strong>+91 7280008955 (11am - 5pm)</p>-->
								<div class="form mt-4 ">
								    <!--
									<div class="row no-gutters mt-5">
									   <div class="col-6 col-md-12 text-left"><a href="<?php echo WB_URL.'newapplication?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>" class="btn btn-primary mt-4">Apply Now !</a></div> 
									</div>
									-->
									<form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'users/manageApplication/' ?>">
                                
                                        <input type="hidden" name="finyear" value="<?php echo $row_ac_app['finyear']; ?>" />
                                        <input type="hidden" name="action" value="ApplyApplication">
                                        
                                        <?php
                                        get_application_link_std_active_list($row_ac_app['finyear']);
                                        ?>
									    <select name="std" required class="col-md-6"style=" padding: 5px 15px;">
									        <option value="">--- Choose Class ---</option>
									        <?php
                                              while($row_sl = mysqli_fetch_array($getapplicationlinkstdlist)) {
                                            ?>
                                             <option value="<?php echo $row_sl['id'] ?>"><?php echo $row_sl['name'] ?></option>
                                             <?php  } ?>
									    </select>
									    
									    <button type="submit" name="submit" class="btn btn-primary col-md-4" style="padding: 5px;">Apply Now!</button>
									    
									</form>
									
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php
                   }
                  
                  }
            
                }
                ?>
		</div>
	</section>
    


<div class="page-wrapper chiller-theme p-5" style="background: #fff;">
  
  <!-- sidebar-wrapper  -->
  <main class="page-contents">
    <div class="container-fluid">
      <div class="ms-content-wrapper">
          <div class="row">
              <?php
             //$_REQUEST['req'] == "se" // oroginal
              
			?>	
			
			<?php
             
              if($pid==3333 && $_REQUEST['req'] == "tmp") { 
                //---TEACHER FORM
               ?>
        
                  
                   	
				<!-- left -->
				<div class="col-12 col-md-6 col-lg-5 d-md-flex">
					<div class="w-100 all-text-white">
						<div class="justify-content-center align-items-center">
							<!-- Login Baneer Start -->
							 <img src="<?php echo WB_STYLE_URL; ?>assets/img/kps_admission_form.jpg" class="img-responsive">
							<!-- Login Baneer End -->
						</div>
						
					</div>
				</div>
				<div class="col-md-2"></div>
				<!-- Right -->
				<div class="col-md-4 mx-auto my-5">
					<div class="row h-100">
						<div class="col-12 col-md-12 col-lg-12 text-left mx-auto d-flex align-items-center shadow">
							<div class="w-100">
							    <!--<h1 class="font-size-26 font-weight-700 green mb-4">Application Form for Employment</h1>-->
								<h1 class="font-size-26 font-weight-700 green mb-4">Teacher Profile (Existing Teacher)<?php echo $row_ac_app['title']; ?> <!--NUR to 8 (2021-22)--></h1>
								<disv class="about">
                                
                                <h4 style="font-family: 'Oswald', sans-serif; color:#00388e; padding-bottom:10px;">Help Desk</h4>
                                <p><strong><i class="fa fa-envelope-o"></i> &nbsp; Email - </strong>kpskadma1996@gmail.com</p>
                                <p><strong><i class="fa fa-phone"></i> &nbsp; Phone - </strong>+91 7280008955 (11am - 5pm)</p>
								<div class="form mt-4 ">
								    <!--
									<div class="row no-gutters mt-5">
									   <div class="col-6 col-md-12 text-left"><a href="<?php echo WB_URL.'newapplication?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>" class="btn btn-primary mt-4">Apply Now !</a></div> 
									</div>
									-->
									<form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'users/manageTApplication/' ?>">
                                
                                        <input type="hidden" name="finyear" value="<?php echo $row_ac_app['finyear']; ?>" />
                                        <input type="hidden" name="action" value="ApplyApplication">
                                        
                                        
									    
									    <button type="submit" name="submit" class="btn btn-primary col-md-4" style="padding: 5px;">Apply Now!</button>
									    
									</form>
									
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php
                  
                  
                 
            
                }
			?>	
			
			<?php
                
                if($pid==2 && $_REQUEST['req'] == "se_xi") { 
                //---XI FORM
                                            
                 if($_REQUEST['req'] == "se_xi") { 
                //-----------XI FORM
                get_active_application_link_std_xi('29');
                $rows_count = mysqli_num_rows($getactiveapplicationlink);
                if($rows_count <= 0)
                {
                    ?>
                     
                         <!--<p style="text-align: center; font-size: 18px; color: #042e4a; font-family: cursive; padding-top:20px; padding-bottom:20px;">-->
                         <!--    <p class="mobile" style="padding: 0px 200px;text-align: center;font-size: 20px;color: blue;font-weight: 700;">Students who could not fill the Std. XI admission form in January 2021. The link will be activated on Saturday, 1st May 2021 at 10.00am. The link will be deactivated on Sunday, 2nd May 2021 at 6.00pm.</p>-->
                             
                         <!--    </p>-->
                             
                             <!--Admission Form Updation will be activate from 15th  April 2021 to 20th April 2021 till 8:00 p.m-->
                             <!--Admission Forms have to be filled online only from 23rd November 2020 12:00 AM to 27th November 2020 11:59 PM-->
                      
                    <?php
                }
                
                while($row_ac_app = mysqli_fetch_array($getactiveapplicationlink))
                    {
                    ?>
                       
        
                  
                   	
				<!-- left -->
				<div class="col-12 col-md-6 col-lg-5 d-md-flex">
					<div class="w-100 all-text-white">
						<div class="justify-content-center align-items-center">
							<!-- Login Baneer Start -->
							 <img src="<?php echo WB_STYLE_URL; ?>assets/img/kps_admission_form.jpg" class="img-responsive">
							<!-- Login Baneer End -->
						</div>
						
					</div>
				</div>
				<div class="col-md-2"></div>
				<!-- Right -->
				<div class="col-md-4 mx-auto my-5">
					<div class="row h-100">
						<div class="col-12 col-md-12 col-lg-12 text-left mx-auto d-flex align-items-center shadow">
							<div class="w-100">
								<h1 class="font-size-26 font-weight-700 green mb-4"><?php echo $row_ac_app['title']; ?></h1>
								<div class="about">
								    <!--<p style="color:#1404fe; font-weight:600; padding-bottom:10px;">-->
								    <!--    FORMS ENTITLED FOR ONLY ICSE STUDENTS.-->
								    <!--    <br/>-->
								    <!--    CBSE & OTHER BOARDS MAY APPLY AFTER THE RESULTS WITH A NOC FROM ICSE.-->
								    <!--</p>-->
								    
                               <!--  <p style="color:#1404fe; font-weight:600; padding-bottom:10px;"> From <?php echo $row_ac_app['from_date_time']; ?> to <?php echo $row_ac_app['end_date_time']; ?></p> -->
                               <p style="color:#1404fe; font-weight:600; padding-bottom:10px;">  From <?php echo date('d-M-Y h:i A', strtotime($row_ac_app['from_date_time'])); ?> to <?php echo date('d-M-Y h:i A', strtotime($row_ac_app['end_date_time'])); ?></p>  
                                <h4 style="font-family: 'Oswald', sans-serif; color:#00388e; padding-bottom:10px;">Help Desk</h4>
                                <p><strong><i class="fa fa-envelope-o"></i> &nbsp; Email - </strong>kpskadma1996@gmail.com</p>
                                <p><strong><i class="fa fa-phone"></i> &nbsp; Phone - </strong>+91 7280008955 (11am - 5pm)</p>
								<div class="form mt-4 ">
									<div class="row no-gutters mt-5">
									  <!--<div class="col-6 col-md-12 text-left"><a href="<?php echo WB_URL.'xiapplication?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>" class="btn btn-primary mt-4">Apply Now !</a></div> -->
								      <div class="col-6 col-md-12 text-left"><a href="<?php echo WB_URL.'xiapplication?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>" class="btn btn-primary mt-4">Update Form !</a></div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php
                   }
                  
                 }
            
                }
			?>	
			
			
		
				
			<?php
             
              if($pid==2 && $_REQUEST['req'] == "se_new") { 
                //---LKG TO 9 FORM
                                            
                 if($_REQUEST['req'] == "se_new") { 
                    
                get_active_application_link_std('17');
                $rows_count = mysqli_num_rows($getactiveapplicationlink);
                if($rows_count <= 0)
                {
                    ?>
                     
                         <!--<p style="text-align: center; font-size: 18px; color: #042e4a; font-family: cursive; padding-top:20px; padding-bottom:20px;">-->
                         <!--    <p class="mobile" style="padding: 0px 200px;text-align: center;font-size: 20px;color: blue;font-weight: 700;">Students who could not fill the Std. XI admission form in January 2021. The link will be activated on Saturday, 1st May 2021 at 10.00am. The link will be deactivated on Sunday, 2nd May 2021 at 6.00pm.</p>-->
                             
                         <!--    </p>-->
                             
                             <!--Admission Form Updation will be activate from 15th  April 2021 to 20th April 2021 till 8:00 p.m-->
                             <!--Admission Forms have to be filled online only from 23rd November 2020 12:00 AM to 27th November 2020 11:59 PM-->
                      
                    <?php
                }
                
                while($row_ac_app = mysqli_fetch_array($getactiveapplicationlink))
                    {
                    ?>
                       
        
                  
                   	
				<!-- left -->
				<div class="col-12 col-md-6 col-lg-5 d-md-flex">
					<div class="w-100 all-text-white">
						<div class="justify-content-center align-items-center">
							<!-- Login Baneer Start -->
							 <img src="<?php echo WB_STYLE_URL; ?>assets/img/kps_admission_form.jpg" class="img-responsive">
							<!-- Login Baneer End -->
						</div>
						
					</div>
				</div>
				<div class="col-md-2"></div>
				<!-- Right -->
				<div class="col-md-4 mx-auto my-5">
					<div class="row h-100">
						<div class="col-12 col-md-12 col-lg-12 text-left mx-auto d-flex align-items-center shadow">
							<div class="w-100">
								<h1 class="font-size-26 font-weight-700 green mb-4"><?php echo $row_ac_app['title']; ?> <!--NUR to 8 (2021-22)--></h1>
								<disv class="about">
                                 <p style="color:#1404fe; font-weight:600; padding-bottom:10px;"> From <?php echo date('d-m-Y h:i A', strtotime($row_ac_app['from_date_time'])); ?> to <?php echo date('d-m-Y h:i A', strtotime($row_ac_app['end_date_time'])); ?></p>  
                               
                                <h4 style="font-family: 'Oswald', sans-serif; color:#00388e; padding-bottom:10px;">Help Desk</h4>
                                <p><strong><i class="fa fa-envelope-o"></i> &nbsp; Email - </strong>kpskadma1996@gmail.com</p>
                                <p><strong><i class="fa fa-phone"></i> &nbsp; Phone - </strong>+91 7280008955 (11am - 5pm)</p>
								<div class="form mt-4 ">
								    <!--
									<div class="row no-gutters mt-5">
									   <div class="col-6 col-md-12 text-left"><a href="<?php echo WB_URL.'newapplication?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>" class="btn btn-primary mt-4">Apply Now !</a></div> 
									</div>
									-->
									<form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'users/manageApplication/' ?>">
                                
                                        <input type="hidden" name="finyear" value="<?php echo $row_ac_app['finyear']; ?>" />
                                        <input type="hidden" name="action" value="ApplyApplication">
                                        
                                        <?php
                                        get_application_link_std_active_list($row_ac_app['finyear']);
                                        ?>
									    <select name="std" required class="col-md-6"style=" padding: 5px 15px;">
									        <option value="">--- Choose Class ---</option>
									        <?php
                                              while($row_sl = mysqli_fetch_array($getapplicationlinkstdlist)) {
                                            ?>
                                             <option value="<?php echo $row_sl['id'] ?>"><?php echo $row_sl['name'] ?></option>
                                             <?php  } ?>
									    </select>
									    
									    <button type="submit" name="submit" class="btn btn-primary col-md-4" style="padding: 5px;">Apply Now!</button>
									    
									</form>
									
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php
                   }
                  
                 }
            
                }
			?>	
				
			</div>
    </div>
    </div>
  </main>
  <!-- page-content" -->
</div>

<div class="about-area-page">
    <div class="container">
        <div class="col-md-12">
        	<div class="about-page">
                    <div class="menus">
                    
                        <div class="col-md-12">
                            <div id="pg">
                              <div id="pg0" class="pg"> 
                                           <div class="adm">
											 <?php                               
                                             if($pid==8 && $_REQUEST['req'] == "tmp11") { 
                                                get_active_application_link_std('17');
                                                $rows_count = mysqli_num_rows($getactiveapplicationlink);
                                                if($rows_count <= 0)
                                                {
                                                    ?>
                                                    <p style="text-align: center; font-size: 18px; color: #042e4a; font-family: cursive;"><!--Admission Forms have to be filled online only from 26th November 2018 12:00 AM to 30th November 2018 11:59 PM--></p>
                                                    <?php
                                                }
                                                
                                                while($row_ac_app = mysqli_fetch_array($getactiveapplicationlink))
                                                {
                                                ?>
                                                   
                                                  <div style="width:50%; float:left">  
                                                    <a style="color:#fff; width:100%; float:none; display:inline-block;"  href="<?php echo WB_URL.'newapplication?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>"><img src="<?php echo WB_STYLE_URL; ?>assets/img/lkg-form.jpg" alt=" " class="img-responsive"></a><a style="color:#fff; float:none; display:inline-block;" href="<?php echo WB_URL.'newapplication?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>"><span><?php echo $row_ac_app['title']; ?></span></a><br/>
                                                  </div>                                      
                                                 
                                    
                                              <?php
                                               }
                                              ?>				
                                              
                                             
                                              
                                              <?php
											  if($rows_count > 0) {
												  ?>
                                                    <p style="background:#a78609; padding-left:0px;">
                                                    <span2>Help Desk</span2>
                                                    
                                                    <span1 style="background:#a78609;">info@3scs.in</span1>
                                                    <span1 style="background:#a78609;">0657-2231795, +91 9065298889 (11am - 5pm)</span1>
                                                    </p>
                                                  <?php
											  }
											  ?>
                                           <?php   
											 } else if($pid==9) { 
											//echo date('Y-m-d H:i:s');							
											get_active_application_link_std('29');
											$rows_count = mysqli_num_rows($getactiveapplicationlink);
											while($row_ac_app = mysqli_fetch_array($getactiveapplicationlink))
											{
											?>
											<div class="adm">
											<a style="color:#fff; width:100%; float:none; display:inline-block;"  href="<?php echo WB_URL.'e_application?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>"><img style="max-width: 25%; width: 25%;" src="<?php echo WB_STYLE_URL; ?>assets/img/ad.jpg" alt=" " class="img-responsive"></a><a style="color:#fff; float:none; display:inline-block;" href="<?php echo WB_URL.'e_application?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>"><span><?php echo $row_ac_app['title']; ?></span></a><br/><br/>
											
											<p style="background:#003399; padding-left:0px;">
											<span2>Help Desk</span2>
											<span1>loyolajsr@gmail.com, info@3scs.in</span1>
											</p>
																					  </div>
											  <?php
                                              }
                                              ?>   
                                        
                                        <?php   
											 } else if($pid==2111) { 
											//echo date('Y-m-d H:i:s');							
											get_active_application_link_std('29');
											$rows_count = mysqli_num_rows($getactiveapplicationlink);
											while($row_ac_app = mysqli_fetch_array($getactiveapplicationlink))
											{
											?>
											<div class="adm">
											<a style="color:#fff; width:100%; float:none; display:inline-block;"  href="<?php echo WB_URL.'xiapplication?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>"><img style="max-width: 25%; width: 25%;" src="<?php echo WB_STYLE_URL; ?>assets/img/ad.jpg" alt=" " class="img-responsive"></a><a style="color:#fff; float:none; display:inline-block;" href="<?php echo WB_URL.'xiapplication?token='.$_SESSION['userTokens'].'&q=application&applnk='.$row_ac_app['id'] ?>"><span><?php echo $row_ac_app['title']; ?></span></a><br/><br/>
											
											<p style="background:#003399; padding-left:0px;">
											<span2>Help Desk</span2>
											<span1><!--loyolajsr@gmail.com, -->info@3scs.in</span1>
											</p>
																					  </div>
											  <?php
                                              }
                                              ?>   	
																			
											<?php  
											
											//----------------------------end else
											} 
											?>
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
<?php 
get_view_footer();
?>