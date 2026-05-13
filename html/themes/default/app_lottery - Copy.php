<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='lottery' && $action_type !=='start'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}

get_fin_year();
$next_finyear = $fin_year+1;
get_application_for_lottery($next_finyear);
?>
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {

	 
$("#lottery_form").submit(function(e) {
			 
		    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-striped active"><div class="bar" style="width: 60%;"></div></div>');
			
			var url = "<?php echo WB_URL.'users/manageAppLottery/' ?>"; // the script where you handle the form input.
			$.ajax({
				   type: "POST",
				   url: url,
				   data: $("#lottery_form").serialize(), // serializes the form's elements.
				   success: function(data)
				   {
					   var res_txt = data.trim();
					   
					   if(res_txt == 'SUCCESS')
					   {
						   var url = '<?php echo WB_URL; ?>';
						    ResponsePanel.html('<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Success!</h4> <a target="_blank" href="'+url+'lottery_result?q=preview&req='+res_txt+'">Click here to view result</a></div>');
							
							
							
							
							
					   }
					   else
					   {
							ResponsePanel.html(data);
					   }
				   }
				 });
		
			e.preventDefault(); // avoid to execute the actual submit of the form.
});
	
$("#lottery_form000").submit(function(e) {
	
var timeleft = 20;
var downloadTimer = setInterval(function(){
  
  $("#txt1").html('<center>test 4');
  $("#txt2").html('<center>test 3');
  $("#txt3").html('<center>test 1');
  $("#txt4").html('<center>test 2');
  
  var back = ["#ff0000","blue","gray"];
  var rand = back[Math.floor(Math.random() * back.length)];
  $('#txt1').css('background',rand);

  var rand1 = back[Math.floor(Math.random() * back.length)];
  $('#txt2').css('background',rand1);
  
  var rand2 = back[Math.floor(Math.random() * back.length)];
  $('#txt3').css('background',rand2);
  
  var rand3 = back[Math.floor(Math.random() * back.length)];
  $('#txt4').css('background',rand3);
  
  if(timeleft <= 0)
    clearInterval(downloadTimer);
},100);

e.preventDefault(); // avoid to execute the actual submit of the form.
});

$("#lottery_form").submit(function(e) {
	
	var cnt=1;	
    l_loop(cnt);
	
	for (let i=2; i<4; i++) {
		setTimeout( function timer(){
			$('#selected_list').html('');
			$('#round_txt').html('');
			$('#span9').hide();
			l_loop(i);
		}, i*5000 );
	}

	e.preventDefault(); // avoid to execute the actual submit of the form.
});

});

function l_loop(i)
{
	$('#loading_image').html('<img style="width:100%" src="<?php echo WB_STYLE_URL.'img/loader_blue.gif'; ?>" alt="">');
	$('#round_title').html('<h3>Round '+i+' Started</h3>');

	if(i==3)
	{
		$('#round_txt').html('List '+i);
		
		$('#span9').hide();
		
		$('#loading_image').removeClass('span3');
		$('#loading_image').addClass('span12');
		
		
		setTimeout( function timer(){
			var timeleft = 20;
			var downloadTimer = setInterval(function(){
			  
				timeleft--;
			   
			  if(timeleft <= 0)
			  {
				clearInterval(downloadTimer);
				$('#loading_image').html('');
				$('#round_title').html('<h3>Round '+i+' Completed</h3>');
				
				$('#loading_image').html('<h3 style="text-align:center;">Final List Generated</h3>');
			  }
			  
			},100);
		}, 10000 );
	}
	else
	{
		setTimeout( function timer(){ 
			$('#span9').show();
			$('#round_txt').html('List '+i);
			
			var timeleft = 250;
			
			var downloadTimer = setInterval(function(){
				
					var back = ["#3B36C1","#2BCD76","#12A3D0", "#D0B012", "#B0D012"];
					var rand_color = back[Math.floor(Math.random() * back.length)];	
					
					var name_list = [<?php echo $applocations_for_lottery; ?>];
					var rand = name_list[Math.floor(Math.random() * name_list.length)];
					$('#selected_list').append('<a class="btn btn-success" style="background-color:'+rand_color+'">'+rand+'</a>');
				
					timeleft--;
			   
				  if(timeleft <= 0)
				  {
					clearInterval(downloadTimer);
					$('#loading_image').html('');
					$('#round_title').html('<h3>Round '+i+' Completed</h3>');
				  }
			  
			},100);
		}, 2000 );
	}
	
	
}
</script>

<style>
h3
{
	color:#002a69;
	font-weight:200;
}
#span9
{
	display:none;
}
</style>

<div id="content">
     
     <?php if($action_type == 'lottery') { ?>
              
              <div id="content-header">
                    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
                    <h1>Lottery</h1>
                  </div>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span6">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Lottery</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="#" name="lottery_form" id="lottery_form">
                            <input type="hidden" name="action" value="start_lottery">
                              
                              <div id="response_txt"></div>
                              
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
                                <label class="control-label">List Type</label>
                                <div class="controls">
                                      <select name="list_type" id="list_type" required style="width:220px;">
                                         <option value="LIST1">LIST 1</option>
                                         <option value="LIST2">LIST 2</option>
                                      </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">No. of Seats</label>
                                <div class="controls">
                                      <input type="text" name="no_seat" class="span4" />
                                </div>
                              </div>
                              
                              <div class="form-actions">
                                <input type="submit" value="Start" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                      
                      
                      <div class="span6">
                        <div class="row-fluid" id="round_title"> 
                         	<h3>Click Start</h3>
                        </div>
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5 id="round_txt">Click Start</h5>
                          </div>
                          <div id="loading_image">
                              
                          </div>
                          <div class="widget-content nopadding">
                                 <div class="span12" id="span9">
                                    <div class="widget-box">
                                       <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                                        <h5 id="round_txt"></h5>
                                      </div>
                                      <div class="widget-content nopadding" style="min-height:250px;" id="selected_list">
                                             
                                             <!--<a class="btn btn-success">Amit Kumar</a>-->
                                            
                                      </div>
                                     </div> 
                                 </div>
                          </div>
                        </div>
                      </div>
                      
                      
                    </div>
                    
                    
                    <!--<div class="row-fluid" id="round_title"> 
                      
                         <h3>Click Start</h3>
                       
                    </div>-->
                    
                    
                    <div class="row-fluid">
                    
                      
                      <!--<div class="span3"  id="loading_image">
                      
                      </div>
                      
                      <div class="span9" id="span9">
                        <div class="widget-box">
                           <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5 id="round_txt"></h5>
                          </div>
                          <div class="widget-content nopadding" style="min-height:250px;" id="selected_list">
                                 
                                
                                
                          </div>
                         </div> 
                      </div>-->
                      
                      
                      
                      
                      <!--<div class="span12">
                        <div class="widget-box">
                           <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Round 1</h5>
                          </div>
                        <div class="widget-content nopadding">
                           
                                <table class="table table-bordered data-table1">
                                  <thead>
                                    <tr>
                                      <th>head 1</th>
                                      
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                 
                                  
                                    <tr class="gradeX">
                                      <td id="txt1"><center>test 1</td>
                                    </tr>
                                    
                                    <tr class="gradeX">
                                      <td id="txt2"><center>test 2</td>
                                    </tr>
                                    
                                    <tr class="gradeX">
                                      <td id="txt3"><center>test 3</td>
                                    </tr>
                                    
                                    <tr class="gradeX">
                                      <td id="txt4"><center>test 4</td>
                                    </tr>
                                
                                  
                                  </tbody>
                                </table>
                          </div>
                         </div> 
                      </div>-->
                      
                      
                      
                      
                      
                    </div>
    
  				</div>
                    
                    
     <?php } ?>
             
            
</div>

<?php 
get_index_footer();
?>