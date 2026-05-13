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
get_fin_year();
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
        
    $("#PrintAdmitCard").click(function() {
		  var finyear = $('#finyear').val();
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
		  var from_date = $('#from_date').val();
		  var paid_date = $('#paid_date').val();
		  var due_date = $('#due_date').val();
		  var issue_date = $('#issue_date').val();
		  var term = $('#term').val();
		  
		  var bpl='N';
		  if($('#bpl').is(":checked"))
		  {
		      bpl = 'Y';
		  }
		  
          var url  = '<?php echo WB_URL.'print_admit_card' ?>';

		 var UrlToPass = url+'?q=view&finyear='+finyear+'&stdsearch='+std_id+'&section='+section+'&from_date='+from_date+'&to_date='+paid_date+'&due_date='+due_date+'&issue_date='+issue_date+'&term='+term+'&bpl='+bpl+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
     
     
     $("#PrintAdmitCardAll").click(function() {
		  var finyear = $('#finyear').val();
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
		  var from_date = $('#from_date').val();
		  var paid_date = $('#paid_date').val();
		  var due_date = $('#due_date').val();
		  var issue_date = $('#issue_date').val();
		  var term = $('#term').val();
		  
		  var bpl='N';
		  if($('#bpl').is(":checked"))
		  {
		      bpl = 'Y';
		  }
		  
          var url  = '<?php echo WB_URL.'print_admit_card' ?>';

		 var UrlToPass = url+'?q=view&finyear='+finyear+'&stdsearch='+std_id+'&section='+section+'&from_date='+from_date+'&to_date='+paid_date+'&due_date='+due_date+'&issue_date='+issue_date+'&term='+term+'&bpl='+bpl+'&print=print&all=all';
		 window.open(UrlToPass, '_blank');
     });
	 
});

</script>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
    <!--<a style="float: right;" href="<?php echo WB_URL.'student?q=view' ?>"><i class="fa fa-backward"></i>Back</a>-->
</div>
    <h1>Admit Card</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Admit Card
                                
                                </h5>
                                
                                <!--<a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'student?q=add' ?>" class="btn btn-warning">Add New</a>-->
                              </div>
                              
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							         get_fin_year();
									 $s_finyear = $fin_year;
									 get_fin_year_details($s_finyear);
									 
							         $search = ''; $std_id = ''; $section_id = ''; $admission_no = ''; $s_status = 'A';
							         $from_date = date('d-m-Y', strtotime($n_fin_from_date));
							         $paid_date =  date('d-m-Y', strtotime('-1 day', strtotime(date('Y-m-d')))) ;
							         $due_date = date('d-m-Y');
							         $issue_date = date('d-m-Y');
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
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
										if(isset($_GET['status']))
										{
											$s_status = $_GET['status'];
										}
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'student' ?>">
                                            <input type="hidden" name="q" value="view" />
                                            
                                        <div style="float:left">   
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
                                                <select name="stdsearch" id="stdsearch" required style="width:140px;">
                                                   <option value="All" selected>--- All ---</option>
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
                                                  <option value="All">--- All ---</option>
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
                                                Admission No. : 
                                                <input type="text" name="admission_no" id="admission_no" class="span6 m-wrap" style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
                                                </div>
                                           </div>    
                                           
                                           <div style="float:left">    
                                               
                                               <div class="frm-lefts">
                                                <span> From Paid Date : </span>
                                                   <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" style="320px" class="datepicker span6" name="from_date" id="from_date" required>
                                               </div>
                                               
                                               <div class="frm-lefts">
                                                <span> To Paid Date : </span>
                                                   <input type="text"  data-date="<?php echo $paid_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $paid_date; ?>" style="320px" class="datepicker span6" name="paid_date" id="paid_date" required>
                                               </div>
                                               
                                                
                                               <div class="frm-lefts">
                                                <span> Due Date : </span>
                                                   <input type="text"  data-date="<?php echo $due_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $due_date; ?>" style="320px" class="datepicker span6" name="due_date" id="due_date">
                                               </div> 
                                                
                                            </div>        
                                            
                                            <div style="float:left">    
                                               
                                               <div class="frm-lefts">
                                                <span>  Date of Issue: </span>
                                                   <input type="text"  data-date="<?php echo $issue_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $issue_date; ?>" style="320px" class="datepicker span6" name="issue_date" id="issue_date" required>
                                               </div>
                                               
                                               <div class="frm-lefts">
                                                <span> Term : </span>
                                                
                                                 <select name="term" id="term">
                                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      get_semester();
                                                      while($row_sem = mysqli_fetch_array($getsemester)) {
                                                    ?>
                                                     <option value="<?php echo $row_sem['name'] ?>" <?php if($sem_id == $row_sem['name']) { echo 'selected="selected"'; } ?>><?php echo $row_sem['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                                  
                                               </div>
                                               
                                               <div class="frm-lefts">
                                                <span> </span>
                                                   <input type="checkbox" name="bpl" id="bpl" /> BPL Students Only
                                               </div>
                                               
                                                
                                                <div class="frm-lefts">
                                                <input type="button" name="PrintAdmitCard" id="PrintAdmitCard" value="Print Admit Card" class="btn btn-warning">
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="button" name="PrintAdmitCardAll" id="PrintAdmitCardAll" value="Print Admit Card - All" class="btn btn-primary">
                                                </div>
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
get_index_footer();
?>