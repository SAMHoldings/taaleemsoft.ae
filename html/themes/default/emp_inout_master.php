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
.gradeX a{
	padding:0px 0px;
	width:40px;
	}
</style>
<style>
@media
	only screen and (max-width: 760px),
	(min-device-width: 768px) and (max-device-width: 1024px)  {

		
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
			#user-nav > ul{
				margin:0;
				margin-left:0 !important;
				background:none;
				float:right !important;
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
			
	}
@media (max-width: 480px){
#sidebar {
    top: -30px;
}
.dataTables_length label{
	float:left;
	}

#user-nav > ul >{
	margin:0;
	margin-left:0 !important;
	background:none !important;
	float:right;
	}
.dataTables_filter{
	position:absolute;
	top:0;
	}
}

	</style>
    
<style>
.error-inline
{
	color: #f00;
    font-size: 14px;
	margin-top:3px;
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
	 
	 $("#subject_item").change(function() {
        	var subjectitem_id = $(this).val();
			var UrlToPass = 'action=get_subject_item_details&subjectitem_id='+subjectitem_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
			    var value = responseText.trim();
				$("#subject_group").val(value);
				if(value==1)
				{
			    	$("#max_marks").removeAttr("readonly");
					$("#min_marks").removeAttr("readonly");
				}
				else
				{
					$("#max_marks").attr("readonly", "readonly");
					$("#min_marks").attr("readonly", "readonly");
				}
			}
			});
    });
	
	$('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});
	
	$('#max_marks').keyup(function () { 
		var max_marks = $(this).val();
		var val = max_marks * 40 /100;
		var min_marks = max_marks - val;
		$('#min_marks').val(val);
	});
	
	$('input[type=radio][name=optional01]').change(function() {
        var opt_sub = this.value;
		var std_id = $('#std').val();
		if(opt_sub == "Y" && std_id != '') {
			var divResult = $('#student_list'); 
			divResult.html('Loading..');
				var UrlToPass = 'action=get_student_list&std_id='+std_id;
				$.ajax({ 
				type : 'POST',
				data : UrlToPass,
				url  : '<?php echo WB_URL.'users/find/' ?>',
				success: function(responseText){ 
						divResult.html(responseText);
				}
				});
		}
     });
});
</script>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Inout Master</h1>
  </div>
             
            <?php if($action_type == 'view') { ?>
                 <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5> InOut Master</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'emp_inout_master?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
                               
                                    $f_date = date('d-m-Y', strtotime('-10 days')); $t_date = date('d-m-Y'); 
									$from_date = ''; $to_date = '';
							        $search = ''; $teacher_id = ''; $status= ''; $Pstatus= ''; $type= '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										if(isset($_GET['from_date']))
										{
											$from_date = $_GET['from_date'];
											$f_date = $_GET['from_date'];
										}
										if(isset($_GET['to_date']))
										{
											$to_date = $_GET['to_date'];
											$t_date = $_GET['to_date'];
										}
										
										if(isset($_GET['type']))
										{
											$type = $_GET['type'];
										}
									}
							  ?>

                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'emp_inout_master' ?>">
                                        <input type="hidden" name="q" value="view" />
                                            
                                           <div class="frm-lefts">
                                             From : 
                                                <input type="text" style="width:120px;"  data-date="<?php echo $f_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $f_date; ?>" class="datepicker span5" name="from_date" required>
                                                To : 
                                                <input type="text" style="width:120px;"  data-date="<?php echo $t_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $t_date; ?>" class="datepicker span5" name="to_date" required>
                                             &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                               
                                               <span style="vertical-align:-webkit-baseline-middle;"> Emp. Type : </span>
                                                     <select name="type" id="type" style="width:220px;" required>
                                                           <option value="All" selected>--- All ---</option>
        													<?php
                                                              get_teacher_type("D002");
                                                              while($row_teacher_type = mysqli_fetch_array($getteachertype)) {
                                                            ?>
                                                             <option value="<?php echo $row_teacher_type['cd_subcodes'] ?>"<?php if($type == $row_teacher_type['cd_subcodes']) { echo 'selected="selected"'; } ?>><?php echo $row_teacher_type['cd_desc'] ?></option>
                                                             <?php } ?>
                                                     </select>
                                                  
                                            </div>  
                                           
                                           
                                            <input type="submit" name="search" value="Search" class="btn btn-success">
                                            <button id="csvexport" style="margin-left:0px; padding-left:5px; padding-right:5px;" class="btn btn-info">Export to Excel</button>
                                      </form>      
                                            <br/>   
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table" id="datatable">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Emp. Type</th>
                                      <th>From Date</th>
                                      <th>To Date</th>
                                      <th>In Punch Time</th>
                                      <th>Out Punch Time</th>
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  
								    $cnt = 1;
									if(isset($_GET['search']))
									{ 
								
								     get_emp_inout_master($from_date, $to_date, $type );
								     //echo $getbiometricinoutdata;
									 while($row = mysqli_fetch_array($getempinoutmaster)) {
								  ?>
                                    <tr class="gradeX">
                                      	  <td width="70px;"><center><?php echo $cnt ?></td>
                                          <td><center><?php echo $row['cd_desc']; ?></td>
                                          <td><center><?php echo date('d M Y', strtotime($row['from_date'])); ?></td>
                                          <td><center><?php echo date('d M Y', strtotime($row['to_date'])); ?></td>
                                          <td><center><?php echo $row['intime']; ?></td>
                                          <td><center><?php echo $row['outtime']; ?></td>
                                          <td width="100px;"><a href="<?php echo WB_URL.'emp_inout_master?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  </td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									}//if 
								    ?>
                                    
                                  </tbody>
                                </table>
                                
                                <!-- Hidden Table -->
                                 <table class="table table-bordered data-table1" id="datatable_export" style="display:none;">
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
                            <h5>Add Emp Inout Master</h5>
                          </div>
                          
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform()" method="post" action="<?php echo WB_URL.'users/manageEmpInoutMaster/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_empinout_master">
                              
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;">Emp. Type <span class="red">*</span></label>
                                         <select name="emp_type" id="emp_type" style="width:220px;" required>
                                          <option value="" selected="selected">--- Select One ---</option>
											
                                            <?php
                                                get_teacher_type("D002");
                                                while($row_teacher_type = mysqli_fetch_array($getteachertype)) {
                                            ?>
                                                <option value="<?php echo $row_teacher_type['cd_subcodes'] ?>"><?php echo $row_teacher_type['cd_desc'] ?></option>
                                                
                                            <?php } ?>
                                            </select>
                                    
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                     
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;">In Time <span class="red">*</span></label>
                                          <input type="text" name="emp_intime" id="emp_intime" maxlength="5" >
                                          <label>Hours:Minitus (07 am->07:00 ,10 pm -> 22:00 </label>
                                          <span for="max_marks" generated="true" class="error-inline" id="error_max_marks" style="display:none; margin-left:190px;"></span>
                                          
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;">Out Time <span class="red">*</span></label>
                                          <input type="text" name="emp_outtime" id="emp_outtime" maxlength="5">
                                          <label>Hours:Minitus (07 am->07:00 ,10 pm -> 22:00 </label>
                                          <span for="min_marks" generated="true" class="error-inline" id="error_min_marks" style="display:none; margin-left:190px;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;">Valid from <span class="red">*</span></label>
                                         <input type="text"  data-date="<?php echo date('d-m-Y', strtotime('-0 days')); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime('-0 days')); ?>" class="datepicker span5" name="valid_from" id="valid_from" required>
                                         <span for="valid_from" generated="true" class="error-inline" id="error_valid_from" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;">Valid to <span class="red">*</span></label>
                                         <input type="text"  data-date="01-05-<?php echo date('d-m-Y', strtotime('+10 days')); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime('+10 days')); ?>" class="datepicker span5" name="valid_to" id="valid_to" required>
                                         <span for="valid_to" generated="true" class="error-inline" id="error_valid_to" style="display:none;"></span>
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
			  get_emp_inout_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Emp. InOut Master</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageEmpInoutMaster/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_empinout_master">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              <input type="hidden" name="old_type" value="<?php echo $type; ?>">
                              <input type="hidden" name="old_valid_from" value="<?php echo $valid_from; ?>">
                              <input type="hidden" name="old_valid_to" value="<?php echo $valid_to; ?>">
                              <div class="controls controls-row" style="margin-left:0px;">
                              <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;">Emp Type</label>
                                         <select name="type" id="type" style="width:220px;" required>
                                           <option value="All" selected>--- All ---</option>
													<?php
                                                      get_teacher_type("D002");
                                                      while($row_teacher_type = mysqli_fetch_array($getteachertype)) {
                                                    ?>
                                                     <option value="<?php echo $row_teacher_type['cd_subcodes'] ?>"<?php if($type == $row_teacher_type['cd_subcodes']) { echo 'selected="selected"'; } ?>><?php echo $row_teacher_type['cd_desc'] ?></option>
                                                     <?php } ?>
                                        </select>
                                     </div> 
                              </div>
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;">In Time <span class="red">*</span></label>
                                          <input type="text" name="emp_intime" id="emp_intime" maxlength="5" value="<?php echo $emp_intime; ?>">
                                          <label>Hours:Minitus (07 am->07:00 ,10 pm -> 22:00 </label>
                                          <span for="max_marks" generated="true" class="error-inline" id="error_max_marks" style="display:none; margin-left:190px;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;">Out Time <span class="red">*</span></label>
                                          <input type="text" name="emp_outtime" id="emp_outtime" maxlength="5" value="<?php echo $emp_outtime; ?>">
                                          <label>Hours:Minitus (07 am->07:00 ,10 pm -> 22:00 </label>
                                          <span for="min_marks" generated="true" class="error-inline" id="error_min_marks" style="display:none; margin-left:190px;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">Valid from <span class="red">*</span></label>
                                         <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($valid_from)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($valid_from)); ?>" class="datepicker span5" name="valid_from" id="valid_from" required>
                                         <span for="valid_from" generated="true" class="error-inline" id="error_valid_from" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">Valid to <span class="red">*</span></label>
                                         <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($valid_to)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($valid_to)); ?>" class="datepicker span5" name="valid_to" id="valid_to" required>
                                         <span for="valid_to" generated="true" class="error-inline" id="error_valid_to" style="display:none;"></span>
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

<script>
function validateform()
{
	var std = document.forms["basic_form"]["std"].value;
	var semester = document.forms["basic_form"]["semester"].value;
	var name = document.forms["basic_form"]["name"].value;
	var subject_item = document.forms["basic_form"]["subject_item"].value;
	
	var max_marks = document.forms["basic_form"]["max_marks"].value;
	var min_marks = document.forms["basic_form"]["min_marks"].value;
	
	var valid_from = document.forms["basic_form"]["valid_from"].value;
	var valid_to = document.forms["basic_form"]["valid_to"].value;
	
	var subject_group = document.forms["basic_form"]["subject_group"].value;
    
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
	
	if(semester == '')
	{
		document.forms["basic_form"]["semester"].style.outline = 'solid 1px red';
		document.getElementById('error_semester').innerHTML  = "Please enter Semester.";
		document.getElementById('error_semester').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["semester"].style.outline = 'none';
		document.getElementById('error_semester').innerHTML  = "";
		document.getElementById('error_semester').style.display = 'none';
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
	
	if(subject_item == '')
	{
		document.forms["basic_form"]["subject_item"].style.outline = 'solid 1px red';
		document.getElementById('error_subject_item').innerHTML  = "Please enter Subject";
		document.getElementById('error_subject_item').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["subject_item"].style.outline = 'none';
		document.getElementById('error_subject_item').innerHTML  = "";
		document.getElementById('error_subject_item').style.display = 'none';
	}
	
	if(subject_group == 1)
	{
		if(max_marks == '')
		{
			document.forms["basic_form"]["max_marks"].style.outline = 'solid 1px red';
			document.getElementById('error_max_marks').innerHTML  = "Please enter Max Marks";
			document.getElementById('error_max_marks').style.display = 'inline-block';
		}
		else
		{
			document.forms["basic_form"]["max_marks"].style.outline = 'none';
			document.getElementById('error_max_marks').innerHTML  = "";
			document.getElementById('error_max_marks').style.display = 'none';
		}
		
		if(min_marks == '')
		{
			document.forms["basic_form"]["min_marks"].style.outline = 'solid 1px red';
			document.getElementById('error_min_marks').innerHTML  = "Please enter Min Marks";
			document.getElementById('error_min_marks').style.display = 'inline-block';
		}
		else
		{
			document.forms["basic_form"]["min_marks"].style.outline = 'none';
			document.getElementById('error_min_marks').innerHTML  = "";
			document.getElementById('error_min_marks').style.display = 'none';
		}
	}
	
	if(valid_from == '')
	{
		document.forms["basic_form"]["valid_from"].style.outline = 'solid 1px red';
		document.getElementById('error_valid_from').innerHTML  = "Please enter Valid from";
		document.getElementById('error_valid_from').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["valid_from"].style.outline = 'none';
		document.getElementById('error_valid_from').innerHTML  = "";
		document.getElementById('error_valid_from').style.display = 'none';
	}
	
	if(valid_to == '')
	{
		document.forms["basic_form"]["valid_to"].style.outline = 'solid 1px red';
		document.getElementById('error_valid_to').innerHTML  = "Please enter Valid to";
		document.getElementById('error_valid_to').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["valid_to"].style.outline = 'none';
		document.getElementById('error_valid_to').innerHTML  = "";
		document.getElementById('error_valid_to').style.display = 'none';
	}
	
	if(subject_group == 1)
	{
		if(std == '' || semester == '' || name == '' || subject_item == '' || max_marks == '' || min_marks == '' || valid_from == '' || valid_to == '')
		{
			return false;
		}
	}
	else
	{
		if(std == '' || semester == '' || name == '' || subject_item == '' || valid_from == '' || valid_to == '')
		{
			return false;
		}
	}
}
</script>

<?php 
get_index_footer();
?>