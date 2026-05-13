<?php
get_p_header();
get_p_sidebar();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='add' && $action_type !=='preview'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

$student_id = $_SESSION['student_id'];
get_student_details($student_id);
?>


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
	 $("#caste").change(function() {
		
		var caste = $('#caste').val();
		
		if(caste != '2')
		{
			 $('#div_caste_certificate').show();
		}
		else 
		{
			$('#div_caste_certificate').hide();
		}
     });		
});


function preview_caste_image() 
{
	var fileInput = document.getElementById('casteimage');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("casteimage").files.length;
		 for(var i=0;i<total_file;i++)
		 {
			$('#caste_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

function preview_image() 
{
	var fileInput = document.getElementById('image');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("image").files.length;
		 for(var i=0;i<total_file;i++)
		 {
			$('#image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

function preview_signature() 
{
	var fileInput = document.getElementById('signature');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("signature").files.length;
		 for(var i=0;i<total_file;i++)
		 {
			$('#signature_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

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
   
   if(mother_name.value == '' && father_name.value == '')
   {
	   alert("Please enter Mother/Father Name");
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

<?php if($action_type == 'add') { ?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        ICSE Registration
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">ICSE Registration</a></li>
      </ol>
    </section>
    
    
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">ICSE Registration Form</h3><br/>
              <h4 class="box-title" style="font-size:14px;">Registration Form for Candidates currently in Class IX of the ICSE course taking ICSE 2022 Examination</h4>
            </div>
            <form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'users/manageICSERegistration/' ?>" onsubmit='return validateform()'>
             <input type="hidden" name="action" value="Add_Details">
             <input type="hidden" name="reqtoken" value="<?php echo $reqtoken; ?>">
            
              
              <div class="box-body">
               <div class="col-md-12">
                 <div class="row">
                    <div class="box-body">
                      
                      
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Candidate's Name<spna class="red_lbl">*</span></label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control" name="candidate_name" id="candidate_name" value="<?php if(isset($_SESSION['r_candidate_name'])) { echo $_SESSION['r_candidate_name']; } ?>"  />
                              </div>
                            </div>
                      </div>
                      
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Gender<spna class="red_lbl">*</span></label>
                              <div class="col-sm-6">
                                <input type="radio" name="gender" value="M" <?php if(isset($_SESSION['r_gender']) && $_SESSION['r_gender'] == "M"){  echo 'checked="checked"'; } ?> />&nbsp;Male<br/>
                                <input type="radio" name="gender" value="F"  <?php if(isset($_SESSION['r_gender']) && $_SESSION['r_gender'] == "F"){  echo 'checked="checked"'; } ?>/>&nbsp;Female
                              </div>
                            </div>
                      </div>
                      </div>
                      
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Date of Birth<spna class="red_lbl">*</span></label>
                              <div class="col-sm-6">
                                   <select name="dob_day" id="dob_day"  required>
                                       <option value="">Date</option>
                                       <?php for($i=1;$i<=31;$i++) { ?>
                                           <option value="<?php echo $i; ?>" <?php if(isset($_SESSION['r_dob_day'])) { if($_SESSION['r_dob_day'] == $i) { echo 'selected="selected"'; } } ?>><?php echo $i; ?></option>
                                       <?php } ?>
                                   </select>
                                  
                                   
                                   <select name="dob_month" id="dob_month" required>
                                       <option value="">Month</option>
                                           <option value="1" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 1) { echo 'selected="selected"'; } } ?>>January</option>
                                           <option value="2" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 2) { echo 'selected="selected"'; } } ?>>February</option>
                                           <option value="3" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 3) { echo 'selected="selected"'; } } ?>>March</option>
                                           <option value="4" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 4) { echo 'selected="selected"'; } } ?>>April</option>
                                           <option value="5" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 5) { echo 'selected="selected"'; } } ?>>May</option>
                                           <option value="6" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 6) { echo 'selected="selected"'; } } ?>>June</option>
                                           <option value="7" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 7) { echo 'selected="selected"'; } } ?>>July</option>
                                           <option value="8" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 8) { echo 'selected="selected"'; } } ?>>August</option>
                                           <option value="9" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 9) { echo 'selected="selected"'; } } ?>>September</option>
                                           <option value="10" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 10) { echo 'selected="selected"'; } } ?>>October</option>
                                           <option value="11" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 11) { echo 'selected="selected"'; } } ?>>November</option>
                                           <option value="12" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 12) { echo 'selected="selected"'; } } ?>>December</option>
                                   </select>
                                   
                                   <select name="dob_year" id="dob_year" required>
                                       <option value="">Year</option>
                                       <?php for($i=2000;$i<=2010;$i++) { ?>
                                           <option value="<?php echo $i; ?>" <?php if(isset($_SESSION['r_dob_year'])) { if($_SESSION['r_dob_year'] == $i) { echo 'selected="selected"'; } } ?>><?php echo $i; ?></option>
                                       <?php } ?>
                                   </select>
                                    <span>Date of Birth must match with the date given at the time of admission</span>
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
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Reigion<spna class="red_lbl">*</span></label>
                              <div class="col-sm-6">
                                
                                <select name="religion" id="religion" class="form-control" required style="width:260px; text-transform:uppercase">
                                    <?php
                                      get_religion();
                                      while($row_religion = mysqli_fetch_array($getreligion)) {
                                    ?>
                                     <option value="<?php echo $row_religion['id'] ?>" <?php if(isset($_SESSION['r_religion'])) { if($_SESSION['r_religion'] == $row_religion['id']) { echo 'selected="selected"'; }  } ?> ><?php echo $row_religion['name']; ?></option>
                                     <?php } ?>
                                </select>
                              </div>
                            </div>
                      </div>
                      
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Caste<spna class="red_lbl">*</span></label>
                              <div class="col-sm-6">
                                
                                <select name="caste" id="caste" class="form-control" required style="width:260px; text-transform:uppercase">
                                    <?php
									  get_caste();
									  while($row_caste = mysqli_fetch_array($getcaste)) {
									?>
									 <option value="<?php echo $row_caste['id'] ?>" <?php if(isset($_SESSION['r_caste'])) { if($_SESSION['r_caste'] == $row_caste['id']) { echo 'selected="selected"'; }  } ?>><?php echo $row_caste['name'] ?></option>
									 <?php } ?>
                                </select>
                                
                                
                                
                              </div>
                            </div>
                            
                            
                            <div class="form-group" id="div_caste_certificate" <?php if(!isset($_SESSION['r_caste']) || (isset($_SESSION['r_caste']) && $_SESSION['r_caste'] == '2')) {  echo 'style="display:none"';  } ?>>
                              <label for="inputEmail3" class="col-sm-4 control-label">Caste Certificate<spna class="red_lbl">*</span></label>
                              <div class="col-sm-6">
                                <input type="file" class="span6" name="casteimage" id="casteimage" onchange="preview_caste_image();" />
                                 <div id="caste_image_preview">
                                    <?php
                                     if(isset($_SESSION['r_casteImageStr']) && !empty($_SESSION['r_casteImageStr'])) {
                                         ?>
                                     <img width="100" height="100" src="<?php echo WB_IMAGE_PATH.'icse/'.$_SESSION['r_casteImageStr']; ?>" alt="">
                                     <input type="hidden" name="val_casteimage" id="val_casteimage" value="<?php echo $_SESSION['r_casteImageStr']; ?>" />
                                         <?php
                                     }
                                    ?>
                                 </div>
                                 
                                 
                                  <span style="color:#F00">The Image Size should be less than 120 KB and the extension of image should be .jpeg/.jpg</span><br/>

<span>If child's caste certificate is not available you may upload the parent's certificate</span>.<br/><br/>
<span style="color:#00F">If no caste certificate is available</span>
<br/>
<span style="color:#000"><input type="checkbox" name="accept_caste" id="accept_caste" <?php if($_SESSION['r_accept_caste'] == "Y") { echo 'checked="checked"'; } ?>  /> I hereby undertake to submit the caste certificate on or before 31st August 2020</span>
                                  
                                  
                              </div>
                            </div>
                            
                      </div>
                      </div>
                      
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Mother's Name<spna class="red_lbl">*</span></label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control" id="mother_name" name="mother_name" value="<?php if(isset($_SESSION['r_mother_name'])) { echo $_SESSION['r_mother_name']; } ?>"  />
                              </div>
                            </div>
                      </div>
                      
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Father's Name<spna class="red_lbl">*</span></label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control" id="father_name" name="father_name" value="<?php if(isset($_SESSION['r_father_name'])) { echo $_SESSION['r_father_name']; } ?>"  />
                              </div>
                            </div>
                      </div>
                      </div>
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Guardian's Name (Guardianship bestowed by a court of law)</label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control" name="guardian_name" value="<?php if(isset($_SESSION['r_guardian_name'])) { echo $_SESSION['r_guardian_name']; } ?>"  />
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
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Photo of Candidate<spna class="red_lbl">*</span></label>
                              <div class="col-sm-6">
                                <input type="file" class="form-control" maxlength="12" name="image" id="image" onchange="preview_image();"/>
                                <div id="image_preview">
                                    <?php
                                     if(isset($_SESSION['r_ImageStr']) && !empty($_SESSION['r_ImageStr'])) {
                                         ?>
                                     <img width="100" height="100" src="<?php echo WB_IMAGE_PATH.'icse/'.$_SESSION['r_ImageStr']; ?>" alt="">
                                     <input type="hidden" name="val_image" id="val_image" value="<?php echo $_SESSION['r_ImageStr']; ?>" />
                                         <?php
                                     }
                                    ?>
                                 </div>
                                 <span>Please upload passport size photo of the candidate in School uniform</span><br/>
                                <span style="color:#F00">The Image Size should be less than 120 KB and the extension of image should be .jpeg/.jpg</span>
                                
                                
                                <!--<p style="font-family: Arial, Helvetica, sans-serif; font-size: 13px; margin: 0px auto; text-align: center; color: #ff7d03; font-weight: bold; margin-bottom: 10px;" >The Image Size should be less than 120 KB and the extension of image should be .jpeg/.jpg</p>-->
                              </div>
                            </div>
                      </div>
                      
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Signature of Candidate<spna class="red_lbl">*</span></label>
                              <div class="col-sm-6">
                                <input type="file" class="form-control" maxlength="12" name="signature" id="signature" onchange="preview_signature();"/>
                                <div id="signature_preview">
                                    <?php
                                     if(isset($_SESSION['r_ImageStr']) && !empty($_SESSION['r_ImageStr'])) {
                                         ?>
                                     <img width="100" height="100" src="<?php echo WB_IMAGE_PATH.'icse/'.$_SESSION['r_SignatureStr']; ?>" alt="">
                                     <input type="hidden" name="val_signature" id="val_signature" value="<?php echo $_SESSION['r_SignatureStr']; ?>" />
                                         <?php
                                     }
                                    ?>
                                 </div>
                               
                                <span style="color:#F00">The Image Size should be less than 50 KB and the extension of image should be .jpeg/.jpg</span>
                                
                                <!--<p style="font-family: Arial, Helvetica, sans-serif; font-size: 13px; margin: 0px auto; text-align: center; color: #ff7d03; font-weight: bold; margin-bottom: 10px;" >The Image Size should be less than 120 KB and the extension of image should be .jpeg/.jpg</p>-->
                              </div>
                            </div>
                      </div>
                      </div>
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Aadhar Number of Candidate</label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control numbersOnly" maxlength="12" name="aadhar_no" value="<?php if(isset($_SESSION['r_aadhar_no'])) { echo $_SESSION['r_aadhar_no']; } ?>"  />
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
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                          <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Optional Subjects<spna class="red_lbl">*</span> (PLEASE CHOOSE) </label>
                              <div class="col-sm-6">
                                <input type="radio" name="optional_subject" value="C" <?php if(isset($_SESSION['r_optional_subject']) && $_SESSION['r_optional_subject'] == "C"){  echo 'checked="checked"'; } ?> />&nbsp;Computer Application<br/>
                                <input type="radio" name="optional_subject" value="E" <?php if(isset($_SESSION['r_optional_subject']) && $_SESSION['r_optional_subject'] == "E"){  echo 'checked="checked"'; } ?> />&nbsp;Economic Application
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
                      
                      
                      
                      
                    </div>  
                 </div>
               </div>
              </div> 
              
              
              <div class="box-body">
               <div class="col-md-12">
                 <div class="row">
                     <p style="color:#d20808; font-size: 16px; margin-left:15px">
                        NOTE : Name will not be prefixed by honorifics like Mr., Mrs., Shri, Shrimati etc. or any other title.
                        <br />
                       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; The name should match exactly with your Aadhar Card / PAN Cards / Driving License / any other ID proof.
                     </p>
                   
                              
                 </div>
               </div>
              </div>   
              
              <!-- /.box-body -->
              <div class="box-footer">
                <button type="submit" class="btn btn-info pull-right">Save & Continue</button>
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


<?php if($action_type == 'preview') {
	
	if($_SESSION['R_Add_Details'] != 'Y')
	{
		exit();	
	}
?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        ICSE Registration
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">ICSE Registration </a></li>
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
                                <input type="text" class="form-control" readonly="readonly" name="candidate_name" id="candidate_name" value="<?php if(isset($_SESSION['r_candidate_name'])) { echo $_SESSION['r_candidate_name']; } ?>"  />
                              </div>
                            </div>
                      </div>
                      
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Gender</label>
                              <div class="col-sm-6">
                               
                                <p style="padding-top:7px">
								<?php
								 if(isset($_SESSION['r_gender']) && $_SESSION['r_gender'] == "M")
								 {
									 echo 'Male';
								 }
								 else if(isset($_SESSION['r_gender']) && $_SESSION['r_gender'] == "F")
								 {
									 echo 'Female';
								 }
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
                                   <select name="dob_day" id="dob_day" disabled="disabled" required>
                                       <option value="">Date</option>
                                       <?php for($i=1;$i<=31;$i++) { ?>
                                           <option value="<?php echo $i; ?>" <?php if(isset($_SESSION['r_dob_day'])) { if($_SESSION['r_dob_day'] == $i) { echo 'selected="selected"'; } } ?>><?php echo $i; ?></option>
                                       <?php } ?>
                                   </select>
                                   
                                   <select name="dob_month"  disabled="disabled" id="dob_month" required>
                                       <option value="">Month</option>
                                           <option value="1" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 1) { echo 'selected="selected"'; } } ?>>January</option>
                                           <option value="2" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 2) { echo 'selected="selected"'; } } ?>>February</option>
                                           <option value="3" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 3) { echo 'selected="selected"'; } } ?>>March</option>
                                           <option value="4" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 4) { echo 'selected="selected"'; } } ?>>April</option>
                                           <option value="5" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 5) { echo 'selected="selected"'; } } ?>>May</option>
                                           <option value="6" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 6) { echo 'selected="selected"'; } } ?>>June</option>
                                           <option value="7" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 7) { echo 'selected="selected"'; } } ?>>July</option>
                                           <option value="8" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 8) { echo 'selected="selected"'; } } ?>>August</option>
                                           <option value="9" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 9) { echo 'selected="selected"'; } } ?>>September</option>
                                           <option value="10" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 10) { echo 'selected="selected"'; } } ?>>October</option>
                                           <option value="11" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 11) { echo 'selected="selected"'; } } ?>>November</option>
                                           <option value="12" <?php if(isset($_SESSION['r_dob_month'])) { if($_SESSION['r_dob_month'] == 12) { echo 'selected="selected"'; } } ?>>December</option>
                                   </select>
                                   
                                   <select name="dob_year" disabled="disabled" id="dob_year" required>
                                       <option value="">Year</option>
                                       <?php for($i=2000;$i<=2010;$i++) { ?>
                                           <option value="<?php echo $i; ?>" <?php if(isset($_SESSION['r_dob_year'])) { if($_SESSION['r_dob_year'] == $i) { echo 'selected="selected"'; } } ?>><?php echo $i; ?></option>
                                       <?php } ?>
                                   </select>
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
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Reigion</label>
                              <div class="col-sm-6">
                                
                                <select name="religion" disabled="disabled" id="religion" class="form-control" required style="width:260px; text-transform:uppercase">
                                    <?php
                                      get_religion();
                                      while($row_religion = mysqli_fetch_array($getreligion)) {
                                    ?>
                                     <option value="<?php echo $row_religion['id'] ?>" <?php if(isset($_SESSION['r_religion'])) { if($_SESSION['r_religion'] == $row_religion['id']) { echo 'selected="selected"'; }  } ?> ><?php echo $row_religion['name']; ?></option>
                                     <?php } ?>
                                </select>
                              </div>
                            </div>
                      </div>
                      
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Caste</label>
                              <div class="col-sm-6">
                                
                                <select name="caste" id="caste" disabled="disabled" class="form-control" required style="width:260px; text-transform:uppercase">
                                    <?php
									  get_caste();
									  while($row_caste = mysqli_fetch_array($getcaste)) {
									?>
									 <option value="<?php echo $row_caste['id'] ?>" <?php if(isset($_SESSION['r_caste'])) { if($_SESSION['r_caste'] == $row_caste['id']) { echo 'selected="selected"'; }  } ?>><?php echo $row_caste['name'] ?></option>
									 <?php } ?>
                                </select>
                              </div>
                            </div>
                            
                            
                            <div class="form-group" id="div_caste_certificate" <?php if(isset($_SESSION['r_caste'])) { if($_SESSION['r_caste'] == '2' || $_SESSION['r_accept_caste'] == "Y") { echo 'style="display:none"'; } } ?>>
                              <label for="inputEmail3" class="col-sm-4 control-label">Caste Certificate</label>
                              <div class="col-sm-6">
                               
                                 <div id="caste_image_preview">
                                    <?php
                                     if(isset($_SESSION['r_casteImageStr']) && !empty($_SESSION['r_casteImageStr'])) {
                                         ?>
                                     <img width="100" height="100" src="<?php echo WB_IMAGE_PATH.'icse/'.$_SESSION['r_casteImageStr']; ?>" alt="">
                                     <input type="hidden" name="val_casteimage" id="val_casteimage" value="<?php echo $_SESSION['r_casteImageStr']; ?>" />
                                         <?php
                                     }
                                    ?>
                                 </div>
                                 
                              </div>
                            </div>
                            
                      </div>
                      </div>
                      
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Mother's Name</label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control" readonly="readonly" id="mother_name" name="mother_name" value="<?php if(isset($_SESSION['r_mother_name'])) { echo $_SESSION['r_mother_name']; } ?>"  />
                              </div>
                            </div>
                      </div>
                      
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Father's Name</label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control" readonly="readonly" id="father_name" name="father_name" value="<?php if(isset($_SESSION['r_father_name'])) { echo $_SESSION['r_father_name']; } ?>"  />
                              </div>
                            </div>
                      </div>
                      </div>
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Guardian's Name (Guardianship bestowed by a court of law)</label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control" readonly="readonly" name="guardian_name" value="<?php if(isset($_SESSION['r_guardian_name'])) { echo $_SESSION['r_guardian_name']; } ?>"  />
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
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Aadhar Number of Candidate</label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control numbersOnly" readonly="readonly" maxlength="12" name="aadhar_no" value="<?php if(isset($_SESSION['r_aadhar_no'])) { echo $_SESSION['r_aadhar_no']; } ?>"  />
                              </div>
                            </div>
                      </div>
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Photo of Candidate</label>
                              <div class="col-sm-6">
                               
                                <div id="image_preview">
                                    <?php
                                     if(isset($_SESSION['r_ImageStr']) && !empty($_SESSION['r_ImageStr'])) {
                                         ?>
                                     <img width="100" height="100" src="<?php echo WB_IMAGE_PATH.'icse/'.$_SESSION['r_ImageStr']; ?>" alt="">
                                     <input type="hidden" name="val_image" id="val_image" value="<?php echo $_SESSION['r_ImageStr']; ?>" />
                                         <?php
                                     }
                                    ?>
                                 </div>
                               
                              </div>
                            </div>
                      </div>
                      
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Signature of Candidate</label>
                              <div class="col-sm-6">
                               
                                <div id="image_preview">
                                    <?php
                                     if(isset($_SESSION['r_SignatureStr']) && !empty($_SESSION['r_SignatureStr'])) {
                                         ?>
                                     <img width="100" height="100" src="<?php echo WB_IMAGE_PATH.'icse/'.$_SESSION['r_SignatureStr']; ?>" alt="">
                                     <input type="hidden" name="val_signature" id="val_signature" value="<?php echo $_SESSION['r_SignatureStr']; ?>" />
                                         <?php
                                     }
                                    ?>
                                 </div>
                               
                              </div>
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
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                          <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Optional Subject</label>
                              <div class="col-sm-6">
                                <p style="padding-top:7px">
								<?php
								 if(isset($_SESSION['r_optional_subject']) && $_SESSION['r_optional_subject'] == "C")
								 {
									 echo 'Computer Application';
								 }
								 else if(isset($_SESSION['r_optional_subject']) && $_SESSION['r_optional_subject'] == "E")
								 {
									 echo 'Economic Application';
								 }
								?>
                                </p>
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
                      
                    </div>  
                 </div>
               </div>
              </div> 
           </form>   
           
           <form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'users/manageICSERegistration/' ?>">
             <input type="hidden" name="action" value="Submit_Details">  
             <input type="hidden" name="reqtoken" value="<?php echo $reqtoken; ?>">
              <div class="box-body">
               <div class="col-md-12">
                 <div class="row">
                    
                     <p style="color:#d20808; font-size: 16px; margin-left:15px">
                        Declaration By Parents: <br/>
                           <span style="padding-left:20px">1. I certify that the entries on this form are correct.</span><br/>
                           <span style="padding-left:20px">2. The names are exactly as they appear on the respective UID Card / PAN Cards / Driving License / any other ID proof.</span><br/>
                           <span style="padding-left:20px">3. The date of birth is correct and no alteration will be asked for.</span><br/>
                           <span style="padding-left:20px">4. Caste Certificate has been attached where required.</span><br/>
                     </p>
                     <p style=" color:#d20808; font-size: 16px; margin-left:15px">
                     <span style="float:left; height:150px; width:25px;">  <input type="checkbox" name="accept_terms" required /> </span>I confirm that I have read and understood the above information.
                      <br />
                      
                     Once my application has been submitted i shall not able for any change to the details provided.
                     </p>
                              
                 </div>
               </div>
              </div>   
              
              <!-- /.box-body -->
              <div class="box-footer">
                <a style="padding-top: 4px; padding-bottom: 4px; width:90px;" href="<?php echo WB_URL.'s_icse_registration?q=add&token='.$reqtoken; ?>" class="btn btn-warning">Back</a>
                <button type="submit" class="btn btn-info pull-right">Submit & Print</button>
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