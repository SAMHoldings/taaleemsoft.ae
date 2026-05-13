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
   
   $("#stemplate").change(function() {
		
        var tid = $(this).val();
		
		var divResult = $('#dv_input'); 

		//divResult.html('Loading..');
			var UrlToPass = 'action=get_sms_template_details&tid='+tid;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_n/' ?>',
			success: function(result){ 
					var resArray = JSON.parse(result);
				    if(resArray.success == 1) {
				        if(resArray.sufile == 'Y')
				        {
				           // $('#dv_input_file').show();
				            divResult.append('<div class="span12">'+
                                                 '<label class="control-label" style="padding-top:5px; margin-right:10px;"">Choose File</label>'+
                                                '<input type="file" class="span6" name="sfile" id="sfile" value="" onchange="upload_file()" >'+
                                             '</div>  ');
				        }
				        else
				        {
				           // $('#dv_input_file').hide();
				        }
				        
				        for (var i = 1; i <= resArray.svarcount; i++) {
				           
                          divResult.append('<div class="span12">'+
                                                 '<label class="control-label" style="padding-top:5px; margin-right:10px;"">Var #'+i+':</label>'+
                                                '<input type="text" class="span6 smsvar" name="var['+i+']" id="var_'+i+'" onkeyup="mtemplate()" value="" >'+
                                             '</div>  ');
                        }
                        
                        $('#smstemp').val(resArray.smessage);
                        $('#mesg').html(resArray.smessage);
				    }
			}
			});
   });
   
    $('#mesg12').keyup(function()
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
	
	$("#all_class").change(function() {

        if(this.checked) {
			$('#div_std').hide();
		}
		else
		{
			$('#div_std').show();
		}
   });
   
   $('input[type=radio][name=smsmode]'). change(function() {
            if (this.value == 'B') {
                $('#bulk_dv').show();
                $('#indv_dv').hide();
            } 
            else if (this.value == 'I') {
                $('#bulk_dv').hide();
                $('#indv_dv').show();
            }
    });
    
    $(".btn_add_admno").click(function() {
	  
	    var admno = $('#add_admission_no').val();
	    var mobileno = $('#add_mobile_no').val();
	    var finyear = $('#finyear').val();
	    var UrlToPass = '';
	    if(admno != '')
	    {
			UrlToPass = 'action=find_mobile_using_admno&finyear='+finyear+'&admno='+admno;
	    }
	    else if(mobileno != '')
	    {
			UrlToPass = 'action=find_mobile_using_mobno&finyear='+finyear+'&mobile='+mobileno;
	    }
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_n/' ?>',
			success: function(responseText){ 
			    if(responseText.trim() == 'FAILED')
			    {
			        alert('Admission Number is invalid');
			    }
			    else
			    {
			        $('#add_admission_no').val('');
			        $('#add_mobile_no').val('');
					$('#tbody_att').append(responseText);
			    }
			}
			});
     });	
     
     $(document).on('keypress',function(e) {
         
            if(e.which == 13) {
                e.preventDefault();
                 var admno = $('#add_admission_no').val();
            	    var finyear = $('#finyear').val();
            	    
            			var UrlToPass = 'action=find_mobile_using_admno&finyear='+finyear+'&admno='+admno;
            			$.ajax({ 
            			type : 'POST',
            			data : UrlToPass,
            			url  : '<?php echo WB_URL.'users/find_n/' ?>',
            			success: function(responseText){ 
            			    if(responseText.trim() == 'FAILED')
            			    {
            			        
            			        alert('Admission Number is invalid');
            			    }
            			    else
            			    {
            			        $('#add_admission_no').val('');
            					$('#tbody_att').append(responseText);
            			    }
            			}
            			});
            }
     });
});

function upload_file()
{
    $(document).on('change', '#sfile', function(e) {
      // Does some stuff and logs the event to the console
    });

   var fileInput = document.getElementById('sfile');
   var filePath = fileInput.value;
   var filename = filePath.replace(/C:\\fakepath\\/i, '');
   filename = filename.toLowerCase();
   filename = filename.replace(/\s/g, '_');
   filename = 'https://adlssunshine.org/inc/files/'+filename;
   $('#var_1').val(filename);
   
   mtemplate();
}

function mtemplate()
   {
       var msg = $('#smstemp').val();
       
        $('.smsvar').each(function(i, obj) {
            
            var inp_id = $(this).attr('id');
			var res = inp_id.split("_");
			var inp_type = res[0];
			var inp_row = res[1];
			
			var val = $(this).val();
			
			var rep_txt = '{#var'+inp_row+'#}';
			msg = msg.replace(rep_txt, val);
			
            
        });
        
        $('#mesg').val(msg);
       
    //   var txt = 'txtxtttt';
    //   alert(txt);
    //   var sms_template = $('#smstemp').val();
    //   $(this).val($(this).val().replace(/[{#var#}]/g, ""));
       
   }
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
		
		var msg = document.forms["sms_form"]["msg"].value;
		var ele = document.getElementsByName('smsmode');
        var sms_mode = '';
        for(i = 0; i < ele.length; i++) {
            if(ele[i].checked)
            {
                sms_mode = ele[i].value;
            }
        }
		
		if(sms_mode == 'B') {
    		if(document.getElementById("all_class").checked == false)
    		{
    			var std = document.getElementById("std").value;
    			if(std == '' || std == 'None')
    			{
    				document.getElementById('error_std').innerHTML  = "Please select class";
    				document.getElementById('error_std').style.display = 'inherit';
    				
    				return false;
    			}
    			else
    			{
    				document.getElementById('error_std').innerHTML  = "";
    				document.getElementById('error_std').style.display = 'none';	
    			}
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
    <h1>Send SMS</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Send SMS</h5>
                                <?php
                            //     $qry = mysqli_query($conn, "select * from sms_template where id = '1' ");
                            // 	$row = mysqli_fetch_array($qry);
                            // 	if($row)
                            // 	{
                            	
                            // 		$ST_Msg = $row['message'];
                            // 	}
                            // 	$ST_Msg = 'Dear Parent, Click on {#var#} to view circular received from School. {#var#} Principal ADLS Sunshine School';
                            // 	//echo $ST_Msg.'<br/>';
                            //     $ST_NoVars = substr_count($ST_Msg, '{#var}');
                            //     echo $ST_NoVars;
                                ?>
                              </div>
                              
                              <div id="response_txt"></div>
                            
                            <form name="sms_from" id="sms_form" method="post"  enctype="multipart/form-data" action="#">
                             <input type="hidden" name="action" value="sendsms">
                             <input type="hidden" name="smstemp" id="smstemp" value="">
                             <input type="hidden" name="templateid" id="templateid" value="">
                             <?php 
								get_fin_year();
							  ?>			
							<input type="hidden" name="finyear" id="finyear" value="<?php echo $fin_year; ?>">
							
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box" style="border-top:none">
                                          <!--<div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>-->
                                          <!--  <h5>Send</h5>-->
                                          <!--</div>-->
                                          
                                          <style>
                                              #indv_dv
                                              {
                                                  display:none;
                                              }
                                          </style>
                                          
                                          <div class="widget-content" style="float:left; width:100%">
                                             <div class="controls controls-row" style="margin-left:0px;">
                                             <span class="span12">    
                                                 <input type="radio" name="smsmode" id="smsmode_b" value="B" style="margin-left:0px" checked="checked" />Bulk
                                                 &nbsp;
                                                 <input type="radio" name="smsmode" id="smsmode_i" value="I" style="margin-left:0px" />Individual
                                             </span>
                                             </div>
                                          </div>  
                                          
                                          <div class="widget-content" style="float:left; width:100%" id="indv_dv">
                                              <div class="controls controls-row" style="margin-left:0px;">
                                                     <div class="span3">
                                                        <label class="control-label" style="padding-top:5px; margin-right:10px; font-weight:bold;">Admission No.</label>
                                                        <input type="text" placeholder="" class="span6 m-wrap" name="admission_no" id="add_admission_no" value="">
                                                        
                                                     </div>   
                                                     <div class="span4">
                                                        <label class="control-label" style="padding-top:5px; margin-right:10px; font-weight:bold;">/ Mobile No.</label>
                                                        <input type="text" placeholder="" class="span6 m-wrap" name="mobile_no" id="add_mobile_no" value="">
                                                         <button style=" margin-left:10px;" type="button" class="btn btn-success btn_add_admno">Add</button>
                                                     </div> 
                                                      
                                             </div>
                                             
                                              <div class="widget-content nopadding">
                                                <table class="table table-bordered">
                                                  <thead>
                                                    <tr>
                                                        <th>Select</th>
                                                      <th>Name</th>
                                                      <th>Mobile No.</th>
                                                      
                                                    </tr>
                                                  </thead>
                                                  <tbody id="tbody_att">
                                                  
                                                    
                                                  </tbody>
                                                </table>
                                                
                                                <div class="form-actions">
                                                  
                                                </div>
                                                     
                                              </div>
                                          </div>          
                                            
                                              
                                          <div class="widget-content" style="float:left; width:100%" id="bulk_dv">
                                            
                                            <div class="controls controls-row" style="margin-left:0px;">
                                             <span class="span12">    
                                                 <input type="checkbox" name="all_class" id="all_class" checked="checked" />All Classes
                                             </span>
                                             </div>
                                             
                                             <div class="controls controls-row" style="margin-left:0px;">
                                             <span class="span12">    
                                              <div class="frm-lefts" id="div_std" style="display:none;">        
                                               Choose Class : 
                                                <select name="std[]" id="std" multiple="multiple" style="width:280px;">
                                                    <?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>"><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                                <span for="std" generated="true" class="error-inline" id="error_std" style="display:none;"></span>
                                               </div>
                                                <br/>
                                                <br/>
                                            </span>
                                            
                                            </div>
                                         </div>   
                                         
                                         <div class="widget-content" style="float:left">   
                                            <div class="controls controls-row" style="margin-left:0px;">
                                              <span class="span12"> 
                                                  <label class="control-label" style="padding-top:5px; margin-right:10px;">Template <span class="red">*</span></label>
                                                    <select name="stemplate" id="stemplate" style="width:220px;">
                                                        <option value="" selected="selected">--- Select One ---</option>
                                                        <?php
                                                          get_sms_template();
                                                          while($row_s = mysqli_fetch_array($getsmstemplate)) {
                                                        ?>
                                                         <option value="<?php echo $row_s['id'] ?>"><?php echo $row_s['title'] ?></option>
                                                         <?php } ?>
                                                    </select>
                                              </span> 
                                             </div> 
                                             
                                             <!--<div class="controls controls-row" id="dv_input_file" style="margin-left:0px; display:none">-->
                                             <!--        <div class="span12">-->
                                             <!--            <label class="control-label" style="padding-top:5px; margin-right:10px;">Choose File</label>-->
                                             <!--           <input type="file" class="span6" name="sfile" id="sfile" value="" onchange="upload_file()" />-->
                                             <!--        </div>-->
                                             <!--</div> -->
                                             
                                             <div class="controls controls-row" style="margin-left:0px;" id="dv_input">
                                                     
                                             </div>     
                                              
                                              <div class="controls controls-row" style="margin-left:0px;">
                                              <span class="span12"> 
                                                  <textarea class="span12" style="min-width:280px;" rows="5" name="msg" id="mesg" onkeyup="countChar(this)" placeholder="Enter Message" ></textarea>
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