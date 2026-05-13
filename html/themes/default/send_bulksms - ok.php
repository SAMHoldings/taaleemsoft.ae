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
<style>
.error-inline
{
	color: #f00;
    margin-left: 45px;
    font-size: 14px;
	margin-top:3px;
}
</style>
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
	$("#std_group").change(function() {
		
        var sg_id = $(this).val();
		
		var divResult = $('#std'); 

			var UrlToPass = 'action=get_std_rpt&sg_id='+sg_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
   });
	
	$("#std").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#div_section'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section_rpt_new&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
   });
   
    $('#mesg').keyup(function()
	{
			var yourInput = $(this).val();
		
			re = /[`~!@#$%^&*|+\-=?;"<>\{\}\[\]\\]/gi;
			var isSplChar = re.test(yourInput);
			if(isSplChar)
			{
				var no_spl_char = yourInput.replace(/[`~!@#$%^&*|+\-=?;"<>\{\}\[\]\\]/gi, '');
				$(this).val(no_spl_char);
			}
		
	});
		
 
});
</script>

<script>
      function countChar1(val) {
        var len = val.value.length;
        if (len >= 480) {
          val.value = val.value.substring(0, 480);
        } else {
          $('#word_left').text(479 - len);
        }
      };
</script>

<script>
$(document).ready(function() {
	
$("#sms_form").submit(function(e) {
	
	    var std_group = document.forms["sms_form"]["std_group"].value;
		var std = document.forms["sms_form"]["std"].value;
		var section = document.forms["sms_form"]["section"].value;
		
		var msg = document.forms["sms_form"]["msg"].value;
		
		if(std_group == '' || std_group == 'None')
		{
			document.forms["sms_form"]["std_group"].style.outline = 'solid 1px red';
			document.getElementById('error_std_group').innerHTML  = "Please select Group";
			document.getElementById('error_std_group').style.display = 'inherit';
			
			return false;
		}
		else
		{
			document.forms["sms_form"]["std_group"].style.outline = 'none';
			document.getElementById('error_std_group').innerHTML  = "";
			document.getElementById('error_std_group').style.display = 'none';
			
			
		}
		
		if(std_group != 'All' && std_group != 'None')
		{
			if(std == '' || std == 'None')
			{
				document.forms["sms_form"]["std"].style.outline = 'solid 1px red';
				document.getElementById('error_std').innerHTML  = "Please select class";
				document.getElementById('error_std').style.display = 'inherit';
				
				return false;
			}
			else
			{
				document.forms["sms_form"]["std"].style.outline = 'none';
				document.getElementById('error_std').innerHTML  = "";
				document.getElementById('error_std').style.display = 'none';
				
				
			}
		}
		
		if(std != 'All' && std != 'None')
		{
			if(section == '' || section == 'None')
			{
				document.forms["sms_form"]["section"].style.outline = 'solid 1px red';
				document.getElementById('error_section').innerHTML  = "Please select section";
				document.getElementById('error_section').style.display = 'inherit';
				
				return false;
			}
			else
			{
				document.forms["sms_form"]["section"].style.outline = 'none';
				document.getElementById('error_section').innerHTML  = "";
				document.getElementById('error_section').style.display = 'none';
				
				
			}
		}
		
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
                            
                            <form name="sms_from" id="sms_form" method="post" action="#">
                             <input type="hidden" name="action" value="sendsms">
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Send</h5>
                                          </div>
                                          <div class="widget-content" style="float:left">
                               
                               <span class="span12"> 
                               <div class="frm-lefts">
                                Group : 
                                <select name="std_group" id="std_group" style="width:220px;">
                                   <option value="None">--- Select Group ---</option>
                                   <option value="All">--- All ---</option>
                                    <?php
                                      get_std_group();
                                      while($row_sg = mysqli_fetch_array($getstdgroup)) {
                                    ?>
                                     <option value="<?php echo $row_sg['id'] ?>" ><?php echo $row_sg['name'] ?></option>
                                     <?php } ?>
                                </select>
                                <span for="std_group" generated="true" class="error-inline" id="error_std_group" style="display:none;"></span>
                              </div>  
                              
                              <div class="frm-lefts">        
                                Class : 
                                <select name="std" id="std" style="width:220px;">
                                   <option value="None">--- Select Class ---</option>
                                </select>
                                <span for="std" generated="true" class="error-inline" id="error_std" style="display:none;"></span>
                               </div>
                               
                              <div class="frm-lefts">   
                                Section :
                                <span id="div_section">
                                <select name="section" id="section" style="width:220px;">
                                  <option value="None">--- Select Section ---</option>
                                </select>
                                </span>
                                <span for="section" generated="true" class="error-inline" id="error_section" style="display:none;"></span>
                             </div>   
                                <br/>
                                <br/>
                            </span>
                            
                           <span class="span12"> 
                              <textarea class="span6" rows="4" name="msg" id="mesg" onkeyup="countChar(this)" placeholder="Enter Message" ></textarea>
                              <span for="mesg" generated="true" class="error-inline" id="error_msg" style="display:none;"></span>
                                   
                                          <br/>
                                          <span style="font-family:Verdana, Geneva, sans-serif; font-weight:bold; color:#009F00">Words Left : <span id="word_left"> </span></span>
                                           <input type="submit" name="sendsms" value="Send SMS" class="btn btn-success">   
                          </span>         
                                               
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              
                              <div class="widget-content nopadding">
                                <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>CC</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th width="70px;"><input type="checkbox" id="title-checkbox" name="title-checkbox" /></th>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Name</th>
                                     
                                      <th>Mobile No.</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 get_search_teacher('N');
									 while($row = mysqli_fetch_array($getsearchteacher)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><input type="checkbox" name="phonenos[<?php echo $row['id']; ?>]" value="<?php echo $row['mobile_no']; ?>"  />                                      
                                      </td>
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <?php /*?><td><?php echo date('d M Y', strtotime($row['dob'])); ?></td><?php */?>
                                      <td><?php echo $row['mobile_no']; ?></td>
                                     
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