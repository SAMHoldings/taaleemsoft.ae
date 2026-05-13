<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='view_due' && $action_type !=='sms'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>

<style>
.frm-lefts {
    width: 185px;
}
.frm-lefts-300 {
    float:left;
    width: 305px;
}


/* The Modal (background) */
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1; /* Sit on top */
    padding-top: 100px; /* Location of the box */
    left: 0;
	margin-left:0px !important;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content */
.modal-content {
    background-color: #fefefe;
    margin: auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%;
}

/* The Close Button */
.close {
    color: #aaaaaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close:hover,
.close:focus {
    color: #000;
    text-decoration: none;
    cursor: pointer;
}


</style>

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
		
		$(document).on('click', '.openpopup', function() {
		var admission_no = $('#admission_no').val();
		var fin_year = $('#fin_year').val();
		var pid = $(this).attr('id');
		var arrtmp = pid.split('|');
		
		var month_code = arrtmp[0].trim();
		var admission_no = arrtmp[1].trim();
		
		var divResult = $('#modal-content'); 
		divResult.html('Working on it...');
		
			var UrlToPass = 'action=get_student_fees_breakup&fin_year='+fin_year+'&admission_no='+admission_no+'&month_code='+month_code;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
			$('#myModal').show();
	   
	});
	
	$(document).on('click', '.close', function() {
			
			$('#myModal').hide();
	   
	});
	
	copy_table();
		
});

function copy_table()
{
	$('#csv').prop('disabled', true);
	var d_table = $('#example1').html();
    $('#example_export').html(d_table);
	$('#csv').prop('disabled', false);
}
</script>
 

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Due Fees Report</h1>
  </div>
             
              <?php if($action_type == 'view_due') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                              <h5>Due Report</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'report_feedue?q=sms' ?>" class="btn btn-warning">Send Due SMS</a>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content" style="float:left">
                                          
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
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_feedue' ?>">
                                            <input type="hidden" name="q" value="view_due" />
                                              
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
                                              
                                              <div class="frm-lefts-300">    
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                <button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>
                                                <!--<button id="csv12" style="margin-left:10px;" class="btn btn-alert">Send Due SMS</button>-->
                                              </div>    
                                          </form>      
                                            <br/>   
                                               
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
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
								     $total_plan_amt= 0;
								     $total_paid_amt= 0;
								     $total_due_amt= 0;
								     $cnt = 1;
									if(isset($_GET['search']))
									{ 
								     //get_due_fees($fin_year, $std_id, $section_id);
									 
									 get_accumulate_due_fees($fin_year, $std_id, $section_id, $from_date, $to_date, $itemduedate);
									 //echo $getaccumduefees1;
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
                                
                                <table class="table table-bordered data-table1">
                                  <tbody>
                                     <tr>
								          
								         
                                          <td colspan="2"><b>Total Plan : <?php echo $total_plan_amt; ?></td>
                                          <td colspan="2"><b>Total Paid : <?php echo $total_paid_amt; ?></td>
                                          <td colspan="2"><b>Total Due : <?php echo $total_due_amt; ?></td>
									</tr>	   
                                    
                                  </tbody>
                                </table>
                                    
                                </table>
                                
                                <!-- Hidden Table -->
                                 <table class="table table-bordered data-table1" id="example_export" style="display:none;">
                                  
                                </table>
                                
                              </div>
                              
                              
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
                
                
                 <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                              <h5>Item Wise Due Report</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span8">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							         get_fin_year();
									 $s_finyear = $fin_year;
							         $search = ''; 
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
									}
							  ?>
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_feedue' ?>">
                                            <input type="hidden" name="q" value="view" />
                                               <div class="frm-lefts">
                                            
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:220px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($s_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                              </div>
                                               
                                             
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                
                                          </form>      
                                            <br/>   
                                               
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Fee Item</th>
                                     
                                      <th>Due Amount</th>

                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  $total_due_amt= 0;
								  
								     $cnt = 1;
									if(isset($_GET['search']))
									{ 
								     get_item_wise_due_fees($s_finyear);
									
									 while($row = mysqli_fetch_array($getitemwise_duefees)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                     
                                          <td><?php echo $row['feeitem_name']; ?></td>
                                       
                                          <td><?php echo $row['balance_amt'];
										  $total_due_amt += $row['balance_amt'];
										   ?></td>
                                          
                                          
                                      
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									}//if 
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                      <div class="widget-content">
                                        <b>
                                        Total Due Amt : 
                                        <input type="text" class="span2" name="total_due_amt" readonly="readonly" style="margin-bottom: 0px;" value="<?php echo $total_due_amt; ?>" />
                                        </b>
                                        
                                      </div>
                              </div>
                              
                              
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
            <?php } ?>
             
            
            <?php if($action_type == 'sms') { 
			  
			  ?>
			  
			  <style>
			      div.radio input
			      {
			          margin-left:-9px !important;
			          margin: -4px 0 0;
			      }
			      
			      .form-horizontal .radio
			      {
			          padding-top:0px;
			      }
			  </style>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                              <h5>Send DUE SMS</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content" style="float:left">
                                          
                               <?php
							         $search = ''; $std_id = ''; $section_id = '';
							       
								
									 $pay_date = date('d-m-Y');
									 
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
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_feedue' ?>">
                                            <input type="hidden" name="q" value="sms" />
                                              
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
                                              
                                              <div class="frm-lefts-300">    
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                            
                                              </div>    
                                          </form>      
                                            <br/>   
                                               
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                    <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeeDue/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Send_DueSMS">
                             <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                            <input type="hidden" name="itemduedate" value="<?php echo $itemduedate; ?>">
                            <input type="hidden" name="std_id" value="<?php echo $std_id; ?>">
                            <input type="hidden" name="section_id" value="<?php echo $section_id; ?>">
                            <input type="hidden" name="from_date" value="<?php echo $from_date; ?>">
                            <input type="hidden" name="to_date" value="<?php echo $to_date; ?>">
                             
                             <div class="control-group">
                                <label class="control-label">Template</label>
                                
                                <div class="widget-content nopadding">
                                    <table class="table table-bordered">
                                      <thead>
                                        <tr>
                                          <th>Select</th>
                                          <th>Title</th>
                                          <th>Message</th>
                                          
                                        </tr>
                                      </thead>
                                      <tbody>
                                         <?php
        								     $cnt = 1;
        								     $checked = 'checked';
        									 get_sms_template_filter('DUEFEE', 'Y', '', '');
        									 while($row = mysqli_fetch_array($getsmstemplate)) {
        									     
        									     
        								  ?>
                                          
                                            <tr class="gradeX">
                                              <td width="70px;"><center><input type="radio" required name="stemplate" value="<?php echo $row['template_id']; ?>" <?php echo $checked; ?>  />                                      
                                              </td>
                                             
                                              <td><?php echo $row['title']; ?></td>
                                             
                                              <td><?php echo $row['message']; ?></td>
                                             
                                            </tr>
                                          <?php
                                             $checked = '';
        								     $cnt++;
        									 }
        								  ?>  
                                        
                                      </tbody>
                                    </table>
                                    
                                    <div class="form-actions">
                                      
                                    </div>
                                         
                                  </div>
                              </div>
                             
                             <div class="control-group">
                                <label class="control-label">Pays the Fee Before</label>
                                <div class="controls">
                                     <input type="text"  data-date="<?php echo $pay_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $pay_date; ?>" class="datepicker span4" name="pay_date" required>
                                </div>
                              </div>
                              
                              <?php if(isset($_GET['search']))
									{
							  ?>
                              <div class="form-actions">
                                <input type="submit" value="Send SMS" class="btn btn-primary">
                              </div>
                              <?php
									}
                              ?>
                             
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
								     $total_plan_amt= 0;
								     $total_paid_amt= 0;
								     $total_due_amt= 0;
								     $cnt = 1;
									if(isset($_GET['search']))
									{ 
								     //get_due_fees($fin_year, $std_id, $section_id);
									 
									 get_accumulate_due_fees($fin_year, $std_id, $section_id, $from_date, $to_date, $itemduedate);
									 //echo $getaccumduefees1;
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
                           </form>    
                              
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
           
          
</div>

<!-- The Modal -->
<div id="myModal" class="modal">

  <!-- Modal content -->
  <div class="modal-content" id="modal-content">
    <span class="close">&times;</span>
    <p>Working on it...</p>
  </div>

</div>

<?php 
get_index_footer();
?>