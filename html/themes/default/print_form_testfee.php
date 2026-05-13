 <?php
 get_blank_header();
 
 schoolGenSett();

// $action_type = '';
// if(isset($_REQUEST['q']))
// {
// 	$action_type = $_REQUEST['q'];
// }
// if ($action_type !=='preview'){
// 	$_SESSION['err'] = "UNKNOWN REQUEST";
//     header ('location:'.WB_URL.'dashboard'.'');
// 	exit();	
// }
 ?>
<style>
<link rel="stylesheet" href="assets/img/bootstrap.css">
body
{
	color:#000;
	font-family:calibri;
}
p{
	margin-bottom:10px;
	font-size:16px;
	}
.sex span3{
	float:none;
	display:inline-block;
	text-align:center;
	border:2px solid #000;
	padding:6px 20px;
	font-weight:bold;
	margin-top:118px;
	}
.Fee-Receipt
{
  margin-top: 2px;
}
.Fee-Receipt page[size="A4"] {
  background: white;
  width: 21cm;
  height: 29.7cm;
  display: block;
  margin: 0 auto;
  margin-bottom: 0.5cm;
  box-shadow: 0 0 0.5cm rgba(0,0,0,0.3);
  padding: 15px 30px;
}
@media print {
.Fee-Receipt page[size="A4"] {
    margin: 0;
    box-shadow: 0;
  }
  #lnkPrint{ display: none;}
}
.Fee-Receipt .ralli-school-info
{}
.Fee-Receipt .ralli-school-info h3
{
    margin: 0;
    font-family: sans-serif;
    font-weight: 600;
    font-size: 24px;
}
.Fee-Receipt .ralli-school-info p
{
margin-bottom:0;
}
.Fee-Receipt .header-fee-slip
{
border: 2px solid #A7A7A7;
  width: auto;
  display: inline-block;
  padding: 0px 28px;
  margin-top: 3px;
  font-weight: 600;
  box-shadow: 4px 4px 0px rgba(0, 0, 0, 0.24);
  line-height: 20px !important;
  margin-top:10px;
}
.Fee-Receipt .blck
{
display: block;
color:#000;
font-size: 13px;
}
.Fee-Receipt .blck span
{
font-weight: 300;
}
.detail-slip
{
   color: #000;
    display: block;
    width: 100%;
    border-bottom: 1px solid #C1C1C1;
    font-size: 13px;
}
.detail-slip span
{
font-weight: 400;
  color: #000;
}
.Fee-Receipt .table
{
border: 1px solid #000;
    width: 100%;
    margin-bottom: 3px;
}
.Fee-Receipt .table > thead >tr 
{
border-bottom: 1px solid #ddd;
  background: #ECECEC;
  border-collapse: collapse;

}
.Fee-Receipt .table > tbody >tr 
{
border-bottom:1px dotted #ddd;
}
.Fee-Receipt .table > thead >tr > th,.Fee-Receipt .table > tbody >tr > td
{
    border-bottom: none;
    height: 18px!important;
    padding: 0 10px !important;
    font-size: 13px;
}
.Fee-Receipt .table > thead >tr > th:nth-child(1),.Fee-Receipt .table > tbody >tr > td:nth-child(1)
{
 text-align: left;
  padding: 5px 15px;

}
.Fee-Receipt .table > thead >tr > th:nth-child(3),.Fee-Receipt .table > tbody >tr > td:nth-child(3)
{
 padding: 5px 10px;
text-align: right;
border-left:1px solid #AFAEAE;
}
.Fee-Receipt .table > thead >tr > th:nth-child(2),.Fee-Receipt .table > tbody >tr > td:nth-child(2)
{
 padding: 5px 10px;
text-align: right;

border-left:1px solid #AFAEAE;
}
.Fee-Receipt .table > tbody >tr.imp td 
{
  border-top: 1px solid #B7B5B5;
  border-bottom: 1px solid #BDB7B7;
  background: #EEEEEE;
}
.Fee-Receipt .table > tbody >tr >td.bb-black
{
  border-bottom: 1px solid #000;
}


.Fee-Receipt .table > thead >tr > th > strong
{
font-size: 13px;
  color: #000;
}
.Fee-Receipt .bank-dtal p
{
  margin-bottom: 0;
  font-size: 12px;
}
.Fee-Receipt .bank-dtal p span
{
  font-size: 15px;
  font-weight: 600;
}
.Fee-Receipt .bank-dtal p small
{
font-size: 14px;
  font-weight: bold;
}
.extra-details p
{
  margin: 0;
  font-size: 11px;
}
.extra-details p strong
{
font-size: 12px;
font-style: italic;
}
.sign-fee
{
font-size: 14px !important;
  font-style: italic;
  margin-bottom: 30px !important;
}
.autority-fee
{
font-size: 14px !important;
    display:block;
    float:right;
    font-weight: 600;
}
.text-center
{
text-align:center;
}
</style>
 <style>
				   td
				   {
					   padding:5px;
					   font-size:12px;
					   color:#000;
				   }
				   th
				   {
					   background: #ddd !important;
					   padding:5px;
					   font-size:12px;
					   color:#000;
					   font-weight:bold;
				   }
				</style>

<style type="text/css">
@font-face {
  font-weight: 400;
  font-style:  normal;
  font-family: 'Circular-Loom';

  src: url('https://cdn.loom.com/assets/fonts/circular/CircularXXWeb-Book-cd7d2bcec649b1243839a15d5eb8f0a3.woff2') format('woff2');
}

@font-face {
  font-weight: 500;
  font-style:  normal;
  font-family: 'Circular-Loom';

  src: url('https://cdn.loom.com/assets/fonts/circular/CircularXXWeb-Medium-d74eac43c78bd5852478998ce63dceb3.woff2') format('woff2');
}

@font-face {
  font-weight: 700;
  font-style:  normal;
  font-family: 'Circular-Loom';

  src: url('https://cdn.loom.com/assets/fonts/circular/CircularXXWeb-Bold-83b8ceaf77f49c7cffa44107561909e4.woff2') format('woff2');
}

@font-face {
  font-weight: 900;
  font-style:  normal;
  font-family: 'Circular-Loom';

  src: url('https://cdn.loom.com/assets/fonts/circular/CircularXXWeb-Black-bf067ecb8aa777ceb6df7d72226febca.woff2') format('woff2');
}</style></head>
<body>
    
<?php
    
$app_id = '';
if(isset($_REQUEST['req']))
{
    $app_id = base64_decode(urldecode($_REQUEST['req']));
}
get_application_details($app_id);
get_fin_year_details($app_finyear);
?>

    <section>
        <div class="Fee-Receipt">
            <page size="A4">
                <div>
                    <div class="row">
                        <div class="col-xs-2 col-sm-2">
                            
                                <img src="<?php echo WB_STYLE_URL.'images/logo.png'; ?>" class="img img-responsive" alt="logo">
                        </div>
                        <div class="col-xs-10 col-sm-10 text-center" style="padding-right: 75px;">
                            <div class="ralli-school-info">
                                <h3><?php echo $School_Name; ?> <a href="javascript:void(0)" id="lnkPrint" onclick="window.print()"> <i class="pull-right" style="position:absolute; font-size:13px; right:0;background: #459414; color: #fff; background: #2196F3; padding: 3px 9px; margin-right: 5px; border-radius: 3px; width: 72px;">Print</i></a>
                                </h3>
                                    <p><?php echo $School_Short_Address; ?></p>
                                    <p><?php if($School_Phone_No != '') { echo $School_Phone_No; } ?><span><?php if($School_Phone_No != '' && $School_Website != '') { echo ', '; } ?></span><?php if($School_Website != '') { echo $School_Website; } ?></p>
                                    <p></p>
                                
                                <h4 class="">(<?php echo $n_fin_from_to; ?>)</h4>
                                <p class="header-fee-slip">Form Fee Receipt (Student Copy)</p>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="margin-top: 10px;">
                        <div class="col-xs-7 col-sm-7">
                            <div class="row">
                                <div class="col-xs-4 col-sm-4 ">
                                    <strong class="blck">Registration No.</strong>
                                </div>
                                <div class="col-xs-8 col-sm-8">
                                    <strong class="detail-slip"> <?php echo $application_no; ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-5 col-sm-5">
                            <div class="row">
                                <div class="col-xs-5 col-sm-5">
                                    <strong class="blck">Receipt No.</strong>
                                </div>
                                <div class="col-xs-7 col-sm-7">
                                    <strong class="detail-slip"> <?php echo $app_id; ?><sup></sup></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-7 col-sm-7">
                            <div class="row">
                                <div class="col-xs-4 col-sm-4 ">
                                    <strong class="blck">Student Name</strong>
                                </div>
                                <div class="col-xs-8 col-sm-8">
                                    <strong class="detail-slip"> <?php echo $student_name; ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-5 col-sm-5">
                            <div class="row">
                                <div class="col-xs-5 col-sm-5">
                                    <strong class="blck">Receipt Date</strong>
                                </div>
                                <div class="col-xs-7 col-sm-7">
                                    <strong class="detail-slip"> <?php echo date('d/m/Y', strtotime($app_test_fee_date)); ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-7 col-sm-7">
                            <div class="row">
                                <div class="col-xs-4 col-sm-4 ">
                                    <strong class="blck">Father Name</strong>
                                </div>
                                <div class="col-xs-8 col-sm-8">
                                    <strong class="detail-slip"><span> <?php echo $father_name; ?></span></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-5 col-sm-5">
                            <div class="row">
                                <div class="col-xs-5 col-sm-5">
                                    <strong class="blck">Billing Period</strong>
                                </div>
                                <div class="col-xs-7 col-sm-7">
                                    <strong class="detail-slip"> <span></span></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-xs-7 col-sm-7">
                            <div class="row">
                                <div class="col-xs-4 col-sm-4 ">
                                    <strong class="blck">Class / Sec</strong>
                                </div>
                                <div class="col-xs-8 col-sm-8">
                                    <strong class="detail-slip"><span> <?php echo $std_name; ?></span></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-5 col-sm-5">
                            <div class="row">
                                <div class="col-xs-5 col-sm-5">
                                    <strong class="blck">Session</strong>
                                </div>
                                <div class="col-xs-7 col-sm-7">
                                    <strong class="detail-slip"> <span><?php echo $n_fin_from_to; ?></span></strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 20px;">
                        <div class="col-sm-12">
                            <table class="table">
                                <thead>
                                    <tr>

                                        <th><strong>Fee Head</strong></th>
                                        <th><strong>Amount (Rs.)</strong></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr>
                                        <td>Form Fee </td>
                                        <td><?php echo $app_test_fee; ?></td>
                                    </tr>

                                    
                                    <tr class="bank-dtal">
                                        <td colspan="2">
                                            <p>
                                                <span>Mode of Payment:</span> <small><?php echo $app_test_fee_payment_mode; ?></small>
                                            </p>
                                            
                                        </td>

                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row extra-details">

                        <div class="col-sm-4 text-right">
                            <p class="sign-fee">&nbsp;</p>
                                <strong class="autority-fee">Auth. Signatory</strong>
                        </div>
                    </div>
                    <div class="row" style="border-bottom: 1px dashed gray; padding-bottom:80px;">
                        <div class="col-sm-8">
                            <span style="display: table; width: 100%; font-size: 12px;">
                                <sup>*</sup>
                                Cheques/Demand Drafts are subject to realization.
                            </span>
                        </div>
                        <div class="col-sm-4 text-right">
                            <span style="display: table; width: 100%; font-size: 12px;"><?php echo $School_Name; ?> ..</span>
                        </div>
                    </div>
                </div>
                    <div style="margin-top:80px;">
                        <div class="row">
                            <div class="col-xs-2 col-sm-2">
                                
                                    <img src="<?php echo WB_STYLE_URL.'images/logo.png'; ?>" class="img img-responsive" alt="logo">
                            </div>
                            <div class="col-xs-10 col-sm-10 text-center" style="padding-right: 75px;">
                                <div class="ralli-school-info">
                                    <h3><?php echo $School_Name; ?></h3>
                                    <p><?php echo $School_Short_Address; ?></p>
                                    <p><?php if($School_Phone_No != '') { echo $School_Phone_No; } ?><span><?php if($School_Phone_No != '' && $School_Website != '') { echo ', '; } ?></span><?php if($School_Website != '') { echo $School_Website; } ?></p>
                                    <p></p>
                                    <h4 class="">(<?php echo $n_fin_from_to; ?>)</h4>
                                    <p class="header-fee-slip">Form Fee Receipt (Office Copy)</p>
                                </div>
                            </div>
                        </div>
                        <div class="row" style="margin-top: 10px;">
                            <div class="col-xs-7 col-sm-7">
                                <div class="row">
                                    <div class="col-xs-4 col-sm-4 ">
                                        <strong class="blck">Registration No.</strong>
                                    </div>
                                    <div class="col-xs-8 col-sm-8">
                                        <strong class="detail-slip"> <?php echo $application_no; ?></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-5 col-sm-5">
                                <div class="row">
                                    <div class="col-xs-5 col-sm-5">
                                        <strong class="blck">Receipt No.</strong>
                                    </div>
                                    <div class="col-xs-7 col-sm-7">
                                        <strong class="detail-slip"> <?php echo $app_id; ?><sup></sup></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-7 col-sm-7">
                                <div class="row">
                                    <div class="col-xs-4 col-sm-4 ">
                                        <strong class="blck">Student Name</strong>
                                    </div>
                                    <div class="col-xs-8 col-sm-8">
                                        <strong class="detail-slip"> <?php echo $student_name; ?></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-5 col-sm-5">
                                <div class="row">
                                    <div class="col-xs-5 col-sm-5">
                                        <strong class="blck">Receipt Date</strong>
                                    </div>
                                    <div class="col-xs-7 col-sm-7">
                                        <strong class="detail-slip"> <?php echo date('d/m/Y', strtotime($tr_date)); ?></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-7 col-sm-7">
                                <div class="row">
                                    <div class="col-xs-4 col-sm-4 ">
                                        <strong class="blck">Father Name</strong>
                                    </div>
                                    <div class="col-xs-8 col-sm-8">
                                        <strong class="detail-slip"><span> <?php echo $father_name; ?></span></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-5 col-sm-5">
                                <div class="row">
                                    <div class="col-xs-5 col-sm-5">
                                        <strong class="blck">Billing Period</strong>
                                    </div>
                                    <div class="col-xs-7 col-sm-7">
                                        <strong class="detail-slip"> <span></span></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-7 col-sm-7">
                                <div class="row">
                                    <div class="col-xs-4 col-sm-4 ">
                                        <strong class="blck">Class / Sec</strong>
                                    </div>
                                    <div class="col-xs-8 col-sm-8">
                                        <strong class="detail-slip"><span> <?php echo $std_name; ?></span></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-5 col-sm-5">
                                <div class="row">
                                    <div class="col-xs-5 col-sm-5">
                                        <strong class="blck">Session</strong>
                                    </div>
                                    <div class="col-xs-7 col-sm-7">
                                        <strong class="detail-slip"> <span><?php echo $n_fin_from_to; ?></span></strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row" style="margin-top: 20px;">
                            <div class="col-sm-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th><strong>Fee Head</strong></th>
                                            <th><strong>Amount (Rs.)</strong></th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td>Form Fee </td>
                                            <td><?php echo $app_test_fee; ?></td>
                                        </tr>

                                        
                                        <tr class="bank-dtal">
                                            <td colspan="2">
                                                <p>
                                                    <span>Mode of Payment:</span> <small><?php echo $app_test_fee_payment_mode; ?></small>
                                                </p>
                                                
                                            </td>

                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row extra-details">
                            <div class="col-sm-4 text-right">
                                <p class="sign-fee">&nbsp;</p>
                                    <strong class="autority-fee">Auth. Signatory</strong>
                            </div>
                        </div>
                        <div class="row" style="padding-bottom: 5px;">
                            <div class="col-sm-8">
                                <span style="display: table; width: 100%; font-size: 12px;">
                                    <sup>*</sup>
                                    Cheques/Demand Drafts are subject to realization.
                                </span>
                            </div>
                            <div class="col-sm-4 text-right">
                            <span style="display: table; width: 100%; font-size: 12px;"><?php echo $School_Name; ?> ..</span>
                            </div>
                        </div>
                    </div>
            </page>
        </div>
    </section>


<?php 
get_blank_footer();
?>