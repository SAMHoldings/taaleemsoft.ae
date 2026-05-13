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
			var UrlToPass = 'action=get_section&std_id='+std_id;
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
		
			re = /[`~!#$%^&*|+\=?;"<>\{\}\[\]\\]/gi;
			var isSplChar = re.test(yourInput);
			if(isSplChar)
			{
				var no_spl_char = yourInput.replace(/[`~!#$%^&*|+\=?;"<>\{\}\[\]\\]/gi, '');
				$(this).val(no_spl_char);
			}
	});
	
});
</script>

<script>
      function countChar1(val) {
        var len = val.value.length;
        if (len >= 400) {
          val.value = val.value.substring(0, 400);
        } else {
          $('#word_left').text(399 - len);
        }
      };
</script>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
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
                            <form name="filter_from" method="get" action="<?php echo WB_URL.'send_sms' ?>">
                                <input type="hidden" name="q" value="view" />
                                Class : 
                                <select name="std" id="std" style="width:220px;" required>
                                   <option value="All">--- Select One ---</option>
                                    <?php
                                      get_std();
                                      while($row_std = mysqli_fetch_array($getstd)) {
                                    ?>
                                     <option value="<?php echo $row_std['id']; ?>" <?php if($row_std['id'] == $std_id) { echo 'selected="selected"'; } ?> ><?php echo $row_std['name'] ?></option>
                                     <?php } ?>
                                </select>
                                Section :
                                <span id="div_section">
                                <select name="section" style="width:220px;" required>
                                  <option value="All">--- Select One ---</option>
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
                              
                             <?php if(isset($_GET['search']) && $std_id != '' && $std_id != 'All' && $section_id != '' && $section_id != 'All' && $section_id != 'None') { ?> 
                             <form name="filter_from" method="post" action="<?php echo WB_URL.'users/manageSms/' ?>">
                             <input type="hidden" name="action" value="sendsms">
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span8">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Send</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                                          <textarea class="span6" rows="4" name="msg" id="mesg" onkeyup="countChar(this)" placeholder="Enter Message"  required></textarea>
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
                                      <th width="70px;"><input type="checkbox" checked="checked" id="title-checkbox" name="title-checkbox" /></th>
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
                                      <td width="70px;"><center><input type="checkbox" checked="checked" name="phonenos[<?php echo $row['id']; ?>]" value="<?php echo $row['mobile_no']; ?>"  />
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

<?php 
get_index_footer();
?>