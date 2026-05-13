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
    padding-top: 40px; /* Location of the box */
    left: 0;
	margin-left:0px !important;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}
.modal {
    z-index: 99 !important;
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

.modal-content-view {
    background-color: #fefefe;
    margin: auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%;
}

/* The Close Button */
.close {
    color: #aaaaaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

/* The Close Button */
.closeform {
    color: #aaaaaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
	cursor:pointer;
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
.select2-container--default .select2-selection--single .select2-selection__arrow b{
    right:10px;
    left: auto;
}
.frm-lefts input{
    height:auto !important;
    width: 100% !important;
}
.frm-lefts{
    width:50% !important;
    padding: 10px;
}	
table tr td:nth-child(4){
    min-width:150px;
}

table tr td:nth-child(6){
    min-width:80px;
}
table tr td:nth-child(7){
    min-width:80px;
}
table tr td:nth-child(10){
    min-width:80px;
}
table tr td:nth-child(11){
    min-width:180px;
}
table tr td:nth-child(10) a{
    padding:5px;
    border-radius:4px;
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
	 
	 $("#migration_cert").change(function() {
		
		if ($(this).is(':checked')) {
			$('#migration_remarks').show();
		}
		else
		{
			$('#migration_remarks').hide();
		}
		
     });
	 
	  $(document).on('click', '.view_details', function() {

		var student_id = $(this).attr('id');
		var divResult = $('#modal-content-view'); 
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
			
			$('#myModalView').show();
	});
	
	$(document).on('click', '.close', function() {
			$('#myModalView').hide();
	}); 
    
	$(document).on('click', '.generatetc', function() {
			
	        $('button[type=submit], input[type=submit]').prop('disabled',true);
		
			var stid = $(this).attr("id");
			$('#StudentID').val(stid);
			
			var UrlToPass = 'action=get_student_uid_no&student_id='+stid;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_student_details/' ?>',
			success: function(responseText){ 
					$('#uid_no').val(responseText.trim());
			}
			});
			
			var UrlToPass1 = 'action=get_tc_no&student_id='+stid;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass1,
			url  : '<?php echo WB_URL.'users/find_student_details/' ?>',
			success: function(responseText1){ 
					$('#sl_no').val(responseText1.trim());
					
			}
			});
			
			var UrlToPass2 = 'action=get_migartion_remarks&student_id='+stid;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass2,
			url  : '<?php echo WB_URL.'users/find_student_details/' ?>',
			success: function(responseText2){ 
					$('#migration_remarks').val(responseText2.trim());
					
			        $('button[type=submit], input[type=submit]').prop('disabled',false);
			}
			});
			
			$('#myModal').show();
	});
	
	$(document).on('click', '.closeform', function() {
			$('#myModal').hide();
	});
	
	
$("#tc_form").submit(function(e) {
		    
	var sl_no = document.forms["tc_form"]["sl_no"].value;
	var character = document.forms["tc_form"]["character"].value;
	var left_on = document.forms["tc_form"]["left_on"].value;
	var promotion = document.forms["tc_form"]["promotion"].value;
	
	if(sl_no == '')
	{
		document.forms["tc_form"]["sl_no"].style.outline = 'solid 1px red';
		document.getElementById('error_sl_no').innerHTML  = "Please enter Sl. No.";
		document.getElementById('error_sl_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["tc_form"]["sl_no"].style.outline = 'none';
		document.getElementById('error_sl_no').innerHTML  = "";
		document.getElementById('error_sl_no').style.display = 'none';
	}
	
	if(character == '')
	{
		document.forms["tc_form"]["character"].style.outline = 'solid 1px red';
		document.getElementById('error_character').innerHTML  = "Please enter Character";
		document.getElementById('error_character').style.display = 'inline-block';
	}
	else
	{
		document.forms["tc_form"]["character"].style.outline = 'none';
		document.getElementById('error_character').innerHTML  = "";
		document.getElementById('error_character').style.display = 'none';
	}
	
	if(left_on == '')
	{
		document.forms["tc_form"]["left_on"].style.outline = 'solid 1px red';
		document.getElementById('error_left_on').innerHTML  = "Please enter Left on";
		document.getElementById('error_left_on').style.display = 'inline-block';
	}
	else
	{
		document.forms["tc_form"]["left_on"].style.outline = 'none';
		document.getElementById('error_left_on').innerHTML  = "";
		document.getElementById('error_left_on').style.display = 'none';
	}
	
	if(promotion == '')
	{
		document.forms["tc_form"]["promotion"].style.outline = 'solid 1px red';
		document.getElementById('error_promotion').innerHTML  = "Please enter Promotion.";
		document.getElementById('error_promotion').style.display = 'inline-block';
	}
	else
	{
		document.forms["tc_form"]["promotion"].style.outline = 'none';
		document.getElementById('error_promotion').innerHTML  = "";
		document.getElementById('error_promotion').style.display = 'none';
	}
	
	if(sl_no == '' || character == '' || left_on == '' || promotion == '')
	{
		return false;
	}
			 
		    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-striped active"><div class="bar" style="width: 60%;"></div></div>');
			
			var url = "<?php echo WB_URL.'users/manageStudentTC/' ?>"; // the script where you handle the form input.
			$.ajax({
				   type: "POST",
				   url: url,
				   data: $("#tc_form").serialize(), // serializes the form's elements.
				   success: function(data)
				   {
					   var res_txt = data.trim();
					   var result = res_txt.split('|');
					   if(result[0] == 'SUCCESS')
					   {
						   var url = '<?php echo WB_URL; ?>';
						    ResponsePanel.html('<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Success!</h4> <a target="_blank" href="'+url+'print_tc?q=preview&req='+result[1]+'">Click here to print T.C.</a></div>');
							$('#tc_form')[0].reset();
							
							var print_url = "<?php echo WB_URL.'print_tc?q=preview&req='; ?>"+result[1];
							window.open(print_url);
							
							var print_url = "<?php echo WB_URL.'student_tc?q=preview'; ?>";
							window.location.href=ui.tab.href;
					   }
					   else
					   {
							ResponsePanel.html(data);
					   }
				   }
				 });
		
			e.preventDefault(); // avoid to execute the actual submit of the form.
	});

});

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
    <h1>Student T.C.</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student T.C.</h5>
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
									 get_fin_year();
									 $finyear = $fin_year;
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['finyear']))
										{
											$finyear = $_GET['finyear'];
										}
										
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
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'student_tc' ?>">
                                            <input type="hidden" name="q" value="view" />
                                            <div class="frm-lefts">

                                               <span> Academic Year : </span>
                                                <select name="finyear" id="finyear" required style="width:120px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                              </div>
                                            
                                            <div class="frm-lefts">
                                            
                                               <span> Class : </span>
                                                <select name="stdsearch" id="stdsearch" required style="width:120px;">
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
                                                <input type="text" name="admission_no"  style="margin-bottom: 0px; width:140px;" value="<?php echo $admission_no; ?>" />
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
                                      <th width="70px;">Sl. No.</th>
                                      <th>Adm No.</th>
                                      <th>Apl No.</th>
                                      <th>Name</th>
                                      <th>Gender</th>
                                      <th>DOB</th>
                                      <th>DOA</th>
                                      <th>Email Id</th>
                                      <th>Mobile No.</th>
                                      <th width="60px;">View</th>
                                      
                                      <th width="120px;">Action</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								    
									
									 
									 if(isset($_GET['search']) && $std_id != "")
									 {
								     
									 get_search_student_tc($finyear, $std_id, $section_id, $admission_no);
									 
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['application_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo $row['dob']; ?></td>
                                      <td><?php echo $row['doa']; ?></td>
                                      <td><?php echo $row['email_id']; ?></td>
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      <td width="60px;"><a style="width:95%" id="<?php echo $row['id']; ?>" href="javascript:void(0);" class="btn btn-primary btn-mini view_details">View</a></td>
                                      
                                      <td width="60px;"><a style="width:95%" id="<?php echo $row['id']; ?>" href="javascript:void(0);" class="btn btn-primary btn-mini generatetc">Generate T.C.</a></td>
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
</div>

<div id="myModalView" class="modal">
   <div class="modal-content-view" id="modal-content-view">
   </div>
</div>

<!-- The Modal -->
<div id="myModal" class="modal">

  <!-- Modal content -->
  <div class="modal-content" id="modal-content">
    <span class="closeform">&times;</span>
    
       <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>T.C. Details</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="#" name="tc_form" id="tc_form">
                            <input type="hidden" name="action" value="Add_StudentTC">
                            <input type="hidden" name="StudentID" id="StudentID" value="">
                              
                              <div id="response_txt"></div>
                              
                              <div class="control-group">
                                <label class="control-label">Sl. No.</label>
                                <div class="controls">
                                  <?php //get_TC_Slno(); ?>
                                  <input type="text" name="sl_no" id="sl_no" value="" required readonly="readonly">
                                  <span for="sl_no" generated="true" class="error-inline" id="error_sl_no" style="display:none;"></span>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Character</label>
                                <div class="controls">
                                  <select name="character" style="width:220px; z-index:9999">
                                      <option value="Good">Good</option>
                                      <option value="Satisfactory">Satisfactory</option>
                                  </select>
                                  <span for="character" generated="true" class="error-inline" id="error_character" style="display:none;"></span>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Left on</label>
                                <div class="controls">
                                  <input type="text" style="z-index:99999"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span4" name="left_on" id="left_on">
                                  <span for="left_on" generated="true" class="error-inline" id="error_left_on" style="display:none;"></span>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Promotion</label>
                                <div class="controls">
                                  <input type="text" name="promotion" id="promotion" class="span4">
                                  <span for="promotion" generated="true" class="error-inline" id="error_promotion" style="display:none;"></span>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Print Date</label>
                                <div class="controls">
                                  <input type="text" style="z-index:99999"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span4" name="tr_date" id="tr_date">
                                  <span for="tr_date" generated="true" class="error-inline" id="error_tr_date" style="display:none;"></span>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">UID</label>
                                <div class="controls">
                                  <input type="text" name="uid_no" id="uid_no" class="span4">
                                  <span for="uid_no" generated="true" class="error-inline" id="error_uid_no" style="display:none;"></span>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls">
                                  <input type="checkbox" name="migration_cert" style="margin-top:-5px" id="migration_cert" class="span12"> Migration
                                  <input type="text" style="display:none; " name="migration_remarks" id="migration_remarks" class="span6" placeholder="Remarks">
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls">
                                  <input type="checkbox" name="duration_cert" id="duration_cert" class="span4"> Duration Certificate
                                  <input type="checkbox" name="character_cert" id="character_cert" class="span4"> Character Certificate
                                </div>
                              </div>
                              
                              <div class="form-actions">
                                <input type="submit" value="Save & Print" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
    
  	  </div>
     
  </div>

</div>



<script>
function validateform1()
{
	var sl_no = document.forms["tc_form"]["sl_no"].value;
	var character = document.forms["tc_form"]["character"].value;
	var left_on = document.forms["tc_form"]["left_on"].value;
	var promotion = document.forms["tc_form"]["promotion"].value;
	var tr_date = document.forms["tc_form"]["tr_date"].value;
	
	if(sl_no == '')
	{
		document.forms["tc_form"]["sl_no"].style.outline = 'solid 1px red';
		document.getElementById('error_sl_no').innerHTML  = "Please enter Sl. No.";
		document.getElementById('error_sl_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["tc_form"]["sl_no"].style.outline = 'none';
		document.getElementById('error_sl_no').innerHTML  = "";
		document.getElementById('error_sl_no').style.display = 'none';
	}
	
	if(character == '')
	{
		document.forms["tc_form"]["character"].style.outline = 'solid 1px red';
		document.getElementById('error_character').innerHTML  = "Please enter Character";
		document.getElementById('error_character').style.display = 'inline-block';
	}
	else
	{
		document.forms["tc_form"]["character"].style.outline = 'none';
		document.getElementById('error_character').innerHTML  = "";
		document.getElementById('error_character').style.display = 'none';
	}
	
	if(left_on == '')
	{
		document.forms["tc_form"]["left_on"].style.outline = 'solid 1px red';
		document.getElementById('error_left_on').innerHTML  = "Please enter Left on";
		document.getElementById('error_left_on').style.display = 'inline-block';
	}
	else
	{
		document.forms["tc_form"]["left_on"].style.outline = 'none';
		document.getElementById('error_left_on').innerHTML  = "";
		document.getElementById('error_left_on').style.display = 'none';
	}
	
	if(promotion == '')
	{
		document.forms["tc_form"]["promotion"].style.outline = 'solid 1px red';
		document.getElementById('error_promotion').innerHTML  = "Please enter Promotion.";
		document.getElementById('error_promotion').style.display = 'inline-block';
	}
	else
	{
		document.forms["tc_form"]["promotion"].style.outline = 'none';
		document.getElementById('error_promotion').innerHTML  = "";
		document.getElementById('error_promotion').style.display = 'none';
	}
	
	if(tr_date == '')
	{
		document.forms["tc_form"]["tr_date"].style.outline = 'solid 1px red';
		document.getElementById('error_tr_date').innerHTML  = "Please enter Print Date";
		document.getElementById('error_tr_date').style.display = 'inline-block';
	}
	else
	{
		document.forms["tc_form"]["tr_date"].style.outline = 'none';
		document.getElementById('error_tr_date').innerHTML  = "";
		document.getElementById('error_tr_date').style.display = 'none';
	}
	
	if(sl_no == '' || promotion == '')
	{
		return false;
	}
	
	
	
}
</script>


<?php 
get_index_footer();
?>