<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='view_xi' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='scrutiny'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}

get_fin_year();
?>
<div id="content">
  
              <?php if($action_type == 'view') { ?>
              
              <div id="content-header">
                    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
                    <h1>Admission Invoice</h1>
                  </div>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                     
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Admission Invoice</h5>
                                 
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
							         $search = ''; $from_date = date('d-m-Y'); $to_date = date('d-m-Y');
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
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'admission_invoice' ?>">
                                           <input type="hidden" name="q" value="view" />
                                                <div class="frm-lefts">
                                                From Date : 
                                                <input type="text" name="from_date" data-date-format="dd-mm-yyyy" class="datepicker" style="margin-bottom: 0px;" value="<?php echo $from_date; ?>" />
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                To Date : 
                                                <input type="text" name="to_date" data-date-format="dd-mm-yyyy" class="datepicker"  style="margin-bottom: 0px;" value="<?php echo $to_date; ?>" />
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
                                      <th>Date</th>
                                      <th>Apl No.</th>
                                      <th>Candidate Name</th>
                                      <th>Father's Name</th>
                                      <th>Trans ID</th>
                                      <th>Amount</th>
                                      <th>Status</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								    $paid_amt = 0;
								     $cnt = 1;
								     get_admission_invoice($from_date, $to_date);
									 while($row = mysqli_fetch_array($getapplicationinvoice)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo date('d M Y H:i', strtotime($row['tr_date'])); ?></td>
                                      <td><?php echo $row['application_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['father_name']; ?></td>
                                      <td><?php echo $row['res_trans_id']; ?></td>
                                      <td><?php echo $row['res_amount'];
									  $paid_amt += $row['res_amount'];
									   ?></td>
                                      <td><?php echo $row['adm_status']; ?></td>
                                      
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  
                                     <tr class="gradeX">
                                      
                                      <td width="70px;"></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td><b>Total</b></td>
                                      <td><b><?php echo $paid_amt;
									   ?></b></td>
                                      <td></td>
                                      
                                      
                                    </tr>
                                    
                                  </tbody>
                                </table>
                              </div>
                            </div>
                        
                      </div>
                    </div>
    
  				</div>
                    
     <?php } ?>
     
     
     <?php if($action_type == 'view_xi') { ?>
              
              <div id="content-header">
                    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
                    <h1>Application Invoice</h1>
                  </div>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                     
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Application Invoice</h5>
                                 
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
							        $search = ''; $from_date = date('d-m-Y'); $to_date = date('d-m-Y');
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
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'application_invoice' ?>">
                                           <input type="hidden" name="q" value="view_xi" />
                                                <div class="frm-lefts">
                                                From Date : 
                                                <input type="text" name="from_date" data-date-format="dd-mm-yyyy" class="datepicker" style="margin-bottom: 0px;" value="<?php echo $from_date; ?>" />
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                To Date : 
                                                <input type="text" name="to_date" data-date-format="dd-mm-yyyy" class="datepicker"  style="margin-bottom: 0px;" value="<?php echo $to_date; ?>" />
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
                                      <th>Apl No.</th>
                                      <th>Candidate Name</th>
                                      <th>Father's Name</th>
                                      <th>Trans ID</th>
                                      <th>Amount</th>
                                      <th>Paid</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								    $paid_amt = 0;
								     $cnt = 1;
								     get_application_invoice_xi($from_date, $to_date);
									 while($row = mysqli_fetch_array($getapplicationinvoice)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                     
                                      <td><?php echo $row['application_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['father_name']; ?></td>
                                      <td><?php echo $row['res_trans_id']; ?></td>
                                      <td><?php echo $row['paid_amt'];
									  $paid_amt += $row['paid_amt'];
									   ?></td>
                                      <td><?php echo $row['paid']; ?></td>
                                      
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  
                                     <tr class="gradeX">
                                      
                                      <td width="70px;"></td>
                                     
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td><b>Total</b></td>
                                      <td><b><?php echo $paid_amt;
									   ?></b></td>
                                      <td></td>
                                      
                                      
                                    </tr>
                                    
                                  </tbody>
                                </table>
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