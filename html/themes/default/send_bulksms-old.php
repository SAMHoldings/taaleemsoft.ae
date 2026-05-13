<?php
get_index_header();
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
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	$("#std").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#div_section'); 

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

<script>
$(document).ready(function() {
	
$("#sms_form").submit(function(e) {
		
		var msg = document.forms["sms_form"]["msg"].value;
		
		if(msg == '')
		{
			document.forms["sms_form"]["mesg"].style.outline = 'solid 1px red';
			document.getElementById('error_msg').innerHTML  = "Please enter Message";
			document.getElementById('error_msg').style.display = 'inline-block';
		}
		else
		{
			document.forms["sms_form"]["mesg"].style.outline = 'none';
			document.getElementById('error_msg').innerHTML  = "";
			document.getElementById('error_msg').style.display = 'none';
		}
		
		if(msg == '')
		{
			return false;
		}

		    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-striped active"><div class="bar" style="width: 60%;"></div></div>');
			
			var url = "<?php echo WB_URL.'users/manageBulkSms/'; ?>"; // the script where you handle the form input.
			$.ajax({
				   type: "POST",
				   url: url,
				   data: $("#sms_form").serialize(), // serializes the form's elements.
				   success: function(data)
				   {
					   var res_txt = data.trim();
					   var result = res_txt.split('|');
					   if(result[0] == 'SUCCESS')
					   {
						   var url = '<?php echo WB_URL; ?>';
						    ResponsePanel.html('<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Success! Request No. : '+result[1]+'</h4></div>');
							$('#sms_form')[0].reset();
							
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
    <h1>Send Bulk SMS</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Send Bulk SMS</h5>
                              </div>
                              
                              <div id="response_txt"></div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                                <?php
							         $search = ''; $std_id = ''; $section_id = ''; $admission_no = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['std']))
										{
											$std_id = $_GET['std'];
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
                            <form name="filter_from" method="get" action="<?php echo WB_URL.'send_bulksms' ?>">
                                   <input type="hidden" name="q" value="view" />
                                   
                                  Class : 
                                <select name="std" id="std" style="width:220px;">
                                   <option value="All">--- All ---</option>
                                    <?php
                                      get_std();
                                      while($row_std = mysqli_fetch_array($getstd)) {
                                    ?>
                                     <option value="<?php echo $row_std['id'] ?>" <?php if($row_std['id'] == $std_id) { echo 'selected="selected"'; } ?> ><?php echo $row_std['name'] ?></option>
                                     <?php } ?>
                                </select>
                                Section :
                                <span id="div_section">
                                <select name="section" style="width:220px;">
                                  <option value="All">--- All ---</option>
                                  <?php
                                  if(!empty($std_id)) { 
                                      get_std_section($std_id);
                                      while($row_sec = mysqli_fetch_array($getstdsection)) {
                                    ?>
                                     <option value="<?php echo $row_sec['id'] ?>" <?php if($row_sec['id'] == $section_id) { echo 'selected="selected"'; } ?> ><?php echo $row_sec['name'] ?></option>
                                     <?php } } ?>
                                </select>
                                </span>
                                
                                Admission No. : 
                                <input type="text" name="admission_no"  style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
                                
                                <input type="submit" class="btn btn-primary" name="search" value="Search" />
                            </form>
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>

                            <form name="sms_from" id="sms_form" method="post" action="#">
                             <input type="hidden" name="action" value="sendsms">
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span8">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Send</h5>
                                          </div>
                                          <div class="widget-content">
                                          <textarea class="span6" rows="4" name="msg" id="mesg" onkeyup="countChar(this)" required></textarea>
                                          <span for="mesg" generated="true" class="error-inline" id="error_msg" style="display:none;"></span>
                                          <br/>
                                          <span style="font-family:Verdana, Geneva, sans-serif; font-weight:bold; color:#009F00">Words Left : <span id="word_left"> </span></span>
                                           <input type="submit" name="sendsms" value="Send SMS" class="btn btn-success">       
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th width="70px;"><input type="checkbox" id="title-checkbox" name="title-checkbox" /></th>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Class</th>
                                      <th>Section</th>
                                      <th>Admission No.</th>
                                      <th>Student Name</th>
                                      <th>Father Name</th>
                                      <th>Mobile No.</th>
                                      <th>Mobile No. 2</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 
									if(isset($_GET['search']))
									{
								     
									 get_search_student($fin_year, $std_id, $section_id, $admission_no);
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center>
                                      <input type="checkbox" name="phonenos[<?php echo $row['id']; ?>]" value="<?php echo $row['mobile_no']; ?>"  />
                                      <input name="phone2_<?php echo $row['id']; ?>" class="span12" type="hidden" value="<?php echo $row['mobile_no_2']; ?>" />
                                      </td>
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['std_name']; ?></td>
                                      <td><?php echo $row['section_name']; ?></td>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['father_name']; ?></td>
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      <td><?php echo $row['mobile_no_2']; ?></td>

                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									}//if
								  ?>  
                                    
                                  </tbody>
                                </table>
                              </div>
                              </form>  
                            </div>
                      </div>
                    </div>    
  				</div>

                <?php } ?>
             
          
</div>

<?php 
get_index_footer();
?>