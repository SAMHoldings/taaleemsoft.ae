<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='copy' && $action_type !=='link' && $action_type !=='report'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
	$("#std").change(function() {
		var std_id = $('#std').val();
		var optional = $('input[name="optional"]:checked').val();
		var divResult = $('#student_list'); 
		if(std_id != '' && optional == 'Y') {
			divResult.html('Loading..');
				var UrlToPass = 'action=get_std_student_list&std_id='+std_id;
				$.ajax({ 
				type : 'POST',
				data : UrlToPass,
				url  : '<?php echo WB_URL.'users/find/' ?>',
				success: function(responseText){ 
						divResult.html(responseText);
				}
				});
		}
		else
		{
			divResult.html('');
		}
     });
	 
     $('input[name="optional"]').click(function () {		 
		var std_id = $('#std').val();
		var optional = $('input[name="optional"]:checked').val();
		var divResult = $('#student_list'); 
		if(std_id != '' && optional == 'Y') {
			divResult.html('Loading..');
				var UrlToPass = 'action=get_std_student_list&std_id='+std_id;
				$.ajax({ 
				type : 'POST',
				data : UrlToPass,
				url  : '<?php echo WB_URL.'users/find/' ?>',
				success: function(responseText){ 
						divResult.html(responseText);
				}
				});
		}
		else
		{
			divResult.html('');
		}
     });
	 
	 $("#feeitem").change(function() {
		var feeitem = $('#feeitem').val();
		if(feeitem != '') {
				var UrlToPass = 'action=get_feeitem_seq&feeitem='+feeitem;
				$.ajax({ 
				type : 'POST',
				data : UrlToPass,
				url  : '<?php echo WB_URL.'users/find_fee/' ?>',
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
    <h1>Fee Structure</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Fee Structure</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'feestruct?q=copy' ?>" class="btn btn-success">Copy To Finyear</a>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'feestruct?q=add' ?>" class="btn btn-warning">Add New</a>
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
							         $search = ''; $std_id = ''; $feecatg_id = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['std']))
										{
											$std_id = $_GET['std'];
										}
										if(isset($_GET['feecatg']))
										{
											$feecatg_id = $_GET['feecatg'];
										}
										
									}
							  ?>

                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'feestruct' ?>">
                                            <input type="hidden" name="q" value="view" />
                                                Std : 
                                                <select name="std" required style="width:220px;">
                                                   <option value="" selected>--- Select One ---</option>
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
                              
                              
                              <form name="filter_from" method="post" action="<?php echo WB_URL.'users/manageFeestruct/' ?>">
                              <div class="widget-content nopadding">
                                     <div class="row-fluid" style="margin-top:0px;">
                                      <div class="span8">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Copy & Update</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                                                  <input type="hidden" name="action" value="Update_BulkFeestruct">
                                                  <!--<input type="submit" name="update" value="Update Fee" class="btn btn-primary">-->
                                                  
                                                  <input type="hidden" name="finyear" value="<?php echo $fin_year; ?>">
                                                  
                                                  <?php /*?><select name="next_finyear" style="width:220px;">
                                                   <option value="">--- Select One ---</option>
													<?php
                                                      get_next_fin_year($fin_year);
                                                      while($row_nfy = mysqli_fetch_array($get_nextfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_nfy['finyear'] ?>"><?php echo $row_nfy['finyear'] ?> [<?php echo $row_nfy['from_to'] ?>]</option>
                                                     <?php } ?>
                                                  </select>
                                                  
                                                  <input type="submit" name="nextfy" value="Next FY" class="btn btn-primary"><?php */?>
                                                  
                                                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                  Copy to 
                                                  <select name="std" style="width:220px;">
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>"><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                  </select>
                                                  
                                                  <input type="submit" name="copy" value="Copy" class="btn btn-success">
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
                                      <th width="50px;">Sl. No.</th>
                                      <th>Std</th>
                                      <th>Fee Category</th>
                                      <th>Fee Item</th>
                                      <th>Fee Desc.</th>
                                      <th width="100px;">Fee Amt.</th>
                                      <th>Fin. Year</th>
                                      <th>Valid From</th>
                                      <th>Valid To</th>
                                      <th>Seq</th>
                                     <th>Status</th>
                                      <th width="100px;">Action</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									
									 
									if(isset($_GET['search']) && $std_id != "")
									{
								     
									 search_feestruct($fin_year, $search, $std_id, $feecatg_id);
									 while($row = mysqli_fetch_array($searchfeestruct)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="50px;"><center><input type="checkbox" name="fsid[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
                                      <td width="50px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['std_name']; ?></td>
                                      <td><?php echo $row['feecatg_name']; ?></td>
                                      <td><?php echo $row['feeitem_name']; ?></td>
                                      <td><?php echo $row['fee_desc']; ?></td>
                                      <td>
                                         <input name="feeamt_<?php echo $row['id']; ?>" class="span12" type="text" value="<?php echo $row['fee_amt']; ?>" />
                                      </td>
                                      <td><?php echo $row['finyear']; ?></td>
                                      <td><?php echo date('d-m-Y', strtotime($row['valid_from'])); ?></td>
                                      <td><?php echo date('d-m-Y', strtotime($row['valid_to'])); ?></td>
                                      <td><?php echo $row['seq']; ?></td>
                                      <td><?php echo $row['status']; ?></td>
                                      
                                      <td width="100px;"><a href="#<?php //echo WB_URL.'feestruct?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="#<?php //echo WB_URL.'users/manageFeestruct/Delete_Feestruct/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
                                     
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
                
                
                <?php if($action_type == 'copy') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Copy Fee Structure</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid" style="margin-top:0px;">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Prev. Fin Year</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							         $search = ''; $std_id = ''; $feecatg_id = '';
									 $p_finyear = $fin_year-1;
									 $finyear = $fin_year;
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['finyear']))
										{
											$p_finyear = $_GET['finyear'];
										}
										if(isset($_GET['std']))
										{
											$std_id = $_GET['std'];
										}
										if(isset($_GET['feecatg']))
										{
											$feecatg_id = $_GET['feecatg'];
										}
										
									}
							  ?>

                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'feestruct' ?>">
                                            <input type="hidden" name="q" value="copy" />
                                              
                                               <span> Academic Year : </span>
                                                <select name="finyear" id="finyear" required style="width:220px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($p_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                                
                                                Std : 
                                                <select name="std" required style="width:220px;">
                                                   <option value="" selected>--- Select One ---</option>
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
                              
                              
                              <form name="filter_from" method="post" action="<?php echo WB_URL.'users/manageFeestruct/' ?>">
                              <div class="widget-content nopadding">
                                     <div class="row-fluid" style="margin-top:0px;">
                                      <div class="span8">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Copy & Update</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                                                  <input type="hidden" name="action" value="Copy_Finyear">
                                                  <!--<input type="submit" name="update" value="Update Fee" class="btn btn-primary">-->
                                                  
                                                  
                                                <span> Academic Year : </span>
                                                <select name="finyear" id="finyear" required style="width:220px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                                
                                                  
                                                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                  Copy to 
                                                  <select name="std" style="width:220px;">
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                  </select>
                                                  
                                                  <input type="submit" name="copy" value="Copy" class="btn btn-success">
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
                                      <th width="50px;">Sl. No.</th>
                                      <th>Std</th>
                                      <th>Fee Category</th>
                                      <th>Fee Item</th>
                                      <th>Fee Desc.</th>
                                      <th width="100px;">Fee Amt.</th>
                                      <th>Fin. Year</th>
                                      <th>Valid From</th>
                                      <th>Valid To</th>
                                      <th>Seq</th>
                                      <th>Status</th>
                                      <th>Optional</th>
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								    $cnt = 1;
									if(isset($_GET['search']) && $std_id != "")
									{
									 search_feestruct($p_finyear, $search, $std_id, $feecatg_id);
									 while($row = mysqli_fetch_array($searchfeestruct)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="50px;"><center><input type="checkbox" name="fsid[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
                                      <td width="50px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['std_name']; ?></td>
                                      <td><?php echo $row['feecatg_name']; ?></td>
                                      <td><?php echo $row['feeitem_name']; ?></td>
                                      <td><?php echo $row['fee_desc']; ?></td>
                                      <td>
                                         <input name="feeamt_<?php echo $row['id']; ?>" class="span12" type="text" value="<?php echo $row['fee_amt']; ?>" />
                                      </td>
                                      <td><?php echo $row['finyear']; ?></td>
                                      <td><?php echo date('d-m-Y', strtotime($row['valid_from'])); ?></td>
                                      <td><?php echo date('d-m-Y', strtotime($row['valid_to'])); ?></td>
                                      <td><?php echo $row['seq']; ?></td>
                                      <td><?php echo $row['status']; ?></td> 
                                      <td><?php echo $row['optional_fee']; ?></td> 
                                      <td width="100px;"><a href="#<?php //echo WB_URL.'feestruct?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="#<?php //echo WB_URL.'users/manageFeestruct/Delete_Feestruct/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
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
            
            <?php if($action_type == 'add') { 
			get_fin_year();
			?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Create New Fee Structure</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeestruct/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Feestruct">
                              
                              <div class="control-group">
                                <label class="control-label">Std.</label>
                                <div class="controls">
                                  <select name="std" id="std" required style="width:220px;">
                                    <option value="">--- Select One ---</option>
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
                                <label class="control-label">Valid From</label>
                                <div class="controls">
                                  <input type="text" name="valid_from" id="valid_from" required data-date="<?php echo $fin_from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $fin_from_date; ?>" class="datepicker span5">
                                </div>
                               </div> 
                               
                               <div class="span6">
                                <label class="control-label">Valid To</label>
                                <div class="controls">
                                  <input type="text" name="valid_to" id="valid_to" required data-date="<?php echo $fin_to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $fin_to_date; ?>" class="datepicker span5">
                                </div>
                               </div> 
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Fee for Month</label>
                                <div class="controls">
                                  <input type="text" name="fee_month" id="fee_month" value="12" required>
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
                                      </select>
                                    </div>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                        
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Optional <span class="red">*</span></label>
                                      <div class="controls">
                                        <label>
                                          <input type="radio" class="opt_sub" name="optional" value="Y" />
                                          YES
                                        </label>
                                        <label>
                                          
                                        <input type="radio" class="opt_sub" name="optional" value="N" checked="checked" />
                                          NO
                                        </label>
                                      </div>    
                                     </div>  
                                     
                                     <div class="span6">
                                        <label class="control-label">Fee Concession</label>
                                        <div class="controls">
                                          <select name="fee_concession" required style="width:220px;">
                                            <option value="Y">Yes</option>
                                            <option value="N">No</option>
                                          </select>
                                        </div>
                                     </div>  
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                   <div class="widget-content nopadding" id="student_list">       
                                       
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
			  get_feestruct_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Fee Strcuture</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeestruct/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_Feestruct">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              <input type="hidden" name="old_name" value="<?php echo $section_name; ?>">
                              
                              <div class="control-group">
                                <label class="control-label">Std.</label>
                                <div class="controls">
                                  <select name="std" id="std" required style="width:220px;">
                                    <option value="">--- Select One ---</option>
									<?php
                                      get_std();
                                      while($row_std = mysqli_fetch_array($getstd)) {
                                    ?>
                                     <option value="<?php echo $row_std['id'] ?>" <?php if($row_std['id'] == $std_id) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                     <?php } ?>
                                  </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                               <div class="span6">
                                <label class="control-label">Valid From</label>
                                <div class="controls">
                                  <input type="text" name="valid_from" id="valid_from" required data-date="<?php echo date('d-m-Y',strtotime($valid_from)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y',strtotime($valid_from)); ?>" class="datepicker span5">
                                </div>
                               </div> 
                               
                               <div class="span6">
                                <label class="control-label">Valid To</label>
                                <div class="controls">
                                  <input type="text" name="valid_to" id="valid_to" required data-date="<?php echo date('d-m-Y',strtotime($valid_to)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y',strtotime($valid_to)); ?>" class="datepicker span5">
                                </div>
                               </div> 
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Fee for Month</label>
                                <div class="controls">
                                  <input type="text" name="fee_month" id="fee_month"  value="<?php echo $fee_month; ?>" required>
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
                                             <option value="<?php echo $row_category['id'] ?>" <?php if($row_category['id'] == $feecatg_id) { echo 'selected="selected"'; } ?>><?php echo $row_category['name'] ?></option>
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
                                             <option value="<?php echo $row_item['id'] ?>" <?php if($row_item['id'] == $feeitem_id) { echo 'selected="selected"'; } ?>><?php echo $row_item['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                     </div>
                                  </div> 
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Fee Amt.</label>
                                <div class="controls">
                                  <input type="text" name="fee_amt" id="fee_amt" value="<?php echo $fee_amt; ?>" required>
                                </div>
                              </div>
                              
                               <div class="control-group">
                                  <div class="span6">
                                    <label class="control-label">Fee Desc.</label>
                                    <div class="controls">
                                      <input type="text" name="fee_desc" id="fee_desc" value="<?php echo $fee_desc; ?>" required>
                                    </div>
                                  </div>
                                  
                                  <div class="span6">
                                    <label class="control-label">Seq.</label>
                                    <div class="controls">
                                      <input type="text" name="seq" id="seq" value="<?php echo $seq; ?>" required>
                                    </div>
                                  </div>
                              </div>
                              
                              <div class="control-group">
                                <div class="span6">
                                    <label class="control-label">Status</label>
                                    <div class="controls">
                                      <select name="status" required style="width:220px;">
                                        <option value="Yes" <?php if($status == "Yes") { echo 'selected="selected"'; } ?>>Yes</option>
                                        <option value="No" <?php if($status == "No") { echo 'selected="selected"'; } ?>>No</option>
                                      </select>
                                    </div>
                                </div>
                                
                                <div class="span6">
                                    <label class="control-label">Fee For</label>
                                    <div class="controls">
                                      <select name="fee_for" required style="width:220px;">
                                        <option value="ALL" <?php if($fee_for == "ALL") { echo 'selected="selected"'; } ?>>All</option>
                                        <option value="NEW" <?php if($fee_for == "NEW") { echo 'selected="selected"'; } ?>>New Admission</option>
                                      </select>
                                    </div>
                                </div>
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Optional <span class="red">*</span></label>
                                      <div class="controls">
                                        <label>
                                          <input type="radio" class="opt_sub" name="optional" value="Y" <?php if($optional_fee == "Y") { echo 'checked="checked"'; } ?>  />
                                          YES
                                        </label>
                                        <label>
                                          
                                        <input type="radio" class="opt_sub" name="optional" value="N" <?php if($optional_fee == "N") { echo 'checked="checked"'; } ?> />
                                          NO
                                        </label>
                                      </div>    
                                     </div>  
                                     
                                     <div class="span6" style="margin-left:0px;">
                                      
                                     </div>  
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                   <div class="widget-content nopadding" id="student_list">       
                                         <?php /*?><table class="table table-bordered">
                                          <thead>
                                            <tr>
                                              <th width="70px;">Select</th>
                                              <th width="70px;">Sl. No.</th>
                                              <th>Section</th>
                                              <th>Roll No.</th>
                                              <th>Student Name</th>
                                              <th>Gender</th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                        <?php
										 $optional_student_count = 0;
                                             $cnt = 1;
                                             get_fin_year();
                                             $admission_no = '';
                                             get_search_student_order_by_roll($fin_year, $os_std_id, $os_section_id, $admission_no);
                                             while($row = mysqli_fetch_array($getsearchstudent)) {
												 
												   
												   check_student_exist_optional_subject($fin_year, $os_std_id, $os_section_id, $os_subject_item_id, $row['id']);
												  
												   $checked = "";
												   if($student_exist_opt_sub == "Y")
												   {
													   $checked = 'checked="checked"';
													   $optional_student_count++;
												   }
                                          ?>  
                                            <tr class="gradeX">
                                              <td width="70px;"><center><input <?php echo $checked; ?> type="checkbox"  name="students[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
                                              <td width="70px;"><center><?php echo $cnt ?></td>	  
                                              <td><?php echo $row['section_name']; ?></td>
                                              <td><?php echo $row['roll_no']; ?></td>
                                              <td><?php echo $row['name']; ?></td>
                                              <td><?php echo $row['sex']; ?></td>	 
                                            </tr>
                                          <?php
                                             $cnt++;
                                             }
                                          ?> 
                                          </tbody>
                                        </table><?php */?>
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
          
          <?php if($action_type == 'report') { ?>
          
                <script>
                $(document).ready(function() {
                	copy_table();
                	jQuery('#csv').on('click',function(e){
                       e.preventDefault();
                    });
                });
                
                function copy_table()
                {
                	$('#csv').prop('disabled', true);
                	var d_table = $('#example1').html();
                	$('#example_export').html(d_table);
                	$('#csv').prop('disabled', false);
                }
                </script>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Fee Structure Report</h5>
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
							         $search = ''; $std_id = ''; $feecatg_id = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['std']))
										{
											$std_id = $_GET['std'];
										}
									
										
									}
							  ?>

                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'feestruct' ?>">
                                            <input type="hidden" name="q" value="report" />
                                                Class : 
                                                <select name="std" required style="width:220px;">
                                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                               
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                <!--<input type="button" name="Print" id="print" value="Print" class="btn btn-success">-->
                                                <button id="csv" style="margin-left:10px;" class="btn btn-warning">Export to Excel</button>
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered" id="example1">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      
                                      <th>Fee Item</th>
                                      
                                      <?php
                                         $stdarr =array();
                                         get_std_12();
                                       
                                         while($row_std = mysqli_fetch_array($getstd)) {
                                             
                                             $stdarr[] = $row_std['id'];
                                      ?>
                                         <th><?php echo $row_std['name']; ?></th>
                                      <?php
                                         }
                                      ?>
                                      
                                     
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									
									 
									if(isset($_GET['search']))
									{
								     
								     $stdfee_sum = array();
									 search_feestruct_std_wise_unique($fin_year, $std_id, '', '');
									
									 while($row = mysqli_fetch_array($searchfeestructstdwiseunq)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                    
                                      <td width="50px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['feeitem_name']; ?> (<?php echo $row['feecatg_name']; ?>)</td>
                                      
                                      <?php
                                         
                                         get_std_wise_feestruct_report($fin_year, $stdarr, $row['feeitem_id'], '', '');
                                         while($row_stdfs = mysqli_fetch_array($get_stdwisefeestructreport)) {
                                                 
                                                $string_tr = '';
                                               
                                                 foreach($stdarr as $stdid) {
                                                     $fs_fee_amt = '';
                									 if($row_stdfs)
                									 {
                									     $fs_fee_amt = $row_stdfs['std_'.$stdid];
                									 }
                									 if($fs_fee_amt > 0) {
                									    $string_tr .= '<td>'.$fs_fee_amt.'</td>';
                									    $stdfee_sum[$stdid] += $fs_fee_amt;
                									 }
                									 else
                									 {
                									     $string_tr .= '<td></td>';
                									 }
                                                 }
                                                
                                                echo $string_tr;       
                                         }
                                      
                                      ?>
                                      
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									     $string_tr = '<tr class="gradeX">';
                                         $string_tr .= '<td width="70px;"></td>';
                                       
                                         $string_tr .= '<td><b>Total</b></td>';
                                          //$string_tr .= '<td></td>';
                                         foreach($stdarr as $stdid) {
                                             $string_tr .= '<td><b>'.$stdfee_sum[$stdid].'</b></td>';
                                         }
                                        
                                         echo $string_tr;
									 
									}//if
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                <table class="table table-bordered data-table1" id="example_export" style="display:none;"></table>
                                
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