<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='pending' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='link'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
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

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Fee Plan Details</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Fee Plan Details</h5>
                                
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							         $search = ''; $std_id = ''; $section_id = ''; $admission_no = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['stdsearch']))
										{
											$std_id = $_GET['stdsearch'];
										}
										
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
										
										if(isset($_GET['admission_no']))
										{
											$admission_no = $_GET['admission_no'];
										}
										
									}
							  ?>
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'feeplan' ?>">
                                            <input type="hidden" name="q" value="view" />
                                                Std : 
                                                <select name="stdsearch" id="stdsearch" style="width:220px;">
                                                   <option value="" selected>--- Select One ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                                Section :
                                                <span id="div_sectionsearch">
                                                <select name="section" style="width:220px;">
                                                  <option value="All">--- All ---</option>
													<?php
													 if(!empty($std_id)) {
													  get_std_section($std_id);
													  while($row_sec = mysqli_fetch_array($getstdsection)) {
													?>
													 <option value="<?php echo $row_sec['id'] ?>" <?php if($section_id == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
													 <?php } } ?>
                                                </select>
                                                </span>
                                                Admission No. : 
                                                <input type="text" name="admission_no"  style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      
                                      <th width="70px;">Sl. No.</th>
                                      <th>Std</th>
                                      <th>Student</th>
                                      
                                      <th>Month</th>
                                      
                                      <th>Plan Amt.</th>
                                      <th>Concession Amt.</th>
                                      <th>Fine Amt.</th>
                                      <th>Total Amt.</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 
									 $plan_amt = 0;
									 $concession_amt = 0;
									 $fine_amt =0;
									 $total_amt = 0;
									 
									 if(isset($_GET['search']))
									 {
										 //get_student_id($admission_no);
										 //if(!empty($A_student_id)) {
											 
										     //calculate_student_fine($fin_year, $A_student_id);
											 search_feeplan($fin_year, $search, $std_id, $section_id, $admission_no);
											 while($row = mysqli_fetch_array($searchfeeplan)) {
												 
												 $plan_amt+=$row['fee_amt'];
												 $concession_amt+=$row['concession_amt'];
												 $fine_amt+=$row['fine_amt'];
										  ?>
										  
											<tr class="gradeX">
											 
											  <td width="70px;"><center><?php echo $cnt ?></td>
											  <td><?php echo $row['std_name']; ?></td>
											  <td><?php echo $row['student_name']; ?> (<?php echo $row['admission_no']; ?>)</td>
											 
											  <td><?php echo $row['month_name']; ?></td>
											  
											  <td><?php echo $row['fee_amt']; ?></td>
											  <td><?php echo $row['concession_amt']; ?></td>
											  <td><?php echo $row['fine_amt']; ?></td>
											  <td><?php echo $row['total_amt']; ?></td>
											  
											</tr>
										  <?php
											 $cnt++;
											 }
											 $total_amt = $plan_amt-$concession_amt+$fine_amt;
									 
										 //} ////if not empty student id
									 
									} //if SEARCH
								  ?>  
                                  </tbody>
                                </table>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Total</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                              
                                                
                                                
                                                Plan Amt : 
                                                <input type="text" class="span2" name="no_records" readonly="readonly" style="margin-bottom: 0px;" value="<?php echo $plan_amt; ?>" />
                                                
                                                
                                                Concession Amt : 
                                                <input type="text" class="span2" name="no_records" readonly="readonly" style="margin-bottom: 0px;" value="<?php echo $concession_amt; ?>" />
                                                
                                                Fine Amt : 
                                                <input type="text" class="span2" name="no_records" readonly="readonly" style="margin-bottom: 0px;" value="<?php echo $fine_amt; ?>" />
                                                
                                                
                                                Total Amt : 
                                                <input type="text" class="span2" name="no_records" readonly="readonly" style="margin-bottom: 0px;" value="<?php echo $total_amt; ?>" />
                                                
                                          
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
             
            
      <?php if($action_type == 'pending') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Pending Students for Fee Plan</h5>
                              </div>
                              
                          <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeeplan/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Feeplan">
                           
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
                              </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      
                                      <th width="70px;">Sl. No.</th>
                                      <th>Select</th>
                                      <th>Class</th>
                                      <th>Section</th>
                                      <th>Roll No.</th>
                                      <th>Admission No.</th>
                                      <th>Student's Name</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 
											 search_pending_students_for_feeplan($fin_year, '','','');
											 while($row = mysqli_fetch_array($search_p_students_feeplan)) {
											     
											     $checked = 'checked';
											     if($cnt > 100)
											     {
											         $checked = '';
											     }
												 
										  ?>
										  
											<tr class="gradeX">
											 
											  <td width="70px;"><center><?php echo $cnt ?></td>
											   <td>
                                                 <input class="snt" <?php echo $checked; ?> name="sn[<?php echo $row['id']; ?>]" id="sn_<?php echo $row['fp_id']; ?>" type="checkbox" value="<?php echo $row['id']; ?>" />
                                              </td>
											  <td><?php echo $row['std_name']; ?></td>
											  <td><?php echo $row['sec_name']; ?> </td>
											 
											  <td><?php echo $row['roll_no']; ?></td>
											  <td><?php echo $row['admission_no']; ?></td>
											  <td><?php echo $row['name']; ?></td>
										
											  
											</tr>
										  <?php
											 $cnt++;
											 }
										
								  ?>  
                                  </tbody>
                                </table>
                              </div>
                              </form>
                            
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>       
          
</div>

<?php 
get_index_footer();
?>