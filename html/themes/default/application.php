<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='aview' && $action_type !=='adm' && $action_type !=='testfee' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='scrutiny'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}

get_fin_year();
?>
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
        var modal_filter = document.getElementById("myModalFilter");
        var close_filter = document.getElementsByClassName("close-filter")[0];
      
        	  // When the user clicks on <span> (x), close the modal
        close_filter.onclick = function() {
          modal_filter.style.display = "none";         ;
        }
       
        window.onclick = function(event) {
          if (event.target == modal) {
            modal_filter.style.display = "none";
          }
        }
        

     $("#select_for_adm_btn").click(function() {

        var selected = new Array();
 
            //Reference the CheckBoxes and insert the checked CheckBox value in Array.
            $(".tbl_appl input[type=checkbox]:checked").each(function () {
                selected.push(this.value);
            });
            
            var saplid = '';
            //Display the selected CheckBox values.
            if (selected.length > 0) {
               saplid = selected.join(",");    
            }
           
            $('#s_aplid').val(saplid);
		 
		 modal_filter.style.display = "block";
     });
     
     $("#fee_concession_type").change(function() {
        
        var c_type = $(this).val();
        if(c_type == 'F')
        {
            $('.cls_fsconcessamt').show();
        }
        else
        {
            $('.cls_fsconcessamt').hide();
        }
     });
     
     
     
     $("#a_form").submit(function(e) {
		    
            var cid_b = $("#cid_b").val();
            
			var action_type_html = $("#submit_adm_btn").html();
			
			$("#submit_adm_btn").html('Processing...'); 
	        $('#submit_adm_btn').prop('disabled',true);
			
		    var ResponsePanel = $('#response_txt_a'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-striped active"><div class="bar" style="width: 60%;"></div></div>');
			
			var url = "<?php echo WB_URL.'users/manageScrutiny/' ?>"; // the script where you handle the form input.
			$.ajax({
				   type: "POST",
				   url: url,
				   data: new FormData(this), // serializes the form's elements.
				   contentType: false,
				   cache: false,
				   processData:false,
				   success: function(data)
				   {
					   var res_txt = data.trim();
					   var result = res_txt.split('|');
					   if(result[0] == 'SUCCESS')
					   {
						   var url = '<?php echo WB_URL; ?>';
						    ResponsePanel.html('<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Success!</h4></div>');
							$('#a_form')[0].reset();
							
							$("#submit_adm_btn").html(action_type_html); 
			                $('#submit_adm_btn').prop('disabled',false);
						    setTimeout(function() {
											window.location.replace(url+'application?q=aview');
									}, 1000);
					   }
					   else
					   {
					       $("#submit_adm_btn").html(action_type_html); 
			                $('#submit_adm_btn').prop('disabled',false);
			                
							ResponsePanel.html(data);
					   }
				   }
				 });
		
			e.preventDefault(); // avoid to execute the actual submit of the form.
	});
    
    $("#adm_form").submit(function(e) {
		    
           
			var action_type_html = $("#submit_btn").html();
			
			$("#submit_btn").html('Processing...'); 
	        $('#submit_btn').prop('disabled',true);
			
		    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-striped active"><div class="bar" style="width: 60%;"></div></div>');
			
			var url = "<?php echo WB_URL.'users/manageScrutiny/' ?>"; // the script where you handle the form input.
			$.ajax({
				   type: "POST",
				   url: url,
				   data: new FormData(this), // serializes the form's elements.
				   contentType: false,
				   cache: false,
				   processData:false,
				   success: function(data)
				   {
					   var res_txt = data.trim();
					   var result = res_txt.split('|');
					   if(result[0] == 'SUCCESS')
					   {
						   var url = '<?php echo WB_URL; ?>';
						    ResponsePanel.html('<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Success!</h4></div>');
							$('#adm_form')[0].reset();
							
							$("#submit_btn").html(action_type_html); 
			                $('#submit_btn').prop('disabled',false);
			                
			                var print_url = "<?php echo WB_URL.'print_feereceipt_a?q=view&req='; ?>"+result[1];
							window.open(print_url);
							
						    setTimeout(function() {
											window.location.replace(url+'application?q=aview');
									}, 1000);
					   }
					   else if(result[0] == 'SUCCESSTF')
					   {
						   var url = '<?php echo WB_URL; ?>';
						    ResponsePanel.html('<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Success!</h4></div>');
							$('#adm_form')[0].reset();
							
							$("#submit_btn").html(action_type_html); 
			                $('#submit_btn').prop('disabled',false);
			                
			                var print_url = "<?php echo WB_URL.'print_form_testfee?q=view&req='; ?>"+result[1];
    						window.open(print_url);
							
						    setTimeout(function() {
											window.location.replace(url+'application?q=aview');
									}, 1000);
					   }
					   else
					   {
					       $("#submit_btn").html(action_type_html); 
			                $('#submit_btn').prop('disabled',false);
			                
							ResponsePanel.html(data);
					   }
				   }
				 });
		
			e.preventDefault(); // avoid to execute the actual submit of the form.
	});
	
	$("#print").click(function() {
		 
		  var finyear = $('#finyear').val();
		  var std = $('#std').val();
		 
		  var category = $('input[name="category"]:checked').val();
		  var app_status = $('#app_status').val();
          var url  = '<?php echo WB_URL.'print_app' ?>';

		 var UrlToPass = url+'?q=printapp&finyear='+finyear+'&std='+std+'&category='+category+'&app_status='+app_status+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
});
</script>

<style>
    /*.frm-lefts*/
    /*{*/
    /*    float:left;*/
    /*    width:140px;*/
    /*}*/
</style>

<style>
.modal-header-filter .close-filter {
    margin-top: -27px !important;
}
.radio input[type="radio"], .checkbox input[type="checkbox"]{
    margin-left:0px !important;
}

/* The Modal (background) */
.modalFilter {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content/Box */
.modal-content-filter {
  background-color: #fefefe;
  margin: 15% auto; /* 15% from the top and centered */
  padding: 20px;
  border: 1px solid #888;
  width: 40%; /* Could be more or less, depending on screen size */
}

/* The Close Button */
.close-filter {
  color: #aaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close-filter:hover,
.close-filter:focus {
  color: black;
  text-decoration: none;
  cursor: pointer;
}
</style>

<!-- The Modal -->
<!-- The Modal -->
<div class="modalFilter" id="myModalFilter">
  <div class="modal-dialog-filter">
    <div class="modal-content-filter">
<form class="form-horizontal" method="post" id="a_form"  onsubmit='return validateForm()'>
     <input type="hidden" name="action" value="Select_for_Admission" />
      <input type="hidden" name="s_aplid" id="s_aplid" value="" />
      <!-- Modal Header -->
       <div id="response_txt_a"></div>
      <div class="modal-header-filter">
          
        <h4 class="modal-title-filter" style="color:#0072ff;">Select for Admission</h4>
       
        <button type="button" class="close-filter" data-dismiss="modal">&times;</button>
      </div>
      <?php
      $f_date = date('d-m-Y');
      $t_date = date('d-m-Y');
      ?>
      <!-- Modal body -->
      <div class="modal-body-filter" id="model_content_filter">
          <!--<h6 class="modal-title-filter" style="color:#0072ff;">Date</h6>-->
         
           <div class="frm-lefts">
           
               <span> Date : </span>
                   <input type="text"  class="span6 m-wrap"  data-date="<?php echo $f_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $f_date; ?>" class="datepicker" name="slct_date" required>
              </div>
              <!--
              <div class="frm-lefts">
                <span> To Date : </span>
                   <input type="text"  data-date="<?php echo $t_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $t_date; ?>" class="datepicker" name="to_date" required>
               </div>   
               -->
      </div>
      

      <!-- Modal footer -->
      <div class="modal-footer-filter" style="padding-top:15px;">
        <button type="submit" class="btn btn-success submit_adm" id="submit_adm_btn" data-dismiss="modal">Submit</button>
      </div>
    </form>
    </div>
  </div>
</div>


<div id="content">
  
              <?php if($action_type == 'view') { ?>
              
              <div id="content-header">
                    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
                    <h1>New Application</h1>
                  </div>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                     
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>New Application</h5>
                                 <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'review_application?q=view' ?>" class="btn btn-warning">Review Applications</a>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <!--
                                      <th width="70px;">Sl. No.</th>-->
                                    
                                      <th>Apl No.</th>
                                      <th>Name</th>
                                     <!-- <th>Father Name</th>
                                      <th>Gender</th>
                                      <th>DOB</th>
                                      <th>Mobile No.</th>
                                      <th>Email Id</th>-->
                                      <th>Image</th>
                                      <th>Religion</th>
                                      <th>Caste</th>
                                      <th>Category</th>
                                      
                                      <th>Paid</th>
                                      <th>Paid Amount</th>
                                      <th>Details</th>
                                      <?php if($_SESSION['authority'] == 1) { ?>
                                      <!--<th>Delete</th>-->
                                      <?php } ?>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_application();
									 while($row = mysqli_fetch_array($getapplication)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                     <?php /*?> 
                                      <td width="70px;"><center><?php echo $cnt ?></td><?php */?>
                                     
                                      <td><?php echo $row['application_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      
                                      
                                      <td>
                                      <img src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$row['photo']; ?>" alt="Smiley face" height="220" width="260"/>
                                    <br/>  <img src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$row['photo_parent']; ?>" alt="Smiley face" height="220" width="260"/>
                                    <br/>  <img src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$row['document_file']; ?>" alt="Smiley face" height="220" width="260"/>
                                      
                                      </td>
                                      
                                      <td><?php echo $row['religion_name']; ?>
                                      <?php if(!empty($row['religion_image'])) { ?>
                                      <br/> <img src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$row['religion_image']; ?>" alt="Smiley face" height="220" width="260"/>
                                      <?php } ?>
                                      </td>
                                      <td><?php echo $row['caste_name']; ?>
                                      <?php if(!empty($row['caste_image'])) { ?>
                                      <br/> <img src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$row['caste_image']; ?>" alt="Smiley face" height="220" width="260"/>
                                      <?php } ?>
                                      </td>
                                      <td><?php echo $row['category_name']; ?>
                                      <?php if(!empty($row['category_image'])) { ?>
                                      <br/> <img src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$row['category_image']; ?>" alt="Smiley face" height="220" width="260"/>
                                      <?php } ?>
                                      </td>
                                      
                                      <?php /*?><td><?php echo $row['father_name']; ?></td>
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo $row['dob']; ?></td>
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      <td><?php echo $row['email_id']; ?></td><?php */?>
                                      
                                      <?php if($row['paid'] == "Y") { ?>
                                      <td style="background:#10f937"><?php echo $row['paid']; ?></td>
                                      <?php } else { ?>
                                      <td style="background:#d40000"><?php echo $row['paid']; ?></td>
                                      <?php } ?>
                                      
                                      <td><?php echo $row['paid_amt']; ?></td>
                                      
                                      <td width="100px;"><a target="_blank" href="<?php echo WB_URL.'application_details?q=view&req='.$row['id']; ?>" class="btn btn-primary btn-mini">View Details</a></td>
                                      <?php if($_SESSION['authority'] == 1) { ?>
                                     <?php /*?> <td width="100px;"><a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageApplication/Delete_Application/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td><?php */?>
                                      <?php } ?>
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                    
                                  </tbody>
                                </table>
                              </div>
                            </div>
                        
                      </div>
                    </div>
    
  				</div>
                    
     <?php } ?>
     
     
     <?php if($action_type == 'aview') { ?>
              
              <div id="content-header">
                    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
                    <h1>Applications</h1>
              </div>
              
              
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                     
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>View Applications</h5>
                                 
                              </div>
                              
                              <div class="widget-content nopadding" >
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search Student</h5>
                                          </div>
                                          <div class="widget-content" style="float: left;">
                                          
                               <?php
							         $search = ''; $finyear = ''; $category = 'All'; $app_status = 'All'; $income = 'All'; $std = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['finyear']))
										{
											$finyear = $_GET['finyear'];
										}
										
										if(isset($_GET['std']))
										{
											$std = $_GET['std'];
										}
										
										
										if(isset($_GET['category']))
										{
											$category = $_GET['category'];
										}
										
										if(isset($_GET['app_status']))
										{
											$app_status = $_GET['app_status'];
										}
										
										if(isset($_GET['income']))
										{
											$income = $_GET['income'];
										}
										
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'application' ?>">
                                            <div class="frm-lefts">
                                            <input type="hidden" name="q" value="aview" />
                                               <span> Academic Year : </span>
                                                <select name="finyear" id="finyear" required style="width:220px;">
													<?php
													$cnt_f=1;
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                           if($cnt_f==1)
                                                              {
                                                                $s_finyear = $row_finyear['finyear'];
                                                              }
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php $cnt_f++; } ?>
                                               </select>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                Class :
                                                <select name="std" id="std" style="width:220px;">
                                                        <option value="All">All</option>
                                                        <?php
                                                          get_application_link_std_list($s_finyear);
                                                          while($row_sl = mysqli_fetch_array($getapplicationlinkstdlist)) {
															  if($row_sl['id'] < 30) {
                                                        ?>
                                                         <option value="<?php echo $row_sl['id'] ?>" <?php if($std == $row_sl['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sl['name'] ?></option>
                                                         <?php } } ?>
                                                 </select>
                                               </div>
                                               
                                               <!--
                                               <div class="frm-lefts">
                                                Category :
                                                <select name="category" id="category" style="width:220px;">
                                                        <option value="All">All</option>
                                                        <?php
                                                          get_category();
                                                          while($row_category = mysqli_fetch_array($getcategory)) {
                                                        ?>
                                                         <option value="<?php echo $row_category['id'] ?>" <?php if($category == $row_category['id']) { echo 'selected="selected"'; } ?>><?php echo $row_category['name'] ?></option>
                                                         <?php } ?>
                                                 </select>
                                               </div>
                                                -->
                                                
                                                <div class="frm-lefts">
                                                Income : 
                                                <select name="income" id="income" style="width:220px;">
                                                        <option value="All" <?php if($income == "All") { echo 'selected="selected"'; } ?>>All</option>
                                                        <option value="250000" <?php if($income == "250000") { echo 'selected="selected"'; } ?>>Above 250000</option>
                                                     
                                                 </select>
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                Status : 
                                                <select name="app_status" id="app_status" style="width:220px;">
                                                        <option value="All" <?php if($app_status == "All") { echo 'selected="selected"'; } ?>>All</option>
                                                        <option value="P" <?php if($app_status == "P") { echo 'selected="selected"'; } ?>>Not Selected</option>
                                                        <option value="S" <?php if($app_status == "S") { echo 'selected="selected"'; } ?>>Selected</option>
                                                        <option value="TA" <?php if($app_status == "TA") { echo 'selected="selected"'; } ?>>Taken Admission</option>
                                                        <option value="A" <?php if($app_status == "A") { echo 'selected="selected"'; } ?>>Approved</option>
                                                        <option value="H" <?php if($app_status == "H") { echo 'selected="selected"'; } ?>>Hold</option>
                                                        <option value="D" <?php if($app_status == "D") { echo 'selected="selected"'; } ?>>Declined</option>
                                                 </select>
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                Category :
                                                <input type="radio" name="category" value="All" <?php if($category == "All") { echo 'checked'; } ?>/>All &nbsp;&nbsp;&nbsp;&nbsp;
                                                <input type="radio" name="category" value="G" <?php if($category == "G") { echo 'checked'; } ?> />General  &nbsp;&nbsp;&nbsp;&nbsp;
                                                <input type="radio" name="category" value="T" <?php if($category == "T") { echo 'checked'; } ?>/>Emp. &nbsp;&nbsp;&nbsp;&nbsp;
                                                <input type="radio" name="category" value="S" <?php if($category == "S") { echo 'checked'; } ?>/>Sibling
                                               </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                <button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>
                                                </div>
                                                
                                                <?php if($_SESSION['authority'] == "1") { ?>
                                                <div class="frm-lefts">
                                                <input type="button" name="Print" id="print" value="Print All" class="btn btn-success">
                                                </div>
                                                <?php } ?>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <?php
							      category_count_applications($finyear, $category, $std, $income);
								  echo '<p style="color: #006dcc;  margin-left: 10px; font-weight: bold;">No. of Applications : '.$category_no_of_appl.' (Boys - '.$category_no_of_appl_boy.', Girls - '.$category_no_of_appl_girl.')</p>';
							  ?>
                              
                              
                              <div class="widget-content nopadding">
                              
                                
                                
                                <button type="button" id="select_for_adm_btn" class="btn btn-info">Proceed for Admission</button>
                                
                                
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <!--<th width="50px;"><input type="checkbox" id="title-checkbox" name="title-checkbox" /></th>
                                      <th width="70px;">Sl. No.</th>-->
                                      
                                      
                                      <th>Select</th>
                                      <th>Regis.No</th>
                                      <th>Form No.</th>
                                      <th>Reg Dt</th>
                                      <th>Class</th>
                                      <th>Name</th>
                                      <th>Father's Name</th>
                                      <th>Gender</th>
                                      <th>DOB</th>
                                      <th>Mobile</th>
                                      <th>Paid Amount</th>
                                      <th>Status</th>
                                      
                                      <?php if($_SESSION['authority'] == 1 || $_SESSION['authority'] == 0) { ?>
                                      
                                      <th>Action</th>
                                      
                                      <th>Action</th>
                                      <?php } ?>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     search_applications($finyear, $category, $app_status, $std, $income);
									 
									 while($row = mysqli_fetch_array($searchapplication)) {
								  ?>
                                  
                                    <tr class="gradeX tbl_appl">
                                     <?php /*?> <td width="50px;"><center><input type="checkbox" name="fsid[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
                                      <td width="70px;"><center><?php echo $cnt ?></td><?php */?>
                                      <td width="50px;"><center><input type="checkbox" name="aplid[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
                                      <td><?php echo $row['application_no']; ?>
                                      <?php
                                       if($row['payment_mode'] == 'ONLINE')
                                       {
                                           echo '<span class="label label-success">ONLINE</span>';
                                       }
                                      ?>
                                      </td>
                                      <td><?php echo $row['application_no']; ?></td>
                                      <td><?php echo date('d-m-Y',strtotime($row['tr_date'])); ?></td>
                                      <td><?php echo $row['std_name']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      
                                      <td><?php echo $row['father_name']; ?></td>
                                      <td><?php echo $row['sex']; ?></td>
                                      
                                      <td><?php echo date('d-m-Y',strtotime($row['dob'])); ?></td>
                                      
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      
                                      <td><?php echo $row['paid_amt']; ?></td>
                                      
                                      <td>
                                           <?php if($row['status'] == "P") {
											   
											   echo '<span class=" btn btn-warning btn-mini">New Application</span>';
										   } else if($row['status'] == "A") {
											  
											    echo '<span class=" btn btn-warning btn-mini">Approved</span>';
										   } else if($row['status'] == "H") {
											  
											    echo '<span class=" btn btn-danger btn-mini">Hold</span>';
										   } else if($row['status'] == "R") {
											  
											   echo '<span class=" btn btn-danger btn-mini">Rejected</span>';
										   } else if($row['status'] == "S") {
											   
											   if($row['adm_status'] == "Y")
											   {
											       echo '<span class="btn btn-green btn-mini">Admission Taken</span>';
											   }
											   else if($row['adm_status'] == "W")
											   {
											       echo '<span class="btn btn-success btn-mini">In process...</span>';
											   }
											   else
											   {
											       echo '<span class="btn btn-darkgreen btn-mini"style="cursor: no-drop;">Selected</span>';
											       ?>
											       <br>
											       <a target="_blank" href="<?php echo WB_URL.'application?q=adm&req='.$row['id']; ?>" class="btn btn-green btn-mini">Take Admission</a>
											       <?php
											   }
										   }
                                           ?>
                                      </td>
                                      
                                      <?php /*?><td width="100px;"><a target="_blank" href="<?php echo WB_URL.'application_details?q=view&req='.$row['id']; ?>" class="btn btn-primary btn-mini">View Details</a></td><?php */?>
                                      

                                      <?php if($_SESSION['authority'] == 1 || $_SESSION['authority'] == 0) { ?>
                                     <?php /*?> <td width="100px;"><a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageApplication/Delete_Application/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td><?php */?>
                                        
                                       <!--application_details_lkg_ix-->
                                      <td width="100px;">
                                          <?php if($row['std_id'] == "29") { ?>
                                          <a target="_blank" href="<?php echo WB_URL.'application_details_xi?q=view&req='.$row['id']; ?>" class="btn btn-primary btn-mini"><i class="icon-print"></i> Print Form</a>
                                          <?php } else if($row['std_id'] == "16") { ?>
                                          <a target="_blank" href="<?php echo WB_URL.'application_details?q=view&req='.$row['id']; ?>" class="btn btn-primary btn-mini"><i class="icon-print"></i> Print Form</a>
                                          <?php } else { ?>
                                          <a target="_blank" href="<?php echo WB_URL.'application_details?q=view&req='.$row['id']; ?>" class="btn btn-primary btn-mini"><i class="icon-print"></i> Print Form</a>
                                          <?php } ?>
                                          <br>
                                          <a target="_blank" href="<?php echo WB_URL.'print_xi_reg?q=view&req='.$row['id']; ?>" class="btn btn-success btn-mini"><i class="icon-print"></i> Print Receipt</a>
                                      </td>  
                                     
                                      <td width="100px;">
                                          <!--<a target="_blank" href="<?php echo WB_URL.'ApplicationScrutiny?q=view&appreq='.$row['id']; ?>" class="btn btn-info btn-mini">View Details</a>-->
                                          
                                          <?php if($row['test_fee'] > 0) { ?>
                                          <a target="_blank" href="<?php echo WB_URL.'print_form_testfee?q=view&req='.base64_encode(urlencode($row['id'])); ?>" class="btn btn-primary btn-mini"><i class="icon-edit"></i> Form Fee <?php echo ' (Received)'; ?></a>
                                          <?php } else { ?>
                                          <a target="_blank" href="<?php echo WB_URL.'application?q=testfee&req='.$row['id']; ?>" class="btn btn-primary btn-mini"><i class="icon-edit"></i> Form Fee </a>
                                          <?php } ?>
                                          <br>
                                          <a target="_blank" href="<?php echo WB_URL.'admission_form?q=edit&edit='.$row['id']; ?>" class="btn btn-info btn-mini"><i class="icon-edit"></i> Edit Details</a>
                                          <br>
                                         <?php if($row['status'] == "R") { ?>
                                            <span class="btn btn-danger btn-mini" style="cursor: no-drop;opacity: .4;">Rejected</span>
                                         <?php } else { ?>
                                        <a onclick="return confirm('Are you sure?')" href="<?php echo WB_URL.'users/manageAdmissionForm/Re_Application/'.$row['id']; ?>" class="btn btn-danger btn-mini">Reject</a>
                                        <?php } ?>
                                        
                                        </td>
                                        
                                      <?php } ?>
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                 <!-- Hidden Table -->
                                 <table class="table table-bordered data-table1" id="example_export" style="display:none;">
                                  <thead>
                                    <tr>
                                     
                                      <th>Form No.</th>
                                      <th>Class</th>
                                      <th>Candidate's Name</th>
                                      <th>Gender</th>
                                      <th>Date of Birth</th>
                                      <th>Place of Birth</th>
                                      <th>Dist. of Birth</th>
                                      <th>State of Birth</th>
                                      <th>Aadhar No. of Candidate</th>
                                      <th>TATA Steel Employee</th>
                                      <th>Personal No.</th>
                                      <th>Employee Mobile No.</th>
                                      <th>Dept. No.</th>
                                      <th>Medical No.</th>
                                      
                                      <th>Sibling</th>
                                      <th>Sibling's Reg. No.</th>
                                      <th>Sibling's Name</th>
                                      
                                      <th>Religion</th>
                                      
                                      <th>Category</th>
                                      
                                      <th>Father's Name</th>
                                      <th>Father's Qualification</th>
                                      <th>Father's Occupation</th>
                                      <th>Father's Firm</th>
                                      <th>Father's Designation</th>
                                      <th>Father's Annual Income</th>
                                      <th>Father's Mobile No.</th>
                                      <th>Father's Email ID</th>
                                      
                                      <th>Mother's Name</th>
                                      <th>Mother's Qualification</th>
                                      <th>Mother's Occupation</th>
                                      <th>Mother's Firm</th>
                                      <th>Mother's Designation</th>
                                      <th>Mother's Annual Income</th>
                                      <th>Mother's Mobile No.</th>
                                      <th>Mother's Email ID</th>
                                      
                                      <th>Address</th>
                                      <th>District</th>
                                      <th>City</th>
                                      <th>State</th>
                                      <th>Pincode</th>
                                      
                                      <th>Guardian's Name</th>
                                      <th>Relation with Guardian</th>
                                      <th>Guardian's Occupation</th>
                                      <th>Guardian's Designation</th>
                                      <th>Guardian's Annual Income</th>
                                      <th>Guardian's Mobile No.</th>
                                      <th>Guardian's Email ID</th>
                                     
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     search_applications($finyear, $category, $app_status, $std, $income);
									 
									 while($row = mysqli_fetch_array($searchapplication)) {
								  ?>
                                  
                                    <tr class="gradeX tbl_appl">
                                    
                                      <td><?php echo $row['application_no']; ?></td>
                                      <td><?php echo $row['std_name']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo $row['dob']; ?></td>
                                      <td><?php echo $row['birth_place']; ?></td>
                                      <td><?php echo $row['birth_district']; ?></td>
                                      <td><?php echo $row['birth_state']; ?></td>
                                      <td><?php echo $row['student_aadhar']; ?></td>
                                      
                                      <td><?php echo $row['tatasteel_emp']; ?></td>
                                      <td><?php echo $row['t_personal_no']; ?></td>
                                      <td><?php echo $row['t_mobile_no']; ?></td>
                                      <td><?php echo $row['t_dept_no']; ?></td>
                                      <td><?php echo $row['t_medical_no']; ?></td>
                                      
                                      <td><?php echo $row['sibling_studying']; ?></td>
                                      <td><?php echo $row['sibling_regno']; ?></td>
                                      <td><?php echo $row['sibling_name']; ?></td>
                                      
                                      <td><?php echo $row['religion_name']; ?></td>
                                      <td><?php echo $row['category_name']; ?></td>
                                      
                                      <td><?php echo $row['father_name']; ?></td>
                                      <td><?php echo $row['father_qualification']; ?></td>
                                      <td><?php echo $row['father_occupation']; ?></td>
                                      <td><?php echo $row['father_firm_name']; ?></td>
                                      <td><?php echo $row['father_designation']; ?></td>
                                      <td><?php echo $row['father_income']; ?></td>
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      <td><?php echo $row['email_id']; ?></td>
                                      
                                      <td><?php echo $row['mother_name']; ?></td>
                                      <td><?php echo $row['mother_qualification']; ?></td>
                                      <td><?php echo $row['mother_occupation']; ?></td>
                                      <td><?php echo $row['mother_firm_name']; ?></td>
                                      <td><?php echo $row['mother_designation']; ?></td>
                                      <td><?php echo $row['mother_income']; ?></td>
                                      <td><?php echo $row['mother_mobile_no']; ?></td>
                                      <td><?php echo $row['mother_email_id']; ?></td>
                                      
                                      <td><?php echo $row['address']; ?></td>
                                      <td><?php echo $row['district']; ?></td>
                                      <td><?php echo $row['city']; ?></td>
                                      <td><?php echo $row['state']; ?></td>
                                      <td><?php echo $row['pincode']; ?></td>
                                      
                                      <td><?php echo $row['g_f_name']; ?> <?php echo $row['g_m_name']; ?> <?php echo $row['g_l_name']; ?></td>
                                      <td><?php echo $row['g_relation_w_cand']; ?></td>
                                      <td><?php echo $row['g_occupation']; ?></td>
                                      <td><?php echo $row['g_designation']; ?></td>
                                      <td><?php echo $row['g_annual_income']; ?></td>
                                      <td><?php echo $row['g_mobile_no']; ?></td>
                                      <td><?php echo $row['g_email_id']; ?></td>
                                     
                                      
                                      
                                      
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                    
                                  </tbody>
                                </table>
                              </div>
                            </div>
                        
                      </div>
                    </div>
    
  				</div>
                    
     <?php } ?>
     
     
     <?php if($action_type == 'scrutiny') { ?>
              
              <div id="content-header">
                    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
                    <h1>Scrutiny</h1>
                  </div>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Scrutiny</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageScrutiny/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="start_scrutiny">
                              
                              <div class="control-group">
                                <label class="control-label">Academic Year</label>
                                <div class="controls">
                                      <select name="finyear" id="finyear" required style="width:220px;">
                                        <?php
                                          get_all_fin_year_desc();
                                          while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                        ?>
                                         <option value="<?php echo $row_finyear['finyear'] ?>"><?php echo $row_finyear['from_to'] ?></option>
                                         <?php } ?>
                                   </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Category</label>
                                <div class="controls">
                                     <select name="category" style="width:220px;">
                                            <option value="All">All</option>
                                            <?php
                                              get_category();
                                              while($row_category = mysqli_fetch_array($getcategory)) {
                                            ?>
                                             <option value="<?php echo $row_category['id'] ?>"><?php echo $row_category['name'] ?></option>
                                             <?php } ?>
                                     </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Application Status</label>
                                <div class="controls">
                                     <select name="app_status" style="width:220px;">
                                            <option value="All">All</option>
                                            <option value="A">Approved</option>
                                            <option value="H">Hold</option>
                                            <option value="D">Declined</option>
                                     </select>
                                </div>
                              </div>
                              
                              <div class="form-actions">
                                <input type="submit" value="Start Scrutiny" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
     <?php } ?>
     
     
     <?php if($action_type == 'adm') { 
			
	              $app_id = $_REQUEST['req'];	
	              get_application_details($app_id);
				  $s_finyear = $app_fin_year;
				  
				  get_fin_year_details($s_finyear);
				  
				  $section_id = 'All';
				  if($std_id == '29')
				  {
				      $section_id = $app_section_id;
				  }
				  
				  if($adm_status == 'Y')
				  {
				      exit;
				  }
			?>
               
               <div class="container-fluid"><hr>
               <div id="response_txt"></div>
                <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageScrutiny/' ?>" name="basic_form" id="adm_form" onsubmit='return validateForm()'>
                            <input type="hidden" name="action" value="Take_Admission">
                            <input type="hidden" name="app_id" value="<?php echo $app_id; ?>">
                            
                   <div class="row-fluid">
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Application Details</h5>
                            </div>
                            <div class="widget-content nopadding">
                                
                                <div class="control-group">
                                  <label class="control-label">Application No.</label>
                                  <div class="controls">
                                    <input type="text" name="receipt_no" class="span5" placeholder="" required readonly="readonly" value="<?php echo $application_no; ?>"  />
                                   
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Candidate's Name</label>
                                  <div class="controls">
                                    <input type="text" name="receipt_no" class="span5" placeholder="" required readonly="readonly" value="<?php echo $student_name; ?>"  />
                                   
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Class</label>
                                  <div class="controls">
                                    <input type="text" name="receipt_no" class="span5" placeholder="" required readonly="readonly" value="<?php echo $std_name; ?>"  />
                                   
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label red-lebel">Fee Plan From</label>
                                  <div class="controls">
                                    <select name="feeplan_month" required class="span5">
                                        
                                            <?php
                                            $start_date = $n_fin_from_date;
                                            $end_date = $n_fin_to_date;
                                              while(strtotime($start_date) <= strtotime($end_date)) {
                                            ?>
                                             <option value="<?php echo $start_date; ?>"><?php echo date('F Y', strtotime($start_date)); ?></option>
                                             <?php $start_date = date ("Y-m-d", strtotime("+1 month", strtotime($start_date)));
                                             } ?>
                                    </select>
                                   
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Section</label>
                                  <div class="controls">
                                    <select name="section" required class="span5">
                                        <option value="">--- Choose Section</option>
                                            <?php
                                              get_std_section($std_id);
                                              while($row_sec = mysqli_fetch_array($getstdsection)) {
                                            ?>
                                             <option value="<?php echo $row_sec['id'] ?>"><?php echo $row_sec['name'] ?></option>
                                             <?php } ?>
                                    </select>
                                   
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Date of Admission</label>
                                  <div class="controls">
                                    <input type="text" name="adm_date" id="adm_date" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5"  required />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Payment Valid From</label>
                                  <div class="controls">
                                    <input type="text" name="pmt_date" id="pmt_date" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5"  required />
                                    
                                    <input type="time" name="pmt_time" id="pmt_time" value="<?php echo date('H:i'); ?>" class="span5"  required />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Payment Valid To</label>
                                  <div class="controls">
                                    <input type="text" name="pmt_date1" id="pmt_date1" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5"  required />
                                    
                                    <input type="time" name="pmt_time1" id="pmt_time1" value="<?php echo date('H:i'); ?>" class="span5"  required />
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Admission No.</label>
                                  <div class="controls">
                                    <input type="text" name="adm_no" class="span5" placeholder="" required value="<?php //echo $std_name; ?>"  />
                                   
                                  </div>
                                </div>
                                
                                 <div class="control-group">
                                  <label class="control-label">House</label>
                                  <div class="controls">
                                     <select name="house" required style="width:220px;">
                                        <?php
    									get_group();
    									while($row_g = mysqli_fetch_array($getgroup)) {
    									?>
                                         <option value="<?php echo $row_g['group_code']; ?>"><?php echo $row_g['name']; ?></option>
                                        <?php } ?> 
                                       </select>
                                   
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Received Amount</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="received_amount" id="received_amount" placeholder="" required value=""  />
                                  </div>
                                </div>
                                
                                
                                <div class="control-group">
                                  <label class="control-label">Mode of Payment</label>
                                  <div class="controls">
                                    <select name="payment_mode" class="span11">
                                        <option value="POS" selected="selected">POS</option>
                                        <option value="POSH">POS HDFC</option>
                                        <option value="POSA">POS AXIS</option>
                                        <option value="UPI">UPI</option>
                                        <option value="BANK">BANK</option>
                                        <option value="BANKH">BANK HDFC</option>
                                        <option value="BANKS">BANK SBI</option>
                                       <option value="CHEQUE">CHEQUE</option>
                                        <option value="CASH">CASH</option>
                                        <option value="ONLINE">ONLINE</option>
                                        <option value="ADJ">ADJUSTMENT</option>
                                    </select>
                                  </div>
                                </div>
                        
                                <div class="control-group">
                                  <label class="control-label">Ref. No.</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="ref_no" id="ref_no" placeholder=""  />
                                  </div>
                                </div>
                                
  
                                
                                <div class="form-actions">
                                  <button type="submit" class="btn btn-success">Submit</button>
                                  <!--<input class="btn btn-success" type="submit" name="submit" value="Save">-->
                                </div>
                              
                            </div>
                          </div>
                        </div>
                        
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Fee Plan</h5>
                            </div>
                            <div class="widget-content nopadding">
                                <div class="control-group">
                                <label class="control-label">Fee Concession</label>
                                <div class="controls">
                                   <select name="fee_concession_type" id="fee_concession_type">
                                       <option value="">--- No Concession ---</option>
                                       <option value="25">25%</option>
                                       <option value="50">50%</option>
                                       <option value="75">75%</option>
                                       <option value="100">100%</option>
                                       <option value="F">Fixed</option>
                                   </select>
                                   
                                   <!--<input type="text" name="f_concess_amt" class="span6 m-wrap" style="margin-bottom: 0px;" value="" />-->
                                   
                                </div>
                              </div>
                            </div>
                            <div class="widget-content nopadding" id="div_due_fees">
                                <style>
                                    .cls_fsconcessamt
                                    {
                                        display:none;
                                    }
                                </style>
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th width="30px;">Select</th>
                                      <th width="30px;">Concession</th>
                                      <th>Sl. No.</th>
                                      <th>Fee Category</th>
                                      <th>Fee Item</th>
                                      <!--<th>Fee Desc.</th>-->
                                      <th width="100px;">Fee Amt.</th>
                                      <th width="100px;" class="cls_fsconcessamt">Concession Amt.</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <?php
                                    $total_feeplan_amt = 0;
                                    $cnt = 1;
                                   $search = 'search';
                                     search_feestruct_section($s_finyear, $search, $std_id, 'All', $section_id);
									 while($row = mysqli_fetch_array($searchfeestruct)) {
									     
									     if($row['feecatg_name'] == 'Quarterly')
									     {
									         $f_fee_amt = $row['fee_amt'] * 3;
									         $total_feeplan_amt += $f_fee_amt;
									     }
									     else
									     {
									        $total_feeplan_amt += $row['fee_amt'];
									     }
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="50px;"><center><input type="checkbox" checked name="fsid[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
                                      <td width="50px;"><center><input type="checkbox" name="fsconcess_<?php echo $row['id']; ?>" /></td>
                                      <td width="50px;"><center><?php echo $cnt ?></td>
                                    
                                      <td><?php echo $row['feecatg_name']; ?></td>
                                      <td><?php echo $row['feeitem_name']; ?></td>
                                      <!--<td><?php echo $row['fee_desc']; ?></td>-->
                                      <td>
                                         <input name="feeamt_<?php echo $row['id']; ?>" class="span12" type="text" value="<?php echo $row['fee_amt']; ?>" />
                                      </td>
                                      <td class="cls_fsconcessamt">
                                         <input name="fsconcessamt_<?php echo $row['id']; ?>" class="span12" type="text" value="" />
                                      </td>
                            
                                </tr>
                            <?php
                            $cnt++;
                            }
                            ?>
                            			</tbody>
                            </table>
                                
                              
                            </div>
                          </div>
                          
                          
                        </div>
                 </div>
                 </form>
                   
               
                    
    
  				</div> 
  				
  				<script>
                    $(document).ready(function() {
                        $('#received_amount').val('<?php echo $total_feeplan_amt; ?>');
                    });
                </script>   
              
          <?php } ?>
          
          
          <?php if($action_type == 'testfee') { 
			
	              $app_id = $_REQUEST['req'];	
	              get_application_details($app_id);
				  $s_finyear = $app_fin_year;
				  
				  get_fin_year_details($s_finyear);
				  

				//   if($adm_status == 'Y')
				//   {
				//       exit;
				//   }
			?>
               
               <div class="container-fluid"><hr>
               <div id="response_txt"></div>
                <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageScrutiny/' ?>" name="basic_form" id="adm_form" onsubmit='return validateForm()'>
                            <input type="hidden" name="action" value="Take_Test_Fee">
                            <input type="hidden" name="app_id" value="<?php echo $app_id; ?>">
                            
                   <div class="row-fluid">
                        <div class="span6">
                          <div class="widget-box">
                            <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
                              <h5>Application Details</h5>
                            </div>
                            <div class="widget-content nopadding">
                                
                                <div class="control-group">
                                  <label class="control-label">Application No.</label>
                                  <div class="controls">
                                    <input type="text" name="form_no" class="span5" placeholder="" required readonly="readonly" value="<?php echo $application_no; ?>"  />
                                   
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Candidate's Name</label>
                                  <div class="controls">
                                    <input type="text" name="candidate_name" class="span5" placeholder="" required readonly="readonly" value="<?php echo $student_name; ?>"  />
                                   
                                  </div>
                                </div>
                                
                                <div class="control-group">
                                  <label class="control-label">Class</label>
                                  <div class="controls">
                                    <input type="text" name="std_name" class="span5" placeholder="" required readonly="readonly" value="<?php echo $std_name; ?>"  />
                                   
                                  </div>
                                </div>
                                
                                
                                
                                <div class="control-group">
                                  <label class="control-label">Form Fee</label>
                                  <div class="controls">
                                    <input type="text"  class="span11" name="test_fee" id="test_fee" placeholder="" required value="<?php if($app_test_fee > 0) echo $app_test_fee; ?>"  />
                                  </div>
                                </div>
                                
                                
                                <div class="control-group">
                                  <label class="control-label">Mode of Payment</label>
                                  <div class="controls">
                                    <select name="payment_mode" class="span11" required>
                                        <option value="">--- Select One ---</option>
                                            <option value="POS" <?php if($app_test_fee_payment_mode == "POS") { echo 'selected="selected"'; } ?>>POS</option>
                                            <option value="BANK" <?php if($app_test_fee_payment_mode == "BANK") { echo 'selected="selected"'; } ?>>BANK</option>
                                            <option value="CHEQUE" <?php if($app_test_fee_payment_mode == "CHEQUE") { echo 'selected="selected"'; } ?>>CHEQUE</option>
                                            <option value="CASH" <?php if($app_test_fee_payment_mode == "CASH") { echo 'selected="selected"'; } ?>>CASH</option>
                                            <option value="ONLINE" <?php if($app_test_fee_payment_mode == "ONLINE") { echo 'selected="selected"'; } ?>>ONLINE</option>
                                            <option value="ADJ" <?php if($app_test_fee_payment_mode == "ADJ") { echo 'selected="selected"'; } ?>>ADJUSTMENT</option>
                                    </select>
                                  </div>
                                </div>
                                
                                
                                
                                <div class="form-actions">
                                  <button type="submit" class="btn btn-success">Submit</button>
                                  <!--<input class="btn btn-success" type="submit" name="submit" value="Save">-->
                                </div>
                              
                            </div>
                          </div>
                        </div>
                        
                        <div class="span6">
                          
                          
                          
                        </div>
                 </div>
                 </form>
                   

  				</div> 
  				
  	
              
          <?php } ?>
             
            
</div>

<?php 
get_index_footer();
?>