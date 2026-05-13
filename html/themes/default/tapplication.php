<?php
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='application' && $action_type !=='step1' && $action_type !=='step2' && $action_type !=='step3'  && $action_type !=='step4' && $action_type !=='step5' && $action_type !=='step6'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

if($action_type == 'step2')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header ('location:'.WB_URL.'index'.'');
		header('location:'.WB_URL.'tapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
}
if($action_type == 'step3')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'tapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_name']) || empty($_SESSION['a_name']))
	{
		$_SESSION['err'] = "Please fill candidate details.";
		header('location:'.WB_URL.'tapplication?token='.$reqtoken.'&q=
        &applnk='.$applink_id);
		exit();	
	}
}
if($action_type == 'step4')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'tapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_name']) || empty($_SESSION['a_name']))
	{
		$_SESSION['err'] = "Please fill candidate details.";
		header('location:'.WB_URL.'tapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
// 	if(!isset($_SESSION['a_father_name']) || empty($_SESSION['a_father_name']))
// 	{
// 		$_SESSION['err'] = "Please fill parent details.";
// 		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step3&applnk='.$applink_id);
// 		exit();	
// 	}
}
if($action_type == 'step5')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'tapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_name']) || empty($_SESSION['a_name']))
	{
		$_SESSION['err'] = "Please fill candidate details.";
		header('location:'.WB_URL.'tapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_total_exp']) || empty($_SESSION['a_total_exp']))
	{
		$_SESSION['err'] = "Please fill Educational Qualification details.";
		header('location:'.WB_URL.'tapplication?token='.$reqtoken.'&q=step3&applnk='.$applink_id);
		exit();	
	}
}


get_view_header();
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>

$(document).ready(function() {
	$("#std").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#div_section'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
     });
	 
});
</script>


<style>
body{
  background:#ffffff;
}
/* Form Module */
.form-module {
  position: relative;
  background: #ffffff;
  max-width: 420px;
  float:none;
  display:inline-block;
  width: 100%;
  border-top: 5px solid #003399;
  -webkit-box-shadow: 0 1px 6px 0 rgba(0, 0, 0, 0.12), 0 1px 6px 0 rgba(0, 0, 0, 0.12);
    box-shadow: 0 1px 6px 0 rgba(0, 0, 0, 0.12), 0 1px 6px 0 rgba(0, 0, 0, 0.12);
  margin: 0 auto;
}
.form-module .form {
  padding: 40px 40px 10px 40px;
  float:left;
  width:100%;
  text-align:left;
}
.form-module .form:nth-child(2) {
  display: block;
}
.form-module h2 {
  margin: 0 0 20px;
  color: #003399;
  font-size: 18px;
  font-weight: 400;
  line-height: 1;
}
h5 {
    color: #179f0e;
    font-size: 26px !important;
    font-family: Verdana, Geneva, sans-serif;
    text-align: center;
	background: url(../assets/img/line.jpg) no-repeat bottom center;
    font-weight: 600;
	margin-bottom:30px;
    text-shadow: 0px 3px 0px #ccc;
}
.over{
    overflow-x:scroll;
}
.form-module input {
  outline: none;
  display: block;
  width: 85%;
  border: 1px solid #d9d9d9;
  margin: -1px 0 20px 0px;
  float:left;
  padding: 7px 15px;
  border-radius: 0px 3px 3px 0px;
  box-sizing: border-box;
  font-wieght: 400;
  -webkit-transition: 0.3s ease;
  transition: 0.3s ease;
}
.form-module select{
  width:100%;
  border: 1px solid #d9d9d9 !important;
  padding: 8px 5px !important;
  box-sizing: border-box;
  font-wieght: 400;
  -webkit-transition: 0.3s ease;
  transition: 0.3s ease;
}
.form-module input:focus {
  border: 1px solid #33b5e5;
  color: #333333;
}
.form-module .submit{
  cursor: pointer !important;
  background: #003399 !important;
  width: 100% !important;
  border: 0;
  font: 13.3333px Arial !important;
  text-transform:none !important;
  padding: 10px 15px !important;
  color: #ffffff !important;
  -webkit-transition: 0.3s ease !important;
  transition: 0.3s ease !important;
}
.form-module button:hover {
  background: #178ab4 !important;
}
.form-module .cta {
  background: #f2f2f2;
  width: 100%;
  padding: 15px 40px;
  box-sizing: border-box;
  color: #666666;
  font-size: 12px;
  text-align: center;
  float:left;
  -webkit-transition: 0.3s ease !important;
  transition: 0.3s ease !important;
}
.form-module .cta:hover {
  background: #178ab4 ;
  -webkit-transition: 0.3s ease !important;
  transition: 0.3s ease !important;
}

.form-module .cta:hover a{
  color:#fff;
}
.form-module .cta a {
  color: #333333;
  text-decoration: none;
}

.form-module span {
  background-color: #e9e9e9;
  border-radius: 3px 0px 0px 3px;
  border-right: 3px solid #d5d5d5;
  color: #003399;;
  display: block;
  float: left;
  line-height: 40px;
  text-align: center;
  width: 15%;
  height: 40.5px;
}
@media (max-width: 600px) {
.preview td {
    border: 1px solid #c1dad7;
    width: 100% !important;
    float: left;
}
}
@media (max-width: 992px) {


.page-container {
    background: #fff;
	padding:20px;
    text-align: left;
}
table{
	width:100%;
	}
.controls-row select {
    background-color: #fff;
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 10px 6px;
    font-size: 14px;
    line-height: 20px;
    color: #555;
    margin-bottom: 10px;
    
}
.controls-row input {
    background-color: #fff;
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 10px 6px;
    font-size: 14px;
    line-height: 20px;
    color: #555;
}
.btn {
    display: inline-block;
    padding: 10px 12px !important;
	width:95% !important;
    margin-bottom: 0;
    font-size: 14px;
    font-weight: normal;
    line-height: 1.42857143;
    text-align: center;
    white-space: nowrap;
    vertical-align: middle;
    -ms-touch-action: manipulation;
    touch-action: manipulation;
    cursor: pointer;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
    background-image: none;
    border: 1px solid transparent;
    border-radius: 4px;
}
.controls-row input[type="submit"] {
    width: 100% !important;
    margin-bottom: 20px !important;
    margin-top: 20px !important;
    float: left;
    margin-right: 0px !important;
    margin-left: 0px !important;
    max-width: 100% !important;
}
.btn {
    width: 100% !important;
    margin-bottom: 20px !important;
    margin-top: 0px !important;
    float: left;
    margin-right: 0px !important;
    margin-left: 0px !important;
    max-width: 100% !important;
}
.ms-panel-header h5 span1{
    color: blue;
    float:none !important;
    width: 100%;
    display: inline-block;
    margin-top: 10px;
}
}
</style>

<style>
.bs-wizard
{
	float:left;
	width:100%;
	margin-top: 0px;
}

.col-xs-3
{
	width:15%;
}

.col-md-3 {
    float: left;
}

.col-md-4 {
    float: left;
}

.col-md-2 {
    float: left;
}

.page-middle
{
	margin-top:15px;
	margin-bottom:25px;
}

h5
{
	color: #ff7d03;
    font-size: 15px;
    font-family: Verdana, Geneva, sans-serif;
    text-align: center;
}

input[placeholder], [placeholder], *[placeholder] {
    color: #000 !important;
}

.controls-row
{
    font-family:calibri;
}

.controls-row input {
    border: 1px solid #69adda;
    padding-left:5px;
}

.controls-row select {
    border: 1px solid #69adda;
    padding:5px;
}

.controls-row textarea {
    border: 1px solid #69adda;
}

.required
{
	color:#F00;
}

.borderbox
{
    display: block;
    padding: 30px 15px 1px;
    margin-top: 10px;
    background: #007eff0a;
    -webkit-box-align: center!important;
    -ms-flex-align: center!important;
    align-items: center!important;
    justify-content: center;
    vertical-align: middle;
    box-shadow: 0 1px 6px 1px rgb(69 65 78 / 18%);
}
@media (max-width: 991px) {

	.form-module{max-width:100% !important;}
	h5 {color: #ff7d03;font-size: 22px;font-family: Verdana, Geneva, sans-serif;text-align: center;font-weight: 600;text-shadow: 0px 3px 0px #ccc;}
.form-module input {margin: -1px 0 20px 0px;}
	}

.nav-switcher{
	float: none;
	display: inline-block;
	text-align: center;
	width: 100%;
	position: relative;
	margin: 0;
	padding: 0;
}
/*.nav-switcher:before{*/
/*	content: "";*/
/*	width:100%;*/
/*	height:3px;*/
/*	background: #000;*/
/*	position: absolute;*/
/*	top: 28%;*/
/*	left: 0;*/
/*	z-index: 1;*/
/*	left: 0;*/
/*}*/
.active-green{
	position: relative;
}
.active-green:before {
    content: "";
    width: 100%;
    height: 3px;
    background: #06a600 !important;
    position: absolute;
    top: 28%;
    left: 0;
    z-index: 1;
    left: 0;
}
.actives:before {
    content: "";
    width: 100%;
    height: 3px;
    background: #0089a6 !important;
    position: absolute;
    top: 28%;
    left: 0;
    z-index: 1;
    left: 0;
}
.nav-switcher li {
    list-style-type: none;
    float: none;
    position: relative;
    z-index: 9;
    width: 15.37%;
    display: inline-block;
    text-align: center;
}
.nav-switcher li:before {
    content: "";
    width: 110%;
    height: 3px;
    background: #ff0000;
    position: absolute;
    top: 28%;
    left: 0;
    z-index: 1;
    left: 0;
}
.nav-switcher li a{
	color: #333;
	float: none;
	display: inline-block;
	text-align: center;
	font-size: 12px;
}
.tex {
    float: left;
    width: 100%;
}



.active-green .num{
	background: #06a600;
	color: #fff;
}
.actives .num{
	background: #0089a6;
	color: #fff;
}
.actives .tex{
	color: #0089a6 ;
}
.num{
    width: 26px;
    height: 26px;
    background-color: #fff;
    border: 2px solid #bbb;
    font-size: 12px;
    font-weight: bold;
    transition: all 0.1s ease-in-out;
    padding: 2px;
	float: none;
	display: inline-block;
    margin: 0 auto;
    text-align: center;
    border-radius: 50%;
    cursor: pointer;
	z-index: 99999;
    position: relative;
}

.page-middle {
    margin-top: 15px;
    margin-bottom: 25px;
    float: none;
    display: inline-block;
    width: 100%;
}
.ms-panel {
    background: #fff;
    padding:15px 20px;
    -webkit-box-shadow: 0 1px 6px 1px rgb(69 65 78 / 10%);
    -moz-box-shadow: 0 1px 6px 1px rgba(69,65,78,0.1);
    box-shadow: 0 1px 6px 1px rgb(69 65 78 / 10%);
    margin-bottom: 30px;
}
@media (min-width: 0px) and (max-width: 999px)
{
    .nav-switcher li:before {
    top: 47%;
}
.tex {
    display: none;
}
.m-none{
    display:none;
}
}
.help-inline{
    font-size:12px;
    color:#f00;
    float:left;
    width:100%;
}
.form-panel{
    width:100%;
}
.ms-panel-header {
    position: relative;
    padding: 1rem 0;
    border-bottom: 1px solid rgba(0,0,0,0.1);
    margin-bottom:15px;
}
.ms-panel-header h5 {
    margin-bottom: 0;
    text-transform: none;
    font-weight: 700;
    color: #00bcd4;
    font-size: 14px !important;
    text-align: left !important;
    text-shadow: none !important;
}
.span6{
    width:100%;
}
.controls img{
    margin-bottom:15px;
}
.preview td {
    border: 1px solid #c1dad7;
}
</style>

<section class="page-container cf">
       
        <div class="container">
        <h5><?php echo $link_title; ?></h5>
        </div>
        
        <?php if($action_type == 'application') { ?>
        
      <div class="container">
         <div class="middle">
            <div class="col-md-12">
                   <div class="row">
          
                     <div class="col-md-6">
               
                                <div class="plogin">
                                <div class="module form-module">
                                <div class="form">
                                <h2>New Registration</h2>
                                <?php /*?><h5><?php echo $link_title; ?></h5><?php */?>
                                <form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'tapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id; ?>">
                                
                                <div class="row">
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step1 : Terms and Conditions</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step2 : Personal Details</div></p>
                                
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step3 : Details of Experience</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step4 : Other Details</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step5 : Pay Application Fee</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step6 : Print Application Form</div></p>
                                <p><div class="col-md-12">
                                
                                <input type="submit" value="Apply Now" class="submit">
                                
                                </div></p>
                                </div>
                                </form>
                                </div>
                                
                                </div>
                                </div>
						</div>
                        
                        <div class="col-md-6" style="display:none">
               
                          
                                <div class="plogin">
                                <div class="module form-module">
                                <div class="form">
                                <h2>Already Applied</h2>
                                <form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'users/manageApplication/' ?>" onsubmit="return validateForm();">
                                <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                                <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                                
                                <input type="hidden" name="action" value="Applicationlogin">
                                <div class="row">
                                <p><div class="col-md-12"><span><i class="fa fa-user"></i></span><input required type="text" name="AppNo" placeholder="Form No."></div></p>
                                <p><div class="col-md-12"><span><i class="fa fa-lock"></i></span><input required type="text" name="MobileNo" placeholder="Mobile No."></div></p>
                                
                                <p><div class="col-md-12">
                                
                                <input type="submit" value="LOGIN" class="submit">
                                
                                </div></p>
                                </div>
                                </form>
                                </div>
                                
                                </div>
                                </div>
						</div>
                        
                        
                    </div>
                </div>
            </div>
        </div>
         <?php } ?>
        
        <?php if($action_type == 'step1') { ?>
        
        <div class="page-middle" >
            
            <div class="shadows">
		    
		    <div class="container">
        
            <div class="middle" style="border-bottom:0;">
                
                <ul class="nav-switcher">
                  <li class="actives"><a href="#"><span class="num">01</span> <span class="tex">Terms and Conditions</span></a></li>
                  <li class=""><a href="#"><span class="num">02</span> <span class="tex">Personal Details</span></a></li>
                  <li class=""><a href="#"><span class="num">03</span> <span class="tex">Details of Experience</span></a></li>
                  <li class=""><a href="#"><span class="num">04</span> <span class="tex">Other Details</span></a></li>
                  <li class=""><a href="#"><span class="num">05</span> <span class="tex">Preview</span></a></li>
                  <li class=""><a href="#"><span class="num">06</span> <span class="tex">Payment</span></a></li>
                  
               </ul>
                
            </div>
            </div>    
    	</div>
    </div>
            
            <div class="page-middle">
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                    <div class="row">
                    <div class="col-md-6">
               
                            <?php
							   get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							   get_std_details($link_std_id);
							?>
                          
                          <div class="form-panel ms-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageTApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Application_Terms">
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                             
                              <div class="controls-row" style=" font-size:14px; color:#333; line-height:1.8;">
                              
<b>INFORMATION REGARDING APPLICATION FORM FOR EMPLOYMENT </b><br/>

<!--The last date for filling up the online form is 27th November 2020. -->
NOTES FOR THE CANDIDATE
<br/>

1. Cost of this Application form is Rs. 25/ Please insist for official receipt of the payment made.<br/><br/>
2. The candidate should fill this application form in English, in her/his own handwriting. For Clarity in
expression, use Capital letters to fillin the details, as appropriate<br/><br/>
3. This application should be accompanied by a copy of recent passport size photograph and copies of
the certificates. Please attach a copy of last salary slip.<br/><br/>
4. Submission of the application does not, in any way, guarantee a job or any interview call for the
vacancies available<br/><br/>
5. As per eligibility and availability of positions, candidate will be contacted by the School management.
Candidates are discouraged from applying pressure tactics or canvassing, which will result in rejection
of the application



<br/>
<b>Wishing you all the best,<br/><br/>
<img src="<?php echo WB_STYLE_URL.'images/'; ?>princi_sign.png" style="width: 15%; margin-left: 0px;">
 <br/><br/>
Principal</b>
                              </div>
                              
                              <div class="controls-row" style="background: #fff; padding: 10px;">
                              
                              <p style="font-family:arial; color:#d20808; font-size: 14px;">
                             <span style="float:left; height:150px; width:25px;">  <input type="checkbox" name="accept_terms" required /> </span>I confirm that i have read and understood the above information.
                              <br />
                              
                           
                             I shall not be able to make changes to the details provided once my application form has been submitted.
                              </p>
                              
                              </div>
                              
                              <div class="controls-row">
                                  <div class="form-actions" style="margin-left:0px;">
                                    <input type="submit" value="Accept" class="btn btn-blue" name="acceptval" style="width: 152px;margin-right:25px;background: green;color: #fff;">
                                    <!--<input type="submit" value="Cancel" class="btn btn-red" name="cancelval" style="margin-left:10px;">-->
                                  </div>
                              </div> 
                            </form>
                         
                </div>
              
         
          
						</div>
						
					<div class="col-md-6">
						 <img src="<?php echo WB_STYLE_URL; ?>assets/img/adms.png" class="img-responsive m-none">
					</div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
         <?php } ?>
        
        <?php if($action_type == 'step2') { 
		
		
		 get_application_link_details($applink_id);
		 
		 
		 get_fin_year_details($link_finyear);
		?>
        
        <div class="page-middle">
            
            <div class="container">
		
        
            <div class="middle" style="border-bottom:0;">
                
                <ul class="nav-switcher">
        
                  <li class="active-green"><a href="#"><span class="num">01</span> <span class="tex">Terms and Conditions</span></a></li>
                  <li class="actives"><a href="#"><span class="num">02</span> <span class="tex">Personal Details</span></a></li>
                  <li class=""><a href="#"><span class="num">03</span> <span class="tex">Details of Experience</span></a></li>
                  <li class=""><a href="#"><span class="num">04</span> <span class="tex">Other Details</span></a></li>
                  <li class=""><a href="#"><span class="num">05</span> <span class="tex">Preview</span></a></li>
                  <li class=""><a href="#"><span class="num">06</span> <span class="tex">Payment</span></a></li>
                  
               </ul>
                
                
      
            </div>

	</div>
</div>

<script type="text/javascript">
function validateform() {
  
  
  
}
</script>

<div class="page-middle">
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                        <div class="row">
          
               <div class="col-md-6">
               
                          <div class="form-panel ms-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageTApplication/' ?>" name="basic_form" onsubmit="return validateform();">
                            <input type="hidden" name="action" value="Add_Candidate_Details">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                           
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Post Applied for <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                           
                                        <input type="text" class="span6 m-wrap nospace" name="applied_for" placeholder="" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_applied_for'])) { echo $_SESSION['a_applied_for']; } ?>" required>
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Subject <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                           
                                        <input type="text" class="span6 m-wrap nospace" name="subject" placeholder="" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_subject'])) { echo $_SESSION['a_subject']; } ?>" required>
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Class <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                           
                                        <select name="f_std" id="f_std" style="width:140px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std_12();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>" <?php if(isset($_SESSION['a_f_std'])) { if($_SESSION['a_f_std'] == $row_std['id']) { echo 'selected="selected"'; }  } ?>><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select><br/>
                                        &nbsp; to &nbsp;
                                        <select name="t_std" id="t_std" style="width:140px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std_12();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>" <?php if(isset($_SESSION['a_t_std'])) { if($_SESSION['a_t_std'] == $row_std['id']) { echo 'selected="selected"'; }  } ?>><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Candidate's Name <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                           <!--
                                        <input type="text" placeholder="" class="span6 m-wrap" name="name" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_name'])) { echo $_SESSION['a_name']; } ?>" required>
                                        -->
                                        <input type="text" class="span6 m-wrap nospace" name="f_name" placeholder="FIRST NAME" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_f_name'])) { echo $_SESSION['a_f_name']; } ?>" required>
                                        <input type="text" class="span6 m-wrap nospace" name="m_name" placeholder="MIDDLE NAME" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_m_name'])) { echo $_SESSION['a_m_name']; } ?>" />
                                        <input type="text" class="span6 m-wrap nospace" name="l_name" placeholder="LAST NAME" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_l_name'])) { echo $_SESSION['a_l_name']; } ?>" required>
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Gender <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                           <label class="control-radio">
                                              <input type="radio" required name="sex" value="Male" <?php if(isset($_SESSION['a_sex']) && !empty($_SESSION['a_sex'])) { if($_SESSION['a_sex'] == 'Male') { echo 'checked="checked"'; }  } ?>    />
                                              Male
                                            </label>
                                            <label class="control-radio">
                                            <input type="radio" required name="sex" value="Female" <?php if(isset($_SESSION['a_sex'])) { if($_SESSION['a_sex'] == 'Female') { echo 'checked="checked"'; }  } ?> />
                                              Female
                                            </label>
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">DOB <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                           <select name="dob_day" id="dob_day" required>
                                               <option value="">Day</option>
                                               <?php for($i=1;$i<=31;$i++) { ?>
                                                   <option value="<?php echo $i; ?>" <?php if(isset($_SESSION['a_dob_day'])) { if($_SESSION['a_dob_day'] == $i) { echo 'selected="selected"'; } } ?>><?php echo $i; ?></option>
                                               <?php } ?>
                                           </select>
                                           
                                           <select name="dob_month" id="dob_month" required>
                                               <option value="">Month</option>
                                                   <option value="1" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 1) { echo 'selected="selected"'; } } ?>>January</option>
                                                   <option value="2" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 2) { echo 'selected="selected"'; } } ?>>February</option>
                                                   <option value="3" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 3) { echo 'selected="selected"'; } } ?>>March</option>
                                                   <option value="4" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 4) { echo 'selected="selected"'; } } ?>>April</option>
                                                   <option value="5" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 5) { echo 'selected="selected"'; } } ?>>May</option>
                                                   <option value="6" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 6) { echo 'selected="selected"'; } } ?>>June</option>
                                                   <option value="7" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 7) { echo 'selected="selected"'; } } ?>>July</option>
                                                   <option value="8" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 8) { echo 'selected="selected"'; } } ?>>August</option>
                                                   <option value="9" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 9) { echo 'selected="selected"'; } } ?>>September</option>
                                                   <option value="10" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 10) { echo 'selected="selected"'; } } ?>>October</option>
                                                   <option value="11" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 11) { echo 'selected="selected"'; } } ?>>November</option>
                                                   <option value="12" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 12) { echo 'selected="selected"'; } } ?>>December</option>
                                           </select>
                                           
                                           <select name="dob_year" id="dob_year" required>
                                               <option value="">Year</option>
                                               <?php for($i=1960;$i<=2002;$i++) { ?>
                                                   <option value="<?php echo $i; ?>" <?php if(isset($_SESSION['a_dob_year'])) { if($_SESSION['a_dob_year'] == $i) { echo 'selected="selected"'; } } ?>><?php echo $i; ?></option>
                                               <?php } ?>
                                           </select>
                                           <!--dd-mm-yyyy-->
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Nationality <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="nationality" style="width:100%; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_nationality'])) { echo $_SESSION['a_nationality']; } else { echo 'INDIAN'; } ?>">
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Marital Status <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                           <select name="marital_status">
                                               <option value="SINGLE" <?php if($_SESSION['a_marital_status'] == "SINGLE") { echo 'selected'; } ?>>SINGLE</option>
                                               <option value="MARRIED" <?php if($_SESSION['a_marital_status'] == "MARRIED") { echo 'selected'; } ?>>MARRIED</option>
                                           </select>
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">No. of Children <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="no_child" style="width:100%; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_no_child']) && !empty($_SESSION['a_no_child'])) { echo $_SESSION['a_no_child']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Mobile No. <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="mobile_no" pattern="[0-9]{10}" style="width:100%; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_mobile_no'])) { echo $_SESSION['a_mobile_no']; } ?>">
                                       </div>
                                   </div>
                                   <div class="row">
                                        <label class="control-label col-md-5" style="padding-top:5px;">Email Id <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="email_id" style="width:100%;" required value="<?php if(isset($_SESSION['a_email_id'])) { echo $_SESSION['a_email_id']; } ?>">
                                       </div>
                                   </div>
                              </div>
                              
                              
                              <div class="controls-row">
                                  <div class="form-actions">
                                    <input type="submit" value="Next" class="btn btn-blue" style="width: 152px;margin-right:25px;background: green;color: #fff;">
                                   
                                  </div>
                              </div> 
                            </form>
                         
                </div>
              
         
          
						</div>
						<div class="col-md-6">
						    <img src="<?php echo WB_STYLE_URL; ?>assets/img/admission.png" class="img-responsive m-none">
						    </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
         <?php } ?>
         
         
         <?php if($action_type == 'step3') { ?>
         
<script type="text/javascript">
$(document).ready(function(){
	
	var max_fields      = 50; //maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
    
    var x = 1; //initlal text box count
	var inpid=1;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			inpid++;
            $(wrapper).append('<div><div class="col-md-2">'+
                          '<input type="text" class="form-control" name="qexam['+inpid+']" id="qexam_'+inpid+'" >'+
                      '</div>'+
                      '<div class="col-md-2">'+
                          '<input type="text" class="form-control" name="qyear_'+inpid+'" id="qyear_'+inpid+'">'+
                      '</div>'+
                      '<div class="col-md-2">'+
                          '<input type="text" class="form-control" name="qmarks_'+inpid+'" id="qmarks_'+inpid+'">'+
                      '</div>'+
                      '<div class="col-md-2">'+
                          '<input type="text" class="form-control" name="qdiv_'+inpid+'" id="qdiv_'+inpid+'">'+
                      '</div>'+
                      '<div class="col-md-2">'+
                          '<input type="text" class="form-control" name="qschool_'+inpid+'" id="qschool_'+inpid+'">'+
                      '</div>'+
                      '<div class="col-md-2">'+
                          '<input type="text" class="form-control" name="quniv_'+inpid+'" id="quniv_'+inpid+'">'+
                      '</div>'+
                      '<div class="col-md-3">'+
                          '<input type="text" class="form-control" name="qsubject_'+inpid+'" id="qsubject_'+inpid+'">'+
                      '</div>'+
					  '<a style="color:#f00;" href="#" class="remove_field">Remove</a></div></div>'); //add input box
        }
    });
    
    
                                                  
    
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); $(this).parent('div').remove(); x--;
    });  
    
    
  
    var wrapper1         = $(".input_fields_wrap1"); //Fields wrapper
    var add_button1      = $(".add_field_button1"); //Add button ID
    
    var x1 = 1; //initlal text box count
	var inpid1=1;
    $(add_button1).click(function(e){ //on add input button click
        e.preventDefault();
        if(x1 < max_fields){ //max input box allowed
            x1++; //text box increment
			inpid1++;
            $(wrapper1).append('<div><div class="col-md-4">'+
                                  '<input type="text" class="form-control" name="instname['+inpid1+']" id="instname_'+inpid1+'" > '+
                              '</div>'+
                              '<div class="col-md-2">'+
                                  '<input type="text" class="form-control" name="expfrom_'+inpid1+'" id="expfrom_'+inpid1+'"> '+
                              '</div>'+
                              '<div class="col-md-2">'+
                                  '<input type="text" class="form-control" name="expto_'+inpid1+'" id="expto_'+inpid1+'"> '+
                              '</div>'+
                              '<div class="col-md-4">'+
                                  '<input type="text" class="form-control rowamount" name="expjobdesc_'+inpid1+'" id="expjobdesc_'+inpid1+'"> '+
                              '</div>'+
					  '<a style="color:#f00;" href="#" class="remove_field1">Remove</a></div>'); //add input box
        }
    });
    
    $(wrapper1).on("click",".remove_field1", function(e){ //user click on remove text
        e.preventDefault(); $(this).parent('div').remove(); x--;
    });  
});

function total_salary()
{
     var srs_1 = 0;
	 if($('#srs_1').val() != '')
	 {
		 srs_1 = parseFloat($('#srs_1').val());
	 }
	 
	 var srs_2 = 0;
	 if($('#srs_2').val() != '')
	 {
		 srs_2 = parseFloat($('#srs_2').val());
	 }		 
	 
	 var total_s1 = srs_1 + srs_2;
    
    
    var sbenefits_1 = 0;
	 if($('#sbenefits_1').val() != '')
	 {
		 sbenefits_1 = parseFloat($('#sbenefits_1').val());
	 }
	 
	 var sbenefits_2 = 0;
	 if($('#sbenefits_2').val() != '')
	 {
		 sbenefits_2 = parseFloat($('#sbenefits_2').val());
	 }		 
	 
	 var total_s2 = sbenefits_1 + sbenefits_2;
    
    $('#srs_3').val(total_s1);
    $('#sbenefits_3').val(total_s2);
}

</script>

        
        <div class="page-middle">
            
            <div class="container">
		
        
            <div class="middle" style="border-bottom:0;">
                
                <ul class="nav-switcher">
                  <li class="active-green"><a href="#"><span class="num">01</span> <span class="tex">Terms and Conditions</span></a></li>
                  <li class="active-green"><a href="#"><span class="num">02</span> <span class="tex">Personal Details</span></a></li>
                  <li class="actives"><a href="#"><span class="num">03</span> <span class="tex">Details of Experience</span></a></li>
                  <li class=""><a href="#"><span class="num">04</span> <span class="tex">Other Details</span></a></li>
                  <li class=""><a href="#"><span class="num">05</span> <span class="tex">Preview</span></a></li>
                  <li class=""><a href="#"><span class="num">06</span> <span class="tex">Payment</span></a></li>
                  
                  
                  
               </ul>
            </div>
        
        
        
        
                
        	</div>
        </div>
                    
            <div class="page-middle">
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                    
                            <?php
							  get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal row" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageTApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Application_Parent">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                            
                            <div class="col-md-12">
                                  <div class="ms-panel">
                                      <div class="row">
                                           <div class="controls-row col-md-12">
                                               <div class="row">
                                                   <label class="control-label col-md-12" style="padding-top:5px;">Educational Qualification (starting from std 10 / School Leaving)</label>
                                                   
                                               </div>
                                           </div>
                                           
                                           <div class="controls-row col-md-12">
                                               <div class="row">
                                                  
                                                   <div class="controls col-md-6">
                                                     <input type="radio" placeholder="" class="m-wrap" name="bed" style="" value="Y" <?php if(isset($_SESSION['a_bed']) && $_SESSION['a_bed'] == 'Y') { echo 'checked'; } ?>>&nbsp;B.Ed&nbsp;&nbsp;&nbsp;
                                                     <input type="radio" placeholder="" class="m-wrap" name="bed" style="" value="N" <?php if(isset($_SESSION['a_bed']) && $_SESSION['a_bed'] == 'N') { echo 'checked'; } ?>>&nbsp;Non B.Ed
                                                   </div>
                                               </div>
                                           </div>
                                       </div>
                                       
                                      <div class="row">
                                            <div class="controls-row col-md-12">
                                                 <div class="col-md-2">
                                                       <button style="margin-bottom:5px;" class="btn btn-success add_field_button"><i class="fa fa-plus"></i></button>
                                                 </div>
                                            </div>
                                            
                                            <div class="controls-row col-md-12">
                                                  <div class="col-md-2">
                                                      Exam
                                                  </div>
                                                  <div class="col-md-2">
                                                      Year of Passing
                                                  </div>
                                                  <div class="col-md-2">
                                                      Marks %
                                                  </div>
                                                  <div class="col-md-2">
                                                      Division
                                                  </div>
                                                  <div class="col-md-2">
                                                      School/College
                                                  </div>
                                                  <div class="col-md-2">
                                                      University
                                                  </div>
                                                  <div class="col-md-3">
                                                      Key Subjects
                                                  </div>
                                            </div>
                                            <div class="input_fields_wrap controls-row col-md-12">
                                            
                                            <?php
                                              if(isset($_SESSION['edu_qualification'])) {
                                                  $cnt=100;
                                                  foreach ($_SESSION['edu_qualification'] as $row) {
                                        			$qexam = $row['qexam'];
                                        			if(!empty($qexam)) {
                                            ?>
                                               <div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="qexam[<?php echo $cnt; ?>]" id="qexam_<?php echo $cnt; ?>" value="<?php echo $qexam; ?>" > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="qyear_<?php echo $cnt; ?>" id="qyear_<?php echo $cnt; ?>" value="<?php echo $row['qyear']; ?>" > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="qmarks_<?php echo $cnt; ?>" id="qmarks_<?php echo $cnt; ?>" value="<?php echo $row['qmarks']; ?>" > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="qdiv_<?php echo $cnt; ?>" id="qdiv_<?php echo $cnt; ?>" value="<?php echo $row['qdiv']; ?>" > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="qschool_<?php echo $cnt; ?>" id="qschool_<?php echo $cnt; ?>" value="<?php echo $row['qschool']; ?>"> 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="quniv_<?php echo $cnt; ?>" id="quniv_<?php echo $cnt; ?>" value="<?php echo $row['quniv']; ?>"> 
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="qsubject_<?php echo $cnt; ?>" id="qsubject_<?php echo $cnt; ?>" value="<?php echo $row['qsubject']; ?>"> 
                                                  </div>
                                                
                                                  <a style="color:#f00;" href="#" class="remove_field">Remove</a></div>
                                                  
                                                  <?php $cnt++; } } ?>
                                            
                                            <?php } else { ?>
                                            
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="qexam[1]" id="qexam_1" > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="qyear_1" id="qyear_1"> 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="qmarks_1" id="qmarks_1"> 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="qdiv_1" id="qdiv_1"> 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="qschool_1" id="qschool_1"> 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="quniv_1" id="quniv_1"> 
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="qsubject_1" id="qsubject_1"> 
                                                  </div>
                                                  
                                            <?php } ?>     
                                           
                                            </div>
                                      </div>
                                  </div>
                            </div>
                            
                            <div class="col-md-12">
                                  <div class="ms-panel">
                                      <div class="row">
                                           <div class="controls-row col-md-12">
                                               <div class="row">
                                                   <label class="control-label col-md-12" style="padding-top:5px;">Details of Experience</label>
                                                   
                                               </div>
                                           </div>
                                           
                                       </div>
                                       
                                      <div class="row">
                                            <div class="controls-row col-md-12">
                                                 <div class="col-md-2">
                                                       <button style="margin-bottom:5px;" class="btn btn-success add_field_button1"><i class="fa fa-plus"></i></button>
                                                 </div>
                                            </div>
                                            
                                            <div class="controls-row col-md-12">
                                                  <div class="col-md-4">
                                                      Name of Institution
                                                  </div>
                                                  <div class="col-md-2">
                                                      From
                                                  </div>
                                                  <div class="col-md-2">
                                                      To
                                                  </div>
                                                  <div class="col-md-4">
                                                      Job Description/ Subjects/Classes taught
                                                  </div>
                                                
                                            </div>
                                            <div class="input_fields_wrap1 controls-row col-md-12">
                                             <?php
                                              if(isset($_SESSION['experience'])) {
                                                  $cnt=100;
                                                  foreach ($_SESSION['experience'] as $row) {
                                        			$instname = $row['instname'];
                                        			if(!empty($instname)) {
                                            ?>
                                                <div>
                                                  <div class="col-md-4">
                                                      <input type="text" class="form-control" name="instname[<?php echo $cnt; ?>]" id="instname_<?php echo $cnt; ?>" value="<?php echo $instname; ?>" > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="expfrom_<?php echo $cnt; ?>" id="expfrom_<?php echo $cnt; ?>" value="<?php echo $row['expfrom']; ?>"> 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="expto_<?php echo $cnt; ?>" id="expto_<?php echo $cnt; ?>" value="<?php echo $row['expto']; ?>"> 
                                                  </div>
                                                  <div class="col-md-4">
                                                      <input type="text" class="form-control" name="expjobdesc_<?php echo $cnt; ?>" id="expjobdesc_<?php echo $cnt; ?>" value="<?php echo $row['expjobdesc']; ?>"> 
                                                  </div>
                                                  
                                                 <a style="color:#f00;" href="#" class="remove_field1">Remove</a></div>
                                                  
                                                  <?php $cnt++; } } ?>
                                                  
                                                  
                                             <?php } else { ?>    
                                                  
                                                  <div class="col-md-4">
                                                      <input type="text" class="form-control" name="instname[1]" id="instname_1" > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="expfrom_1" id="expfrom_1"> 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="expto_1" id="expto_1"> 
                                                  </div>
                                                  <div class="col-md-4">
                                                      <input type="text" class="form-control rowamount" name="expjobdesc_1" id="expjobdesc_1"> 
                                                  </div>
                                                 
                                             <?php } ?>
                                                  
                                           
                                            </div>
                                      </div>
                                      
                                       <div class="row">       
                                        <div class="controls-row col-md-4" >
                                           <div class="row">
                                               <label class="control-label col-md-12" style="padding-top:5px;">Total Experience so far (in number of years)<span class="required">*</span></label>
                                               <div class="controls col-md-12">
                                                <input type="text" class="span6 m-wrap nospace" name="total_exp" placeholder="" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_total_exp'])) { echo $_SESSION['a_total_exp']; } ?>" >
                                               </div>
                                           </div>
                                           
                                        </div>
                                  </div>
                            </div>
                           </div>
                              
                              <div class="col-md-12">
                                  <div class=" ms-panel">
                                      
                                  
                                       
                                    <div class="row">           
                                
                                    <div class="row">       
                                        <div class="controls-row col-md-12" >
                                           <div class="row">
                                               <label class="control-label col-md-12" style="padding-top:5px;">Reason for leaving/termination of last employment<span class="required">*</span></label>
                                               <div class="controls col-md-12">
                                                <input type="text" class="span6 m-wrap nospace" name="reason_leaving" placeholder="" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_reason_leaving'])) { echo $_SESSION['a_reason_leaving']; } ?>" >
                                               </div>
                                           </div>
                                           
                                        </div>
                                      
                                    </div>
                                    </div>
                                  
                                  </div>
                              </div>
                              
                            
                            <div class="col-md-12">
                                  <div class="ms-panel">
                                      <div class="row">
                                           <div class="controls-row col-md-12">
                                               <div class="row">
                                                   <label class="control-label col-md-12" style="padding-top:5px;">Salary & Allowances last drawn (Please attach a copy of last salary slip)</label>
                                                   
                                               </div>
                                           </div>
                                           
                                       </div>
                                       
                                      <div class="row">
                                           
                                            
                                            <div class="controls-row col-md-12">
                                                  <div class="col-md-2">
                                                      Particulars
                                                  </div>
                                                  <div class="col-md-2">
                                                      Rupees
                                                  </div>
                                                  <div class="col-md-2">
                                                      Any other fringe benefits 
                                                  </div>
                                                 
                                            </div>
                                            <div class="controls-row col-md-12">
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="saparticulars_1" id="saparticulars_1" value="Basic Salary" readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" onkeyup="total_salary()" name="srs_1" id="srs_1" value="<?php if(isset($_SESSION['a_srs_1'])) { echo $_SESSION['a_srs_1']; } ?>"> 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" onkeyup="total_salary()" name="sbenefits_1" id="sbenefits_1" value="<?php if(isset($_SESSION['a_sbenefits_1'])) { echo $_SESSION['a_sbenefits_1']; } ?>"> 
                                                  </div>
                                                </div>
                                                
                                                  <div class="controls-row col-md-12"  style="float:left"> 
                                                      <div class="col-md-2">
                                                      <input type="text" class="form-control" name="saparticulars_2" id="saparticulars_2" value="Allowances" readonly> 
                                                      </div>
                                                      <div class="col-md-2">
                                                          <input type="text" class="form-control" onkeyup="total_salary()" name="srs_2" id="srs_2" value="<?php if(isset($_SESSION['a_srs_2'])) { echo $_SESSION['a_srs_2']; } ?>"> 
                                                      </div>
                                                      <div class="col-md-2">
                                                          <input type="text" class="form-control" onkeyup="total_salary()" name="sbenefits_2" id="sbenefits_2" value="<?php if(isset($_SESSION['a_sbenefits_2'])) { echo $_SESSION['a_sbenefits_2']; } ?>"> 
                                                      </div>
                                                  </div>
                                                  
                                                    <div class="controls-row col-md-12"  style="float:left"> 
                                                      <div class="col-md-2">
                                                      <input type="text" class="form-control" name="saparticulars_3" id="saparticulars_3" value="Total" readonly> 
                                                      </div>
                                                      <div class="col-md-2">
                                                          <input type="text" class="form-control" readonly name="srs_3" id="srs_3" value="<?php if(isset($_SESSION['a_srs_3'])) { echo $_SESSION['a_srs_3']; } ?>"> 
                                                      </div>
                                                      <div class="col-md-2">
                                                          <input type="text" class="form-control" readonly name="sbenefits_3" id="sbenefits_3" value="<?php if(isset($_SESSION['a_sbenefits_3'])) { echo $_SESSION['a_sbenefits_3']; } ?>"> 
                                                      </div>
                                                  </div>
                                           
                                            </div>
                                      </div>
                                      
                            </div>
                           </div>
                              
                            <div class="col-md-12">
                                  <div class="ms-panel">
                                      <div class="row">
                                           <div class="controls-row col-md-12">
                                               <div class="row">
                                                   <label class="control-label col-md-12" style="padding-top:5px;">Languages known ease put a tick mark against appropriate level 1-4)
1: can manage , 2: fair knowledge , 3: good, 4: proficient</label>
                                                   
                                               </div>
                                           </div>
                                           
                                       </div>
                                       
                                      <div class="row">
                                           
                                            
                                            <div class="controls-row col-md-12">
                                                  <div class="col-md-3">
                                                      Language
                                                  </div>
                                                  <div class="col-md-2">
                                                      Speak
                                                  </div>
                                                  <div class="col-md-2">
                                                      Read
                                                  </div>
                                                  <div class="col-md-2">
                                                      Write
                                                  </div>
                                                 
                                            </div>
                                            <div class="controls-row col-md-12">
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="lang_1" id="lang_1" value="English" readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="eng_speak" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_eng_speak']) && $_SESSION['a_eng_speak'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_eng_speak']) && $_SESSION['a_eng_speak'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_eng_speak']) && $_SESSION['a_eng_speak'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_eng_speak']) && $_SESSION['a_eng_speak'] == '4') { echo 'selected'; } ?>>4</option>
                                                      </select>
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="eng_read" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_eng_read']) && $_SESSION['a_eng_read'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_eng_read']) && $_SESSION['a_eng_read'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_eng_read']) && $_SESSION['a_eng_read'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_eng_read']) && $_SESSION['a_eng_read'] == '4') { echo 'selected'; } ?>>4</option>
                                                      </select>
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="eng_write" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_eng_write']) && $_SESSION['a_eng_write'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_eng_write']) && $_SESSION['a_eng_write'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_eng_write']) && $_SESSION['a_eng_write'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_eng_write']) && $_SESSION['a_eng_write'] == '4') { echo 'selected'; } ?>>4</option>
                                                      </select>
                                                  </div>
                                                </div>
                                                
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="lang_2" id="lang_2" value="Hindi" readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="hin_speak" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_hin_speak']) && $_SESSION['a_hin_speak'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_hin_speak']) && $_SESSION['a_hin_speak'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_hin_speak']) && $_SESSION['a_hin_speak'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_hin_speak']) && $_SESSION['a_hin_speak'] == '4') { echo 'selected'; } ?>>4</option>
                                                      </select>
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="hin_read" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_hin_read']) && $_SESSION['a_hin_read'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_hin_read']) && $_SESSION['a_hin_read'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_hin_read']) && $_SESSION['a_hin_read'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_hin_read']) && $_SESSION['a_hin_read'] == '4') { echo 'selected'; } ?>>4</option>
                                                      </select>
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="hin_write" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_hin_write']) && $_SESSION['a_hin_write'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_hin_write']) && $_SESSION['a_hin_write'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_hin_write']) && $_SESSION['a_hin_write'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_hin_write']) && $_SESSION['a_hin_write'] == '4') { echo 'selected'; } ?>>4</option>
                                                      </select>
                                                  </div>
                                                </div>
                                                
                                           
                                            </div>
                                      </div>
                                      
                                     
                            </div>
                           </div>    
                           
                           <div class="col-md-12">
                                  <div class="ms-panel">
                                      <div class="row">
                                           <div class="controls-row col-md-12">
                                               <div class="row">
                                                   <label class="control-label col-md-12" style="padding-top:5px;">Please put in your own order of priority the below mentioned skills & attitudes as could be
required for Primary/Middle/High School level Teacher/Staff - grade them in the chronological order
fpreference (lower to higher)</label>
                                                   
                                               </div>
                                           </div>
                                           
                                       </div>
                                       
                                      <div class="row">
                                           
                                            
                                            <div class="controls-row col-md-12">
                                                  <div class="col-md-3">
                                                      Skills
                                                  </div>
                                                  <div class="col-md-2">
                                                      Rating (1-7) 
                                                  </div>
                                                  <div class="col-md-3">
                                                      Attitude
                                                  </div>
                                                  <div class="col-md-2">
                                                      Rating (1-7) 
                                                  </div>
                                                 
                                            </div>
                                            <div class="controls-row col-md-12">
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="skill[1]" id="skill_1" value="Interpersonal Skill" readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="skill_ip" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_skill_ip']) && $_SESSION['a_skill_ip'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_skill_ip']) && $_SESSION['a_skill_ip'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_skill_ip']) && $_SESSION['a_skill_ip'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_skill_ip']) && $_SESSION['a_skill_ip'] == '4') { echo 'selected'; } ?>>4</option>
                                                          <option value="5" <?php if(isset($_SESSION['a_skill_ip']) && $_SESSION['a_skill_ip'] == '5') { echo 'selected'; } ?>>5</option>
                                                          <option value="6" <?php if(isset($_SESSION['a_skill_ip']) && $_SESSION['a_skill_ip'] == '6') { echo 'selected'; } ?>>6</option>
                                                          <option value="7" <?php if(isset($_SESSION['a_skill_ip']) && $_SESSION['a_skill_ip'] == '7') { echo 'selected'; } ?>>7</option>
                                                      </select>
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="skill[2]" id="skill_2" value="Proactive" readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="skill_pro" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_skill_pro']) && $_SESSION['a_skill_pro'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_skill_pro']) && $_SESSION['a_skill_pro'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_skill_pro']) && $_SESSION['a_skill_pro'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_skill_pro']) && $_SESSION['a_skill_pro'] == '4') { echo 'selected'; } ?>>4</option>
                                                          <option value="5" <?php if(isset($_SESSION['a_skill_pro']) && $_SESSION['a_skill_pro'] == '5') { echo 'selected'; } ?>>5</option>
                                                          <option value="6" <?php if(isset($_SESSION['a_skill_pro']) && $_SESSION['a_skill_pro'] == '6') { echo 'selected'; } ?>>6</option>
                                                          <option value="7" <?php if(isset($_SESSION['a_skill_pro']) && $_SESSION['a_skill_pro'] == '7') { echo 'selected'; } ?>>7</option>
                                                      </select>
                                                  </div>
                                                </div>
                                                
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="skill[3]" id="skill_3" value="Negotiation Skill" readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="skill_neg" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_skill_neg']) && $_SESSION['a_skill_neg'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_skill_neg']) && $_SESSION['a_skill_neg'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_skill_neg']) && $_SESSION['a_skill_neg'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_skill_neg']) && $_SESSION['a_skill_neg'] == '4') { echo 'selected'; } ?>>4</option>
                                                          <option value="5" <?php if(isset($_SESSION['a_skill_neg']) && $_SESSION['a_skill_neg'] == '5') { echo 'selected'; } ?>>5</option>
                                                          <option value="6" <?php if(isset($_SESSION['a_skill_neg']) && $_SESSION['a_skill_neg'] == '6') { echo 'selected'; } ?>>6</option>
                                                          <option value="7" <?php if(isset($_SESSION['a_skill_neg']) && $_SESSION['a_skill_neg'] == '7') { echo 'selected'; } ?>>7</option>
                                                      </select>
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="skill[4]" id="skill_4" value="Assertive" readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="skill_asser" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_skill_asser']) && $_SESSION['a_skill_asser'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_skill_asser']) && $_SESSION['a_skill_asser'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_skill_asser']) && $_SESSION['a_skill_asser'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_skill_asser']) && $_SESSION['a_skill_asser'] == '4') { echo 'selected'; } ?>>4</option>
                                                          <option value="5" <?php if(isset($_SESSION['a_skill_asser']) && $_SESSION['a_skill_asser'] == '5') { echo 'selected'; } ?>>5</option>
                                                          <option value="6" <?php if(isset($_SESSION['a_skill_asser']) && $_SESSION['a_skill_asser'] == '6') { echo 'selected'; } ?>>6</option>
                                                          <option value="7" <?php if(isset($_SESSION['a_skill_asser']) && $_SESSION['a_skill_asser'] == '7') { echo 'selected'; } ?>>7</option>
                                                      </select>
                                                  </div>
                                                </div>
                                                
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="skill[5]" id="skill_5" value="Decision Making Skil " readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="skill_dm" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_skill_dm']) && $_SESSION['a_skill_dm'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_skill_dm']) && $_SESSION['a_skill_dm'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_skill_dm']) && $_SESSION['a_skill_dm'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_skill_dm']) && $_SESSION['a_skill_dm'] == '4') { echo 'selected'; } ?>>4</option>
                                                          <option value="5" <?php if(isset($_SESSION['a_skill_dm']) && $_SESSION['a_skill_dm'] == '5') { echo 'selected'; } ?>>5</option>
                                                          <option value="6" <?php if(isset($_SESSION['a_skill_dm']) && $_SESSION['a_skill_dm'] == '6') { echo 'selected'; } ?>>6</option>
                                                          <option value="7" <?php if(isset($_SESSION['a_skill_dm']) && $_SESSION['a_skill_dm'] == '7') { echo 'selected'; } ?>>7</option>
                                                      </select>
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="skill[6]" id="skill_6" value="Achivement Orientation" readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="skill_ao" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_skill_ao']) && $_SESSION['a_skill_ao'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_skill_ao']) && $_SESSION['a_skill_ao'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_skill_ao']) && $_SESSION['a_skill_ao'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_skill_ao']) && $_SESSION['a_skill_ao'] == '4') { echo 'selected'; } ?>>4</option>
                                                          <option value="5" <?php if(isset($_SESSION['a_skill_ao']) && $_SESSION['a_skill_ao'] == '5') { echo 'selected'; } ?>>5</option>
                                                          <option value="6" <?php if(isset($_SESSION['a_skill_ao']) && $_SESSION['a_skill_ao'] == '6') { echo 'selected'; } ?>>6</option>
                                                          <option value="7" <?php if(isset($_SESSION['a_skill_ao']) && $_SESSION['a_skill_ao'] == '7') { echo 'selected'; } ?>>7</option>
                                                      </select>
                                                  </div>
                                                </div>
                                                
                                                
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="skill[7]" id="skill_7" value="Communication Skill " readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="skill_cs" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_skill_cs']) && $_SESSION['a_skill_cs'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_skill_cs']) && $_SESSION['a_skill_cs'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_skill_cs']) && $_SESSION['a_skill_cs'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_skill_cs']) && $_SESSION['a_skill_cs'] == '4') { echo 'selected'; } ?>>4</option>
                                                          <option value="5" <?php if(isset($_SESSION['a_skill_cs']) && $_SESSION['a_skill_cs'] == '5') { echo 'selected'; } ?>>5</option>
                                                          <option value="6" <?php if(isset($_SESSION['a_skill_cs']) && $_SESSION['a_skill_cs'] == '6') { echo 'selected'; } ?>>6</option>
                                                          <option value="7" <?php if(isset($_SESSION['a_skill_cs']) && $_SESSION['a_skill_cs'] == '7') { echo 'selected'; } ?>>7</option>
                                                      </select>
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="skill[8]" id="skill_8" value="Systematic" readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="skill_sys" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_skill_sys']) && $_SESSION['a_skill_sys'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_skill_sys']) && $_SESSION['a_skill_sys'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_skill_sys']) && $_SESSION['a_skill_sys'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_skill_sys']) && $_SESSION['a_skill_sys'] == '4') { echo 'selected'; } ?>>4</option>
                                                          <option value="5" <?php if(isset($_SESSION['a_skill_sys']) && $_SESSION['a_skill_sys'] == '5') { echo 'selected'; } ?>>5</option>
                                                          <option value="6" <?php if(isset($_SESSION['a_skill_sys']) && $_SESSION['a_skill_sys'] == '6') { echo 'selected'; } ?>>6</option>
                                                          <option value="7" <?php if(isset($_SESSION['a_skill_sys']) && $_SESSION['a_skill_sys'] == '7') { echo 'selected'; } ?>>7</option>
                                                      </select>
                                                  </div>
                                                </div>
                                                
                                                
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="skill[9]" id="skill_9" value="Problem Solving Skill" readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="skill_ps" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_skill_ps']) && $_SESSION['a_skill_ps'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_skill_ps']) && $_SESSION['a_skill_ps'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_skill_ps']) && $_SESSION['a_skill_ps'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_skill_ps']) && $_SESSION['a_skill_ps'] == '4') { echo 'selected'; } ?>>4</option>
                                                          <option value="5" <?php if(isset($_SESSION['a_skill_ps']) && $_SESSION['a_skill_ps'] == '5') { echo 'selected'; } ?>>5</option>
                                                          <option value="6" <?php if(isset($_SESSION['a_skill_ps']) && $_SESSION['a_skill_ps'] == '6') { echo 'selected'; } ?>>6</option>
                                                          <option value="7" <?php if(isset($_SESSION['a_skill_ps']) && $_SESSION['a_skill_ps'] == '7') { echo 'selected'; } ?>>7</option>
                                                      </select>
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="skill[10]" id="skill_10" value="Propensity to Lean" readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="skill_ptl" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_skill_ptl']) && $_SESSION['a_skill_ptl'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_skill_ptl']) && $_SESSION['a_skill_ptl'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_skill_ptl']) && $_SESSION['a_skill_ptl'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_skill_ptl']) && $_SESSION['a_skill_ptl'] == '4') { echo 'selected'; } ?>>4</option>
                                                          <option value="5" <?php if(isset($_SESSION['a_skill_ptl']) && $_SESSION['a_skill_ptl'] == '5') { echo 'selected'; } ?>>5</option>
                                                          <option value="6" <?php if(isset($_SESSION['a_skill_ptl']) && $_SESSION['a_skill_ptl'] == '6') { echo 'selected'; } ?>>6</option>
                                                          <option value="7" <?php if(isset($_SESSION['a_skill_ptl']) && $_SESSION['a_skill_ptl'] == '7') { echo 'selected'; } ?>>7</option>
                                                      </select>
                                                  </div>
                                                </div>
                                                
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="skill[11]" id="skill_11" value="Planning and Organizing Skill" readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="skill_pao" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_skill_pao']) && $_SESSION['a_skill_pao'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_skill_pao']) && $_SESSION['a_skill_pao'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_skill_pao']) && $_SESSION['a_skill_pao'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_skill_pao']) && $_SESSION['a_skill_pao'] == '4') { echo 'selected'; } ?>>4</option>
                                                          <option value="5" <?php if(isset($_SESSION['a_skill_pao']) && $_SESSION['a_skill_pao'] == '5') { echo 'selected'; } ?>>5</option>
                                                          <option value="6" <?php if(isset($_SESSION['a_skill_pao']) && $_SESSION['a_skill_pao'] == '6') { echo 'selected'; } ?>>6</option>
                                                          <option value="7" <?php if(isset($_SESSION['a_skill_pao']) && $_SESSION['a_skill_pao'] == '7') { echo 'selected'; } ?>>7</option>
                                                      </select>
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="skill[12]" id="skill_12" value="Improvement Orientation " readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="skill_io" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_skill_io']) && $_SESSION['a_skill_io'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_skill_io']) && $_SESSION['a_skill_io'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_skill_io']) && $_SESSION['a_skill_io'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_skill_io']) && $_SESSION['a_skill_io'] == '4') { echo 'selected'; } ?>>4</option>
                                                          <option value="5" <?php if(isset($_SESSION['a_skill_io']) && $_SESSION['a_skill_io'] == '5') { echo 'selected'; } ?>>5</option>
                                                          <option value="6" <?php if(isset($_SESSION['a_skill_io']) && $_SESSION['a_skill_io'] == '6') { echo 'selected'; } ?>>6</option>
                                                          <option value="7" <?php if(isset($_SESSION['a_skill_io']) && $_SESSION['a_skill_io'] == '7') { echo 'selected'; } ?>>7</option>
                                                      </select>
                                                  </div>
                                                </div>
                                                
                                                
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="skill[13]" id="skill_13" value="Peer Development Skill " readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="skill_pd" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_skill_pd']) && $_SESSION['a_skill_pd'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_skill_pd']) && $_SESSION['a_skill_pd'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_skill_pd']) && $_SESSION['a_skill_pd'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_skill_pd']) && $_SESSION['a_skill_pd'] == '4') { echo 'selected'; } ?>>4</option>
                                                          <option value="5" <?php if(isset($_SESSION['a_skill_pd']) && $_SESSION['a_skill_pd'] == '5') { echo 'selected'; } ?>>5</option>
                                                          <option value="6" <?php if(isset($_SESSION['a_skill_pd']) && $_SESSION['a_skill_pd'] == '6') { echo 'selected'; } ?>>6</option>
                                                          <option value="7" <?php if(isset($_SESSION['a_skill_pd']) && $_SESSION['a_skill_pd'] == '7') { echo 'selected'; } ?>>7</option>
                                                      </select>
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="skill[14]" id="skill_14" value="Customer Orientaion" readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="skill_co" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_skill_co']) && $_SESSION['a_skill_co'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_skill_co']) && $_SESSION['a_skill_co'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_skill_co']) && $_SESSION['a_skill_co'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_skill_co']) && $_SESSION['a_skill_co'] == '4') { echo 'selected'; } ?>>4</option>
                                                          <option value="5" <?php if(isset($_SESSION['a_skill_co']) && $_SESSION['a_skill_co'] == '5') { echo 'selected'; } ?>>5</option>
                                                          <option value="6" <?php if(isset($_SESSION['a_skill_co']) && $_SESSION['a_skill_co'] == '6') { echo 'selected'; } ?>>6</option>
                                                          <option value="7" <?php if(isset($_SESSION['a_skill_co']) && $_SESSION['a_skill_co'] == '7') { echo 'selected'; } ?>>7</option>
                                                      </select>
                                                  </div>
                                                </div>
                                                
                                                
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                     &nbsp;
                                                  </div>
                                                  <div class="col-md-2">
                                                       &nbsp;
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="text" class="form-control" name="skill[15]" id="skill_15" value="Safety" readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <select name="skill_safety" style="width:120px;">
                                                          <option value="">--- Select One ---</option>
                                                          <option value="1" <?php if(isset($_SESSION['a_skill_safety']) && $_SESSION['a_skill_safety'] == '1') { echo 'selected'; } ?>>1</option>
                                                          <option value="2" <?php if(isset($_SESSION['a_skill_safety']) && $_SESSION['a_skill_safety'] == '2') { echo 'selected'; } ?>>2</option>
                                                          <option value="3" <?php if(isset($_SESSION['a_skill_safety']) && $_SESSION['a_skill_safety'] == '3') { echo 'selected'; } ?>>3</option>
                                                          <option value="4" <?php if(isset($_SESSION['a_skill_safety']) && $_SESSION['a_skill_safety'] == '4') { echo 'selected'; } ?>>4</option>
                                                          <option value="5" <?php if(isset($_SESSION['a_skill_safety']) && $_SESSION['a_skill_safety'] == '5') { echo 'selected'; } ?>>5</option>
                                                          <option value="6" <?php if(isset($_SESSION['a_skill_safety']) && $_SESSION['a_skill_safety'] == '6') { echo 'selected'; } ?>>6</option>
                                                          <option value="7" <?php if(isset($_SESSION['a_skill_safety']) && $_SESSION['a_skill_safety'] == '7') { echo 'selected'; } ?>>7</option>
                                                      </select>
                                                  </div>
                                                </div>
                                           
                                            </div>
                                      </div>
                                      
                                     
                            </div>
                           </div>  
                           
                           
                           
                           
                             <div class="col-md-12">
                              <div class="controls-row">
                                  <div class="form-actions">
                                    
                                    <a style="padding: 0.5rem 1rem; max-width:150px; margin-bottom:20px;" href="<?php echo WB_URL.'tapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning col-md-4">Back</a>
                                    
                                    <input type="submit" value="Next" class="btn btn-blue col-md-4" style="background:green; max-width:150px; margin-bottom:20px; color:#fff;">
                                    
                                  </div>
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
        </div>
         <?php } ?>
         
         
         <?php if($action_type == 'step4') { ?>
         
<script type="text/javascript">
$(document).ready(function(){
	
	var max_fields      = 50; //maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
    
    var x = 1; //initlal text box count
	var inpid=1;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			inpid++;
            $(wrapper).append('<div><div class="col-md-2">'+
                          '<input type="text" class="form-control" name="description['+inpid+']" id="description'+inpid+'" >'+
                      '</div>'+
                      '<div class="col-md-2">'+
                          '<input type="text" class="form-control" name="qty_'+inpid+'" id="qty_'+inpid+'">'+
                      '</div>'+
                      '<div class="col-md-2">'+
                          '<input type="text" class="form-control" name="rate_'+inpid+'" id="rate_'+inpid+'">'+
                      '</div>'+
                      '<div class="col-md-2">'+
                          '<input type="text" class="form-control rowamount" name="amount_'+inpid+'" id="amount_'+inpid+'">'+
                      '</div>'+
                      '<div class="col-md-2">'+
                          '<input type="text" class="form-control rowamount" name="amount_'+inpid+'" id="amount_'+inpid+'">'+
                      '</div>'+
                      '<div class="col-md-2">'+
                          '<input type="text" class="form-control rowamount" name="amount_'+inpid+'" id="amount_'+inpid+'">'+
                      '</div>'+
                      '<div class="col-md-3">'+
                          '<input type="text" class="form-control rowamount" name="amount_'+inpid+'" id="amount_'+inpid+'">'+
                      '</div>'+
					  '<a style="color:#f00;" href="#" class="remove_field">Remove</a></div></div>'); //add input box
        }
    });
    
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); $(this).parent('div').remove(); x--;
    });  
	
});

</script>

        
        <div class="page-middle">
            
            <div class="container">
		
        
            <div class="middle" style="border-bottom:0;">
                
                <ul class="nav-switcher">
                  <li class="active-green"><a href="#"><span class="num">01</span> <span class="tex">Terms and Conditions</span></a></li>
                  <li class="active-green"><a href="#"><span class="num">02</span> <span class="tex">Personal Details</span></a></li>
                  <li class="actives"><a href="#"><span class="num">03</span> <span class="tex">Details of Experience</span></a></li>
                  <li class=""><a href="#"><span class="num">04</span> <span class="tex">Other Details</span></a></li>
                  <li class=""><a href="#"><span class="num">05</span> <span class="tex">Preview</span></a></li>
                  <li class=""><a href="#"><span class="num">06</span> <span class="tex">Payment</span></a></li>
                  
                  
               </ul>
            </div>
                
        	</div>
        </div>
                    
            <div class="page-middle">
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                    
                            <?php
							  get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal row" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageTApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Application_File">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                            
                            
                             
                           
                           
                           <div class="col-md-12">
                                  <div class="ms-panel">
                                      <div class="row">
                                           <div class="controls-row col-md-12">
                                               <div class="row">
                                                   <label class="control-label col-md-12" style="padding-top:5px;">Extra curricular activities </label>
                                                   
                                               </div>
                                           </div>
                                           
                                       </div>
                                       
                                      <div class="row">
                                           
                                            
                                            <div class="controls-row col-md-12">
                                                  <div class="col-md-2">
                                                      Curricular Activities
                                                  </div>
                                                  <div class="col-md-2">
                                                      Particulars of the game/hobby
                                                  </div>
                                                  <div class="col-md-2">
                                                      Basic Knowledge
                                                  </div>
                                                  <div class="col-md-2">
                                                      Partakes Regularly
                                                  </div>
                                                  <div class="col-md-2">
                                                      Has participated in compeitions
                                                  </div>
                                                  <div class="col-md-2">
                                                      Can teach others*
                                                  </div>
                                            </div>
                                            <div class="controls-row col-md-12">
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="curricular_1" id="curricular_1" value="Games(outdoor and/or indoor" readonly > 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="game_1" id="game_1" value="<?php if(isset($_SESSION['a_game_1'])) { echo $_SESSION['a_game_1']; } ?>"> 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="bknowledge_1" id="bknowledge_1" value="<?php if(isset($_SESSION['a_bknowledge_1'])) { echo $_SESSION['a_bknowledge_1']; } ?>"> 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="partakes_1" id="partakes_1" value="<?php if(isset($_SESSION['a_partakes_1'])) { echo $_SESSION['a_partakes_1']; } ?>"> 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="compeitions_1" id="compeitions_1" value="<?php if(isset($_SESSION['a_compeitions_1'])) { echo $_SESSION['a_compeitions_1']; } ?>"> 
                                                  </div>
                                                  <div class="col-md-2">
                                                      <input type="text" class="form-control" name="canteach_1" id="canteach_1" value="<?php if(isset($_SESSION['a_canteach_1'])) { echo $_SESSION['a_canteach_1']; } ?>"> 
                                                  </div>
                                                </div>
                                                
                                                  <div class="controls-row col-md-12"  style="float:left"> 
                                                      <div class="col-md-2">
                                                      <input type="text" class="form-control" name="curricular_2" id="curricular_2" value="Hobbies" readonly> 
                                                      </div>
                                                      <div class="col-md-2">
                                                          <input type="text" class="form-control" name="game_2" id="game_2" value="<?php if(isset($_SESSION['a_game_2'])) { echo $_SESSION['a_game_2']; } ?>"> 
                                                      </div>
                                                      <div class="col-md-2">
                                                          <input type="text" class="form-control" name="bknowledge_2" id="bknowledge_2" value="<?php if(isset($_SESSION['a_bknowledge_2'])) { echo $_SESSION['a_bknowledge_2']; } ?>"> 
                                                      </div>
                                                      <div class="col-md-2">
                                                      <input type="text" class="form-control" name="partakes_2" id="partakes_2" value="<?php if(isset($_SESSION['a_partakes_2'])) { echo $_SESSION['a_partakes_2']; } ?>"> 
                                                      </div>
                                                      <div class="col-md-2">
                                                      <input type="text" class="form-control" name="compeitions_2" id="compeitions_2" value="<?php if(isset($_SESSION['a_compeitions_2'])) { echo $_SESSION['a_compeitions_2']; } ?>"> 
                                                      </div>
                                                      <div class="col-md-2">
                                                      <input type="text" class="form-control" name="canteach_2" id="canteach_2" value="<?php if(isset($_SESSION['a_canteach_2'])) { echo $_SESSION['a_canteach_2']; } ?>"> 
                                                      </div>
                                                  </div>
                                                  
                                                   <p>if so, do you hold any formal certificate of competence </p>
                                           
                                            </div>
                                      </div>
                                      
                                      <div class="row">       
                                        <div class="controls-row col-md-12" >
                                           <div class="row">
                                               <label class="control-label col-md-12" style="padding-top:5px;">Have you ever participated in Scout/NCC training? if so give details<span class="required">*</span></label>
                                               <div class="controls col-md-12">
                                                <input type="text" class="span6 m-wrap nospace" name="ncc_training" placeholder="" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_ncc_training'])) { echo $_SESSION['a_ncc_training']; } ?>" >
                                               </div>
                                           </div>
                                        </div>
                                    </div>
                            </div>
                           </div>
                           
                           <div class="col-md-12">
                                  <div class="ms-panel">
                                      <div class="row">
                                           <div class="controls-row col-md-12">
                                               <div class="row">
                                                   <label class="control-label col-md-12" style="padding-top:5px;">Please put a tick mark against the activities mentioned below or any other which may be of
interest to you and, if required, you can train students.</label>
                                                   
                                               </div>
                                           </div>
                                           
                                       </div>
                                       
                                      <div class="row">
                                           
                                          
                                            <div class="controls-row col-md-12">
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="music_hidustani" id="music_hidustani" <?php if(isset($_SESSION['a_music_hidustani']) && $_SESSION['a_music_hidustani'] == 'Y') { echo 'checked'; } ?> >
                                                      Music Hindustani 
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="dance_indian" id="dance_indian" <?php if(isset($_SESSION['a_dance_indian']) && $_SESSION['a_dance_indian'] == 'Y') { echo 'checked'; } ?>>
                                                      Dance Indian &/or western
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="art_designing" id="art_designing" <?php if(isset($_SESSION['a_art_designing']) && $_SESSION['a_art_designing'] == 'Y') { echo 'checked'; } ?>>
                                                      Art & Designing. including handicrafts 
                                                  </div>
                                                  
                                                </div>
                                            </div>
                                            
                                            <div class="controls-row col-md-12">
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="music_light" id="music_light" <?php if(isset($_SESSION['a_music_light']) && $_SESSION['a_music_light'] == 'Y') { echo 'checked'; } ?>>
                                                      Music Light
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="dance_classical" id="dance_classical" <?php if(isset($_SESSION['a_dance_classical']) && $_SESSION['a_dance_classical'] == 'Y') { echo 'checked'; } ?>>
                                                      Dance classical or folk
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="scouts" id="scouts" <?php if(isset($_SESSION['a_scouts']) && $_SESSION['a_scouts'] == 'Y') { echo 'checked'; } ?>>
                                                      Scouts
                                                  </div>
                                                  
                                                </div>
                                            </div>
                                            
                                            <div class="controls-row col-md-12">
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="photography" id="photography"  <?php if(isset($_SESSION['a_photography']) && $_SESSION['a_photography'] == 'Y') { echo 'checked'; } ?>>
                                                      Photography
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="cooking" id="cooking" <?php if(isset($_SESSION['a_cooking']) && $_SESSION['a_cooking'] == 'Y') { echo 'checked'; } ?>>
                                                      Cooking
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="drawing" id="drawing" <?php if(isset($_SESSION['a_drawing']) && $_SESSION['a_drawing'] == 'Y') { echo 'checked'; } ?>>
                                                      Drawing
                                                  </div>
                                                </div>
                                            </div>
                                            
                                            <div class="controls-row col-md-12">
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="knitting" id="knitting" <?php if(isset($_SESSION['a_knitting']) && $_SESSION['a_knitting'] == 'Y') { echo 'checked'; } ?>>
                                                      Knitting & darning
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="dramatics" id="dramatics" <?php if(isset($_SESSION['a_dramatics']) && $_SESSION['a_dramatics'] == 'Y') { echo 'checked'; } ?>>
                                                      Dramatics
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="painting" id="painting" <?php if(isset($_SESSION['a_painting']) && $_SESSION['a_painting'] == 'Y') { echo 'checked'; } ?>>
                                                      Painting
                                                  </div>
                                                </div>
                                            </div>
                                            
                                            
                                            <div class="controls-row col-md-12">
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="moral_science" id="moral_science" <?php if(isset($_SESSION['a_moral_science']) && $_SESSION['a_moral_science'] == 'Y') { echo 'checked'; } ?>>
                                                      Moral Science
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="doll_making" id="doll_making" <?php if(isset($_SESSION['a_doll_making']) && $_SESSION['a_doll_making'] == 'Y') { echo 'checked'; } ?>>
                                                      Doll Making
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="stamp_collection" id="stamp_collection" <?php if(isset($_SESSION['a_stamp_collection']) && $_SESSION['a_stamp_collection'] == 'Y') { echo 'checked'; } ?>>
                                                      Stamp Collection
                                                  </div>
                                                </div>
                                            </div>
                                            
                                            
                                            <div class="controls-row col-md-12">
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="quizzing" id="quizzing" <?php if(isset($_SESSION['a_quizzing']) && $_SESSION['a_quizzing'] == 'Y') { echo 'checked'; } ?>>
                                                      Quizzing
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="games_maths" id="games_maths" <?php if(isset($_SESSION['a_games_maths']) && $_SESSION['a_games_maths'] == 'Y') { echo 'checked'; } ?>>
                                                      Games on Maths
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="games_science" id="games_science" <?php if(isset($_SESSION['a_games_science']) && $_SESSION['a_games_science'] == 'Y') { echo 'checked'; } ?>>
                                                      Games on Science subjects
                                                  </div>
                                                </div>
                                            </div>
                                            
                                            
                                            <div class="controls-row col-md-12">
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="poetry_writing" id="poetry_writing" <?php if(isset($_SESSION['a_poetry_writing']) && $_SESSION['a_poetry_writing'] == 'Y') { echo 'checked'; } ?>>
                                                      Poetry writing
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="musical_instruments" id="musical_instruments" <?php if(isset($_SESSION['a_musical_instruments']) && $_SESSION['a_musical_instruments'] == 'Y') { echo 'checked'; } ?>>
                                                      Musical Instruments 
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="music_indian" id="music_indian" <?php if(isset($_SESSION['a_music_indian']) && $_SESSION['a_music_indian'] == 'Y') { echo 'checked'; } ?>>
                                                      Music-indian or western
                                                  </div>
                                                </div>
                                            </div>
                                            
                                            <div class="controls-row col-md-12">
                                                <div class="controls-row col-md-12" style="float:left"> 
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="martial_arts" id="martial_arts"  <?php if(isset($_SESSION['a_martial_arts']) && $_SESSION['a_martial_arts'] == 'Y') { echo 'checked'; } ?>>
                                                      Martial Arts
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="public_speaking" id="public_speaking" <?php if(isset($_SESSION['a_public_speaking']) && $_SESSION['a_public_speaking'] == 'Y') { echo 'checked'; } ?>>
                                                      Public Speaking
                                                  </div>
                                                  <div class="col-md-3">
                                                      <input type="checkbox" name="journalism" id="journalism" <?php if(isset($_SESSION['a_journalism']) && $_SESSION['a_journalism'] == 'Y') { echo 'checked'; } ?>>
                                                      Journalism
                                                  </div>
                                                </div>
                                            </div>
                                      </div>
                                      
                                      
                            </div>
                           </div> 
                           
                           
                           <div class="col-md-12">
                                  <div class="ms-panel">
                                      <div class="row">
                                          <div class="col-md-12">
                                          <div class="ms-panel-header">
                                                       <h5>Name & Address and Contact numbers of two References </h5>
                                          </div>
                                          </div>    
                                          <div class="col-md-6">
                                              <div class=" ms-panel">
                                                  
                                              <div class="controls-row">
                                                   <div class="row">
                                                       <label class="control-label col-md-5" style="padding-top:5px;">Name <span class="required">*</span></label>
                                                       <div class="controls col-md-7">
                                                        <input type="text" placeholder="" class="span6 m-wrap" name="ref_name" required style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_ref_name'])) { echo $_SESSION['a_ref_name']; } ?>">
                                                        
                                                       </div>
                                                   </div>
                                              </div>
                                              
                                              <div class="controls-row">
                                                   <div class="full-row">
                                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Residential Address<span class="required">*</span></label>
                                                       <div class="controls">
                                                         <textarea class="span6" name="res_address" id="res_address" style="width: 100%; height:70px; text-transform:uppercase"><?php if(isset($_SESSION['a_res_address'])) { echo $_SESSION['a_res_address']; } ?></textarea>
                                                       </div>
                                                   </div>
                                             </div>
                                             
                                             <div class="controls-row">
                                                   <div class="row">
                                                       <label class="control-label col-md-5" style="padding-top:5px;">Mobile No. <span class="required">*</span></label>
                                                       <div class="controls col-md-7">
                                                        <input type="text" placeholder="" class="span6 m-wrap" name="ref_mobile_no" required style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_ref_mobile_no'])) { echo $_SESSION['a_ref_mobile_no']; } ?>">
                                                        
                                                       </div>
                                                   </div>
                                              </div>
                                             
                                          </div>
                                          </div>
                                              
                                              
                                         <div class="col-md-6">
                                              <div class=" ms-panel">
                                                  
                                              <div class="controls-row">
                                                   <div class="row">
                                                       <label class="control-label col-md-5" style="padding-top:5px;">Name <span class="required">*</span></label>
                                                       <div class="controls col-md-7">
                                                        <input type="text" placeholder="" class="span6 m-wrap" name="ref_name1" required style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_ref_name1'])) { echo $_SESSION['a_ref_name1']; } ?>">
                                                        
                                                       </div>
                                                   </div>
                                                  
                                              </div>
                                              
                                              <div class="controls-row">
                                                   <div class="full-row">
                                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Residential Address<span class="required">*</span></label>
                                                       <div class="controls">
                                                         <textarea class="span6" name="res_address1" id="res_address1" style="width: 100%; height:70px; text-transform:uppercase"><?php if(isset($_SESSION['a_res_address1'])) { echo $_SESSION['a_res_address1']; } ?></textarea>
                                                       </div>
                                                   </div>
                                             </div>
                                             
                                             <div class="controls-row">
                                                   <div class="row">
                                                       <label class="control-label col-md-5" style="padding-top:5px;">Mobile No. <span class="required">*</span></label>
                                                       <div class="controls col-md-7">
                                                        <input type="text" placeholder="" class="span6 m-wrap" name="ref_mobile_no1" required style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_ref_mobile_no1'])) { echo $_SESSION['a_ref_mobile_no1']; } ?>">
                                                        
                                                       </div>
                                                   </div>
                                              </div>
                                             
                                          </div>
                                          </div>
                                              
                                      </div>
                                  </div>
                           </div>
                           
                           <div class="col-md-12">
                                  <div class="ms-panel">
                                    
                                       
                                      <div class="row">       
                                        <div class="controls-row col-md-12" >
                                           <div class="row">
                                               <label class="control-label col-md-12" style="padding-top:5px;">Date by when you can join the school.<span class="required">*</span></label>
                                               <div class="controls col-md-12">
                                                <input type="text" class="span6 m-wrap nospace" name="when_join" placeholder="" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_when_join'])) { echo $_SESSION['a_when_join']; } ?>" >
                                               </div>
                                           </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">       
                                        <div class="controls-row col-md-12" >
                                           <div class="row">
                                               <label class="control-label col-md-12" style="padding-top:5px;">Please write in brief why you consider youself eligible for the post <span class="required">*</span></label>
                                               <div class="controls col-md-12">
                                                <input type="text" class="span6 m-wrap nospace" name="why_eligible" placeholder="" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_why_eligible'])) { echo $_SESSION['a_why_eligible']; } ?>" >
                                               </div>
                                           </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">       
                                        <div class="controls-row col-md-12" >
                                           <div class="row">
                                               <label class="control-label col-md-12" style="padding-top:5px;">Any other Details the candidate would like to state <span class="required">*</span></label>
                                               <div class="controls col-md-12">
                                                <input type="text" class="span6 m-wrap nospace" name="other_details_state" placeholder="" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_other_details_state'])) { echo $_SESSION['a_other_details_state']; } ?>" >
                                               </div>
                                           </div>
                                        </div>
                                    </div>
                            </div>
                           </div>
                           
                             <div class="col-md-12">
                                  <div class="ms-panel">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Please attach a copy of last salary slip <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                         <input type="file" class="span6" name="photo" id="photo" onchange="preview_salary_slip();" <?php if(!isset($_SESSION['a_ImageStr']) && !empty($_SESSION['a_ImageStr'])) { echo 'required'; } ?>  />
                                         <div id="slip_image_preview">
                                           <?php
										     if(isset($_SESSION['a_ImageStr']) && !empty($_SESSION['a_ImageStr'])) {
												 ?>
                                                 <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageStr']; ?>" alt="">
                                                  <input type="hidden" name="val_photo" id="val_photo" value="<?php echo $_SESSION['a_ImageStr']; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                                   
                                </div>
                              </div>
                           
                           
                           
                             <div class="col-md-12">
                              <div class="controls-row">
                                  <div class="form-actions">
                                    
                                    <a style="padding: 0.5rem 1rem; max-width:150px; margin-bottom:20px;" href="<?php echo WB_URL.'tapplication?token='.$reqtoken.'&q=step3&applnk='.$applink_id; ?>" class="btn btn-warning col-md-4">Back</a>
                                    
                                    <input type="submit" value="Next" class="btn btn-blue col-md-4" style="background:green; max-width:150px; margin-bottom:20px; color:#fff;">
                                    
                                  </div>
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
        </div>
         <?php } ?>
         
         <?php if($action_type == 'step5') { 
		 
		 //get_application_details($_SESSION['new_appl_id']);
		 ?>
        
        <div class="page-middle">
            
            <div class="container">
		
        
            <div class="middle" style="border-bottom:0;">
                
                <ul class="nav-switcher">
                  <li class="active-green"><a href="#"><span class="num">01</span> <span class="tex">Terms and Conditions</span></a></li>
                  <li class="active-green"><a href="#"><span class="num">02</span> <span class="tex">Personal Details</span></a></li>
                  <li class="active-green"><a href="#"><span class="num">03</span> <span class="tex">Details of Experience</span></a></li>
                  <li class="active-green"><a href="#"><span class="num">04</span> <span class="tex">Other Details</span></a></li>
                  <li class="actives"><a href="#"><span class="num">05</span> <span class="tex">Preview</span></a></li>
                  <li class=""><a href="#"><span class="num">06</span> <span class="tex">Payment</span></a></li>
                  
                 
                  
                  
               </ul>
            </div>
        
        
        
        
        
	</div>
</div>
            
            <div class="page-middle">
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-panel  ms-panel">
                       <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageTApplication/' ?>" name="basic_form">
                           
                          <?php if(isset($_SESSION['update_appl_id']) && !empty($_SESSION['update_appl_id'])) { 
                                     if(isset($_SESSION['a_paid']) && $_SESSION['a_paid'] == 'Y') { ?>
                                         <input type="hidden" name="action" value="Application_Preview">
                                     <?php } else {  ?>
                                       <input type="hidden" name="action" value="Edit_Application">
                                     <?php } ?>
                          <?php } else { ?>  
                             <input type="hidden" name="action" value="Add_Application">
                          <?php } ?>
                            
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                       
                                <table class="preview">
                                     <tr>
                                      <th colspan="2">
                                          Preview
                                          
                                          
                                      </th>
                                      
                                     </tr>
                                     
                                     <?php 
                                          if(isset($_SESSION['a_paid']) && $_SESSION['a_paid'] == 'Y') {  ?>
                                          
                                           <tr>
                                             <td colspan="2" style="background:#0F0;">
                                                  <p style="margin-bottom:0px; color:#2d1717">Payment Paid</p>
                                             </td>
                                          </tr>   
                                            
                                     <?php } else { ?>
                                     
                                          <tr>
                                             <td colspan="2" style="background:#c30404;">
                                                  <p style="margin-bottom:0px; color:#e0e0e0">Payment Due</p>
                                             </td>
                                          </tr> 
                                     
                                     <?php } ?>
                                     
                                     <tr>
                                       <td>
                                          Salary Slip : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                           <?php
										     if(isset($_SESSION['a_ImageStr']) && !empty($_SESSION['a_ImageStr'])) {
												 ?>
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                       <td>
                                        
                                       </td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Applied for : </span> <?php echo $_SESSION['a_applied_for']; ?></td>
                                         <td><span>Subject : </span> <?php echo $_SESSION['a_subject']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Candidate's Name : </span> <?php echo $_SESSION['a_name']; ?></td>
                                         <td><span>Gender : </span> <?php echo $_SESSION['a_sex']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt"><span>D.O.B : </span> <?php 
										  $p_dob =  $_SESSION['a_dob_year'].'-'.$_SESSION['a_dob_month'].'-'.$_SESSION['a_dob_day'];
										  echo date('d M Y', strtotime($p_dob)); ?></td>
                                         <td class="alt"><span>Marital Status : </span> <?php echo $_SESSION['a_marital_status']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Mobile No. : </span> <?php echo $_SESSION['a_mobile_no']; ?></td>
                                         <td><span>Email Id : </span> <?php echo $_SESSION['a_email_id']; ?></td>
                                     </tr>
                                     
                                     
                                </table>
                                
                           <div class="controls-row">
                                  <div class="form-actions" style="margin-left:0px;">
                                    
                                    <?php if(isset($_SESSION['update_appl_id']) && !empty($_SESSION['update_appl_id'])) { 
									
										 if(isset($_SESSION['a_paid']) && $_SESSION['a_paid'] == 'Y') { ?>
										      <input type="submit" value="Print" name="acceptval" class="btn btn-blue" style="width:110px; margin-right:25px;">
										 <?php } else {  ?>
                              <p style="font-family:arial; color:#847f7f; font-size: 14px;">
                              <input type="checkbox" name="accept_terms" required />&nbsp;&nbsp;&nbsp;&nbsp;I have checked the final preview of my application. The details provided by me are true and authentic.
                              <br />
                              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;I shall not ask for any change to the details provided at a later date.
                              </p>
                                               <input type="submit" value="Submit & Continue" name="acceptval" class="btn btn-blue" style="background:green; max-width:175px; width:100% !important; margin-top:20px !important; margin-right:0px !important; margin-left:0px !important; margin-bottom:20px; color:#fff;">
                                               <a style="padding: 0.5rem 1rem; max-width:150px; margin-top:20px; width:100%; margin-bottom:20px;" href="<?php echo WB_URL.'tapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning">Edit</a>
                                         <?php } ?>   
                                         
                                   <?php } else { ?>         
                                   
                              
                             
                              
                              <p style="font-family:arial; color:#d20808; font-size: 14px;">
                             <span style="float:left; height:150px; width:25px;">  <input type="checkbox" name="accept_terms" required /> </span>I have checked the final preview of my application. The details provided by me are true and authentic.
                              <br />
                             I shall not ask for any change to the details provided at a later date.
                              </p>
                              
                             
                                      <div class="col-mds">
                              <div class="controls-row">
                                  <div class="form-actions col-md-12">
                                      <div class="row">
                                      <div class="col-md-4">
                                    <input type="submit" value="Submit & Continue" name="acceptval" class="btn btn-blue" style="background:green; max-width:175px; width:100% !important; margin-top:20px !important; margin-right:0px !important; margin-left:0px !important; margin-bottom:20px; color:#fff;">
                                    </div>
                                    <div class="col-md-4">
                                    <a style="padding: 0.5rem 1rem; max-width:150px; margin-top:20px; width:100%; margin-bottom:20px;" href="<?php echo WB_URL.'tapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning">Edit</a>
                                  </div>
                                  </div>
                                  </div> 
                              </div> 
                              </div> 
                                   <?php } ?>
                                    
                                
                                    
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
         <?php } ?>
         
    </section>

<?php 
get_view_footer();
?>