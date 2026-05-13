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
	

  $("#basic_form").submit(function(e) {
	  
	  $('button[type=submit], input[type=submit]').html('Processing...'); 
	  $('button[type=submit], input[type=submit]').prop('disabled',true);
	  
	  var btn_val = $('button[type=submit], input[type=submit]').val();
	   
	   
	    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-striped active"><div class="bar" style="width: 60%;"></div></div>');
			
			var url = "<?php echo WB_URL.'users/WmanageBanner/' ?>"; // the script where you handle the form input.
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
    											window.location.replace(url+'w_banner?q=view');
    							}, 1000);
							}
							else
							{
    							setTimeout(function() {
    											window.location.replace(url+'w_banner?q=add');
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
    <h1>Banner</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Banner</h5>
                                
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'w_banner?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      
                                      <th>Title</th>
                                      <th>Image</th>
                                     
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     getBanner();
									 while($row = mysqli_fetch_array($getbanner)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                         
                                      <td><?php echo $row['heading']; ?></td>
                                      <td>
                                      <img style="width:325px;" src="<?php echo WB_UPLOAD_PICS_URL_WEB.''.$row['images']; ?>" />
                                      </td>
                                      
                                      <td width="100px;">
                                          <!--<a href="<?php echo WB_URL.'w_banner?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  -->
                                          <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/WmanageBanner/Delete_Banner/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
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
                            <h5>Add Banner </h5>
                            
                            <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'w_banner?q=view' ?>" class="btn btn-warning">View</a>
                           
                          </div>
                          <div class="widget-content nopadding">
                               <div id="response_txt"></div>
                               
                            <form class="form-horizontal"  enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/WmanageBanner/' ?>" id="basic_form" name="basic_form">
                            <input type="hidden" name="action" value="Add_Banner">
                              

                              
                              <div class="control-group">
                                <label class="control-label">Title</label>
                                <div class="controls">
                                  <input type="text" name="title" id="title" class="span6 m-wrap" required>
                                </div>
                              </div>
                              
                              
                              <div class="control-group">
                                <label class="control-label">Image  (Size: 1900*700 pixels)</label>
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
			  get_w_banner_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Banner</h5>
                          </div>
                          <div class="widget-content nopadding">
                               <div id="response_txt"></div>
                               
                            <form class="form-horizontal"  enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/WmanageBanner/' ?>" id="basic_form" name="basic_form">
                            <input type="hidden" name="action" value="Edit_Banner">
                            <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              <div class="control-group">
                                <label class="control-label">Date</label>
                                <div class="controls">
                                  <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($w_date)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($w_date)); ?>" class="datepicker span2" name="date" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Title</label>
                                <div class="controls">
                                  <input type="text" name="title" id="title" class="span6 m-wrap" value="<?php echo $w_title; ?>" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Description</label>
                                <div class="controls">
                                    <textarea name="descr" class="span6 m-wrap"><?php echo $w_descr; ?></textarea>
                                  
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">URL</label>
                                <div class="controls">
                                  <input type="text" name="w_url" id="w_url" value="<?php echo $w_url; ?>" class="span6 m-wrap">
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">File</label>
                                <div class="controls">
                                  <?php
                                    if(!empty($w_images))
                                    {
                                  ?>
                                     <a href="<?php echo WB_URL.'users/WmanageBanner/Delete_Banner_File/'.$tid; ?>">Delete File</a>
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