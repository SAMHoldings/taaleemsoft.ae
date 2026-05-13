<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='view_images' && $action_type !=='add_images' && $action_type !=='edit'){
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
			
			var url = "<?php echo WB_URL.'users/WmanageGallery/' ?>"; // the script where you handle the form input.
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
    											window.location.replace(url+'w_gallery?q=view');
    							}, 1000);
							}
							else
							{
    							setTimeout(function() {
    											window.location.replace(url+'w_gallery?q=add');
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
    <h1>Gallery</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Gallery</h5>
                                
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'w_gallery?q=add' ?>" class="btn btn-warning">Add Category</a>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      
                                      <th>Category Name</th>
                                      
                                      <th>Images</th>
                                      <th>Images</th>
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     getgallerycatg();
									 while($row = mysqli_fetch_array($getgallerycatg)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                        
                                      <td width="100px;"><a href="<?php echo WB_URL.'w_gallery?q=view_images&req='.$row['id']; ?>" class="btn btn-primary btn-mini">View</a></td>
                                        
                                      <td width="100px;"><a href="<?php echo WB_URL.'w_gallery?q=add_images&req='.$row['id']; ?>" class="btn btn-warning btn-mini">Add</a></td>
                                      
                                      <td width="100px;"><a href="<?php echo WB_URL.'w_gallery?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/WmanageGallery/Delete_Gallery/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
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
                            <h5>Add Gallery Category</h5>
                            
                            <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'w_gallery?q=view' ?>" class="btn btn-warning">View</a>
                           
                          </div>
                          <div class="widget-content nopadding">
                               <div id="response_txt"></div>
                               
                            <form class="form-horizontal"  enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/WmanageGallery/' ?>" id="basic_form" name="basic_form">
                            <input type="hidden" name="action" value="Add_Gallery_Category">
                              
                         
                              
                              <div class="control-group">
                                <label class="control-label">Category Name</label>
                                <div class="controls">
                                  <input type="text" name="title" id="title" class="span6 m-wrap" required>
                                </div>
                              </div>
                              
                              
                               <div class="control-group">
                                <label class="control-label">Image</label>
                                <div class="controls">
                                  <input type="file" class="span8" name="images" id="images" />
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
    
          
           <?php if($action_type == 'add_images') {
            $t_date_dmy = date('d-m-Y');
             $tid = $_REQUEST['req'];
            getGallerycatgDetails($tid);
            ?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Add Images </h5>
                            
                            <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'w_gallery?q=view' ?>" class="btn btn-warning">View</a>
                           
                          </div>
                          <div class="widget-content nopadding">
                               <div id="response_txt"></div>
                               
                            <form class="form-horizontal"  enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/WmanageGallery/' ?>" id="basic_form1" name="basic_form">
                            <input type="hidden" name="action" value="Add_Gallery_Image">
                              <input type="hidden" name="category" value="<?php echo $tid; ?>">
                            
                              
                              <div class="control-group">
                                <label class="control-label">Category</label>
                                <div class="controls">
                                  <input type="text" name="title" id="title" class="span6 m-wrap" value="<?php echo $catg_name; ?>"  readonly required>
                                </div>
                              </div>
                              
                              
                              <div class="control-group">
                                <label class="control-label">Images</label>
                                <div class="controls">
                                  <input type="file" class="span8" name="images[]" id="images" multiple />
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
          
           <?php if($action_type == 'view_images') {
            $t_date_dmy = date('d-m-Y');
             $tid = $_REQUEST['req'];
            getGallerycatgDetails($tid);
            ?>
               
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Gallery - <?php echo $catg_name; ?></h5>
                                
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'w_gallery?q=add_images&req='.$tid; ?>" class="btn btn-warning">Add Image</a>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      
                                      <th>Image</th>
                                      
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     getGallery_oncatg($tid);
									 while($row = mysqli_fetch_array($getgallery)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td>
                                      <img style="width:125px;" src="<?php echo WB_UPLOAD_PICS_URL_WEB.''.$row['images']; ?>" />
                                      </td>
                                      
                                      <td width="100px;"><a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/WmanageGallery/Delete_Gallery_Image/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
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
          
          <?php if($action_type == 'edit') {
			  $tid = $_REQUEST['edit'];
			  getGallerycatgDetails($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Category</h5>
                          </div>
                          <div class="widget-content nopadding">
                               <div id="response_txt"></div>
                               
                            <form class="form-horizontal"  enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/WmanageGallery/' ?>" id="basic_form" name="basic_form">
                            <input type="hidden" name="action" value="Edit_Gallery_Category">
                            <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                       
                              
                              <div class="control-group">
                                <label class="control-label">Category Name</label>
                                <div class="controls">
                                  <input type="text" name="title" id="title" class="span6 m-wrap" value="<?php echo $catg_name; ?>" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Image</label>
                                <div class="controls">
                                  <?php
                                    if(!empty($catg_image))
                                    {
                                  ?>
                                     <a href="<?php echo WB_URL.'users/WmanageGallery/Delete_Gallery_Category_Image/'.$tid; ?>">Delete</a>
                                  <?php } else { ?>
                                    <input type="file" class="span8" name="images" id="images"  />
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
          
          
          <?php if($action_type == 'edit123') {
			  $tid = $_REQUEST['edit'];
			  getGallerycatgDetails($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Gallery</h5>
                          </div>
                          <div class="widget-content nopadding">
                               <div id="response_txt"></div>
                               
                            <form class="form-horizontal"  enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/WmanageGallery/' ?>" id="basic_form" name="basic_form">
                            <input type="hidden" name="action" value="Edit_Gallery">
                            <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                       
                              
                              <div class="control-group">
                                <label class="control-label">Category Name</label>
                                <div class="controls">
                                  <input type="text" name="title" id="title" class="span6 m-wrap" value="<?php echo $w_title; ?>" required>
                                </div>
                              </div>
                              
                           
                              <div class="control-group">
                                <label class="control-label">File</label>
                                <div class="controls">
                                  <?php
                                    if(!empty($w_images))
                                    {
                                  ?>
                                     <a href="<?php echo WB_URL.'users/WmanageGallery/Delete_Gallery_File/'.$tid; ?>">Delete File</a>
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