<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='aview' && $action_type !=='add' && $action_type !=='edit'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {

     $("#stdsearch").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#section'); 
        divResult.html('<option value="" selected>--- Loading... ---</option>');
		divResult.html('<option value="" selected>--- Select One ---</option>');
			var UrlToPass = 'action=get_section_only_option&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.append(responseText);
			}
			});
     });
	 
		
});


</script>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Report Card</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student Report</h5>
                              </div>
                              
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search Student</h5>
                                          </div>
                                          <div class="widget-content" style="float:left;">
                                          
                               <?php
                                    get_fin_year();
									 $s_finyear = $fin_year;
							         $search = ''; $std_id = ''; $section_id = ''; $admission_no = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['stdsearch']))
										{
											$std_id = $_GET['stdsearch'];
										}
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
										if(isset($_GET['admission_no']))
										{
											$admission_no = $_GET['admission_no'];
										}
									}
							  ?>
                                          
                                         <form name="filter_from" method="post" target="_blank" action="<?php echo WB_URL.'users/manageReportCard/' ?>">
                                            <input type="hidden" name="action" value="preview" />
                                            
                                            <div class="frm-lefts">
                                                  <input type="checkbox" name="calRank" value="Y" />Rank
                                            </div>
                                            
                                            <div class="frm-lefts">
                                                  <input type="checkbox" name="YearAvg" value="Y" />Year's Avg.
                                            </div>
                                            
                                            <div class="frm-lefts">
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:140px;">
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
                                                <select name="std" id="stdsearch" required style="width:140px;">
                                                   <option value="None" selected>--- Select One ---</option>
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
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:140px;">
                                                  <option value="">--- Select One ---</option>
                                                </select>
                                                </span>
                                                </div>
                                                
                                                <div class="frm-lefts" style="display:none">
                                                    <select name="limit">
                                                         <option value="All">--- All ---</option>
                                                         <option value="30">Up to 30</option>
                                                         <option value="60">Up to Last</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                    <span> Semester : </span>
                                                    <select name="term" id="term" style="width:140px;">
                                                        <?php
                                                          get_finyear_active_semester($s_finyear, '', '');
                                                          while($row_sem = mysqli_fetch_array($getfinyearsemester))
                                                          {
                                                        ?>
                                                         <option value="<?php echo $row_sem['semester_id'] ?>" <?php if($row_sem['start_date'] <= date('Y-m-d') && $row_sem['end_date'] >= date('Y-m-d')) { echo 'selected'; } ?> ><?php echo $row_sem['name'] ?></option>
                                                         <?php
                                                          }
                                                         ?>
                                                    </select>
                                                </div>
                                             
                                              <div class="frm-lefts">
                                                  <span> Adm. No. : </span>
                                                  <input type="text" name="admission_no" id="admission_no" value="<?php echo $admission_no; ?>" />
                                              </div>
                                                
                                                <div class="frm-lefts">
                                                   <input type="submit" name="repot_card_of" value="Generate Report Card" class="btn btn-success">
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                   <input type="submit" name="repot_card" value="Generate Report Card - Format II" class="btn btn-info">
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="submit" name="master_sheet" value="Generate Mastersheet" class="btn btn-warning">
                                                </div>
                                                
                                                <!--
                                                <div class="frm-lefts">
                                                   <input type="submit" name="repot_card_isc_icse" value="Generate Report Card for XII" class="btn btn-success">
                                                </div>
                                                -->
                                                
                                                <!--<div class="frm-lefts">-->
                                                <!--<input type="submit" name="honours" value="Honours" class="btn btn-warning">-->
                                                <!--</div>-->
                                                
                                                <!--<div class="frm-lefts">
                                                <input type="submit" name="report_card_front" value="Generate Front" class="btn btn-success">
                                                </div>-->
                                                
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
                
                
                 <?php if($action_type == 'aview') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student Report</h5>
                              </div>
                              
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search Student</h5>
                                          </div>
                                          <div class="widget-content" style="float:left;">
                                          
                               <?php
                                    get_fin_year();
									 $s_finyear = $fin_year;
							         $search = ''; $std_id = ''; $section_id = ''; $admission_no = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['stdsearch']))
										{
											$std_id = $_GET['stdsearch'];
										}
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
										if(isset($_GET['admission_no']))
										{
											$admission_no = $_GET['admission_no'];
										}
									}
							  ?>
                                          
                                         <form name="filter_from" method="post" target="_blank" action="<?php echo WB_URL.'users/manageReportCard/' ?>">
                                            <input type="hidden" name="action" value="preview" />
                                            
                                            <!--<div class="frm-lefts">-->
                                            <!--      <input type="checkbox" name="calRank" value="Y" />Rank-->
                                            <!--</div>-->
                                            
                                            <!--<div class="frm-lefts">-->
                                            <!--      <input type="checkbox" name="YearAvg" value="Y" />Year's Avg.-->
                                            <!--</div>-->
                                            
                                            <div class="frm-lefts">
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:140px;">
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
                                                <select name="std" id="stdsearch" required style="width:140px;">
                                                   <option value="None" selected>--- Select One ---</option>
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
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:140px;">
                                                  <option value="">--- Select One ---</option>
                                                </select>
                                                </span>
                                                </div>
                                                
                                                <div class="frm-lefts" style="display:none">
                                                    <select name="limit">
                                                         <option value="All">--- All ---</option>
                                                         <option value="30">Up to 30</option>
                                                         <option value="60">Up to Last</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                    <span> Semester : </span>
                                                    <select name="term" id="term" style="width:140px;">
                                                        <?php
                                                          get_finyear_active_semester($s_finyear, '', '');
                                                          while($row_sem = mysqli_fetch_array($getfinyearsemester))
                                                          {
                                                        ?>
                                                         <option value="<?php echo $row_sem['semester_id'] ?>" <?php if($row_sem['start_date'] <= date('Y-m-d') && $row_sem['end_date'] >= date('Y-m-d')) { echo 'selected'; } ?> ><?php echo $row_sem['name'] ?></option>
                                                         <?php
                                                          }
                                                         ?>
                                                    </select>
                                                </div>
                                             
                                              <div class="frm-lefts">
                                                  <span> Adm. No. : </span>
                                                  <input type="text" name="admission_no" id="admission_no" value="<?php echo $admission_no; ?>" />
                                              </div>
                                                
                                                <div class="frm-lefts">
                                                   <input type="submit" name="repot_card_of" value="Generate Report Card" class="btn btn-success">
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                   <input type="submit" name="repot_card" value="Generate Report Card - Format II" class="btn btn-info">
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="submit" name="master_sheet" value="Generate Mastersheet" class="btn btn-warning">
                                                </div>
                                                
                                                <!--
                                                <div class="frm-lefts">
                                                   <input type="submit" name="repot_card_isc_icse" value="Generate Report Card for XII" class="btn btn-success">
                                                </div>
                                                -->
                                                
                                                <!--<div class="frm-lefts">-->
                                                <!--<input type="submit" name="honours" value="Honours" class="btn btn-warning">-->
                                                <!--</div>-->
                                                
                                                <!--<div class="frm-lefts">
                                                <input type="submit" name="report_card_front" value="Generate Front" class="btn btn-success">
                                                </div>-->
                                                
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
get_index_footer();
?>