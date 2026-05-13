<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
 require_once(WB_USER_INC_BASE.'razorpay/config.php');
require_once(WB_USER_INC_BASE.'razorpay/Razorpay.php');

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;
?>
<style>
.gradeX a{
	padding:0px 0px;
	width:40px;
	}
</style>
<style>
@media
	only screen and (max-width: 760px),
	(min-device-width: 768px) and (max-device-width: 1024px)  {

		
		label{
			float:left;
			}
		.dataTables_filter{
			float:left;
			margin-left: 0px;
    		margin-top: 16px;
			border-radius:0px;
			}
		.dataTables_length{
			float:none;
			display:inline-block;
			text-align:center;
			width:100%;
			margin:0px;
			margin-top:10px;
			margin-bottom:40px;
			}
		.dataTables_length label{
			float:none !important;
			padding-right:0px;
			display:inline-block;
			text-align:center;
			}
		.dataTables_filter{
			position:absolute;
			top:66px !important;
			width:100%;
			float:none;
			display:inline-block;
			text-align:center;
			}
		.dataTables_filter label{
			width:100%;
			float:none;
			display:inline-block;
			text-align:center;
			}
	}
@media
	only screen and (max-width:767px){
			#header h1{
				float:left;
				padding-left:10px;
				margin:0;
				width:200px;
				left:5px;
				}
			#user-nav{
				position:absolute;
				right:1%;
				top:8px;
				width:100px;
				left:auto;
				background:none;
				}
			#user-nav > ul{
				margin:0;
				margin-left:0 !important;
				background:none;
				float:right !important;
				}
			#user-nav > ul > li{
				border:1px solid #2e363f;
				border-left:1px solid #2e363f;
				border-right:1px solid #2e363f;
				float:right;
				}
			#user-nav > ul > li > a {
				padding: 2px 0px;
				display: block;
				font-size: 11px;
				width: 40px;
				text-align: center;
}
			.dataTables_filter input{
				width:150px;
				}
			#sidebar{
				top:38.8px;
				}
			
	}
@media (max-width: 480px){
#sidebar {
    top: -30px;
}
.dataTables_length label{
	float:left;
	}

#user-nav > ul >{
	margin:0;
	margin-left:0 !important;
	background:none !important;
	float:right;
	}
.dataTables_filter{
	position:absolute;
	top:0;
	}
}

	</style>
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Setting</h1>
  </div>
             
              <?php if($action_type == 'view') { 
              
              
          
              ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Caste</h5>
                                
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'caste?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Name</th>
                                     
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_caste();
									 while($row = mysqli_fetch_array($getcaste)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      
                                      <td width="100px;"><a href="<?php echo WB_URL.'caste?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageCaste/Delete_Caste/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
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
             
            
            <?php if($action_type == 'add') { 
            

            
        
            
            
            ?>
            
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Upload TC</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageSetting/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Allot_TC_XII">
                            
                              <!--<div class="form-actions">-->
                              <!--  <textarea>-->
                                    <?php
                                    //   $qry = mysqli_query($conn, "select * from teacher where t_type = 'T' and status = 'A'");
                                    //   while($row = mysqli_fetch_array($qry)) {
                                    //       echo $row['email_id'].', ';
                                    //   }
                                    ?>
                              <!--  </textarea>-->
                              <!--</div>-->
                             
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                          
                        </div>
                        
                        
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Admission To UKG</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageSetting/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Admission_to_kg">
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                        
                        
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Admission To XI</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageSetting/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Admission_to_XI">
                            
                             
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                          
                        </div>
                        
                        
                        
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Post Late Fine</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageSetting/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Cal_FeeFine">
                            
                             
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                          
                        </div>
                        
                        
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Post Prev. Fee</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageSetting/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_PrevFee">
                            
                             
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                          
                        </div>
                        
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Adjust Advance Fee</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageSetting/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Adjust_Advance_Fee">
                            
                             
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                          
                          <?php
                          
                         
                             //$encResponse = 'BFC23F835C2840C82CCA60671E58530828DBF39EDAE7673AA7FA7388C592643F1A30557F61025481B4D524D35D4EA47680AEBBB7647783B6845E57FCAC9FC31091715A78614E1BD57CD7F90C5E55149B40874AC368F98EC327C5F8216A20AA4E75246488EB4698711CA8EA3882420CC44DBB1F4FBC1DD1564685562BC00EB67F19232F31011F3B941BCC06D916C8BCB6CCF3FA6F3234EFE3BAFD0C9A106A0B299D87865F7BD39FFA191A0546742AFB6FBA2C69F1BF87A0F37FEBEBEF6A334F8B57931C73F2184E57C17A01946D9290E3768E55AD787AC9AC5169E1F989BA31E3BAD1DAC1E94D880308EA104CEEC67594CFBF2D1BA30FDF55D8E2652FDDDB45802E75125C82B689D7F0EB18E85C5CC0F948A70AAD0A7870D5488428BC518FC255E6DFB58CD0036C87FD84C1B3F27CECC3';
                            //   $encResponse = 'C05AED44531A61C12454AC83E2D48EA11FDDEED2E2C7C598B8E741AD247C02552FECF24A8F812D7F7292D26A269DC6A3B7AC5E8A50C0D6D320D509AF6A2FBB5023FB49416FEBFE62D4D7349633F85C2FC967E7AD1E46C310FA2390CF499B1B2CDD50384876EA16F323E09C73C8E5719B7D845182BF7502FA0FE418C039B6DFC5E8FC8E94609C67B39AEAC17FE66BBE4897425D428CA9AF5D6B5F13338D30DBF61387F1B63D42848EB9F1232DA27BE0DF056C94599A1281E30B45005793418E928C56C9213FB912A1A5C8C31B53716F6E467FC2F8E9654E18F33440D37185EDF7016A3ABA17AEED33EF7D3574B37EDBF2D91E7D045FDC5F4E90977E5A5E090EEBEE82D39D4248DA6742A0F021EF3DEC3BEB53786FDFAA85F24659B7C998C73D07583CBB38C721C7C390168126B3E4D0AD';
                     
                            
                            
                            
                            // require_once(WB_USER_INC_BASE.'atom/TransactionResponse.php');
                            //     $transactionResponse = new TransactionResponse();
                                
                            //     $transactionResponse->setRespHashKey("KEYRESP123657234");
                            //     $transactionResponse->setResponseEncypritonKey("75AEF0FA1B94B3C10D4F5B268F757F11");
                            //     $transactionResponse->setSalt("75AEF0FA1B94B3C10D4F5B268F757F11");
                                
                            //     $arrayofdata = $transactionResponse->decryptResponseIntoArray($encResponse);
                                
                            //     print_r($arrayofdata);
                                
                                
                                
                              
                            //     $merchant_data = "";
                            
                            // $merchant_data.='merchantid=9132&';
                            // $merchant_data.='merchanttxnid=11000000217967&';
                            // $merchant_data.='amt=200&';
                            // $merchant_data.='tdate=2022-04-28';
                            //   require_once(WB_USER_INC_BASE.'atom/AtomAES.php');
                            //   $atomenc = new AtomAES();
                            //   $encData = $atomenc->encrypt($merchant_data, 'A4476C2062FFA58980DC8F79EB6A799E', 'A4476C2062FFA58980DC8F79EB6A799E');
                            //   echo $encData;
                            
                            
                            $date = date('Y-m-d', strtotime('Thu May 05 14:00:05 IST 2022'));
                            echo $date;
                            exit();
                            
                            
                   // require_once 'AtomAES.php';
                    require_once(WB_USER_INC_BASE.'atom/AtomAES.php');
                    $atomenc = new AtomAES();
                    $encKey = "A4476C2062FFA58980DC8F79EB6A799E";
                    $data = "merchantid=9132&merchanttxnid=13&amt=300.00&tdate=2022-05-05";
                    $enc = $atomenc->encrypt($data, $encKey, $encKey);
            
                    $mer_txn="16321634589013";
                    $amt="500.00";
                    $date = "2021-10-19";
                    $merchant_id = "9132";
                    
                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                      CURLOPT_URL => "https://paynetzuat.atomtech.in/paynetz/vftsv2",
                      CURLOPT_RETURNTRANSFER => true,
                      CURLOPT_ENCODING => "",
                      CURLOPT_MAXREDIRS => 10,
                      CURLOPT_TIMEOUT => 30,
                      CURLOPT_PORT => 443,
                      CURLOPT_RETURNTRANSFER => 1,    
                      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                      CURLOPT_CUSTOMREQUEST => "POST",
                      CURLOPT_POSTFIELDS => "login=".$merchant_id."&encdata=".$enc,
                      CURLOPT_HTTPHEADER => array(
                        "cache-control: no-cache",
                        "content-type: application/x-www-form-urlencoded"
                      ),
                     CURLOPT_USERAGENT =>'woo-commerce plugin',  
                    ));

                    $response = curl_exec($curl);
                    $err = curl_error($curl);

                    if ($err) {
                       echo '<p>Curl error: "'. $err.". Error in gateway credentials.</p>";
                       exit;
                    } 
                    
                    curl_close($curl);

                    $decKey = "75AEF0FA1B94B3C10D4F5B268F757F11";
                    $dec = $atomenc->decrypt($response, $decKey, $decKey);
                    $res =  json_decode($dec, true); 
                    print_r($res);
                    echo "<pre>";
                    print_r($res[0]['verified']);


                          
                          ?>
                          
                        </div>
                        
                        
                        
                      </div>
                    </div>
    
  				</div> 
              
          <?php } ?>
          
          <?php if($action_type == 'edit') {
			  $tid = $_REQUEST['edit'];
			  get_caste_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Caste</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageCaste/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_Caste">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              <input type="hidden" name="old_name" value="<?php echo $caste_name; ?>">
                            
                              <div class="control-group">
                                <label class="control-label">Name</label>
                                <div class="controls">
                                  <input type="text" name="name" id="name" required value="<?php echo $caste_name; ?>">
                                </div>
                              </div>
                              
                              <div class="form-actions">
                                <input type="submit" value="Update" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
    
  				</div> 
          
          <?php } ?>    
</div>
<?php 
get_index_footer();
?>