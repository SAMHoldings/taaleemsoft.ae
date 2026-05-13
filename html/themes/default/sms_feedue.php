<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Send Due Fee SMS</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Send Due Fee SMS</h5>
                                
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
							         $search = ''; $std_id = ''; $section_id = ''; $qtr = "Q1";
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['qtr']))
										{
											$qtr = $_GET['qtr'];
										}
													
										if(isset($_GET['std']))
										{
											$std_id = $_GET['std'];
										}
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
										
									}
							  ?>
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'sms_feedue' ?>">
                                            <input type="hidden" name="q" value="view" />
                                                QTR. :       
                                               <select name="qtr" id="qtr" required style="width:120px; margin-bottom:0px;">
                                                   
                                                   <option value="Q1" <?php if($qtr == "Q1") { echo 'selected="selected"'; } ?>>Q1</option>
                                                   <option value="Q2" <?php if($qtr == "Q2") { echo 'selected="selected"'; } ?>>Q2</option>
                                                   <option value="Q3" <?php if($qtr == "Q3") { echo 'selected="selected"'; } ?>>Q3</option>
                                                   <option value="Q4" <?php if($qtr == "Q4") { echo 'selected="selected"'; } ?>>Q4</option>
                                                </select>   
                                                
                                                Std : 
                                                <select name="std" id="std" required style="width:220px;">
                                                   <option value="None">--- Select One ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($row_std['id'] == $std_id) { echo 'selected="selected"'; } ?> ><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                                Section :
                                                <span id="div_section">
                                                <select name="section" style="width:220px;">
                                                  <option value="None">--- Select One ---</option>
                                                  <?php
												  if(!empty($std_id)) { 
                                                      get_std_section($std_id);
                                                      while($row_sec = mysqli_fetch_array($getstdsection)) {
                                                    ?>
                                                     <option value="<?php echo $row_sec['id'] ?>" <?php if($row_sec['id'] == $section_id) { echo 'selected="selected"'; } ?> ><?php echo $row_sec['name'] ?></option>
                                                     <?php } } ?>
                                                </select>
                                                </span>
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                
                                          </form>      
                                            <br/>   
                                               
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                             <form name="filter_from" method="post" action="<?php echo WB_URL.'users/manageSms/' ?>">
                             <input type="hidden" name="action" value="sendsms">
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span8">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Send</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                                          <textarea class="span6" rows="4" name="msg" id="mesg" onkeyup="countChar(this)" required></textarea>
                                                <br/>
                                               
                                               <span style="font-family:Verdana, Geneva, sans-serif; font-weight:bold; color:#009F00">Words Left : <span id="word_left"> </span></span>
                                          
                                                 
                                                  <input type="submit" name="sendsms" value="Send SMS" class="btn btn-success">
                                                  
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                       <th width="70px;"><input type="checkbox" id="title-checkbox" name="title-checkbox" /></th>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Mobile No.</th>
                                      <th>Adm. No.</th>
                                      <th>Student Name</th>
                                      <th>Plan Amount</th>
                                      <th>Due Amount</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  $total_due_amt= 0;
								  
								     $cnt = 1;
									if(isset($_GET['search']))
									{ 
								     get_all_due_fees_sms($fin_year, $qtr, $std_id, $section_id);
									
									 while($row = mysqli_fetch_array($getaccumduefees)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><input type="checkbox" name="phonenos[<?php echo $row['id']; ?>]" value="<?php echo $row['mobile_no']; ?>"  />
                                      <input name="phone2_<?php echo $row['id']; ?>" class="span12" type="hidden" value="<?php echo $row['mobile_no_2']; ?>" />
                                      </td>
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <?php 
										  $today_date = strtotime(date('Y-m-d'));
										  ?>
                                          <td><?php echo $row['mobile_no']; ?></td>
                                          <td><?php echo $row['admission_no']; ?></td>
                                          <td><?php echo $row['student_name']; ?></td>
                                          <td><?php echo $row['total_amt']; ?></td>
                                          <td><?php echo $row['balance_amt'];
										  $total_due_amt += $row['balance_amt'];
										   ?></td>
                                          
                                          
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									}//if 
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                      <div class="widget-content">
                                        <b>
                                        Total Due Amt : 
                                        <input type="text" class="span2" name="total_due_amt" readonly="readonly" style="margin-bottom: 0px;" value="<?php echo $total_due_amt; ?>" />
                                        </b>
                                        
                                      </div>
                              </div>
                              
                            </form>
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
             
            
           
          
</div>


<?php 
get_index_footer();
?>