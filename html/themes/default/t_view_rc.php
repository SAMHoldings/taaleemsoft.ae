<?php
get_teacher_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='link'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_teacher_class_details($_SESSION['teacher_id']);
if(empty($std)) {
	exit();
}
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {

   $("#view_ms_old").click(function() {
		  var std = '<?php echo $std; ?>';
		  var roll_no = $('#roll_no').val();
		  var url = '';
		 if(std <= 18)
		 {
           url  = '<?php echo WB_URL.'t_preview_report_cardj'; ?>';
		 }
		 else
		 {
		      url  = '<?php echo WB_URL.'t_preview_report_card'; ?>';
		 }
       
		 var UrlToPass = url+'?q=preview&r='+roll_no;
		 window.open(UrlToPass, '_blank');
    });
    
    $("#view_ms").click(function() {
          var finyear = '<?php echo $_SESSION['A_finyear'] ; ?>';
		  var std_id = '<?php echo $std; ?>';
		  var section_id = '<?php echo $section; ?>';
		  var roll_no = $('#roll_no').val();
		  
		  var UrlToPass = 'action=find_admno_using_roll_no&finyear='+finyear+'&std_id='+std_id+'&section_id='+section_id+'&roll_no='+roll_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_n/' ?>',
			success: function(responseText){ 
			    var adm_no = responseText.trim();
			    
			    if(adm_no != '')
			    {
			        var url = '';
			        if(std_id <= -5) {
			            url = '<?php echo WB_URL.'preview_report_cardj?q=preview'; ?>';
			        }
			        else
			        {
			            url = '<?php echo WB_URL.'preview_report_card?q=preview'; ?>';
			        }
			        var UrlToPass = url+'&finyear='+finyear+'&std='+std_id+'&section='+section_id+'&admno='+adm_no+'&term=5&y_avg=Y&limit=All&master_sheet=Generate+Report';
		            window.open(UrlToPass, '_blank');
			    }
			    else
			    {
			        alert('Invalid Roll No.');
			    }
			}
			});
    });
   
});
</script>

<script>
      function countChar(val) {
        var len = val.value.length;
        if (len >= 160) {
          val.value = val.value.substring(0, 160);
        } else {
          $('#word_left').text(159 - len);
        }
      };
</script>

<style>
.error-inline
{
	color: #f00;
    margin-left: 43px;
    font-size: 14px;
	margin-top:3px;
}
</style>



<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'tdashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Report Card</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Report Card</h5>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content" style="float:left;">
                                          
                                        
                                          
                                <?php
							         $search = ''; $roll_no = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['roll_no']))
										{
											$roll_no = $_GET['roll_no'];
										}
									}
							  ?>
                           
                                <div class="frm-lefts">
                                Roll No. : 
                                <input type="text" name="roll_no" required id="roll_no" value="" />
                                </div>
                                
                               
                             
                            
                           
                           <div class="frm-lefts">
                                <input type="button" class="btn btn-primary" id="view_ms" name="view" value="View" />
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
get_teacher_footer();
?>