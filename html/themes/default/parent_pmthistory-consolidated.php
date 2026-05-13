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
?>



<?php if($action_type == 'view') { ?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Payment History
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo WB_URL.'dashboard' ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Payment History</a></li>
      </ol>
    </section>
    
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Payment History
              </h3>
            </div>
            <!-- /.box-header -->
            
            <div class="box-body">
            
  <table id="example1" class="table table-bordered table-striped">          
            
    
    
                <thead>
                <tr>
                  <th>Mode</th>
                  <th>Date</th>
                  <th>Receipt No.</th>
                  <th>Ref. No.</th>
                  <th>Amount</th>
                  <th>Print</th>
                </tr>
                </thead>
                <tbody>
    
    <?php
	$cnt=1;
	get_student_feercv($fin_year, $student_id);
	while($row_fr = mysqli_fetch_array($getstudentfeercv)) {
	?>
    
    <tr>
      <td>
          <?php
		     if($row_fr['receipt_mode'] == 'ON')
			 {
				 echo 'ONLINE';
			 }
			 else
			 {
				 echo 'OFFLINE';
			 }
		  ?>
      </td>
      <td><?php echo date('d M Y H:i A', strtotime($row_fr['tr_date'])); ?></td>
      <td><?php echo $row_fr['receipt_no']; ?></td>
      <td><?php echo $row_fr['ref_no']; ?></td>
      <td><?php echo $row_fr['received_amount']; ?></td>
      <td>
      <a target="_blank" href="<?php echo WB_URL.'print_feereceipt?q=view&token='.$_SESSION['parentTokens'].'&req='.urlencode(base64_encode($row_fr['id'])); ?>">Print</a>
     </td>
      

    </tr>
    
    <?php $cnt++; } ?>
    
            
                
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