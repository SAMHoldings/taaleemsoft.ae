<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='link'){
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
		td:nth-of-type(2):before { content: "Std"; }
		td:nth-of-type(3):before { content: "Student"; }
		td:nth-of-type(4):before { content: "Fee Category"; }
                td:nth-of-type(5):before { content: "Fee Item"; }
		td:nth-of-type(6):before { content: "Due Date"; }
		td:nth-of-type(7):before { content: "Fee Desc."; }
		td:nth-of-type(8):before { content: "Plan Amt."; }
                td:nth-of-type(9):before { content: "Concession Amt."; }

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
			top:24px !important;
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
                .frm-lefts{
                        float:left;
                        width:100%;
margin-bottom:15px;
                        }

.widget-content form span{
width:55px;
float:left;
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
.frm-lefts{
float:left;
margin-right:20px;
}
.widget-box{
float:left;
width:100%;
}
.widget-content{
float:left;
padding:0px;
width:100%;
}
.widget-content form{
float:left;
width:100%;
padding:15px;
}
</style>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Student Concession</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student Concession</h5>
                                
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid" style="margin-top:0px;">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							         $search = ''; $admission_no = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['admission_no']))
										{
											$admission_no = $_GET['admission_no'];
										}
										
									}
							  ?>
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'student_concession' ?>">
                                            <input type="hidden" name="q" value="view" />
                                                Admission No. : 
                                                <input type="text" name="admission_no"  style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" required />
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                
                                          </form>   
                                          
                                          </div>
                                        </div>
                                      </div>
                                      
                                      
                                      
                                    </div>
                              </div>
                              
                              <form name="filter_from" method="post" action="<?php echo WB_URL.'users/manageStudentconcession/' ?>">
                              <div class="widget-content nopadding" style="margin-top:0px;">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Update</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                                                  <input style=margin:10px; type="hidden" name="action" value="Update_BulkStudentconcession">
                                                
                                                <input style=margin:10px;  type="submit" name="update" value="Update" class="btn btn-primary">
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th width="50px;"><input type="checkbox" id="title-checkbox" name="title-checkbox" /></th>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Std</th>
                                      <th>Student</th>
                                      <th>Fee Category</th>
                                      <th>Fee Item</th>
                                      <th>Due Date</th>
                                      <th>Fee Desc.</th>
                                      <th>Plan Amt.</th>
                                      <th>Concession Amt.</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 
									 
									 if(isset($_GET['search']) && $admission_no != "")
									 {
											 search_fee_plan_for_concession($fin_year, $search, $admission_no);
											 while($row = mysqli_fetch_array($searchfeeplan_for_concession)) {
												 
										  ?>
										  
											<tr class="gradeX">
											  <td width="50px;"><center><input type="checkbox" name="fpid[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
											  <td width="70px;"><center><?php echo $cnt ?></td>
											  <td><?php echo $row['std_name']; ?></td>
											  <td><?php echo $row['student_name']; ?></td>
											  <td><?php echo $row['feecatg_name']; ?></td>
											  <td><?php echo $row['feeitem_name']; ?></td>
											  <td><?php echo date('d M Y', strtotime($row['due_date'])); ?></td>
											  <td><?php echo $row['fee_desc']; ?> [<?php echo $row['feecatg_code']; ?>]</td>
											  <td><?php echo $row['fee_amt']; ?></td>
											  <td>
                                              <input name="concessamt_<?php echo $row['id']; ?>" style="width:100px;" type="text" value="<?php echo $row['concession_amt']; ?>" />
                                              </td>
											 
											</tr>
										  <?php
											 $cnt++;
											 }
											 
									 
									} //if SEARCH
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