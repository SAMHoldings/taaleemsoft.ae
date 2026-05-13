<?php
get_index_header();
?>
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	$("#std").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#div_section'); 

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

<style>
.frm-lefts {
    width: 185px;
}
.frm-lefts-300 {
    float:left;
    width: 305px;
}
</style>

<div id="content">
<!--breadcrumbs-->
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
  </div>
<!--End-breadcrumbs-->

<!--Action boxes-->
  <div class="container-fluid">
    <div class="quick-actions_homepage">
      <ul class="quick-actions">
        <?php /*?><li class="bg_lb"> <a href="<?php echo WB_URL; ?>dashboard"> <i class="icon-dashboard"></i> My Dashboard </a> </li><?php */?>
        
        <?php if($_SESSION['authority'] != "0" && $_SESSION['authority'] != "6") { ?>
        <li class="bg_lg"> <a href="<?php echo WB_URL; ?>student?q=view"> <i class="icon-signal"></i> Manage Student</a> </li>
        <?php if($_SESSION['authority'] != "5") { ?>
        <li class="bg_ls"> <a href="<?php echo WB_URL; ?>worksheets?q=view"> <i class="icon-th-list"></i>Worksheets</a> </li>
        <li class="bg_lo"> <a href="<?php echo WB_URL; ?>report_attendance_daily?q=view"> <i class="icon-th"></i> Daily Attendance Report</a> </li>
        <?php } ?>
        
        <li class="bg_ls"> <a href="<?php echo WB_URL; ?>report_student?q=view"> <i class="icon-th-list"></i>Student Strength Report</a> </li>
        <li class="bg_lo"> <a href="<?php echo WB_URL; ?>report_feereceive?q=view"> <i class="icon-th-list"></i> Fee Received Report</a> </li>
        <li class="bg_lg"> <a href="<?php echo WB_URL; ?>teacher?q=view"> <i class="icon-th-list"></i>Teachers</a> </li>
        
        <?php } ?>
        
        <?php if($_SESSION['authority'] == "1") { ?>
         <li class="bg_lg"> <a href="<?php echo WB_URL; ?>report_feedue_summary?q=view"> <i class="icon-th"></i> Fee Summary</a> </li>
         <li class="bg_ls"> <a href="<?php echo WB_URL; ?>report_feedue?q=view_due"> <i class="icon-th"></i> Fee Due Report</a> </li>
         <li class="bg_lo"> <a href="<?php echo WB_URL; ?>report_student_tc?q=view"> <i class="icon-th"></i> Student SLC Report</a> </li>
        <?php } ?>
        
        <?php if($_SESSION['authority'] == "0") { ?>
        <li class="bg_lg"> <a href="<?php echo WB_URL; ?>student?q=view"> <i class="icon-signal"></i> Manage Student</a> </li>
        <li class="bg_ls"> <a href="<?php echo WB_URL; ?>application?q=aview"> <i class="icon-th"></i> Applications</a> </li>
        <li class="bg_lg"> <a href="<?php echo WB_URL; ?>application?q=scrutiny"> <i class="icon-th"></i> Form Scrutiny</a> </li>
        <li class="bg_lo"> <a href="<?php echo WB_URL; ?>app_lottery?q=lottery"> <i class="icon-th"></i> Lottery</a> </li>
        
        <?php /*?><li class="bg_lg"> <a href="<?php echo WB_URL; ?>application?q=aview"> <i class="icon-th"></i> Approved</a> </li>
        <li class="bg_lo"> <a href="<?php echo WB_URL; ?>application?q=aview"> <i class="icon-th"></i> Hold</a> </li>
        <li class="bg_ls"> <a href="<?php echo WB_URL; ?>application?q=aview"> <i class="icon-fullscreen"></i> Rejected</a> </li><?php */?>
        <?php } ?>
        
         <?php if($_SESSION['authority'] == "5") { ?>
        <li class="bg_ls"> <a href="<?php echo WB_URL; ?>feereceive?q=add"> <i class="icon-fullscreen"></i> Fee Receive</a> </li>
        <?php } ?>

      </ul>
    </div>
<!--End-Action boxes-->    

    <hr/>
    
  </div>
  
  <?php if($_SESSION['authority'] == "1" || $_SESSION['authority'] == "5") { ?>
  <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Due Fees Details</h5>
                                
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
							         $search = ''; $std_id = ''; $section_id = '';
							         $from_date = date('d-m-Y');
									 $to_date = date('d-m-Y');
									 $itemduedate = 'All';
									if(isset($_GET['search']))
									{
										$search = 'search';
										if(isset($_GET['itemduedate']))
										{
											$itemduedate = $_GET['itemduedate'];
										}
										if(isset($_GET['from_date']))
										{
											$from_date = $_GET['from_date'];
										}
										if(isset($_GET['to_date']))
										{
											$to_date = $_GET['to_date'];
										}
										if(isset($_GET['std']))
										{
											$std_id = $_GET['std'];
										}
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
										
									}
							  ?>
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'dashboard' ?>">
                                            <input type="hidden" name="q" value="view" />
                                                 <div class="frm-lefts">  
                                               <span> Fee Item : </span>
                                                <select name="itemduedate" id="itemduedate" required style="width:200px;">
                                                   <option value="All" <?php if($itemduedate == 'All') { echo 'selected="selected"'; } ?>>--- All ---</option>
													<?php
                                                      get_fee_item_due_date($fin_year);
                                                      while($row_f = mysqli_fetch_array($getfeeitemduedate)) {
                                                    ?>
                                                     <option value="<?php echo $row_f['due_date'] ?>" <?php if($row_f['due_date'] == $itemduedate) { echo 'selected="selected"'; } ?> ><?php echo $row_f['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                            </div>
                                                
                                              <div class="frm-lefts">
                                            
                                               <span> From Date : </span>
                                                   <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span9" name="from_date" required>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <span> To Date : </span>
                                                   <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span9" name="to_date" required>
                                               </div>
                                              
                                              <div class="frm-lefts">  
                                               <span> Class : </span>
                                                <select name="std" id="std" required style="width:200px;">
                                                   <option value="None">--- Select One ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($row_std['id'] == $std_id) { echo 'selected="selected"'; } ?> ><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                            </div>
                                              
                                            <div class="frm-lefts">    
                                               <span> Section : </span>
                                                <span id="div_section">
                                                <select name="section" style="width:200px;">
                                                  <option value="None">--- Select One ---</option>
                                                  <?php
												  if(!empty($std_id)) { 
                                                      get_std_section($std_id);
                                                      while($row_sec = mysqli_fetch_array($getstdsection)) {
                                                    ?>
                                                     <option value="<?php echo $row_sec['id'] ?>" <?php if($row_sec['id'] == $section_id) { echo 'selected="selected"'; } ?> ><?php echo $row_sec['name'] ?></option>
                                                     <?php } } ?>
                                                </select>
                                                </span>
                                            </div>
                                             <div class="frm-lefts"> 
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                <!--<button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>-->
                                            </div>    
                                          </form>      
                                            <br/>   
                                               
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              
                              <div class="widget-content nopadding">
                                 <table class="table table-bordered data-table" id="example1">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                     <th>Class</th>
                                      <th>Section</th>
                                      <th>Adm. No.</th>
                                      <th>Student Name</th>
                                      <th>Mobile No.</th>
                                      <th>Plan Amount</th>
                                      <th>Paid Amount</th>
                                      <th>Due Amount</th>
                                      <th>Due Month</th>
                                      <!--<th>View Details</th>-->
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $total_due_amt= 0;
								     $cnt = 1;
									if(isset($_GET['search']))
									{ 
								     //get_due_fees($fin_year, $std_id, $section_id);
									 
									  get_accumulate_due_fees($fin_year, $std_id, $section_id, $from_date, $to_date, $itemduedate);
									 while($row = mysqli_fetch_array($getaccumduefees)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <?php 
										  $today_date = strtotime(date('Y-m-d'));
										  ?>
                                          
                                          <td><?php echo $row['std_name']; ?></td>
                                          <td><?php echo $row['section_name']; ?></td>
                                          <td><?php echo $row['admission_no']; ?></td>
                                          <td><?php echo $row['student_name']; ?></td>
                                          <td><?php echo $row['s_mobile_no']; ?></td>
                                          <td><?php echo $row['plan_amt']; ?></td>
                                          <td><?php echo $row['paid_amt']; ?></td>
                                          <td><?php echo $row['balance_amt'];
										  $total_plan_amt += $row['plan_amt'];
										  $total_paid_amt += $row['paid_amt'];
										  $total_due_amt += $row['balance_amt'];
										   ?></td>
										   <td><?php 
										   if(!empty($row['due_month']))
										   {
										      $due_m_arr = explode(',', $row['due_month']);
										      $count_due_m_arr = count($due_m_arr);
										      $count_due_m_arr_1 = $count_due_m_arr-1;
										      if($count_due_m_arr > 1) {
										        echo $due_m_arr[0].'-'.$due_m_arr[$count_due_m_arr_1];
										      }else {
										        echo $due_m_arr[0];
										      }
										   }
										   
										   ?></td>
                                          
                                          <?php /*?><td width="100px;"><a href="javascript:void(0)" id="<?php echo $row['month_code']; ?>|<?php echo $row['admission_no']; ?>" class="btn btn-primary btn-mini openpopup">View Details</a></td><?php */?>
                                      
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									}//if 
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                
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
