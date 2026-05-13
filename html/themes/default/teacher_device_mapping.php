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
		<th>Teacher Name</th>
                                      <th>Emp. Biometric id</th>
                                      <th>Status</th>
                                      <th width="100px;">Action</th>
		*/
		td:nth-of-type(1):before { content: "Sl. No."; }
		td:nth-of-type(2):before { content: "Teacher Name"; }
		td:nth-of-type(3):before { content: "Emp. Biometric id"; }
		td:nth-of-type(4):before { content: "Status"; }
		td:nth-of-type(5):before { content: "InTime"; }
		td:nth-of-type(6):before { content: "Action"; }
		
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
    <h1>Teacher Biometric Mapping</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Teacher Biometric Mapping</h5>
                                
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'teacher_device_mapping?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Teacher Name</th>
                                      <th>Emp. Biometric id</th>
                                      <th>Status</th>
                                      <th>InTime</th>
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_biometric_teacher_dtl();
									 while($row = mysqli_fetch_array($getbiometricteacherdtl)) {
								  ?>
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['biom_emp_id']; ?></td>
                                      <td><?php echo $row['status']; ?></td>
                                      <td><?php echo $row['intime']; ?></td>
                                      <td width="100px;"><a href="<?php echo WB_URL.'teacher_device_mapping?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  </td>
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
                            <h5>Add Section</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageTeacherBiometricmapping/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_biometricmapping">
                              
                              <div class="control-group">
                                <label class="control-label">Emp.</label>
                                <div class="controls">
                                  <select name="teacher" required style="width:220px;">
                                    <option value="" selected="selected">--- Select One ---</option>
									<?php
                                      getTeacher();
                                      while($row_teacher = mysqli_fetch_array($getteacher)) {
                                      
                                    ?>
                                     <option value="<?php echo $row_teacher['id'] ?>"><?php echo $row_teacher['name'] ?></option>
                                     <?php } ?>
                                  </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Biometric Emp. id</label>
                                <div class="controls">
                                  <input type="text" name="name" id="name" required>
                                </div>
                              </div>
                              
                               <div class="control-group">
                                <label class="control-label">status</label>
                                <div class="controls">
                                  <input type="text" name="status" id="status" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">InTime</label>
                                <div class="controls">
                                  <input type="text" name="intime" id="intime">
                                  <label>InTime Should be Hours:Minitus (07 am->07:00 ,10 pm -> 22:00 </label>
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
			  get_biometric_teacher_mapping($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Teacher Biometric Data</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageTeacherBiometricmapping/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_biometricmapping">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              
                              <div class="control-group">
                                <label class="control-label">Emp.</label>
                                <div class="controls">
                                  <select name="teacher" required style="width:220px;">
                                  <option value="" selected="selected">--- Select One ---</option>
                                <?php
                                // echo $tid;
								  getTeacher();
								  while($row_teacher = mysqli_fetch_array($getteacher)) {
								?>
                                   <option value="<?php echo $row_teacher['id'] ?>" <?php if($ct_teacher_id == $row_teacher['id']) { echo 'selected="selected"'; } ?>><?php echo $row_teacher['name'] ?></option>
                                  <?php } ?>
                                  </select>
                                  <span for="teacher" generated="true" class="error-inline" id="error_teacher" style="display:none;"></span>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Biometric Emp. id</label>
                                <div class="controls">
                                  <input type="text" name="name" id="name" required value="<?php echo $ct_biom_emp_id; ?>">
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Status</label>
                                <div class="controls">
                                  <input type="text" name="status" id="status" required value="<?php echo $ct_record_status; ?>">
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">InTime</label>
                                <div class="controls">
                                  <input type="text" name="intime" id="intime" required value="<?php echo $ct_record_intime; ?>">
                                  <label>InTime Should be Hours:Minitus (07 am->07:00 ,10 pm -> 22:00 </label>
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