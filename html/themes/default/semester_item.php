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
    <h1>Semester Item</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Semester Item</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'semester_item?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid" style="margin-top:0px;">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							         get_fin_year();
									 $s_finyear = $fin_year;
							         $search = ''; $std_id = ''; $sem_id = ''; $feecatg_id = ''; $name = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
										if(isset($_GET['std']))
										{
											$std_id = $_GET['std'];
										}
										if(isset($_GET['semester']))
										{
											$sem_id = $_GET['semester'];
										}
										if(isset($_GET['name']))
										{
											$name = $_GET['name'];
										}
										
									}
							  ?>
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'semester_item' ?>">
                                            <input type="hidden" name="q" value="view" />
                                                
                                                <div class="frm-lefts">
                                            <input type="hidden" name="q" value="view" />
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:220px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($s_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                              </div>
                                                <div class="frm-lefts">
                                                Std : 
                                                <select name="std" style="width:220px;">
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
                                                Semester : 
                                                <select name="semester" style="width:220px;">
                                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      get_semester();
                                                      while($row_sem = mysqli_fetch_array($getsemester)) {
                                                    ?>
                                                     <option value="<?php echo $row_sem['id'] ?>" <?php if($sem_id == $row_sem['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sem['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                                 </div>
                                                <div class="frm-lefts">
                                                Name : 
                                                <select name="name" style="width:220px;">
                                                    <option value="All">--- All ---</option>
                                                    <?php
                                                      get_semester_item_name();
                                                      while($row_sem = mysqli_fetch_array($getsemesteritemname)) {
                                                    ?>
                                                     <option value="<?php echo $row_sem['code'] ?>" <?php if($name == $row_sem['code']) { echo 'selected="selected"'; } ?>><?php echo $row_sem['name'] ?></option>
                                                     <?php } ?>
                                                </select>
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
                              
                              <form name="filter_from" method="post" action="<?php echo WB_URL.'users/manageSemesterItem/' ?>">
                              <div class="widget-content nopadding">
                                     <div class="row-fluid" style="margin-top:0px;">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Copy</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                                                  <input type="hidden" name="action" value="Copy_SemesterItem"> 
                                                  <input type="hidden" name="finyear" value="<?php echo $fin_year; ?>">
                                                  
                                                  Std : 
                                                  <select name="std" style="width:220px;">
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>"><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                  </select>
                                                  Semester : 
                                                <select name="semester" required style="width:220px;">
													<?php
                                                      get_semester();
                                                      while($row_sem = mysqli_fetch_array($getsemester)) {
                                                    ?>
                                                     <option value="<?php echo $row_sem['id'] ?>" <?php if($sem_id == $row_sem['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sem['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                                  Name : 
                                                <select name="name" required style="width:220px;">
                                                    <?php
                                                      get_semester_item_name();
                                                      while($row_sem = mysqli_fetch_array($getsemesteritemname)) {
                                                    ?>
                                                     <option value="<?php echo $row_sem['code'] ?>"><?php echo $row_sem['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                                  
                                                  <input type="submit" name="copy" value="Copy" class="btn btn-primary">
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="50px;"><input type="checkbox" id="title-checkbox" name="title-checkbox" /></th>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Std</th>
                                      <th>Semester</th>
                                      <th>Name</th>
                                      <th>Subject Item</th>
                                      <th>Max Marks</th>
                                      <th>Min Marks</th>
                                      <th>Valid from</th>
                                      <th>Valid to</th>
                                      <th>Optional</th>
                                      <th>Group</th>
                                      <th>Seq No.</th>
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  if(isset($_GET['search']))
								  {
								     $cnt = 1;
								     search_semester_tbl_item($s_finyear, $std_id,$sem_id,$name);
									 while($row = mysqli_fetch_array($getsemestertblitem)) {
								  ?>
                                    <tr class="gradeX">
                                       <td width="50px;"><center><input type="checkbox" name="sti[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><center><?php echo $row['std_name']; ?></td>
                                      <td><center><?php echo $row['sem_name']; ?></td>
                                      <td><center><?php echo $row['semitem_name']; ?></td>
                                      
                                      <td><center> <?php echo $row['subjectitem_name']; ?></td>
                                      <td><center><?php echo $row['max_marks']; ?></td>
                                      <td><center><?php echo $row['min_marks']; ?></td>
                                      <td><center><?php echo date('d M Y', strtotime($row['valid_from'])); ?></td>
                                      <td><center><?php echo date('d M Y', strtotime($row['valid_to'])); ?></td>
                                      <td><center><?php echo $row['optional']; ?></td>
                                      <td><center><?php echo $row['rc_group_id']; ?></td>
                                      <td><center><?php echo $row['seq_no']; ?></td>
                                      
                                      <td width="100px;"><a href="<?php echo WB_URL.'semester_item?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageSemesterItem/Delete_SemesterItem/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  }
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
            
            <?php if($action_type == 'add') { ?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Add Semester Item</h5>
                          </div>
                          
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform()" method="post" action="<?php echo WB_URL.'users/manageSemesterItem/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_SemesterItem">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;"">Class <span class="red">*</span></label>
                                        <select name="std" id="std" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>"><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_std" style="display:none;"></span>
                                     </div>
                                     <div class="span6" style="margin-left:0px;">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Group <span class="red">*</span></label>
                                        <select name="rc_group" id="rc_group" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_rc_group();
                                              while($row_rc = mysqli_fetch_array($getrcgroup)) {
                                            ?>
                                             <option value="<?php echo $row_rc['id'] ?>" <?php if($row_rc['id'] == $semester_rc_group_id) { echo 'selected="selected"'; } ?> ><?php echo $row_rc['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                     </div>     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Semester <span class="red">*</span></label>
                                        <select name="semester" id="semester" style="width:220px;" required>
											<?php
                                              get_semester();
                                              while($row_sem = mysqli_fetch_array($getsemester)) {
                                            ?>
                                         <option value="<?php echo $row_sem['id']; ?>"><?php echo $row_sem['name']; ?></option>
                                         <?php } ?>
                                       </select>
                                       <input type="hidden" name="semester_group" id="semester_group" value="">
                                        <span for="semester" generated="true" class="error-inline" id="error_semester" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;"">Semester Item <span class="red">*</span></label>
                                        <select name="name" style="width:220px;">
                                             <?php
                                              get_semester_item_name();
                                              while($row_sem = mysqli_fetch_array($getsemesteritemname)) {
                                            ?>
                                             <option value="<?php echo $row_sem['code'] ?>"><?php echo $row_sem['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                    </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">Subject <span class="red">*</span></label>
                                         <select name="subject_item" id="subject_item" style="width:220px;" required>
                                          <option value="" selected="selected">--- Select One ---</option>
											<?php
                                              get_subject_item();
                                              while($row_sub = mysqli_fetch_array($getsubjectitem)) {
                                            ?>
                                         <option value="<?php echo $row_sub['id']; ?>"><?php echo $row_sub['name']; ?> < <?php echo $row_sub['sg_name']; ?></option>
                                         <?php } ?>
                                        </select>
                                        
                                        <input type="hidden" name="subject_group" id="subject_group" value="">
                                        <span for="subject_item" generated="true" class="error-inline" id="error_subject_item" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                     
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;"">Max Marks <span class="red">*</span></label>
                                          <input type="text" name="max_marks" id="max_marks" maxlength="3" class="numbersOnly">
                                          <span for="max_marks" generated="true" class="error-inline" id="error_max_marks" style="display:none; margin-left:190px;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;"">Min Marks <span class="red">*</span></label>
                                          <input type="text" name="min_marks" id="min_marks" maxlength="3" class="numbersOnly">
                                          <span for="min_marks" generated="true" class="error-inline" id="error_min_marks" style="display:none; margin-left:190px;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">Valid from <span class="red">*</span></label>
                                         <input type="text"  data-date="01-04-<?php echo date('Y', strtotime('-0 years')); ?>" data-date-format="dd-mm-yyyy" value="01-04-<?php echo date('Y', strtotime('-0 years')); ?>" class="datepicker span5" name="valid_from" id="valid_from" required>
                                         <span for="valid_from" generated="true" class="error-inline" id="error_valid_from" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">Valid to <span class="red">*</span></label>
                                         <input type="text"  data-date="01-05-<?php echo date('Y', strtotime('+0 years')); ?>" data-date-format="dd-mm-yyyy" value="01-05-<?php echo date('Y', strtotime('+0 years')); ?>" class="datepicker span5" name="valid_to" id="valid_to" required>
                                         <span for="valid_to" generated="true" class="error-inline" id="error_valid_to" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;"">Seq No.<span class="red">*</span></label>
                                          <input type="text" name="seq_no" id="seq_no" maxlength="3" class="numbersOnly">
                                     </div>   
                                    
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
                                     
                                     <div class="span6" style="margin-left:0px;">
                                      
                                     </div>  
                              </div>
                              
                              <!--<div class="controls controls-row" style="margin-left:0px;">
                               <div class="widget-content nopadding" id="student_list">
                                
                              </div>
                              </div>-->
                              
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
			  get_semester_tbl_item_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Semester Item</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageSemesterItem/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_SemesterItem">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              <input type="hidden" name="old_name" value="<?php echo $semester_item_name; ?>">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;"">Class <span class="red">*</span></label>
                                        <select name="std" id="std" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>" <?php if($row_std['id'] == $semester_std) { echo 'selected="selected"'; } ?> ><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_std" style="display:none;"></span>
                                     </div>
                                     <div class="span6" style="margin-left:0px;">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Group <span class="red">*</span></label>
                                        <select name="rc_group" id="rc_group" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_rc_group();
                                              while($row_rc = mysqli_fetch_array($getrcgroup)) {
                                            ?>
                                             <option value="<?php echo $row_rc['id'] ?>" <?php if($row_rc['id'] == $semester_rc_group_id) { echo 'selected="selected"'; } ?> ><?php echo $row_rc['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                       
                                     </div>
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Semester <span class="red">*</span></label>
                                        <select name="semester" id="semester" style="width:220px;" required>
											<?php
                                              get_semester();
                                              while($row_sem = mysqli_fetch_array($getsemester)) {
                                            ?>
                                         <option value="<?php echo $row_sem['id']; ?>" <?php if($row_sem['id'] == $semester_id) { echo 'selected="selected"'; } ?>><?php echo $row_sem['name']; ?></option>
                                         <?php } ?>
                                       </select>
                                        <span for="semester" generated="true" class="error-inline" id="error_semester" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;"">Semester Item <span class="red">*</span></label>
                                        <select name="name" style="width:220px;">
                                            <?php
                                              get_semester_item_name();
                                              while($row_sem = mysqli_fetch_array($getsemesteritemname)) {
                                            ?>
                                             <option value="<?php echo $row_sem['code']; ?>" <?php if($semester_item_name == $row_sem['code']) { echo 'selected="selected"'; }  ?>><?php echo $row_sem['name'] ?></option>
                                             <?php } ?>
                                            
                                        </select>
                                        <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                    </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">Subject <span class="red">*</span></label>
                                         <select name="subject_item" id="subject_item" style="width:220px;" required>
											<?php
                                              get_subject_item();
                                              while($row_sub = mysqli_fetch_array($getsubjectitem)) {
                                            ?>
                                         <option value="<?php echo $row_sub['id']; ?>" <?php if($row_sub['id'] == $semester_subject_item) { echo 'selected="selected"'; } ?>><?php echo $row_sub['name']; ?> < <?php echo $row_sub['sg_name']; ?></option>
                                         <?php } ?>
                                        </select>
                                        <span for="subject_item" generated="true" class="error-inline" id="error_subject_item" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                     
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;"">Max Marks <span class="red">*</span></label>
                                          <input type="text" name="max_marks" id="max_marks" maxlength="3" class="numbersOnly" value="<?php echo $semester_max_marks; ?>">
                                          <span for="max_marks" generated="true" class="error-inline" id="error_max_marks" style="display:none; margin-left:190px;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;"">Min Marks <span class="red">*</span></label>
                                          <input type="text" name="min_marks" id="min_marks" maxlength="3" class="numbersOnly" value="<?php echo $semester_min_marks; ?>">
                                          <span for="min_marks" generated="true" class="error-inline" id="error_min_marks" style="display:none; margin-left:190px;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">Valid from <span class="red">*</span></label>
                                         <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($semester_valid_from)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($semester_valid_from)); ?>" class="datepicker span5" name="valid_from" id="valid_from" required>
                                         <span for="valid_from" generated="true" class="error-inline" id="error_valid_from" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">Valid to <span class="red">*</span></label>
                                         <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($semester_valid_to)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($semester_valid_to)); ?>" class="datepicker span5" name="valid_to" id="valid_to" required>
                                         <span for="valid_to" generated="true" class="error-inline" id="error_valid_to" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;"">Seq No.<span class="red">*</span></label>
                                          <input type="text" name="seq_no" id="seq_no" maxlength="3" class="numbersOnly" value="<?php echo $semester_seq_no; ?>">
                                     </div>   
                                    
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Optional <span class="red">*</span></label>
                                      <div class="controls">
                                        <label>
                                          <input type="radio" class="opt_sub" name="optional" value="Y" <?php if($semester_optional == "Y") { echo 'checked="checked"'; } ?>  />
                                          YES
                                        </label>
                                        <label>
                                          
                                        <input type="radio" class="opt_sub" name="optional" value="N" <?php if($semester_optional == "N") { echo 'checked="checked"'; } ?> />
                                          NO
                                        </label>
                                      </div>    
                                     </div>  
                                     
                                     <div class="span6" style="margin-left:0px;">
                                      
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