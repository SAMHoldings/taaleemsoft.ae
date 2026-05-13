<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='viewonly' && $action_type !=='add' && $action_type !=='edit'){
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
@media (max-width: 767px){

table tr td:nth-child(3){
    min-width:180px;
}
table tr td:nth-child(9){
    min-width:185px;
}
table tr td:nth-child(9) a{
    float: left;
    width: 80px;
    border-radius: 4px;
    margin-left: 4px;
    padding:5px;
}
}
</style>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
    
</div>
    <h1>Teacher</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Teacher</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'teacher?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search Teacher</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							       $search = ''; $type = 'All';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['type']))
										{
											$type = $_GET['type'];
										}
										
										if(isset($_GET['status']))
										{
											$status = $_GET['status'];
										}
									}
							  ?>
                                          
                            <form name="filter_from" method="get" action="<?php echo WB_URL.'teacher' ?>">
                                <input type="hidden" name="q" value="view" />
                               
                                 <select name="type" id="type" style="width:220px;" required>
                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      get_teacher_type('D002');
                                                      while($row_teacher_type = mysqli_fetch_array($getteachertype)) {
                                                    ?>
                                                     <option value="<?php echo $row_teacher_type['cd_subcodes'] ?>"<?php if($type == $row_teacher_type['cd_subcodes']) { echo 'selected="selected"'; } ?>><?php echo $row_teacher_type['cd_desc'] ?></option>
                                                     <?php } ?>
                                        </select>
                                
                                <select name="status" style="width:220px;">
                                    <option value="A" <?php if($status == "A") { echo 'selected="selected"'; } ?>>Active</option>
                                    <option value="L" <?php if($status == "L") { echo 'selected="selected"'; } ?>>Left</option>
                                     
                                </select>
                                
                                <input type="submit" class="btn btn-primary" name="search" value="Search" />
                                
                                 <button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>
                            </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>

                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      
                                      <th>Name</th>
                                      <th>Father/Husband Name</th>
                                      <th>Mobile No.</th>
                                      <th>Email Id</th>
                                      <th>Dob</th>
                                      <th>Doj</th>
                                      <th>Status</th>
                                      
                                      <th>Count</th>
                                      
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 getSearchTeacherS($type,$status);
									 while($row = mysqli_fetch_array($getteacherS)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <td><center><?php echo $row['name']; ?></td>
                                      <td><center><?php echo $row['father_husband_name']; ?></td>
                                      <td><center><?php echo $row['mobile_no']; ?></td>
                                      <td><center><?php echo $row['email_id']; ?></td>
                                      <td><center><?php echo $row['dob']; ?></td>
                                      <td><center><?php echo $row['doj']; ?></td>
                                      <td><center><?php if($row['status'] == 'A') { echo 'Active'; } else if($row['status'] == 'L') { echo 'Left'; } ?></td>
                                      
                                      <?php if($row['entry_count'] <= 0) { ?>
                                      <td style="background:#F00;"><center><?php echo $row['entry_count']; ?></td>
                                      <?php } else { ?>
                                      <td><center><?php echo $row['entry_count']; ?></td>
                                      <?php } ?>
                                    
                                      <td width="100px;"><a href="<?php echo WB_URL.'teacher?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>
                                      <a target="_blank" href="<?php echo WB_URL.'users/manageTpanel/Log_Panel/'.$row['id']; ?>" class="btn btn-danger btn-mini">tPanel</a>
                                        <?php /*?><a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageTeacher/Delete_Teacher/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a><?php */?></td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  
                                  </tbody>
                                </table>
                                
                                
                                
                                <table class="table table-bordered data-table1" id="example_export" style="display:none;">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>User ID</th>
                                      <th>Name</th>
                                      <th>Father/Husband Name</th>
                                      <th>Gender</th>
                                      <th>DOB</th>
                                      <th>DOJ</th>
                                      <th>Mobile No.</th>
                                      <th>Email Id</th>
                                      <th>Address</th>
                                      
                                      <th>Religion</th>
                                      <th>Marital Status</th>
                                      <th>Academic Qualification</th>
                                      <th>Professional Qualification</th>
                                      <th>Nature of Appointment</th>
                                      
                                      <th>CAT</th>
                                      <th>UAN</th>
                                      <th>AADHAR No.</th>
                                      <th>PAN No.</th>
                                      <th>Account No.</th>
                                      <th>Bank</th>
                                      <th>IFSC</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									  getSearchTeacherS($type,$status);
									 while($row = mysqli_fetch_array($getteacherS)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><center><?php echo $row['pf_no']; ?></td>
                                      <td><center><?php echo $row['name']; ?></td>
                                      <td><center><?php echo $row['father_husband_name']; ?></td>
                                      <td><center><?php if($row['gender'] == 'M') { echo 'Male'; } else if($row['gender'] == 'F') { echo 'Female'; } ?></td>
                                      <td><center><?php echo $row['dob']; ?></td>
                                      <td><center><?php echo $row['doj']; ?></td>
                                      <td><center><?php echo $row['mobile_no']; ?></td>
                                      <td><center><?php echo $row['email_id']; ?></td>
                                      <td><center><?php echo $row['address']; ?></td>
                                      
                                      <td><center><?php echo $row['religion_name']; ?></td>
                                      <td><center><?php if($row['marital_status'] == 'M') { echo 'Married'; } else if($row['marital_status'] == 'U') { echo 'Unmarried'; } ?></td>
                                      <td><center><?php echo $row['academic_qualif']; ?></td>
                                      <td><center><?php echo $row['professional_qualif']; ?></td>
                                      <td><center><?php echo $row['appointment_nature']; ?></td>
                                      
                                      <td><center><?php echo $row['cat']; ?></td>
                                      <td><center><?php echo $row['uan']; ?></td>
                                      <td><center><?php echo $row['uid']; ?></td>
                                      <td><center><?php echo $row['pan_no']; ?></td>
                                      <td><center><?php echo $row['ac_no']; ?></td>
                                      <td><center><?php echo $row['bank_name']; ?></td>
                                      <td><center><?php echo $row['ifsc_code']; ?></td>
                                      
                                    
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  
                                  </tbody>
                                </table>
                              </div>
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
             
             
             <?php if($action_type == 'viewonly') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Teacher</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search Teacher</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							       $search = ''; $type = 'All';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['type']))
										{
											$type = $_GET['type'];
										}
										
										if(isset($_GET['status']))
										{
											$status = $_GET['status'];
										}
									}
							  ?>
                                          
                            <form name="filter_from" method="get" action="<?php echo WB_URL.'teacher' ?>">
                                <input type="hidden" name="q" value="viewonly" />
                               
                                <select name="type" id="type" style="width:220px;" required>
                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      get_teacher_type('D002');
                                                      while($row_teacher_type = mysqli_fetch_array($getteachertype)) {
                                                    ?>
                                                     <option value="<?php echo $row_teacher_type['cd_subcodes'] ?>"<?php if($type == $row_teacher_type['cd_subcodes']) { echo 'selected="selected"'; } ?>><?php echo $row_teacher_type['cd_desc'] ?></option>
                                                     <?php } ?>
                                        </select>
                                
                                <select name="status" style="width:220px;">
                                    <option value="A" <?php if($status == "A") { echo 'selected="selected"'; } ?>>Active</option>
                                    <option value="L" <?php if($status == "L") { echo 'selected="selected"'; } ?>>Left</option>
                                     
                                </select>
                                
                                <input type="submit" class="btn btn-primary" name="search" value="Search" />
                                
                                 <!--<button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>-->
                            </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>

                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      
                                      <th>Name</th>
                                      <th>Father/Husband Name</th>
                                      <th>Mobile No.</th>
                                      <th>Email Id</th>
                                      <th>Dob</th>
                                      <th>Doj</th>
                                      <th>Status</th>
                                      
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 getSearchTeacherS($type,$status);
									 while($row = mysqli_fetch_array($getteacherS)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <td><center><?php echo $row['name']; ?></td>
                                      <td><center><?php echo $row['father_husband_name']; ?></td>
                                      <td><center><?php echo $row['mobile_no']; ?></td>
                                      <td><center><?php echo $row['email_id']; ?></td>
                                      <td><center><?php echo $row['dob']; ?></td>
                                      <td><center><?php echo $row['doj']; ?></td>
                                      <td><center><?php if($row['status'] == 'A') { echo 'Active'; } else if($row['status'] == 'L') { echo 'Left'; } ?></td>
                                      
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  
                                  </tbody>
                                </table>
                                
                                
                                
                                <table class="table table-bordered data-table1" id="example_export" style="display:none;">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>User ID</th>
                                      <th>Name</th>
                                      <th>Father/Husband Name</th>
                                      <th>Gender</th>
                                      <th>DOB</th>
                                      <th>DOJ</th>
                                      <th>Mobile No.</th>
                                      <th>Email Id</th>
                                      <th>Address</th>
                                      
                                      <th>Religion</th>
                                      <th>Marital Status</th>
                                      <th>Academic Qualification</th>
                                      <th>Professional Qualification</th>
                                      <th>Nature of Appointment</th>
                                      
                                      <th>CAT</th>
                                      <th>UAN</th>
                                      <th>AADHAR No.</th>
                                      <th>PAN No.</th>
                                      <th>Account No.</th>
                                      <th>Bank</th>
                                      <th>IFSC</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									  getSearchTeacherS($type,$status);
									 while($row = mysqli_fetch_array($getteacherS)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><center><?php echo $row['pf_no']; ?></td>
                                      <td><center><?php echo $row['name']; ?></td>
                                      <td><center><?php echo $row['father_husband_name']; ?></td>
                                      <td><center><?php if($row['gender'] == 'M') { echo 'Male'; } else if($row['gender'] == 'F') { echo 'Female'; } ?></td>
                                      <td><center><?php echo $row['dob']; ?></td>
                                      <td><center><?php echo $row['doj']; ?></td>
                                      <td><center><?php echo $row['mobile_no']; ?></td>
                                      <td><center><?php echo $row['email_id']; ?></td>
                                      <td><center><?php echo $row['address']; ?></td>
                                      
                                      <td><center><?php echo $row['religion_name']; ?></td>
                                      <td><center><?php if($row['marital_status'] == 'M') { echo 'Married'; } else if($row['marital_status'] == 'U') { echo 'Unmarried'; } ?></td>
                                      <td><center><?php echo $row['academic_qualif']; ?></td>
                                      <td><center><?php echo $row['professional_qualif']; ?></td>
                                      <td><center><?php echo $row['appointment_nature']; ?></td>
                                      
                                      <td><center><?php echo $row['cat']; ?></td>
                                      <td><center><?php echo $row['uan']; ?></td>
                                      <td><center><?php echo $row['uid']; ?></td>
                                      <td><center><?php echo $row['pan_no']; ?></td>
                                      <td><center><?php echo $row['ac_no']; ?></td>
                                      <td><center><?php echo $row['bank_name']; ?></td>
                                      <td><center><?php echo $row['ifsc_code']; ?></td>
                                      
                                    
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  
                                  </tbody>
                                </table>
                              </div>
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
             
            
            <?php if($action_type == 'add') { ?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Add Teacher</h5>

                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageTeacher/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Teacher">
                            
                              <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;"">User ID/PF No. <span class="red">*</span></label>
                                       
                                        <input type="text" placeholder="" class="span6 m-wrap" name="pf_no"> 
                                 		<span for="pf_no" generated="true" class="error-inline" id="error_pf" style="display:none;"></span>
                                       
                                     </div>    
                                     
                                     <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">Password <span class="red">*</span></label>
                                         <input type="password" placeholder="" class="span6 m-wrap" name="password">
                                         <span for="password" generated="true" class="error-inline" id="error_password" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;"">Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="name">
                                        <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                     </div>     
                                     
                                     <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;"">Gender <span class="red">*</span></label>
                                        <label>
                                          <input type="radio" name="gender" value="M" checked="checked" />
                                          Male
                                        </label>
                                        <label>
                                          
                                        <input type="radio" name="gender" value="F" />
                                          Female
                                        </label>
                                        <span for="gender" generated="true" class="error-inline" id="error_gender" style="display:none;"></span>
                                     </div>     
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">DOB <span class="red">*</span></label>
                                        <input type="text"  data-date="01-01-<?php echo date('Y', strtotime('-20 years')); ?>" data-date-format="dd-mm-yyyy" value="01-01-<?php echo date('Y', strtotime('-4 years')); ?>" class="datepicker span5" name="dob">
                                      <span for="dob" generated="true" class="error-inline" id="error_dob" style="display:none;"></span>  
                                     </div>   
                                     
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">DOJ <span class="red">*</span></label>
                                        <input type="text"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5" name="doj">
                                        <span for="doj" generated="true" class="error-inline" id="error_doj" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Mobile No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mobile_no">
                                        <span for="mobile_no" generated="true" class="error-inline" id="error_mobile" style="display:none;"></span>
                                     </div>   
                                     <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Email Id <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="email_id">
                                        <span for="email_id" generated="true" class="error-inline" id="error_email" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Father's / Husband Name</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="father_husband_name">
                                     </div>   
                                     
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">CAT</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="cat">
                                     </div> 
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Address</label>
                                        <textarea class="span6" name="address" ></textarea>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                     
                                     </div>   
                              </div>
                              
                              
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">UAN</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="uan">
                                     </div>   
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">UID</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="uid">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">PAN No.</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="pan_no">
                                     </div>   
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">BANK AC No.</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="ac_no">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Bank Name</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="bank_name">
                                     </div>   
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">IFSC Code</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="ifsc_code">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Religion</label>
                                        <select name="religion" style="width:220px;">
                                            <?php
                                              get_religion();
                                              while($row_religion = mysqli_fetch_array($getreligion)) {
                                            ?>
                                             <option value="<?php echo $row_religion['id'] ?>"><?php echo $row_religion['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                     </div>   
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Marital Status</label>
                                        <select name="marital_status" style="width:220px;">
                                            <option value="M">Married</option>
                                            <option value="U">Unmarried</option>
                                        </select>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Academic Qualification</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="academic_qualif">
                                     </div>   
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Professional Qualification</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="professional_qualif">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Nature of Appointment</label>
                                        <select name="appointment_nature" style="width:220px;">
                                            <option value="Contract">Contract</option>
                                            <option value="Probation">Probation</option>
                                            <option value="Permanent">Permanent</option>
                                        </select>
                                     </div>   
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Status</label>
                                        <select name="status" style="width:220px;">
                                            <option value="A">ACTIVE</option>
                                            <option value="L">LEFT</option>
                                        </select>
                                     </div>   
                                     <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;">Type</label>
                                          <select name="type" id="type" style="width:220px;" required>
                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      get_teacher_type('D002');
                                                      while($row_teacher_type = mysqli_fetch_array($getteachertype)) {
                                                    ?>
                                                     <option value="<?php echo $row_teacher_type['cd_subcodes'] ?>"><?php echo $row_teacher_type['cd_desc'] ?></option>
                                                     <?php } ?>
                                        </select> 
                                     </div>   
                              </div>
                              
                              
                              
                              
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
                                
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
    
  				</div> 
              
          <?php } ?>
          
          <?php if($action_type == 'edit') {
			  $tid = $_REQUEST['edit'];
			  get_teacher_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Teacher</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageTeacher/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_Teacher">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;"">User ID/PF No. <span class="red">*</span></label>
                                       
                                        <input type="text" placeholder="" class="span6 m-wrap" name="pf_no" value="<?php echo $pf_no; ?>"> 
                                 		<span for="pf_no" generated="true" class="error-inline" id="error_pf" style="display:none;" ></span>
                                       
                                     </div>    
                                     
                                     <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">Password <span class="red">*</span></label>
                                         <input type="password" placeholder="" class="span6 m-wrap" name="password">
                                         <span for="password" generated="true" class="error-inline" id="error_password" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;"">Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="name" value="<?php echo $name; ?>">
                                        <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                     </div>     
                                     
                                     <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;"">Gender <span class="red">*</span></label>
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
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">DOB <span class="red">*</span></label>
                                        <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($dob)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($dob)); ?>" class="datepicker span5" name="dob">
                                      <span for="dob" generated="true" class="error-inline" id="error_dob" style="display:none;"></span>  
                                     </div>   
                                     
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">DOJ <span class="red">*</span></label>
                                        <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($doj)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($doj)); ?>" class="datepicker span5" name="doj">
                                        <span for="doj" generated="true" class="error-inline" id="error_doj" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Mobile No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mobile_no" value="<?php echo $mobile_no; ?>">
                                        <span for="mobile_no" generated="true" class="error-inline" id="error_mobile" style="display:none;"></span>
                                     </div>   
                                     <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Email Id <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="email_id" value="<?php echo $email_id; ?>">
                                        <span for="email_id" generated="true" class="error-inline" id="error_email" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Father's / Husband Name</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="father_husband_name" value="<?php echo $t_father_husband_name; ?>">
                                     </div>   
                                     
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">CAT</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="cat" value="<?php echo $cat; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Address</label>
                                        <textarea class="span6" name="address" ><?php echo $address; ?></textarea>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                     
                                     </div>   
                              </div>
                              
                              
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">UAN</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="uan" value="<?php echo $uan; ?>">
                                     </div>   
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">UID</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="uid" value="<?php echo $uid; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">PAN No.</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="pan_no" value="<?php echo $pan_no; ?>">
                                     </div>   
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">BANK AC No.</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="ac_no" value="<?php echo $ac_no; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Bank Name</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="bank_name" value="<?php echo $bank_name; ?>">
                                     </div>   
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">IFSC Code</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="ifsc_code" value="<?php echo $ifsc_code; ?>">
                                     </div>   
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Religion</label>
                                        <select name="religion" style="width:220px;">
                                            <?php
                                              get_religion();
                                              while($row_religion = mysqli_fetch_array($getreligion)) {
                                            ?>
                                             <option value="<?php echo $row_religion['id'] ?>" <?php if($t_religion_id == $row_religion['id']) { echo 'selected="selected"'; } ?>><?php echo $row_religion['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                     </div>   
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Marital Status</label>
                                        <select name="marital_status" style="width:220px;">
                                            <option value="M" <?php if($t_marital_status == "M") { echo 'selected="selected"'; } ?>>Married</option>
                                            <option value="U" <?php if($t_marital_status == "U") { echo 'selected="selected"'; } ?>>Unmarried</option>
                                        </select>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Academic Qualification</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="academic_qualif" value="<?php echo $t_academic_qualif; ?>">
                                     </div>   
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Professional Qualification</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="professional_qualif" value="<?php echo $t_professional_qualif; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Nature of Appointment</label>
                                        <select name="appointment_nature" style="width:220px;">
                                            <option value="Contract" <?php if($t_appointment_nature == "Contract") { echo 'selected="selected"'; } ?>>Contract</option>
                                            <option value="Probation" <?php if($t_appointment_nature == "Probation") { echo 'selected="selected"'; } ?>>Probation</option>
                                            <option value="Permanent" <?php if($t_appointment_nature == "Permanent") { echo 'selected="selected"'; } ?>>Permanent</option>
                                        </select>
                                     </div>   
                                     
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Status</label>
                                        <select name="status" style="width:220px;">
                                            <option value="A" <?php if($status == "A") { echo 'selected="selected"'; } ?> >ACTIVE</option>
                                            <option value="L" <?php if($status == "L") { echo 'selected="selected"'; } ?>>LEFT</option>
                                        </select>
                                     </div>   
                                     <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;">Type</label>
                                          <select name="type" id="type" style="width:220px;" required>
                                        
													<?php
                                                      get_teacher_type('D002');
                                                      while($row_teacher_type = mysqli_fetch_array($getteachertype)) {
                                                    ?>
                                                     <option value="<?php echo $row_teacher_type['cd_subcodes'] ?>"<?php if($t_type == $row_teacher_type['cd_subcodes']) { echo 'selected="selected"'; } ?>><?php echo $row_teacher_type['cd_desc'] ?></option>
                                                     <?php } ?>
                                        </select>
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
		document.getElementById('error_email').innerHTML  = "Please enter Email";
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
get_index_footer();
?>