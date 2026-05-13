<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='teacher_marks' && $action_type !=='edit_t_marks' && $action_type !=='edit'){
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
     
     $("#print_avg_marks").click(function() {
		  var finyear = $('#finyear').val();
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
		  var subjectitem = $('#subjectitem').val();
        //   var sub_gorup = $('input[name="sub_gorup"]:checked').val();
        var sub_gorup = '';
          
          var url  = '<?php echo WB_URL.'print_avg_marks' ?>';

         var UrlToPass = url+'?q=year_avg&finyear='+finyear+'&std='+std_id+'&section='+section+'&subject='+subjectitem+'&sub_gorup='+sub_gorup;
		 window.open(UrlToPass, '_blank');
     });
     
     $("#export_avg_marks").click(function() {
		  var finyear = $('#finyear').val();
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
		  var subjectitem = $('#subjectitem').val();
		  
		  //   var sub_gorup = $('input[name="sub_gorup"]:checked').val();
        var sub_gorup = '';

          var url  = '<?php echo WB_URL.'export_s_year_avg_marks' ?>';

         var UrlToPass = url+'?q=year_avg&finyear='+finyear+'&std='+std_id+'&section='+section+'&subject='+subjectitem+'&sub_gorup='+sub_gorup;
		 window.open(UrlToPass, '_blank');
     });
});
</script>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Marks Report</h1>
  </div>
             
          
          
          
          <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Years Avg.</h5>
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
									 
							         $search = ''; $sem_id = ''; $std = ''; $section = ''; $subjectitem_id = ''; $sem_item = '';
									if(isset($_GET['submit']))
									{
										$search = 'search';
										
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
										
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
                                         
                                       
                                           <input type="hidden" name="q" value="view" />
                                           
                                           <!--<div class="frm-lefts">-->
                                           <!--       <input type="radio" name="sub_gorup" value="i">Individual Subject-->
                                           <!--       <input type="radio" name="sub_gorup" value="a">All Subjects-->
                                           <!-- </div>-->
                                          
                                           
                                           <div class="frm-lefts">
                                            <input type="hidden" name="q" value="view" />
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
                                               <span> Subject : </span>
                                                <select name="subjectitem" id="subjectitem" style="width:220px;" required>
                                                  <option value="All">All</option>
													<?php
                                                      get_subject_item();
                                                      while($row_sub = mysqli_fetch_array($getsubjectitem)) {
                                                    ?>
                                                <option value="<?php echo $row_sub['id']; ?>" <?php if($subjectitem_id == $row_sub['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sub['name']; ?> < <?php echo $row_sub['sg_name']; ?></option>
                                                 <?php } ?>
                                                </select>
                                              </div>
                                              
                                                
                                              <div class="frm-lefts">
                                                <input type="submit" name="submit" value="Print" id="print_avg_marks" class="btn btn-success">
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <input type="submit" name="export" value="Export" id="export_avg_marks" class="btn btn-warning">
                                              </div>
                                                
                                         
                                            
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