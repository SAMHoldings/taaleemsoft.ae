<?php
get_teacher_header();
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	$("#std").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#div_section'); 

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
});
</script>

<div id="content">
<!--breadcrumbs-->
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL; ?>tdashboard" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
  </div>
<!--End-breadcrumbs-->

<!--Action boxes-->
  <div class="container-fluid">
    <div class="quick-actions_homepage">
      <ul class="quick-actions">
        
        
        <li class="bg_lo"> <a href="<?php echo WB_URL; ?>t_enter_marks?q=view"> <i class="icon-th"></i> Marks Entry</a> </li>
        <li class="bg_lg"> <a href="<?php echo WB_URL; ?>t_view_marks?q=view"> <i class="icon-th"></i> View Marks</a> </li>
          
<!--          <li class="bg_lg"> <a target="_blank" href="<?php //echo WB_IMAGE_PATH.'ms/src.pdf'; ?>"> <i class="icon-th"></i> View Sample Report Card</a> </li>-->
          
          
          
        
        
        <li class="bg_lo"> <a href="<?php echo WB_URL; ?>t_worksheets?q=view"> <i class="icon-th"></i> Worksheets</a> </li>
        
        <li class="bg_lg"> <a href="<?php echo WB_URL; ?>t_zlink?q=view"> <i class="icon-th"></i> Zoom Link</a> </li>
        
        <?php global $std; get_teacher_class_details($_SESSION['teacher_id']);
		if(!empty($std)) {
		 ?>
        
        <li class="bg_ls"> <a href="<?php echo WB_URL; ?>t_report_v_marks?q=result_at_glance_c"> <i class="icon-th"></i> Result at a glance</a> </li> 
        <li class="bg_lo"> <a href="<?php echo WB_URL; ?>t_view_rc?q=view"> <i class="icon-th"></i> View Report Card</a> </li> 
        <li class="bg_lo"> <a href="<?php echo WB_URL; ?>t_view_ms?q=view"> <i class="icon-th"></i> View Master Marksheet</a> </li>
         
        <li class="bg_ls"> <a href="<?php echo WB_URL; ?>attendance?q=view"> <i class="icon-th"></i> Attendance</a> </li>
        <li class="bg_lo"> <a href="<?php echo WB_URL; ?>t_enter_character?q=proceed"> <i class="icon-th"></i>Enter Character Traits </a> </li>
        <li class="bg_lg"> <a href="<?php echo WB_URL; ?>t_view_character?q=view"> <i class="icon-th"></i>View Character Traits </a> </li>
        <li class="bg_ls"> <a href="<?php echo WB_URL; ?>t_student?q=view"> <i class="icon-th"></i>Manage Student</a> </li>
        <?php } ?>
        
        <li class="bg_lg"> <a href="<?php echo WB_URL; ?>t_send_sms?q=view"> <i class="icon-th"></i> Send SMS</a> </li>
       

      </ul>
    </div>
<!--End-Action boxes-->    

    <hr/>
    
  </div>
  
  
  
</div>
<?php 
get_teacher_footer();
?>
