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
?>


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
	$("#admission_no").keyup(function() {
        var admission_no = $(this).val();
		var fin_year = $('#fin_year').val();
		if(admission_no.length>=5)
		{
		var divResult = $('#div_feercv_dtls'); 
		
			var UrlToPass = 'action=get_fee_rcv_details&fin_year='+fin_year+'&admission_no='+admission_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
		var divResult1 = $('#div_due_fees'); 
		divResult1.html('Loading..');
			var UrlToPass1 = 'action=get_student_fees_accumulate&fin_year='+fin_year+'&admission_no='+admission_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass1,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult1.html(responseText);
			}
			}); 
			
	   var divResult2 = $('#div_paid_fees'); 
		divResult2.html('Loading..');
			var UrlToPass2 = 'action=get_previous_paid_fees&fin_year='+fin_year+'&admission_no='+admission_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass2,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult2.html(responseText);
			}
			}); 			
		
		
		var divResult3 = $('#div_refund_fees'); 
		divResult3.html('Loading..');
			var UrlToPass3 = 'action=get_refund_fees&fin_year='+fin_year+'&admission_no='+admission_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass3,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult3.html(responseText);
			}
			}); 
						
		}
		
    });
	
	
	$(document).on('click', '.openpopup', function() {
		var admission_no = $('#admission_no').val();
		var fin_year = $('#fin_year').val();
		var month_code = $(this).attr('id');
		var divResult = $('#modal-content'); 
		divResult.html('Working on it...');
		
			var UrlToPass = 'action=get_student_fees_breakup&fin_year='+fin_year+'&admission_no='+admission_no+'&month_code='+month_code;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
			$('#myModal').show();
	   
	});
	
	$(document).on('click', '.close', function() {
			
			$('#myModal').hide();
	   
	});
	
	$(document).on('change', '#r_mode', function() {
		   var r_mode = $(this).val();
		   
		   if(r_mode == "OFF")
		   {
			   $('#div_invoiceid').hide();
		   }
		   else
		   {
			   $('#div_invoiceid').show();
		   }
	 });
	 

  $("#basic_form").submit(function(e) {
	  
	  $('button[type=submit], input[type=submit]').html('Processing...'); 
	  $('button[type=submit], input[type=submit]').prop('disabled',true);
	  
	  var btn_val = $('button[type=submit], input[type=submit]').val();
	   
	   
	    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-striped active"><div class="bar" style="width: 60%;"></div></div>');
			
			var url = "<?php echo WB_URL.'users/WmanageNotification/' ?>"; // the script where you handle the form input.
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
							
							$('button[type=submit], input[type=submit]').prop('disabled',false);
							
							if(btn_val == 'Update') {
							    setTimeout(function() {
    											window.location.replace(url+'w_notification?q=view');
    							}, 1000);
							}
							else
							{
    							setTimeout(function() {
    											window.location.replace(url+'w_notification?q=add');
    							}, 1000);
							}
							
					   }
					   else
					   {
							ResponsePanel.html(data);
							$('button[type=submit], input[type=submit]').val('Submit');
							$('button[type=submit], input[type=submit]').prop('disabled',false);
					   }
				   }
				 });
		
			e.preventDefault(); // avoid to execute the actual submit of the form.
	   
	   
	   
	});	
	

		
	
});
</script>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="#" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>News & Notification</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Notification</h5>
                                
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'w_notification?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Date</th>
                                      <th>Title</th>
                                      <th>URL</th>
                                     
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_W_Notification();
									 while($row = mysqli_fetch_array($get_wnotification)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo date('d-m-Y', strtotime($row['date'])); ?></td>
                                      <td><?php echo $row['title']; ?></td>
                                      <td><?php echo $row['url']; ?></td>
                                      
                                      <td width="100px;"><a href="<?php echo WB_URL.'w_notification?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/WmanageNotification/Delete_Notification/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
                                    </tr>
                                  <?php
								     $cnt++;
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
             
            
            <?php if($action_type == 'add') {
            $t_date_dmy = date('d-m-Y');
            ?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Add Notification </h5>
                            
                            <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'w_notification?q=view' ?>" class="btn btn-warning">View</a>
                           
                          </div>
                          <div class="widget-content nopadding">
                               <div id="response_txt"></div>
                               
                            <form class="form-horizontal"  enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/WmanageNotification/' ?>" id="basic_form" name="basic_form">
                            <input type="hidden" name="action" value="Add_Notification">
                              
                              <div class="control-group">
                                <label class="control-label">Date</label>
                                <div class="controls">
                                  <input type="text"  data-date="<?php echo $t_date_dmy; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $t_date_dmy; ?>" class="datepicker span2" name="date" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Title</label>
                                <div class="controls">
                                  <input type="text" name="title" id="title" class="span6 m-wrap" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Description</label>
                                <div class="controls">
                                    <textarea name="descr" class="span6 m-wrap"></textarea>
                                  
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">URL</label>
                                <div class="controls">
                                  <input type="text" name="w_url" id="w_url" class="span6 m-wrap">
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">File</label>
                                <div class="controls">
                                  <input type="file" class="span8" name="wfile" id="wfile"  />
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
			  get_w_notification_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Notification</h5>
                          </div>
                          <div class="widget-content nopadding">
                               <div id="response_txt"></div>
                               
                            <form class="form-horizontal"  enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/WmanageNotification/' ?>" id="basic_form" name="basic_form">
                            <input type="hidden" name="action" value="Edit_Notification">
                            <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              <div class="control-group">
                                <label class="control-label">Date</label>
                                <div class="controls">
                                  <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($date)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($date)); ?>" class="datepicker span2" name="date" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Title</label>
                                <div class="controls">
                                  <input type="text" name="title" id="title" class="span6 m-wrap" value="<?php echo $title; ?>" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Description</label>
                                <div class="controls">
                                    <textarea name="descr" class="span6 m-wrap"><?php echo $descr; ?></textarea>
                                  
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">URL</label>
                                <div class="controls">
                                  <input type="text" name="w_url" id="w_url" value="<?php echo $url; ?>" class="span6 m-wrap">
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">File</label>
                                <div class="controls">
                                  <?php
                                    if(!empty($images))
                                    {
                                  ?>
                                  <img style="max-width:200px;" src="<?php echo WB_INC_URL.'images/wimages/'.$images ; ?>">
                                  <br>
                                     <a style="display:inline-block;padding:5px 20px;border:1px solid #ccc;background:#f00; color:#fff; border-radius:4px;" href="<?php echo WB_URL.'users/WmanageNotification/Delete_Notification_File/'.$tid; ?>">Delete File</a>
                                  <?php } else { ?>
                                    <input type="file" class="span8" name="wfile" id="wfile"  />
                                  <?php } ?>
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
<?php 
get_index_footer();
?>