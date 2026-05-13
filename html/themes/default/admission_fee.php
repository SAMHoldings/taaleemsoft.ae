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
    
    $("#std").change(function() {
        var std = $(this).val();
        var finyear = $('#finyear').val();
		
		var UrlToPass = 'action=get_adm_candidate&std='+std+'&fin_year='+finyear;
		$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_adm/' ?>',
			success: function(responseText){ 
					$('#cname').html(responseText);
			}
		});	
	
    });
	 
	 $("#application_no").keyup(function() {
        var application_no = $(this).val();
		var finyear = $('#finyear').val();
		var std_id = $('#std').val();
		
		var adm_no = '';
		if(std_id == '18')
		{
			adm_no = ''+application_no;
		}
		else
		{
			adm_no = ''+application_no;
		}
		var divResult = $('#div_app_details'); 

		if(adm_no.length>=4)
		{
			
			divResult.html('Loading...');
				var UrlToPass = 'action=get_application_sec_house&application_no='+adm_no+'&fin_year='+finyear;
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
			divResult.html('');
		}
    });
    
    $("#cname").change(function() {
        var application_no = $(this).val();
        $('#application_no').val(application_no);
		var finyear = $('#finyear').val();
		var std_id = $('#std').val();
		
		var adm_no = '';
		if(std_id == '18')
		{
			adm_no = ''+application_no;
		}
		else
		{
			adm_no = ''+application_no;
		}
		var divResult = $('#div_app_details'); 

		if(adm_no.length>=4)
		{
			
			divResult.html('Loading...');
				var UrlToPass = 'action=get_application_sec_house&application_no='+adm_no+'&fin_year='+finyear;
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
			divResult.html('');
		}
    });
	
	$("#std").change(function() {
		change_app_label();
	});
	
	
$("#adm_fee_form").submit(function(e) {
		   
			 
		    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-striped active"><div class="bar" style="width: 60%;"></div></div>');
			
			var url = "<?php echo WB_URL.'users/manageAdmissionfee/' ?>"; // the script where you handle the form input.
			$.ajax({
				   type: "POST",
				   url: url,
				   data: $("#adm_fee_form").serialize(), // serializes the form's elements.
				   success: function(data)
				   {
				      
					   var res_txt = data.trim();
					   var result = res_txt.split('|');
					   if(result[0] == 'SUCCESS')
					   {
						   var url = '<?php echo WB_URL; ?>';
						    ResponsePanel.html('<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Success!</h4> </div>');
							$('#adm_fee_form')[0].reset();
							
							var print_url = "<?php echo WB_URL.'print_admfeereceipt_a?q=view&req='; ?>"+result[1];
							window.open(print_url);
							
					   }
					   else
					   {
							ResponsePanel.html(data);
					   }
				   }
				 });
		
			e.preventDefault(); // avoid to execute the actual submit of the form.
	});
	
	change_app_label();
});

function change_app_label()
{
	var finyear = $('#finyear').val();
	var std_id = $('#std').val();
	
	if(std_id == '18')
	{
		$('#application_label_start').html('');
	}
	else
	{
		$('#application_label_start').html('');
	}
}
</script>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Admission Fee</h1>
  </div>
             
              <?php if($action_type == 'new') { ?>
                    
               <div class="container-fluid"><hr>
               
                <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageAdmissionfee/' ?>" name="adm_fee_form" id="adm_fee_form" onsubmit='return validateForm()'>
                            <input type="hidden" name="action" value="Add_Admission_Fee">
                         <div id="response_txt"></div>  
                   <div class="row-fluid">
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Admission Fee</h5>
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
                                        $cnt_f=1;
                                          get_all_fin_year_desc();
                                          while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                              if($cnt_f==1)
                                              {
                                                $s_finyear = $row_finyear['finyear'];
                                              }
                                        ?>
                                         <option value="<?php echo $row_finyear['finyear'] ?>"><?php echo $row_finyear['from_to'] ?></option>
                                         <?php $cnt_f++; } ?>
                                   </select>
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Class</label>
                                  <div class="controls">
                                    <select name="std" id="std" style="width:220px;">
                                            <?php
                                              get_application_link_std_list($s_finyear);
                                              while($row_sl = mysqli_fetch_array($getapplicationlinkstdlist)) {
                                                  if($row_sl['id'] < 25) {
                                            ?>
                                             <option value="<?php echo $row_sl['id'] ?>" <?php //if($std == $row_sl['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sl['name'] ?></option>
                                             <?php } } ?>
                                     </select>
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Candidate's Name</label>
                                  <div class="controls">
                                    <select name="cname" id="cname" style="width:220px;">
                                           <option value="">--- Selec One ---</option>
                                            <?php
                                              get_selected_app_name($s_finyear, '16');
                                              while($row_sa = mysqli_fetch_array($getselectedappname)) {
                                            ?>
                                             <option value="<?php echo $row_sa['application_no'] ?>"><?php echo $row_sa['name'] ?></option>
                                             <?php  } ?>
                                     </select>
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Application No.</label>
                                  <div class="controls">
                                    <span id="application_label_start"></span>
                                    <input type="text" name="application_no" id="application_no" value="" class="span5"  required   />
                                  </div>
                                </div>
                                
                                 
                                
                                <!--<div class="control-group">-->
                                <!--  <label class="control-label">Name.</label>-->
                                <!--  <div class="controls">-->
                                <!--    <span id="application_label_start"></span>-->
                                <!--    <input type="text" name="application_no" id="application_no" value="" class="span5"  required   />-->
                                <!--  </div>-->
                                <!--</div>-->
                                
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