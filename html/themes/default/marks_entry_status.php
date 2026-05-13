<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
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


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Marks Entry Status</h1>
  </div>
          
          <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Marks Entry Status</h5>
                              </div>
                              
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content" style="float:left;">
                                          
                               <?php
							         $search = ''; $t_type = ''; $sem_id = ''; 
									if(isset($_GET['submit']))
									{
										$search = 'search';
										
										if(isset($_GET['t_type']))
										{
											$t_type = $_GET['t_type'];
										}
										
										if(isset($_GET['semester']))
										{
											$sem_id = $_GET['semester'];
										}
									}
							  ?>
                                          
                                         <form name="filter_from" method="get" action="<?php echo WB_URL.'marks_entry_status'; ?>">
                                           <input type="hidden" name="q" value="view" />
                                           
                                           <div class="frm-lefts">
                                               <span> Type : </span>
                                                <select name="t_type" id="t_type" style="width:220px;" required>
                                                   
                                                   <option value="All" <?php if($type == "All") { echo 'selected="selected"'; } ?>>--- All ---</option>
                                                   <option value="ST" <?php if($type == "ST") { echo 'selected="selected"'; } ?>>--- Sr. Teacher ---</option>
                                                   <option value="JT" <?php if($type == "JT") { echo 'selected="selected"'; } ?>>--- Jr. Teacher ---</option>
                                                   <option value="S" <?php if($type == "S") { echo 'selected="selected"'; } ?>>--- Support Staff ---</option>
                                                   <option value="A" <?php if($type == "A") { echo 'selected="selected"'; } ?>>--- Administration ---</option>
                                
                                                </select>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                            
                                               <span> Semester : </span>
                                                <select name="semester" id="semester" required style="width:220px;">
                                                   <option value="None" selected>--- Select One ---</option>
													<?php
                                                      get_semester();
                                                      while($row_sem = mysqli_fetch_array($getsemester)) {
                                                    ?>
                                                     <option value="<?php echo $row_sem['id'] ?>" <?php if($sem_id == $row_sem['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sem['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                               
                                                
                                              <div class="frm-lefts">
                                                <input type="submit" name="submit" value="Search" class="btn btn-success">
                                              </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                         
                         <?php
						 if(isset($_GET['submit']) && $t_type != '' && $t_type != 'None')
						 {
							 get_fin_year();
						 ?>
                              <div class="widget-content nopadding" style="overflow:auto;">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl No.</th>
                                      <th width="70px;">Teacher</th>
                                      <th></th>
                                      <th></th>
                                      <th></th>
                                      <th></th>
                                      <th></th>
                                      <th></th>
                                      <th></th>
                                      <th></th>
                                      <th></th>
                                      <th></th>
                                      <th></th>
                                      <th></th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 $student_id = '';
									  get_search_teacher($t_type);
									 while($row_t = mysqli_fetch_array($getsearchteacher)) {  
								  ?>
                                            <tr class="gradeX">
                                              <td><?php echo $cnt; ?></td> 
                                              <td><?php echo $row_t['name']; ?></td>
                                              
                                              <?php
											   get_semester_all_item_name($fin_year, '', $row_t['id'], $sem_id);
						   					   while($row_semI = mysqli_fetch_array($gettsemesterallitem)) {
												   get_semester_details($row_semI['semester_id']);
											  ?>
                                                  
                                                  <?php 
													if($row_semI['name'] == "T")
													{
														$sem_name = "TERMINAL";
													}
													else if($row_semI['name'] == "I")
													{
														$sem_name = "INTERNAL";
													}
													else if($row_semI['name'] == "R1")
													{
														$sem_name = "ROUND 1";
													}
													else if($row_semI['name'] == "R2")
													{
														$sem_name = "ROUND 2";
													}
													else if($row_semI['name'] == "R3")
													{
														$sem_name = "ROUND 3";
													}
													else if($row_semI['name'] == "P")
													{
														$sem_name = "PROJECT";
													}
													else if($row_semI['name'] == "PR1")
													{
														$sem_name = "PRACTICAL 1";
													}
													else if($row_semI['name'] == "PR2")
													{
														$sem_name = "PRACTICAL 2";
													}
													else if($row_semI['name'] == "A")
													{
														$sem_name = "ACTIVITY";
													}
												?>
                                                
                                <?php
								get_t_subject_for_entry_marks($fin_year, $row_t['id']);
								while($row_sub = mysqli_fetch_array($gettsubjectforentrymarks)) {
									   get_valid_semester_items($fin_year, $row_semI['semester_id'], $row_sub['std_id'], $row_sub['subjectitem_id'], $row_semI['name']);                            	   while($row = mysqli_fetch_array($gettvalidsemesteritems)) {
										   
										    get_t_report_card_status($fin_year, $row_sub['std_id'], $row_sub['section_id'], $row_sub['subjectitem_id'], $row['id'],  $row_semI['semester_id']);
											$td_bg = '';
											if(!empty($t_report_card_id) && $t_report_card_status_code != "P") {
												$td_bg = 'style="background:#0F0;"';
											}
									   ?>
                                              <td <?php echo $td_bg; ?>>
                                                 <?php echo $semester_name; ?>,
                                                 <?php echo $sem_name; ?>,
                                                 <?php echo $row['std_name']; ?>,
                                                 <?php echo $row_sub['section_name']; ?><br/>
                                                 <?php echo $row['subjectitem_name']; ?><br/>
                                                 
                                                
                                                  <?php if($t_report_card_status_code == "S") { ?>
                                                  <span class="date badge badge-warning"><?php echo $t_report_card_status; ?></span>
                                                  <?php } else if($t_report_card_status_code == "P") { ?>
                                                  <span class="date badge badge-danger" style="background:#960a78;"><?php echo $t_report_card_status; ?></span>
                                                  <?php } else if($t_report_card_status_code == "N") { ?>
                                                  <span class="date badge badge-danger" style="background:#de0808;"><?php echo $t_report_card_status; ?></span>
                                                  <?php } else { ?>
                                                  <span class="date badge badge-success"><?php echo $t_report_card_status; ?></span>
                                                  <?php } ?>
                                                 
                                                 
                                              </td>
										<?php
                                        }
                                        ?>
							  <?php
                               }
                              ?>               
                                                  
                                                  
                                              <?php
											   }
											  ?>
                                              
                                              
                                            
                                             
                                            </tr>
                                            
                                            
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  
                                  </tbody>
                                </table>
                                
                                <div class="form-actions">
                                 
                                </div>
                                     
                              </div>
                              <!-- end -->
                           <?php } ?>   
                              
                              
                            </div>
                      </div>
                    </div>
               
  				</div>
                           
         <?php } ?>
          
          
             
</div>

<?php 
get_index_footer();
?>