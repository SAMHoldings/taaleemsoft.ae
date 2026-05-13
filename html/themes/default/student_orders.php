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
         Orders
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Orders</a></li>
      </ol>
    </section>
    
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Order Details
              </h3>
            </div>
            
            
            <!-- /.box-header -->
            
            <div class="box-body">
            
  <table id="example1" class="table table-bordered table-striped">          
            
                <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Order No.</th>
                                      <th>Date</th>
                                      <th>Student</th>
                                      
                                      <th>Product Details</th>
                                      <th>Price</th>
                                      <th width="100px;">Status</th>
                                     
                                      <th width="140px;">Remarks</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     //if(isset($_GET['search']))
									 //{
									 $status = '';
									 getOrder_student($_SESSION['student_id']);
									 while($row = mysqli_fetch_array($get_order)) {
								  ?>
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><center><?php echo $row['order_no']; ?></td>
                                      <td><?php echo date('d-m-Y', strtotime($row['o_date'])); ?></td>
                                      
                                     
                                      <td><center><?php echo $row['student_name']; ?> (Class : <?php echo $row['std_name']; ?>)</td>
                                      <td><center>
                                          
                                          <?php
                                            if($row['shirt_b'] == 'Y')
                                            {
                                                echo 'Shirt (Boy)'.', Qty - '.$row['shirt_b_qty'];
                                            }
                                            if($row['pant_b'] == 'Y')
                                            {
                                                echo '<br/>Pant (Boy)'.', Qty - '.$row['pant_b_qty'];
                                            }
                                            
                                            if($row['shirt_g'] == 'Y')
                                            {
                                                echo '<br/>Shirt (Girl)'.', Qty - '.$row['shirt_g_qty'];
                                            }
                                            if($row['pant_g'] == 'Y')
                                            {
                                                echo '<br/>Skirt'.', Qty - '.$row['pant_g_qty'];
                                            }
                                            
                                            if($row['blazer'] == 'Y')
                                            {
                                                echo '<br/>Blazer'.', Qty - '.$row['blazer_qty'];
                                            }
                                            
                                             if($row['sweater'] == 'Y')
                                            {
                                                echo '<br/>Sweater'.', Size - '.$row['sweater_size'].', Qty - '.$row['sweater_qty'];
                                            }
                                            
                                            if($row['tshirt'] == 'Y')
                                            {
                                                echo '<br/>T-Shirt'.', Size - '.$row['tshirt_size'].', Qty - '.$row['tshirt_qty'];
                                            }
                                            
                                            if($row['tie'] == 'Y')
                                            {
                                                echo '<br/>Tie'.', Qty - '.$row['tie_qty'];
                                            }
                                         
                                          ?>
                                          
                                      </td>
                                      
                                      <td><center><?php if($row['price'] > 0)  { echo $row['price']; } ?></td>
                                      
                                     <td>
                                         <?php
                                           if($row['status_code'] == 'N')
                                           {
                                               ?>
                                               <span class="label label-warning">Order Palced</span>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'D')
                                           {
                                               ?>
                                               <span class="label label-success"><?php echo $row['status']; ?></span>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'RD')
                                           {
                                               ?>
                                               <span class="label label-info"><?php echo $row['status']; ?></span>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'M')
                                           {
                                               ?>
                                               <span class="label label-info"><?php echo $row['status']; ?></span>
                                               <?php echo date('d-m-Y', strtotime($row['m_date'])); ?> <?php echo date('h:i A', strtotime($row['m_time'])); ?>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'C')
                                           {
                                               ?>
                                               <span class="label label-danger">Cancelled</span>
                                               <?php
                                           }
                                         ?>
                                     </td> 
                                     
                                      <td><center><?php echo $row['remarks']; ?></td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 //}
								  ?>  
                                  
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