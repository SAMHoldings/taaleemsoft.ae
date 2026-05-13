<?php
get_teacher_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='vu' && $action_type !=='add' && $action_type !=='edit'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}

get_fin_year();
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
.error-inline
{
	color: #f00;
    margin-left: 190px;
    font-size: 14px;
	margin-top:3px;
}

/*.select2-container{
   display: none;
}*/

</style>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
    
</div>
    <h1>Profile</h1>
  </div>
             
             
             
          <?php if($action_type == 'vu') {
			  $tid = 1;
			  get_teacher_details($tid);
	      ?>
	      
<link href="https://fonts.googleapis.com/css?family=Raleway" rel="stylesheet">
<style>


#regForm {
  background-color: #ffffff;
    margin: 3px auto;
    font-family: Raleway;
    padding: 38px;
    width: 100%;
}

h1 {
  text-align: center;  
}

input {
  padding: 10px;
  width: 100%;
  font-size: 17px;
  font-family: Raleway;
  border: 1px solid #aaaaaa;
}

/* Mark input boxes that gets an error on validation: */
input.invalid {
  background-color: #ffdddd;
}

/* Hide all steps by default: */
.tab {
  display: none;
}

button {
  background-color: #04AA6D;
  color: #ffffff;
  border: none;
  padding: 10px 20px;
  font-size: 17px;
  font-family: Raleway;
  cursor: pointer;
}

button:hover {
  opacity: 0.8;
}

#prevBtn {
  background-color: #bbbbbb;
}

/* Make circles that indicate the steps of the form: */
.step {
  height: 40px;
    width: 206px;
    margin: 0 12px;
    background-color: #124ebb;
    border: none;
    border-radius: 3%;
    display: inline-block;
    opacity: 0.5;
    font-size: 12px;
    padding-top: 9px;
    color: #fff;
    position:relative;
}

.step:after{
    content:"";
    position:absolute;
    height:0;
    width:0;
    left:100%;
    top:0;
    border:20px dotted transparent;
    border-left: 20px dotted #124ebb;
}

.step.active {
  opacity: 1;
}

/* Mark the steps that are finished and valid: */
.step.finish {
  background-color: #04AA6D;
}
</style>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Teacher</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <!--<form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageTeacher/' ?>" name="basic_form">-->
                            <!--  <input type="hidden" name="action" value="Edit_Teacher">-->
                            <!--  <input type="hidden" name="tid" value="<?php echo $tid; ?>">-->
                              
                              
                            <!--  <div class="controls controls-row" style="margin-left:0px;">-->
                            <!--         <div class="span6">-->
                            <!--            <label class="control-label" style="padding-top:5px; margin-right:10px;"">User ID/PF No. <span class="red">*</span></label>-->
                                       
                            <!--            <input type="text" placeholder="" class="span6 m-wrap" name="pf_no" value="<?php echo $pf_no; ?>"> -->
                            <!--     		<span for="pf_no" generated="true" class="error-inline" id="error_pf" style="display:none;" ></span>-->
                                       
                            <!--         </div>    -->
                                     
                            <!--         <div class="span6">-->
                            <!--             <label class="control-label" style="padding-top:5px; margin-right:10px;"">Password <span class="red">*</span></label>-->
                            <!--             <input type="password" placeholder="" class="span6 m-wrap" name="password">-->
                            <!--             <span for="password" generated="true" class="error-inline" id="error_password" style="display:none;"></span>-->
                            <!--         </div>   -->
                            <!--  </div>-->
                              
                            <!--  <div class="controls controls-row" style="margin-left:0px;">-->
                            <!--          <div class="span6">-->
                            <!--            <label class="control-label" style="padding-top:5px; margin-right:10px;"">Name <span class="red">*</span></label>-->
                            <!--            <input type="text" placeholder="" class="span6 m-wrap" name="name" value="<?php echo $name; ?>">-->
                            <!--            <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>-->
                            <!--         </div>     -->
                                     
                            <!--         <div class="span6">-->
                            <!--            <label class="control-label" style="padding-top:5px; margin-right:10px;"">Gender <span class="red">*</span></label>-->
                            <!--            <label>-->
                            <!--              <input type="radio" name="gender" value="M" <?php if($gender == 'M') { echo 'checked="checked"'; } ?> />-->
                            <!--              Male-->
                            <!--            </label>-->
                            <!--            <label>-->
                                          
                            <!--            <input type="radio" name="gender" value="F" <?php if($gender == 'F') { echo 'checked="checked"'; } ?> />-->
                            <!--              Female-->
                            <!--            </label>-->
                            <!--            <span for="gender" generated="true" class="error-inline" id="error_gender" style="display:none;"></span>-->
                            <!--         </div>     -->
                            <!--  </div>-->
                              
                              
                            <!--  <div class="controls controls-row" style="margin-left:0px;">-->
                            <!--         <div class="span6">-->
                            <!--          <label class="control-label" style="padding-top:5px; margin-right:10px;">DOB <span class="red">*</span></label>-->
                            <!--            <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($dob)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($dob)); ?>" class="datepicker span5" name="dob">-->
                            <!--          <span for="dob" generated="true" class="error-inline" id="error_dob" style="display:none;"></span>  -->
                            <!--         </div>   -->
                                     
                            <!--         <div class="span6">-->
                            <!--          <label class="control-label" style="padding-top:5px; margin-right:10px;">DOJ <span class="red">*</span></label>-->
                            <!--            <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($doj)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($doj)); ?>" class="datepicker span5" name="doj">-->
                            <!--            <span for="doj" generated="true" class="error-inline" id="error_doj" style="display:none;"></span>-->
                            <!--         </div>   -->
                            <!--  </div>-->
                              
                              
                            <!--  <div class="controls controls-row" style="margin-left:0px;">-->
                            <!--          <div class="span6">-->
                            <!--            <label class="control-label" style="padding-top:5px; margin-right:10px;">Mobile No. <span class="red">*</span></label>-->
                            <!--            <input type="text" placeholder="" class="span6 m-wrap" name="mobile_no" value="<?php echo $mobile_no; ?>">-->
                            <!--            <span for="mobile_no" generated="true" class="error-inline" id="error_mobile" style="display:none;"></span>-->
                            <!--         </div>   -->
                            <!--         <div class="span6">-->
                            <!--            <label class="control-label" style="padding-top:5px; margin-right:10px;">Email Id <span class="red">*</span></label>-->
                            <!--            <input type="text" placeholder="" class="span6 m-wrap" name="email_id" value="<?php echo $email_id; ?>">-->
                            <!--            <span for="email_id" generated="true" class="error-inline" id="error_email" style="display:none;"></span>-->
                            <!--         </div>   -->
                            <!--  </div>-->
                              
                            <!--  <div class="controls controls-row" style="margin-left:0px;">-->
                            <!--          <div class="span6">-->
                            <!--          <label class="control-label" style="padding-top:5px; margin-right:10px;">Address</label>-->
                            <!--            <textarea class="span6" name="address" ><?php echo $address; ?></textarea>-->
                            <!--         </div>   -->
                            <!--         <div class="span6" style="margin-left:0px;">-->
                                     
                            <!--         </div>   -->
                            <!--  </div>-->
                              
                              
                            <!--  <div class="controls controls-row" style="margin-left:0px;">-->
                            <!--          <div class="span6">-->
                            <!--          <label class="control-label" style="padding-top:5px; margin-right:10px;">CAT</label>-->
                            <!--            <input type="text" placeholder="" class="span6 m-wrap" name="cat" value="<?php echo $cat; ?>">-->
                            <!--         </div>   -->
                            <!--  </div>-->
                              
                            <!--  <div class="controls controls-row" style="margin-left:0px;">-->
                            <!--          <div class="span6">-->
                            <!--          <label class="control-label" style="padding-top:5px; margin-right:10px;">UAN</label>-->
                            <!--            <input type="text" placeholder="" class="span6 m-wrap" name="uan" value="<?php echo $uan; ?>">-->
                            <!--         </div>   -->
                            <!--         <div class="span6">-->
                            <!--          <label class="control-label" style="padding-top:5px; margin-right:10px;">UID</label>-->
                            <!--            <input type="text" placeholder="" class="span6 m-wrap" name="uid" value="<?php echo $uid; ?>">-->
                            <!--         </div>   -->
                            <!--  </div>-->
                              
                            <!--  <div class="controls controls-row" style="margin-left:0px;">-->
                            <!--          <div class="span6">-->
                            <!--          <label class="control-label" style="padding-top:5px; margin-right:10px;">PAN No.</label>-->
                            <!--            <input type="text" placeholder="" class="span6 m-wrap" name="pan_no" value="<?php echo $pan_no; ?>">-->
                            <!--         </div>   -->
                            <!--         <div class="span6">-->
                            <!--          <label class="control-label" style="padding-top:5px; margin-right:10px;">BANK AC No.</label>-->
                            <!--            <input type="text" placeholder="" class="span6 m-wrap" name="ac_no" value="<?php echo $ac_no; ?>">-->
                            <!--         </div>   -->
                            <!--  </div>-->
                              
                            <!--  <div class="controls controls-row" style="margin-left:0px;">-->
                            <!--          <div class="span6">-->
                            <!--          <label class="control-label" style="padding-top:5px; margin-right:10px;">Bank Name</label>-->
                            <!--            <input type="text" placeholder="" class="span6 m-wrap" name="bank_name" value="<?php echo $bank_name; ?>">-->
                            <!--         </div>   -->
                            <!--         <div class="span6">-->
                            <!--          <label class="control-label" style="padding-top:5px; margin-right:10px;">IFSC Code</label>-->
                            <!--            <input type="text" placeholder="" class="span6 m-wrap" name="ifsc_code" value="<?php echo $ifsc_code; ?>">-->
                            <!--         </div>   -->
                            <!--  </div>-->
                              
                            <!--  <div class="controls controls-row" style="margin-left:0px;">-->
                            <!--          <div class="span6">-->
                            <!--            <label class="control-label" style="padding-top:5px; margin-right:10px;">Status</label>-->
                            <!--            <select name="status" style="width:220px;">-->
                            <!--                <option value="A" <?php if($status == "A") { echo 'selected="selected"'; } ?> >ACTIVE</option>-->
                            <!--                <option value="L" <?php if($status == "L") { echo 'selected="selected"'; } ?>>LEFT</option>-->
                            <!--            </select>-->
                            <!--         </div>   -->
                            <!--         <div class="span6">-->
                            <!--             <label class="control-label" style="padding-top:5px; margin-right:10px;">Type</label>-->
                            <!--             <select name="type" id="type" style="width:220px;" required>-->
                            <!--               <option value="S" <?php if($t_type == "S") { echo 'selected="selected"'; } ?>>--- Sr. Teacher ---</option>-->
                            <!--               <option value="T" <?php if($t_type == "T") { echo 'selected="selected"'; } ?>>--- Jr. Teacher ---</option>-->
                            <!--               <option value="N" <?php if($t_type == "N") { echo 'selected="selected"'; } ?>>--- Administration ---</option>-->
                            <!--            </select>-->
                            <!--         </div>  -->
                            <!--  </div>-->
                              
                            <!--  <div class="form-actions">-->
                            <!--    <input type="submit" value="Update" class="btn btn-success">-->
                            <!--  </div>-->
                            <!--</form>-->
                            
                            
                              <div style="text-align:center;margin-top:40px;">
                                <span class="step">Personal Details</span>
                                <span class="step">Qualification</span>
                                <span class="step">Experience</span>
                                <span class="step">Awards, Distinction and Prizes if any</span>
                                
                              </div>
                            
                             
                              <div class="tab">
                                  <form id="regForm" action="/action_page.php">
                                          <div class="controls controls-row" style="margin-left:0px;">
                                                 <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">Name of Teacher <span class="red">*</span></label>
                                                   
                                                    <input type="text" placeholder="" class="span6 m-wrap" name="pf_no" value="<?php echo $pf_no; ?>"> 
                                             		<span for="pf_no" generated="true" class="error-inline" id="error_pf" style="display:none;" ></span>
                                                   
                                                 </div>    
                                                 
                                                 <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">Gender <span class="red">*</span></label>
                                                    <label>
                                                      <input type="radio" name="gender" value="M" <?php if($gender == 'M') { echo 'checked="checked"'; } ?> />
                                                      Male
                                                    </label>
                                                    <label>
                                                      
                                                    <input type="radio" name="gender" value="F" <?php if($gender == 'F') { echo 'checked="checked"'; } ?> />
                                                      Female
                                                    </label>
                                                    <span for="gender" generated="true" class="error-inline" id="error_gender" style="display:none;"></span>
                                                 </div>     
                                          </div>
                                          
                                          <div class="controls controls-row" style="margin-left:0px;">
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">Mobile Number <span class="red">*</span></label>
                                                    <input type="text" placeholder="" class="span6 m-wrap" name="name" value="<?php echo $name; ?>">
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>     
                                                 
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">Alternate Mobile Number </label>
                                                    <input type="text" placeholder="" class="span6 m-wrap" name="name" value="<?php echo $name; ?>">
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>  
                                          </div>
                                          
                                          <div class="controls controls-row" style="margin-left:0px;">
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">Email ID <span class="red">*</span></label>
                                                    <input type="text" placeholder="" class="span6 m-wrap" name="name" value="<?php echo $name; ?>">
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>     
                                                 
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">Date of Birth </label>
                                                    <input type="text" placeholder="" class="span6 m-wrap" name="name" value="<?php echo $name; ?>">
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>  
                                          </div>
                                          
                                          <div class="controls controls-row" style="margin-left:0px;">
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">Father's Name <span class="red">*</span></label>
                                                    <input type="text" placeholder="" class="span6 m-wrap" name="name" value="<?php echo $name; ?>">
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>     
                                                 
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother's Name </label>
                                                    <input type="text" placeholder="" class="span6 m-wrap" name="name" value="<?php echo $name; ?>">
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>  
                                          </div>
                                          
                                          <div class="controls controls-row" style="margin-left:0px;">
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">Residential Address <span class="red">*</span></label>
                                                    <input type="text" placeholder="" class="span6 m-wrap" name="name" value="<?php echo $name; ?>">
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>     
                                                 
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">PAN Number </label>
                                                    <input type="text" placeholder="" class="span6 m-wrap" name="name" value="<?php echo $name; ?>">
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>  
                                          </div>
                                          
                                          <div class="controls controls-row" style="margin-left:0px;">
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">Bank Name <span class="red">*</span></label>
                                                    <input type="text" placeholder="" class="span6 m-wrap" name="name" value="<?php echo $name; ?>">
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>     
                                                 
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">Bank A/C Number </label>
                                                    <input type="text" placeholder="" class="span6 m-wrap" name="name" value="<?php echo $name; ?>">
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>  
                                          </div>
                                          
                                          <div class="controls controls-row" style="margin-left:0px;">
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">Bank Branch Name <span class="red">*</span></label>
                                                    <input type="text" placeholder="" class="span6 m-wrap" name="name" value="<?php echo $name; ?>">
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>     
                                                 
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">IFSC Code </label>
                                                    <input type="text" placeholder="" class="span6 m-wrap" name="name" value="<?php echo $name; ?>">
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>  
                                          </div>
                                          
                                          <div class="controls controls-row" style="margin-left:0px;">
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">Photo <span class="red">*</span></label>
                                                    <input type="file" placeholder="" class="span6 m-wrap" name="name" >
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>     
                                                 
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">Signature </label>
                                                    <input type="file" placeholder="" class="span6 m-wrap" name="name" >
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>  
                                          </div>
                                          
                                          <div class="controls controls-row" style="margin-left:0px;">
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">Aadhar Card <span class="red">*</span></label>
                                                    <input type="file" placeholder="" class="span6 m-wrap" name="name" >
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>     
                                                 
                                                  <div class="span6">
                                                    <label class="control-label" style="padding-top:5px; margin-right:10px;">PAN Card </label>
                                                    <input type="file" placeholder="" class="span6 m-wrap" name="name" >
                                                    <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                                 </div>  
                                          </div>
                                  </form>
                              </div>
                              <div class="tab">
                                  
                              </div>
                          
                              <div style="overflow:auto;">
                                <div style="float:right;">
                                  <button type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
                                  <button type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
                                </div>
                              </div>
                              <!-- Circles which indicates the steps of the form: -->
                              
                            </form>
                            
                            
                            
                          </div>
                        </div>
                      </div>
                    </div>
    
  				</div> 
  				

<script>
var currentTab = 0; // Current tab is set to be the first tab (0)
showTab(currentTab); // Display the current tab

function showTab(n) {
  // This function will display the specified tab of the form...
  var x = document.getElementsByClassName("tab");
  x[n].style.display = "block";
  //... and fix the Previous/Next buttons:
  if (n == 0) {
    document.getElementById("prevBtn").style.display = "none";
  } else {
    document.getElementById("prevBtn").style.display = "inline";
  }
  if (n == (x.length - 1)) {
    document.getElementById("nextBtn").innerHTML = "Submit";
  } else {
    document.getElementById("nextBtn").innerHTML = "Next";
  }
  //... and run a function that will display the correct step indicator:
  fixStepIndicator(n)
}

function nextPrev(n) {
  // This function will figure out which tab to display
  var x = document.getElementsByClassName("tab");
  // Exit the function if any field in the current tab is invalid:
  if (n == 1 && !validateForm()) return false;
  // Hide the current tab:
  x[currentTab].style.display = "none";
  // Increase or decrease the current tab by 1:
  currentTab = currentTab + n;
  // if you have reached the end of the form...
  if (currentTab >= x.length) {
    // ... the form gets submitted:
    document.getElementById("regForm").submit();
    return false;
  }
  // Otherwise, display the correct tab:
  showTab(currentTab);
}

function validateForm() {
  // This function deals with validation of the form fields
  var x, y, i, valid = true;
  x = document.getElementsByClassName("tab");
  y = x[currentTab].getElementsByTagName("input");
  // A loop that checks every input field in the current tab:
  for (i = 0; i < y.length; i++) {
    // If a field is empty...
    if (y[i].value == "") {
      // add an "invalid" class to the field:
      y[i].className += " invalid";
      // and set the current valid status to false
      valid = false;
    }
  }
  // If the valid status is true, mark the step as finished and valid:
  if (valid) {
    document.getElementsByClassName("step")[currentTab].className += " finish";
  }
  return valid; // return the valid status
}

function fixStepIndicator(n) {
  // This function removes the "active" class of all steps...
  var i, x = document.getElementsByClassName("step");
  for (i = 0; i < x.length; i++) {
    x[i].className = x[i].className.replace(" active", "");
  }
  //... and adds the "active" class on the current step:
  x[n].className += " active";
}
</script>
          
          <?php } ?>
          
</div>


<script>
function validateform()
{
	var pf_no = document.forms["basic_form"]["pf_no"].value;
	var password = document.forms["basic_form"]["password"].value;
	var name = document.forms["basic_form"]["name"].value;
	var gender = document.forms["basic_form"]["gender"].value;
	var dob = document.forms["basic_form"]["dob"].value;
	var doj = document.forms["basic_form"]["doj"].value;
	var mobile_no = document.forms["basic_form"]["mobile_no"].value;
	var email_id = document.forms["basic_form"]["email_id"].value;
	
	if(pf_no == '')
	{
		document.forms["basic_form"]["pf_no"].style.outline = 'solid 1px red';
		document.getElementById('error_pf').innerHTML  = "Please enter PF No.";
		document.getElementById('error_pf').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["pf_no"].style.outline = 'none';
		document.getElementById('error_pf').innerHTML  = "";
		document.getElementById('error_pf').style.display = 'none';
	}
	
	if(password == '')
	{
		document.forms["basic_form"]["password"].style.outline = 'solid 1px red';
		document.getElementById('error_password').innerHTML  = "Please enter Password.";
		document.getElementById('error_password').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["password"].style.outline = 'none';
		document.getElementById('error_password').innerHTML  = "";
		document.getElementById('error_password').style.display = 'none';
	}
	
	if(name == '')
	{
		document.forms["basic_form"]["name"].style.outline = 'solid 1px red';
		document.getElementById('error_name').innerHTML  = "Please enter Name.";
		document.getElementById('error_name').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["name"].style.outline = 'none';
		document.getElementById('error_name').innerHTML  = "";
		document.getElementById('error_name').style.display = 'none';
	}
	
	if(gender == '')
	{
		document.getElementById('error_gender').innerHTML  = "Please enter Gender.";
		document.getElementById('error_gender').style.display = 'inline-block';
	}
	else
	{
		document.getElementById('error_gender').innerHTML  = "";
		document.getElementById('error_gender').style.display = 'none';
	}
	
	if(dob == '')
	{
		document.forms["basic_form"]["dob"].style.outline = 'solid 1px red';
		document.getElementById('error_dob').innerHTML  = "Please enter DOB.";
		document.getElementById('error_dob').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["dob"].style.outline = 'none';
		document.getElementById('error_dob').innerHTML  = "";
		document.getElementById('error_dob').style.display = 'none';
	}
	
	if(doj == '')
	{
		document.forms["basic_form"]["doj"].style.outline = 'solid 1px red';
		document.getElementById('error_doj').innerHTML  = "Please enter DOJ.";
		document.getElementById('error_doj').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["doj"].style.outline = 'none';
		document.getElementById('error_doj').innerHTML  = "";
		document.getElementById('error_doj').style.display = 'none';
	}
	
	if(mobile_no == '')
	{
		document.forms["basic_form"]["mobile_no"].style.outline = 'solid 1px red';
		document.getElementById('error_mobile').innerHTML  = "Please enter Mobile No.";
		document.getElementById('error_mobile').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["mobile_no"].style.outline = 'none';
		document.getElementById('error_mobile').innerHTML  = "";
		document.getElementById('error_mobile').style.display = 'none';
	}
	
	if(email_id == '')
	{
		document.forms["basic_form"]["email_id"].style.outline = 'solid 1px red';
		document.getElementById('error_email').innerHTML  = "Please enter Mobile No.";
		document.getElementById('error_email').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["email_id"].style.outline = 'none';
		document.getElementById('error_email').innerHTML  = "";
		document.getElementById('error_email').style.display = 'none';
	}
	
	if(pf_no == '' || password == '' || name == '' || gender == '' || dob == '' || doj == '' || mobile_no == '' || email_id == '')
	{
		return false;
	}
	
	
	
}
</script>

<?php 
get_teacher_footer();
?>