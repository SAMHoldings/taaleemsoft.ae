<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='link'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
?>
<style>
.gradeX a{
	padding:0px 0px;
	width:40px;
	}
</style>
<style>
@media
	only screen and (max-width: 760px),
	(min-device-width: 768px) and (max-device-width: 1024px)  {

		
		label{
			float:left;
			}
		.dataTables_filter{
			float:left;
			margin-left: 0px;
    		margin-top: 16px;
			border-radius:0px;
			}
		.dataTables_length{
			float:none;
			display:inline-block;
			text-align:center;
			width:100%;
			margin:0px;
			margin-top:10px;
			margin-bottom:40px;
			}
		.dataTables_length label{
			float:none !important;
			padding-right:0px;
			display:inline-block;
			text-align:center;
			}
		.dataTables_filter{
			position:absolute;
			top:66px !important;
			width:100%;
			float:none;
			display:inline-block;
			text-align:center;
			}
		.dataTables_filter label{
			width:100%;
			float:none;
			display:inline-block;
			text-align:center;
			}
	}
@media
	only screen and (max-width:767px){
			#header h1{
				float:left;
				padding-left:10px;
				margin:0;
				width:200px;
				left:5px;
				}
			#user-nav{
				position:absolute;
				right:1%;
				top:8px;
				width:100px;
				left:auto;
				background:none;
				}
			#user-nav > ul{
				margin:0;
				margin-left:0 !important;
				background:none;
				float:right !important;
				}
			#user-nav > ul > li{
				border:1px solid #2e363f;
				border-left:1px solid #2e363f;
				border-right:1px solid #2e363f;
				float:right;
				}
			#user-nav > ul > li > a {
				padding: 2px 0px;
				display: block;
				font-size: 11px;
				width: 40px;
				text-align: center;
}
			.dataTables_filter input{
				width:150px;
				}
			#sidebar{
				top:38.8px;
				}
			
	}
@media (max-width: 480px){
#sidebar {
    top: -30px;
}
.dataTables_length label{
	float:left;
	}

#user-nav > ul >{
	margin:0;
	margin-left:0 !important;
	background:none !important;
	float:right;
	}
.dataTables_filter{
	position:absolute;
	top:0;
	}
}

	</style>
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Subject Item</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Subject Item</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'subject_item?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Subject Group</th>
                                      <th>Name</th>
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_subject_item();
									 while($row = mysqli_fetch_array($getsubjectitem)) {
								  ?>
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><center><?php echo $row['sg_name']; ?></td>
                                      <td><center><?php echo $row['name']; ?></td>
                                      <td width="100px;"><a href="<?php echo WB_URL.'subject_item?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageSubjectItem/Delete_SubjectItem/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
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
             
            
            <?php if($action_type == 'add') { ?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Add Subject Item</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageSubjectItem/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_SubjectItem">
                              
                              <div class="control-group">
                                <label class="control-label">Subject Group</label>
                                <div class="controls">
                                   <select name="sub_group" style="width:220px;" required>
										<?php
                                          get_subject_group();
                                          while($row_sg = mysqli_fetch_array($getsubjectgroup)) {
                                        ?>
                                     <option value="<?php echo $row_sg['id'] ?>"><?php echo $row_sg['name']; ?></option>
                                     <?php } ?>
                                   </select>
                                </div>
                              </div>
                            
                              <div class="control-group">
                                <label class="control-label">Name</label>
                                <div class="controls">
                                  <input type="text" name="name" id="name" required>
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
			  get_subject_item_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Subject Item</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageSubjectItem/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_SubjectItem">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              <input type="hidden" name="old_name" value="<?php echo $subject_item_name; ?>">
                              
                              <div class="control-group">
                                <label class="control-label">Subject Group</label>
                                <div class="controls">
                                   <select name="sub_group" style="width:220px;" required>
										<?php
                                          get_subject_group();
                                          while($row_sg = mysqli_fetch_array($getsubjectgroup)) {
                                        ?>
                                     <option value="<?php echo $row_sg['id'] ?>"  <?php if($row_sg['id'] == $subject_group_id) { echo 'selected="selected"'; } ?>><?php echo $row_sg['name']; ?></option>
                                     <?php } ?>
                                   </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Name</label>
                                <div class="controls">
                                  <input type="text" name="name" id="name" required value="<?php echo $subject_item_name; ?>">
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