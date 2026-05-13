<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='ddd'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
?>
<style>
@media
	only screen and (max-width: 760px),
	(min-device-width: 768px) and (max-device-width: 1024px)  {

		/* Force table to not be like tables anymore */
		table, thead, tbody, th, td, tr {
			display: block;
			text-align:justify;
		}

		/* Hide table headers (but not display: none;, for accessibility) */
		thead tr {
			position: absolute;
			top: -9999px;
			left: -9999px;
		}

		tr { border: 1px solid #ccc; }

		td {
			/* Behave  like a "row" */
			border: none;
			border-bottom: 1px solid #eee;
			border-top:0px !important;
			position: relative;
			padding:8.5px;
			padding-left: 50% !important;
		}
		td center {
			text-align:left;
			font-weight:bold;
			}

		td:before {
			/* Now like a table header */
			position: absolute;
			/* Top/left values mimic padding */
			top: 0px;
			left: 6px;
			padding:8.7px;
			width: 45%;
			font-weight:bold;
			padding-right: 10px;
			white-space: nowrap;
			border-right: 0px solid #ddd;
		}
		.dataTables_wrapper .table-bordered
		{
			float:left;
			width:100%;
			}
		.dataTables_paginate .ui-button, .pagination.alternate li a{
			padding:6px 15px !important;
			margin-top:15px;
			}
			.dataTables_paginate{
				float:left;
				margin-right:0px;
				margin-top:0px;
				}

		/*
		Label the data
		*/
		td:nth-of-type(1):before { content: "Sl. No."; }
		td:nth-of-type(2):before { content: "Name"; }
		td:nth-of-type(3):before { content: "Concession"; }
		td:nth-of-type(4):before { content: "Action"; }
		
		label{
			float:left;
			}
		.dataTables_filter{
			float:left;
			margin-left: 0px;
    		margin-top: 16px;
			border-radius:0px;
			}
		.dataTables_length{
			float:none;
			display:inline-block;
			text-align:center;
			width:100%;
			margin:0px;
			margin-top:10px;
			margin-bottom:40px;
			}
		.dataTables_length label{
			float:none !important;
			padding-right:0px;
			display:inline-block;
			text-align:center;
			}
		.dataTables_filter{
			position:absolute;
			top:30px !important;
			width:100%;
			float:none;
			display:inline-block;
			text-align:center;
			}
		.dataTables_filter label{
			width:100%;
			float:none;
			display:inline-block;
			text-align:center;
			}
	}
@media
	only screen and (max-width:767px){
			#header h1{
				float:left;
				padding-left:10px;
				margin:0;
				width:200px;
				left:5px;
				}
			#user-nav{
				position:absolute;
				right:1%;
				top:8px;
				width:100px;
				left:auto;
				background:none;
				}
			#user-nav > ul >{
				margin:0;
				}
			#user-nav > ul > li{
				border:1px solid #2e363f;
				border-left:1px solid #2e363f;
				border-right:1px solid #2e363f;
				float:right;
				}
			#user-nav > ul > li > a {
				padding: 2px 0px;
				display: block;
				font-size: 11px;
				width: 40px;
				text-align: center;
}
			.dataTables_filter input{
				width:150px;
				}
			#sidebar{
				top:38.8px;
				}
					
		label{
			float:left;
			}
		.dataTables_filter{
			float:left;
			margin-left: 0px;
    		margin-top: 16px;
			border-radius:0px;
			}
		.dataTables_length{
			float:none;
			display:inline-block;
			text-align:center;
			width:100%;
			margin:0px;
			margin-top:10px;
			margin-bottom:40px;
			}
		.dataTables_length label{
			float:none !important;
			padding-right:0px;
			display:inline-block;
			text-align:center;
			}
		.dataTables_filter{
			position:absolute;
			top:66px !important;
			width:100%;
			float:none;
			display:inline-block;
			text-align:center;
			}
		.dataTables_filter label{
			width:100%;
			float:none;
			display:inline-block;
			text-align:center;
			}

			
	}
@media (max-width: 480px){
#sidebar {
    top: -30px;
}
   </style>
   <style>
.gradeX a{
	padding:0px 0px;
	width:40px;
	}
</style>
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Student Fee Plan</h1>
    
    
    
    <!--<a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'s_fee_plan?q=add' ?>" class="btn btn-warning">Add New</a>-->
  </div>
             
          <?php if($action_type == 'view') { ?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>View Fee Plan
                           
                            </h5>
                            
                             <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'s_fee_plan?q=edit' ?>" class="btn btn-warning">Update Fee Plan</a>
                             
                             <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'s_fee_plan?q=add' ?>" class="btn btn-info">Add Fee Plan</a>
                          </div>
                          
                          <?php
						    $search = ''; $admission_no = '';
						    if(isset($_GET['search'])) {		
							   
							   $search = $_GET['search'];
							   $admission_no = $_GET['admission_no'];
							}
						  ?>
                          
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="GET" action="<?php echo WB_URL.'s_fee_plan' ?>" name="basic_form">
                            <input type="hidden" name="q" value="view">
                            
                              <div class="control-group">
                                <label class="control-label">Admission No.</label>
                                <div class="controls">
                                  <input type="text" name="admission_no" id="admission_no" value="<?php echo $admission_no; ?>" required>
                                  <input type="submit" name="search" id="a_search" value="Search" class="btn btn-success" >
                                </div>
                              </div>
                              
                            </form>     
                         </div>
                       
                       
                       <?php 
                        if(isset($_GET['search'])) { 
 					    ?>
                         
                         <div class="widget-content nopadding">
                           <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeeplanS/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_ccccc">
                            <input type="hidden" name="adm_no" value="<?php echo $admission_no; ?>">
                              <div class="control-group">
                                 <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th width="50px;">Sl. No.</th>
                                      <th>Student's Name</th>
                                      <th>Fee Category</th>
                                      <th>Fee Item</th>
                                      <th>Month</th>
                                      <th>Fee Amount</th>
                                      <th>Concession</th>
                                      <th>Paid</th>
                                      <th>Balance</th>
                                      <th width="70px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									
									if($admission_no != "")
									{
								     
									 get_student_fee_plan($fin_year, $admission_no);
									 while($row = mysqli_fetch_array($getstudentfeeplan)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                     
                                      <td width="50px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                      <td><?php echo $row['feecatg_name']; ?></td>
                                      <td><?php echo $row['feeitem_name']; ?></td>
                                      <td><?php echo date('M', strtotime($row['due_date'])); ?></td>
                                      <td><?php echo $row['fee_amt']; ?></td>
                                      <td><?php echo $row['concession_amt']; ?></td>
                                      <td><?php echo $row['paid_amt']; ?></td>
                                      <td><?php echo $row['balance_amt']; ?></td>
                                      <td>
                                      <?php if($_SESSION['authority'] == "1" && $row['paid_amt'] <= 0) { ?>
                                       <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageFeeplanS/DeL_Feeplan/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a>
                                      <?php } ?>
                                      </td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									}//if
								  ?>  
                                    
                                  </tbody>
                                </table>
                              </div>

                              <!--<div class="form-actions">-->
                              <!--  <input type="submit" value="Submit" class="btn btn-success">-->
                              <!--</div>-->
                            </form>
                          </div>
                          
                       <?php } ?>   
                        </div>
                      </div>
                    </div>
    
  				</div> 
              
          <?php } ?>
            
            
            <?php if($action_type == 'add') { 
            
              get_fin_year();
			  $s_finyear = $fin_year;
			  
            ?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Student Fee Plan</h5>
                          </div>
                          
                          <?php
						    $search = ''; $admission_no = '';
						    if(isset($_GET['search'])) {		
							   
							   $search = $_GET['search'];
							   $admission_no = $_GET['admission_no'];
							   
							   
							}
						  ?>
                          
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="GET" action="<?php echo WB_URL.'s_fee_plan' ?>" name="basic_form">
                            <input type="hidden" name="q" value="add">
                            
                              <div class="control-group">
                                <label class="control-label">Admission No.</label>
                                <div class="controls">
                                  <input type="text" name="admission_no" id="admission_no" value="<?php echo $admission_no; ?>" required>
                                  <input type="submit" name="search" id="a_search" value="Search" class="btn btn-success" >
                                </div>
                              </div>
                              
                            </form>     
                         </div>
                       
                       
                       <?php 
                        if(isset($_GET['search'])) { 
                            
                            get_student_details_by_admno($s_finyear, $admission_no);
 					    ?>
                         
                         <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeeplanS/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_FeePlan">
                               <input type="hidden" name="finyear" value="<?php echo $s_finyear; ?>">
                            <input type="hidden" name="student_id" value="<?php echo $S_Student_ID; ?>">
                            <input type="hidden" name="std_id" value="<?php echo $S_Std_ID; ?>">
                             
                              
                              <div class="control-group">
                               <div class="span6">
                                <label class="control-label">Date</label>
                                <div class="controls">
                                  <input type="text" name="valid_from" id="valid_from" required data-date="<?php echo $fin_from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $fin_from_date; ?>" class="datepicker span5">
                                </div>
                               </div> 
                               
                               <div class="span6" style="display:none">
                                <label class="control-label">Valid To</label>
                                <div class="controls">
                                  <input type="text" name="valid_to" id="valid_to" required data-date="<?php echo $fin_to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $fin_to_date; ?>" class="datepicker span5">
                                </div>
                               </div> 
                              </div>
                              
                              
                              
                              <div class="control-group">
                                  <div class="span6">
                                      <label class="control-label">Fee Category</label>
                                      <div class="controls">
                                        <select name="feecatg" required style="width:220px;">
                                            <?php
                                              get_feecatg();
                                              while($row_category = mysqli_fetch_array($getfeecatg)) {
                                            ?>
                                             <option value="<?php echo $row_category['id'] ?>"><?php echo $row_category['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                     </div>
                                  </div>  
                                  
                                  <div class="span6">
                                       <label class="control-label">Fee Item</label>
                                      <div class="controls">
                                        <select name="feeitem" id="feeitem" required style="width:220px;">
                                            <option value="">--- Select One ---</option>
                                            <?php
                                              get_feeitem();
                                              while($row_item = mysqli_fetch_array($getfeeitem)) {
                                            ?>
                                             <option value="<?php echo $row_item['id'] ?>"><?php echo $row_item['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                     </div>
                                  </div> 
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Fee Amt.</label>
                                <div class="controls">
                                  <input type="text" name="fee_amt" id="fee_amt" required>
                                </div>
                              </div>
                              
                               <div class="control-group">
                                  <div class="span6">
                                    <label class="control-label">Fee Desc.</label>
                                    <div class="controls">
                                      <input type="text" name="fee_desc" id="fee_desc" required>
                                    </div>
                                  </div>
                                  
                                  
                              </div>
                              
                             
                              
                              
                              
                              
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                          
                       <?php } ?>   
                        </div>
                      </div>
                    </div>
    
  				</div> 
              
          <?php } ?>
          
          <?php if($action_type == 'edit') {
              
              get_fin_year();
			  $s_finyear = $fin_year;
			 
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Update Fee Plan</h5>
                          </div>
                          
                          <?php
						    $search = ''; $admission_no = '';
						    if(isset($_GET['search'])) {		
							   
							   $search = $_GET['search'];
							   $admission_no = $_GET['admission_no'];
							   
							   get_student_details_by_admno($s_finyear, $admission_no);
							}
						  ?>
                          
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="GET" action="<?php echo WB_URL.'s_fee_plan' ?>" name="basic_form">
                            <input type="hidden" name="q" value="edit">
                           
                            
                            
                              <div class="control-group">
                                <label class="control-label">Admission No.</label>
                                <div class="controls">
                                  <input type="text" name="admission_no" id="admission_no" value="<?php echo $admission_no; ?>" required>
                                  <input type="submit" name="search" id="a_search" value="Search" class="btn btn-success" >
                                </div>
                              </div>
                              
                            </form>     
                         </div>
                       
                       
                       <?php 
                        if(isset($_GET['search'])) { 
                            
                            get_std_details($S_Std_ID);
 					    ?>
                         
                         <div class="widget-content nopadding">
                           <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeeplanS/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Update_Feeplan">
                            <input type="hidden" name="adm_no" value="<?php echo $admission_no; ?>">
                            <input type="hidden" name="finyear" value="<?php echo $s_finyear; ?>">
                            <input type="hidden" name="student_id" value="<?php echo $S_Student_ID; ?>">
                            <input type="hidden" name="std_id" value="<?php echo $S_Std_ID; ?>">
                            
                          
                              
                              <div class="control-group">
                                <label class="control-label">Student's Name</label>
                                <div class="controls">
                                  <input type="text" name="student_name" id="student_name" value="<?php echo $S_Student_NAME; ?>" required readonly>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Class</label>
                                <div class="controls">
                                  <input type="text" name="class_name" id="class_name" value="<?php echo $std_name; ?>" required readonly>
                                  
                                </div>
                              </div>
                            
                              <div class="control-group">
                                 
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th width="30px;">Select</th>
                                      <th>Sl. No.</th>
                                      <th>Fee Category</th>
                                      <th>Fee Item</th>
                                      <th>Fee For</th>
                                      <th>Optional</th>
                                      <th width="100px;">Fee Amt.</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <?php
                                    $cnt = 1;
                                   $search = 'search';
                                  search_feestruct($s_finyear, $search, $S_Std_ID, 'All');
									 while($row = mysqli_fetch_array($searchfeestruct)) {
									     
									     $checked = 'checked';
									     if($row['optional_fee'] == 'Y')
									     {
									         $checked = '';
									     }
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="50px;"><center><input type="checkbox" <?php echo $checked; ?> name="fsid[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
                                      <td width="50px;"><center><?php echo $cnt ?></td>
                                    
                                      <td><?php echo $row['feecatg_name']; ?></td>
                                      <td><?php echo $row['feeitem_name']; ?></td>
                                      <td><?php echo $row['fee_for']; ?></td>
                                      <td><?php echo $row['optional_fee']; ?></td>
                                      <td>
                                         <input name="feeamt_<?php echo $row['id']; ?>" class="span12" type="text" value="<?php echo $row['fee_amt']; ?>" />
                                      </td>
                            
                                </tr>
                            <?php
                            $cnt++;
                            }
                            ?>
                            			</tbody>
                            </table>
                                
                              
                              </div>

                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                          
                       <?php } ?>   
                        </div>
                      </div>
                    </div>
    
  				</div> 
          
          <?php } ?>
          
</div>

<?php 
get_index_footer();
?>