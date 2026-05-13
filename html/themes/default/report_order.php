<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='all' && $action_type !=='delv' && $action_type !=='status'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}

get_fin_year();
?>
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	 
	 $("#status_code").change(function() {
		
        var status_code = $(this).val();
       
        if(status_code == "M")
        {
            $('#div_m').show();
        }
        else
        {
            $('#div_m').hide();
        }
		
     });
	 
	  var modal_filter = document.getElementById("myModalFilter");
        var close_filter = document.getElementsByClassName("close-filter")[0];
      
        	  // When the user clicks on <span> (x), close the modal
        close_filter.onclick = function() {
          modal_filter.style.display = "none";         ;
        }
       
        window.onclick = function(event) {
          if (event.target == modal) {
            modal_filter.style.display = "none";
          }
        }
	 
	 $(document).on('click', '.view_details', function() {

 		var lp_id = $(this).attr('id');
		var divResult = $('#model_content_filter'); 
		divResult.html('Working on it...');
		
			var UrlToPass = 'action=get_details&lp_id='+lp_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_lessonplan_details/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
		modal_filter.style.display = "block";
	});
	
	$("#stdsearch").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#div_sectionsearch'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section_rpt&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
     });
     
     
});
</script>	 

<style>
.error-inline
{
	color: #f00;
    font-size: 14px;
	margin-top:3px;
}
</style>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
    
</div>
    <h1>Orders</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>New Orders</h5>
                                <!--<a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'assignment?q=add' ?>" class="btn btn-warning">Add New</a>-->
                              </div>
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							        $s_finyear = $fin_year;
							         $search = '';
							         $from_date = date('d-m-Y', strtotime('-15 days'));
									 $to_date = date('d-m-Y');
									if(isset($_GET['search']))
									{
										$search = 'search';
										
									
										if(isset($_GET['from_date']))
										{
											$from_date = $_GET['from_date'];
										}
										if(isset($_GET['to_date']))
										{
											$to_date = $_GET['to_date'];
										}
										
								
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_order' ?>">
                                            <input type="hidden" name="q" value="view" />
                                            
                                              <div class="frm-lefts">
                                          
                                               <span> From Date : </span>
                                                   <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span8" name="from_date" required>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <span> To Date : </span>
                                                   <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span8" name="to_date" required>
                                               </div>
                                            
                                               <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Order No.</th>
                                      <th>Date</th>
                                      <th>Student</th>
                                      
                                      <th>Product Details</th>
                                    
                                      <th width="100px;">Status</th>
                                     
                                      <th width="140px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     //if(isset($_GET['search']))
									 //{
									 $status = '';
									 getOrder_filter($from_date, $to_date, 'N');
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
                                           else if($row['status_code'] == 'C')
                                           {
                                               ?>
                                               <span class="label label-danger">Cancelled</span>
                                               <?php
                                           }
                                         ?>
                                     </td> 
                                     
                                      <td width="80px;"><a href="<?php echo WB_URL.'report_order?q=status&req='.$row['id']; ?>" class="btn btn-danger btn-mini">Update Status</a></td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 //}
								  ?>  
                                  
                                  </tbody>
                                </table>
                              </div>
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
                
                
                 <?php if($action_type == 'delv') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Delivered</h5>
                                <!--<a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'assignment?q=add' ?>" class="btn btn-warning">Add New</a>-->
                              </div>
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							        $s_finyear = $fin_year;
							         $search = '';
							         $from_date = date('d-m-Y', strtotime('-15 days'));
									 $to_date = date('d-m-Y');
									if(isset($_GET['search']))
									{
										$search = 'search';
										
									
										if(isset($_GET['from_date']))
										{
											$from_date = $_GET['from_date'];
										}
										if(isset($_GET['to_date']))
										{
											$to_date = $_GET['to_date'];
										}
										
								
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_order' ?>">
                                            <input type="hidden" name="q" value="delv" />
                                            
                                              <div class="frm-lefts">
                                          
                                               <span> From Date : </span>
                                                   <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span8" name="from_date" required>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <span> To Date : </span>
                                                   <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span8" name="to_date" required>
                                               </div>
                                            
                                               <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Order No.</th>
                                      <th>Date</th>
                                      <th>Student</th>
                                      
                                      <th>Product Details</th>
                                    
                                      <th width="100px;">Status</th>
                                     
                                      <th width="140px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     //if(isset($_GET['search']))
									 //{
									 $status = '';
									 getOrder_filter($from_date, $to_date, 'D');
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
                                           else if($row['status_code'] == 'C')
                                           {
                                               ?>
                                               <span class="label label-danger">Cancelled</span>
                                               <?php
                                           }
                                         ?>
                                     </td> 
                                     
                                      <td width="80px;"><a href="<?php echo WB_URL.'report_order?q=status&req='.$row['id']; ?>" class="btn btn-danger btn-mini">Update Status</a></td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 //}
								  ?>  
                                  
                                  </tbody>
                                </table>
                              </div>
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
                
                
                 <?php if($action_type == 'all') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>All Orders</h5>
                                <!--<a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'assignment?q=add' ?>" class="btn btn-warning">Add New</a>-->
                              </div>
                        
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							        $s_finyear = $fin_year;
							         $search = '';
							         $from_date = date('d-m-Y', strtotime('-15 days'));
									 $to_date = date('d-m-Y');
									if(isset($_GET['search']))
									{
										$search = 'search';
										
									
										if(isset($_GET['from_date']))
										{
											$from_date = $_GET['from_date'];
										}
										if(isset($_GET['to_date']))
										{
											$to_date = $_GET['to_date'];
										}
										
								
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_order' ?>">
                                            <input type="hidden" name="q" value="all" />
                                            
                                              <div class="frm-lefts">
                                          
                                               <span> From Date : </span>
                                                   <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span8" name="from_date" required>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <span> To Date : </span>
                                                   <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span8" name="to_date" required>
                                               </div>
                                            
                                               <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                          
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Order No.</th>
                                      <th>Date</th>
                                      <th>Student</th>
                                      
                                      <th>Product Details</th>
                                    
                                      <th width="100px;">Status</th>
                                     
                                      <th width="140px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     //if(isset($_GET['search']))
									 //{
									 $status = '';
									 getOrder_filter($from_date, $to_date, 'ALL');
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
                                      <td width="80px;"><a href="<?php echo WB_URL.'report_order?q=status&req='.$row['id']; ?>" class="btn btn-danger btn-mini">Update Status</a></td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 //}
								  ?>  
                                  
                                  </tbody>
                                </table>
                              </div>
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
                
             
          
          <?php if($action_type == 'status') {
			  $tid = $_REQUEST['req'];
			  get_order_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Order - Status</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageOrder/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Update_Status">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Order No. </label>
                                        <input type="text" name="order_no" class="span6 m-wrap" value="<?php echo $p_order_no; ?>" readonly />
                                     </div>   
                                     <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Order Date </label>
                                        <input type="text" name="order_date" class="span6 m-wrap" value="<?php echo date('d-m-Y', strtotime($p_o_date)); ?>" readonly />
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Price </label>
                                        <input type="text" name="price" class="span6 m-wrap" value="<?php echo $p_price; ?>"  />
                                     </div>   
                                     
                              </div>

                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Status <span class="red">*</span></label>
                                        <select name="status_code" id="status_code" style="width:220px;" required>
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <option value="M">Measurement</option>
                                            <option value="RD">Ready for Delivery</option>
                                            <option value="D">Delivered</option>
                                            <option value="C">Cancelled</option>
                                        </select>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px; display:none" id="div_m">
                               
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Measurement Date </label>
                                        <input type="text"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5" name="m_date" >
                                        <span for="doa" generated="true" class="error-inline" id="error_doa" style="display:none;"></span>
                                     </div>   
                                     <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Time </label>
                                        <input type="time" name="m_time" class="span6 m-wrap" value="<?php echo date('H:i'); ?>" />
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span12">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Remarks</label>
                                        <textarea class="span6" name="remarks"></textarea>
                                     </div>
                                     <div class="span6" style="margin-left:0px;">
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
  				
  				<div class="widget-content nopadding">
                    <table class="table table-bordered data-table">
                      <thead>
                        <tr>
                          <th width="70px;">Sl. No.</th>
                          <th>Date</th>
                          <th>Status</th>
                          <th>Remarks</th>
                          <th>Entered by</th>
                          
                          <!--<th width="140px;">Action</th>-->
                        </tr>
                      </thead>
                      <tbody>
                      <?php
					     $cnt = 1;
						 getOrder_Status($tid);
						 //echo $get_lessonplan_status1;
						 while($row = mysqli_fetch_array($get_order_status)) {
					  ?>
                      
                        <tr class="gradeX">
                          <td width="70px;"><center><?php echo $cnt ?></td>
                          <td><?php echo date('d-m-Y', strtotime($row['status_date'])); ?> <?php echo date('h:i A', strtotime($row['status_time'])); ?></td>
                          <td><center><?php echo $row['status']; ?></td>
                          <td><center><?php echo $row['remarks']; ?></td>
                          <td><center><?php if(!empty($row['t_name'])) echo $row['t_name']; ?> <?php if(!empty($row['user_name'])) echo $row['user_name']; ?></td>
                          
                        
                          <!--<td width="100px;"><a href="<?php echo WB_URL.'lesson_plan?q=status&req='.$row['id']; ?>" class="btn btn-primary btn-mini">Update Status</a></td>-->
                        </tr>
                      <?php
					     $cnt++;
						 }
						
					  ?>  
                      
                      </tbody>
                    </table>
                  </div>
          
          <?php } ?>
          
</div>

<?php 
get_index_footer();
?>