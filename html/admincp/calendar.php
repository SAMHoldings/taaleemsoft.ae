<?php
require_once("header.php");
require_once("sidebar.php");

$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}
?>

<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Calendar
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo WB_URL.'dashboard' ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Activity</a></li>
      </ol>
    </section>
    
<?php if($action_type == 'view') { ?>
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Calendar</h3>
              <a href="<?php echo WB_URL.$adminPath.'/calendar?q=add' ?>" style="" class="btn btn-primary">Add New</a>
            </div>
            <!-- /.box-header -->
            
            <div class="box-body">
            
  <table id="example1" class="table table-bordered table-striped">
    
                <thead>
                <tr>
                   <th width="120">Sl. No.</th>
                   <th>Date</th>
                   <th>Title</th>
                   <?php /*?><th width="25">Edit</th><?php */?>
                   <?php
					   if($_SESSION['admin_auth'] == '1') {
				   ?>
                   <th width="25">Delete</th>
                   <?php } ?>
                </tr>
                </thead>
                <tbody>
                 <?php 
				 getCalendarEvents();
				 $counter = 1;
				 while($row = mysqli_fetch_array( $get_calendar_events )) {			
				 ?>
                    <tr>
                          <td><?php echo $counter; ?></td>
                          <td><?php echo date('d M Y', strtotime($row['from_date'])); ?> to <?php echo date('d M Y', strtotime($row['to_date'])); ?></td>
                          
                          <td><?php echo $row['title']; ?></td>
                          <?php /*?><td class="center"><a class="btn btn-block btn-warning" href="<?php echo WB_URL.$adminPath.'/activity?q=edit&edit='.$row['id']; ?>"><i class="fa fa-fw fa-edit"></i></a></td><?php */?>
                          <?php
						    if($_SESSION['admin_auth'] == '1') {
						  ?>
						  <td class="center"><a class="btn btn-block btn-danger" onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'conf/manageActivity/Delete_Activity/'.$row['id']; ?>"><i class="fa fa-times"></i></a></td>
                          <?php } ?>
					</tr>
						 
				<?php $counter++; } ?>         
            
                
</table>
         
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
<?php } ?>


<?php if($action_type == 'add') { ?>
    <!-- Main content -->
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Add Calendar Event
              <a href="<?php echo WB_URL.''.$adminPath.'/calendar?q=view' ?>" style="" class="btn btn-primary">View</a>
              </h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'conf/manageCalendar/' ?>" onsubmit='return validateForm()'>
             <input type="hidden" name="action" value="Add_Calendar">
             
              <div class="box-body">
              
              <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">From Date</label>
                  <div class="col-sm-3">
                    <div class="input-group date">
                      <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                      </div>
                      <input type="text" class="form-control pull-right" name="from_date" id="datepicker" value="<?php echo date('d/m/Y'); ?>">
                    </div>
                  </div>
               </div>
               
               <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">To Date</label>
                  <div class="col-sm-3">
                    <div class="input-group date">
                      <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                      </div>
                      <input type="text" class="form-control pull-right" name="to_date" id="datepicker1" value="<?php echo date('d/m/Y'); ?>">
                    </div>
                  </div>
               </div>
                
              <div class="box-body">
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Title</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control" name="title" placeholder="" required>
                  </div>
                </div>
              </div>
              
              <!-- /.box-body -->
              <div class="box-footer">
                <button type="submit" class="btn btn-info pull-right">Save</button>
              </div>
              <!-- /.box-footer -->
            </form>
          </div>
          <!-- /.box -->
        </div>
        <!--/.col (left) -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
<?php } ?>


<?php if($action_type == 'edit') { 
$tid = $_REQUEST['edit'];
getActivityDetails($tid);
?>
    <!-- Main content -->
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Edit Activity
              <a href="<?php echo WB_URL.''.$adminPath.'/activity?q=view' ?>" style="" class="btn btn-primary">View</a>
              </h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'conf/manageActivity/' ?>" onsubmit='return validateForm()'>
             <input type="hidden" name="action" value="Edit_Activity">
             <input type="hidden" name="tid" value="<?php echo $tid; ?>">
              
              <div class="box-body">
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Group</label>
                  <div class="col-sm-6">
                     <select name="activity_of" class="form-control">
                          <?php
						   if($_SESSION['admin_auth'] == '3')
				           {
							    if($_SESSION['admin_auth_for'] == "S")
								{
									?>
                                     <option value="S" <?php if($activity_of == "S") { echo 'selected="selected"'; } ?>>Senior</option>
                                    <?php
								}
								if($_SESSION['admin_auth_for'] == "J")
								{
									?>
                                     <option value="J" <?php if($activity_of == "J") { echo 'selected="selected"'; } ?>>Junior</option>
                                    <?php
								}	   
						   }
						   else
						   {
						?>
                          <option value="S" <?php if($activity_of == "S") { echo 'selected="selected"'; } ?>>Senior</option>
                          <option value="J" <?php if($activity_of == "J") { echo 'selected="selected"'; } ?>>Junior</option>
                        <?php } ?>  
                          
                     </select>
                  </div>
                </div>
              </div>
              
              <div class="box-body">
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Title</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control" name="title" placeholder="" required value="<?php echo $activity_title; ?>">
                  </div>
                </div>
              </div>
              
              <div class="box-body">
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Location</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control" name="location" placeholder="" value="<?php echo $activity_location; ?>">
                  </div>
                </div>
              </div>
              
              <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Date</label>
                  <div class="col-sm-3">
                    <div class="input-group date">
                      <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                      </div>
                      <input type="text" class="form-control pull-right" name="a_date" id="datepicker" value="<?php echo date('d/m/Y', strtotime($activity_date)); ?>">
                    </div>
                  </div>
               </div>
               
              <div class="box-body">
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">URL</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control" name="a_url" placeholder="" value="<?php echo $activity_url; ?>">
                  </div>
                </div>
              </div>
              
              <div class="box-body">
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Image</label>
                  <div class="col-sm-6">
                    <input type="file" class="form-control" name="image" placeholder="">
                    <?php if(!empty($activity_images)) { ?>
                            <img width="200" src="<?php echo WB_UPLOAD_PICS_URL_WEB.$activity_images; ?>" alt=" " class="img-responsive">
                   <?php } ?>
                  </div>
                </div>
              </div>
              
              <div class="box-body">
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Description</label>
                  <div class="col-sm-9">
                    <textarea rows="10" cols="95" name="content" id="content"><?php echo htmlspecialchars_decode($activity_content); ?></textarea>
						<script type="text/javascript">
                        //<![CDATA[
                            CKEDITOR.replace( 'content',
                                {
                        filebrowserBrowseUrl : 'https://loyolajsr.com/admincp/data/ckfinder/ckfinder.html',
                        filebrowserImageBrowseUrl : 'https://loyolajsr.com/admincp/data/ckfinder/ckfinder.html?type=Images',
                        filebrowserFlashBrowseUrl : 'https://loyolajsr.com/admincp/data/ckfinder/ckfinder.html?type=Flash',
                        filebrowserUploadUrl : '<?php echo WB_URL.'admin/data/ckfinder/core/connector/php/connector?command=QuickUpload&type=Files'; ?>',
                        filebrowserImageUploadUrl : '<?php echo WB_URL.'admin/data/ckfinder/core/connector/php/connector?command=QuickUpload&type=Images'; ?>',
                        filebrowserFlashUploadUrl : '<?php echo WB_URL.'admin/data/ckfinder/core/connector/php/connector?command=QuickUpload&type=Flash'; ?>'
                                });
                        //]]>
                        </script>
                  </div>
                </div>
              </div>
              
              <!-- /.box-body -->
              <div class="box-footer">
                <button type="submit" class="btn btn-info pull-right">Update</button>
              </div>
              <!-- /.box-footer -->
            </form>
          </div>
          <!-- /.box -->
        </div>
        <!--/.col (left) -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
<?php } ?>
    
</div>	




	
<?php
require_once("footer.php");
?>