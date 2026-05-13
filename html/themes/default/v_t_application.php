<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='aview' && $action_type !=='adm' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='scrutiny'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}

get_fin_year();
?>


<div id="content">
  
     <?php if($action_type == 'aview') { ?>
              
              <div id="content-header">
                    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
                    <h1>Teacher Applications</h1>
              </div>
              
              
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                     
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>View Applications</h5>
                                 
                              </div>
                              
                              <div class="widget-content nopadding" >
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                      
                                          <div class="widget-content" style="float: left;">
                                          
                               <?php
							         $search = ''; $finyear = ''; $category = 'All'; $app_status = 'All'; $income = 'All'; $std = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['finyear']))
										{
											$finyear = $_GET['finyear'];
										}
										
								// 		if(isset($_GET['std']))
								// 		{
								// 			$std = $_GET['std'];
								// 		}
										
										
								// 		if(isset($_GET['category']))
								// 		{
								// 			$category = $_GET['category'];
								// 		}
										
								// 		if(isset($_GET['app_status']))
								// 		{
								// 			$app_status = $_GET['app_status'];
								// 		}
										
								// 		if(isset($_GET['income']))
								// 		{
								// 			$income = $_GET['income'];
								// 		}
										
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'v_t_application' ?>">
                                            <div class="frm-lefts">
                                            <input type="hidden" name="q" value="aview" />
                                               <span> Academic Year : </span>
                                                <select name="finyear" id="finyear" required style="width:220px;">
													<?php
													$cnt_f=1;
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                           if($cnt_f==1)
                                                              {
                                                                $s_finyear = $row_finyear['finyear'];
                                                              }
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php $cnt_f++; } ?>
                                               </select>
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
                                     
                                      <th>Sl. No.</th>
                                      <th>Form No.</th>
                                      <th>Applied For</th>
                                      <th>Class</th>
                                      <th>Candidate's Name</th>
                                      <th>Gender</th>
                                      <th>Date of birth</th>
                                      <th>Marital Status</th>
                                      <th>Mobile No</th>
                                      <th>Email ID</th>
                                      
                                      
                                     
                                      <th>Status</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     search_t_applications($fin_year);
									 
									 while($row = mysqli_fetch_array($searchtapplication)) {
								  ?>
                                  
                                    <tr class="gradeX tbl_appl">
                                     <?php /*?> <td width="50px;"><center><input type="checkbox" name="fsid[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
                                      <td width="70px;"><center><?php echo $cnt ?></td><?php */?>
                                    <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['application_no']; ?></td>
                                      <td><?php echo $row['applied_for']; ?></td>
                                      <td><?php echo $row['f_std_name']; ?> to <?php echo $row['t_std_name']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo $row['dob']; ?></td>
                                      
                                      <td><?php echo $row['marital_status']; ?></td>
                                      
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      <td><?php echo $row['email_id']; ?></td>
                                      
                                      <td>
                                           <?php if($row['status'] == "P") {
											   
											   echo '<span class="label label-warning">New Application</span>';
										   } else if($row['status'] == "A") {
											  
											    echo '<span class="label label-warning">Approved</span>';
										   } else if($row['status'] == "H") {
											  
											    echo '<span class="label label-danger">Hold</span>';
										   } else if($row['status'] == "R") {
											  
											   echo '<span class="label label-danger">Rejected</span>';
										   } else if($row['status'] == "S") {
											   
											   if($row['adm_status'] == "Y")
											   {
											       echo '<span class="label label-success">Taken Admission</span>';
											   }
											   else if($row['adm_status'] == "W")
											   {
											       echo '<span class="label label-success">Admission in process...</span>';
											   }
											   else
											   {
											       echo '<span class="label label-info">Selected</span>';
											       ?>
											       <a target="_blank" href="<?php echo WB_URL.'application?q=adm&req='.$row['id']; ?>" class="btn btn-warning btn-mini">Take Admission</a>
											       <?php
											   }
										   }
                                           ?>
                                      </td>
                                      
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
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