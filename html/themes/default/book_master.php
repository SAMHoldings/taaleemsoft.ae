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
    <h1>Book Master</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>View Books</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'book_master?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Book ID</th>
                                      <th>Category</th>
                                      <th>Title</th>
                                      <th>Author</th>
                                      <th>ISBN</th>
                                      <th>Date Released</th>
                                      <th>Price</th>
                                      <th width="60px;">Print</th>
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_book_master();
									 while($row = mysqli_fetch_array($getbookmaster)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['book_id']; ?></td>
                                      <td><?php echo $row['category_name']; ?></td>
                                      <td><?php echo $row['title']; ?></td>
                                      <td><?php echo $row['author']; ?></td>
                                      <td><?php echo $row['isbn']; ?></td>
                                      <td><?php echo date('d-m-Y', strtotime($row['released_date'])); ?></td>
                                      <td><?php echo $row['price']; ?></td>
                                      
                                      <td width="60px;"><a target="_blank" href="<?php echo WB_URL.'print_book_barcode?q=print&req='.$row['id']; ?>" class="btn btn-primary btn-mini">Print</a></td>
                                      <td width="100px;"><a href="<?php echo WB_URL.'book_master?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageBookMaster/Delete_BookMaster/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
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
                            <h5>Add Book</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageBookMaster/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_BookMaster">
                              <?php
							  getBookId();
							  ?>
                              <div class="control-group">
                                <label class="control-label">Book Id</label>
                                <div class="controls">
                                  <input type="text" readonly="readonly" name="book_id" id="book_id" required value="<?php echo $auto_book_idno; ?>" />
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Book Category</label>
                                <div class="controls">
                                   <select name="book_category" id="book_category" required style="width:220px;">
                                         <option value="" selected="selected">--- Select One ---</option>
                                        <?php
                                          get_book_category();
                                          while($row_b = mysqli_fetch_array($getbookcategory)) {
                                        ?>
                                         <option value="<?php echo $row_b['id'] ?>"><?php echo $row_b['name'] ?></option>
                                         <?php } ?>
                                    </select>
                                </div>
                              </div>
                              
                              
                              <div class="control-group">
                                <label class="control-label">Book Title</label>
                                <div class="controls">
                                  <input type="text" name="name" class="span5" id="name" required>
                                </div>
                              </div>
                              
                              
                              <div class="control-group">
                                <label class="control-label">Author</label>
                                <div class="controls">
                                  <input type="text" name="author_name" id="author_name" required>
                                </div>
                              </div>
                              
                              
                              <div class="control-group">
                                <label class="control-label">ISBN</label>
                                <div class="controls">
                                  <input type="text" name="isbn" id="isbn" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Date Released</label>
                                <div class="controls">
                                   <input type="text"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker" name="released_date" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Price</label>
                                <div class="controls">
                                  <input type="text" name="price" id="price" required>
                                </div>
                              </div>
                              
                               <div class="control-group">
                                <label class="control-label">Description</label>
                                <div class="controls">
                                  <textarea name="description" style="width:220px;"></textarea>
                                </div>
                              </div>
                              
                              <div class="form-actions">
                                <input type="submit" value="Save" class="btn btn-success">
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
			  get_book_master_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Book</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageBookMaster/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_BookMaster">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              <input type="hidden" name="old_name" value="<?php echo $bookcategory_name; ?>">
                            
                              <div class="control-group">
                                <label class="control-label">Name</label>
                                <div class="controls">
                                  <input type="text" name="name" id="name" required value="<?php echo $bookcategory_name; ?>">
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