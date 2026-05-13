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

get_fin_year();

$student_id = $_SESSION['student_id'];
get_student_details($student_id);
?>

<?php if($action_type == 'view') { ?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
         Home Work
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo WB_URL.'dashboard' ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Home Work</a></li>
      </ol>
    </section>
    
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Home Work
              </h3>
            </div>
            
            
            <!-- /.box-header -->
            
            <div class="box-body">
            
  <table id="example1" class="table table-bordered table-striped">          
            
                <thead>
                <tr>
                  <th width="100px;">Sl. No.</th>
                  <th width="160px;">Date</th>
                  <th>Home Work</th>
                </tr>
                </thead>
                <tbody>
                
                <?php /*?><?php
				     $cnt=1;
					 get_student_sms($mobile_no);
					 while($row_s = mysqli_fetch_array($getstudentsms)) {
				?>
                    <tr>
                      <td><?php echo $cnt; ?></td>
                      <td><?php echo date('d-m-Y', strtotime($row_s['t_date'])); ?></td>
                      <td><?php echo $row_s['message']; ?></td>
                    </tr>
                    
               <?php $cnt++; } ?><?php */?>
    
            </tbody>
                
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
    
</div>					

<?php } ?>

<?php
get_p_footer();
?>