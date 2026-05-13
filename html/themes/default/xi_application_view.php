<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='aview' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='scrutiny'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	$("#print").click(function() {
		 
		  var finyear = $('#finyear').val();
		  var own_school = $('#own_school').val();
		  var stream_code = $('#stream_code').val();
		  var app_status = $('#app_status').val();
          var url  = '<?php echo WB_URL.'print_app_xi' ?>';

		 var UrlToPass = url+'?q=printapp&finyear='+finyear+'&own_school='+own_school+'&stream='+stream_code+'&app_status='+app_status+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
	 
	 $("#print_marks").click(function() {
		 
		  var finyear = $('#finyear').val();
		  var stream_code = $('#stream_code').val();
          var url  = '<?php echo WB_URL.'print_xi_marks' ?>';

		 var UrlToPass = url+'?q=printmarks&finyear='+finyear+'&stream_code='+stream_code+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
	 
	 $("#print_marks_os").click(function() {
		 
		  var finyear = $('#finyear').val();
		  var stream_code = $('#stream_code').val();
          var url  = '<?php echo WB_URL.'print_xi_marks' ?>';

		 var UrlToPass = url+'?q=printmarks_os&finyear='+finyear+'&stream_code='+stream_code+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
});
</script>

<style>
td
{
	font-size:11px !important;
}
</style>

<div id="content">
  
     <?php if($action_type == 'view') { ?>
              
              <div id="content-header">
                    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
                    <h1>XI Applications</h1>
              </div>
              
              
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                     
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>View Applications</h5>
                                 
                              </div>
                              
                              <div class="widget-content nopadding" >
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content" style="float: left;">
                                          
                               <?php
							         $search = ''; $finyear = ''; $own_school = ''; $app_status = 'All'; $stream_code = 'All';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['finyear']))
										{
											$finyear = $_GET['finyear'];
										}
										
										if(isset($_GET['own_school']))
										{
											$own_school = $_GET['own_school'];
										}
										
										if(isset($_GET['app_status']))
										{
											$app_status = $_GET['app_status'];
										}
										
										if(isset($_GET['stream_code']))
										{
											$stream_code = $_GET['stream_code'];
										}
										
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'xi_application_view' ?>">
                                            <div class="frm-lefts">
                                            <input type="hidden" name="q" value="view" />
                                               <span> Academic Year : </span>
                                                <select name="finyear" id="finyear" required style="width:220px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                School :
                                                <select name="own_school" id="own_school" style="width:220px;">
                                                        <?php if($_SESSION['authority'] != "3") { ?>
                                                        <option value="All">All</option>
                                                        <option value="Y" <?php if($own_school == "Y") { echo 'selected="selected"'; } ?>><?php echo $school_short_name; ?></option><?php } ?>
                                                        <option value="N" <?php if($own_school == "N") { echo 'selected="selected"'; } ?>>Other School</option>
                                                 </select>
                                               </div>
                                                
                                                <div class="frm-lefts">
                                                Status : 
                                                <select name="app_status" id="app_status" style="width:220px;">
                                                        <option value="All" <?php if($app_status == "All") { echo 'selected="selected"'; } ?>>All</option>
                                                        <option value="A" <?php if($app_status == "A") { echo 'selected="selected"'; } ?>>Approved</option>
                                                        <option value="H" <?php if($app_status == "H") { echo 'selected="selected"'; } ?>>Hold</option>
                                                        <option value="D" <?php if($app_status == "D") { echo 'selected="selected"'; } ?>>Declined</option>
                                                 </select>
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                Stream : 
                                                <select name="stream_code" id="stream_code" style="width:220px;">
                                                         <option value="All" <?php if($stream_code == "All") { echo 'selected="selected"'; } ?>>All</option>
                                                         <option value="001" <?php if($stream_code == "001") { echo 'selected="selected"'; } ?>>Arts</option>
                                            
                                                         <option value="003" <?php if($stream_code == "003") { echo 'selected="selected"'; } ?>>Commerce</option>
                                                         <option value="004" <?php if($stream_code == "004") { echo 'selected="selected"'; } ?>>Bio Science</option>
                                                         <option value="005" <?php if($stream_code == "005") { echo 'selected="selected"'; } ?>>Pure Science</option>
                                                 </select>
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                <button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>
                                                </div>
                                                
                                                <?php if($_SESSION['authority'] == "1") { ?>
                                                <div class="frm-lefts">
                                                <input type="button" name="Print" id="print" value="Print Form" class="btn btn-success">
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="button" name="PrintMarks" id="print_marks" value="Print Marks" class="btn btn-success">
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="button" name="PrintMarksOtherStudent" id="print_marks_os" value="Print Marks - OS" class="btn btn-success">
                                                </div>
                                                <?php } ?>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <?php
							      //category_count_applications_xi($finyear, $own_school);
								//  echo '<p style="color: #006dcc;  margin-left: 10px; font-weight: bold;">No. of Applications : '.$category_no_of_appl.' (Boys - '.$category_no_of_appl_boy.', Girls - '.$category_no_of_appl_girl.')</p>';
							  ?>
                              
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <!--<th width="50px;"><input type="checkbox" id="title-checkbox" name="title-checkbox" /></th>
                                      <th width="70px;">Sl. No.</th>-->
                                      <th width="70px;">Sl. No.</th>
                                      <th>Stream</th>
                                      <th>Apl No.</th>
                                      <th>Candidate's Name</th>
                                      <th>Father's Name</th>
                                      <th>Gender</th>
                                      <th width="160px;">School</th>
                                      <th>Status</th>
                                      <th>Action</th>
                                      <!--<th>Details</th>-->
                                      <?php if($_SESSION['authority'] == 1 || $_SESSION['authority'] == 0) { ?>
                                      <th>Action</th>
                                      
                                      <?php } ?>
                                      <th>Edit</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     search_applications_xi($finyear, $own_school, $app_status, $stream_code);
									 //echo $searchapplicationxi;
									 while($row = mysqli_fetch_array($searchapplicationxi)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                     <?php /*?> <td width="50px;"><center><input type="checkbox" name="fsid[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
                                      <td width="70px;"><center><?php echo $cnt ?></td><?php */?>
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php //echo $row['stream_code']; ?>
                                         <?php
                                          
                                            
                                            switch ($row['stream_code']) {
                                              case "005":
                                                echo "Pure Science";
                                                break;
                                              case "004":
                                                echo "Bio Science";
                                                break;
                                              case "003":
                                                echo "Commerce";
                                                break;
                                              case "001":
                                                echo "Arts";
                                                break;    
                                              default:
                                                echo "";
                                            }
                                            
                                         ?>
                                      
                                      </td>
                                      <td><?php echo $row['application_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      
                                      <?php if($row['admission_no'] != "") { 
									     get_student_details($row['student_id']);
									  ?>
                                      <td><?php echo $father_name; ?></td>
                                      <td><?php echo $sex; ?></td>
                                       <?php } else { ?>
                                       <td><?php echo $row['father_name']; ?></td>
                                       <td><?php echo $row['sex']; ?></td>
                                       <?php } ?>
                                      
                                      <?php if($row['admission_no'] != "") { ?>
                                      <td style="background:#006dcc; color:#fff"><center>KPS Kadma</td>
                                      <?php } else { ?>
                                      <td style="background:#bfcc00;"><?php echo $row['prev_school']; ?></td>
                                      <?php } ?>
                                      <td>
                                           <?php if($row['status'] == "P") {
											   echo 'New Application';
										   } else if($row['status'] == "A") {
											   echo 'Approved';
										   } else if($row['status'] == "H") {
											   echo 'Hold';
										   } else if($row['status'] == "R") {
											   echo 'Rejected';
										   }
										   else if($row['status'] == "S") {
											   echo 'Selected';
										   }
                                           ?>
                                      </td>
                                      
                                      <?php /*?><td width="100px;"><a target="_blank" href="<?php echo WB_URL.'application_details?q=view&req='.$row['id']; ?>" class="btn btn-primary btn-mini">View Details</a></td><?php */?>
                                      
                                      <?php /*?><td width="100px;"><a target="_blank" href="<?php echo WB_URL.'XIApplicationScrutiny?q=view&appreq='.$row['id']; ?>" class="btn btn-primary btn-mini">View Details</a></td><?php */?>
                                      
                                      <td width="100px;"><a target="_blank" href="<?php echo WB_URL.'xi_application_print?q=view&req='.$row['id']; ?>" class="btn btn-primary btn-mini">Print</a></td>  
                                      
                                      <?php if($_SESSION['authority'] == 1 || $_SESSION['authority'] == 0) { ?>
                                    
                                       <?php /*?> 
                                        <td width="100px;">
                                         <?php if($row['status'] == "R") { ?>
                                            Rejected
                                         <?php } else { ?>
                                        <a onclick="return confirm('Are you sure?')" href="<?php echo WB_URL.'users/manageApplicationXI/Re_Application/'.$row['id']; ?>" class="btn btn-danger btn-mini">Reject</a>
                                        <?php } ?>
                                        
                                        </td><?php */?>
                                        
                                      
                                      
                                      <td width="100px;"><a target="_blank" href="<?php echo WB_URL.'xi_application_details?q=view&req='.$row['id']; ?>" class="btn btn-primary btn-mini">View Details</a></td>  
                                     
                                      <?php } ?>
                                      
                                      <td><a href="<?php echo WB_URL.'xi_application_a?q=edit&req='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a></td>
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                
                                <!-- Hidden Table -->
                                 <table class="table table-bordered data-table1" id="example_export" style="display:none;">
                                  <thead>
                                    <tr>
                                      <th>Stream</th>
                                      <th>Form No.</th>
                                      <th>Class</th>
                                      <th>Candidate's Name</th>
                                      <th>School</th>
                                      <th>Gender</th>
                                      <th>Date of Birth</th>
                                      <th>Place of Birth</th>
                                      <th>Dist. of Birth</th>
                                      <th>State of Birth</th>
                                      <th>Aadhar No. of Candidate</th>
                                     
                                      
                                      <th>Religion</th>
                                      
                                      <th>Father's Name</th>
                                      <th>Father's Qualification</th>
                                      <th>Father's Occupation</th>
                                      <th>Father's Firm</th>
                                      
                                      <th>Father's Mobile No.</th>
                                      <th>Father's Email ID</th>
                                      
                                      <th>Mother's Name</th>
                                      <th>Mother's Qualification</th>
                                      <th>Mother's Occupation</th>
                                      <th>Mother's Firm</th>
                                     
                                      <th>Mother's Mobile No.</th>
                                      <th>Mother's Email ID</th>
                                      
                                      <th>Address</th>
                                      <th>District</th>
                                      <th>City</th>
                                      <th>State</th>
                                      <th>Pincode</th>
                                      
                                    
                                     
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     search_applications_xi($finyear, $own_school, $app_status, $stream_code);
									 //echo $searchapplicationxi;
									 while($row = mysqli_fetch_array($searchapplicationxi)) {
								  ?>
                                  
                                    <tr class="gradeX tbl_appl">
                                      
                                      <td><?php //echo $row['stream_code']; ?>
                                         <?php
                                          
                                            
                                            switch ($row['stream_code']) {
                                              case "005":
                                                echo "Pure Science";
                                                break;
                                              case "004":
                                                echo "Bio Science";
                                                break;
                                              case "003":
                                                echo "Commerce";
                                                break;
                                              case "001":
                                                echo "Arts";
                                                break;    
                                              default:
                                                echo "";
                                            }
                                            
                                         ?>
                                      
                                      </td>
                                      <td><?php echo $row['application_no']; ?></td>
                                      <td><?php echo $row['std_name']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <?php if($row['admission_no'] != "") { ?>
                                      <td style="background:#006dcc; color:#fff"><center>KPS Kadma</td>
                                      <?php } else { ?>
                                      <td style="background:#bfcc00;"><?php echo $row['prev_school']; ?></td>
                                      <?php } ?>
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo $row['dob']; ?></td>
                                      <td><?php echo $row['birth_place']; ?></td>
                                      <td><?php echo $row['birth_district']; ?></td>
                                      <td><?php echo $row['birth_state']; ?></td>
                                      <td><?php echo $row['student_aadhar']; ?></td>
                                      
                                      
                                      
                                      <td><?php echo $row['religion_name']; ?></td>
                                      
                                      <td><?php echo $row['father_name']; ?></td>
                                      <td><?php echo $row['father_qualification']; ?></td>
                                      <td><?php echo $row['father_occupation']; ?></td>
                                      <td><?php echo $row['father_firm_name']; ?></td>
                                     
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      <td><?php echo $row['email_id']; ?></td>
                                      
                                      <td><?php echo $row['mother_name']; ?></td>
                                      <td><?php echo $row['mother_qualification']; ?></td>
                                      <td><?php echo $row['mother_occupation']; ?></td>
                                      <td><?php echo $row['mother_firm_name']; ?></td>
                                    
                                      <td><?php echo $row['mother_mobile_no']; ?></td>
                                      <td><?php echo $row['mother_email_id']; ?></td>
                                      
                                      <td><?php echo $row['address']; ?></td>
                                      <td><?php echo $row['district']; ?></td>
                                      <td><?php echo $row['city']; ?></td>
                                      <td><?php echo $row['state']; ?></td>
                                      <td><?php echo $row['pincode']; ?></td>
                                      
                                     
                                      
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
								  
                              </div>
                            </div>
                        
                      </div>
                    </div>
    
  				</div>
                    
     <?php } ?>
     
     
     <?php if($action_type == 'scrutiny') { ?>
              
              <div id="content-header">
                    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
                    <h1>Scrutiny</h1>
                  </div>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Scrutiny</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageScrutiny/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="start_scrutiny">
                              
                              <div class="control-group">
                                <label class="control-label">Academic Year</label>
                                <div class="controls">
                                      <select name="finyear" id="finyear" required style="width:220px;">
                                        <?php
                                          get_all_fin_year_desc();
                                          while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                        ?>
                                         <option value="<?php echo $row_finyear['finyear'] ?>"><?php echo $row_finyear['from_to'] ?></option>
                                         <?php } ?>
                                   </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Category</label>
                                <div class="controls">
                                     <select name="category" style="width:220px;">
                                            <option value="All">All</option>
                                            <?php
                                              get_category();
                                              while($row_category = mysqli_fetch_array($getcategory)) {
                                            ?>
                                             <option value="<?php echo $row_category['id'] ?>"><?php echo $row_category['name'] ?></option>
                                             <?php } ?>
                                     </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Application Status</label>
                                <div class="controls">
                                     <select name="app_status" style="width:220px;">
                                            <option value="All">All</option>
                                            <option value="A">Approved</option>
                                            <option value="H">Hold</option>
                                            <option value="D">Declined</option>
                                     </select>
                                </div>
                              </div>
                              
                              <div class="form-actions">
                                <input type="submit" value="Start Scrutiny" class="btn btn-success">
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