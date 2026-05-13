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


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
	 $(document).on('click', '.view_details', function() {

		var student_id = $(this).attr('id');
		var divResult = $('#modal-content'); 
		divResult.html('Working on it...');
		
			var UrlToPass = 'action=get_student_details&student_id='+student_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_student_details/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
			$('#myModal').show();
	   
	});
	
	$(document).on('click', '.close', function() {
			
			$('#myModal').hide();
	   
	});
	
	
	$("#c_type").change(function() {
		 var c_type = $(this).val();
		  if(c_type == 'F')
		  {
		      $(".rd_fee_concession").attr("readonly", false); 
		  }
		  else
		  {
		      $(".rd_fee_concession").attr("readonly", true); 
		  }

     });
		
		
});
</script>


<style>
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
	margin-bottom:80px;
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


<!-- The Modal -->
<div id="myModal" class="modal">
  <!-- Modal content -->
  <div class="modal-content" id="modal-content">
    <span class="close">&times;</span>
    <p>Working on it...</p>
  </div>
</div>
	     
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Student Fee Concession</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>To be approved</h5>
                                
                                <!--<a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'s_fee_concession?q=add' ?>" class="btn btn-warning">Add New</a>-->
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Class</th>
                                      <th>Section</th>
                                      <th>Admission No.</th>
                                      <th>Student's Name</th>
                                      <th>Concession</th>
                                      <th width="60px;">View</th>
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_fin_year();
								     get_student_concession($fin_year, '', '', '', 'N');
									 while($row = mysqli_fetch_array($getstudentconcession)) {
								  ?>
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><center><?php echo $row['std_name']; ?></td>
                                      <td><center><?php echo $row['section_name']; ?></td>
                                      <td><center><?php echo $row['admission_no']; ?></td>
                                      <td><center><?php echo $row['student_name']; ?></td>
                                      <td><center><?php echo $row['c_type']; ?> %</td>
                                      <td width="60px;"><a style="width:95%" id="<?php echo $row['student_id']; ?>" href="javascript:void(0);" class="btn btn-primary btn-mini view_details">View</a></td>
                                      <td width="100px;"><a onclick="return confirm('Are you sure?')" href="<?php echo WB_URL.'users/manageFeeConcessionS/Approve_FeeConcession/'.$row['id']; ?>" style="width:60px;" class="btn btn-warning btn-mini">Approve</a></td>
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
                            <h5>Add Student Fee Concession
                            
                            <?php
                                
                                // $concession_amt = 742.5;
                                
                                // if(floor( $concession_amt ) != $concession_amt)
                                // {
                                //     $n_c_amt = $concession_amt/10;
                                //     $n_c_amt = floor($n_c_amt);
                                //     $concession_amt = $n_c_amt * 10;
                                //     echo 'yes'.$n_c_amt.'-';
                                // }
                                // echo $concession_amt;
                            ?>
                            </h5>
                          </div>
                          
                          <?php
						    $search = ''; $admission_no = '';
						    if(isset($_GET['search'])) {		
							   
							   $search = $_GET['search'];
							   $admission_no = $_GET['admission_no'];
							}
						  ?>
                          
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="GET" action="<?php echo WB_URL.'s_fee_concession' ?>" name="basic_form">
                            <input type="hidden" name="q" value="add">
                            
                              <div class="control-group">
                                <label class="control-label">Admission No.</label>
                                <div class="controls">
                                  <input type="text" class="span2 m-wrap" name="admission_no" id="admission_no" value="<?php echo $admission_no; ?>" required>
                                  <input type="submit" name="search" id="a_search" value="Search" class="btn btn-success" >
                                </div>
                              </div>
                              
                            </form>     
                         </div>
                       
                       
                       <?php 
                        if(isset($_GET['search'])) { 
 					    ?>
                         
                         <div class="widget-content nopadding">
                           <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageFeeConcessionS/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_FeeConcession">
                            <input type="hidden" name="adm_no" value="<?php echo $admission_no; ?>">
                              <div class="control-group">
                                <label class="control-label">Concession</label>
                                <div class="controls">
                                   <select name="c_type" id="c_type" required>
                                       <option value="">--- Select One ---</option>
                                       
                                       <option value="25">25%</option>
                                       <option value="50">50%</option>
                                       <option value="75">75%</option>
                                       <option value="100">100%</option>
                                       <option value="F">Fixed</option>
                                   </select>
                                   
                                   <!--<input type="text" name="f_concess_amt" class="span6 m-wrap" style="margin-bottom: 0px;" value="" />-->
                                   
                                </div>
                              </div>
                              
                              <div class="control-group">
                                 <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th width="50px;"><input type="checkbox" id="title-checkbox" name="title-checkbox" /></th>
                                      <th width="50px;">Sl. No.</th>
                                      <th>Student</th>
                                      <th>Fee Category</th>
                                      <th>Fee Item</th>
                                      <th>Fee Desc.</th>
                                     
                                      <th>Fee Catg. Code</th>
                                      <th>Fee Amount</th>
                                      <th>Concession Amount</th>
                                      <th>Paid Amount</th>
                                      <th>Due Amount</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									
									if($admission_no != "")
									{
								     
									 search_fee_plan_for_concession($fin_year, $search, $admission_no, 'Y');
									 while($row = mysqli_fetch_array($searchfeeplan_for_concession)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="50px;"><center><input type="checkbox" name="fpid[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
                                      <td width="50px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                      <td><?php echo $row['feecatg_name']; ?></td>
                                      <td><?php echo $row['feeitem_name']; ?></td>
                                      <td><?php echo $row['fee_desc']; ?></td>
                                      <td><?php echo $row['feecatg_code']; ?></td>
                                      <td>
                                         <input name="feeamt_<?php echo $row['id']; ?>" readonly class="span12" type="text" value="<?php echo $row['fee_amt']; ?>" />
                                      </td>
                                      <td>
                                         <input name="feeconcession_<?php echo $row['id']; ?>" readonly class="span12 rd_fee_concession" type="text" value="<?php echo $row['concession_amt']; ?>" />
                                      </td>
                                      <td>
                                         <input name="feepaid_<?php echo $row['id']; ?>" readonly class="span12" type="text" value="<?php echo $row['paid_amt']; ?>" />
                                      </td>
                                      <td>
                                         <input name="feebal_<?php echo $row['id']; ?>" readonly class="span12" type="text" value="<?php echo $row['balance_amt']; ?>" />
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