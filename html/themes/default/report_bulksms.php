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

<style>
/* The Modal (background) */
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1; /* Sit on top */
    padding-top: 100px; /* Location of the box */
    left: 0;
	margin-left:0px !important;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}
/* Modal Content */
.modal-content {
    background-color: #fefefe;
    margin: auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%;
	margin-bottom:80px;
}

/* The Close Button */
.close {
    color: #aaaaaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close:hover,
.close:focus {
    color: #000;
    text-decoration: none;
    cursor: pointer;
}
</style>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
	 $(document).on('click', '.view_details', function() {

		var bulksms_id = $(this).attr('id');
		var divResult = $('#modal-content'); 
		divResult.html('Working on it...');
		
			var UrlToPass = 'action=get_bulksms_details&bulksms_id='+bulksms_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
			$('#myModal').show();   
	});
	
	$(document).on('click', '.close', function() {
			$('#myModal').hide();
	});	
});

function preview_student_image() 
{
	 var total_file=document.getElementById("photo").files.length;
	 for(var i=0;i<total_file;i++)
	 {
	  $('#student_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
	 }
}

function preview_parent_image() 
{
	 var total_file=document.getElementById("photoparent").files.length;
	 for(var i=0;i<total_file;i++)
	 {
	  $('#parent_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
	 }
}


</script>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Bulk SMS Report</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Bulk SMS Report</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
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
                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'report_bulksms' ?>">
                                            <input type="hidden" name="q" value="view" />
                                                From : 
                                                <input type="text" style="width:120px;"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span5" name="from_date" required>
                                                To : 
                                                <input type="text" style="width:120px;"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span5" name="to_date" required>
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                
                                          </form>   
                                      
                                        
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Request No.</th>
                                      <th>Date</th>
                                      
                                      <th>Message</th>
                                      <th>Status</th>
                                      <th>Sent by</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  //$total_due_amt= 0;
								  
								     $cnt = 1;
									if(isset($_GET['search']))
									{ 
								     get_bulk_sms_report($from_date,$to_date);
									 while($row = mysqli_fetch_array($getbulksmsreport)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                          <td width="70px;"><center><?php echo $cnt ?></td>
                                          <?php 
										  $t_date = date('Y-m-d', strtotime($row['tr_date']));
										  ?>
                                          <td><center><a class="view_details" style="text-decoration: underline; color: #080eff;" id="<?php echo $row['id']; ?>" href="javascript:void(0);"><?php echo $row['request_id']; ?></a></td>
                                          <td><center><?php echo $t_date; ?></td>
                                          <td><center><?php echo $row['message']; ?></td>
                                          <td><center><?php echo $row['status']; ?></td>
                                          <td><center><?php echo $row['sent_by']; ?></td>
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

<!-- The Modal -->
<div id="myModal" class="modal">

  <!-- Modal content -->
  <div class="modal-content" id="modal-content">
    <span class="close">&times;</span>
    <p>Working on it...</p>
  </div>

</div>
<?php 
get_index_footer();
?>