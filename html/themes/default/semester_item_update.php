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
	 
});
</script>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Semester Item Date</h1>
  </div>
             
            <?php if($action_type == 'add') { 
			get_fin_year();
			?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Update Semester Item Date</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform()" method="post" action="<?php echo WB_URL.'users/manageSemesterItem/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Update_SemesterItem_Date">
                              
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
                                        <label class="control-label">Academic Year</label>
                                        <div class="controls">
                                              <select name="finyear" id="finyear" required style="width:220px;">
                                                <?php
                                                  get_all_fin_year_desc();
                                                  while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                ?>
                                                 <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($fin_year == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                 <?php } ?>
                                           </select>
                                        </div>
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
                                    </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">Valid to <span class="red">*</span></label>
                                         <input type="text"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5" name="valid_to" id="valid_to" required>
                                         <span for="valid_to" generated="true" class="error-inline" id="error_valid_to" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                     </div>   
                              </div>
                              
                              
                              <?php /*?><div class="controls controls-row" style="margin-left:0px;">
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
                              </div><?php */?>
                              
                              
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