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
?>
<style>
/*@media*/
/*	only screen and (max-width: 760px),*/
/*	(min-device-width: 768px) and (max-device-width: 1024px)  {*/

		/* Force table to not be like tables anymore */
/*		table, thead, tbody, th, td, tr {*/
/*			display: block;*/
/*			text-align:justify;*/
/*		}*/

		/* Hide table headers (but not display: none;, for accessibility) */
/*		thead tr {*/
/*			position: absolute;*/
/*			top: -9999px;*/
/*			left: -9999px;*/
/*		}*/

/*		tr { border: 1px solid #ccc; }*/

/*		td {*/
			/* Behave  like a "row" */
/*			border: none;*/
/*			border-bottom: 1px solid #eee;*/
/*			border-top:0px !important;*/
/*			position: relative;*/
/*			padding:8.5px;*/
/*			padding-left: 50% !important;*/
/*		}*/
/*		td center {*/
/*			text-align:left;*/
/*			font-weight:bold;*/
/*			}*/

/*		td:before {*/
			/* Now like a table header */
/*			position: absolute;*/
			/* Top/left values mimic padding */
/*			top: 0px;*/
/*			left: 6px;*/
/*			padding:8.7px;*/
/*			width: 45%;*/
/*			font-weight:bold;*/
/*			padding-right: 10px;*/
/*			white-space: nowrap;*/
/*			border-right: 0px solid #ddd;*/
/*		}*/
/*		.dataTables_wrapper .table-bordered*/
/*		{*/
/*			float:left;*/
/*			width:100%;*/
/*			}*/
/*		.dataTables_paginate .ui-button, .pagination.alternate li a{*/
/*			padding:6px 15px !important;*/
/*			margin-top:15px;*/
/*			}*/
/*			.dataTables_paginate{*/
/*				float:left;*/
/*				margin-right:0px;*/
/*				margin-top:0px;*/
/*				}*/

		/*
		Label the data
		*/
/*		td:nth-of-type(1):before { content: "Sl. No."; }*/
/*		td:nth-of-type(2):before { content: "Title"; }*/
/*		td:nth-of-type(3):before { content: "Expired On"; }*/
/*		td:nth-of-type(4):before { content: "Action"; }*/

/*		label{*/
/*			float:left;*/
/*			}*/
/*		.dataTables_filter{*/
/*			float:left;*/
/*			margin-left: 0px;*/
/*    		margin-top: 16px;*/
/*			border-radius:0px;*/
/*			}*/
/*		.dataTables_length{*/
/*			float:none;*/
/*			display:inline-block;*/
/*			text-align:center;*/
/*			width:100%;*/
/*			margin:0px;*/
/*			margin-top:10px;*/
/*			margin-bottom:40px;*/
/*			}*/
/*		.dataTables_length label{*/
/*			float:none !important;*/
/*			padding-right:0px;*/
/*			display:inline-block;*/
/*			text-align:center;*/
/*			}*/
/*		.dataTables_filter{*/
/*			position:absolute;*/
/*			top:30px !important;*/
/*			width:100%;*/
/*			float:none;*/
/*			display:inline-block;*/
/*			text-align:center;*/
/*			}*/
/*		.dataTables_filter label{*/
/*			width:100%;*/
/*			float:none;*/
/*			display:inline-block;*/
/*			text-align:center;*/
/*			}*/
/*	}*/
@media
	only screen and (max-width:767px){
			#header h1{
				float:left;
				padding-left:10px;
				margin:0;
				width:200px;
				left:5px;
				}
				.form-horizontal .controls{
	    padding:10px 0px;
	}
	.form-horizontal .controls input{
	    margin-bottom:10px;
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
    <h1>Application Link</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Application Link</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'application_link?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Academic Year</th>
                                      
                                      <th>Title</th>
                                      <th>Class</th>
                                      <th>From</th>
                                      <th>To</th>
                                      <th>Age Criteria</th>
                                      <th>Min Age</th>
                                      <th>Max Age</th>
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 //get_fin_year();
									 get_all_application_link();
									 while($row = mysqli_fetch_array($getapplicationlink)) {
								  ?>
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['from_to']; ?></td>
                                      <td><?php echo $row['title']; ?></td>
                                      <td><?php echo $row['std_name']; ?></td>
                                      <td><?php echo date('d M Y h:i a', strtotime($row['from_date_time'])); ?></td>
                                      <td><?php echo date('d M Y h:i a', strtotime($row['end_date_time'])); ?></td>
                                      <td><?php echo $row['age_req']; ?></td>
                                      <td><?php echo date('d M Y', strtotime($row['min_age'])); ?></td>
                                      <td><?php echo date('d M Y', strtotime($row['max_age'])); ?></td>
                                      
                                      <td width="100px;"><a href="<?php echo WB_URL.'application_link?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageApplicationlink/Delete_Applicationlink/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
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
                            <h5>Create Application Link</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageApplicationlink/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Applicationlink">
                              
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
                                <label class="control-label">Title</label>
                                <div class="controls">
                                  <input type="text" class="span5" name="title" id="title" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Std</label>
                                <div class="controls">
                                  <select name="std" id="std" style="width:220px;" required>
                                        <option value="" selected="selected">--- Select One ---</option>
                                        <?php
                                          get_std();
                                          while($row_std = mysqli_fetch_array($getstd)) {
                                        ?>
                                         <option value="<?php echo $row_std['id'] ?>"><?php echo $row_std['name'] ?></option>
                                         <?php } ?>
                                    </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">From</label>
                                <div class="controls">
                                  <input type="text"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span3" name="from_date" required>
                                  
                                  <input type="time" class="span3" value="<?php echo date('H:i'); ?>" name="from_time" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">To</label>
                                <div class="controls">
                                  <input type="text"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span3" name="to_date" required>
                                  
                                  <input type="time" class="span3" value="<?php echo date('H:i'); ?>" name="to_time" required>
                                </div>
                              </div>
                              
                              
                              <div class="control-group">
                                <label class="control-label">Age Criteria</label>
                                <div class="controls">
                                  <input type="text" class="span5" name="age_req" id="age_req" required value="">
                                </div>
                              </div>
                              
                              
                              <div class="control-group">
                                <label class="control-label">Min Age</label>
                                <div class="controls">
                                  <input type="text"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span3" name="min_age" required>
                                  
                                 
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Max Age</label>
                                <div class="controls">
                                  <input type="text"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span3" name="Max_age" required>
                                  
                                  
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Application Fee</label>
                                <div class="controls">
                                  <input type="text" class="span5" name="amount" id="amount" required value="">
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
			  get_application_link_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Application Link</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageApplicationlink/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_Applicationlink">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              
                              <div class="control-group">
                                <label class="control-label">Title</label>
                                <div class="controls">
                                  <input type="text" class="span5" name="title" id="title" required value="<?php echo $link_title; ?>">
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Std</label>
                                <div class="controls">
                                  <select name="std" id="std" style="width:220px;" required>
                                        <option value="" selected="selected">--- Select One ---</option>
                                        <?php
                                          get_std();
                                          while($row_std = mysqli_fetch_array($getstd)) {
                                        ?>
                                         <option value="<?php echo $row_std['id'] ?>" <?php if($link_std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                         <?php } ?>
                                    </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Active From</label>
                                <div class="controls">
                                  <input type="text" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($link_from_date)); ?>" class="datepicker span3" name="from_date" required>
                               
                                  <input type="time" class="span3" value="<?php echo date('H:i', strtotime($link_from_date)); ?>" name="from_time" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">End Date & Time</label>
                                <div class="controls">
                                  <input type="text" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($link_to_date)); ?>" class="datepicker span3" name="to_date" required>
                                  
                                  <input type="time" class="span3" value="<?php echo date('H:i', strtotime($link_to_date)); ?>" name="to_time" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Application Fee</label>
                                <div class="controls">
                                  <input type="text" class="span5" name="amount" id="amount" required value="<?php echo $link_app_amount; ?>">
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Age Criteria</label>
                                <div class="controls">
                                  <input type="text" class="span5" name="age_req" id="age_req" required value="<?php echo $link_age_req; ?>">
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Min Age</label>
                                <div class="controls">
                                  <input type="text" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($link_min_age)); ?>" class="datepicker span3" name="min_age" required>
                                  
                                  
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Max Age</label>
                                <div class="controls">
                                  <input type="text" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($link_max_age)); ?>" class="datepicker span3" name="max_age" required>
                                  
                                  
                                </div>
                              </div>
                              
                              
                               <div class="control-group">
                                <label class="control-label">Application Fee</label>
                                <div class="controls">
                                  <input type="text" class="span5" name="amount" id="amount" required value="<?php echo $link_app_amount; ?>">
                                </div>
                              </div>
                              
                              <?php /*?><div class="control-group">
                                <label class="control-label">Std</label>
                                <div class="controls">
                                  <select multiple="multiple" name="std[]" id="std" required style="width:220px;">
                                        
                                        <?php
                                          get_std();
                                          while($row_std = mysqli_fetch_array($getstd)) {
											  
											  $selected = "";
											  get_application_link_std($tid, $row_std['id']);
											  $row_app_std = mysqli_fetch_array($getapplicationlinkstd);
											  if($row_app_std)
											  {
												 $selected = 'selected="selected"'; 
											  }
											  
                                        ?>
                                         <option  value="<?php echo $row_std['id'] ?>" <?php echo $selected; ?>><?php echo $row_std['name'] ?></option>
                                         <?php } ?>
                                   </select>
                                </div>
                              </div><?php */?>
                              
                            
                              
                             
                              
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