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

   
   $("#view_ms").click(function() {
		 
		  var std_id = $('#std').val();
		  var section = $('#section').val();
          
      
       
          var url  = '<?php echo WB_IMAGE_PATH.'ms'; ?>';
      

		 var UrlToPass = url+'/'+std_id+''+section+'.pdf';
		 window.open(UrlToPass, '_blank');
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
    <h1>Master Marksheet</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Master Marksheet</h5>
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
										
									}
							  ?>
                           
                                <div class="frm-lefts">
                                Class : 
                                <select name="std" id="std" style="width:220px;" required>
                                   
                                    <?php
                                      getStdforSendSMS($_SESSION['teacher_id']);
                                      while($row_std = mysqli_fetch_array($getstdforsendsms)) {
                                    ?>
                                     <option value="<?php echo $row_std['numeric_name'] ?>"><?php echo $row_std['std_name'] ?></option>
                                     <?php } ?>
                                </select>
                                </div>
                                
                                <div class="frm-lefts">
                                Section :
                                <span id="div_section">
                                <select name="section" id="section" style="width:220px;" required>
                                  <option value="A">A</option>
                                  <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                </select>
                                </span>
                                </div>
                             
                            
                           
                           <div class="frm-lefts">
                                <input type="button" class="btn btn-primary" id="view_ms" name="view" value="View" />
                           </div>
                           
                                       
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                            
                            </div>
                      </div>
                    </div>    
  				</div>
                <?php } ?>          
</div>

<?php 
get_teacher_footer();
?>