<?php
get_p_header();
get_p_sidebar();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='dashboard'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}
$student_id = $_SESSION['student_id'];
get_student_details($student_id);
get_std_details($std_id);
?>
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    
    $('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});
	
	 $("#master_form").submit(function(e) {
		    
			var action_type_html = $('button[type=submit], input[type=submit]').html();
			
			$('button[type=submit], input[type=submit]').html('Processing...'); 
	        $('button[type=submit], input[type=submit]').prop('disabled',true);
			
		  // var name = $('#name').val();
		   
		  // if(name=='')
		  // {
			 //  $('#error_name').show();
			 //  $('#error_name').html('<span class="red_lebel">Please enter Name</span>');
			   
			 //  $('button[type=submit], input[type=submit]').html(action_type_html); 
			 //  $('button[type=submit], input[type=submit]').prop('disabled',false);
			   
			 //  return false;
		  // }
		  // else
		  // {
			 //  $('#error_name').hide();
			 //  $('#error_name').html('');
		  // }
			
		    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-sm active"><div class="progress-bar progress-bar-success progress-bar-striped" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: 60%"><span class="sr-only">60% Complete</span></div></div>');
			
			var url = "<?php echo WB_URL.'users/manageSOrder/' ?>"; // the script where you handle the form input.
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
						    ResponsePanel.html('<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Your order successfully placed.</h4></div>');
							$('#master_form')[0].reset();
							$(".input_fields_wrap").html('');
							$('button[type=submit], input[type=submit]').html(action_type_html); 
			                $('button[type=submit], input[type=submit]').prop('disabled',false);
						  //  if(action_type_html == "Update")
						  //  {
								//   setTimeout(function() {
								// 			window.location.replace(url+'daily_operation?q=view');
								// 	}, 1000);
						  //  }
        //                   else
        //                       {
        //                           setTimeout(function() {
								// 			window.location.replace(url+'daily_operation?q=add');
								// 	}, 1000);
        //                       }
					   }
					   else
					   {
						    $('button[type=submit], input[type=submit]').html(action_type_html); 
			                $('button[type=submit], input[type=submit]').prop('disabled',false);
							ResponsePanel.html(data);
					   }
				   }
				 });
		
			e.preventDefault(); // avoid to execute the actual submit of the form.
	});
    
});
</script>
<?php if($action_type == 'view') { ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
         Order Your Uniform
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Order Uniform</a></li>
      </ol>
    </section>
    
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <div class="box">
            <div id="response_txt"></div>
            <!-- /.box-header -->
             <form class="form-horizontal" enctype="multipart/form-data" method="post" id="master_form" action="<?php echo WB_URL.'users/manageSOrder/' ?>" onsubmit='return validateForm()'>
             <input type="hidden" name="action" value="Add_Order" />
            <div class="box-body">
            
                <div class="col-md-12">
                        <div class="border mb-5">
                        <div class="col-md-1">
                        <img src="<?php echo WB_STYLE_URL; ?>assets/img/uniform.jpg" alt="User Image" class="img-responsive">
                        </div>
                        <div class="col-md-11">
                            <div class="descriptions">
                                <div class="col-md-2 col-sm-6">
                                    <input type="checkbox" id="shirt_b" name="shirt_b" value="Shirt "><label for="vehicle1"> &nbsp;  Shirt (Boy)</label>
                                </div>
                                
                                <div class="col-md-2 col-sm-6">
                                    <select id="qty_shirt_b" name="qty_shirt_b">
                                      <option value="">Select Qty</option>
                                      <option value="1">1</option>
                                      <option value="2">2</option>
                                      <option value="3">3</option>
                                      <option value="4">4</option>
                                      <option value="5">5</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-2 col-sm-6">
                                    <input type="checkbox" id="pant_b" name="pant_b" value="Pant"><label for="vehicle1"> &nbsp; Pant</label>
                                </div>
                                
                                <div class="col-md-2 col-sm-6">
                                      <select id="qty_pant_b" name="qty_pant_b">
                                        <option value="">Select Qty</option>
                                      <option value="1">1</option>
                                      <option value="2">2</option>
                                      <option value="3">3</option>
                                      <option value="4">4</option>
                                      <option value="5">5</option>
                                    </select>
                                </div>
                                
                               </div>
                            </div>
                        
                        </div>
                </div>
                
                <div class="col-md-12">
                        <div class="border mb-5">
                            <div class="col-md-1">
                        <img src="<?php echo WB_STYLE_URL; ?>assets/img/uniform1.jpg" alt="User Image" class="img-responsive">
                        </div>
                        <div class="col-md-11">
                            <div class="descriptions">
                                <div class="col-md-2 col-sm-6">
                                    <input type="checkbox" id="shirt_g" name="shirt_g" value="Shirt"><label for="vehicle1"> &nbsp;  Shirt (Girl)</label>
                                </div>
                                
                                <div class="col-md-2 col-sm-6">
                                    <select id="qty_shirt_g" name="qty_shirt_g">
                                      <option value="">Select Qty</option>
                                      <option value="1">1</option>
                                      <option value="2">2</option>
                                      <option value="3">3</option>
                                      <option value="4">4</option>
                                      <option value="5">5</option>
                                    </select>
                                </div>
                                
                                
                                <div class="col-md-2 col-sm-6">
                                    <input type="checkbox" id="pant_g" name="pant_g" value="Skirt"><label for="vehicle1"> &nbsp;  Skirt</label>
                                </div>
                                
                                <div class="col-md-2 col-sm-6">
                                      <select id="qty_pant_g" name="qty_pant_g">
                                        <option value="">Select Qty</option>
                                      <option value="1">1</option>
                                      <option value="2">2</option>
                                      <option value="3">3</option>
                                      <option value="4">4</option>
                                      <option value="5">5</option>
                                    </select>
                                </div>
                                
                                </div>
                            </div>
                        </div>
                </div>
                
                <div class="col-md-12">
                        <div class="border mb-5">
                            <div class="col-md-1">
                        <img src="<?php echo WB_STYLE_URL; ?>assets/img/blazer.jpg" alt="User Image" class="img-responsive">
                        </div>
                        <div class="col-md-11">
                            <div class="descriptions">
                                <div class="col-md-2 col-sm-6">
                                    <input type="checkbox" id="blazer" name="blazer" value="Blazer"><label for="vehicle1"> &nbsp;  Blazer </label>
                                </div>
                                
                                <div class="col-md-2 col-sm-6">
                                      <select id="blazer_qty" name="blazer_qty">
                                      <option value="">Select Qty</option>
                                      <option value="1">1</option>
                                      <option value="2">2</option>
                                      <option value="3">3</option>
                                      <option value="4">4</option>
                                      <option value="5">5</option>
                                    </select>
                                </div>
                               
                                 </div>
                            </div>
                        </div>
                </div>
                
                <div class="col-md-12">
                        <div class="border mb-5">
                            <div class="col-md-1">
                        <img src="<?php echo WB_STYLE_URL; ?>assets/img/sweater.jpg" alt="User Image" class="img-responsive">
                        </div>
                        
                        <div class="col-md-11">
                            <div class="descriptions">
                                <div class="col-md-2 col-sm-6">
                                    <input type="checkbox" id="sweater" name="sweater" value="Sweater"><label for="vehicle1"> &nbsp;  Sweater  </label>
                                </div>
                                <div class="col-md-2 col-sm-6">
                                    <select id="sweater_size" name="sweater_size">
                                        <option value="">Choose Your Size</option>
                                      <option value="24">24</option>
                                      <option value="26">26</option>
                                      <option value="28">28</option>
                                    </select>
                                </div>
                                <div class="col-md-2 col-sm-6">
                                     <select id="sweater_qty" name="sweater_qty">
                                      <option value="">Select Qty</option>
                                      <option value="1">1</option>
                                      <option value="2">2</option>
                                      <option value="3">3</option>
                                      <option value="4">4</option>
                                      <option value="5">5</option>
                                    </select>
                                </div>
                            
                            </div>
                            </div>
                        </div>
                </div>
                
                <div class="col-md-12">
                        <div class="border mb-5">
                            <div class="col-md-1">
                        <img src="<?php echo WB_STYLE_URL; ?>assets/img/tshirt.jpg" alt="User Image" class="img-responsive">
                        </div>
                        <div class="col-md-11">
                            <div class="descriptions">
                                <div class="col-md-2 col-sm-6">
                                    <input type="checkbox" id="tshirt" name="tshirt" value="T-Shirt"><label for="vehicle1"> &nbsp;  T-Shirt  </label>
                                </div>
                                
                                <div class="col-md-2 col-sm-6">
                                    <select id="tshirt_size" name="tshirt_size">
                                        <option value="">Choose Your Size</option>
                                      <option value="24">24</option>
                                      <option value="26">26</option>
                                      <option value="28">28</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-2 col-sm-6">
                                      <select id="tshirt_qty" name="tshirt_qty">
                                      <option value="">Select Qty</option>
                                      <option value="1">1</option>
                                      <option value="2">2</option>
                                      <option value="3">3</option>
                                      <option value="4">4</option>
                                      <option value="5">5</option>
                                      </select>
                                </div>
                               
                            </div>
                            
                        </div>
                        </div>
                </div>
                
                <div class="col-md-12">
                    
                        <div class="border mb-5">
                            <div class="col-md-1">
                        <img src="<?php echo WB_STYLE_URL; ?>assets/img/tie.jpg" alt="User Image" class="img-responsive">
                        </div>
                        <div class="col-md-11">
                            <div class="descriptions">
                                <div class="col-md-2 col-sm-6">
                                    <input type="checkbox" id="tie" name="tie" value="Tie "><label for="vehicle1"> &nbsp;  Tie</label>
                                </div>
                               
                                <div class="col-md-2 col-sm-6">
                                     <select id="tie_qty" name="tie_qty">
                                          <option value="">Select Qty</option>
                                          <option value="1">1</option>
                                          <option value="2">2</option>
                                          <option value="3">3</option>
                                          <option value="4">4</option>
                                          <option value="5">5</option>
                                    </select>
                                </div>
                            
                            </div>
                            </div>
                        </div>
                </div>
                <div class="col-md-12">
                    <div class="col-md-3">
                         <button type="submit" class="submit" value="Place Order">Place Order</button>
                    </div>
                </div>
         
            <!-- /.box-body -->
          </div>
          </form>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
    
</div>					
<style>
    
    .border{
        border:1px solid #ccc;
        padding:5px;
        float:left;
        width:100%;
    }
    .mb-5{
        margin-bottom:3rem;
    }
    .descriptions{
        margin-top:20px;
    }
    .descriptions label{
        font-size:18px;
        font-weight:normal;
        color: #1129d3;
    }
    .descriptions input[type="text" i] {
        width: 80px;
    padding: 2px 8px;
    }
    .descriptions select {
        max-width: 150px;
    padding: 6px 8px;
    }
    .submit{
        background:blue;
        border:none;
        color:#fff;
        padding:7px 15px;
        border-radius:4px;
    }
    @media (max-width:767px){
        .col-sm-6{
            width:50%;
            float: left;
            margin-bottom:15px;
        }
        .col-sm-4{
            width:33.33333%;
            float: left;
            margin-bottom:15px;
        }
    }
    .col-md-12{
        float:left;
        width:100%;
    }

</style>

<?php } ?>

<?php
get_p_footer();
?>