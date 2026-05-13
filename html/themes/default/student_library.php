<?php
get_p_header();
get_p_sidebar();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='dashboard'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

$student_id = $_SESSION['student_id'];
get_student_details($student_id);
?>


<?php if($action_type == 'view') { ?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Library
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Library</a></li>
      </ol>
    </section>
    
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Issued/Returned Book List
              </h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
            <table id="example11" class="table table-bordered table-striped">          
                <thead>
                <tr>
                      <th>Sl. No.</th>
                     
                      <th>Issue Date</th>
                      <th>Prop. Return Date</th>
                      <th>Book</th>
                      <th>Status</th>
                </tr>
                </thead>
                <tbody>
                
                <?php
                     $cnt++;
				     get_book_issue_student($admission_no, $var1, $var2);
				     while($row = mysqli_fetch_array($getbookissuestudent)) {
				?>
				
				
                    <tr>
                          <td width="70px;"><center><?php echo $cnt ?></center></td>
                          
                          <td><?php echo date('d-m-Y', strtotime($row['issue_date'])); ?></td>
                          <td><?php echo date('d-m-Y', strtotime($row['prop_return_date'])); ?></td>
                            
                          <td><?php echo $row['book_title']; ?></td>
                            
                          <td>
    					  <?php
    					  if($row['status'] == "I") {
    						  echo '<span class="label label-warning">Issued</span>';
    					  }
    					  else if($row['status'] == "R") {
    						  echo '<span class="label label-success">Returned</span>';
    						  echo '('.date('d-m-Y', strtotime($row['return_date'])).')';
    					  }
    					  else if($row['status'] == "L") {
    						  echo '<span class="label label-danger">Lost</span>';
    						  echo '(Fine - '.$row['lost_fine'].')';
    					  }
    					  ?>
                          </td>
                    </tr>
                    
               <?php } ?>
    </tbody>
            </table>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
      </div>
    </section>
    <!-- /.content -->
    
</div>					

<?php } ?>

<?php
get_p_footer();
?>