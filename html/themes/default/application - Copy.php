<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}

get_fin_year();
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
		td:nth-of-type(1):before { content: "Sl. No"; }
		td:nth-of-type(2):before { content: "Apl No."; }
		td:nth-of-type(3):before { content: "Name"; }
		td:nth-of-type(4):before { content: "Father Name"; }
		td:nth-of-type(5):before { content: "Sex"; }
		td:nth-of-type(6):before { content: "DOB"; }
		td:nth-of-type(7):before { content: "Mobile No."; }
		td:nth-of-type(8):before { content: "Email Id"; }
		td:nth-of-type(9):before { content: "Details"; }
		td:nth-of-type(10):before { content: "Delete"; }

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
    <h1>Application</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                      <form name="filter_from" method="post" action="<?php echo WB_URL.'users/manageApplication/' ?>">
                         <input type="hidden" name="action" value="Approve_Application">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Application</h5>
                                <input type="submit" name="approve" value="Approve" class="btn btn-primary">
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="50px;"><input type="checkbox" id="title-checkbox" name="title-checkbox" /></th>
                                      <th width="70px;">Sl. No.</th>
                                      
                                      <th>Apl No.</th>
                                      <th>Name</th>
                                      <th>Father Name</th>
                                      <th>Gender</th>
                                      <th>DOB</th>
                                      <th>Mobile No.</th>
                                      <th>Email Id</th>
                                      <th>Details</th>
                                      <?php if($_SESSION['authority'] == 1) { ?>
                                      <!--<th>Delete</th>-->
                                      <?php } ?>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_application();
									 while($row = mysqli_fetch_array($getapplication)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="50px;"><center><input type="checkbox" name="fsid[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                     
                                      <td><?php echo $row['application_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['father_name']; ?></td>
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo $row['dob']; ?></td>
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      <td><?php echo $row['email_id']; ?></td>
                                      <td width="100px;"><a target="_blank" href="<?php echo WB_URL.'application_details?q=view&req='.$row['id']; ?>" class="btn btn-primary btn-mini">View Details</a></td>
                                      <?php if($_SESSION['authority'] == 1) { ?>
                                     <?php /*?> <td width="100px;"><a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageApplication/Delete_Application/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td><?php */?>
                                      <?php } ?>
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                    
                                  </tbody>
                                </table>
                              </div>
                            </div>
                         </form>   
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
             
            
</div>

<?php 
get_index_footer();
?>