<?php
get_teacher_header();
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

get_teacher_class_details($_SESSION['teacher_id']);
if(empty($std)) {
	exit();
}
?>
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
		td:nth-of-type(2):before { content: "Adm No."; }
		td:nth-of-type(3):before { content: "Apl No."; }
		td:nth-of-type(4):before { content: "Name"; }
                td:nth-of-type(5):before { content: "Sex"; }
		td:nth-of-type(6):before { content: "DOB"; }
		td:nth-of-type(7):before { content: "DOA"; }
		td:nth-of-type(8):before { content: "Email Id"; }
                td:nth-of-type(9):before { content: "Mobile No."; }
		td:nth-of-type(10):before { content: "Action"; }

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
		
     $('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});
		
});


</script>

<style>
.error-inline
{
	color: #f00;
    margin-left: 190px;
    font-size: 14px;
	margin-top:3px;
}
</style>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'tdashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
</div>
    <h1>Student</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student</h5>
                              </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Adm No.</th>
                                      <th>Roll No.</th>
                                      <th>Name</th>
                                      <th>Gender</th>
                                      <th>DOB</th>
                                      <th>DOA</th>
                                      <th>Email Id</th>
                                      <th>Mobile No.</th>
                                      <th>Aadhar No.</th>
                                      <th width="60px;">View</th>
                                      
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 
									 if($std != "" && $section != "")
									 {
									 get_t_search_student($fin_year, $std, $section);
									 
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['roll_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo $row['dob']; ?></td>
                                      <td><?php echo $row['doa']; ?></td>
                                      <td><?php echo $row['email_id']; ?></td>
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      <td><?php echo $row['aadhar_no']; ?></td>
                                      
                                      <td width="60px;"><a style="width:95%" id="<?php echo $row['id']; ?>" href="javascript:void(0);" class="btn btn-primary btn-mini view_details">View</a></td>
                                      
                                      <td width="100px;"><a href="<?php echo WB_URL.'t_student?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a></td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  
                                  <?php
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
             
          <?php if($action_type == 'edit') {
			  $tid = $_REQUEST['edit'];
			  get_student_details($tid);
?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Student</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageTStudent/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_Student">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Admission No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="admission_no" readonly="readonly" value="<?php echo $admission_no; ?>">
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Roll No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="roll_no" value="<?php echo $roll_no; ?>">
                                        <span for="roll_no" generated="true" class="error-inline" id="error_roll_no" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                     
                                     </div>   
                              </div>
                              
                              
                               <div class="controls controls-row" style="margin-left:0px;">
                                  <div class="span6">
                                    <label class="control-label" style="padding-top:5px; margin-right:10px;"">Name <span class="red">*</span></label>
                                    <input type="text" placeholder="" class="span6 m-wrap" name="name" readonly="readonly" required value="<?php echo $student_name; ?>">
                                        <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;" ></span>
                                  </div>   
                                  <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Gender <span class="red">*</span></label>
                                      
                                        <select name="sex" style="width:220px;">
                                           <option value="Boy" <?php if($sex == 'Boy') { echo 'selected="selected"'; } ?>>Boy</option>
                                           <option value="Girl" <?php if($sex == 'Girl') { echo 'selected="selected"'; } ?>>Girl</option>
                                        </select>
                                      
                                      <span for="sex" generated="true" class="error-inline" id="error_sex" style="display:none;" ></span>
                                  </div>  
                                      
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">DOB <span class="red">*</span></label>
                                        <input type="text" readonly="readonly"  data-date="<?php echo date('d-m-Y', strtotime($dob)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($dob)); ?>" class="datepickerno span5" name="dob">
                                        <span for="dob" generated="true" class="error-inline" id="error_dob" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                     
                                     </div>   
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mobile No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mobile_no" required value="<?php echo $mobile_no; ?>">
                                        <span for="mobile_no" generated="true" class="error-inline" id="error_mobile_no" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Alternate Mobile No.</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mobile_no_2" value="<?php echo $mobile_no_2; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Email Id </label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="email_id" value="<?php echo $email_id; ?>">
                                        <span for="email_id" generated="true" class="error-inline" id="error_email_id" style="display:none;" ></span>
                                     </div>   
                                    <div class="span6" style="margin-left:0px;">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;">Aadhar No.</label>
                                        <input type="text" placeholder="" class="span6 m-wrap numbersOnly" maxlength="12" name="aadhar_no" value="<?php echo $aadhar_no; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Photo of Student</label>
                                        <input type="file" class="span6" name="photo" id="photo" onchange="preview_student_image();" />
                                        <span style="color:#f00;">Max. Image Size: 250 KB</span>
                                        <div id="student_image_preview"><?php if(!empty($photo)) { echo '<img src="'.WB_UPLOAD_PICS_URL.''.$photo.'" width=100 height=100>'; } ?></div>
									    <input type="hidden" name="OldPhoto" value="<?php echo $photo; ?>">
										
                                     </div>   
                                       
                              </div>
                              
                              
                              <div class="form-actions">
                                <input type="submit" value="Update" name="update" class="btn btn-success">
                                
                                <input type="submit" value="Cancel" name="cancel" class="btn btn-warning">
                              </div>
                            </form>
                          </div>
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


<script>
function preview_student_image() 
{
	 var total_file=document.getElementById("photo").files.length;
	 for(var i=0;i<total_file;i++)
	 {
	  $('#student_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
	 }
}

function validateform()
{
	var roll_no = document.forms["basic_form"]["roll_no"].value;
	var name = document.forms["basic_form"]["name"].value;
	
	var dob = document.forms["basic_form"]["dob"].value;
	
	var mobile_no = document.forms["basic_form"]["mobile_no"].value;
	var email_id = document.forms["basic_form"]["email_id"].value;

	if(roll_no == '')
	{
		document.forms["basic_form"]["roll_no"].style.outline = 'solid 1px red';
		document.getElementById('error_roll_no').innerHTML  = "Please enter Roll No.";
		document.getElementById('error_roll_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["roll_no"].style.outline = 'none';
		document.getElementById('error_roll_no').innerHTML  = "";
		document.getElementById('error_roll_no').style.display = 'none';
	}
	
	if(name == '')
	{
		document.forms["basic_form"]["name"].style.outline = 'solid 1px red';
		document.getElementById('error_name').innerHTML  = "Please enter Name.";
		document.getElementById('error_name').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["name"].style.outline = 'none';
		document.getElementById('error_name').innerHTML  = "";
		document.getElementById('error_name').style.display = 'none';
	}

	if(dob == '')
	{
		document.forms["basic_form"]["dob"].style.outline = 'solid 1px red';
		document.getElementById('error_dob').innerHTML  = "Please enter DOB.";
		document.getElementById('error_dob').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["dob"].style.outline = 'none';
		document.getElementById('error_dob').innerHTML  = "";
		document.getElementById('error_dob').style.display = 'none';
	}
	
	if(mobile_no == '')
	{
		document.forms["basic_form"]["mobile_no"].style.outline = 'solid 1px red';
		document.getElementById('error_mobile_no').innerHTML  = "Please enter Mobile No.";
		document.getElementById('error_mobile_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["mobile_no"].style.outline = 'none';
		document.getElementById('error_mobile_no').innerHTML  = "";
		document.getElementById('error_mobile_no').style.display = 'none';
	}
	
// 	if(email_id == '')
// 	{
// 		document.forms["basic_form"]["email_id"].style.outline = 'solid 1px red';
// 		document.getElementById('error_email_id').innerHTML  = "Please enter Email Id.";
// 		document.getElementById('error_email_id').style.display = 'inline-block';
// 	}
// 	else
// 	{
// 		document.forms["basic_form"]["email_id"].style.outline = 'none';
// 		document.getElementById('error_email_id').innerHTML  = "";
// 		document.getElementById('error_email_id').style.display = 'none';
// 	}
	
	
	if(roll_no == '' || name == '' || dob == '' || mobile_no == '')
	{
		return false;
	}
}
</script>

<?php 
get_teacher_footer();
?>