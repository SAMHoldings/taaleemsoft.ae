<?php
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
	 
	 $("#stdsearch").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#div_sectionsearch'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section_rpt&std_id='+std_id;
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



<!--<script>-->
<!--$(document).ready(function() {-->
<!--	$(document).keydown(function(e){-->
<!--    if(e.which === 123){-->
<!--       return false;-->
<!--    }-->
<!--});-->

<!--document.onkeydown = function(e) {-->
<!--if(event.keyCode == 123) {-->
<!--return false;-->
<!--}-->
<!--if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)){-->
<!--return false;-->
<!--}-->
<!--if(e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)){-->
<!--return false;-->
<!--}-->
<!--if(e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)){-->
<!--return false;-->
<!--}-->
<!--}-->

<!--$(document).bind("contextmenu",function(e) { -->
<!--	e.preventDefault();-->
 
<!--});-->
	
<!--});-->
<!--</script>-->

<script>
$(document).ready(function() {
	$('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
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
        <h5>Student Information Collection Form</h5>
        </div>
        
  
        <style>
            p
            {
                margin-bottom:8px;
            }
            .controls-row .row
            {
                margin-left: 10px;
            }
            .pcheckbox
            {
                margin-bottom:5px;
            }
        </style>


<div class="page-middle">
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                    
                            <?php
							  get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
							
						<?php if(isset($_REQUEST['q']) && $_REQUEST['q'] == 'success') { ?>	
						   <div class="form-panel" style="text-align:center">
						      <h2>Your Information has been submitted successfully</h2>
						   </div>     
						<?php } else { ?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal row" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageStudentInformationCollectionForm/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Information">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                            
                            
                            <!--<div class="col-md-12">-->
                            <!--    <div class=" ms-panel" style="padding-bottom:5px;">-->
                            <!--     <p style="margin-bottom: 5px; font-size:12px; color:#f00">Note : In case of single parent the same number to be entered.</p>-->
                            <!--     </div>-->
                            <!--    </div>-->
                            
                            <div class="col-md-12">
                              <div class=" ms-panel">
                                  <div class="ms-panel-header">
                                       <h5>Student's Information</h5>
                                  </div>
                                      
                                      <div class="controls-row">
                                           <div class="row">
                                               <div class="col-md-6">
                                                   <div class="row">
                                                       <label class="control-label col-md-5" style="padding-top:5px;">Class <span class="required">*</span></label>
                                                       <div class="controls col-md-7">
                                                         <select name="std" id="std" style="width:220px;">
                                                            <option value="" selected="selected">--- Select One ---</option>
                                                            <?php
                                                              get_std();
                                                              while($row_std = mysqli_fetch_array($getstd)) {
                                                            ?>
                                                             <option value="<?php echo $row_std['id'] ?>"><?php echo $row_std['name'] ?></option>
                                                             <?php } ?>
                                                        </select>
                                                       </div>
                                                  </div>
                                               </div>
                                               
                                               <div class="col-md-6">
                                                   <div class="row">
                                                       <label class="control-label col-md-5" style="padding-top:5px;">Section <span class="required">*</span></label>
                                                       <div class="controls col-md-7">
                                                         <span id="div_section">
                                                            <select name="section" id="section" style="width:220px;">
                                                                <option value="" selected="selected">--- Select One ---</option>
                                                            </select>
                                                         </span>
                                                       </div>
                                                  </div>
                                               </div>
                                           </div>
                                           
                                      </div>
                                  
                                      <div class="controls-row">
                                           <div class="row">
                                               <div class="col-md-6">
                                                   <div class="row">
                                                       <label class="control-label col-md-5" style="padding-top:5px;">Student's Name <span class="required">*</span></label>
                                                       <div class="controls col-md-7">
                                                        
                                                        <input type="text" class="span6 m-wrap nospace" name="student_name" placeholder="Name of Student" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_student_name'])) { echo $_SESSION['a_student_name']; } ?>" required>
                                                       </div>
                                                  </div>
                                               </div>
                                               
                                               <div class="col-md-6">
                                                   <div class="row">
                                                       <label class="control-label col-md-5" style="padding-top:5px;">Gender <span class="required">*</span></label>
                                                       <div class="controls col-md-7">
                                                        
                                                            <label class="control-radio">
                                                              <input type="radio" required name="sex" value="Boy" <?php if(isset($_SESSION['a_sex']) && !empty($_SESSION['a_sex'])) { if($_SESSION['a_sex'] == 'Boy') { echo 'checked="checked"'; }  } ?>    />
                                                              Boy
                                                            </label>
                                                            <label class="control-radio">
                                                            <input type="radio" required name="sex" value="Girl" <?php if(isset($_SESSION['a_sex'])) { if($_SESSION['a_sex'] == 'Girl') { echo 'checked="checked"'; }  } ?> />
                                                              Girl
                                                            </label>
                                                       </div>
                                                  </div>
                                               </div>
                                           </div>
                                           
                                      </div>
                                      
                                      
                                      
                                      <div class="controls-row">
                                           <div class="row">
                                               <div class="col-md-6">
                                                   <div class="row">
                                                       <label class="control-label col-md-5" style="padding-top:5px;">Admission Number <span class="required">*</span></label>
                                                       <div class="controls col-md-7">
                                                        
                                                        <input type="text" class="span6 m-wrap nospace" name="admission_no" placeholder="Admission Number" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_admission_no'])) { echo $_SESSION['a_admission_no']; } ?>" required>
                                                       </div>
                                                  </div>
                                               </div>
                                               
                                               <div class="col-md-6">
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
                                                               <?php for($i=2004;$i<=2022;$i++) { ?>
                                                                   <option value="<?php echo $i; ?>" <?php if(isset($_SESSION['a_dob_year'])) { if($_SESSION['a_dob_year'] == $i) { echo 'selected="selected"'; } } ?>><?php echo $i; ?></option>
                                                               <?php } ?>
                                                           </select>
                                                           <!--dd-mm-yyyy-->
                                                       </div>
                                                   </div>
                                               </div>
                                           </div>
                                           
                                      </div>
                                      
                                      
                                      <div class="controls-row">
                                           <div class="row">
                                               <div class="col-md-6">
                                                   <div class="row">
                                                       <label class="control-label col-md-5" style="padding-top:5px;">Religion </label>
                                                       <div class="controls col-md-7">
                                                         <select name="religion" id="religion"  style="width:220px;">
                                                            <option value="" selected="selected">--- Select One ---</option>
                                                            <?php
                                                              get_religion();
                                                              while($row_religion = mysqli_fetch_array($getreligion)) {
                                                            ?>
                                                             <option value="<?php echo $row_religion['id'] ?>"><?php echo $row_religion['name'] ?></option>
                                                             <?php } ?>
                                                        </select>
                                                       </div>
                                                  </div>
                                               </div>
                                               
                                               <div class="col-md-6">
                                                   <div class="row">
                                                       <label class="control-label col-md-5" style="padding-top:5px;">Caste </label>
                                                       <div class="controls col-md-7">
                                                         <span id="div_section">
                                                            <select name="caste" id="caste" style="width:220px;">
                                                                <option value="" selected="selected">--- Select One ---</option>
                                                                <?php
                                                              
                                                                  get_caste();
                                                                  while($row_caste = mysqli_fetch_array($getcaste)) {
                                                                 ?>
                                                                 <option value="<?php echo $row_caste['id'] ?>"><?php echo $row_caste['name'] ?></option>
                                                                 <?php } ?>
                                                            </select>
                                                         </span>
                                                       </div>
                                                  </div>
                                               </div>
                                           </div>
                                           
                                      </div>
                                      
                                      
                                      <div class="controls-row">
                                           <div class="row">
                                               <div class="col-md-6">
                                                   <div class="row">
                                                       <label class="control-label col-md-5" style="padding-top:5px;">Aadhar Number <span class="required">*</span></label>
                                                       <div class="controls col-md-7">
                                                        
                                                        <input type="text" class="span6 m-wrap nospace numbersOnly" name="aadhar_no" maxlength="12" placeholder="Aadhar Number" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_aadhar_no'])) { echo $_SESSION['a_aadhar_no']; } ?>" required>
                                                       </div>
                                                  </div>
                                               </div>
                                               
                                              
                                           </div>
                                           
                                      </div>
                                 
                                  
                                  
                                  
                              </div>
                              </div>
                            
                                <div class="col-md-6">
                              <div class=" ms-panel">
                                  <div class="ms-panel-header">
                                       <h5>Father's Information</h5>
                                  </div>
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Father's Name <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                        
                                        <input type="text" class="span6 m-wrap nospace" name="father_name" placeholder="Father's Name" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_father_name'])) { echo $_SESSION['a_father_name']; } ?>" required>
                                        
                                       </div>
                                   </div>
                                   
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Father's Mobile No. <span class="required">*</span> <span class="help-inline small">[Mobile no. must be 10 digit]</span></label>
                                       <div class="controls col-md-7">
                                         <input type="text" placeholder="" class="span6 m-wrap numbersOnly" name="mobile_no" maxlength="10" pattern="[0-9]{10}" style="margin-right:5px; width:100%" required value="<?php if(isset($_SESSION['a_mobile_no'])) { echo $_SESSION['a_mobile_no']; } ?>">
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Father's Email Id </label>
                                       <div class="controls col-md-7">
                                          <input type="email" placeholder="" class="span6 m-wrap" name="email_id" style="width:100%;" value="<?php if(isset($_SESSION['a_email_id'])) { echo $_SESSION['a_email_id']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              </div>
                              </div>
                                <div class="col-md-6">
                              <div class=" ms-panel">
                                  <div class="ms-panel-header">
                                       <h5>Mother's Information</h5>
                                  </div>
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Mother's Name <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                         <!--<input type="text" placeholder="" class="span6 m-wrap" name="mother_name" required style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_name'])) { echo $_SESSION['a_mother_name']; } ?>">-->
                                         
                                         <input type="text" class="span6 m-wrap nospace" name="mother_name" placeholder="Mother's Name" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_mother_name'])) { echo $_SESSION['a_mother_name']; } ?>" required>
                                       
                                       </div>
                                   </div>
                                   
                              </div>
                              
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Mother's Mobile No. <span class="required">*</span><span class="help-inline small">[Mobile no. must be 10 digit]</span></label>
                                       <div class="controls col-md-7">
                                         <input type="text" placeholder="" class="span6 m-wrap numbersOnly" name="m_mobile_no" maxlength="10" pattern="[0-9]{10}" required style="margin-right:5px; width:100%" value="<?php if(isset($_SESSION['a_m_mobile_no'])) { echo $_SESSION['a_m_mobile_no']; } ?>">
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Mother's Email Id </label>
                                       <div class="controls col-md-7">
                                          <input type="email" placeholder="" class="span6 m-wrap" name="m_email_id" style="width:100%;" value="<?php if(isset($_SESSION['a_m_email_id'])) { echo $_SESSION['a_m_email_id']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              </div>
                              </div>
                                <div class="col-md-6">
                              <div class=" ms-panel">
                                 
                              
                              
                                      <div class="controls-row">
                                           <div class="full-row">
                                               <label class="control-label" style="padding-top:5px; margin-right:10px;"> Full Address<span class="required">*</span></label>
                                               <div class="controls">
                                                 <textarea class="span6" name="address" required id="address" style="width: 100%; height:70px; text-transform:uppercase"><?php if(isset($_SESSION['a_address'])) { echo $_SESSION['a_address']; } ?></textarea>
                                               </div>
                                           </div>
                                     </div>
                              </div>
                              </div>
                                <div class="col-md-6">
                              
                                </div>
                              
                             
                              
                              
                                
                              
                                <div class="col-md-12">
                              <div class="controls-row">
                                  <div class="form-actions">
                                    
                                    <input type="submit" value="Submit" class="btn btn-blue col-md-4" style="background:green; max-width:150px; margin-bottom:20px; color:#fff;">
                                    
                                  </div>
                              </div> 
                              </div> 
                            </form>
                            </div>
                        <?php } ?>    
                        </div>
            </div>
        </div>
        </div>
        
         
    </section>

<?php 
get_view_footer();
?>