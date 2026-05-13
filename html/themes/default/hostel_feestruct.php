<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='copy' && $action_type !=='link'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
	 $("#feeitem").change(function() {
		var feeitem = $('#feeitem').val();
		if(feeitem != '') {
				var UrlToPass = 'action=get_feeitem_seq&feeitem='+feeitem;
				$.ajax({ 
				type : 'POST',
				data : UrlToPass,
				url  : '<?php echo WB_URL.'users/find_hostel/' ?>',
				success: function(responseText){ 
						$('#seq').val(responseText);
				}
				});
		}
		else
		{
			$('#seq').val('');
		}
     });
	 
});
</script>	 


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
		td:nth-of-type(1):before { content: ""; }
		td:nth-of-type(2):before { content: "Sl. No."; }
		td:nth-of-type(3):before { content: "Std"; }
		td:nth-of-type(4):before { content: "Fee Category"; }
		td:nth-of-type(5):before { content: "Fee Item"; }
		td:nth-of-type(6):before { content: "Fee Desc."; }
		td:nth-of-type(7):before { content: "Fee Amt."; }
		td:nth-of-type(8):before { content: "Fin. Year"; }
		td:nth-of-type(9):before { content: "Valid From"; }
		td:nth-of-type(10):before { content: "Valid To"; }
		td:nth-of-type(11):before { content: "Seq"; }
		td:nth-of-type(12):before { content: "Status"; }
		td:nth-of-type(13):before { content: "Action"; }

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
    <h1>Hostel - Fee Structure</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Fee Structure</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'hostel_feestruct?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid" style="margin-top:0px;">
                                      <div class="span8">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							        $search = ''; $feecatg_id = ''; $std_id = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['feecatg']))
										{
											$feecatg_id = $_GET['feecatg'];
										}
										if(isset($_GET['std']))
										{
											$std_id = $_GET['std'];
										}
									}
							  ?>

                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'hostel_feestruct' ?>">
                                            <input type="hidden" name="q" value="view" />
                                                Class : 
                                                <select name="std" required style="width:220px;">
                                                   <option value="All">--- All ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                                Fee Category :
                                                <select name="feecatg" required style="width:220px;">
                                                  <option value="All">--- All ---</option>
													<?php
                                                      get_feecatg();
                                                      while($row_category = mysqli_fetch_array($getfeecatg)) {
                                                    ?>
                                                     <option value="<?php echo $row_category['id'] ?>" <?php if($feecatg_id == $row_category['id']) { echo 'selected="selected"'; } ?>><?php echo $row_category['name'] ?></option>
                                                     <?php } ?>
                                                </select>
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
                                      <th width="50px;">Sl. No.</th>
                                      <th>Class</th>
                                      <th>Fee Category</th>
                                      <th>Fee Item</th>
                                      <th>Fee Desc.</th>
                                      <th>Fee Amt.</th>
                                      <th>Fee For</th>
                                      <th>Seq</th>
                                      
                                      <th>Status</th>
                                      <th width="100px;">Action</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									
									 
									if(isset($_GET['search']))
									{
								     
									 search_hostel_feestruct($fin_year, $feecatg_id, '', $std_id, '');
									 while($row = mysqli_fetch_array($search_hostelfeestruct)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                    
                                      <td width="50px;"><center><?php echo $cnt ?></td>
                                      <td><?php if($row['std_id'] == 'ALL') { echo 'ALL'; } else { echo $row['std_name']; } ?></td>
                                      <td><?php echo $row['feecatg_name']; ?></td>
                                      <td><?php echo $row['feeitem_name']; ?></td>
                                      <td><?php echo $row['fee_desc']; ?></td>
                                      <td><?php echo $row['fee_amt']; ?></td>
                                      <td>
                                          <?php
                                             if($row['fee_for'] == 'NEW')
                                             {
                                                 echo 'New Admission';
                                             }
                                             else if($row['fee_for'] == 'RE')
                                             {
                                                  echo 'Re-Admission';
                                             }
                                             else if($row['fee_for'] == 'OLD')
                                             {
                                                  echo 'Only Old Admission';
                                             }
                                             else if($row['fee_for'] == 'ALL')
                                             {
                                                  echo 'ALL';
                                             }
                                          ?>
                                      </td>
                                      <td><?php echo $row['seq']; ?></td>
                                      <td><?php echo $row['status']; ?></td>
                                      
                                      <td width="100px;"><a href="<?php echo WB_URL.'hostel_feestruct?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageHostelFeestruct/Delete_Feestruct/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
                                     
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
                
            <?php if($action_type == 'add') { 
			get_fin_year();
			?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Add Fee Structure</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageHostelFeestruct/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Feestruct">
                              
                              <div class="control-group">
                                <label class="control-label">Class</label>
                                <div class="controls">
                                  <select name="std" id="std" required style="width:220px;">
                                    <option value="ALL">--- ALL ---</option>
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
                                  <div class="span6">
                                      <label class="control-label">Fee Category</label>
                                      <div class="controls">
                                        <select name="feecatg" required style="width:220px;">
                                            <option value="">--- Select One ---</option>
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
                                              get_hostel_feeitem();
                                              while($row_item = mysqli_fetch_array($gethostel_feeitem)) {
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
                                  
                                  <div class="span6">
                                    <label class="control-label">Seq.</label>
                                    <div class="controls">
                                      <input type="text" name="seq" id="seq" required>
                                    </div>
                                  </div>
                              </div>
                              
                              <div class="control-group">
                                <div class="span6">
                                    <label class="control-label">Status</label>
                                    <div class="controls">
                                      <select name="status" required style="width:220px;">
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                      </select>
                                    </div>
                                </div>
                                
                                <div class="span6">
                                    <label class="control-label">Fee For</label>
                                    <div class="controls">
                                      <select name="fee_for" required style="width:220px;">
                                        <option value="ALL">All</option>
                                        <option value="NEW">New Admission</option>
                                        <option value="RE">Re-Admission</option>
                                        <option value="OLD">Only Old Admission</option>
                                      </select>
                                    </div>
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
			  get_hostel_feestruct_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Fee Strcuture</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageHostelFeestruct/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_Feestruct">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              <input type="hidden" name="finyear" value="<?php echo $hostel_finyear; ?>">
                              
                              
                              <div class="control-group">
                                <label class="control-label">Class</label>
                                <div class="controls">
                                  <select name="std" id="std" required style="width:220px;">
                                    <option value="">--- Select One ---</option>
									<?php
                                      get_std();
                                      while($row_std = mysqli_fetch_array($getstd)) {
                                    ?>
                                     <option value="<?php echo $row_std['id'] ?>" <?php if($row_std['id'] == $hostel_std_id) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                     <?php } ?>
                                  </select>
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
                                             <option value="<?php echo $row_category['id'] ?>" <?php if($row_category['id'] == $hostel_feecatg_id) { echo 'selected="selected"'; } ?>><?php echo $row_category['name'] ?></option>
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
                                              get_hostel_feeitem();
                                              while($row_item = mysqli_fetch_array($gethostel_feeitem)) {
                                            ?>
                                             <option value="<?php echo $row_item['id'] ?>" <?php if($row_item['id'] == $hostel_feeitem_id) { echo 'selected="selected"'; } ?>><?php echo $row_item['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                     </div>
                                  </div> 
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Fee Amt.</label>
                                <div class="controls">
                                  <input type="text" name="fee_amt" id="fee_amt" value="<?php echo $hostel_fee_amt; ?>" required>
                                </div>
                              </div>
                              
                               <div class="control-group">
                                  <div class="span6">
                                    <label class="control-label">Fee Desc.</label>
                                    <div class="controls">
                                      <input type="text" name="fee_desc" id="fee_desc" value="<?php echo $hostel_fee_desc; ?>" required>
                                    </div>
                                  </div>
                                  
                                  <div class="span6">
                                    <label class="control-label">Seq.</label>
                                    <div class="controls">
                                      <input type="text" name="seq" id="seq" value="<?php echo $hostel_seq; ?>" required>
                                    </div>
                                  </div>
                              </div>
                              
                              <div class="control-group">
                                <div class="span6">
                                    <label class="control-label">Status</label>
                                    <div class="controls">
                                      <select name="status" required style="width:220px;">
                                        <option value="Yes" <?php if($hostel_status == "Yes") { echo 'selected="selected"'; } ?>>Yes</option>
                                        <option value="No" <?php if($hostel_status == "No") { echo 'selected="selected"'; } ?>>No</option>
                                      </select>
                                    </div>
                                </div>
                                
                                <div class="span6">
                                    <label class="control-label">Fee For</label>
                                    <div class="controls">
                                      <select name="fee_for" required style="width:220px;">
                                        <option value="ALL" <?php if($hostel_fee_for == "ALL") { echo 'selected="selected"'; } ?>>All</option>
                                        <option value="NEW" <?php if($hostel_fee_for == "NEW") { echo 'selected="selected"'; } ?>>New Admission</option>
                                        <option value="RE" <?php if($hostel_fee_for == "RE") { echo 'selected="selected"'; } ?>>Re-Admission</option>
                                        <option value="OLD" <?php if($hostel_fee_for == "OLD") { echo 'selected="selected"'; } ?>>Only Old Admission</option>
                                      </select>
                                    </div>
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