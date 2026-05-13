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
        Payment History
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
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
            
            <?php
				
				 $s_finyear = $student_finyear;
				 $search = '';
				if(isset($_GET['search']))
				{
					$search = 'search';
					if(isset($_GET['finyear']))
					{
						$s_finyear = $_GET['finyear'];
					}
				}
		  ?>
            
            <div class="box-body">
                <div class="row">
                   <div class="col-xs-12">
                          <form class="form-horizontal" method="get" action="<?php echo WB_URL.'parent_pmthistory'; ?>" onsubmit='return validateForm()'>
                                  <input type="hidden" name="q" value="view" />
                                  <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                                  <div class="box-body">
                    
                                <div class="form-group">
                                      
                                      <div class="col-md-3 col-sm-9">
                                      <label for="inputEmail3" class="col-md-3 col-sm-3 control-label">Session</label>
                                      <div class="col-md-9 col-sm-9">
                                         <select class="form-control" name="finyear" id="finyear">
                                                 <?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($s_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                         </select>
                                      </div>
                                      </div>
                                      
                                         
                                    
                                          
                                      <div class="col-md-3 col-sm-3">
                                          
                                          <button type="submit" class="btn btn-info pull-right" name="search" value="search" style="width:100%">Show</button>
                                      </div>
                                     
                                    </div>
                                  </div>
                                  <!-- /.box-body -->
                                </form>
                   </div>
                </div>   
            </div>
            
            <div class="box-body" style="overflow: scroll;">
            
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
	get_student_feercv_admno($s_finyear, $admission_no);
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
      <td><?php echo date('d M Y', strtotime($row_fr['receipt_date'])); ?> <?php echo date('H:i A', strtotime($row_fr['tr_date'])); ?></td>
      <td><?php echo $row_fr['receipt_no']; ?></td>
      <td><?php echo $row_fr['ref_no']; ?></td>
      <td><?php echo $row_fr['received_amount']; ?></td>
      <td>
      <a target="_blank" href="<?php echo WB_URL.'print_feereceipt?q=view&token='.$_SESSION['parentTokens'].'&req='.urlencode(base64_encode($row_fr['id'])); ?>"  class="btn btn-primary btn-mini">Print</a>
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
<style>
	@media (max-width: 992px)
		{
.col-md-3 {
    float: left;
    width: 100%;
}
.col-md-9 {
    float: left;
    width: 100%;
}
.main-header {
    position: relative;
    border-top: 1px solid black;
}
}
		@media (min-width: 276px) {
  .col-sm {
    flex-basis: 0;
    flex-grow: 1;
    max-width: 100%;
  }
  .row-cols-sm-1 > * {
    flex: 0 0 100%;
    max-width: 100%;
  }
  .row-cols-sm-2 > * {
    flex: 0 0 50%;
    max-width: 50%;
  }
  .row-cols-sm-3 > * {
    flex: 0 0 33.33333%;
    max-width: 33.33333%;
  }
  .row-cols-sm-4 > * {
    flex: 0 0 25%;
    max-width: 25%;
  }
  .row-cols-sm-5 > * {
    flex: 0 0 20%;
    max-width: 20%;
  }
  .row-cols-sm-6 > * {
    flex: 0 0 16.66667%;
    max-width: 16.66667%;
    float: left;
  }
  .col-sm-auto {
    flex: 0 0 auto;
    width: auto;
    max-width: 100%;
  }
  .col-sm-1 {
    flex: 0 0 8.33333%;
    max-width: 8.33333%;
  }
  .col-sm-2 {
    flex: 0 0 16.66667%;
    max-width: 16.66667%;
  }
  .col-sm-3 {
    flex: 0 0 25%;
    max-width: 25%;
    padding: 0;
  }
  .col-sm-4 {
    flex: 0 0 33.33333%;
    max-width: 33.33333%;
  }
  .col-sm-5 {
    flex: 0 0 41.66667%;
    max-width: 41.66667%;
  }
  .col-sm-6 {
    flex: 0 0 50%;
    max-width: 50%;
    float: left;
  }
  .col-sm-7 {
    flex: 0 0 58.33333%;
    max-width: 58.33333%;
  }
  .col-sm-8 {
    flex: 0 0 66.66667%;
    max-width: 66.66667%;
  }
  .col-sm-9 {
    flex: 0 0 75%;
    max-width: 75%;
  }
  .col-sm-10 {
    flex: 0 0 83.33333%;
    max-width: 83.33333%;
  }
  .col-sm-11 {
    flex: 0 0 91.66667%;
    max-width: 91.66667%;
  }
  .col-sm-12 {
    flex: 0 0 100%;
    max-width: 100%;
  }
  .order-sm-first {
    order: -1;
  }
		}
</style>

<?php } ?>

<?php
get_p_footer();
?>