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
         Zoom Link
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Zoom Link</a></li>
      </ol>
    </section>
    
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Zoom Link for Class <?php echo $std_name; ?> '<?php echo $section_name; ?>'
              </h3>
            </div>
            
            
            <!-- /.box-header -->
            
            <div class="box-body" style="overflow: scroll;">
            
  <table id="example1" class="table table-bordered table-striped">          
            
                <thead>
                <tr>
                  <th width="100px;">Sl. No.</th>
                  <th>Date</th>
                  <th>Remarks</th>
                 
                  <th width="160px;">Link </th>
                 
                </tr>
                </thead>
                <tbody>
                
                <?php
				     $cnt=1;
					 getZLink_filter_student($student_finyear, $std_id, $section_id, 'All', date('Y-m-d'));
					 while($row_s = mysqli_fetch_array($get_zlink)) {
				?>
                    <tr>
                      <td><?php echo $cnt; ?></td>
                      <td><?php echo date('d-m-Y', strtotime($row_s['s_date'])); ?></td>
                      <td><?php echo $row_s['remarks']; ?></td>
                     
                      
                      <td><a target="_blank" href="<?php echo $row_s['link_url']; ?>">Open Link</a></td>
                 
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