<?php
get_teacher_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='sbj'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();

// get_teacher_class_details($_SESSION['teacher_id']);
// if(empty($std)) {
// 	exit();
// }
?>


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	 $("#stdsearch").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#div_sectionsearch'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section&std_id='+std_id;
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

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'tdashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Subject Wise Attendance Report</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Attendance Details</h5>
                                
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

                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'t_report_attendance_daily_sbj' ?>">
                                        <input type="hidden" name="q" value="view" />
                                            
                                          <div class="frm-lefts">
                                            <span style="vertical-align:super;"> Date : </span>
                                            <input type="text" style="width:120px;"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span5" name="from_date" required>
                                            <span style="vertical-align:super;"> To </span>
                                            <input type="text" style="width:120px;"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span5" name="to_date" required>
                                        
                                           
                                            </div>
                                           
                                            <input type="submit" name="search" value="Search" class="btn btn-success">
                                            
                                      </form>      
                                            <br/>   
                                               
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Date</th>
                                      <th>Class</th>
                                      
                                      <th>Section</th>
                                      <th>Present</th>
                                      <th>Absent</th>
                                      <th>Total</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  
								    $cnt = 1;
									if(isset($_GET['search']) && !empty($std) && !empty($section))
									{ 
									$start_date = setDate($from_date);
									$end_date = setDate($to_date);
									 while(strtotime($start_date) <= strtotime($end_date)) {
	
								     get_att_daily_report($start_date, $std, $section);
									 

									 while($row = mysqli_fetch_array($gettattdailyreport)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      	  <td width="70px;"><center><?php echo $cnt ?></td>
                                      	  <td><?php echo $start_date; ?></td>
                                          <td><?php echo $row['std_name']; ?></td>
                                          <td><?php echo $row['sec_name']; ?></td>
                                          <td style="background:#36e60a;"><?php echo $row['total_present']; ?></td>
                                          <td style="background:#e6280a;"><?php echo $row['total_absent']; ?></td>
                                          <td><?php echo $row['total_student']; ?></td>

                                    </tr>
                                  <?php
								     
								     $cnt++;
									 }
									 
									 $start_date = date ("Y-m-d", strtotime("+1 day", strtotime($start_date)));
									}
									 
									}//if 
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                              </div>
                              
                              
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
                
                
                <?php if($action_type == 'sbj') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Attendance Details</h5>
                                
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
							        $search = ''; $from_date = date('d-m-Y'); $to_date = date('d-m-Y'); $std_id = ''; $section_id = ''; $subjectitem_id = '';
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
										
										if(isset($_GET['stdsearch']))
										{
											$std_id = $_GET['stdsearch'];
										}
										
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
										
										if(isset($_GET['subjectitem']))
										{
											$subjectitem_id = $_GET['subjectitem'];
										}
									}
							  ?>

                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'t_report_attendance_daily_sbj' ?>">
                                        <input type="hidden" name="q" value="sbj" />
                                            
                                          <div class="frm-lefts">
                                            <span style="vertical-align:super;"> Date : </span>
                                            <input type="text" style="width:120px;"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span5" name="from_date" required>
                                            <span style="vertical-align:super;"> To </span>
                                            <input type="text" style="width:120px;"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span5" name="to_date" required>
                                        
                                           
                                            </div>
                                            
                                            <div class="frm-lefts">
                                            
                                               <span> Class : </span>
                                                <select name="stdsearch" id="stdsearch" required style="width:140px;">
                                                   <option value="" selected>--- Select One ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                               <div class="frm-lefts">
                                                Section :
                                                <span id="div_sectionsearch">
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:220px;">
                                                  <option value="">--- Select One ---</option>
													<?php
													 if(!empty($std_id)) {
													  get_std_section($std_id);
													  while($row_sec = mysqli_fetch_array($getstdsection)) {
													?>
													 <option value="<?php echo $row_sec['id'] ?>" <?php if($section_id == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
													 <?php } } ?>
                                                </select>
                                                </span>
                                                </div>
                                                <div class="frm-lefts">
                                                   <span> Subject : </span>
                                                    <select name="subjectitem" id="subjectitem" style="width:180px;" required>
                                                     <option value="" <?php if($subjectitem_id == '') { echo 'selected="selected"'; } ?>>--- Select One ---</option>
                                                        <?php
                                                           get_subject_item_filter('1');
                                                          while($row_sub = mysqli_fetch_array($getsubjectitem)) {
                                                        ?>
                                                    <option value="<?php echo $row_sub['id']; ?>" <?php if($subjectitem_id == $row_sub['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sub['name']; ?></option>
                                                     <?php } ?>
                                                    </select>
                                                </div>
                                           
                                            <input type="submit" name="search" value="Search" class="btn btn-success">
                                            
                                      </form>      
                                            <br/>   
                                               
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <!--<th width="70px;">Sl. No.</th>-->
                                      <th>Roll No.</th>
                                      <th style="text-align:left">Name</th>
                                      
                                      <th>Total Days</th>
                                      <th>Present</th>
                                      <th>Absent</th>
                                     
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								    $cnt = 1;
									if(isset($_GET['search']) && !empty($std_id) && !empty($section_id) && !empty($subjectitem_id))
									{ 
								     get_sbj_att_report_student($fin_year, $from_date, $to_date, $std_id, $section_id, $subjectitem_id);
									 while($row = mysqli_fetch_array($getsbjattreportstudent)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      	  <!--<td width="70px;"><center><?php echo $cnt ?></td>-->
                                      	  
                                          <td><center><?php echo $row['roll_no']; ?></td>
                                          <td><?php echo $row['name']; ?></td>
                                          <td><center><?php echo $row['t_cnt']; ?></td>
                                          <td><center><?php echo $row['pr_cnt']; ?></td>
                                          <td><center><?php echo $row['ab_cnt']; ?></td>
                                          

                                    </tr>
                                  <?php
								     
								     $cnt++;
									 }
									 
									 
									}//if 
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
get_teacher_footer();
?>