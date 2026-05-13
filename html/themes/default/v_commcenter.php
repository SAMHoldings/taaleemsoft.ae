<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='profile_edit' && $action_type !=='copy_image'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
    <a style="float: right;" href="<?php echo WB_URL.'student?q=view' ?>"><i class="fa fa-backward"></i>Back</a>
    </div>
    <h1>Office Message</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>&nbsp;</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
                                    get_fin_year(); 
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

                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'v_commcenter' ?>">
                                        <input type="hidden" name="q" value="view" />
                                            
                                          <div class="frm-lefts">
                                            <span style="vertical-align:super;"> Date : </span>
                                            <input type="text" style="width:120px;"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span5" name="from_date" required>
                                            <span style="vertical-align:super;"> To </span>
                                            <input type="text" style="width:120px;"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span5" name="to_date" required>
                                        
                                           
                                            </div>
                                            
                                           
                                              
                                           
                                            <input type="submit" name="search" value="Show" class="btn btn-success">
                                            
                                      </form>      
                                            <br/>   
                                               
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
                                      <th  width="160px;">Date</th>
                                      <th>Message</th>
                                      <th  width="80px;">File</th>
									 
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     //if(isset($_GET['search']))
									 //{
									 
									 get_comm_center_view('S', $_SESSION['user_id'], $from_date, $to_date);
									 //echo $getcommcenterview1;
									 //echo $get_zlink1;
									 while($row = mysqli_fetch_array($getcommcenterview)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo date('d-m-Y h:i a', strtotime($row['tr_date'])); ?></td>
                                     
                                      <td><center><?php echo $row['message']; ?></td>
                                      <td><center><?php if(!empty($row['section_name'])) { echo '<a target="_blank" hred="'.WB_IMAGE_PATH.'comm/'.$row["images"].'">View File</a>'; } ?></td>
                                      
                                      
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
          
          
</div>

<?php 
get_index_footer();
?>