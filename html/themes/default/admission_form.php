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

.form-horizontal .control-label{
    width:100%;
    text-align:left;
}
.form-horizontal .controls{
    width:100%;
    margin-left:0px;
}
div.radio span{
    background:none;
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
	$("#std1111").change(function() {
		
		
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
	 
	 $("#printclasslist").click(function() {
		 
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'print' ?>';

		 var UrlToPass = url+'?q=classlist&stdsearch='+std_id+'&section='+section+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
	 
	 $("#printbarcode").click(function() {
		 
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'print_barcode' ?>';

		 var UrlToPass = url+'?q=print_barcode&stdsearch='+std_id+'&section='+section+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
	 
	 $("#printdisplay").click(function() {
		 
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'print' ?>';

		 var UrlToPass = url+'?q=classlist_display&stdsearch='+std_id+'&section='+section+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
	 
	 
	 $("#printstrength").click(function() {
		 
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'print' ?>';

		 var UrlToPass = url+'?q=print_strength&stdsearch='+std_id+'&section='+section+'&print=print';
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
	
	$("#std").change(function() {
        var std_id = $(this).val();
			var UrlToPass = 'action=get_application_form_fee&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_adm/' ?>',
			success: function(responseText){ 
					$('#app_fee').val(responseText.trim());
			}
			});
			
			if(std_id == '39')
			{
			    $('#div_optional').show();
			    $('#div_optional_section').show();
			    $('#div_optional_subject').hide();
			}
			else if(std_id == '37')
			{
			    $('#div_optional').show();
			    $('#div_optional_section').hide();
			    $('#div_optional_subject').show();
			}
			else 
			{
			    $('#div_optional').hide();
			    $('#div_optional_section').hide();
			    $('#div_optional_subject').hide();
			}
     });
	
	
  $("#basic_form").submit(function(e) {
	  
	  $('button[type=submit], input[type=submit]').html('Processing...'); 
	  $('button[type=submit], input[type=submit]').prop('disabled',true);
	   
	    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-striped active"><div class="bar" style="width: 60%;"></div></div>');
			
			var url = "<?php echo WB_URL.'users/manageAdmissionForm/' ?>"; // the script where you handle the form input.
			$.ajax({
				   type: "POST",
				   url: url,
				   data: new FormData(this), // serializes the form's elements.
				   contentType: false,
				   cache: false,
				   processData:false,
				   success: function(data)
				   {
					   var res_txt = data.trim();
					   var result = res_txt.split('|');
					   if(result[0] == 'SUCCESS')
					   {
						   var url = '<?php echo WB_URL; ?>';
						    ResponsePanel.html('<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Success!</h4></div>');
							$('#basic_form')[0].reset();
							
							var print_url = "<?php echo WB_URL.'print_xi_reg?q=view&req='; ?>"+result[1];
							window.open(print_url);
							
							setTimeout(function() {
											window.location.replace(url+'admission_form?q=add');
							}, 300);
							
					   }
					   else
					   {
					        $('button[type=submit], input[type=submit]').html('SAVE & PRINT'); 
	                        $('button[type=submit], input[type=submit]').prop('disabled',false);
							ResponsePanel.html(data);
					   }
				   }
				 });
		
			e.preventDefault(); // avoid to execute the actual submit of the form.
	   
	   
	   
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
.radio input[type="radio"], .checkbox input[type="checkbox"] {
    float: left;
    margin-left: 0px !important;
    margin-top: -8px !important;
    opacity: 1 !important;
}
div.radio input {
    width: 14px !important;
    height: 14px !important;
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
    <h1>Admission Form</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Admission Form
                                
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
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'student' ?>">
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
                                                
                                                <div class="frm-lefts">
                                                <input type="button" name="Print" id="print" value="Print Details" class="btn btn-success">
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="button" name="PrintClassList" id="printclasslist" value="Print Class List" class="btn btn-success">
                                                </div>
                                                
                                                
                                                
                                                <div class="frm-lefts">
                                                <input type="button" name="PrintDisplay" id="printdisplay" value="Print For Display" class="btn btn-success">
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="button" name="PrintBarcode" id="printbarcode" value="Print Barcode" class="btn btn-info">
                                                </div>
                                                
                                                
                                                <div class="frm-lefts">
                                                <input type="button" name="PrintStrength" id="printstrength" value="Print Strength" class="btn btn-success">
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
                                      <th>Roll No.</th>
                                      <th>Name</th>
                                      <th>Father Name</th>
                                      <th>Mother Name</th>
                                      <th>Gender</th>
                                      <th width="70px;">DOB</th>
                                      <th width="70px;">DOA</th>
                                     
                                      <th>Mobile No.</th>
                                      <th width="60px;">View</th>
                                      
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								    
									 get_fin_year();
									 
									 if(isset($_GET['search']) && $std_id != "")
									 {
								     
									 get_search_all_student($fin_year, $std_id, $section_id, $admission_no);
									 
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['roll_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['father_name']; ?></td>
                                      <td><?php echo $row['mother_name']; ?></td>
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo date('d-m-Y',strtotime($row['dob'])); ?></td>
                                      <td><?php echo date('d-m-Y',strtotime($row['doa'])); ?></td>
                                     
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      
                                      <td width="60px;"><a style="width:95%" id="<?php echo $row['id']; ?>" href="javascript:void(0);" class="btn btn-primary btn-mini view_details">View</a></td>
                                      
                                      <td width="100px;">
                                      <?php if($row['status'] == "A") { ?>
                                      <a href="<?php echo WB_URL.'admission_form?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <?php /*?><a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageStudent/Delete_Student/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a><?php */?>
                                      <?php } else { ?>
                                      TC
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
            
            <?php if($action_type == 'add') { ?>
            
            <style>
                #div_optional
                {
                    display:none;
                }
                
                #div_optional_section
                {
                    display:none;
                }
                
                #div_optional_subject
                {
                    display:none;
                }
                .no-radio .checked{
                    background-image:none !important;
                }
                .no-radio .radio span{
                    background-image:none !important;
                }
                .no-radio .radio{
                    padding-top:2px;
                    margin-right:10px;
                }
            </style>
               
               <div class="container-fluid new_enq"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Add Admission Form</h5>
                          </div>
                          <div class="widget-content">
                               <div id="response_txt"></div>
                               
                            <form class="form-horizontal" onSubmit="return validateform()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageAdmissionForm/' ?>" name="basic_form" id="basic_form">
                            <input type="hidden" name="action" value="Add_Admission">
                            <div class="col-md-6">
                                <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span4">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;"> <span class="red">Fin Year *</span></label>
                                      	<select name="finyear" id="finyear" required style="width:100%;">
                                        <?php
                                        $cnt=1;
                                        $c_finyear = '';
                                          get_all_fin_year_desc();
                                          while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                            if($cnt==1)  $c_finyear = $row_finyear['finyear'];
                                            $cnt++;
                                        ?>
                                         <option value="<?php echo $row_finyear['finyear'] ?>"><?php echo $row_finyear['from_to'] ?></option>
                                         <?php } ?>
                                       </select>
                                     </div>   
                                     <?php
                                        get_application_no($c_finyear, '');
                                     ?>
                                     <div class="span4">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;"> <span class="red">Application No.*</span></label>
                                        <input type="text" placeholder="" class="span12 m-wrap" required name="application_no" value="<?php echo $new_application_no; ?>">
                                        <span for="application_no" generated="true" class="error-inline" id="error_application_no" style="display:none;"></span>
                                     </div>  
                                     
                                     <div class="span4">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;"> <span class="red">Date of Reg.*</span></label>
                                        <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($doa)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span12" name="doa">
                                        <span for="doa" generated="true" class="error-inline" id="error_doa" style="display:none;" ></span>
                                     </div>
                                </div>
                                
                                <div class="controls controls-row" style="margin-left:0px;">     
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"> <span class="red">Class *</span></label>
                                        <select name="std" id="std" class="span12">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>"><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_std" style="margin-left:0px; display:none;"></span>
                                        
                                        
                                     </div>

                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"> <span class="red">Fee *</span></label>
                                         <input type="text" class="span12" name="app_fee" id="app_fee" style="" />
                                       
                                     </div>  
                                </div>
                                
                                <div class="controls controls-row" style="margin-left:0px;" id="div_optional">     
                                     <div class="span6" id="div_optional_section">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"> <span class="red">Stream *</span></label>
                                        <select name="section" id="section" class="span12">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std_section('29');
                                              while($row_sec = mysqli_fetch_array($getstdsection)) {
                                            ?>
                                             <option value="<?php echo $row_sec['id'] ?>"><?php echo $row_sec['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                     </div>

                                     <div class="span6" id="div_optional_subject">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"> <span class="red1">Optional Subject </span></label>
                                        <select name="subject" id="subject" class="span12">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              getClassSubject_StdSectionAppl('27', 'ALL');
                                              while($row_cs = mysqli_fetch_array($getclasssubject)) {
                                            ?>
                                             <option value="<?php echo $row_cs['id'] ?>"><?php echo $row_cs['subjectitem_name'] ?></option>
                                             <?php } ?>
                                        </select>
                                     </div>  
                                </div>
                                
                                <div class="controls controls-row" style="margin-left:0px;">     
                                     <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"> <span class="red">Name *</span></label>
                                        <input type="text" placeholder="" class="span12 m-wrap" required name="name">
                                        <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                     </div>
                                     
                                     <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px; "> <span class="red">Gender *</span></label>
                                      <div class="controls no-radio" style="float:left; width:100%; padding: 4px; margin-left:0px; background:#fff;border: 1px solid #ccc;">
                                        <span>
                                          <input type="radio" name="sex" value="Boy" checked="checked" />
                                          Boy
                                        </span>
                                        <span>
                                        <input type="radio" name="sex" value="Girl" />
                                          Girl
                                        </span>
                                        <span for="sex" generated="true" class="error-inline" id="error_sex" style="display:none;"></span>
                                      </div>    
                                     </div> 
                                     
                                     <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"> <span class="red">DOB *</span></label>
                                        <input type="text"  data-date="01-01-<?php echo date('Y', strtotime('-4 years')); ?>" data-date-format="dd-mm-yyyy" value="01-01-<?php echo date('Y', strtotime('-4 years')); ?>" class="datepicker span12" name="dob" required>
                                       <span for="dob" generated="true" class="error-inline" id="error_dob" style="display:none;"></span>
                                     </div>  
                              </div>
                              
                                <div class="controls controls-row" style="margin-left:0px;">     
                                     <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"> <span class="red">Father Name *</span></label>
                                        <input type="text" placeholder="" class="span12 m-wrap" required name="father_name">
                                        <span for="father_name" generated="true" class="error-inline" id="error_father_name" style="display:none;"></span>
                                     </div> 
                                     
                                     <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"> <span class="red">Mother Name *</span></label>
                                        <input type="text" placeholder="" class="span12 m-wrap" required name="mother_name">
                                        <span for="mother_name" generated="true" class="error-inline" id="error_mother_name" style="display:none;"></span>
                                     </div>  
                                     
                                     <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"> <span class="red">Father Mobile No. *</span></label>
                                        <input type="text" placeholder="" class="span12 m-wrap required numbersOnly" maxlength="10" name="mobile_no">
                                        <span for="mobile_no" generated="true" class="error-inline"  id="error_mobile_no" style="display:none;"></span>
                                     </div>  
                              </div>
                              
                                <div class="controls controls-row" style="margin-left:0px;">     
                                     <div class="span4">
                                      <!--<label class="control-label" style="padding-top:5px; margin-right:10px;">Registration By</label>-->
                                      <!--  <input type="text" placeholder="" class="span12 m-wrap" name="registration_by">-->
                                      <!--  <span for="registration_by" generated="true" class="error-inline" id="error_registration_by" style="display:none;"></span>-->
                                     </div> 
                                     
                                     <div class="span4">
                                      <!--<label class="control-label" style="padding-top:5px; margin-right:10px;">Reference  By</label>-->
                                      <!--  <input type="text" placeholder="" class="span12 m-wrap" name="reference_by">-->
                                      <!--  <span for="reference_by" generated="true" class="error-inline" id="error_reference_by" style="display:none;"></span>-->
                                     </div>  
                                     
                                     <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"> <span class="red">Mode of Payment *</span></label>
                                       <select name="payment_mode" class="span11" required>
                                        <option value="">--- Select One ---</option>
                                            <option value="POS" <?php if($PaymentMode == "POS") { echo 'selected="selected"'; } ?>>POS</option>
                                            <option value="BANK" <?php if($PaymentMode == "BANK") { echo 'selected="selected"'; } ?>>BANK</option>
                                            <option value="CHEQUE" <?php if($PaymentMode == "CHEQUE") { echo 'selected="selected"'; } ?>>CHEQUE</option>
                                            <option value="CASH" <?php if($PaymentMode == "CASH") { echo 'selected="selected"'; } ?>>CASH</option>
                                            <option value="ONLINE" <?php if($PaymentMode == "ONLINE") { echo 'selected="selected"'; } ?>>ONLINE</option>
                                            <option value="ADJ" <?php if($PaymentMode == "ADJ") { echo 'selected="selected"'; } ?>>ADJUSTMENT</option>
                                        </select>
                                     </div>  
                                    </div>
                                 <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span12">
                                      <!--<label class="control-label" style="padding-top:5px; margin-right:10px;">Payment Note</label>-->
                                      <!--  <textarea class="span12" name="payment_note" ></textarea>-->
                                     </div> 
                                     
                              </div>
                              
                                 <div class="controls controls-row" style="margin-left:0px;">
                                <input type="submit" value="SAVE & PRINT" class="btn btn-success span4 p-4">
                              </div>
                            </div> 
                            
                            <div class="col-md-6">
                                <div class="controls controls-row" style="margin-left:0px;">
                                         <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Father Occupation</label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="father_occupation">
                                     </div> 
                                         <div class="span4">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;">Father Qualification </label>
                                            <input type="text" placeholder="" class="span12 m-wrap" name="father_qualification">
                                         </div> 
                                         <div class="span4">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;">Father Firm Name</label>
                                            <input type="text" placeholder="" class="span12 m-wrap" name="father_firm_name">
                                         </div>
                                  </div>
                                  <div class="controls controls-row" style="margin-left:0px;">
                                    <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother Occupation</label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="mother_occupation">
                                     </div>  
                                     <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother Qualification</label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="mother_qualification">
                                     </div> 
                                     <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother Firm Name</label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="mother_firm_name">
                                     </div> 
                                  </div>
                                  
                                  <div class="controls controls-row" style="margin-left:0px;">
                                    <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Student Email Id</label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="email_id">
                                        <span for="email_id" generated="true" class="error-inline" id="error_email_id" style="display:none;"></span>
                                     </div>   
                                    <div class="span4">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Student Aadhar No.</label>
                                        <input type="text" placeholder="" class="span12 m-wrap numbersOnly"  maxlength="12" name="aadhar_no">
                                        <span for="aadhar_no" generated="true" class="error-inline" id="error_aadhar_no" style="display:none;"></span>
                                     </div>  
                                     
                                     <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Alternate Mobile No.</label>
                                        <input type="text" placeholder="" class="span12 m-wrap numbersOnly" maxlength="10" name="mobile_no_2">
                                     </div>  
                                      
                                  </div>
                                  
                                  <div class="controls controls-row" style="margin-left:0px;">
                                    <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Religion </label>
                                        
                                        <select name="religion" style="width:180px;">
                                            <option value="">--- Select One ---</option>
                                            <?php
                                              get_religion();
                                              while($row_religion = mysqli_fetch_array($getreligion)) {
                                            ?>
                                             <option value="<?php echo $row_religion['id'] ?>"><?php echo $row_religion['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="religion" generated="true" class="error-inline" id="error_religion" style="display:none;"></span>
                                     </div>   
                                     <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Caste </label>
                                        <select name="caste" id="caste" style="width:180px;">
                                            <option value="">--- Select One ---</option>
                                             <?php
                                              get_caste();
                                              while($row_caste = mysqli_fetch_array($getcaste)) {
                                             ?>
                                             <option value="<?php echo $row_caste['id'] ?>"><?php echo $row_caste['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="caste" generated="true" class="error-inline" id="error_caste" style="display:none;"></span>
                                        
                                     </div>   

                                      <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Category </label>
                                        <select name="category" id="category" style="width:180px;">
                                            <option value="">--- Select One ---</option>
                                            <?php
                                              get_category();
                                              while($row_category = mysqli_fetch_array($getcategory)) {
                                            ?>
                                             <option value="<?php echo $row_category['id'] ?>"><?php echo $row_category['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                       <span for="category" generated="true" class="error-inline" id="error_category" style="display:none;"></span>
                                       
                                     </div> 
                                  </div>
                                  
                                  <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span4">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Student Photo</label>
                                        <input type="file" class="span12" name="photo" id="photo" onchange="preview_student_image();" />
                                        <div id="student_image_preview"></div>
                                     </div>
                                     <div class="span4">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Photo With Parent</label>
                                        <input type="file" class="span12" name="photoparent" id="photoparent" onchange="preview_parent_image();" />
                                        <div id="parent_image_preview"></div>
                                     </div>
                                     <div class="span4">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Birth Certificate</label>
                                        <input type="file" class="span12" name="birth_photo" id="birth_photo" onchange="preview_student_image1();" />
                                     </div>
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Address</label>
                                        <textarea class="span12" name="address" ></textarea>
                                     </div>
                              </div>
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
			  get_application_details($tid);
			  
  
$mi = 0;	 
$images = "<table width=270 cellspacing=0 cellpadding=0 align=left><tr>";
if(!empty($photo))
{
	$MyImages = explode("|", $photo);
	while(list(,$vi) = each($MyImages))
	{
		$images .= "<td align=center style=\"padding-bottom:15\"><img src=\"".WB_UPLOAD_PICS_URL."temp/$vi\" width=100 height=100><br><a class=RedLink href=\"".WB_URL."users/deletephotoApplication/$tid/$vi/"."\" >delete</a></td>";
		$mi++;
	}
}
$images .= "</tr>\n";
for($im2 = '1'; $im2 <= (1 - $mi); $im2++)
{
	$images .= "<tr>\n\t<td colspan=3><input type=file name=\"photo\"></td>\n</tr>\n";
}
$images .= "</table>";
///-----------------------------------------------------------------------------------------------

$mi = 0;	 
$parentimages = "<table width=270 cellspacing=0 cellpadding=0 align=left><tr>";
if(!empty($photo_with_parent))
{
	$MyImages = explode("|", $photo_with_parent);
	while(list(,$vi) = each($MyImages))
	{
		$parentimages .= "<td align=center style=\"padding-bottom:15\"><img src=\"".WB_UPLOAD_PICS_URL."temp/$vi\" width=100 height=100><br><a class=RedLink href=\"".WB_URL."users/deletephotoApplicationP/$tid/$vi/"."\" >delete</a></td>";
		$mi++;
	}
}
$parentimages .= "</tr>\n";
for($im2 = '1'; $im2 <= (1 - $mi); $im2++)
{
	$parentimages .= "<tr>\n\t<td colspan=3><input type=file name=\"photoparent\"></td>\n</tr>\n";
}
$parentimages .= "</table>";

//-----------------------------Document-----------------------------------------------------------
$mi = 0;	 
$doc_files = "<table width=270 cellspacing=0 cellpadding=0 align=left><tr>";
if(!empty($document_file))
{
	$MyImages = explode("|", $document_file);
	while(list(,$vi) = each($MyImages))
	{
		$doc_files .= "<td align=center style=\"padding-bottom:15\">$vi<a style='margin-left:10px; color:#f00;' class=RedLink href=\"".WB_URL."users/deletephotoApplicationD/$tid/$vi/"."\" >delete</a></td>";
		$mi++;
	}
}
$doc_files .= "</tr>\n";
for($im2 = '1'; $im2 <= (1 - $mi); $im2++)
{
	$doc_files .= "<tr>\n\t<td colspan=3><input type=file name=\"otherimg\"></td>\n</tr>\n";
}
$doc_files .= "</table>";
?>
          
               <div class="container-fluid new_enq"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Admisison Form</h5>
                          </div>
                          <div class="widget-content nop">
                              <div class="box-shadow">
                            <form class="form-horizontal" onSubmit="return validateform1()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageAdmissionForm/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_Admission">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                     <!--<div class="span3" style="display:none">-->
                                     <!-- <label class="control-label" style="padding-top:5px; margin-right:10px;">Admission No. <span class="red">*</span></label>-->
                                     <!--   <input type="text" placeholder="" class="span12 m-wrap" name="admission_no" value="<?php echo $admission_no; ?>">-->
                                     <!--   <span for="admission_no" generated="true" class="error-inline" id="error_admission_no" style="display:none;" ></span>-->
                                     <!--</div>   -->
                                     
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Application No.</label>
                                        <input type="text" placeholder="" class="span12 m-wrap" readonly name="application_no" value="<?php echo $application_no; ?>">
                                     </div>  

                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Class <span class="red">*</span></label>
                                        <select name="std" id="std" required style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_std" style="margin-left:0px; display:none;" ></span>
                                     </div>   
                                     
                                     <div class="span3" style="display:none">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Section <span class="red">*</span></label>
                                        <span id="div_section">
                                        <select name="section" id="section" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std_section($std_id);
                                              while($row_sec = mysqli_fetch_array($getstdsection)) {
                                            ?>
                                             <option value="<?php echo $row_sec['id'] ?>" <?php if($section_id == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="section" generated="true" class="error-inline" id="error_section" style="margin-left:0px; display:none;" ></span>
                                        </span>
                                     </div>  
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                  
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="name" required value="<?php echo $student_name; ?>">
                                        <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;" ></span>
                                     </div> 
                                     
                                     <!--<div class="span3">-->
                                     <!-- <label class="control-label" style="padding-top:5px; margin-right:10px;">Roll No. <span class="red">*</span></label>-->
                                     <!--   <input type="text" placeholder="" class="span12 m-wrap" name="roll_no" value="<?php echo $roll_no; ?>">-->
                                     <!--   <span for="roll_no" generated="true" class="error-inline" id="error_roll_no" style="display:none;" ></span>-->
                                     <!--</div>-->
                                     
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Date of Reg. <span class="red">*</span></label>
                                        <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($adm_doa)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($adm_doa)); ?>" class="datepicker span12" name="doa">
                                        <span for="doa" generated="true" class="error-inline" id="error_doa" style="display:none;" ></span>
                                     </div>
                                     
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">DOB <span class="red">*</span></label>
                                        <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($dob)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($dob)); ?>" class="datepicker span12" name="dob">
                                        <span for="dob" generated="true" class="error-inline" id="error_dob" style="display:none;" ></span>
                                     </div> 
                                     
                                     
                              </div>
                              
                              
                               <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mobile No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span12 m-wrap numbersOnly" name="mobile_no" maxlength="10" required value="<?php echo $mobile_no; ?>">
                                        <span for="mobile_no" generated="true" class="error-inline" id="error_mobile_no" style="display:none;" ></span>
                                     </div>   
                                     
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Alternate Mobile No.</label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="mobile_no_2" value="<?php echo $mother_mobile_no; ?>">
                                     </div>  
                                     
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Email Id </label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="email_id" value="<?php echo $email_id; ?>">
                                        <span for="email_id" generated="true" class="error-inline" id="error_email_id" style="display:none;" ></span>
                                     </div>  
                                     
                                    <div class="span3">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;">Aadhar No. </label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="aadhar_no numbersOnly" value="<?php echo $student_aadhar; ?>">
                                        <span for="aadhar_no" generated="true" class="error-inline" id="error_aadhar_no" style="display:none;"></span>
                                     </div>
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                        <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Place of Birth (Vill/Town/City) <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span12 m-wrap " name="birth_place" required value="<?php echo $birth_place; ?>">
                                        
                                     </div>   
                                     
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Dist.</label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="dist" value="<?php echo $birth_district; ?>">
                                     </div>  
                                     
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">State <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="state" required value="<?php echo $birth_state; ?>">
                                        <span for="state" generated="true" class="error-inline" id="state" style="display:none;" ></span>
                                     </div>  
                                     
                                    <div class="span3">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;">Pin Code <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span12 m-wrap numbersOnly" name="p_code" value="<?php echo $birth_p_code; ?>">
                                        <span for="p_code" generated="true" class="error-inline" id="p_code" style="display:none;"></span>
                                     </div>

                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                  
                                  <div class="span3" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Gender <span class="red">*</span></label>
                                      <div class="controls">
                                        <span>
                                          <input type="radio" name="sex" value="Boy" <?php if($sex == 'Boy') { echo 'checked="checked"'; } ?>  />
                                          Boy
                                        </span>
                                        <span>
                                          
                                        <input type="radio" name="sex" value="Girl" <?php if($sex == 'Girl') { echo 'checked="checked"'; } ?>  />
                                          Girl
                                        </span>
                                         <span for="sex" generated="true" class="error-inline" id="error_sex" style="display:none;" ></span>
                                      </div>    
                                     </div> 
                                     
                                     <div class="span3" style="">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">House <span class="red">*</span></label>
                                          <select name="group" style="width:220px;">
                                            <?php
                                              get_group();
                                              while($row_group = mysqli_fetch_array($getgroup)) {
                                            ?>
                                             <option value="<?php echo $row_group['id'] ?>" <?php if($group_id == $row_group['id']) { echo 'selected="selected"'; } ?> ><?php echo $row_group['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="group" generated="true" class="error-inline" id="error_group" style="display:none;"></span>
                                     </div> 
                                     
                                     <!--<div class="span4">-->
                                     <!--   <label class="control-label" style="padding-top:5px; margin-right:10px;">Allergic to</label>-->
                                     <!--   <input type="text" placeholder="" class="span12 m-wrap" name="allergic" value="<?php echo $allergic_to; ?>">-->
                                     <!--</div> -->
                                     
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Religion <span class="red">*</span></label>
                                        
                                        <select name="religion" required style="width:180px;">
                                            <?php
                                              get_religion();
                                              while($row_religion = mysqli_fetch_array($getreligion)) {
                                            ?>
                                             <option value="<?php echo $row_religion['id'] ?>" <?php if($religion == $row_religion['id']) { echo 'selected="selected"'; } ?>><?php echo $row_religion['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="religion" generated="true" class="error-inline" id="error_religion" style="display:none;" ></span>
                                     </div> 
                                     
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Category <span class="red">*</span></label>
                                        <select name="category" required style="width:180px;">
                                            <?php
                                              get_category();
                                              while($row_category = mysqli_fetch_array($getcategory)) {
                                            ?>
                                             <option value="<?php echo $row_category['id'] ?>" <?php if($category_id == $row_category['id']) { echo 'selected="selected"'; } ?> ><?php echo $row_category['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="category" generated="true" class="error-inline" id="error_category" style="display:none;" ></span>
                                     </div>
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                  
                                     <div class="span3">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Nationality <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="nationality" required value="Indian">
                                        <span for="nationality" generated="true" class="error-inline" id="nationality" style="display:none;" ></span>
                                     </div>
                                     
                                     <div class="span3">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother Tongue <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="mother_tounge" required value="<?php echo $father_name; ?>">
                                        <span for="nationality" generated="true" class="error-inline" id="" style="display:none;" ></span>
                                     </div>
                                     
                                     <div class="span3">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">B.G <span class="red">*</span></label>
                                         <select name="blood_group">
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
                                     
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Caste <span class="red">*</span></label>
                                        <select name="caste" required style="width:180px;">
                                            <?php
                                              get_caste();
                                              while($row_caste = mysqli_fetch_array($getcaste)) {
                                            ?>
                                             <option value="<?php echo $row_caste['id'] ?>" <?php if($caste == $row_caste['id']) { echo 'selected="selected"'; } ?>><?php echo $row_caste['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="caste" generated="true" class="error-inline" id="error_caste" style="display:none;" ></span>
                                     </div>  
                                     
                                     
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                        <div class="span6">
                                            <h2>Parent Information</h2>
                                            </div>
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                  
                                  <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Father Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="father_name" required value="<?php echo $father_name; ?>">
                                        <span for="father_name" generated="true" class="error-inline" id="error_father_name" style="display:none;" ></span>
                                     </div>   
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Father Qualification</label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="father_qualification" value="<?php echo $father_qualification; ?>">
                                     </div> 
                                      <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Father Occupation</label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="father_occupation" value="<?php echo $father_occupation; ?>">
                                     </div>   
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Father Anual Income</label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="father_income" value="<?php echo $father_income; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="mother_name" required value="<?php echo $mother_name; ?>">
                                        <span for="mother_name" generated="true" class="error-inline" id="error_mother_name" style="display:none;" ></span>
                                     </div>   
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother Qualification</label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="mother_qualification" value="<?php echo $mother_qualification; ?>">
                                     </div>   
                              
                                      <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother Occupation</label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="mother_occupation" value="<?php echo $mother_occupation; ?>">
                                     </div>   
                                     <div class="span3">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother Anual Income</label>
                                        <input type="text" placeholder="" class="span12 m-wrap" name="mother_income" value="<?php echo $mother_income; ?>">
                                     </div>   
                              </div>
                              
                          <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">StudentPhoto</label>
                                        <?php echo $images; ?>
									    <input type="hidden" name="OldPhoto" value="<?php echo $photo; ?>">
										
                                     </div>   
                                     <div class="span4">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Photo With Parent</label>
                                       
                                        <?php echo $parentimages; ?>
									    <input type="hidden" name="Oldphotoparent" value="<?php echo $photo_with_parent; ?>">
                                      </div>  
                                      <div class="span4">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Birth Certificate</label>
                                        <input type="file" class="span12" name="birth_photo" id="birth_photo" onchange="preview_student_image1();" />
                                     </div>
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Remarks</label>
                                        <textarea class="span12" name="remarks" ><?php echo $remarks; ?></textarea>
                                     </div>   
                                    <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Address</label>
                                        <textarea class="span12" name="address" ><?php echo $address; ?></textarea>
                                     </div>  
                              </div>
                              

                              <div class="form-actions">
                                  <div class="span2">
                                    <input type="submit" value="Update" class="btn btn-success">
                                </div>
                              </div>
                            </form>
                          </div>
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
	var application_no = document.forms["basic_form"]["application_no"].value;

	var name = document.forms["basic_form"]["name"].value;
	var gender = document.forms["basic_form"]["sex"].value;
	var dob = document.forms["basic_form"]["dob"].value;
	
	var father_name = document.forms["basic_form"]["father_name"].value;
	var mother_name = document.forms["basic_form"]["mother_name"].value;
	
	var mobile_no = document.forms["basic_form"]["mobile_no"].value;
	var email_id = document.forms["basic_form"]["email_id"].value;
	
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
		document.forms["basic_form"]["application_no"].style.outline = 'solid 1px red';
		document.getElementById('error_application_no').innerHTML  = "Please enter Admission No.";
		document.getElementById('error_application_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["admission_no"].style.outline = 'none';
		document.getElementById('error_application_no').innerHTML  = "";
		document.getElementById('error_application_no').style.display = 'none';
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