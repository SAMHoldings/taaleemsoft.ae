<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='result_at_glance_c'  && $action_type !=='result_at_glance_t' && $action_type !=='cumulative_report' && $action_type !=='cumulative_report_s' && $action_type !=='hod_checklist'){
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
     
     $("#finyear").change(function() {

        var finyear = $('#finyear').val();
		
			var UrlToPass = 'action=get_hod_list&finyear='+finyear;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_n/' ?>',
			success: function(responseText){ 
					$('#hod').html(responseText);
			}
			});
     });
});
</script>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Marks Report</h1>
  </div>
             
           <?php if($action_type == 'result_at_glance_c') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Result At Glance</h5>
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
                               get_fin_year();
									 $s_finyear = $fin_year;
							         $search = ''; $sem_id = ''; $std = ''; $section = ''; 
									if(isset($_GET['submit']))
									{
										$search = 'search';
										
										if(isset($_GET['std']))
										{
											$std = $_GET['std'];
										}
										
										if(isset($_GET['section']))
										{
											$section = $_GET['section'];
										}
										
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
									}
							  ?>
                                         
                                         <form name="filter_from" method="get" action="<?php echo WB_URL.'preview_result_at_glance'; ?>">
                                           <input type="hidden" name="q" value="view" />
                                              
                                              <div class="frm-lefts">
                                              
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:220px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($s_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                               <span> Class : </span>
                                                <select name="std" id="stdsearch" required style="width:220px;">
                                                    <option value="None">--- None ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                              
                                               <div class="frm-lefts">
                                                Section :
                                                <span id="div_sectionsearch">
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:220px;">
                                                   <option value="None">--- None ---</option>
													<?php
													 if(!empty($std)) {
													  get_std_section($std);
													  while($row_sec = mysqli_fetch_array($getstdsection)) {
													?>
													 <option value="<?php echo $row_sec['id'] ?>" <?php if($section == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
													 <?php } } ?>
                                                </select>
                                                </span>
                                                </div>
                                        
                                                
                                              <div class="frm-lefts">
                                                <input type="submit" name="submit" value="View" class="btn btn-success">
                                              </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                            </div>
                      </div>
                    </div>
               
  				</div>
                           
         <?php } ?>
         
         <?php if($action_type == 'result_at_glance_t') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Result At Glance</h5>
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
                               get_fin_year();
									 $s_finyear = $fin_year;
							         $search = ''; $sem_id = ''; $std = ''; $section = ''; 
									if(isset($_GET['submit']))
									{
										$search = 'search';
										
										if(isset($_GET['std']))
										{
											$std = $_GET['std'];
										}
										
										if(isset($_GET['section']))
										{
											$section = $_GET['section'];
										}
										
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
									}
							  ?>
                                         
                                         <form name="filter_from" method="get" action="<?php echo WB_URL.'preview_result_at_glance_t'; ?>">
                                           <input type="hidden" name="q" value="view" />
                                              
                                              <div class="frm-lefts">
                                              
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:220px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($s_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                               <span> Teacher : </span>
                                                <select name="teacher" id="teacher" required style="width:220px;">
													<?php
                                                      getTeacher();
                                                      while($row_teacher = mysqli_fetch_array($getteacher)) {
                                                    ?>
                                                     <option value="<?php echo $row_teacher['id'] ?>"><?php echo $row_teacher['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                           
                                        
                                                
                                              <div class="frm-lefts">
                                                <input type="submit" name="submit" value="View" class="btn btn-success">
                                              </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                            </div>
                      </div>
                    </div>
               
  				</div>
                           
         <?php } ?>
         
         <?php if($action_type == 'cumulative_report') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Cumulative Report (Class Wise)</h5>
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
                               get_fin_year();
									 $s_finyear = $fin_year;
							         $search = ''; $sem_id = ''; $std = ''; $section = ''; 
									if(isset($_GET['submit']))
									{
										$search = 'search';
										
										if(isset($_GET['std']))
										{
											$std = $_GET['std'];
										}
										
										if(isset($_GET['section']))
										{
											$section = $_GET['section'];
										}
										
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
									}
							  ?>
                                         
                                         <form name="filter_from" method="get" action="<?php echo WB_URL.'preview_cumulative_marks_report'; ?>">
                                           <input type="hidden" name="q" value="view" />
                                              
                                              <div class="frm-lefts">
                                              
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:220px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($s_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                               <span> Class : </span>
                                                <select name="std" id="stdsearch" required style="width:220px;">
                                                    <option value="None">--- None ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                              
                                               <div class="frm-lefts">
                                                Section :
                                                <span id="div_sectionsearch">
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:220px;">
                                                   <option value="None">--- None ---</option>
													<?php
													 if(!empty($std)) {
													  get_std_section($std);
													  while($row_sec = mysqli_fetch_array($getstdsection)) {
													?>
													 <option value="<?php echo $row_sec['id'] ?>" <?php if($section == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
													 <?php } } ?>
                                                </select>
                                                </span>
                                                </div>
                                        
                                                
                                              <div class="frm-lefts">
                                                <input type="submit" name="submit" value="View" class="btn btn-success">
                                              </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                            </div>
                      </div>
                    </div>
               
  				</div>
                           
         <?php } ?>
         
         <?php if($action_type == 'cumulative_report_s') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Co - ordninator's Checklist</h5>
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
                               get_fin_year();
									 $s_finyear = $fin_year;
							         $search = ''; $sem_id = ''; $std = ''; $section = ''; 
									if(isset($_GET['submit']))
									{
										$search = 'search';
										
										if(isset($_GET['std']))
										{
											$std = $_GET['std'];
										}
										
										if(isset($_GET['section']))
										{
											$section = $_GET['section'];
										}
										
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
									}
							  ?>
                                         
                                         <form name="filter_from" method="get" action="<?php echo WB_URL.'preview_coordinator_checklist'; ?>">
                                           <input type="hidden" name="q" value="view" />
                                              
                                              <div class="frm-lefts">
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:220px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($s_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                               <span> Class : </span>
                                                <select name="std" id="stdsearch" required style="width:220px;">
                                                    <option value="None">--- None ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                              
                                              <div class="frm-lefts" style="display:none">
                                               <span> Subject : </span>
                                                <select name="subject" id="subject" required style="width:220px;">
												   <?php
                                                      get_subject_item();
                                                      while($row_sub = mysqli_fetch_array($getsubjectitem)) {
                                                    ?>
                                                 <option value="<?php echo $row_sub['id']; ?>"><?php echo $row_sub['name']; ?> < <?php echo $row_sub['sg_name']; ?></option>
                                                 <?php } ?>
                                                </select>
                                              </div>
                                        
                                                
                                              <div class="frm-lefts">
                                                <input type="submit" name="submit" value="View" class="btn btn-success">
                                              </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                            </div>
                      </div>
                    </div>
               
  				</div>
                           
         <?php } ?>
         
         <?php if($action_type == 'hod_checklist') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>HOD Checklist</h5>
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
                               get_fin_year();
									 $s_finyear = $fin_year;
							         $search = ''; $sem_id = ''; $std = ''; $section = ''; 
									if(isset($_GET['submit']))
									{
										$search = 'search';
										
										if(isset($_GET['std']))
										{
											$std = $_GET['std'];
										}
										
										if(isset($_GET['section']))
										{
											$section = $_GET['section'];
										}
										
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
									}
							  ?>
                                         
                                         <form name="filter_from" method="get" action="<?php echo WB_URL.'preview_hod_checklist'; ?>">
                                           <input type="hidden" name="q" value="view" />
                                              
                                              <div class="frm-lefts">
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:220px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($s_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                              </div>
                                              
                                              <div class="frm-lefts" style="display:none">
                                               <span> Class : </span>
                                                <select name="std" id="stdsearch" required style="width:220px;">
                                                    <option value="None">--- None ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                              
                                              <div class="frm-lefts" style="display:none">
                                               <span> Subject : </span>
                                                <select name="subject" id="subject" required style="width:220px;">
												   <?php
                                                      get_subject_item();
                                                      while($row_sub = mysqli_fetch_array($getsubjectitem)) {
                                                    ?>
                                                 <option value="<?php echo $row_sub['id']; ?>"><?php echo $row_sub['name']; ?> < <?php echo $row_sub['sg_name']; ?></option>
                                                 <?php } ?>
                                                </select>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                               <span> HOD : </span>
                                                <select name="hod" id="hod" required style="width:220px;">
												   <?php
                                                      getHODList($s_finyear, 'All', 'All');
                                                      while($row_sub = mysqli_fetch_array($gethod_list)) {
                                                    ?>
                                                 <option value="<?php echo $row_sub['teacher_id']; ?>"><?php echo $row_sub['teacher_name']; ?></option>
                                                 <?php } ?>
                                                </select>
                                              </div>
                                        
                                                
                                              <div class="frm-lefts">
                                                <input type="submit" name="submit" value="View" class="btn btn-success">
                                              </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                            </div>
                      </div>
                    </div>
               
  				</div>
                           
         <?php } ?>
          
          
          <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Result AT A GLANCE</h5>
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
							         $search = ''; $sem_id = ''; $std = ''; $section = ''; $subjectitem_id = ''; $sem_item = '';
									if(isset($_GET['submit']))
									{
										$search = 'search';
										
										if(isset($_GET['std']))
										{
											$std = $_GET['std'];
										}
										
										if(isset($_GET['section']))
										{
											$section = $_GET['section'];
										}
										
										if(isset($_GET['semester']))
										{
											$sem_id = $_GET['semester'];
										}
										
								// 		if(isset($_GET['sem_item']))
								// 		{
								// 			$sem_item = $_GET['sem_item'];
								// 		}
										
										if(isset($_GET['subjectitem']))
										{
											$subjectitem_id = $_GET['subjectitem'];
										}
									}
							  ?>
                                         
                                         <form name="filter_from" method="get" target="_blank" action="<?php echo WB_URL.'report_v_marks'; ?>">
                                           <input type="hidden" name="q" value="view" />
                                           
                                           <div class="frm-lefts">
                                               <span> Class : </span>
                                                <select name="std" id="stdsearch" required style="width:220px;">
                                                    <option value="None">--- None ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                               <div class="frm-lefts">
                                                Section :
                                                <span id="div_sectionsearch">
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:220px;">
                                                   <option value="None">--- None ---</option>
													<?php
													 if(!empty($std)) {
													  get_std_section($std);
													  while($row_sec = mysqli_fetch_array($getstdsection)) {
													?>
													 <option value="<?php echo $row_sec['id'] ?>" <?php if($section == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
													 <?php } } ?>
                                                </select>
                                                </span>
                                                </div>
                                            
                                            <div class="frm-lefts">
                                            
                                               <span> Semester : </span>
                                                <select name="semester" id="semester" required style="width:220px;">
													<?php
                                                      get_semester();
                                                      while($row_sem = mysqli_fetch_array($getsemester)) {
                                                    ?>
                                                     <option value="<?php echo $row_sem['id'] ?>" <?php if($sem_id == $row_sem['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sem['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                              
                                         
                                              
                                              <div class="frm-lefts">
                                               <span> Subject : </span>
                                                <select name="subjectitem" id="subjectitem" style="width:220px;" required>
													<?php
                                                      get_subject_item();
                                                      while($row_sub = mysqli_fetch_array($getsubjectitem)) {
                                                    ?>
                                                <option value="<?php echo $row_sub['id']; ?>" <?php if($subjectitem_id == $row_sub['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sub['name']; ?> < <?php echo $row_sub['sg_name']; ?></option>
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
						 if(isset($_GET['submit']) && $std != '' && $sem_id != '' && $sem_id != 'None')
						 {
							 
							
							 get_fin_year();
						 ?>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      
                                      <th>Marks</th>
                                      <th>No. of Students</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 $student_id = '';
									  get_student_semster_subject_avg_marks($fin_year, $std, $section, $sem_id, $subjectitem_id);
									 
									 
								  ?>
                                            <tr class="gradeX">
                                            
                                              <td>Below 40</td>
                                              <td><?php echo $S_below_40_cnt; ?></td>
                                              
                                            </tr>
                                            
                                            <tr class="gradeX">
                                            
                                              <td>40 to 60</td>
                                              <td><?php echo $S_40_to_60_cnt; ?></td>
                                              
                                            </tr>
                                            
                                            <tr class="gradeX">
                                            
                                              <td>60 to 80</td>
                                              <td><?php echo $S_60_to_80_cnt; ?></td>
                                              
                                            </tr>
                                            
                                            <tr class="gradeX">
                                            
                                              <td>More than 80</td>
                                              <td><?php echo $S_above_80_cnt; ?></td>
                                              
                                            </tr>
                                  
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