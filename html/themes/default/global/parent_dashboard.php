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
<style>
.small-box .icon
{
	font-size:55px !important;
}

.small-box h3
{
	margin-bottom:2px !important;
	font-size: 20px !important;
}

.small-box p
{
	margin-bottom:0px  !important;
}

.small-box>.inner {
    padding: 2px !important;
	padding-left:5px !important;
}
</style>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Dashboard 
        <small>Control panel</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
      <style>
	    .col-xs-6 .bg-yellow-p
		{
			background-color:#f39c12;
		}
		
		.col-xs-6 .bg-aqua-p
		{
			background-color:#00c0ef;
		}
	  </style>
       
       <?php if($_SESSION['student_category'] != '12') { ?>
       
        <div class="col-lg-3 col-xs-6">
          
          <div class="small-box bg-yellow">
          <a href="<?php echo WB_URL; ?>parent_feepayment?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-yellow-p" style="font-size:18px; position:relative; color:#000; margin-left: 10px; ">Pay Fee1</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-bag"></i>
            </div>
            <a href="<?php echo WB_URL; ?>parent_feepayment?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </a>  
          </div>
        
        </div>
        
        
        <?php /*?><div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
          <a href="<?php echo WB_URL; ?>parent_feepayment?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#000; margin-left: 10px; ">Payment History</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="<?php echo WB_URL; ?>parent_pmthistory?q=view&token=<?php echo $_SESSION['parentTokens'] ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </a>  
          </div>
        </div><?php */?>
        
        
        <?php } ?>
        
        <?php if($std_id == "28") { ?>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
          <a href="<?php echo WB_URL; ?>s_cicse?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#000; margin-left: 10px; ">Verification of details for ISC/ICSE 2021</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="<?php echo WB_URL; ?>s_cicse?q=accept&token=<?php echo $_SESSION['parentTokens'] ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </a>  
          </div>
        </div>
        <?php
		}
		?>
        
        <div class="col-md-3">
            
           
          <!-- small box -->
          <?php /*?><?php if($std_id == "28" || $std_id == "30") { ?>
          <div class="small-box bg-green">
          <a href="<?php echo WB_URL; ?>parent_bankdetails?q=view&token=<?php echo $_SESSION['parentTokens']; ?>">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p class="bg-aqua-p" style="font-size:18px; position:relative; color:#000; margin-left: 10px; ">Update Bank Details</p>
            </div>
            <div class="icon" style="z-index:9999">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="<?php echo WB_URL; ?>parent_bankdetails?q=view&token=<?php echo $_SESSION['parentTokens'] ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </a>  
          </div>
          
          <?php
		  }
		  ?><?php */?>
            
            <div class="box box-default">
            <div class="box-header with-border">
              <h3 class="box-title">Details</h3>
            </div>
            <!-- /.box-header -->
            
            <!-- /.box-body -->
            <div class="box-footer no-padding">
                  <ul class="nav nav-pills nav-stacked">
                    <li><a href="#">Admission No. : <span class="text-blue"><?php echo $_SESSION['admission_no']; ?></span></a>
                    </li>
                    <li><a href="#">Student's Name : <span class="text-blue"><?php echo $student_name; ?></span></a>
                    </li>
                    <li><a href="#">Class : <span class="text-blue"><?php echo $std_name; ?></span>, Section : 
                      <span class="text-blue"><?php echo $section_name; ?></span></a>
                    </li>
                    
                  </ul>
                </div>
            <!-- /.footer -->
          </div>
           
        </div>
        
        
        
        
        <div class="col-md-3">
            
           
            
            <!-- /.box-body -->
                  <div class="box-footer no-padding">
                  <ul class="nav nav-pills nav-stacked">
                    <img src="<?php echo WB_UPLOAD_PICS_URL.''.$photo; ?>" style="width:100%;" class="" alt="User Image">
                  </ul>
                </div>
            <!-- /.footer -->
         
           
        </div>
        
        
        
       
        
      </div>
      <!-- /.row -->
    </section>
    <?php if($_SESSION['student_category'] != '12') { ?>
    <section class="col-lg-12 connectedSortable">

          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Payment History</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
  
            <div class="box-body">
              <div class="table-responsive">
                <table class="table no-margin">
                    
    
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
	get_student_feercv($student_finyear, $student_id);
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
      <a target="_blank" href="<?php echo WB_URL.'print_feereceipt?q=view&token='.$_SESSION['parentTokens'].'&req='.urlencode(base64_encode($row_fr['id'])); ?>"  class="btn btn-primary btn-mini">Print</a>
     </td>
      

    </tr>
    
    <?php $cnt++; } ?>
    
            
                </table>
              </div>
              
            </div>
      
       
          </div>
          
        </section>  
      <?php } ?>
      
  </div>
  <!-- /.content-wrapper -->

  
<?php 
get_p_footer();
?>
