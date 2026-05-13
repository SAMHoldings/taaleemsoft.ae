<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='lottery' && $action_type !=='start'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}

get_fin_year();
?>
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {

$("#lottery_form").submit(function(e) {
			
			$('#list_1').show();
			$('#loading_image_1').html('<img style="width:100%" src="<?php echo WB_STYLE_URL.'img/loader_blue.gif'; ?>" alt="">');
	        $('#round_title').html('<h3>Round 1 Started</h3>');
			$('#round_txt_1').html('Loading...');
			
			setTimeout( function timer(){
			
			var url = "<?php echo WB_URL.'users/manageAppLottery/' ?>"; // the script where you handle the form input.
			$.ajax({
				   type: "POST",
				   url: url,
				   data: $("#lottery_form").serialize(), // serializes the form's elements.
				   success: function(data)
				   {
					   var res_txt = data.trim();
					   
					   if(res_txt == 'SUCCESS')
					   {
						    var finyear = $('#finyear').val();
							 var std = $('#std').val();
							$('#round_txt_1').html('Round 1');
							
						    var UrlToPass = 'action=get_g_list&r_type=R1&finyear='+finyear+'&std='+std;
							$.ajax({ 
							type : 'POST',
							data : UrlToPass,
							url  : '<?php echo WB_URL.'users/manageAppLottery/' ?>',
							success: function(response){ 
									
									var result='';
									result = response;
									var i=1;
									$.each($.parseJSON(result), function (item, value) {
										    
											var tr_str = "<tr>" +
											"<td align='center'>"+i+"</td>" +
											"<td align='center'>" + value.app_no + "</td>" +
											"<td align='center'>" + value.name + "</td>" +
											"</tr>";
											
										    $('#list_table_1 tbody').append(tr_str);
										    i++;
									});
									
									
									$('#loading_image_1').html('');
									$('#round_title_1').html('<h3>Round 1 Complete</h3>'); 
									$('#round_title').html('<h3>Round 1 Complete</h3>');
									
									setTimeout( function timer(){
									
									$('#round_txt_1').html('Round 1 Complete');
									$('#list_table_1').hide();	
									 
									$('#list_2').show();
									$('#round_title').html('<h3>Round 2 Started</h3>');
									$('#round_txt_2').html('Loading...');
									$('#loading_image_2').html('<img style="width:100%" src="<?php echo WB_STYLE_URL.'img/loader_blue.gif'; ?>" alt="">');
									
									setTimeout( function timer(){
										 
										 
	        							 										 
										 var finyear2 = $('#finyear').val();
										 var no_seat = $('#no_seat').val();
										 
											    var UrlToPass_2 = 'action=GenerateList2&finyear='+finyear2+"&no_seat="+no_seat+'&std='+std;
												$.ajax({ 
													type : 'POST',
													data : UrlToPass_2,
													url  : '<?php echo WB_URL.'users/manageAppLottery/' ?>',
													success: function(data_2)
													{
													   var res_txt_2 = data_2.trim();
													   
													   if(res_txt_2 == 'SUCCESS')
													   {
																$('#round_txt_2').html('Round 2');
																
																var UrlToPass_2_a = 'action=get_g_list&r_type=R2&finyear='+finyear+'&std='+std;
																$.ajax({ 
																type : 'POST',
																data : UrlToPass_2_a,
																url  : '<?php echo WB_URL.'users/manageAppLottery/' ?>',
																success: function(response_2){ 
																
																	result='';
																	result = response_2;
																	i=1;
																	$.each($.parseJSON(result), function (item, value) {
																			
																			tr_str = "<tr>" +
																			"<td align='center'>"+i+"</td>" +
																			"<td align='center'>" + value.app_no + "</td>" +
																			"<td align='center'>" + value.name + "</td>" +
																			"</tr>";
																			
																			$('#list_table_2 tbody').append(tr_str);
																			i++;
																	});
																}
																});
																
																$('#loading_image_2').html('');
																$('#round_title_2').html('<h3>Round 2 Complete</h3>'); 
																$('#round_title').html('<h3>Round 2 Complete</h3>');
																
																setTimeout( function timer(){
																	 
																	 $('#round_txt_2').html('Round 2 Complete');
																	 $('#list_table_2').hide();	
																	 
																	 $('#final_list').show();
																	 $('#loading_image_3').html('<img style="width:100%" src="<?php echo WB_STYLE_URL.'img/loader_blue.gif'; ?>" alt="">');
	        							 							 $('#round_title').html('<h3>Final Round Started</h3>');
																	 $('#round_txt_3').html('Loading...');
																setTimeout( function timer(){	 
																	 
																	 var list_type = $('#list_type').val();
																	
																	setTimeout( function timer(){
																	var UrlToPass_3 = 'action=Generate_FinalList&finyear='+finyear+'&std='+std+"&no_seat="+no_seat+"&list_type="+list_type;
																	$.ajax({ 
																		type : 'POST',
																		data : UrlToPass_3,
																		url  : '<?php echo WB_URL.'users/manageAppLottery/' ?>',
																		success: function(data_3)
																		{
																		   var res_txt_3 = data_3.trim();
																		   
																		   if(res_txt_3 == 'SUCCESS')
																		   {
																					$('#round_txt_3').html('Final Round');
																					$('#loading_image_3').html('');
																					$('#round_title').html('<h3>Final Round Complete</h3>'); 
																					$('#final_round_txt').html('<h3>Final List Generated</h3>');
																					  
																		   }
																		}
																	});
																	}, 20000 );
																	
																}, 5000 );	
																    	
															    }, 2000 );
																  
													   }
													}
												});
										 
										  
									}, 10000 );
								 }, 2000 );	
									
							}
							});
						   
						   
						   
					   }
					   else
					   {
						    $('#list_1').hide();
							$('#loading_image_1').html('');
							$('#round_title').html('');
							$('#round_txt_1').html('');
							$('#response_txt').html(data);
					   }
				   }
				 });
				 
		}, 10000 );		 
		
		e.preventDefault(); // avoid to execute the actual submit of the form.
});

});

</script>

<style>
h3
{
	color:#002a69;
	font-weight:200;
}
#span9
{
	display:none;
}
</style>

<div id="content">
     
     <?php if($action_type == 'lottery') { ?>
              
              <div id="content-header">
                    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
                    <h1>Lottery</h1>
                  </div>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Lottery</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="#" name="lottery_form" id="lottery_form">
                            <input type="hidden" name="action" value="start_lottery">
                              
                              <div id="response_txt"></div>
                              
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
                                   &nbsp;&nbsp;&nbsp;
                                   <input type="submit" value="Start" class="btn btn-success">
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
                                                         <option value="<?php echo $row_sl['id'] ?>"><?php echo $row_sl['name'] ?></option>
                                                         <?php } } ?>
                                     </select>
                                </div>
                              </div>
                              
                             
                              
                              <div class="control-group" style="display:none;">
                                <label class="control-label">List Type</label>
                                <div class="controls">
                                      <select name="list_type" id="list_type" required style="width:220px;">
                                         <option value="LIST1">LIST 1</option>
                                         <option value="LIST2">LIST 2</option>
                                      </select>
                                </div>
                              </div>
                              
                              <div class="control-group" style="display:none;">
                                <label class="control-label">No. of Seats</label>
                                <div class="controls">
                                      <input type="text" name="no_seat" id="no_seat" class="span2" value="235" />
                                </div>
                              </div>
                              
                              <div class="form-actions">
                                
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
  				</div>
                
                
                <div class="container-fluid"><hr>
                    
                    <div class="row-fluid" id="round_title"> 
                         	<h3>Click Start</h3>
                    </div>
                    
                    
                    <div class="row-fluid">
                      <div class="span4" id="list_1" style="display:none;">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5 id="round_txt_1">List 1</h5>
                          </div>
                          
                          <div id="loading_image_1">
                              
                          </div>
                          
                          <div class="widget-content nopadding">
                                <table class="table table-bordered data-table1" id="list_table_1">
                                  <thead>
                                    <tr>
                                      <th width="40px;">Sl. No.</th>
                                      <th>Form No.</th>
                                      <th>Candidate Name</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                       
                                    
                                  </tbody>
                                </table>
                             </div>
                        </div>
                      </div>
                      
                      <div class="span4" id="list_2" style="display:none;">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5 id="round_txt_2">List 2</h5>
                          </div>
                          <div id="loading_image_2">
                              
                          </div>
                          <div class="widget-content nopadding">
                                <table class="table table-bordered data-table1" id="list_table_2">
                                  <thead>
                                    <tr>
                                      <th width="40px;">Sl. No.</th>
                                      <th>Form No.</th>
                                      <th>Candidate Name</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                       
                                    
                                  </tbody>
                                </table>
                             </div>
                        </div>
                      </div>
                      
                      <div class="span4" id="final_list" style="display:none;">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5 id="round_txt_3">Final</h5>
                          </div>
                          <div id="loading_image_3">
                              
                          </div>
                          <div class="widget-content nopadding" id="final_round_txt">
                                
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