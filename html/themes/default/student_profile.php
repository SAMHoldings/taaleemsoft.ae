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
		/*table, thead, tbody, th, td, tr {*/
		/*	display: block;*/
		/*	text-align:justify;*/
		/*}*/

		/* Hide table headers (but not display: none;, for accessibility) */
		/*thead tr {*/
		/*	position: absolute;*/
		/*	top: -9999px;*/
		/*	left: -9999px;*/
		/*}*/

		/*tr { border: 1px solid #ccc; }*/

		/*td {*/
			/* Behave  like a "row" */
		/*	border: none;*/
		/*	border-bottom: 1px solid #eee;*/
		/*	border-top:0px !important;*/
		/*	position: relative;*/
		/*	padding:8.5px;*/
		/*	padding-left: 50% !important;*/
		/*}*/
		/*td center {*/
		/*	text-align:left;*/
		/*	font-weight:bold;*/
		/*	}*/

		/*td:before {*/
			/* Now like a table header */
		/*	position: absolute;*/
			/* Top/left values mimic padding */
		/*	top: 0px;*/
		/*	left: 6px;*/
		/*	padding:8.7px;*/
		/*	width: 45%;*/
		/*	font-weight:bold;*/
		/*	padding-right: 10px;*/
		/*	white-space: nowrap;*/
		/*	border-right: 0px solid #ddd;*/
		/*}*/
		/*.dataTables_wrapper .table-bordered*/
		/*{*/
		/*	float:left;*/
		/*	width:100%;*/
		/*	}*/
		/*.dataTables_paginate .ui-button, .pagination.alternate li a{*/
		/*	padding:6px 15px !important;*/
		/*	margin-top:15px;*/
		/*	}*/
		/*	.dataTables_paginate{*/
		/*		float:left;*/
		/*		margin-right:0px;*/
		/*		margin-top:0px;*/
		/*		}*/

		/*
		Label the data
		*/
		/*td:nth-of-type(1):before { content: "Sl. No."; }*/
		/*td:nth-of-type(2):before { content: "Adm No."; }*/
		/*td:nth-of-type(3):before { content: "Apl No."; }*/
		/*td:nth-of-type(4):before { content: "Name"; }*/
  /*              td:nth-of-type(5):before { content: "Sex"; }*/
		/*td:nth-of-type(6):before { content: "DOB"; }*/
		/*td:nth-of-type(7):before { content: "DOA"; }*/
		/*td:nth-of-type(8):before { content: "Email Id"; }*/
  /*              td:nth-of-type(9):before { content: "Mobile No."; }*/
		/*td:nth-of-type(10):before { content: "Action"; }*/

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
.frm-lefts{
    float:left;
    width:50%;
    padding:10px;
    margin-bottom:15px;
}
	.select2-container--default .select2-selection--single .select2-selection__arrow b{
    right:10px;
    left: auto;
}	
.gradeX a{
    width:80px!important;
}
.frm-lefts input{
    height:auto!important;
    width:100%;
}
table tr td:nth-child(3){
    min-width:150px;
}
table tr td:nth-child(5){
    min-width:180px;
}
table tr td:nth-child(11){
    min-width:100px;
}
table tr td:nth-child(11) a{
    padding:5px;
    border-radius:4px;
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
	$("#std").change(function() {
		
		
        var std_id = $(this).val();
		
		if(std_id >= 190)
		{
			$('#div_tccertificate').show();
			$("#tc_certificate").addClass("required");
			
			$('#div_rccertificate').show();
			$("#rc_certificate").addClass("required");
		}
		else
		{
			$('#div_tccertificate').hide();
			$("#tc_certificate").removeClass("required");
			
			$('#div_rccertificate').hide();
			$("#rc_certificate").removeClass("required");
		}
		
		if(std_id >= 290)
		{
			$('#div_boardcertificate').show();
			$("#board_certificate").addClass("required");
		}
		else
		{
			$('#div_boardcertificate').hide();
			$("#board_certificate").removeClass("required");
		}
		
		var divResult = $('#div_section'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
					$("#error_section").css("margin-left", "190px");
			}
			});
     });
	 
	 $("#stdsearch").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#div_sectionsearch'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section_rpt&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
     });
	 
	 $("#caste").change(function() {
        var caste_id = $(this).val();
		if(caste_id > 20)
		{
			$('#div_castecertificate').show();
			$("#caste_certificate").addClass("required");
		}
		else
		{
			$('#div_castecertificate').hide();
			$("#caste_certificate").removeClass("required");
		}
     });
	 
	 $("#category").change(function() {
        var category_id = $(this).val();
		if(category_id > 12)
		{
			$('#div_employmentcertificate').show();
			$("#employment_certificate").addClass("required");
		}
		else
		{
			$('#div_employmentcertificate').hide();
			$("#employment_certificate").removeClass("required");
		}
     });
	 
	 
	 $("#print").click(function() {
		 
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'print' ?>';

		 var UrlToPass = url+'?q=student&stdsearch='+std_id+'&section='+section+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
	 
	 $("#print_adm_reg").click(function() {
		 
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'print' ?>';
          
		 var UrlToPass = url+'?q=adm_reg&stdsearch='+std_id+'&section='+section+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
	 
	 $("#printclasslist").click(function() {
		 
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'print' ?>';

		 var UrlToPass = url+'?q=classlist&stdsearch='+std_id+'&section='+section+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
	 
	 $("#printdisplay").click(function() {
		 
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'print' ?>';

		 var UrlToPass = url+'?q=classlist_display&stdsearch='+std_id+'&section='+section+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
	 
	 
		
	 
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

function preview_student_image() 
{
	 var total_file=document.getElementById("photo").files.length;
	 for(var i=0;i<total_file;i++)
	 {
	  $('#student_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
	 }
}

function preview_parent_image() 
{
	 var total_file=document.getElementById("photoparent").files.length;
	 for(var i=0;i<total_file;i++)
	 {
	  $('#parent_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
	 }
}


</script>

<script type="text/javascript">
	
</script>

<style>
#mult_cert input
{
	width:0px;
}

input[type="file"] {
  display: block;
}
.imageThumb {
  max-height: 75px;
  border: 2px solid;
  padding: 1px;
  cursor: pointer;
}
.pip {
  display: inline-block;
  margin: 10px 10px 0 0;
}
.remove {
  display: block;
  background: #444;
  border: 1px solid black;
  color: white;
  text-align: center;
  cursor: pointer;
}
.remove:hover {
  background: white;
  color: black;
}
#breadcrumb a:last-child {
    background-image: none;
    margin-top: -38px;
    background: #27a9e3;
    padding: 8px 35px;
    color: #fff;
}
</style>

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
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
    <a style="float: right;" href="<?php echo WB_URL.'student?q=view' ?>"><i class="fa fa-backward"></i>Back</a>
</div>
    <h1>Student</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student
                                
                                </h5>
                                
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'student?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search Student</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							         $search = ''; $std_id = ''; $section_id = ''; $admission_no = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['stdsearch']))
										{
											$std_id = $_GET['stdsearch'];
										}
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
										
										if(isset($_GET['admission_no']))
										{
											$admission_no = $_GET['admission_no'];
										}
										
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'student_profile' ?>">
                                            <div class="frm-lefts">
                                            <input type="hidden" name="q" value="view" />
                                               <span> Class : </span>
                                                <select name="stdsearch" id="stdsearch" required style="width:220px;">
                                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                Section :
                                                <span id="div_sectionsearch">
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:220px;">
                                                  <option value="All">--- All ---</option>
													<?php
													 if(!empty($std_id)) {
													  get_std_section($std_id);
													  while($row_sec = mysqli_fetch_array($getstdsection)) {
													?>
													 <option value="<?php echo $row_sec['id'] ?>" <?php if($section_id == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
													 <?php } } ?>
                                                </select>
                                                </span>
                                               </div>
                                                
                                                <div class="frm-lefts">
                                                Admission No. : 
                                                <input type="text" name="admission_no"  style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      
                                      <th>Adm No.</th>
                                      <th>Roll No.</th>
                                      <th>Name</th>
                                      <th>Gender</th>
                                      <th>Parent's Name</th>
                                      
                                      <th>Address</th>
                                      <th>Res. Address</th>
                                      <th width="70px;">Blood Group</th>
                                     
                                      <th>Mobile No.</th>
                                      <th>Photo</th>
                                      
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								    
									 get_fin_year();
									 
									 if(isset($_GET['search']) && $std_id != "")
									 {
								     
									 get_search_all_student($fin_year, $std_id, $section_id, $admission_no, '', '', '', '', '', '');
									 
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                    <?php /*?>  <td width="70px;"><center><?php echo $cnt ?></td><?php */?>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['roll_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo $row['father_name']; ?><hr/><?php echo $row['mother_name']; ?></td>
                                      
                                      <td><?php echo $row['address']; ?></td>
                                      <td><?php echo $row['res_address']; ?></td>
                                      <td><?php echo $row['blood_group']; ?></td>
                                      
                                      <td><?php echo $row['mobile_no']; ?><hr/><?php echo $row['mobile_no_2']; ?></td>
                                      
                                      <td>
                                      <?php if(!empty($row['photo'])) { ?>
                                      <img src="<?php echo WB_UPLOAD_PICS_URL.''.$row['photo']; ?>" alt="Smiley face" height="220" width="260"/>
                                      <?php } ?>
                                      </td>
                                      
                                      <td width="60px;">
                                      <?php if($_SESSION['authority'] != '6') { ?>
                                       <a href="<?php echo WB_URL.'student_profile?q=edit&edit='.$row['id']; ?>" target="_blank" class="btn btn-primary btn-mini">Edit</a>
                                       <?php } ?>
                                      </td>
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
			  
  
$mi = 0;	 
$images = "<table width=270 cellspacing=0 cellpadding=0 align=left><tr>";
if(!empty($photo))
{
	$MyImages = explode("|", $photo);
	while(list(,$vi) = each($MyImages))
	{
		$images .= "<td align=center style=\"padding-bottom:15\"><img src=\"".WB_UPLOAD_PICS_URL."$vi\" width=100 height=100><br></td>";
		$mi++;
	}
}
$images .= "</tr>\n";
$images .= "</table>";
///-----------------------------------------------------------------------------------------------
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Student</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform1()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageStudentProfile/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_Student">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Admission No. <span class="red">*</span></label>
                                        <input readonly="readonly" type="text" placeholder="" class="span6 m-wrap" name="admission_no" value="<?php echo $admission_no; ?>">
                                        <span for="admission_no" generated="true" class="error-inline" id="error_admission_no" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Roll No. <span class="red">*</span></label>
                                        <input readonly="readonly" type="text" placeholder="" class="span6 m-wrap" name="roll_no" value="<?php echo $roll_no; ?>">
                                        <span for="roll_no" generated="true" class="error-inline" id="error_roll_no" style="display:none;" ></span>
                                     </div>   
                              </div>
                              
                               <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Name <span class="red">*</span></label>
                                        <input readonly="readonly" type="text" placeholder="" class="span6 m-wrap" name="name" required value="<?php echo $student_name; ?>">
                                        <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Gender <span class="red">*</span></label>
                                      <div class="controls">
                                        <label>
                                          <input type="radio" name="sex" value="Boy" <?php if($sex == 'Boy') { echo 'checked="checked"'; } ?>  />
                                          Boy
                                        </label>
                                        <label>
                                          
                                        <input type="radio" name="sex" value="Girl" <?php if($sex == 'Girl') { echo 'checked="checked"'; } ?>  />
                                          Girl
                                        </label>
                                         <span for="sex" generated="true" class="error-inline" id="error_sex" style="display:none;" ></span>
                                      </div>    
                                     </div>  
                                      
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Father Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="father_name" required value="<?php echo $father_name; ?>">
                                        <span for="father_name" generated="true" class="error-inline" id="error_father_name" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Mother Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mother_name" required value="<?php echo $mother_name; ?>">
                                        <span for="mother_name" generated="true" class="error-inline" id="error_mother_name" style="display:none;" ></span>
                                     </div>   
                              </div>
                              
                              
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Address</label>
                                        <textarea class="span6" name="address" ><?php echo $address; ?></textarea>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">New Address</label>
                                        <textarea class="span6" name="res_address" ><?php echo $res_address; ?></textarea>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mobile No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap numbersOnly" name="mobile_no" maxlength="10" required value="<?php echo $mobile_no; ?>">
                                        <span for="mobile_no" generated="true" class="error-inline" id="error_mobile_no" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Alternate Mobile No.</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mobile_no_2" value="<?php echo $mobile_no_2; ?>">
                                     </div>   
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Blood Group <span class="red">*</span></label>
                                         <select name="blood_group" style="width:220px;">
                                            <option value="A+" <?php if($blood_group == "A+") { echo 'selected="selected"'; } ?>>A+</option>
                                            <option value="A-" <?php if($blood_group == "A-") { echo 'selected="selected"'; } ?>>A-</option>
                                            <option value="B+" <?php if($blood_group == "B+") { echo 'selected="selected"'; } ?>>B+</option>
                                            <option value="B-" <?php if($blood_group == "B-") { echo 'selected="selected"'; } ?>>B-</option>
                                            <option value="AB+" <?php if($blood_group == "AB+") { echo 'selected="selected"'; } ?>>AB+</option>
                                            <option value="AB-" <?php if($blood_group == "AB-") { echo 'selected="selected"'; } ?>>AB-</option>
                                            <option value="O+" <?php if($blood_group == "O+") { echo 'selected="selected"'; } ?>>O+</option>
                                            <option value="O-" <?php if($blood_group == "O-") { echo 'selected="selected"'; } ?>>O-</option>
                                            <option value="Unknown" <?php if($blood_group == "Unknown") { echo 'selected="selected"'; } ?>>Unknown</option>
                                        </select>
                                        <span for="blood_group" generated="true" class="error-inline" id="error_blood_group" style="display:none;"></span>
                                     </div>
                                     
                                     <div class="span6" style="margin-left:0px;">
                                      
                                     </div>   
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Photo</label>
                                        <input type="file" class="span6" name="photo" id="photo" onchange="preview_student_image();" />
                                        <div id="student_image_preview"></div>
                                      
                                        <?php echo $images; ?>
									   
										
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

<!-- The Modal -->
<div id="myModal" class="modal">
  <!-- Modal content -->
  <div class="modal-content" id="modal-content">
    <span class="close">&times;</span>
    <p>Working on it...</p>
  </div>
</div>

<script>
function validateform()
{
	
	var admission_no = document.forms["basic_form"]["admission_no"].value;
	var roll_no = document.forms["basic_form"]["roll_no"].value;
	var name = document.forms["basic_form"]["name"].value;
	var gender = document.forms["basic_form"]["sex"].value;
	var dob = document.forms["basic_form"]["dob"].value;
	var doa = document.forms["basic_form"]["doa"].value;
	
	var father_name = document.forms["basic_form"]["father_name"].value;
	var mother_name = document.forms["basic_form"]["mother_name"].value;
	
	var mobile_no = document.forms["basic_form"]["mobile_no"].value;
	var email_id = document.forms["basic_form"]["email_id"].value;
	var aadhar_no = document.forms["basic_form"]["aadhar_no"].value;
	
	var blood_group = document.forms["basic_form"]["blood_group"].value;
	var religion = document.forms["basic_form"]["religion"].value;
	var caste = document.forms["basic_form"]["caste"].value;
	var category = document.forms["basic_form"]["category"].value;
	var std = document.forms["basic_form"]["std"].value;
	var section = document.forms["basic_form"]["section"].value;
	 
	 var empty_flds = 0;
	 $(".required").each(function() {
	 	if(!$.trim($(this).val())) {
	 		var id = $(this).attr('id');
	 		
	 		document.forms["basic_form"][id].style.outline = 'solid 1px red';
	 		document.getElementById('error_'+id).innerHTML  = "This fiels is required";
	 		document.getElementById('error_'+id).style.display = 'inline-block';
			
			empty_flds++;
	 	}    
	 });
	
	if(admission_no == '')
	{
		document.forms["basic_form"]["admission_no"].style.outline = 'solid 1px red';
		document.getElementById('error_admission_no').innerHTML  = "Please enter Admission No.";
		document.getElementById('error_admission_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["admission_no"].style.outline = 'none';
		document.getElementById('error_admission_no').innerHTML  = "";
		document.getElementById('error_admission_no').style.display = 'none';
	}
	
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
	
	if(gender == '')
	{
		document.getElementById('error_sex').innerHTML  = "Please enter Gender.";
		document.getElementById('error_sex').style.display = 'inline-block';
	}
	else
	{
		document.getElementById('error_sex').innerHTML  = "";
		document.getElementById('error_sex').style.display = 'none';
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
	
	if(doa == '')
	{
		document.forms["basic_form"]["doa"].style.outline = 'solid 1px red';
		document.getElementById('error_doa').innerHTML  = "Please enter DOA.";
		document.getElementById('error_doa').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["doa"].style.outline = 'none';
		document.getElementById('error_doa').innerHTML  = "";
		document.getElementById('error_doa').style.display = 'none';
	}
	
	if(father_name == '')
	{
		document.forms["basic_form"]["father_name"].style.outline = 'solid 1px red';
		document.getElementById('error_father_name').innerHTML  = "Please enter Father Name";
		document.getElementById('error_father_name').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["father_name"].style.outline = 'none';
		document.getElementById('error_father_name').innerHTML  = "";
		document.getElementById('error_father_name').style.display = 'none';
	}
	
	if(mother_name == '')
	{
		document.forms["basic_form"]["mother_name"].style.outline = 'solid 1px red';
		document.getElementById('error_mother_name').innerHTML  = "Please enter Mother Name";
		document.getElementById('error_mother_name').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["mother_name"].style.outline = 'none';
		document.getElementById('error_mother_name').innerHTML  = "";
		document.getElementById('error_mother_name').style.display = 'none';
	}
	
	if(mobile_no == '')
	{
		document.forms["basic_form"]["mobile_no"].style.outline = 'solid 1px red';
		document.getElementById('error_mobile_no').innerHTML  = "Please enter Mobile No.";
		document.getElementById('error_mobile_no').style.display = 'inline-block';
	}
	else
	{
		if(mobile_no.length != 10)
		{
			document.forms["basic_form"]["mobile_no"].style.outline = 'solid 1px red';
			document.getElementById('error_mobile_no').innerHTML  = "Please enter Valid Mobile No.";
			document.getElementById('error_mobile_no').style.display = 'inline-block';
		}
		else
		{
		
			document.forms["basic_form"]["mobile_no"].style.outline = 'none';
			document.getElementById('error_mobile_no').innerHTML  = "";
			document.getElementById('error_mobile_no').style.display = 'none';
		}
	}
	
	if(email_id == '')
	{
		document.forms["basic_form"]["email_id"].style.outline = 'solid 1px red';
		document.getElementById('error_email_id').innerHTML  = "Please enter Email Id.";
		document.getElementById('error_email_id').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["email_id"].style.outline = 'none';
		document.getElementById('error_email_id').innerHTML  = "";
		document.getElementById('error_email_id').style.display = 'none';
	}
	
	if(aadhar_no == '')
	{
		document.forms["basic_form"]["aadhar_no"].style.outline = 'solid 1px red';
		document.getElementById('error_aadhar_no').innerHTML  = "Please enter Aadhar No.";
		document.getElementById('error_aadhar_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["aadhar_no"].style.outline = 'none';
		document.getElementById('error_aadhar_no').innerHTML  = "";
		document.getElementById('error_aadhar_no').style.display = 'none';
	}
	
	if(blood_group == '')
	{
		document.forms["basic_form"]["blood_group"].style.outline = 'solid 1px red';
		document.getElementById('error_blood_group').innerHTML  = "Please enter Blood Group.";
		document.getElementById('error_blood_group').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["blood_group"].style.outline = 'none';
		document.getElementById('error_blood_group').innerHTML  = "";
		document.getElementById('error_blood_group').style.display = 'none';
	}
	
	if(religion == '')
	{
		document.forms["basic_form"]["religion"].style.outline = 'solid 1px red';
		document.getElementById('error_religion').innerHTML  = "Please enter Religion.";
		document.getElementById('error_religion').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["religion"].style.outline = 'none';
		document.getElementById('error_religion').innerHTML  = "";
		document.getElementById('error_religion').style.display = 'none';
	}
	
	if(caste == '')
	{
		document.forms["basic_form"]["caste"].style.outline = 'solid 1px red';
		document.getElementById('error_caste').innerHTML  = "Please enter Caste.";
		document.getElementById('error_caste').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["caste"].style.outline = 'none';
		document.getElementById('error_caste').innerHTML  = "";
		document.getElementById('error_caste').style.display = 'none';
	}
	
	if(category == '')
	{
		document.forms["basic_form"]["category"].style.outline = 'solid 1px red';
		document.getElementById('error_category').innerHTML  = "Please enter Category.";
		document.getElementById('error_category').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["category"].style.outline = 'none';
		document.getElementById('error_category').innerHTML  = "";
		document.getElementById('error_category').style.display = 'none';
	}
	
	if(std == '')
	{
		document.forms["basic_form"]["std"].style.outline = 'solid 1px red';
		document.getElementById('error_std').innerHTML  = "Please enter Class.";
		document.getElementById('error_std').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["std"].style.outline = 'none';
		document.getElementById('error_std').innerHTML  = "";
		document.getElementById('error_std').style.display = 'none';
	}
	
	if(section == '')
	{
		document.forms["basic_form"]["section"].style.outline = 'solid 1px red';
		document.getElementById('error_section').innerHTML  = "Please enter Section.";
		document.getElementById('error_section').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["section"].style.outline = 'none';
		document.getElementById('error_section').innerHTML  = "";
		document.getElementById('error_section').style.display = 'none';
	}
	
	if(empty_flds > 0 || admission_no == '' || roll_no == '' || name == '' || gender == '' || dob == '' || doa == '' || father_name == '' || mother_name == '' || mobile_no == '' || email_id == '' || aadhar_no == '' || blood_group == '' || religion == '' || caste == '' || category == '' || std == '' || section == '')
	{
		return false;
	}
}
</script>


<script>
function validateform1()
{
	
	var admission_no = document.forms["basic_form"]["admission_no"].value;
	var roll_no = document.forms["basic_form"]["roll_no"].value;
	var name = document.forms["basic_form"]["name"].value;
	var gender = document.forms["basic_form"]["sex"].value;
	var dob = document.forms["basic_form"]["dob"].value;
	var doa = document.forms["basic_form"]["doa"].value;
	
	var father_name = document.forms["basic_form"]["father_name"].value;
	var mother_name = document.forms["basic_form"]["mother_name"].value;
	
	var mobile_no = document.forms["basic_form"]["mobile_no"].value;
	var email_id = document.forms["basic_form"]["email_id"].value;
	var aadhar_no = document.forms["basic_form"]["aadhar_no"].value;
	
	var blood_group = document.forms["basic_form"]["blood_group"].value;
	var religion = document.forms["basic_form"]["religion"].value;
	var caste = document.forms["basic_form"]["caste"].value;
	var category = document.forms["basic_form"]["category"].value;
	var std = document.forms["basic_form"]["std"].value;
	var section = document.forms["basic_form"]["section"].value;
	
	if(admission_no == '')
	{
		document.forms["basic_form"]["admission_no"].style.outline = 'solid 1px red';
		document.getElementById('error_admission_no').innerHTML  = "Please enter Admission No.";
		document.getElementById('error_admission_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["admission_no"].style.outline = 'none';
		document.getElementById('error_admission_no').innerHTML  = "";
		document.getElementById('error_admission_no').style.display = 'none';
	}
	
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
	
	if(gender == '')
	{
		document.getElementById('error_sex').innerHTML  = "Please enter Gender.";
		document.getElementById('error_sex').style.display = 'inline-block';
	}
	else
	{
		document.getElementById('error_sex').innerHTML  = "";
		document.getElementById('error_sex').style.display = 'none';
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
	
	if(doa == '')
	{
		document.forms["basic_form"]["doa"].style.outline = 'solid 1px red';
		document.getElementById('error_doa').innerHTML  = "Please enter DOA.";
		document.getElementById('error_doa').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["doa"].style.outline = 'none';
		document.getElementById('error_doa').innerHTML  = "";
		document.getElementById('error_doa').style.display = 'none';
	}
	
	if(father_name == '')
	{
		document.forms["basic_form"]["father_name"].style.outline = 'solid 1px red';
		document.getElementById('error_father_name').innerHTML  = "Please enter Father Name";
		document.getElementById('error_father_name').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["father_name"].style.outline = 'none';
		document.getElementById('error_father_name').innerHTML  = "";
		document.getElementById('error_father_name').style.display = 'none';
	}
	
	if(mother_name == '')
	{
		document.forms["basic_form"]["mother_name"].style.outline = 'solid 1px red';
		document.getElementById('error_mother_name').innerHTML  = "Please enter Mother Name";
		document.getElementById('error_mother_name').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["mother_name"].style.outline = 'none';
		document.getElementById('error_mother_name').innerHTML  = "";
		document.getElementById('error_mother_name').style.display = 'none';
	}
	
	if(mobile_no == '')
	{
		document.forms["basic_form"]["mobile_no"].style.outline = 'solid 1px red';
		document.getElementById('error_mobile_no').innerHTML  = "Please enter Mobile No.";
		document.getElementById('error_mobile_no').style.display = 'inline-block';
	}
	else
	{
		
		if(mobile_no.length != 10)
		{
			document.forms["basic_form"]["mobile_no"].style.outline = 'solid 1px red';
			document.getElementById('error_mobile_no').innerHTML  = "Please enter Valid Mobile No.";
			document.getElementById('error_mobile_no').style.display = 'inline-block';
		}
		else
		{
		
			document.forms["basic_form"]["mobile_no"].style.outline = 'none';
			document.getElementById('error_mobile_no').innerHTML  = "";
			document.getElementById('error_mobile_no').style.display = 'none';
		}
	}
	
	if(email_id == '')
	{
		document.forms["basic_form"]["email_id"].style.outline = 'solid 1px red';
		document.getElementById('error_email_id').innerHTML  = "Please enter Email Id.";
		document.getElementById('error_email_id').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["email_id"].style.outline = 'none';
		document.getElementById('error_email_id').innerHTML  = "";
		document.getElementById('error_email_id').style.display = 'none';
	}
	
	if(aadhar_no == '')
	{
		document.forms["basic_form"]["aadhar_no"].style.outline = 'solid 1px red';
		document.getElementById('error_aadhar_no').innerHTML  = "Please enter Aadhar No.";
		document.getElementById('error_aadhar_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["aadhar_no"].style.outline = 'none';
		document.getElementById('error_aadhar_no').innerHTML  = "";
		document.getElementById('error_aadhar_no').style.display = 'none';
	}
	
	if(blood_group == '')
	{
		document.forms["basic_form"]["blood_group"].style.outline = 'solid 1px red';
		document.getElementById('error_blood_group').innerHTML  = "Please enter Blood Group.";
		document.getElementById('error_blood_group').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["blood_group"].style.outline = 'none';
		document.getElementById('error_blood_group').innerHTML  = "";
		document.getElementById('error_blood_group').style.display = 'none';
	}
	
	if(religion == '')
	{
		document.forms["basic_form"]["religion"].style.outline = 'solid 1px red';
		document.getElementById('error_religion').innerHTML  = "Please enter Religion.";
		document.getElementById('error_religion').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["religion"].style.outline = 'none';
		document.getElementById('error_religion').innerHTML  = "";
		document.getElementById('error_religion').style.display = 'none';
	}
	
	if(caste == '')
	{
		document.forms["basic_form"]["caste"].style.outline = 'solid 1px red';
		document.getElementById('error_caste').innerHTML  = "Please enter Caste.";
		document.getElementById('error_caste').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["caste"].style.outline = 'none';
		document.getElementById('error_caste').innerHTML  = "";
		document.getElementById('error_caste').style.display = 'none';
	}
	
	if(category == '')
	{
		document.forms["basic_form"]["category"].style.outline = 'solid 1px red';
		document.getElementById('error_category').innerHTML  = "Please enter Category.";
		document.getElementById('error_category').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["category"].style.outline = 'none';
		document.getElementById('error_category').innerHTML  = "";
		document.getElementById('error_category').style.display = 'none';
	}
	
	if(std == '')
	{
		document.forms["basic_form"]["std"].style.outline = 'solid 1px red';
		document.getElementById('error_std').innerHTML  = "Please enter Class.";
		document.getElementById('error_std').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["std"].style.outline = 'none';
		document.getElementById('error_std').innerHTML  = "";
		document.getElementById('error_std').style.display = 'none';
	}
	
	if(section == '')
	{
		document.forms["basic_form"]["section"].style.outline = 'solid 1px red';
		document.getElementById('error_section').innerHTML  = "Please enter Section.";
		document.getElementById('error_section').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["section"].style.outline = 'none';
		document.getElementById('error_section').innerHTML  = "";
		document.getElementById('error_section').style.display = 'none';
	}
	
	if(admission_no == '' || roll_no == '' || name == '' || gender == '' || dob == '' || doa == '' || father_name == '' || mother_name == '' || mobile_no == '' || email_id == '' || aadhar_no == '' || blood_group == '' || religion == '' || caste == '' || category == '' || std == '' || section == '')
	{
		return false;
	}
}
</script>

<?php 
get_index_footer();
?>