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
    <h1>Category Fee Concession</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Category</h5>
                                
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'fee_concession?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Fee Item</th>
                                      <th>Category</th>
                                      <th>Type</th>
                                      <th>Concession</th>
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_feeconcession();
									 while($row = mysqli_fetch_array($getfeeconcession)) {
								  ?>
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><center><?php echo $row['feeitem_name']; ?></td>
                                      <td><center><?php echo $row['category_name']; ?></td>
                                      <td><center>
                                      <?php
									     if($row['c_type'] == "P")
										 {
											 echo 'Percent';
										 }
										 else if($row['c_type'] == "F")
										 {
											 echo 'Fixed';
										 }
                                      ?>
                                      </td>
                                      <td><center><?php 
									     echo $row['concession']; 
									     if($row['c_type'] == "P")
										 {
											 echo ' %';
										 }
									  ?>
                                         
                                      </td>
                                      <td width="100px;"><a href="<?php echo WB_URL.'fee_concession?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageFeeConcession/Delete_FeeConcession/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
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
                            <h5>Add Fee Concession</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeeConcession/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_FeeConcession">
                              <div class="control-group">
                                <label class="control-label">Category</label>
                                <div class="controls">
                                  <select name="category" id="category" style="width:220px;">
                                        <option value="">--- Select One ---</option>
                                        <?php
                                          get_category();
                                          while($row_category = mysqli_fetch_array($getcategory)) {
                                        ?>
                                         <option value="<?php echo $row_category['id'] ?>"><?php echo $row_category['name'] ?></option>
                                         <?php } ?>
                                    </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Type</label>
                                <div class="controls"> 
                                  <select name="type" id="type" style="width:220px;" required>
                                        <option value="P">PERCENT</option>
                                        <option value="F">FIXED</option>
                                    </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Concession</label>
                                <div class="controls">
                                  <input type="text" name="concession" id="concession" value="" required>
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
			  get_feeconcession_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Fee Concession</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeeConcession/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_FeeConcession">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                            
                              <div class="control-group">
                                <label class="control-label">Category</label>
                                <div class="controls">
                                  <select name="category" id="category" style="width:220px;">
                                        <option value="">--- Select One ---</option>
                                        <?php
                                          get_category();
                                          while($row_category = mysqli_fetch_array($getcategory)) {
                                        ?>
                                         <option value="<?php echo $row_category['id'] ?>" <?php if($row_category['id'] == $concession_category) { echo 'selected="selected"'; } ?> ><?php echo $row_category['name'] ?></option>
                                         <?php } ?>
                                    </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Type</label>
                                <div class="controls"> 
                                  <select name="type" id="type" style="width:220px;" required>
                                        <option value="P" <?php if($concession_category == "P") { echo 'selected="selected"'; } ?>>PERCENT</option>
                                        <option value="F" <?php if($concession_category == "F") { echo 'selected="selected"'; } ?>>FIXED</option>
                                    </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Concession</label>
                                <div class="controls">
                                  <input type="text" name="concession" id="concession" value="<?php echo $concession; ?>" required>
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