<?php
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

schoolGenSett();
get_fin_year();

$g_id = '';
if(isset($_REQUEST['req']))
{
$g_id = base64_decode(urldecode($_REQUEST['req']));
}
get_gatepass_details($g_id);
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Gatepass</title>


<!--<link href="<?php //echo WB_STYLE_URL; ?>assets/css/bootstrap1.css" type="text/css" rel="stylesheet">-->
</head>

<body>

    <style>
        ul{
            padding: 0;
            list-style-type: none;
            }
    </style>

<table style="width:793.92px;border-collapse: collapse;margin: 0 auto;">
        <tbody>
            <tr style="vertical-align: top;">
                <td style="width:100%;height: auto;">
                    <table class="OuterTable" style="margin: 0 auto;font-family: Nunito;border-spacing: 0;border-collapse: collapse;width: 780px;height: auto;margin-top: 0px;">
                        <thead>
                            <!--title row-->

                            <tr class="printarea">
                                    <th style="width: 100%;text-align: right;font-weight: 400;font-size: 13px;height: 00px;padding-right: 12px;padding: 0px 12px;float: right;margin-right: 39px;">
                                        
                                        <!--<a href="javascript:void(0)" id="lnkPrint" onclick="window.print()"> <input type="submit" value="Print" id="btnSave" style="color: #fff;background: #2196F3;padding: 4px 11px;margin-right: 23%;border-radius: 2px;width: 85px;font-size: 17px;border: 1px solid #1c8fea;"></a>-->
                                        <a href="javascript:void(0);" id="print" style="margin:0px auto;color: #fff;background: #2196F3;padding: 4px 11px;margin-right: 23%;border-radius: 2px;width: 85px;font-size: 17px;border: 1px solid #1c8fea;" onclick=" this.style.display = 'none'; PrintDiv1();">PRINT</a>

                                    </th>
                            </tr>
                            <tr>
                                <th style="width:100%;text-align:center;font-weight:400;font-size:13px;padding-top:0px;">
                                    <ul class="repeatingidcards" style="margin-top:0px;">
                                        <li>
                                            <div style="width:381px;border:1px solid #000;border-bottom-width:2px;margin: 0;margin-top:15px;">
                                                <!--height:550px;-->
                                                <table style="width:100%;position:relative;" cellspacing="0">
                                                    <tbody>
                                                        <tr>
                                                        <th colspan="2" style="border-bottom:1px solid #000;">
                                                            <table style="width:100%;" cellspacing="0">
                                                                <tbody><tr>
                                                                    <td style="width:50px;">
                                                                        <img src="<?php echo WB_STYLE_URL.'images/'; ?>logo_print.png" alt="" style="height: 70px;">
                                                                    </td>
                                                                    <td style="vertical-align: top; padding: 0;">
                                                                            <span style="font-size:16px; font-family: sans-serif; font-weight: 600; padding-top: 10px; display: inline-block;"><?php echo $School_Name; ?></span>
                                                                            <br><span style="font-family: sans-serif; display: inline-block; font-size: 11px; color: #474748;"><?php echo $School_Short_Address; ?><?php if($School_Phone_No != '') { echo ', '.$School_Phone_No; } ?><?php if($School_Email_ID != '') { echo ', '.$School_Email_ID; } ?></span>
                                                                            <?php if($School_Website != '') { ?>
                                                                            <br><span style="font-family: sans-serif; display: inline-block; font-size: 11px; color: #474748;"><?php echo $School_Website; ?></span>
                                                                            <?php } ?>
                                                                            <br><span style="font-family: sans-serif; display: inline-block; font-size: 11px; color: #474748;">Gatepass No. - <?php echo $gatepass_slno; ?></span>
                                                                    </td>
                                                                </tr>
                                                            </tbody></table>
                                                        </th>
                                                    </tr>
                                                                    <tr>
                                                                    
                                                                    <td style="vertical-align: top; padding: 0;border-bottom: 1px solid #000;">
                                                                            <span class="temp"style="font-family: sans-serif; display: inline-block; font-size: 16px; font-weight:600; padding: 10px 15px; color: #000; padding-bottom:10px;">Early Dismissal Slip  </span>
                                                                    </td>
                                                                    <td style="width:50px;vertical-align: top; padding: 0;border-bottom: 1px solid #000;">
                                                                        <img src="<?php echo WB_IMAGE_PATH.'ugpimg/'.$g_teacher_image; ?>" alt="" style="height: 70px; margin-top:-22px;position: absolute; right:0;border: 1px solid #000;">
                                                                    </td>
                                                                </tr>
                                                       
                                                    <tr>
                                                        <th colspan="2" style="border:1px solid #000;border-bottom:0;border-top:0;">
                                                            <table style="width:100%;" cellspacing="0">
                                                                <tbody>
                                                                    <tr>
                                                                    <td colspan="2" style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:32%;text-align:left;padding-left:5px;border-bottom:1px solid #000">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Student Name :</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:68%;text-align:left;padding-left:5px;border-bottom:1px solid #000">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;"><?php echo $g_student_name; ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                                
                                                                <tr>
                                                                    <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:30%;text-align:left;padding-left:5px;border-bottom:1px solid #000">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Class :</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:70%;text-align:left;padding-left:5px;border-bottom:1px solid #000">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;"><?php echo $g_std_name; ?> '<?php echo $g_sec_name; ?>'</span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>

                                                                    </td>
                                                                    <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:45%;text-align:left;padding-left:5px;border-bottom:1px solid #000">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Adm.No. :</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:55%;text-align:left;padding-left:5px;border-bottom:1px solid #000">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;"><?php echo $g_student_admno; ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                                
                                                                <tr>
                                                                    
                                                                    <td colspan="2" style="vertical-align: top; padding: 0;border-bottom: 1px solid #000;">
                                                                            <span style="font-size:16px; line-height: 1.8; font-family: sans-serif; font-weight: 600; padding-top: 3px; display: inline-block;">Purpose of leaving school campus</span>
                                                                    </td>
                                                                </tr>
                                                                 <tr>
                                                                    
                                                                    <td colspan="2" style="vertical-align: top;  text-align:left; padding: 10px 5px;border-bottom: 1px solid #000;">
                                                                            <span style="font-size:15px; line-height: 1.8; font-family: sans-serif; text-align:left; font-weight: 500; padding-top: 3px; display: inline-block;"> <?php echo $g_purpose; ?></span>
                                                                    </td>
                                                                </tr>
                                                                
                                                                
                                                                <tr>
                                                                        <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:30%;text-align:left;padding-left:5px;border-bottom: 1px solid #000;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Date :</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:70%;text-align:left;padding-left:5px;border-bottom: 1px solid #000;border-right:1px solid #000">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;"><?php echo date('d M, Y', strtotime($gatepass_date)); ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                    
                                                                    <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:10px 5px; width:30%;text-align:left;padding-left:5px;border-bottom: 1px solid #000;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Time :</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px; width:70%;text-align:left;padding-left:5px;border-bottom: 1px solid #000;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;"><?php echo date('h:i A', strtotime($gatepass_time)); ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                    
                                                                </tr>
                                                                
                                                                <tr>
                                                                    <td colspan="2" style="vertical-align:middle;padding:0;width:50%;height:20px; border-bottom:1px solid #000">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:25%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Phone No. :</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:75%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;"><?php echo $g_student_mobile; ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="2" style="vertical-align:middle;padding:0;width:50%;height:20px; border-bottom:1px solid #000">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:45%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Relation with Parent :</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:55%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;"><?php echo $g_rel_parent; ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="2" style="vertical-align:middle;padding:0;width:50%;height:20px; padding-top:40px;"></td>
                                                                </tr>
                                                                
                                                                <tr>
                                                                    <td colspan="2" style="vertical-align:middle;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                
                                                                                <td style="vertical-align:top;padding:10px 5px;width:33%;text-align:center;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Principal Sign.</span>
                                                                                </td>

                                                                                <td style="vertical-align:top;padding:10px 5px;width:34%;text-align:center;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;">School Seal</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:33%;text-align:center;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Parent Sign.</span>
                                                                                </td>

                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                                
                                                            </tbody></table>
                                                        </th>
                                                    </tr>
                                                   </tbody></table>
                                            </div>
                                        </li>
                                    </ul>
                                </th>

                                    <th style="width:100%;text-align:center;font-weight:400;font-size:13px;padding-top:0px;">
                                        <ul class="repeatingidcards">
                                            <li>
                                            <div style="width:381px;border:1px solid #000;border-bottom-width:2px;margin: 0;margin-top:15px;">
                                                <!--height:550px;-->
                                                <table style="width:100%;position:relative;" cellspacing="0">
                                                    <tbody>
                                                        <tr>
                                                        <th colspan="2" style="border-bottom:1px solid #000;">
                                                            <table style="width:100%;" cellspacing="0">
                                                                <tbody><tr>
                                                                    <td style="width:50px;">
                                                                        <img src="<?php echo WB_STYLE_URL.'images/'; ?>logo_print.png" alt="" style="height: 70px;">
                                                                    </td>
                                                                    <td style="vertical-align: top; padding: 0;">
                                                                            <span style="font-size:16px; font-family: sans-serif; font-weight: 600; padding-top: 10px; display: inline-block;"><?php echo $School_Name; ?></span>
                                                                            <br><span style="font-family: sans-serif; display: inline-block; font-size: 11px; color: #474748;"><?php echo $School_Short_Address; ?><?php if($School_Phone_No != '') { echo ', '.$School_Phone_No; } ?><?php if($School_Email_ID != '') { echo ', '.$School_Email_ID; } ?></span>
                                                                            <?php if($School_Website != '') { ?>
                                                                            <br><span style="font-family: sans-serif; display: inline-block; font-size: 11px; color: #474748;"><?php echo $School_Website; ?></span>
                                                                            <?php } ?>
                                                                            <br><span style="font-family: sans-serif; display: inline-block; font-size: 11px; color: #474748;">Gatepass No. - <?php echo $gatepass_slno; ?></span>
                                                                    </td>
                                                                </tr>
                                                            </tbody></table>
                                                        </th>
                                                    </tr>
                                                                    <tr>
                                                                    
                                                                    <td style="vertical-align: top; padding: 0;border-bottom: 1px solid #000;">
                                                                            <span class="temp"style="font-family: sans-serif; display: inline-block; font-size: 16px; font-weight:600; padding: 10px 15px; color: #000; padding-bottom:10px;">Early Dismissal Slip</span>
                                                                    </td>
                                                                    <td style="width:50px;vertical-align: top; padding: 0;border-bottom: 1px solid #000;">
                                                                        <img src="<?php echo WB_IMAGE_PATH.'ugpimg/'.$g_teacher_image; ?>" alt="" style="height: 70px; margin-top:-22px;position: absolute; right:0;border: 1px solid #000;">
                                                                    </td>
                                                                </tr>
                                                    <tr>
                                                        <th colspan="2" style="border:1px solid #000;border-bottom:0;border-top:0;">
                                                            <table style="width:100%;" cellspacing="0">
                                                                <tbody>
                                                                    <tr>
                                                                    <td colspan="2" style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:32%;text-align:left;padding-left:5px;border-bottom:1px solid #000">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Student Name :</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:68%;text-align:left;padding-left:5px;border-bottom:1px solid #000">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;"><?php echo $g_student_name; ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                                
                                                                <tr>
                                                                    <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:30%;text-align:left;padding-left:5px;border-bottom:1px solid #000">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Class :</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:70%;text-align:left;padding-left:5px;border-bottom:1px solid #000">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;"><?php echo $g_std_name; ?> '<?php echo $g_sec_name; ?>'</span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>

                                                                    </td>
                                                                    <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:45%;text-align:left;padding-left:5px;border-bottom:1px solid #000">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Adm.No. :</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:55%;text-align:left;padding-left:5px;border-bottom:1px solid #000">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;"><?php echo $g_student_admno; ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                                
                                                                <tr>
                                                                    
                                                                    <td colspan="2" style="vertical-align: top; padding: 0;border-bottom: 1px solid #000;">
                                                                            <span style="font-size:16px; line-height: 1.8; font-family: sans-serif; font-weight: 600; padding-top: 3px; display: inline-block;">Purpose of leaving school campus</span>
                                                                    </td>
                                                                </tr>
                                                                 <tr>
                                                                    
                                                                    <td colspan="2" style="vertical-align: top;  text-align:left; padding: 10px 5px;border-bottom: 1px solid #000;">
                                                                            <span style="font-size:15px; line-height: 1.8; font-family: sans-serif; text-align:left; font-weight: 500; padding-top: 3px; display: inline-block;"><?php echo $g_purpose; ?></span>
                                                                    </td>
                                                                </tr>
                                                                
                                                                
                                                                <tr>
                                                                        <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:30%;text-align:left;padding-left:5px;border-bottom: 1px solid #000;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Date :</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:70%;text-align:left;padding-left:5px;border-bottom: 1px solid #000;border-right:1px solid #000">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;"><?php echo date('d M, Y', strtotime($gatepass_date)); ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                    
                                                                    <td style="vertical-align:middle;padding:0;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:10px 5px; width:30%;text-align:left;padding-left:5px;border-bottom: 1px solid #000;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Time :</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px; width:70%;text-align:left;padding-left:5px;border-bottom: 1px solid #000;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;"><?php echo date('h:i A', strtotime($gatepass_time)); ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                    
                                                                </tr>
                                                                
                                                                <tr>
                                                                    <td colspan="2" style="vertical-align:middle;padding:0;width:50%;height:20px; border-bottom:1px solid #000">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:25%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Phone No. :</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:75%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;"><?php echo $g_student_mobile; ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="2" style="vertical-align:middle;padding:0;width:50%;height:20px; border-bottom:1px solid #000">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:45%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Relation with Parent :</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:55%;text-align:left;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;"><?php echo $g_rel_parent; ?></span>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="2" style="vertical-align:middle;padding:0;width:50%;height:20px; padding-top:40px;"></td>
                                                                </tr>
                                                                
                                                                <tr>
                                                                    <td colspan="2" style="vertical-align:middle;width:50%;height:20px;">
                                                                        <table style="width:100%;" cellspacing="0">
                                                                            <tbody><tr>
                                                                                
                                                                                <td style="vertical-align:top;padding:10px 5px;width:33%;text-align:center;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Principal Sign.</span>
                                                                                </td>

                                                                                <td style="vertical-align:top;padding:10px 5px;width:34%;text-align:center;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #000;font-weight: normal;">School Seal</span>
                                                                                </td>
                                                                                <td style="vertical-align:top;padding:10px 5px;width:33%;text-align:center;padding-left:5px;">
                                                                                    <span style="font-family: sans-serif;display: inline-block;font-size: 15px;color: #474748;font-weight:500;">Parent Sign.</span>
                                                                                </td>

                                                                            </tr>
                                                                        </tbody></table>
                                                                    </td>
                                                                </tr>
                                                                
                                                            </tbody></table>
                                                        </th>
                                                    </tr>
                                                   </tbody></table>
                                            </div>
                                        </li>
                                        </ul>
                                    </th>
                            </tr>
                        </thead>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>

        

<br/>
<br/>


<script type="text/javascript">     
    function PrintDiv1() {   
        //document.getElementsByClassName('printarea').style.visibility = 'hidden';
         window.print();
        
            }
			
	function PrintDiv() {    
       window.print();
            }		
 </script>

</body>
</html>
<?php 
//get_blank_footer();
?>