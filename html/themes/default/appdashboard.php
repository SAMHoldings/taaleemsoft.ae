<?php
get_index_header();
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
    <div id="breadcrumb"> <a href="<?php echo WB_URL; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
  </div>
<!--End-breadcrumbs-->

<!--Action boxes-->
  <div class="container-fluid">
    <div class="quick-actions_homepage">
      <ul class="quick-actions">
        <?php /*?><li class="bg_lb"> <a href="<?php echo WB_URL; ?>dashboard"> <i class="icon-dashboard"></i> My Dashboard </a> </li><?php */?>
        
        <li class="bg_ls"> <a href="<?php echo WB_URL; ?>application?q=scrutiny"> <i class="icon-th"></i> Scrutiny</a> </li>
        <li class="bg_ls"> <a href="<?php echo WB_URL; ?>application?q=view"> <i class="icon-th"></i> Application List</a> </li>
        <li class="bg_lg"> <a href="<?php echo WB_URL; ?>student?q=view"> <i class="icon-th"></i> Approved</a> </li>
        <li class="bg_lo"> <a href="<?php echo WB_URL; ?>attendance_a?q=view"> <i class="icon-th"></i> Hold</a> </li>
        <li class="bg_ls"> <a href="<?php echo WB_URL; ?>send_sms?q=view"> <i class="icon-fullscreen"></i> Rejected</a> </li>
        <li class="bg_lo"> <a href="<?php echo WB_URL; ?>send_bulksms?q=view"> <i class="icon-th-list"></i> List 1</a> </li>
        <li class="bg_lo"> <a href="<?php echo WB_URL; ?>student_tc?q=view"> <i class="icon-th-list"></i>List 2</a> </li>
        <li class="bg_ls"> <a href="#"> <i class="icon-signal"></i>Final List</a> </li>

      </ul>
    </div>
<!--End-Action boxes-->    

    <hr/>
    
  </div>
  
</div>
<?php 
get_index_footer();
?>
