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
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	$("#std").change(function() {
        var std_id = $(this).val();
		var divResult = $('#div_section'); 
		var teacher_id = $('#TeacherId').val();
		divResult.html('Loading..');
		
			var UrlToPass = 'action=get_teacher_section&teacher_id='+teacher_id+'&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
   });
   
   $('input[type=radio][name=send_to]').change(function() {
        var send_to = this.value;
		
		if(send_to == "A") {
			$('#name').val('');
			$("#name").attr("readonly","readonly");
		}
		else
		{
			$('#name').val('');
			$("#name").removeAttr("readonly");
		}
     });
	 
    $('#mesg').keyup(function()
	{
		var yourInput = $(this).val();
		re = /[`~!@#$%^&*()_|+\-=?;:'"<>\{\}\[\]\\\/]/gi;
		var isSplChar = re.test(yourInput);
		if(isSplChar)
		{
			var no_spl_char = yourInput.replace(/[`~!@#$%^&*()_|+\-=?;:'"<>\{\}\[\]\\\/]/gi, '');
			$(this).val(no_spl_char);
		}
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
    <h1>Send SMS</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Send SMS</h5>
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
							         $search = ''; $std_id = ''; $section_id = ''; $name = ''; $send_to = 'I';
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
										
										if(isset($_GET['send_to']))
										{
											$send_to = $_GET['send_to'];
										}
										
										if(isset($_GET['name']))
										{
											$name = $_GET['name'];
										}
									}
							  ?>
                            <form name="filter_from" method="get" action="<?php echo WB_URL.'t_send_sms' ?>" onSubmit="return validateform()">
                                <input type="hidden" name="q" value="view" />
                                <input type="hidden" name="TeacherId" id="TeacherId" value="<?php echo $_SESSION['teacher_id']; ?>" />
                                <div class="frm-lefts">
                                Class : 
                                <select name="std" id="std" style="width:220px;" required>
                                   <option value="All">--- Select One ---</option>
                                    <?php
                                      getStdforSendSMS($_SESSION['teacher_id']);
                                      while($row_std = mysqli_fetch_array($getstdforsendsms)) {
                                    ?>
                                     <option value="<?php echo $row_std['std_id'] ?>" <?php if($row_std['std_id'] == $std_id) { echo 'selected="selected"'; } ?>><?php echo $row_std['std_name'] ?></option>
                                     <?php } ?>
                                </select>
                                </div>
                                
                                <div class="frm-lefts">
                                Section :
                                <span id="div_section">
                                <select name="section" style="width:220px;" required>
                                  <option value="All">--- Select One ---</option>
                                  <?php
                                  if(!empty($std_id)) { 
                                      get_std_section($std_id);
                                      while($row_sec = mysqli_fetch_array($getstdsection)) {
                                    ?>
                                     <option value="<?php echo $row_sec['id'] ?>" <?php if($row_sec['id'] == $section_id) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
                                     <?php } } ?>
                                </select>
                                </span>
                                </div>
                             
                             <div class="frm-lefts">
                                  <label><input type="radio" name="send_to" value="I" <?php if($send_to == "I") { echo 'checked="checked"'; } ?>  />Individual</label>
                                  <label><input type="radio" name="send_to" value="A" <?php if($send_to == "A") { echo 'checked="checked"'; } ?> />All</label>
                             </div>
                            
                             <div class="frm-lefts">
                                Name : 
                                <input type="text" name="name" id="name" style="margin-bottom: 0px;" value="<?php echo $name; ?>" />
                                <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                             </div>
                           
                           <div class="frm-lefts">
                                <input type="submit" class="btn btn-primary" name="search" value="Search" />
                           </div>
                            </form>
                                       
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                             <?php if(isset($_GET['search']) && $std_id != '' && $std_id != 'All' && $section_id != '' && $section_id != 'All' && $section_id != 'None') { ?> 
                             <form name="filter_from" method="post" action="<?php echo WB_URL.'users/manageTSms/'; ?>">
                             <input type="hidden" name="action" value="sendsms">
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span8">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Send</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                                          <textarea placeholder="Enter Message" class="span6" rows="4" name="msg" id="mesg" onkeyup="countChar(this)" required></textarea>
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
                                      <th width="70px;">Select</th>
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
									 get_t_search_student_for_sms($fin_year, $std_id, $section_id, $name);
									 //echo $getsearchstudent;
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                    <tr class="gradeX">
                                      <td width="70px;"><center>
                                      <?php if($send_to == "I") { ?>
                                      <label>
                                      <div class="radio" id="uniform-undefined"><span class=""><input type="radio" name="phonenos[0]" value="<?php echo $row['mobile_no']; ?>" style="opacity: 0;"></span></div></label>
                                      <?php } else { ?>
                                      <label>
                                      <div class="checkbox" id="uniform-undefined"><span class=""><input checked="checked" type="checkbox" name="phonenos[<?php echo $row['id']; ?>]" value="<?php echo $row['mobile_no']; ?>" style="opacity: 0;"></span></div></label>
                                      <?php } ?>
                                      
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
                              <?php } ?>
                            </div>
                      </div>
                    </div>    
  				</div>
                <?php } ?>          
</div>

<script>
function validateform()
{
	var send_to = document.forms["filter_from"]["send_to"].value;
	var name = document.forms["filter_from"]["name"].value;	
    
	if(send_to == 'I')
	{
		if(name == '')
		{
			document.forms["filter_from"]["name"].style.outline = 'solid 1px red';
			document.getElementById('error_name').innerHTML  = "Please select Name.";
			document.getElementById('error_name').style.display = 'block';
		}
		else
		{
			document.forms["filter_form"]["name"].style.outline = 'none';
			document.getElementById('error_name').innerHTML  = "";
			document.getElementById('error_name').style.display = 'none';
		}
	}
	
	if(send_to == 'I')
	{
		if(name == '')
		{
			return false;
		}
	}
}
</script>



<?php 
get_teacher_footer();
?>