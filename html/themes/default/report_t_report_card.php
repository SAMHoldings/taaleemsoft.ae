<?php
get_teacher_header();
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

get_teacher_class_details($_SESSION['teacher_id']);
if(empty($std)) {
	exit();
}
get_std_details($std);
get_section_details($section);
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
    <h1>Report Card</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student Report
                                 <span style="color:#059605; font-size:14px;">
								  <?php echo $std_name; ?> '<?php echo $section_name; ?>'
                                </span>
                                </h5>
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
							         $search = ''; $std_id = $std; $section_id = $section;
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
                                            <div class="frm-lefts">
                                            <input type="hidden" name="action" value="preview" />
                                               <span> Class : </span>
                                                <select name="std" id="stdsearch" required style="width:220px;">
                                                   <option value="None" selected>--- Select One ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
														    if($std_id == $row_std['id']) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } } ?>
                                                </select>
                                              </div>
                                               <div class="frm-lefts">
                                                Section :
                                                <span id="div_sectionsearch">
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:220px;">
                                                  <option value="None">--- Select One ---</option>
													<?php
													 if(!empty($std_id)) {
													  get_std_section($std_id);
													  while($row_sec = mysqli_fetch_array($getstdsection)) {
														    if($section_id == $row_sec['id']) {
													?>
													 <option value="<?php echo $row_sec['id'] ?>" <?php if($section_id == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
													 <?php } } } ?>
                                                </select>
                                                </span>
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="submit" name="repot_card" value="Generate Report Card" class="btn btn-success">
                                                </div>
                                                
                                               <!-- <div class="frm-lefts">
                                                <input type="submit" name="master_sheet" value="Generate Mastersheet" class="btn btn-success">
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
get_teacher_footer();
?>