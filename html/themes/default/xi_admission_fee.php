<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='new' && $action_type !=='sendsms'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	 
	 $("#application_no").keyup(function() {
        var application_no = $(this).val();
		var finyear = $('#finyear').val();
		
		if(application_no.length==13)
		{
		var divResult = $('#div_app_details'); 
		divResult.html('Loading...');
			var UrlToPass = 'action=get_xi_application_sec_house&application_no='+application_no+'&fin_year='+finyear;
			$.ajax({ 
				type : 'POST',
				data : UrlToPass,
				url  : '<?php echo WB_URL.'users/find_adm/' ?>',
				success: function(responseText){ 
						divResult.html(responseText);
				}
			});	
		}
		else
		{
			$('#div_app_details').html("");
		}
    });
});
</script>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>XI Admission Fee</h1>
  </div>
             
              <?php if($action_type == 'new') { ?>
                    
               <div class="container-fluid"><hr>
               
                <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageAdmissionfeeXI/' ?>" name="basic_form" onsubmit='return validateForm()'>
                            <input type="hidden" name="action" value="Add_Admission_Fee">
                           
                   <div class="row-fluid">
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>XI Admission</h5>
                            </div>
                            <div class="widget-content nopadding">
                                
                                <div class="control-group">
                                  <label class="control-label">Receipt Date</label>
                                  <div class="controls">
                                    <input type="text" name="receipt_date" id="receipt_date" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5"  required />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Academic Year</label>
                                  <div class="controls">
                                    <select name="finyear" id="finyear" required style="width:220px;">
                                        <?php
                                          get_all_fin_year_desc();
                                          while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                        ?>
                                         <option value="<?php echo $row_finyear['finyear'] ?>"><?php echo $row_finyear['from_to'] ?></option>
                                         <?php } ?>
                                   </select>
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Application No</label>
                                  <div class="controls">
                                    <input type="text" name="application_no" id="application_no" value="" class="span5"  required   />
                                  </div>
                                </div>
                                
                                <span id="div_app_details">     
                                    
                                </span>    
                                
                                <div class="form-actions">
                                  <button type="submit" class="btn btn-success">Save</button>
                                  <!--<input class="btn btn-success" type="submit" name="submit" value="Save">-->
                                </div>
                              
                            </div>
                          </div>
                        </div>
                        
                 </div>
                 </form>
                   
               
                    
    
  				</div>
                
                <?php } ?>
                
          
</div>



<?php 
get_index_footer();
?>