<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='link'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
?>
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Fee Breakup Details</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Fee Breakup Details</h5>
                                
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span8">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							         $search = ''; $std_id = ''; $feecatg_id = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['std']))
										{
											$std_id = $_GET['std'];
										}
										if(isset($_GET['feecatg']))
										{
											$feecatg_id = $_GET['feecatg'];
										}
										
									}
							  ?>
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'feebreakup' ?>">
                                            <input type="hidden" name="q" value="view" />
                                                Std : 
                                                <select name="std" required style="width:220px;">
                                                   <option value="" selected>--- Select One ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                                Fee Category :
                                                <select name="feecatg" required style="width:220px;">
                                                  <option value="All">--- All ---</option>
													<?php
                                                      get_feecatg();
                                                      while($row_category = mysqli_fetch_array($getfeecatg)) {
                                                    ?>
                                                     <option value="<?php echo $row_category['id'] ?>"  <?php if($feecatg_id == $row_category['id']) { echo 'selected="selected"'; } ?>><?php echo $row_category['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                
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
                                      <th>Std</th>
                                      <th>Student</th>
                                      <th>Fee Category</th>
                                      <th>Fee Item</th>
                                      <th>Due Date</th>
                                      <th>Fee Desc.</th>
                                      <th>Fee Amt.</th>
                                      
                                      <th>Seq</th>
                                     
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 
									 if(isset($_GET['search']) && $std_id != "")
									 {
								     
									 search_feebreakup($fin_year, $search, $std_id, $feecatg_id);
									 while($row = mysqli_fetch_array($searchfeebreakup)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                     
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['std_name']; ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                      <td><?php echo $row['feecatg_name']; ?></td>
                                      <td><?php echo $row['feeitem_name']; ?></td>
                                      <td><?php echo date('d M Y', strtotime($row['due_date'])); ?></td>
                                      <td><?php echo $row['fee_desc']; ?> [<?php echo $row['feecatg_code']; ?>]</td>
                                      <td><?php echo $row['fee_amt']; ?></td>
                                      
                                      <td><?php echo $row['seq']; ?></td>
                                      
                                      
                                     
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									} //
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