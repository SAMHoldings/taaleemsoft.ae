<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='profile_edit' && $action_type !=='copy_image'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>

<style>
.error-inline
{
	color: #f00;
    margin-left: 190px;
    font-size: 14px;
	margin-top:3px;
}

.subjectmarks th
{
    text-align:left;
}
</style>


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
		  $('#student_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
    }
}

function preview_aadhar_image() 
{
	var fileInput = document.getElementById('aadhar');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("aadhar").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#aadhar_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
    }
}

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

function preview_ix_report_card_front() 
{
	var fileInput = document.getElementById('ixReportFront');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("ixReportFront").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#ix_front_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

function preview_ix_report_card_back() 
{
	var fileInput = document.getElementById('ixReportBack');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("ixReportBack").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#ix_back_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

function preview_x_report_card_front() 
{
	var fileInput = document.getElementById('xReportFront');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("xReportFront").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#x_front_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}


function preview_x_report_card_back() 
{
	var fileInput = document.getElementById('xReportBack');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("xReportBack").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#x_back_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}
</script>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
    <a style="float: right;" href="<?php echo WB_URL.'student?q=view' ?>"><i class="fa fa-backward"></i>Back</a>
</div>
    <h1>XI Application</h1>
  </div>
             
          
  <?php if($action_type == 'edit') {
      $tid = $_REQUEST['req'];
     
    get_application_xi_details($tid);

	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Application</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform1()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageApplicationA/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_Application">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              <input type="hidden" name="stream_code" value="<?php echo $stream_code; ?>">
                              <input type="hidden" name="caste_id" value="<?php echo $caste_id; ?>">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Application No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="application_no" value="<?php echo $application_no; ?>" readonly>
                                        
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      
                                     </div>   
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="name" required value="<?php echo $student_name; ?>" readonly>
                                        <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      &nbsp;
                                     </div>  
                                      
                              </div>
                                
                                <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Stream Code<span class="red">*</span></label>
                                       <div class="controls">
                                        
                                        
                                            <select disabled class="span6 m-wrap" name="stream_code_1" id="stream_code_1" required style="width:160px;">
                                                 <option value="">--- Select One ---</option>
                                                 <option value="005" <?php if(isset($stream_code) && $stream_code == '005') { echo 'selected="selected"'; } ?> >Pure Science</option>
                                                 <option value="004" <?php if(isset($stream_code) && $stream_code == '004') { echo 'selected="selected"'; } ?> >Bio Science</option>
                                                 <option value="003" <?php if(isset($stream_code) && $stream_code == '003') { echo 'selected="selected"'; } ?> >Commerce</option>
                                                 <option value="001" <?php if(isset($stream_code) && $stream_code == '001') { echo 'selected="selected"'; } ?> >Arts</option>
                                                 
                                                 <?php //} ?>
                                            </select> 
                                       </div>
                                   </div>
                            </div>
                                  
                         <div class="controls controls-row" style="margin-left:25px;">   
                            <div class="row col-md-12" id="StreamDetails_IX">
                            <?php  if(isset($stream_code) && !empty($stream_code)) { ?>
                                   <div class="col-md-12">
                                       <h2 style="font-family:calibri; float:left; width:100%">AVERAGES FOR STD. IX</h2>
                                   </div>
                                   <div class="col-md-12">
                                       <table class="subjectmarks" style="border:1px solid #ddd; margin-bottom:40px;float:left; width:90%">
                                           <thead>
                                              <tr>
                                               <th></th>
                                               <th>English I & II(Avg.)</th>
                                               <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                               <th>Comp. App.</th>
                                               <?php } ?>
                   							   <?php if($stream_code == "001") { ?>
                                               <th>Hist & Geo (Avg.)</th>
                                               <?php } ?>
                   							   <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                               <th>Maths</th>
                                               <?php } ?>
                   							   <?php if($stream_code == "004") { ?>
                                               <th>Phy/Chem/Bio (Avg.)</th>
                                               <?php } ?>
                                               <?php if($stream_code == "005") { ?>
                                               <th>Phy/Chem/Bio (Avg.)</th>
                                               <?php } ?>
                                              </tr>
                                           </thead>
                                           
                                           <tbody>
                                              <tr>
                                                  <td>YEARS'S AVERAGE</td>
                                                  <td><input required style="width:140px;" placeholder="English I & II(Avg.)" class="span4 m-wrap decimalOnly" type="text" name="ix_english_marks" value="<?php if(isset($a_ix_english_marks)) { echo $a_ix_english_marks; } ?>" /></td>
                                                  
                                                  <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                                  <td><input required style="width:140px;" placeholder="Comp. App." class="span6 m-wrap decimalOnly" type="text" name="ix_eco_marks" value="<?php if(isset($a_ix_eco_marks)) { echo $a_ix_eco_marks; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "001") { ?>
                                                  <td><input required style="width:140px;" placeholder="Hist & Geo (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="ix_history_marks" value="<?php if(isset($a_ix_history_marks)) { echo $a_ix_history_marks; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                                  <td><input required style="width:140px;" placeholder="Maths" class="span6 m-wrap decimalOnly" type="text" name="ix_math_marks" value="<?php if(isset($a_ix_math_marks)) { echo $a_ix_math_marks; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "004") { ?>
                                                  <td><input required style="width:140px;" placeholder="Phy/Chem/Bio (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="ix_pcb_marks" value="<?php if(isset($a_ix_pcb_marks)) { echo $a_ix_pcb_marks; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "005") { ?>
                                                  <td><input required style="width:140px;" placeholder="Phy/Chem/Bio (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="ix_pc_marks" value="<?php if(isset($a_ix_pc_marks)) { echo $a_ix_pc_marks; } ?>" /></td>
                                                  <?php } ?>
                                              </tr>
                                           </tbody>
                                       </table>
                                   </div>
                                  
                            <?php } ?>       
                            </div>
                         </div>
                         
                         <div class="controls controls-row" style="margin-left:25px;">   
                            <div class="row col-md-12" id="StreamDetails_X">
                            <?php  if(isset($stream_code) && !empty($stream_code)) { ?>
                            <br/>
                                   <div class="col-md-12">
                                       <h2 style="font-family:calibri;">Averages For Pre ICSE</h2>
                                   </div>
                                   
                                   <div class="col-md-12">
                                       <table class="subjectmarks" style="border:1px solid #ddd; margin-bottom:40px;float:left; width:90%">
                                           <thead>
                                              <tr>
                                               <th></th>
                                               <th>English I & II(Avg.)</th>
                                               <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                               <th>Comp. App.</th>
                                               <?php } ?>
                   							   <?php if($stream_code == "001") { ?>
                                               <th>Hist & Geo (Avg.)</th>
                                               <?php } ?>
                   							   <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                               <th>Maths</th>
                                               <?php } ?>
                   							   <?php if($stream_code == "004") { ?>
                                               <th>Avg. of Phy/Chem/Bio</th>
                                               <?php } ?>
                                               <?php if($stream_code == "005") { ?>
                                               <th>Phy/Chem/Bio (Avg.)</th>
                                               <?php } ?>
                                              </tr>
                                           </thead>
                                           
                                           <tbody>
                                              <tr>
                                                  <td>YEARS'S AVERAGE</td>
                                                  <td><input required style="width:140px;" placeholder="English I & II(Avg.)" class="span4 m-wrap decimalOnly" type="text" name="x_english_marks" value="<?php if(isset($a_x_english_marks)) { echo $a_x_english_marks; } ?>" /></td>
                                                  
                                                  <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                                  <td><input required style="width:140px;" placeholder="Comp. App." class="span6 m-wrap decimalOnly" type="text" name="x_eco_marks" value="<?php if(isset($a_x_eco_marks)) { echo $a_x_eco_marks; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "001") { ?>
                                                  <td><input required style="width:140px;" placeholder="Hist & Geo (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="x_history_marks" value="<?php if(isset($a_x_history_marks)) { echo $a_x_history_marks; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                                  <td><input required style="width:140px;" placeholder="Maths" class="span6 m-wrap decimalOnly" type="text" name="x_math_marks" value="<?php if(isset($a_x_math_marks)) { echo $a_x_math_marks; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "004") { ?>
                                                  <td><input required style="width:140px;" placeholder="Phy/Chem/Bio (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="x_pcb_marks" value="<?php if(isset($a_x_pcb_marks)) { echo $a_x_pcb_marks; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "005") { ?>
                                                  <td><input required style="width:140px;" placeholder="Phy/Chem/Bio (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="x_pc_marks" value="<?php if(isset($a_x_pc_marks)) { echo $a_x_pc_marks; } ?>" /></td>
                                                  <?php } ?>
                                              </tr>
                                           </tbody>
                                       </table>
                                   </div>
                                   
                              <?php } ?>     
                            </div>
                          </div>      
                              
                            
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Candidate's Photo <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="photo" id="photo" onchange="preview_student_image();"  />
                                         <div id="student_image_preview">
                                           <?php
										     if(isset($photo) && !empty($photo)) {
												 ?>
                                                 <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$photo; ?>" alt="">
                                                  <input type="hidden" name="val_photo" id="val_photo" value="<?php echo $photo; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                                   
                                   <div class="span6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Candidate's Aadhar <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="aadhar" id="aadhar" onchange="preview_aadhar_image();"   />
                                         <div id="aadhar_image_preview">
                                           <?php
										     if(isset($aadhar_image) && !empty($aadhar_image)) {
												 ?>
                                                 <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$aadhar_image; ?>" alt="">
                                                  <input type="hidden" name="val_aadhar" id="val_aadhar" value="<?php echo $aadhar_image; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              
                              
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Report Card of IX (Front Side)  </label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="ixReportFront" id="ixReportFront" onchange="preview_ix_report_card_front();"   />
                                         <div id="ix_front_image_preview">
                                           <?php
										     if(isset($ixReportFront_Image) && !empty($ixReportFront_Image)) {
												 ?>
                                             <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$ixReportFront_Image; ?>" alt="">
                                             <input type="hidden" name="val_ixReportFront" id="val_ixReportFront" value="<?php echo $ixReportFront_Image; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                                   
                                   <div class="span6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Report Card of IX (Back Side)  </label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="ixReportBack" id="ixReportBack" onchange="preview_ix_report_card_back();"   />
                                         <div id="ix_back_image_preview">
                                           <?php
										     if(isset($ixReportBack_Image) && !empty($ixReportBack_Image)) {
										   ?>
                                             <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$ixReportBack_Image; ?>" alt="">
                                             <input type="hidden" name="val_ixReportBack" id="val_ixReportBack" value="<?php echo $ixReportBack_Image; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Report Card of Pre ICSE (Front Side) </label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="xReportFront" id="xReportFront" onchange="preview_x_report_card_front();"  />
                                         <div id="x_front_image_preview">
                                           <?php
										     if(isset($xReportFront_Image) && !empty($xReportFront_Image)) {
												 ?>
                                             <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$xReportFront_Image; ?>" alt="">
                                             <input type="hidden" name="val_xReportFront" id="val_xReportFront" value="<?php echo $xReportFront_Image; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                                   
                                   <div class="span6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Report Card of Pre ICSE (Back Side)  </label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="xReportBack" id="xReportBack" onchange="preview_x_report_card_back();"  />
                                         <div id="x_back_image_preview">
                                           <?php
										     if(isset($xReportBack_Image) && !empty($xReportBack_Image)) {
										   ?>
                                             <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$xReportBack_Image; ?>" alt="">
                                             <input type="hidden" name="val_xReportBack" id="val_xReportBack" value="<?php echo $xReportBack_Image; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="controls controls-row" <?php if($caste_id == 2) { echo 'style="display:none"'; } ?>>
                                   <div class="span12">
                                       <label class="control-label" style="padding-top:23px; margin-right:10px;">Caste Certificate
                                       <?php if($caste_id != 2) { ?>
                                       <span class="required">*</span>
                                       <?php } ?>
                                       </label>
                                        <input type="hidden" name="CasteID" id="CasteID" value="<?php echo $caste_id; ?>" />
                                       <div class="controls">
                                       <span style="color:#ff7d03">Document for Caste (Not required for General) <br/>
                                       Note : Caste Certificate of candidate either parent is accepted</span>
                                         <input type="file" class="span6" name="casteimage" id="casteimage" onchange="preview_caste_image();" />
                                         <div id="caste_image_preview">
                                            <?php
										     if(isset($caste_image) && !empty($caste_image)) {
												 ?>
                                             <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$caste_image; ?>" alt="">
                                             <input type="hidden" name="val_casteimage" id="val_casteimage" value="<?php echo $caste_image; ?>" />
                                                 <?php
											 }
										    ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              
                              
                              <div class="form-actions">
                                <input type="submit" value="Update" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
    
  				</div> 
          <?php } ?>    
           
          
</div>


<?php 
get_index_footer();
?>