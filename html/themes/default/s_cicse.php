<?php
get_p_header();
get_p_sidebar();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='succ' && $action_type !=='accept'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

$student_id = $_SESSION['student_id'];
get_student_details($student_id);

get_student_cisce_details($student_uidno);
?>


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
	 $("#change_request").change(function() {
		if ($('#change_request').is(':checked')) {
			$('#change_data').show();
			$('button[type="submit"]').html('Submit Request');
		}
		else
		{
			$('#change_data').hide();
			$('button[type="submit"]').html('Submit');
		}
     });		
});


function validateform() {
   
 
   var opt_sub = $('input[name="optional_subject"]:checked').val();
   var gender = $('input[name="gender"]:checked').val();
   
  
   var candidate_name = document.getElementById('candidate_name'); 
   var dob_day = document.getElementById('dob_day'); 
   var dob_month = document.getElementById('dob_month'); 
   var dob_year = document.getElementById('dob_year'); 
   
   var mother_name = document.getElementById('mother_name'); 
   var father_name = document.getElementById('father_name'); 
   
   var CasteID = document.getElementById('caste'); 
   
   var image = document.getElementById('image');
   var signature = document.getElementById('signature');
   
    if (!image) {
        alert("could not find the fileinput");
        return false;
    } 
   
   var val_image = '';
	if(document.getElementById('val_image'))
	{
		val_image = document.getElementById('val_image').value;
	}
	
  if (!signature) {
        alert("could not find the fileinput");
        return false;
    } 	
	
   var val_signature = '';
	if(document.getElementById('val_signature'))
	{
		val_signature = document.getElementById('val_signature').value;
	}
	
   
   var casteimage = document.getElementById('casteimage');
   
   if (!casteimage) {
        alert("could not find the fileinput");
        return false;
    } 
    
	var val_casteimage = '';
	if(document.getElementById('val_casteimage'))
	{
		val_casteimage = document.getElementById('val_casteimage').value;
	}

   if(opt_sub == '' || opt_sub == undefined)
   {
	   alert("Please choose Optional Subject");
	   return false;
   }
   
   
   if(candidate_name.value == '')
   {
	   alert("Please enter Name of Candidate");
	   return false;
   }
   
   if(gender == '' || gender == undefined)
   {
	   alert("Please choose gender");
	   return false;
   }
   
   if(dob_day.value == '')
   {
	   alert("Please enter Date of Birth");
	   return false;
   }
   if(dob_month.value == '')
   {
	   alert("Please enter Date of Birth");
	   return false;
   }
   if(dob_year.value == '')
   {
	   alert("Please enter Date of Birth");
	   return false;
   }
   
   if(mother_name.value == '')
   {
	   alert("Please enter Mother Name");
	   return false;
   }
   if(father_name.value == '')
   {
	   alert("Please enter Father Name");
	   return false;
   }

   
   if(CasteID.value != 2)	
   {
	  if($('#accept_caste').prop("checked") == false){
		  if(val_casteimage == '')
		  {
		   if(casteimage.value == '')
		   {
			   alert("Please upload Caste Certificate");
			   return false;
		   }
		  }
	  }
   }
	
	
	var image_file = image.files[0];
	if(parseFloat(image_file.size) > 120000)
	{
		alert("Candidate Photo should be less than 120 KB.");
        return false;
	}
	
	var signature_file = signature.files[0];
	if(parseFloat(signature_file.size) > 50000)
	{
		alert("Signature Size should be less than 50 KB.");
        return false;
	}
	
	var casteimage_file = casteimage.files[0];
	if(parseFloat(casteimage_file.size) > 120000)
	{
		alert("Caste Image Size should be less than 120 KB.");
        return false;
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
});
</script>

<style>
.red_lbl
{
	color:#F00;
}
</style>

<?php if($action_type == 'succ') { ?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
     
    </section>
    
    
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              
            </div>
            
            
            <form class="form-horizontal">  
              <div class="box-body">
               <div class="col-md-12">
                 <div class="row">
                    <div class="box-body">
                      
                      
                      
                      <div class="col-md-12">
                      <p style="font-size:18px; color:#0b900b; text-align: center;">
                      <?php
					   
					    if($_SESSION['cicse_reg_ins'] == "Y")
						{
							echo 'Your request for change will be scrutinized and if genuine the necessary correction will be made.';
						} 
						else if($_SESSION['cicse_reg_ins'] == "N")
						{ 
							echo 'Your form is successfully submitted. Thank You';
						}
						
						$_SESSION['cicse_reg_ins'] = '';
					  
					  ?>
                      

</p>
                      
                      </div>
                      
                      
                    </div>  
                 </div>
               </div>
              </div> 
           </form>   
           
           
          </div>
          <!-- /.box -->
          
          

        </div>
        <!--/.col (left) -->
       
      </div>
      <!-- /.row -->
    </section>
    
</div>					

<?php } ?>


<?php if($action_type == 'accept') { ?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
     
    </section>
    
    
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title" style="text-align:center"><center>Instructions to Candidates regarding checking of personal details</h3><br/>
              <!--<h4 class="box-title" style="font-size:14px;">Registration Form for Candidates currently in Class IX of the ICSE course taking ICSE 2022 Examination</h4>-->
            </div>
            
            
            <form class="form-horizontal">  
              <div class="box-body">
               <div class="col-md-12">
                 <div class="row">
                    <div class="box-body">
                      
                      
                      
                      <div class="col-md-12">
                      <p>
Dear Candidates,<br/><br/>

You are requested to carefully check the details submitted by you during the registration for ICSE 2021
which was done in the year 2019.<br/><br/>

Candidates may submit requests for correcting mistakes made while entering their details. Only genuine
clerical errors like spelling mistakes or inadvertant missing out of the surname or middle name will be considered.<br/><br/>

Request for change in date of Birth will not be considered unless it does not match with the school records.<br/><br/>

Any request for change in the caste will be considered only if there is a supporting caste certificate uploaded.

</p>
                      
                      </div>
                      
                      
                    </div>  
                 </div>
               </div>
              </div> 
           </form>   
           
           <form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'users/manageSCICSE/' ?>">
             <input type="hidden" name="action" value="Aceept_Details">  
             <input type="hidden" name="reqtoken" value="<?php echo $reqtoken; ?>">
              <div class="box-body">
               <div class="col-md-12">
                 <div class="row">
                    
                     <p style="color:#000; font-size: 16px; margin-left:15px">
                           <span style="float:left; height:15px; width:25px;">  <input type="checkbox" name="accept_terms" required /> </span>I have read and understood the above instructions<br/>
                     </p>
                     
                     
                              
                 </div>
               </div>
              </div>   
              
              <!-- /.box-body -->
              <div class="box-footer">
               
                <button type="submit" class="btn btn-info pull-right">Continue</button>
              </div>
              <!-- /.box-footer -->
            </form>
          </div>
          <!-- /.box -->
          
          

        </div>
        <!--/.col (left) -->
       
      </div>
      <!-- /.row -->
    </section>
    
</div>					

<?php } ?>

<?php if($action_type == 'view') { ?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Verification for ISC/ICSE Registration Data
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#"> Verification for ISC/ICSE Registration Data</a></li>
      </ol>
    </section>
    
    
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Preview</h3><br/>
              <!--<h4 class="box-title" style="font-size:14px;">Registration Form for Candidates currently in Class IX of the ICSE course taking ICSE 2022 Examination</h4>-->
            </div>
            
            
            <form class="form-horizontal">  
              <div class="box-body">
               <div class="col-md-12">
                 <div class="row">
                    <div class="box-body">
                      
                      
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Candidate's Name</label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control" readonly="readonly" name="candidate_name" id="candidate_name" value="<?php if(isset($SC_candidate_name)) { echo $SC_candidate_name; } ?>"  />
                              </div>
                            </div>
                      </div>
                      
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Gender</label>
                              <div class="col-sm-6">
                               
                                <p style="padding-top:7px">
								<?php
								 echo $SC_gender;
								?>
                                </p>
                                
                              </div>
                            </div>
                      </div>
                      </div>
                      
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Date of Birth</label>
                              <div class="col-sm-6">
                                  <input type="text" class="form-control" readonly="readonly" name="dob" id="dob" value="<?php echo date('d-m-Y', strtotime($SC_dob)); ?>"  />
                              </div>
                            </div>
                      </div>
                      
                      <div class="col-md-6">
                          <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Nationality</label>
                              <div class="col-sm-6">
                               
                                <p style="padding-top:7px">
								<?php
								 echo $SC_nationality;
								?>
                                </p>
                                
                              </div>
                            </div>
                      </div>
                      </div>
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Religion</label>
                              <div class="col-sm-6">
                                  <input type="text" class="form-control" readonly="readonly" name="religion" id="religion" value="<?php echo $SC_religion_name; ?>"  />
                              </div>
                            </div>
                      </div>
                      
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Category</label>
                              <div class="col-sm-6">
                                  <input type="text" class="form-control" readonly="readonly" name="catg" id="catg" value="<?php echo $SC_category_name; ?>"  />
                              </div>
                            </div>
                            
                            
                            
                            
                      </div>
                      </div>
                      
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Mother's Name</label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control" readonly="readonly" id="mother_name" name="mother_name" value="<?php if(isset($SC_mother_name)) { echo $SC_mother_name; } ?>"  />
                              </div>
                            </div>
                      </div>
                      
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Father's Name</label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control" readonly="readonly" id="father_name" name="father_name" value="<?php if(isset($SC_father_name)) { echo $SC_father_name; } ?>"  />
                              </div>
                            </div>
                      </div>
                      </div>
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Guardian's Name</label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control" readonly="readonly" name="guardian_name" value="<?php if(isset($SC_guardian_name)) { echo $SC_guardian_name; } ?>"  />
                              </div>
                            </div>
                      </div>
                      
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Sixth Subject</label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control" readonly="readonly" id="sixth_subj" name="sixth_subj" value="<?php if(isset($SC_g3_sub)) { 
								
								$wordlist = array("86-", "87-");

foreach ($wordlist as &$word) {
    $word = '/\b' . preg_quote($word, '/') . '\b/';
}

$SC_g3_sub = preg_replace($wordlist, '', $SC_g3_sub);

								echo $SC_g3_sub; } ?>"  />
                              </div>
                            </div>
                      </div>
                      </div>
                      
                      <?php if(isset($SC_aadhar_no) && $SC_aadhar_no != '') { ?>
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Aadhar Number of Candidate</label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control numbersOnly" readonly="readonly" maxlength="12" name="aadhar_no" value="<?php if(isset($SC_aadhar_no)) { echo $SC_aadhar_no; } ?>"  />
                              </div>
                            </div>
                      </div>
                      
                      <div class="col-md-6">
                           <div class="form-group">
                              &nbsp;
                              <div class="col-sm-6">
                                &nbsp;
                              </div>
                            </div>
                      </div>
                      
                      
                      </div>
					  
					  <?php
					  }
					  ?>
                      
                      
                      
                    </div>  
                 </div>
               </div>
              </div> 
           </form>   
           
           <form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'users/manageSCICSE/' ?>">
             <input type="hidden" name="action" value="Submit_Details">  
             <input type="hidden" name="reqtoken" value="<?php echo $reqtoken; ?>">
              <div class="box-body">
               <div class="col-md-12">
                 <div class="row">
                    
                     <p style="color:#000; font-size: 16px; margin-left:15px">
                      
                           <span style="float:left; height:15px; width:25px;">  <input type="checkbox" name="accept_terms" /> </span>I certify that the entries in this form are correct.<br/>
                     </p>
                     
                     <p style="color:#d20808; font-size: 16px; margin-left:15px">
                          If any of the above details do not match with the entry made during the registration last year please mention below the details of the error.
                          <br/>
                          (For Ex. - If a candidate's name is Rahul Kumar Pandey and the title "Pandey" is missing please mention: Candidate's name to be corrected as follows "Rahul Kumar Pandey")
                          <br/><br/>
                          Please note that Date of Birth cannot be changed at this stage unless there is a genuine clerical error.
                     </p>
                    
                     <p style=" color:#4ea909; font-size: 16px; margin-left:15px">
                     <span style="float:left; height:15px; width:25px;">  <input type="checkbox" name="change_request" id="change_request" /> </span>Request for Change of Entry
                      <br />
                      
                      <textarea class="form-control" style="display:none" id="change_data" name="change_data"></textarea>
                    
                     </p>
                              
                 </div>
               </div>
              </div>   
              
              <!-- /.box-body -->
              <div class="box-footer">
               
                <button type="submit" class="btn btn-info pull-right">Submit</button>
              </div>
              <!-- /.box-footer -->
            </form>
          </div>
          <!-- /.box -->
          
          

        </div>
        <!--/.col (left) -->
       
      </div>
      <!-- /.row -->
    </section>
    
</div>					

<?php } ?>



<?php
get_p_footer();
?>