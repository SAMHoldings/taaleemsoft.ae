<?php
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'');
	exit();	
}
get_s_view_header();
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>


function preview_student_image() 
{
	var fileInput = document.getElementById('photo');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("photo").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#student_image_preview').html("<img width='220' height='240' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
    }
}


</script>



<!--<script>
$(document).ready(function() {
	$(document).keydown(function(e){
    if(e.which === 123){
       return false;
    }
});

document.onkeydown = function(e) {
if(event.keyCode == 123) {
return false;
}
if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)){
return false;
}
if(e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)){
return false;
}
if(e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)){
return false;
}
}

$(document).bind("contextmenu",function(e) { 
	e.preventDefault();
 
});
	
});
</script>-->

<script>
$(document).ready(function() {
	$('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});
	
$("#address").bind("paste", function(e){
    if(event.keyCode == 39) {
		event.keyCode = 0;
		return false;
	}
} );

});

function checkChars() {
	if(event.keyCode == 39) {
		event.keyCode = 0;
		return false;
	}
}
</script>



<style>
body{
  background:#f9f9f9;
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
.form-module input {
  outline: none;
  display: block;
  width: 85%;
  border: 1px solid #d9d9d9;
  margin: 8px 0 20px 0px;
  float:left;
  padding: 10px 15px;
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

.form-module textarea {
  outline: none;
  display: block;
  width: 85%;
  border: 1px solid #d9d9d9;
  margin: 8px 0 20px 0px;
  float:left;
  padding: 10px 15px;
  border-radius: 0px 3px 3px 0px;
  box-sizing: border-box;
  font-wieght: 400;
  -webkit-transition: 0.3s ease;
  transition: 0.3s ease;
  color:#000;
}

.controls-row textarea {
    background-color: #fff;
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 5px 5px;
    font-size: 12px;
    line-height: 20px;
    color: #555;
}

.controls-row .controls {
    float: left;
    margin-left: 10px;
    padding-top: 5px;
	color:#000;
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
.row{
display:block;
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
@media (max-width: 992px) {
.col-md-12{
float:left;
width:100%;
padding:0px;
}
.col-md-3{
float:left;
width:100%;
padding:0px;
}
.col-md-4{
float:left;
width:100%;
padding:0px;
}
.col-md-5{
float:left;
width:100%;
padding:0px;
}
.page-container {
    background: #fff;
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
    width: 95% !important;
    margin-bottom: 10px;
    margin-top: 20px !important;
    float: left;
    margin-right: 0px !important;
    margin-left: 15px !important;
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

.controls-row input {
    border: 1px solid #69adda;
	background-color: #fff;
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 5px 5px;
    font-size: 14px;
    line-height: 20px;
    color: #555;
}

.controls-row select {
    border: 1px solid #69adda;
	background-color: #fff;
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 5px 5px;
    font-size: 14px;
    line-height: 20px;
    color: #555;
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
	background: #fff; 
    padding:12px 15px;
    margin-bottom: 10px;
    background-color: #f1f1f1;
    box-shadow: 0 2px 4px 0 rgba(0,0,0,0.16),0 2px 10px 0 rgba(0,0,0,0.12)!important;
}

</style>

<script type="text/javascript" language="javascript">

</script>

<section class="page-container cf">
       
        <div class="container">
        <h5></h5>
        </div>
        
            
             <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                        <div class="row">
          
               <div class="col-md-12">
                            <?php
							  get_student_details($_SESSION['student_id']);
							?>
                          <p style="font-family: Arial, Helvetica, sans-serif; font-size: 13px; margin: 0px auto; text-align: center; color: #ff0303; font-weight: bold; margin-bottom: 10px;" >Please upload the photograph in school uniform with image size (4" X 6") and file size has to be between 100 KB and 500 KB and the extension of image should be .jpeg/.jpg</p>
                          
                         <!-- <p style="font-family: Arial, Helvetica, sans-serif; font-size: 13px; margin: 0px auto; text-align: center; color: #ff7d03; font-weight: bold; margin-bottom: 10px;" >The Image Dimension</p>
                          
                          <p style="font-family: Arial, Helvetica, sans-serif; font-size: 13px; margin: 0px auto; text-align: center; color: #ff7d03; font-weight: bold; margin-bottom: 10px;" >School Uniform</p>
                          
                          <p style="font-family: Arial, Helvetica, sans-serif; font-size: 13px; margin: 0px auto; text-align: center; color: #ff7d03; font-weight: bold; margin-bottom: 10px;" >Please enter Correct Details</p>-->
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageStudentPortal/' ?>" name="basic_form" onsubmit="return validateform();">
                            <input type="hidden" name="action" value="Update_Info">
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Admission No.</label>
                                       <div class="controls">
                                           <?php echo $admission_no;  ?>
                                         </div>
                                    </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Student's Name</label>
                                       <div class="controls">
                                           <?php echo $student_name;  ?>
                                         </div>
                                    </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Class</label>
                                       <div class="controls">
                                           <?php 
										   get_std_details($std_id);
										   echo $std_name;  
										   get_section_details($section_id);
										   echo " '".$section_name."'";  
										   ?>
                                         </div>
                                    </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Reg. Mobile No.</label>
                                       <div class="controls">
                                           <?php echo $mobile_no;  ?>
                                         </div>
                                    </div>
                              </div>
                              
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Student's Photo <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="photo" id="photo" onchange="preview_student_image();" <?php if(!isset($photo) || empty($photo)) { echo 'required'; } ?>  />
                                         <div id="student_image_preview">
                                           <?php
										     if(isset($photo) && !empty($photo)) {
												 ?>
                                                 <img width="220" height="240" src="<?php echo WB_UPLOAD_PICS_URL.''.$photo; ?>" alt="">
                                                  <input type="hidden" name="val_photo" id="val_photo" value="<?php echo $photo; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                                   
                                   <div class="half-row">
                                      <img width="220" height="240" style="margin-left: 175px; margin-top:35px;" src="<?php echo WB_STYLE_URL.'images/sample_ph.jpg'; ?>" alt="">
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Blood Group<span class="required">*</span></label>
                                       <div class="controls">
                                        
                                         <select name="blood_group" class="span6" style="width:192px;">
                                            <option value="">--- Select One ---</option>
                                            <option value="A+" <?php if($blood_group == "A+") { echo 'selected="selected"'; }  ?>>A+</option>
                                            <option value="A-" <?php if($blood_group == "A-") { echo 'selected="selected"'; }  ?>>A-</option>
                                            <option value="B+" <?php if($blood_group == "B+") { echo 'selected="selected"'; }  ?>>B+</option>
                                            <option value="B-" <?php if($blood_group == "B-") { echo 'selected="selected"'; }  ?>>B-</option>
                                            <option value="AB+" <?php if($blood_group == "AB+") { echo 'selected="selected"'; }  ?>>AB+</option>
                                            <option value="AB-" <?php if($blood_group == "AB-") { echo 'selected="selected"'; }  ?>>AB-</option>
                                            <option value="O+" <?php if($blood_group == "O+") { echo 'selected="selected"'; }  ?>>O+</option>
                                            <option value="O-" <?php if($blood_group == "O-") { echo 'selected="selected"'; }  ?>>O-</option>
                                        </select>
                                       </div>
                                   </div>
                                   
                                   <div class="half-row">
                                       
                                       
                                   </div>
                              </div>
                              
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Alternate Mobile No.<span class="required">*</span></label>
                                       <div class="controls">
                                         <input required type="text" maxlength="10" class="span6 numbersOnly" name="alternate_mobile" id="alternate_mobile" value="<?php echo $mobile_no_2; ?>"  />
                                       </div>
                                   </div>
                                   
                                   <div class="half-row">
                                       
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Adddress (up to 70 characters)<span class="required">*</span></label>
                                       <div class="controls">
                                        
                                         <textarea required name="address" maxlength="70" class="span6" style="width:375px; height:90px;" id="address" onkeypress="return checkChars();" onpaste="return checkChars()"><?php echo $res_address; ?></textarea>
                                         
                                       </div>
                                   </div>
                                   
                                   <div class="half-row">
                                       
                                       
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Email Id</label>
                                       <div class="controls">
                                         <input type="text" class="span6" name="email_id" id="email_id" value="<?php echo $email_id; ?>"  />
                                       </div>
                                   </div>
                                   
                                   <div class="half-row">
                                       
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Aadhar No.</label>
                                       <div class="controls">
                                         <input type="text" class="span6" name="aadhar_no" id="aadhar_no" value="<?php echo $aadhar_no; ?>"  />
                                       </div>
                                   </div>
                                   
                                   <div class="half-row">
                                       
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                  <div class="form-actions">
                                   
                                    <input type="submit" name="submit" value="Submit" class="btn btn-blue" style="width:110px; margin-right:25px;">
                                    
                                  </div>
                              </div> 
                            </form>
                         
                </div>
              
         
          
						</div>
                    </div>
                </div>
            </div>
        </div>
        
<script type="text/javascript">
function validateform() {

   var photo = document.getElementById('photo'); 
   
   if (!photo) {
        alert("couldn't find the fileinput");
        return false;
    }  
	
	var val_photo = '';
	if(document.getElementById('val_photo'))
	{
		val_photo = document.getElementById('val_photo').value;
	}
		
	if(val_photo == '')
	{	
	   if(photo.value == '')
		   {
			   alert("Please upload Photo");
			   return false;
		   }
	}
    
	var photo_file = photo.files[0];
	if(parseFloat(photo_file.size) < 100000 || parseFloat(photo_file.size) > 500000)
	{
		alert("Student Image Size has to be between 100 KB and 500 KB.");
        return false;
	}
	
}
</script>
        
         
</section>

<?php 
get_s_view_footer();
?>