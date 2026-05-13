<?php
get_teacher_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='result_at_glance_c' && $action_type !=='result_at_glance_t' && $action_type !=='cumulative_report'){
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
    <h1>Marks Report</h1>
  </div>
             
           <?php if($action_type == 'result_at_glance_c') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Result At Glance (Class Wise)</h5>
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
							         $search = ''; $sem_id = ''; 
									if(isset($_GET['submit']))
									{
										$search = 'search';
										
									
										
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
									}
									
									get_teacher_class_details($_SESSION['teacher_id']);
							  ?>
                                         
                                         <form name="filter_from" method="get" action="<?php echo WB_URL.'preview_result_at_glance'; ?>">
                                           <input type="hidden" name="q" value="view" />
                                              <input type="hidden" name="std" value="<?php echo $std; ?>" />
                                              <input type="hidden" name="section" value="<?php echo $section; ?>" />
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
                                <h5>Result At Glance (Teacher Specific)</h5>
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
                                            <input type="hidden" name="teacher" value="<?php echo $_SESSION['teacher_id']; ?>" />
                                              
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
							         $search = ''; $sem_id = ''; 
									if(isset($_GET['submit']))
									{
										$search = 'search';
										
									
										
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
									}
									
									get_teacher_class_details($_SESSION['teacher_id']);
							  ?>
                                         
                                         <form name="filter_from" method="get" action="<?php echo WB_URL.'preview_cumulative_marks_report'; ?>">
                                           <input type="hidden" name="q" value="view" />
                                           
                                           <input type="hidden" name="std" value="<?php echo $std; ?>" />
                                              <input type="hidden" name="section" value="<?php echo $section; ?>" />
                                              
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
          
          
             
</div>

<?php 
get_teacher_footer();
?>