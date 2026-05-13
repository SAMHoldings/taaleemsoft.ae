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

$app_id = "";
if(isset($_REQUEST['req']))
{
	$app_id = $_REQUEST['req'];
}

get_application_details($app_id);
get_view_header();
?>

<style>
@media print {
  body * {
    visibility: hidden;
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
                	<div class="col-md-2">
                    <img src="<?php echo WB_STYLE_URL; ?>assets/img/Loyola_Jamshedpur_logo.png" style="max-width:100%; margin-top:30px;">
                    </div>
                    <div class="col-md-8">
                        <span style="color:black; float:left; margin-bottom:10px; width:100%; text-align:center; font-weight: bold; font-size: 22px">LOYOLA SCHOOL, JAMSHEDPUR <br>
                            <?php get_std_details($std_id); ?>
                            <span style="font-size:18px;">Application for <?php echo $std_name; ?> Admission 2017-2018</span>
                        </span>
                        <?php if(!empty($photo)) { ?>
                        <img src="<?php echo WB_UPLOAD_PICS_URL; ?>temp/<?php echo $photo; ?>" style="height:100%;width:100%;">
                        <?php } ?>
                    </div>
                    <div class="col-md-2">
                    <img src="<?php echo WB_STYLE_URL; ?>assets/img/second_logo.png" style="max-width:100%; margin-top:70px; margin-bottom:100px;">
                    <div class="frm_nos">
                    <p><?php echo $application_no; ?></p>
                    <h4 style="font-style: italic;font-weight: bold; font-family: Verdana; font-size: 16px; color: blue;">Form No.</h4>
                    </div>
                    </div>
                    <div style="float:left; width:100%;">
                    <h4 style="font-style: italic;font-weight: bold; font-family: Verdana; font-size: 16px; color: blue;">Student Information</h4>
                    <hr>
                    </div>
                    <div>
                        <table class="table table-striped table-bordered dataTable no-footer" style="color: Black">
                            <tbody>
                                
                               

                                <tr style="font-size: small">
                                    <td style="width: 5%;">1.</td>
                                    <td style="width: 25%;font-weight:bold;">Student Name:</td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php echo $student_name ?> </span>
                                    </td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td style="width: 5%;">2.</td>
                                    <td style="width: 25%;font-weight:bold;">Gender:</td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php echo $sex ?> </span>
                                    </td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td>3.</td>
                                    <td>
                                        <span style="font-weight:bold;">Date Of Birth:</span></td>
                                    <td>
                                        <span><?php echo date('d M Y', strtotime($student_name)); ?></span></td>
                                </tr>

                                <tr style="font-size: small">
                                    <td style="width: 5%;">4.</td>
                                    <td style="width: 25%;font-weight:bold;">Place of birth:</td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php echo $birth_place ?> </span>
                                    </td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td style="width: 5%;">5.</td>
                                    <td style="width: 25%;font-weight:bold;">District:</td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php echo $district ?> </span>
                                    </td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td style="width: 5%;">6.</td>
                                    <td style="width: 25%;font-weight:bold;">State:</td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php echo $state ?> </span>
                                    </td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td style="width: 5%;">7.</td>
                                    <td style="width: 25%;font-weight:bold;">Religion:</td>
                                    <td style="width: 45%;" colspan="2">
                                        <span> <?php  get_religion_details($religion_id); echo $religion_name; ?></span>
                                    </td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td style="width: 5%;">8.</td>
                                    <td style="width: 25%;font-weight:bold;">Caste:</td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php get_caste_details($caste_id); echo $caste_name; ?></span>
                                    </td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td style="width: 5%;">9.</td>
                                    <td style="width: 38%;font-weight:bold;">Category:</td>
                                    <td style="width: 55%;" colspan="2">
                                        <span><?php  get_category_details($category_id); echo $category_name; ?> </span>
                                    </td>
                                </tr>



                            </tbody>
                        </table>
                    </div>
                    
                    <div>
                    <h4 style="font-style: italic; font-weight: bold; font-family: Verdana; font-size: 16px; color: blue;" class="center">Parent Details </h4>
                        <table class="table table-striped table-bordered dataTable no-footer" style="color: Black">
                            <tbody>
                                
                               

                                <tr style="font-size: small">
                                    <td style="width: 5%;">10.</td>
                                    <td style="width: 25%;font-weight:bold;">Father/Guardian Name:</td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php echo $father_name ; ?></span></td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td style="width: 5%;">11.</td>
                                    <td style="width: 25%;font-weight:bold;">Father Qualification:</td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php echo $father_qualification; ?></span></td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td style="width: 5%;">12.</td>
                                    <td style="width: 25%;font-weight:bold;">Father Occupation:</td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php echo $father_occupation ; ?></span></td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td style="width: 5%;">13.</td>
                                    <td style="width: 25%;font-weight:bold;">Father Firm:</td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php echo $father_firm_name ; ?></span></td>
                                </tr>

                                <tr style="font-size: small">
                                    <td style="width: 5%;">14.</td>
                                    <td style="width: 25%;font-weight:bold;">Mother Name:</td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php echo $mother_name ; ?></span></td>
                                </tr>

                                
                                
                                <tr style="font-size: small">
                                    <td style="width: 5%;">15.</td>
                                    <td style="width: 25%;font-weight:bold;">Mother Qualification:</td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php echo $mother_qualification ; ?></span></td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td style="width: 5%;">16.</td>
                                    <td style="width: 25%;font-weight:bold;">Mother Occupation:</td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php echo $mother_occupation ; ?></span></td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td style="width: 5%;">17.</td>
                                    <td style="width: 25%;font-weight:bold;">Mother Firm:</td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php echo $mother_firm_name ; ?></span></td>
                                </tr>                            


                                <tr>
                                    <td style="width: 5%;">18.</td>
                                    <td style="width: 25%; font-size: small;font-weight:bold;"><span style="font-size: small">Mobile Number:</span></td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php echo $mobile_no ; ?></span></td>
                                </tr>

                                <tr>
                                    <td style="width: 5%;">19.</td>
                                    <td style="width: 25%; font-size: small;font-weight:bold;"><span style="font-size: small">Email Id:</span></td>
                                    <td style="width: 45%;" colspan="2">
                                        <span><?php echo $email_id ; ?></span></td>
                                </tr>
                                
                                <tr style="vertical-align: top;">
                                    <td style="width: 3%">20.</td>
                                    <td style="width: 30%">
                                        <span style="font-size: small;font-weight:bold;">Phone:</span>
                                    </td>
                                    <td colspan="4">
                                        <table border="0" style="width: 100%;">
                                            <tbody><tr style="font-size: small">
                                                <td style="width: 32%">
                                                    <span style="font-size: small;font-weight:bold;">Res (P&T):</span>
                                                </td>
                                                <td>
                                                    <span><?php echo $res_phone ; ?></span>
                                                </td>

                                            </tr>

                                            <tr style="display:none;">
                                                <td style="width: 32%">
                                                    <span style="font-size: small;font-weight:bold;">Tisco:</span>
                                                    <span style="font-size: small">&nbsp; </span></td>
                                                <td>
                                                    <span><?php echo $res_tisco ; ?></span>

                                                </td>

                                            </tr>

                                        </tbody></table>
                                    </td>
                                </tr>
                                
                                <tr style="vertical-align: top;">
                                    <td style="width: 3%">21.</td>
                                    <td style="width: 30%">
                                        <span style="font-size: small;font-weight:bold;">Phone:</span>
                                    </td>
                                    <td colspan="4">
                                        <table border="0" style="width: 100%;">
                                            <tbody><tr style="font-size: small">
                                                <td style="width: 32%">
                                                    <span style="font-size: small;font-weight:bold;">Office (P&T):</span>
                                                </td>
                                                <td>
                                                    <span><?php echo $office_phone ; ?></span>
                                                </td>

                                            </tr>

                                            <tr style="display:none;">
                                                <td style="width: 32%">
                                                    <span style="font-size: small;font-weight:bold;">Tisco:</span>
                                                    <span style="font-size: small">&nbsp; </span></td>
                                                <td>
                                                    <span><?php echo $office_tisco ; ?></span>

                                                </td>

                                            </tr>

                                        </tbody></table>
                                    </td>
                                </tr>
                                
                                

                                <tr style="vertical-align: top;">
                                    <td style="width: 3%">22.</td>
                                    <td style="width: 30%">
                                        <span style="font-size: small;font-weight:bold;">Residential Address:</span>
                                    </td>
                                    <td colspan="4">
                                        <table border="0" style="width: 100%;">
                                            <tbody><tr style="font-size: small">
                                                <td style="width: 32%">
                                                    <span style="font-size: small;font-weight:bold;">Address:</span>
                                                </td>
                                                <td>
                                                    <span><?php echo $res_address; ?></span>
                                                </td>

                                            </tr>

                                            
                                        </tbody></table>
                                    </td>
                                </tr>
                                
                                <tr style="vertical-align: top;">
                                    <td style="width: 3%">23.</td>
                                    <td style="width: 30%">
                                        <span style="font-size: small;font-weight:bold;">Permanent Address:</span>
                                    </td>
                                    <td colspan="4">
                                        <table border="0" style="width: 100%;">
                                            <tbody><tr style="font-size: small">
                                                <td style="width: 32%">
                                                    <span style="font-size: small;font-weight:bold;">Address:</span>
                                                </td>
                                                <td>
                                                    <span><?php echo $address; ?></span>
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