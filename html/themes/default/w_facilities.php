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
  
  $("#deleteimg").click(function() {
		
    var tid = $('#tid').val();
   
		var UrlToPass = '';
		$.ajax({ 
		type : 'POST',
		data : UrlToPass,
		url  : '<?php echo WB_URL.'users/WmanageFacilities/Delete_Facilities_Image/'; ?>'+tid,
		success: function(responseText){ 
		
		   var res_txt = responseText.trim();
		   var result = res_txt.split('|');
		   if(result[0] == 'SUCCESS')
		   {
		        $('#dv_old_img').hide();
			    $('#dv_img').show();
		   }
		}
		});
 });

 $("#basic_form").submit(function(e) {
	  
	  $('button[type=submit], input[type=submit]').html('Processing...'); 
	  $('button[type=submit], input[type=submit]').prop('disabled',true);
	  
	  var btn_val = $('button[type=submit], input[type=submit]').val();
	   
	   
	    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-striped active"><div class="bar" style="width: 60%;"></div></div>');
			
			var url = "<?php echo WB_URL.'users/WmanageFacilities/' ?>"; // the script where you handle the form input.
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
    											window.location.replace(url+'w_facilities?q=view');
    							}, 1000);
							}
							else
							{
    							setTimeout(function() {
    											window.location.replace(url+'w_facilities?q=add');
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

function preview_image() 
{
	 var total_file=document.getElementById("image").files.length;
	 for(var i=0;i<total_file;i++)
	 {
	  $('#image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
	 }
}
</script>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="#" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Facilities & Infrastructure</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Facilities</h5>
                                
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'w_facilities?q=add' ?>" class="btn btn-warning">Add New</a>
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
								     getFacilities();
									 while($row = mysqli_fetch_array($getfacilities)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>

                                      <td><?php echo $row['heading']; ?></td>
                                      < <td>
                                      <img style="width:200px;" src="<?php echo WB_UPLOAD_PICS_URL_WEB.''.$row['images']; ?>" />
                                      </td>
                                      
                                      <td width="100px;">
                                         <a href="<?php echo WB_URL.'w_facilities?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a> 
                                          <br/>
                                           <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/WmanageFacilities/Delete_Facilities/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a>
                                           </td>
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
                            <h5>Add Facilities </h5>
                            <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'w_facilities?q=view' ?>" class="btn btn-warning">View</a>
                          </div>
                          <div class="widget-content nopadding">
                            <div id="response_txt"></div>
                               
                            <form class="form-horizontal"  enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/WmanageFacilities/' ?>" id="basic_form" name="basic_form">
                            <input type="hidden" name="action" value="Add_Facilities">

                              <div class="control-group">
                                <label class="control-label">Title</label>
                                <div class="controls">
                                  <input type="text" name="title" id="title" class="span6 m-wrap" required>
                                </div>
                              </div>
                              
                              
                              <div class="control-group">
                                <label class="control-label">Image</label>
                                <div class="controls">
                                  <input type="file" class="span4" name="image" id="image" onchange="preview_image();"  />
                                  <div id="image_preview"></div>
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
			  getFacilitiesDetails($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Facilities</h5>
                          </div>
                          <div class="widget-content nopadding">
                               <div id="response_txt"></div>
                               
                            <form class="form-horizontal"  enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/WmanageFacilities/' ?>" id="basic_form" name="basic_form">
                            <input type="hidden" name="action" value="Edit_Facilities">
                            <input type="hidden" name="tid" id="tid" value="<?php echo $tid; ?>">
                              
                    

                              <div class="control-group">
                                <label class="control-label">Title</label>
                                <div class="controls">
                                  <input type="text" name="title" id="title" class="span6 m-wrap" value="<?php echo $facil_heading; ?>" required>
                                </div>
                              </div>
                             
                           
                              
                              <div class="control-group">
                                <label class="control-label">Image</label>
                                <div class="controls">
                                  <?php
                                  $img_css = "";
                                    if(!empty($facil_images))
                                    {
                                        $img_css = "display:none";
                                  ?>
                                   <div  id="dv_old_img" style="float: left; text-align:center">
                                     <img style="width:180px;" src="<?php echo WB_UPLOAD_PICS_URL_WEB.''.$facil_images; ?>" />
                                     <input type="hidden" name="oldimage" id="oldimage" value="<?php echo $facil_images; ?>" />
                                     <br/>
                                     <a id="deleteimg" onclick="return confirm('Are you sure you want to delete?')" href="javascript:void(0)">Delete</a>
                                  </div>     
                                  <?php } ?>
                                    
                                
                                    <div id="dv_img" style="<?php echo $img_css; ?>">
                                        <input type="file" class="span8" name="image" id="image" onchange="preview_image();"  />
                                        <div id="image_preview"></div>
                                    </div>
                                    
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