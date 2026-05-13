<?php
get_teacher_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='setting' && $action_type !=='add' && $action_type !=='edit'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();

get_teacher_class_details($_SESSION['teacher_id']);
if(empty($std)) {
	exit();
}
get_std_details($std);
get_section_details($section);
?>


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
		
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
    <h1>Setting</h1>
  </div>
             
              
             
<?php if($action_type == 'setting') {
?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Total Working Days <span style="color:#059605; font-size:14px;">
								  <?php echo $std_name; ?> '<?php echo $section_name; ?>'
                                </span></h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageWorkingdays/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_Working_days">
                              
                              <input type="hidden" name="std" value="<?php echo $std; ?>" />
                              <input type="hidden" name="section" value="<?php echo $section; ?>" />
                              
                              <?php
							  get_working_days($fin_year, $std, $section);
							  ?>
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">1st Term</label>
                                      <input type="text" placeholder="" class="span3 m-wrap" name="first_term" value="<?php echo $first_term_wd; ?>">
                                     </div>   
                              </div>
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">2nd Term</label>
                                      <input type="text" placeholder="" class="span3 m-wrap" name="second_term" value="<?php echo $second_term_wd; ?>">
                                     </div>   
                              </div>
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">3rd Term</label>
                                      <input type="text" placeholder="" class="span3 m-wrap" name="third_term" value="<?php echo $third_term_wd; ?>">
                                     </div>   
                              </div>
                              
                              <div class="form-actions">
                                <input type="submit" value="Save" name="save" class="btn btn-success">
                                
                                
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
get_teacher_footer();
?>