<?php
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

if(isset($_SESSION['new_appl_id']) && !empty($_SESSION['new_appl_id'])) {
$app_id = $_SESSION['new_appl_id'];
}
else
{
	$app_id = $_SESSION['AppId'];
}
//if(isset($_REQUEST['req']))
//{
//	$app_id = $_REQUEST['req'];
//}

get_application_details($app_id);

if($app_paid != "Y")
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

if($app_paid_amt <= 0)
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

get_view_header();
?>

<style>
@media print {
  body * {
    visibility: hidden;
  }
body {
       display: table;
       table-layout: fixed;
       padding-top: 0;
       padding-bottom: 0;
       height: auto;
       margin-top:-350px !important;
   }
#header,
    #non-printable {
        display: none !important;
    }
    #printable {
        display: block;
    }

  #printpanel, #printpanel * {
    visibility: visible;
  }
  #printpanel {
    position: absolute;
    left: 0;
    top: 0;
  }
}
td{
padding:5px 8px !important;
}

</style>

<section class="page-container cf">

        <div class="container">
        <h5></h5>
        </div>
        
        <?php if($action_type == 'view') { ?>
        
       
            
            <div class="container white_bg">
            <div style="height: 15px;"></div>
            <div class="col-md-3  col-sm-4 col-xs-12">
            </div>
            <div class="col-md-12 col-sm-12 col-xs-12">
                
    <div class="container" id="printpanel">

        <div class="row">
            
            <input type="hidden" name="ctl00$ContentPlaceHolder1$hfCategory">
            <div class="clearfix">&nbsp;</div>
            <div class="col-xs-12 col-sm-12 col-md-1" style="width: 95%; top: 0px; left: 0px;">
                <div class="form-horizontal">
                  <table style="width:100%;">
                       <tbody>
                       <tr style="width:100%;"> 
                         <td  style="width:100%; text-align:center">
                              <img style="float:none; display:inline-block; text-align:center;" src="<?php echo WB_STYLE_URL; ?>assets/img/form-logo.png" alt=" " class="img-responsive">
                            <?php get_std_details($std_id); ?>
                            <span style="font-size:18px; text-align:center; font-weight:bold; float:none; display:inline-block; text-align:center; width:100%;">Application for <?php echo $std_name; ?> Admission 2018-2019</span>
                        <div class="frm_nos">
                    
                    <h4 style="font-style: italic;font-weight: bold; text-align:center; font-family: Verdana; font-size: 16px; color: blue;">Form No. :- <?php echo $application_no; ?></h4>
                    <p></p>
                    
                    </div>

                         </td>
                       </tr>
                           <tr>
                               <td style=" float:left; width:20%;"></td>
                              
                          
                               <td style=" float:left; width:60%; text-align:center;">
                        
                        <?php if(!empty($photo_with_parent)) { ?>
                        <img style="max-width:684px; float:none; display:inline-block; text-align:center; height:410px" src="<?php echo WB_UPLOAD_PICS_URL; ?>temp/<?php echo $photo_with_parent; ?>">
                        <?php } ?>
                    </td>
                    <td style=" float:left; width:20%;"></td>
                    <td>
                    <?php /*?><img src="<?php echo WB_STYLE_URL; ?>assets/img/second_logo.png" style="max-width:100%; margin-top:70px; margin-bottom:100px;"><?php */?>
                    
                    </td>
</tr>
</tbody>
</table>
                    <div style="float:left; width:100%;">
                    <h4 style="font-style: italic;font-weight: bold; font-family: Verdana; font-size: 16px; color: blue;">Student Information</h4>
                    <hr>
                    </div>
                    <div>
                        <table class="table table-striped table-bordered dataTable no-footer" style="color: Black">
                            <tbody>
                                
                               

                                <tr style="font-size: small">
                                    <td>1.</td>
                                    <td style="font-weight:bold;">Student Name:</td>
                                    <td>
                                       <?php echo strtoupper($student_name); ?> 
                                    </td>
                                
                                    <td>2.</td>
                                    <td style="font-weight:bold;">Gender:</td>
                                    <td>
                                        <?php echo strtoupper($sex) ?>
                                    </td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td>3.</td>
                                    <td>
                                        <span style="font-weight:bold;">Date Of Birth:</span></td>
                                    <td>
                                        <span><?php echo date('d M Y', strtotime($dob)); ?></span></td>
                                
                                    <td>4.</td>
                                    <td style="font-weight:bold;">Place of birth:</td>
                                    <td>
                                        <span><?php echo strtoupper($birth_place); ?> </span>
                                    </td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td>5.</td>
                                    <td style="font-weight:bold;">District:</td>
                                    <td>
                                        <span><?php echo strtoupper($district); ?> </span>
                                    </td>
                                
                                    <td>6.</td>
                                    <td style="font-weight:bold;">State:</td>
                                    <td>
                                        <span><?php echo strtoupper($state); ?> </span>
                                    </td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td>7.</td>
                                    <td style="font-weight:bold;">Religion:</td>
                                    <td>
                                        <span> <?php  get_religion_details($religion_id); echo strtoupper($religion_name); ?></span>
                                    </td>
                                
                                    <td>8.</td>
                                    <td style="font-weight:bold;">Caste:</td>
                                    <td>
                                        <span><?php get_caste_details($caste_id); echo strtoupper($caste_name); ?></span>
                                    </td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td>9.</td>
                                    <td style="font-weight:bold;">Category:</td>
                                    <td>
                                        <span><?php  get_category_details($category_id); echo strtoupper($category_name); ?> </span>
                                    </td>
                                   <td></td><td></td><td></td>
                                </tr>



                            </tbody>
                        </table>
                    </div>
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    <div>
                    <h4 style="font-style: italic; font-weight: bold; font-family: Verdana; font-size: 16px; color: blue;" class="center">Parent Details </h4>
                        <table class="table table-striped table-bordered dataTable no-footer" style="color: Black">
                            <tbody>
                                
                               

                                <tr style="font-size: small">
                                    <td>10.</td>
                                    <td style="font-weight:bold;">Father/Guardian Name:</td>
                                    <td>
                                        <span><?php echo strtoupper($father_name); ?></span></td>
                                
                                    <td>11.</td>
                                    <td style="font-weight:bold;">Father Qualification:</td>
                                    <td>
                                        <span><?php echo strtoupper($father_qualification); ?></span></td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td>12.</td>
                                    <td style="font-weight:bold;">Father Occupation:</td>
                                    <td>
                                        <span><?php echo strtoupper($father_occupation) ; ?></span></td>
                                
                                    <td>13.</td>
                                    <td style="width: 25%;font-weight:bold;">Father Firm:</td>
                                    <td>
                                        <span><?php echo strtoupper($father_firm_name) ; ?></span></td>
                                </tr>

                                <tr style="font-size: small">
                                    <td>14.</td>
                                    <td style="font-weight:bold;">Mother Name:</td>
                                    <td>
                                        <span><?php echo strtoupper($mother_name) ; ?></span></td>
                                
                                    <td>15.</td>
                                    <td style="font-weight:bold;">Mother Qualification:</td>
                                    <td>
                                        <span><?php echo strtoupper($mother_qualification) ; ?></span></td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td>16.</td>
                                    <td style="font-weight:bold;">Mother Occupation:</td>
                                    <td>
                                        <span><?php echo strtoupper($mother_occupation) ; ?></span></td>
                                
                                    <td>17.</td>
                                    <td style="font-weight:bold;">Mother Firm:</td>
                                   <td>
                                        <span><?php echo strtoupper($mother_firm_name) ; ?></span></td>
                                </tr>                            


                                <tr>
                                    <td>18.</td>
                                    <td style=" font-size: small;font-weight:bold;"><span style="font-size: small">Mobile Number:</span></td>
                                    <td>
                                        <span><?php echo $mobile_no ; ?></span></td>
                                     <td>19.</td>
                                
                                    <td style=" font-size: small;font-weight:bold;"><span style="font-size: small">Email Id:</span></td>
                                    <td>
                                        <span><?php echo $email_id ; ?></span></td>
                                </tr>
                                
                                <tr style="vertical-align: top;">
                                    <td>20.</td>
                                    <td>
                                        <span style="font-size: small;font-weight:bold;">Phone:</span>
                                    </td>
                                    <td>
                                        <table border="0" style="width: 100%;">
                                            <tbody><tr style="font-size: small">
                                                <td>
                                                    <span style="font-size: small;font-weight:bold;">Res (P&T):</span>
                                                </td>
                                                <td>
                                                    <span><?php echo $res_phone ; ?></span>
                                                </td>

                                           
                                                

                                            </tr>

                                        </tbody></table>
                                    </td>
                                </tr>
                                
                                <tr style="vertical-align: top;">
                                    <td>21.</td>
                                    <td>
                                        <span style="font-size: small;font-weight:bold;">Phone:</span>
                                    </td>
                                    <td>
                                        <table border="0" style="width: 100%;">
                                            <tbody><tr style="font-size: small">
                                                <td>
                                                    <span style="font-size: small;font-weight:bold;">Office (P&T):</span>
                                                </td>
                                                <td>
                                                    <span><?php echo $office_phone ; ?></span>
                                                </td>

                                            
                                                

                                            </tr>

                                        </tbody></table>
                                    </td>
                                </tr>
                                
                                

                                <tr style="vertical-align: top;">
                                    <td>22.</td>
                                    <td>
                                        <span style="font-size: small;font-weight:bold;">Residential Address:</span>
                                    </td>
                                    <td>
                                        <table border="0" style="width: 100%;">
                                            <tbody><tr style="font-size: small">
                                                
                                                <td>
                                                    <span><?php echo strtoupper($res_address); ?></span>
                                                </td>

                                            </tr>

                                            
                                        </tbody></table>
                                    </td>
                                
                                    <td>23.</td>
                                    <td>
                                        <span style="font-size: small;font-weight:bold;">Permanent Address:</span>
                                    </td>
                                    <td>
                                        <table border="0" style="width: 100%;">
                                            <tbody><tr style="font-size: small">
                                               
                                                <td>
                                                    <span><?php echo strtoupper($address); ?></span>
                                                </td>

                                            </tr>

                                            
                                        </tbody></table>
                                    </td>
                                </tr>

                                


                            </tbody>
                        </table>
                    </div>
                                        

                    
                    <h5 style="font-style: italic; font-weight: bold; font-family: Verdana; font-size: 16px; color: blue;" class="center">Declaration:</h5>
                    <div>
                        <table class="table table-striped table-bordered dataTable no-footer" style="color: Black">
                            <tbody>
                                <tr>

                                    <td colspan="4">
                                        <span>I hereby declare that the information submitted by me is correct and true to the best of my knowledge. I shall be liable for any disciplinary/punitive action in case any of the details are found to be incorrect. </span>
                                        <br>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="4">
                                    <div style="float: left">
                                            <p style="margin-top:30px;"><strong>Date</strong> :  <span style="border-bottom:1px dotted#000; padding:0px 30px 0px 5px; color:#000;"><?php echo date('d/m/Y', strtotime($tr_date)); ?></span></p>
                                        </div>
                                        <div style="float: right">
                                        <!--<p style="margin-top:15px;"><strong>Signature of Parent/Guardian</strong> :  <span>
<img src="http://JSSC.cbtexam.in/photos/409007_S.jpg" style="height:50px;width:330px;"></span></p>-->
                                            <br>
                                            <br>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" valign="middle" align="center">
                                        <input type="submit" name="ctl00$ContentPlaceHolder1$btnprint" value="PRINT" onclick="javascript:window.print();" class="btn btn-lg btn-primary btn-block" style="color:White;background-color:#FD6F09;width:100px;">
                                    </td>
                                    <td colspan="2" align="center">
                                        <a href="<?php echo WB_URL; ?>" class="btn btn-lg btn-primary btn-block" style="color:White;background-color:#FD6F09;width:100px;">EXIT</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="form-group" style="text-align: center">
                        <div class="col-lg-12">
                            
                            
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        <!--/.row-->

    </div>

                <br>
            </div>

            <br>
            <div>
            </div>
        </div>
        
         <?php } ?>
        
        
    </section>

<?php 
get_view_footer();
?>