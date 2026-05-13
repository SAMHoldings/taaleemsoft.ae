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

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
	 
	$("#std").change(function() {
		
        var std_id = $(this).val();
		var divResult = $('#div_section'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
					$("#error_section").css("margin-left", "190px");
			}
			});
     });
	 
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
	 
	 $("#print").click(function() {
		 
		  var finyear = $('#finyear').val();
		  var days = $('#days').val();
          var url  = '<?php echo WB_URL.'report_time_table' ?>';

		 var UrlToPass = url+'?q=report_substitute&finyear='+finyear+'&days='+days+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
});
</script>	 

<style>
.error-inline
{
	color: #f00;
    font-size: 14px;
	margin-top:3px;
}
</style>

<style>
.gradeX a{
	padding:0px 0px;
	width:40px;
	}
.frm-lefts{
float:left;
margin-right:20px;
}
.widget-box{
float:left;
width:100%;
}
.widget-content{
float:left;
padding:0px;
width:100%;
}
.widget-content form{
float:left;
width:100%;
padding:15px;
}
</style>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
    
</div>
    <h1>Substitute Report</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Substitute Report</h5>
                               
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
							         $search = ''; $days = ''; 
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['days']))
										{
											$days = $_GET['days'];
										}
									
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_teacher_substitute' ?>">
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
                                            <input type="hidden" name="q" value="view" />
                                               <span> Class : </span>
                                                <select name="days" id="days" required style="width:220px;">
													<?php
                                                     get_days();
			                                         while($row_days = mysqli_fetch_array($getdays)) { 
                                                    ?>
                                                     <option value="<?php echo $row_days['name'] ?>" <?php if($days == $row_days['name']) { echo 'selected="selected"'; } ?>><?php echo $row_days['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                              
                                                <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="button" name="Print" id="print" value="Print" class="btn btn-success">
                                                </div>
                                                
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
                                      <!--<th width="70px;">Day</th>-->
                                      <?php for($i=1;$i<=8;$i++) { ?>
                                          <th style="width:50px;"><center><?php echo $i; ?></th>
                                      <?php } ?>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     
									
								  ?>
                                  
                                    <tr class="gradeX">
                                      <?php /*?><td width="70px;"><center><?php echo $days; ?></td><?php */?>
                                      
                                      <?php
									  for($i=1;$i<=8;$i++) {
								  ?>
									  <td><?php 
									  $cnt=1;
									  $qry_t = mysqli_query($conn, "SELECT * FROM teacher where id not in (select teacher_id from time_table where finyear = '$s_finyear' and day_name = '$days' and period_no = '$i' ) and status = 'A' and t_type = 'T'");
									  while($row_t = mysqli_fetch_array($qry_t))
									  {
										  if($cnt > 1)
										  {
											  echo '<br/> ';
										  }
									      echo ''.$row_t['name'].'';
										  
										  $cnt++;
                                      }
									  ?>
                                      </td>
                                      <?php } ?>
                                    </tr>
                                 
                                    
                                 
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