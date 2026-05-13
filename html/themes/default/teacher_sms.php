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
      function countChar1223(val) {
        var len = val.value.length;
        if (len >= 160) {
          val.value = val.value.substring(0, 160);
        } else {
          $('#word_left').text(159 - len);
        }
      };
</script>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Teacher SMS</h1>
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
							        $search = ''; $type = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['type']))
										{
											$type = $_GET['type'];
										}
									}
							  ?>
                            <form name="filter_from" method="get" action="<?php echo WB_URL.'teacher_sms' ?>">
                                <input type="hidden" name="q" value="view" />
                               
                                <select name="type" id="type" style="width:220px;" required>
                                   <option value="All" <?php if($type == "All") { echo 'selected="selected"'; } ?>>--- All ---</option>
                                   <option value="S" <?php if($type == "S") { echo 'selected="selected"'; } ?>>--- Sr. Teacher ---</option>
                                   <option value="T" <?php if($type == "T") { echo 'selected="selected"'; } ?>>--- Jr. Teacher ---</option>
                                   <option value="N" <?php if($type == "N") { echo 'selected="selected"'; } ?>>--- Administration ---</option>
                                </select>
                                
                                <input type="submit" class="btn btn-primary" name="search" value="Search" />
                            </form>
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              
                    <?php if(isset($_GET['search']) && $type != '') { ?> 
                              
                           
                             <form name="filter_from" method="post" action="<?php echo WB_URL.'users/manageTeacherSms/' ?>">
                             <input type="hidden" name="action" value="sendsms">
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span8">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Send</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                                          <textarea class="span9" rows="4" name="msg" id="mesg" onkeyup="countChar(this)" placeholder="Enter Message"  required></textarea>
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
                                      <th>Name</th>
                                     
                                      <th>Mobile No.</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 get_search_teacher($type);
									 while($row = mysqli_fetch_array($getsearchteacher)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><input type="checkbox" checked="checked" name="phonenos[<?php echo $row['id']; ?>]" value="<?php echo $row['mobile_no']; ?>"  />                                      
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