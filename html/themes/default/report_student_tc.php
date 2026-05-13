<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='viewonly'){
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
    padding-top: 40px; /* Location of the box */
    left: 0;
	margin-left:0px !important;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}
.modal {
    z-index: 99 !important;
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

.modal-content-view {
    background-color: #fefefe;
    margin: auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%;
}

/* The Close Button */
.close {
    color: #aaaaaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

/* The Close Button */
.closeform {
    color: #aaaaaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
	cursor:pointer;
}

.close:hover,
.close:focus {
    color: #000;
    text-decoration: none;
    cursor: pointer;
}

@media (max-width: 767px){
    
table tr td:nth-child(2){
    min-width:90px;
}
table tr td:nth-child(3){
    min-width:90px;
}
table tr td:nth-child(5){
    min-width:150px;
}
table tr td:nth-child(7){
    min-width:90px;
}

table tr td:nth-child(9){
    min-width:80px;
}

table tr td:nth-child(13){
    min-width:185px;
}
table tr td:nth-child(9) a{
    padding: 5px 0px;
    border-radius: 4px;
}
table tr td:nth-child(11) a{
    padding: 10px 0px;
    border-radius: 4px;
}

table tr td:nth-child(13) a{
    float: left;
    width: 80px;
    margin-left: 4px;
    padding: 5px 0px;
    border-radius: 4px;
}

}
</style>
 
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
	$(document).on('click', '.edit_tc', function() {
			var tc_id = $(this).attr("id");
			
			var UrlToPass = 'action=get_tc_details&tc_id='+tc_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_tc_details/' ?>',
			success: function(responseText){ 
				 $('#TCDetails').html(responseText.trim());
				 $('#myModal').show();
			}
		 });		 
	});
	
	$(document).on('click', '.closeform', function() {
			$('#myModal').hide();
	});
	
	$(document).on('change', '#migration_cert', function() {
		
		if ($(this).is(':checked')) {
			$('#migration_remarks').show();
		}
		else
		{
			$('#migration_remarks').hide();
		}
		
     });
	
$("#tc_form").submit(function(e) {
		    
	var sl_no = document.forms["tc_form"]["sl_no"].value;
	var character = document.forms["tc_form"]["character"].value;
	var left_on = document.forms["tc_form"]["left_on"].value;
	var promotion = document.forms["tc_form"]["promotion"].value;
	
	if(sl_no == '')
	{
		document.forms["tc_form"]["sl_no"].style.outline = 'solid 1px red';
		document.getElementById('error_sl_no').innerHTML  = "Please enter Sl. No.";
		document.getElementById('error_sl_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["tc_form"]["sl_no"].style.outline = 'none';
		document.getElementById('error_sl_no').innerHTML  = "";
		document.getElementById('error_sl_no').style.display = 'none';
	}
	
	if(character == '')
	{
		document.forms["tc_form"]["character"].style.outline = 'solid 1px red';
		document.getElementById('error_character').innerHTML  = "Please enter Character";
		document.getElementById('error_character').style.display = 'inline-block';
	}
	else
	{
		document.forms["tc_form"]["character"].style.outline = 'none';
		document.getElementById('error_character').innerHTML  = "";
		document.getElementById('error_character').style.display = 'none';
	}
	
	if(left_on == '')
	{
		document.forms["tc_form"]["left_on"].style.outline = 'solid 1px red';
		document.getElementById('error_left_on').innerHTML  = "Please enter Left on";
		document.getElementById('error_left_on').style.display = 'inline-block';
	}
	else
	{
		document.forms["tc_form"]["left_on"].style.outline = 'none';
		document.getElementById('error_left_on').innerHTML  = "";
		document.getElementById('error_left_on').style.display = 'none';
	}
	
	if(promotion == '')
	{
		document.forms["tc_form"]["promotion"].style.outline = 'solid 1px red';
		document.getElementById('error_promotion').innerHTML  = "Please enter Promotion.";
		document.getElementById('error_promotion').style.display = 'inline-block';
	}
	else
	{
		document.forms["tc_form"]["promotion"].style.outline = 'none';
		document.getElementById('error_promotion').innerHTML  = "";
		document.getElementById('error_promotion').style.display = 'none';
	}
	
	if(sl_no == '' || character == '' || left_on == '' || promotion == '')
	{
		return false;
	}
			 
		    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-striped active"><div class="bar" style="width: 60%;"></div></div>');
			
			var url = "<?php echo WB_URL.'users/manageStudentTC/' ?>"; // the script where you handle the form input.
			$.ajax({
				   type: "POST",
				   url: url,
				   data: $("#tc_form").serialize(), // serializes the form's elements.
				   success: function(data)
				   {
					   var res_txt = data.trim();
					   var result = res_txt.split('|');
					   if(result[0] == 'SUCCESS')
					   {
						    var url = '<?php echo WB_URL; ?>';
						    ResponsePanel.html('<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Success!</h4> <a target="_blank" href="'+url+'print_tc?q=preview&req='+result[1]+'">Click here to print T.C.</a></div>');
							$('#tc_form')[0].reset();
							
							var print_url = "<?php echo WB_URL.'print_tc?q=preview&id=1'; ?>";
							window.open(print_url);
							
							var print_url = "<?php echo WB_URL.'student_tc?q=preview'; ?>";
							window.location.href=ui.tab.href;
					   }
					   else
					   {
							ResponsePanel.html(data);
					   }
				   }
				 });
		    
			e.preventDefault(); // avoid to execute the actual submit of the form.
	});
	
});
</script>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Student T.C. Report</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student T.C. Report</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                              <?php
							        $search = ''; 
									$f_date = date('d-m-Y'); $t_date = date('d-m-Y'); 
									$from_date = ''; $to_date = '';
									$admission_no = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['from_date']))
										{
											$from_date = $_GET['from_date'];
											$f_date = $_GET['from_date'];
										}
										if(isset($_GET['to_date']))
										{
											$to_date = $_GET['to_date'];
											$t_date = $_GET['to_date'];
										}
										
										if(isset($_GET['admission_no']))
										{
											$admission_no = $_GET['admission_no'];
										}
									}
							  ?>
                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'report_student_tc' ?>">
                                            <input type="hidden" name="q" value="view" />
                                                From : 
                                                <input type="text" style="width:120px;"  data-date="<?php echo $f_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $f_date; ?>" class="datepicker span5" name="from_date" required>
                                                To : 
                                                <input type="text" style="width:120px;"  data-date="<?php echo $t_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $t_date; ?>" class="datepicker span5" name="to_date" required>
                                                 Admission No. : 
                                                <input type="text" name="admission_no"  style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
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
                                      <th>Date</th>
                                      <th>Sl. No.</th>
                                      <th>Admission No.</th>
                                      <th>Student Name</th>
                                      <th>Character</th>
                                      <th>Left on</th>
                                      <th>Promotion</th>
                                      
                                      <th>T.C.</th>
                                      <th>Migration</th>
                                      <th>Character</th>
                                      <th>Duration</th>
                                      <th width="100px;">Edit</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  $total_due_amt= 0;
								  
								     $cnt = 1;
									//if(isset($_GET['search']))
									//{ 
								     search_student_tc($from_date, $to_date, $admission_no);
									
									 while($row = mysqli_fetch_array($searchstudenttc)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <?php 
										  $t_date = date('Y-m-d', strtotime($row['tr_date']));
										  ?>
                                          <td><?php echo $t_date; ?></td>
                                          <td><?php echo $row['sl_no']; ?></td>
                                          <td><?php echo $row['admission_no']; ?></td>
                                          <td><?php echo $row['student_name']; ?></td>
                                          <td><?php echo $row['character_txt']; ?></td>
                                          <td><?php echo $row['left_on']; ?></td>
                                          <td><?php echo $row['promotion']; ?></td>
                                          
                                          <td>
                                              <?php if($row['std_num_name'] >= 10) { ?>
                                              <a target="_blank" class="btn btn-success btn-mini" href="<?php echo WB_URL.'print_tc_x_xii?q=preview&req='.$row['id']; ?>">Print T.C.</a>
                                              <?php } else { ?>
                                              <a target="_blank" class="btn btn-success btn-mini" href="<?php echo WB_URL.'print_tc?q=preview&req='.$row['id']; ?>">Print T.C.</a>
                                              <?php } ?>
                                              
                                              </td>
                                          <td>
                                          <?php if($row['migration_cert'] == 'Y') { ?>
                                          <a target="_blank" class="btn btn-primary btn-mini" href="<?php echo WB_URL.'print_mi?q=preview&req='.$row['id']; ?>">Print  Migration</a>
                                          <?php } ?>
                                         
                                          </td>
                                          
                                          <td>
                                          <?php if($row['character_cert'] == 'Y') { ?>
                                          <a target="_blank" class="btn btn-warning btn-mini" href="<?php echo WB_URL.'print_character?q=preview&req='.$row['id']; ?>">Print  Character</a>
                                          <?php } ?>
                                         
                                          </td>
                                          
                                          <td>
                                          <?php if($row['duration_cert'] == 'Y') { ?>
                                          <a target="_blank" class="btn btn-warning btn-mini" href="<?php echo WB_URL.'print_duration?q=preview&req='.$row['id']; ?>">Print Duartion</a>
                                          <?php } ?>
                                         
                                          </td>
                                          <td width="100px;"><a id="<?php echo $row['id']; ?>" class="btn btn-primary btn-mini edit_tc" href="javascript:void(0);">Edit</a>
                                          
                                          <?php if($_SESSION['authority'] == "1") { ?>
                                           <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageStudentTC/Delete_TC/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a>
                                           <?php } ?>
                                          </td>
                                          
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									//}//if 
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                      
                              </div>
                              
                              
                              
                            </div>
                      </div>
                    </div>
    
  				</div>
                
                <?php } ?>
                
            
            <?php if($action_type == 'viewonly') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student T.C. Report</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                              <?php
							        $search = ''; 
									$f_date = date('d-m-Y'); $t_date = date('d-m-Y'); 
									$from_date = ''; $to_date = '';
									$admission_no = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['from_date']))
										{
											$from_date = $_GET['from_date'];
											$f_date = $_GET['from_date'];
										}
										if(isset($_GET['to_date']))
										{
											$to_date = $_GET['to_date'];
											$t_date = $_GET['to_date'];
										}
										
										if(isset($_GET['admission_no']))
										{
											$admission_no = $_GET['admission_no'];
										}
									}
							  ?>
                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'report_student_tc' ?>">
                                            <input type="hidden" name="q" value="viewonly" />
                                                From : 
                                                <input type="text" style="width:120px;"  data-date="<?php echo $f_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $f_date; ?>" class="datepicker span5" name="from_date" required>
                                                To : 
                                                <input type="text" style="width:120px;"  data-date="<?php echo $t_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $t_date; ?>" class="datepicker span5" name="to_date" required>
                                                 Admission No. : 
                                                <input type="text" name="admission_no"  style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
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
                                      <th>Date</th>
                                      <th>Sl. No.</th>
                                      <th>Admission No.</th>
                                      <th>Student Name</th>
                                      <th>Character</th>
                                      <th>Left on</th>
                                      <th>Promotion</th>
                                      
                                      <th>T.C.</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  $total_due_amt= 0;
								  
								     $cnt = 1;
									//if(isset($_GET['search']))
									//{ 
								     search_student_tc($from_date, $to_date, $admission_no);
									
									 while($row = mysqli_fetch_array($searchstudenttc)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <?php 
										  $t_date = date('Y-m-d', strtotime($row['tr_date']));
										  ?>
                                          <td><?php echo $t_date; ?></td>
                                          <td><?php echo $row['sl_no']; ?></td>
                                          <td><?php echo $row['admission_no']; ?></td>
                                          <td><?php echo $row['student_name']; ?></td>
                                          <td><?php echo $row['character_txt']; ?></td>
                                          <td><?php echo $row['left_on']; ?></td>
                                          <td><?php echo $row['promotion']; ?></td>
                                          
                                          <td>
                                              <?php if($row['std_num_name'] >= 10) { ?>
                                              <a target="_blank" class="btn btn-success btn-mini" href="<?php echo WB_URL.'print_tc_x_xii?q=preview&req='.$row['id']; ?>">Print T.C.</a>
                                              <?php } else { ?>
                                              <a target="_blank" class="btn btn-success btn-mini" href="<?php echo WB_URL.'print_tc?q=preview&req='.$row['id']; ?>">Print T.C.</a>
                                              <?php } ?>
                                              
                                              </td>
                                          
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									//}//if 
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


<div id="myModal" class="modal">

  <!-- Modal content -->
  <div class="modal-content" id="modal-content">
    <span class="closeform">&times;</span>
    
       <div class="container-fluid" id="TCDetails">
                    
    
  	  </div>
     
  </div>

</div>

<?php 
get_index_footer();
?>