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

get_std_details($std_id);
get_section_details($section_id);
?>

<?php if($action_type == 'view') { ?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
         Worksheets
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Worksheets</a></li>
      </ol>
    </section>
    
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Worksheets for Class <?php echo $std_name; ?> '<?php echo $section_name; ?>'
              </h3>
            </div>
            
            
            <!-- /.box-header -->
            
            <div class="box-body" style="overflow: scroll;">
            
  <table id="example1" class="table table-bordered table-striped">          
            
                <thead>
                <tr>
                  <th width="100px;">Sl. No.</th>
                  <th>Date</th>
                  <th>Subject</th>
                  <th width="160px;">View </th>
                  <th width="160px;">Answer </th>
                </tr>
                </thead>
                <tbody>
                
                <?php
				     $cnt=1;
					 getWorksheet_filter($student_finyear, $std_id, $section_id, 'All', 'All');
					 while($row_s = mysqli_fetch_array($get_worksheet)) {
				?>
                    <tr>
                      <td><?php echo $cnt; ?></td>
                      <td><?php echo date('d-m-Y', strtotime($row_s['t_date'])); ?></td>
                      <td><?php if(is_null($row_s['subjectitem_name'])) { echo 'All Subjects'; } else { echo $row_s['subjectitem_name']; } ?></td>
                      <td><a target="_blank" href="<?php echo WB_UPLOAD_PICS_URL_ASSIGNMENT.''.$row_s['a_file']; ?>">View/Download Worksheet</a></td>
                      <td>
                         <?php
						   if(strtotime($row_s['t_date']) < strtotime('-2 days')) {
							   if($row_s['ans_file'] != '')
							   {
								   ?>
                                   <a target="_blank" href="<?php echo WB_UPLOAD_PICS_URL_ASSIGNMENT.''.$row_s['ans_file']; ?>">View/Download Answer</a>
                                   <?php 
							   }
						   }
						 ?>
                      </td>
                    </tr>
                    
               <?php $cnt++; } ?>
    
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