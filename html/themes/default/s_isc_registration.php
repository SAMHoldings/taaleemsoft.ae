<?php
get_p_header();
get_p_sidebar();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='add' && $action_type !=='preview' && $action_type !=='succ'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

$student_id = $_SESSION['student_id'];
get_student_details($student_id);
?>


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>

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
	
	
	var image_file = image.files[0];
	if(parseFloat(image_file.size) > 50000)
	{
		alert("Candidate Photo should be less than 50 KB.");
        return false;
	}
	
	var signature_file = signature.files[0];
	if(parseFloat(signature_file.size) > 50000)
	{
		alert("Signature Size should be less than 50 KB.");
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
        ISC Registration
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">ISC Registration</a></li>
      </ol>
    </section>
    
    
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">ISC Registration Form</h3><br/>
              <h4 class="box-title" style="font-size:14px;">Registration Form for Candidates currently in Class XI of the ISC course taking ISC 2022 Examination</h4>
            </div>
            <form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'users/manageISCRegistration/' ?>" onsubmit='return validateform()'>
             <input type="hidden" name="action" value="Add_Details">
             <input type="hidden" name="reqtoken" value="<?php echo $reqtoken; ?>">
             <input type="hidden" name="school_board" value="<?php echo $S_school_Board; ?>">
            
              
              <div class="box-body">
               <div class="col-md-12">
                 <div class="row">
                    <div class="box-body">
                      
                      <?php
					       
						   check_student_exist_optional_subject($student_finyear, $std_id, $section_id, '49', $_SESSION['student_id']);
					  
					  ?>
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                          <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Subjects</label>
                              <div class="col-sm-6">
                               
                               <?php
							     if($section_id == '88') {
							   ?>
                                   English<br/>
                                   Political Science<br/>
                                   History<br/>
                                   Economics
                               
                              <?php } else if($section_id == '89') { ?>
                                   
                                   English<br/>
                                   Physics<br/>
                                   Chemistry
                                   
                              <?php } else if($section_id == '90') { ?>
                                   
                                   English<br/>
                                   Accounts<br/>
                                   Commerce<br/>
                                   Economics<br/>
                                   Maths
                                   
                              <?php } else if($section_id == '91') { ?>
                                   
                                   English<br/>
                                   Physics<br/>
                                   Chemistry<br/>
                                   Maths<br/>
                                   Computer Science
                                   
                              <?php } else if($section_id == '92') { ?>
                                   
                                   English<br/>
                                   Accounts<br/>
                                   Commerce<br/>
                                   Economics<br/>
                                   Maths              
                                   
                              <?php } ?>
                               
                              </div>
                            </div>
                            <?php  if($section_id != '91') {  ?>
                            <div class="form-group">
                              
                              <?php
							     if($section_id == '92') {
									 if($student_exist_opt_sub == "Y") { 
							   ?>
                              <label for="inputEmail3" class="col-sm-4 control-label">Optional <?php if($section_id == '90' || $section_id == '92') { echo 'Subject'; } else { echo 'Subjects'; }  ?> (PLEASE CHOOSE) </label>
                              <?php
									 }
							   } else { ?>
                               <label for="inputEmail3" class="col-sm-4 control-label">Optional <?php if($section_id == '90' || $section_id == '92') { echo 'Subject'; } else { echo 'Subjects'; }  ?> (PLEASE CHOOSE) </label>
                              <?php } ?>
                              
                              
                              <div class="col-sm-6">
                               <?php
							     if($section_id == '88') {
							   ?>
                                <input type="checkbox" name="optional_subject[]" value="Psychology" <?php if(isset($_SESSION['r_optional_subject']) && strpos($_SESSION['r_optional_subject'], 'Psychology') !== false){  echo 'checked="checked"'; } ?> />&nbsp;Psychology<br/>
                                <input type="checkbox" name="optional_subject[]" value="Hindi" <?php if(isset($_SESSION['r_optional_subject']) && strpos($_SESSION['r_optional_subject'], 'Hindi') !== false){  echo 'checked="checked"'; } ?> />&nbsp;Hindi
                                <?php
								 } else if($section_id == '89') {
								?>
                                  
                                  <input type="checkbox" name="optional_subject[]" value="Maths" <?php if(isset($_SESSION['r_optional_subject']) && $_SESSION['r_optional_subject'] == "Maths"){  echo 'checked="checked"'; } ?> />&nbsp;Maths<br/>
                                <input type="checkbox" name="optional_subject[]" value="Biology" <?php if(isset($_SESSION['r_optional_subject']) && $_SESSION['r_optional_subject'] == "Biology"){  echo 'checked="checked"'; } ?> />&nbsp;Biology<br/>
                                
                                <?php  if($student_exist_opt_sub == "Y") { ?>
                                <input type="checkbox" name="optional_subject[]" value="Computer Science" <?php if(isset($_SESSION['r_optional_subject']) && $_SESSION['r_optional_subject'] == "Computer Science"){  echo 'checked="checked"'; } ?> />&nbsp;Computer Science
                                <?php } ?>
                                
                                <?php
								 } else if($section_id == '90') {
								?>
                                  
                                  <input type="checkbox" name="optional_subject[]" value="Hindi" <?php if(isset($_SESSION['r_optional_subject']) && $_SESSION['r_optional_subject'] == "Hindi"){  echo 'checked="checked"'; } ?> />&nbsp;Hindi
                              
                                <?php
								 } else if($section_id == '92') {
								?>
                                  
                                   <?php  if($student_exist_opt_sub == "Y") { ?>
                                  <input type="checkbox" name="optional_subject[]" value="Computer Science" <?php if(isset($_SESSION['r_optional_subject']) && $_SESSION['r_optional_subject'] == "Computer Science"){  echo 'checked="checked"'; } ?> />&nbsp;Computer Science
                                  <?php } ?>
                                
                                <?php } ?>
                              </div>
                            </div>
                            <?php
							}
							?>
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
                      
                      <?php if($S_school_Board == "ICSE") { ?>
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">ICSE UID No.<spna class="red_lbl">*</span></label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control numbersOnly" required name="uid_no" id="uid_no" value="<?php if(isset($_SESSION['r_uid_no'])) { echo $_SESSION['r_uid_no']; } ?>"  />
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
                                     <img width="100" height="100" src="<?php echo WB_IMAGE_PATH.'isc/'.$_SESSION['r_ImageStr']; ?>" alt="">
                                     <input type="hidden" name="val_image" id="val_image" value="<?php echo $_SESSION['r_ImageStr']; ?>" />
                                         <?php
                                     }
                                    ?>
                                 </div>
                                 <span>Please upload passport size photo of the candidate in School uniform (Std. 10 uniform)</span><br/>
                                <span style="color:#F00">The Image Size should be less than 50 KB and the extension of image should be .jpeg/.jpg</span>
                                
                                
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
                                     <img width="100" height="100" src="<?php echo WB_IMAGE_PATH.'isc/'.$_SESSION['r_SignatureStr']; ?>" alt="">
                                     <input type="hidden" name="val_signature" id="val_signature" value="<?php echo $_SESSION['r_SignatureStr']; ?>" />
                                         <?php
                                     }
                                    ?>
                                 </div>
                                <span style="color:#000">The Signature should be on plain white paper of dimension 52 mm X 18 mm.</span>
                                <br/>
                                <span style="color:#F00">The Image Size should be less than 50 KB and the extension of image should be .jpeg/.jpg</span>
                                
                                <!--<p style="font-family: Arial, Helvetica, sans-serif; font-size: 13px; margin: 0px auto; text-align: center; color: #ff7d03; font-weight: bold; margin-bottom: 10px;" >The Image Size should be less than 120 KB and the extension of image should be .jpeg/.jpg</p>-->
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
                     <!--<p style="color:#d20808; font-size: 16px; margin-left:15px">
                        NOTE : Name will not be prefixed by honorifics like Mr., Mrs., Shri, Shrimati etc. or any other title.
                        <br />
                       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; The name should match exactly with your Aadhar Card / PAN Cards / Driving License / any other ID proof.
                     </p>-->
                   
                              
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
        ISC Registration
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">ISC Registration </a></li>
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
                    
                    <?php
					       
						   check_student_exist_optional_subject($student_finyear, $std_id, $section_id, '49', $_SESSION['student_id']);
					  
					  ?>
                      
                      
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                          <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Subjects</label>
                              <div class="col-sm-6">
                                 
                                  <?php
							     if($section_id == '88') {
							   ?>
                                   English<br/>
                                   Political Science<br/>
                                   History<br/>
                                   Economics
                               
                              <?php } else if($section_id == '89') { ?>
                                   
                                   English<br/>
                                   Physics<br/>
                                   Chemistry
                                   
                              <?php } else if($section_id == '90') { ?>
                                   
                                   English<br/>
                                   Accounts<br/>
                                   Commerce<br/>
                                   Economics<br/>
                                   Maths
                                   
                              <?php } else if($section_id == '91') { ?>
                                   
                                   English<br/>
                                   Physics<br/>
                                   Chemistry<br/>
                                   Maths<br/>
                                   Computer Science
                                   
                              <?php } else if($section_id == '92') { ?>
                                   
                                   English<br/>
                                   Accounts<br/>
                                   Commerce<br/>
                                   Economics<br/>
                                   Maths              
                                   
                              <?php } ?>
                                 
                              </div>
                            </div>
                            <?php  if($section_id != '91') {  ?>
                            <div class="form-group">
                              <?php
							     if($section_id == '92') {
									 if($student_exist_opt_sub == "Y") { 
							   ?>
                              <label for="inputEmail3" class="col-sm-4 control-label"> Optional <?php if($section_id == '90' || $section_id == '92') { echo 'Subject'; } else { echo 'Subjects'; }  ?>  </label>
                              <?php
									 }
							   } else { ?>
                               <label for="inputEmail3" class="col-sm-4 control-label"> Optional <?php if($section_id == '90' || $section_id == '92') { echo 'Subject'; } else { echo 'Subjects'; }  ?>  </label>
                              <?php } ?>
                              
                              <div class="col-sm-6">
                                 <?php if(isset($_SESSION['r_optional_subject'])){  echo $_SESSION['r_optional_subject']; } ?> 
                              </div>
                            </div>
                            <?php
							}
							?>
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
                      
                      
                      <?php if($S_school_Board == "ICSE") { ?>
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">ICSE UID No.</label>
                              <div class="col-sm-6">
                                <input type="text" class="form-control numbersOnly" readonly="readonly" name="uid_no" id="uid_no" value="<?php if(isset($_SESSION['r_uid_no'])) { echo $_SESSION['r_uid_no']; } ?>"  />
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
                      
                      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">Photo of Candidate</label>
                              <div class="col-sm-6">
                               
                                <div id="image_preview">
                                    <?php
                                     if(isset($_SESSION['r_ImageStr']) && !empty($_SESSION['r_ImageStr'])) {
                                         ?>
                                     <img width="100" height="100" src="<?php echo WB_IMAGE_PATH.'isc/'.$_SESSION['r_ImageStr']; ?>" alt="">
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
                                     <img width="100" height="100" src="<?php echo WB_IMAGE_PATH.'isc/'.$_SESSION['r_SignatureStr']; ?>" alt="">
                                     <input type="hidden" name="val_signature" id="val_signature" value="<?php echo $_SESSION['r_SignatureStr']; ?>" />
                                         <?php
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
             
           </form>   
           
           <form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'users/manageISCRegistration/' ?>">
             <input type="hidden" name="action" value="Submit_Details">  
             <input type="hidden" name="reqtoken" value="<?php echo $reqtoken; ?>">
              <div class="box-body">
               <div class="col-md-12">
                 <div class="row">
                    
                     <p style="color:#d20808; font-size: 16px; margin-left:15px">
                        Declaration By Parents: <br/>
                           <span style="padding-left:20px">1. I certify that the entries on this form are correct.</span><br/>
                          
                     </p>
                     <p style=" color:#d20808; font-size: 16px; margin-left:15px">
                     <span style="float:left; height:150px; width:25px;">  <input type="checkbox" name="accept_terms" required /> </span>I confirm that I have read and understood the above information.
                      <br />
                      
                     Once my application has been submitted I shall not request for any change in the details provided.
                     </p>
                              
                 </div>
               </div>
              </div>   
              
              <!-- /.box-body -->
              <div class="box-footer">
                <a style="padding-top: 4px; padding-bottom: 4px; width:90px;" href="<?php echo WB_URL.'s_isc_registration?q=add&token='.$reqtoken; ?>" class="btn btn-warning">Back</a>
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
					   
					    if($_SESSION['R_Add_Details'] == "S")
						{
							echo 'Successfully Submitted. Thank You';
						} 
						
						$_SESSION['R_Add_Details'] = '';
					  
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

<?php
get_p_footer();
?>