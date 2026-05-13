<?php
get_index_header();

?>
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/css/AdminLTE.min.css">

<script>
$(document).ready(function() {
	$("#std").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#div_section'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section_rpt&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
        });
});
</script>

<style>
.frm-lefts {
    width: 185px;
}
.frm-lefts-300 {
    float:left;
    width: 305px;
}
</style>

<style>
	    .col-xs-12 .bg-yellow-p
		{
			background-color:#f39c12;
		}
		
		.col-xs-12 .bg-aqua-p
		{
			background-color:#00c0ef;
		}
		@media (max-width: 992px)
		{
.col-md-3 {
    float: left;
    width: 100%;
}
.main-header {
    position: relative;
    border-top: 1px solid black;
}
.pts {
    font-size: 13px !important;
    max-height: 80px;
    min-height: 30px !important;
    margin-bottom:5px;
}
.quick-actions_homepage .row{
    margin-right:0px;
    margin-left:0px;
}
.container-fluid{
    padding: 5px;
}
.dataTables_wrapper{
    overflow-x:scroll;
}
.quick-actions_homepage{
    padding: 15px 10px 10px 10px;
}
.quick-actions_homepage i {
    font-size: 18px !important;
    height: 30px;
}
thead tr {
    background: #f6f6f6;
}
.col-sm-6{
    padding:5px;
}
td strong{
        font-size: 12px;
}
.quicks {
    margin-bottom: 0px !important;
}
.widget-content{
    padding: 30px 0px 25px !important;
    margin-bottom:15px !important;
}
#header h1 {
    width: 60% !important;
    margin: auto !important;
    padding-top: 11px;
    top: 15px;
}
}
		@media (min-width: 276px) {
  .col-sm {
    flex-basis: 0;
    flex-grow: 1;
    max-width: 100%;
  }
  .row-cols-sm-1 > * {
    flex: 0 0 100%;
    max-width: 100%;
  }
  .row-cols-sm-2 > * {
    flex: 0 0 50%;
    max-width: 50%;
  }
  .row-cols-sm-3 > * {
    flex: 0 0 33.33333%;
    max-width: 33.33333%;
  }
  .row-cols-sm-4 > * {
    flex: 0 0 25%;
    max-width: 25%;
  }
  .row-cols-sm-5 > * {
    flex: 0 0 20%;
    max-width: 20%;
  }
  .row-cols-sm-6 > * {
    flex: 0 0 16.66667%;
    max-width: 16.66667%;
  }
  .col-sm-auto {
    flex: 0 0 auto;
    width: auto;
    max-width: 100%;
  }
  .col-sm-1 {
    flex: 0 0 8.33333%;
    max-width: 8.33333%;
  }
  .col-sm-2 {
    flex: 0 0 16.66667%;
    max-width: 16.66667%;
  }
  .col-sm-3 {
    flex: 0 0 25%;
    max-width: 25%;
  }
  .col-sm-4 {
    flex: 0 0 33.33333%;
    max-width: 33.33333%;
  }
  .col-sm-5 {
    flex: 0 0 41.66667%;
    max-width: 41.66667%;
  }
  .col-sm-6 {
    flex: 0 0 50%;
    max-width: 50%;
  }
  .col-sm-7 {
    flex: 0 0 58.33333%;
    max-width: 58.33333%;
  }
  .col-sm-8 {
    flex: 0 0 66.66667%;
    max-width: 66.66667%;
  }
  .col-sm-9 {
    flex: 0 0 75%;
    max-width: 75%;
  }
  .col-sm-10 {
    flex: 0 0 83.33333%;
    max-width: 83.33333%;
  }
  .col-sm-11 {
    flex: 0 0 91.66667%;
    max-width: 91.66667%;
  }
  .col-sm-12 {
    flex: 0 0 100%;
    max-width: 100%;
  }
  .order-sm-first {
    order: -1;
  }
		}

.dataTables_filter{
    position:relative;
    top: 0;
}
.bg-orange{
    border-left: 5px solid #03079d;
    background:#ffb300 !important;
}
.bg-green{
    border-left: 5px solid blue;
    background-color: #116206 !important;
}
.bg-teal{
    border-left: 5px solid black;
}
.bg-blue{
    border-left: 5px solid #f90ae0;
    background-color: #3f00ff !important;
}
.bg-maroon{
    border-left: 5px solid black;
    background-color: #ff005d !important;
}
.bg-danger{
    border-left: 5px solid darkblue;
    background: #ff000b !important;
}
.bg-navy{
    border-left: 5px solid yellow;
}
.bg-olive{
    border-left: 5px solid black;
}
.bg-black{
    border-left: 5px solid red;
}
.bg-yellow{
    border-left: 5px solid black;
}
.pts span{
    width: 100%;
    display: block;
}
.pts small{
    position: absolute;
    top: 6px;
    right: 25px;
}
.skin-blue .main-header .navbar .sidebar-toggle:hover {
    background-color: rgba(0,0,0,0.1);
}
.dataTables_length{
    display:inline-block;
    width:100%;
}
.quicks{
    float:none;
    display:inline-block;
    width:100%;
    margin-bottom:0px;
}
.widget-content{
    float:none;
    display:inline-block;
    width:100%;
    background:#fff;
    margin-top:15px;
    padding: 30px 15px 55px;
    margin-bottom: 0px;
}
.table-bordered>thead>tr>th, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td {
    border: 1px solid #0367fc;
    padding: 1.2rem;
    font-size: 1.5rem;
}
.table-bordered{
    border:1px;
}
.table caption+thead tr:first-child th, .table caption+thead tr:first-child td, .table colgroup+thead tr:first-child th, .table colgroup+thead tr:first-child td, .table thead:first-child tr:first-child th, .table thead:first-child tr:first-child td {
    border-top: 1px solid #ef42f5;
    font-size: 1.5rem;
    color:#5142f5;
}
@media (min-width: 1200px)
{
.row-fluid .span5 {
    width: 34.17094%;
    margin-left: 5.564103%;
}
.col-md-3{
    width:20%;
}
}
	  </style>
<?php
$ones = array(
 "",
 " one",
 " two",
 " three",
 " four",
 " five",
 " six",
 " seven",
 " eight",
 " nine",
 " ten",
 " eleven",
 " twelve",
 " thirteen",
 " fourteen",
 " fifteen",
 " sixteen",
 " seventeen",
 " eighteen",
 " nineteen"
);
 
$tens = array(
 "",
 "",
 " twenty",
 " thirty",
 " forty",
 " fifty",
 " sixty",
 " seventy",
 " eighty",
 " ninety"
);
 
$triplets = array(
 "",
 " thousand",
 " million",
 " billion",
 " trillion",
 " quadrillion",
 " quintillion",
 " sextillion",
 " septillion",
 " octillion",
 " nonillion"
);
 
 // recursive fn, converts three digits per pass
function convertTri($num, $tri) {
  global $ones, $tens, $triplets;
 
  // chunk the number, ...rxyy
  $r = (int) ($num / 1000);
  $x = ($num / 100) % 10;
  $y = $num % 100;
 
  // init the output string
  $str = "";
 
  // do hundreds
  if ($x > 0)
   $str = $ones[$x] . " hundred";
 
  // do ones and tens
  if ($y < 20)
   $str .= $ones[$y];
  else
   $str .= $tens[(int) ($y / 10)] . $ones[$y % 10];
 
  // add triplet modifier only if there
  // is some output to be modified...
  if ($str != "")
   $str .= $triplets[$tri];
 
  // continue recursing?
  if ($r > 0)
   return convertTri($r, $tri+1).$str;
  else
   return $str;
 }
 
// returns the number as an anglicized string
function convertNum($num) {
 $num = (int) $num;    // make sure it's an integer
 
 if ($num < 0)
  return "negative".convertTri(-$num, 0);
 
 if ($num == 0)
  return "zero";
 
 return convertTri($num, 0);
}
 
 // Returns an integer in -10^9 .. 10^9
 // with log distribution
 function makeLogRand() {
  $sign = mt_rand(0,1)*2 - 1;
  $val = randThousand() * 1000000
   + randThousand() * 1000
   + randThousand();
  $scale = mt_rand(-9,0);
 
  return $sign * (int) ($val * pow(10.0, $scale));
 }
?>

<div id="content">
<!--breadcrumbs-->
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
  </div>
<!--End-breadcrumbs-->

<!--Action boxes-->
<div class="quicks">
  <div class="container-fluid">
    <div class="quick-actions_homepage">
      <div class="row">
        
        <?php /*?><div class="col-md-3"><a href="<?php echo WB_URL; ?>dashboard"> <i class="icon-dashboard"></i> My Dashboard </a> </div><?php */?>
        
        <?php if($_SESSION['authority'] != "0" && $_SESSION['authority'] != "6" && $_SESSION['authority'] != "2" && $_SESSION['authority'] != "10") { ?>
        <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>student?q=view"> <div class="pts bg-orange"><i class="icon-user text-white"></i><span> Manage Student</span></div></a>  </div>
        
        <?php if($_SESSION['authority'] != "5") { ?>
        
        <div class="col-md-3 col-sm-6"><a href="<?php echo WB_URL; ?>report_attendance_daily?q=view"> <div class="pts bg-teal"><i class="fa fa-id-card-o text-white"></i> <span>Daily Attendance Report</span></div></a>  </div>
        <?php } ?>
        
        <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>report_student?q=view"> <div class="pts bg-blue"><i class="icon-th-list"></i><span>Student Strength Report</span></div></a>  </div>
       
        <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>teacher?q=view"> <div class="pts bg-danger"><i class="icon-user text-white"></i><span>Teachers</span></div></a>  </div>
        
        <?php } ?>
        
        <?php if($_SESSION['authority'] == "1") { ?>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>report_feedue_summary?q=view"> <div class="pts bg-navy"><i class="icon-th"></i> <span>Fee Summary</span></div></a>  </div>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>report_feedue?q=view_due"> <div class="pts bg-olive"><i class="icon-th"></i><span>Fee Due Report</span></div></a>  </div>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>report_student_tc?q=view"> <div class="pts bg-black"><i class="icon-th"></i> <span>Student T C Report</span></div></a>  </div>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>feereceive?q=add_misc"> <div class="pts bg-blue"><i class="icon-th"></i> <span>Misc. Fee Receive</span></div></a>  </div>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>feereceive?q=add"> <div class="pts bg-green"><i class="fa fa-inr text-white"> </i><span>School Fee Receive</span></div></a></div>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>report_feereceive?q=view"> <div class="pts bg-maroon"><i class="fa fa-inr text-white"> </i><span>School Fee Received</span></div></a>  </div>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>hostel_feereceive?q=add"> <div class="pts bg-green"><i class="fa fa-inr text-white"> </i><span>Hostel Fee Receive</span></div></a></div>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>hostel_fee_report?q=received"><div class="pts bg-fuchsia"> <i class="icon-th-list"></i><span>Hostel Fee Received</span></div></a>  </div>
       
         <?php } ?>
        
        <?php if($_SESSION['authority'] == "2") { ?>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>hostel_student?q=add"> <div class="pts bg-navy"><i class="icon-th"></i> <span>Hostel Admission</span></div></a>  </div>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>hostel_student?q=view"> <div class="pts bg-olive"><i class="icon-th"></i><span>View Hostel Student</span></div></a>  </div>

         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>hostel_feereceive?q=add"> <div class="pts bg-yellow"><i class="fa fa-inr text-white"> </i><span>Hostel Receive</span></div></a></div>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>hostel_fee_report?q=received"><div class="pts bg-fuchsia"> <i class="icon-th-list"></i><span>Hostel Fee Received</span></div></a>  </div>
        <?php } ?>
        <?php if($_SESSION['authority'] == "10") { ?>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>report_student?q=view_statistic"> <div class="pts bg-yellow"><i class="icon-th"></i> <span>Religion & Cast Report</span></div></a>  </div>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>report_feedue?q=view_due"> <div class="pts bg-olive"><i class="icon-th"></i> <span>Fee Due Report</span></div></a>  </div>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>report_student_tc?q=viewonly"> <div class="pts bg-navy"><i class="icon-th"></i> <span>Student SLC Report</span></div></a> </div>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>report_student?q=view"> <div class="pts bg-olive"><i class="icon-th-list"></i><span>Student Strength Report</span></div></a> </div>
        <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>report_feereceive?q=viewonly"><div class="pts bg-fuchsia"> <i class="icon-th-list"></i><span> Fee Received Report</span></div></a>  </div>
        <div class="col-md-3 col-sm-6"><a href="<?php echo WB_URL; ?>teacher?q=viewonly"><div class="pts bg-purple"> <i class="icon-th-list"></i><span>Teachers</span></div></a>  </div>
         <div class="col-md-3 col-sm-6"><a href="<?php echo WB_URL; ?>application?q=aview"><div class="pts bg-blue"> <i class="icon-th"></i><span> Applications</span></div></a> </div>
         <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>hostel_fee_report?q=view"><div class="pts bg-fuchsia"> <i class="icon-th-list"></i><span> Fee Received - Hostel</span></div></a>  </div>
        
        <?php } ?>
        
        <?php if($_SESSION['authority'] == "0") { ?>
        <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>student?q=view"> <div class="pts bg-teal"><i class="icon-signal"></i><span> Manage Student</span></div></a>  </div>
        <div class="col-md-3 col-sm-6"><a href="<?php echo WB_URL; ?>application?q=aview"><div class="pts bg-blue"> <i class="icon-th"></i><span> Applications</span></div></a> </div>
        <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>application?q=scrutiny"><div class="pts bg-maroon"> <i class="icon-th"></i> <span>Form Scrutiny</span></div></a>  </div>
        <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>app_lottery?q=lottery"> <div class="pts bg-purple"><i class="icon-th"></i><span> Lottery</span></div></a>  </div>
        
        <?php /*?><div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>application?q=aview"> <div class="pts bg-fuchsia"><i class="icon-th"></i><span> Approved</span></div></a> </div>
        <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>application?q=aview"> <div class="pts bg-orange"><i class="icon-th"></i><span> Hold</span></a>  </div>
        <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>application?q=aview"><div class="pts bg-aqua"> <i class="icon-fullscreen"></i><span> Rejected</span></div></a>  </div><?php */?>
        <?php } ?>
        
         <?php if($_SESSION['authority'] == "5") { ?>
        <div class="col-md-3 col-sm-6"> <a href="<?php echo WB_URL; ?>feereceive?q=add"><div class="pts bg-yellow"> <i class="icon-fullscreen"></i><span> Fee Receive</span></div></a>  </div>
        <?php } ?>

      </ul>
    </div>
<!--End-Action boxes-->    

   
    
  </div>
    </div>
    </div>

  <?php if($_SESSION['authority'] == "1" || $_SESSION['authority'] == "2" || $_SESSION['authority'] == "10") { ?>
  <div class="container-fluid">
            <div class="widget-content" style="padding-bottom:30px;">
                
                
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <h2 class="dts" style="font-size: 20px;color: #0b155c;font-weight: 700;margin-bottom: 20px;">Daily School Fee Collection</h2>
                          <thead>
                	        <tr>
                	            <td><strong>Date</strong></td>
                	            <td><strong>Online </br> Fee Paid</strong></td>
                                <td><strong>Offline </br> Fee Paid</strong></td>
                                <td><strong>Total </br> Fee Paid</strong></td>
                            
                            </tr>
                            </thead>
                             <tbody>                
                            <?php
                            $date_string = '';
                            $offline_fee = '';
                            $online_fee = '';
                            
                            get_fin_year();
                            
                            $i=1;
                            $start_date = date('Y-m-d',strtotime( "-7 days" ));
                            $end_date = date('Y-m-d');
                            
                           while(strtotime($start_date) <= strtotime($end_date)) {
                        
                            $date = date('Y-m-d', strtotime($start_date));
                            
                            $online_paid_amt = 0;
                            $offline_paid_amt = 0;
                            
                            $getfeereceived_online = mysqli_query($conn, "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.rtype in ('R','M') AND fr.receipt_date between '$date' and '$date' and receipt_mode = 'ON'  ");
                            // $getfeereceived_online = mysqli_query($conn, "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.finyear = '$fin_year' and fr.receipt_date between '$date' and '$date' and receipt_mode = 'ON'  ");
                            // $getfeereceived_online = mysqli_query($conn, "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.finyear = '$fin_year' and receipt_mode = 'ON'  ");
                            $row_fron = mysqli_fetch_array($getfeereceived_online);
                            if($row_fron)
                            {
                                $online_paid_amt = $row_fron['paid_amt'];
                            }
                            
                            if($i>1)
                            {
                                $offline_fee .= ", ";
                                $online_fee .= ", ";
                                $date_string .= ", ";
                            }
                            $i++;
                            $online_fee .= "$online_paid_amt";
                            
                            $date_string .= "'".date('M d, Y', strtotime($date))."'";
                           
                           // echo "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.finyear = '$fin_year' and fr.receipt_date between '$date' and '$date' and receipt_mode = 'ON'";
                            $getfeereceived_offline = mysqli_query($conn, "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.rtype in ('R','M') AND fr.receipt_date between '$date' and '$date' and receipt_mode = 'OFF'   ");
                            //$getfeereceived_offline = mysqli_query($conn, "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.finyear = '$fin_year' and receipt_mode = 'OFF'   ");
                            $row_frof = mysqli_fetch_array($getfeereceived_offline);
                            if($row_frof)
                            {
                                $offline_paid_amt = $row_frof['paid_amt'];
                            }
                             $offline_fee .= "$offline_paid_amt";
                            
                            ?>
                             
                            <tr>
                            <td><strong><?php echo date('d M Y', strtotime($date)); ?></strong></td>
                            <td><?php echo $online_paid_amt; ?></td>
                            <td><?php echo $offline_paid_amt; ?></td>
                            <td><?php echo $offline_paid_amt +$online_paid_amt ; ?></td>
                            </tr>
                            
                            <?php
                             $i++;
                            $two .= "$cnt_planned, $cnt_unplanned";
                            $start_date = date ("Y-m-d", strtotime("+1 day", strtotime($start_date)));   
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <h2 class="dts" style="font-size: 20px;color: #0b155c;font-weight: 700;margin-bottom: 20px;">Daily Hostel Fee Collection</h2>
                          <thead>
                	        <tr>
                	            <td><strong>Date</strong></td>
                	            <td><strong>Online </br> Fee Paid</strong></td>
                                <td><strong>Offline </br> Fee Paid</strong></td>
                                <td><strong>Total </br> Fee Paid</strong></td>
                            
                            </tr>
                            </thead>
                             <tbody>                
                            <?php
                            $date_string_h = '';
                            $offline_fee_h = '';
                            $online_fee_h = '';
                            
                            get_fin_year();
                            
                            $i=1;
                            $start_date = date('Y-m-d',strtotime( "-7 days" ));
                            $end_date = date('Y-m-d');
                            
                           while(strtotime($start_date) <= strtotime($end_date)) {
                        
                            $date = date('Y-m-d', strtotime($start_date));
                            
                            $online_paid_amt_h = 0;
                            $offline_paid_amt_h = 0;
                            
                            $getfeereceived_online = mysqli_query($conn, "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.rtype ='H' AND fr.receipt_date between '$date' and '$date' and receipt_mode = 'ON'  ");
                            // $getfeereceived_online = mysqli_query($conn, "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.finyear = '$fin_year' and fr.receipt_date between '$date' and '$date' and receipt_mode = 'ON'  ");
                            // $getfeereceived_online = mysqli_query($conn, "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.finyear = '$fin_year' and receipt_mode = 'ON'  ");
                            $row_fron = mysqli_fetch_array($getfeereceived_online);
                            if($row_fron)
                            {
                                $online_paid_amt_h = $row_fron['paid_amt'];
                            }
                            
                            if($i>1)
                            {
                                $offline_fee_h .= ", ";
                                $online_fee_h .= ", ";
                                $date_string_h .= ", ";
                            }
                            $i++;
                            $online_fee_h .= "$online_paid_amt_h";
                            
                            $date_string_h .= "'".date('M d, Y', strtotime($date))."'";
                           
                           // echo "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.finyear = '$fin_year' and fr.receipt_date between '$date' and '$date' and receipt_mode = 'ON'";
                            $getfeereceived_offline = mysqli_query($conn, "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.rtype ='H' AND fr.receipt_date between '$date' and '$date' and receipt_mode = 'OFF'   ");
                            //$getfeereceived_offline = mysqli_query($conn, "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.finyear = '$fin_year' and receipt_mode = 'OFF'   ");
                            $row_frof = mysqli_fetch_array($getfeereceived_offline);
                            if($row_frof)
                            {
                                $offline_paid_amt_h = $row_frof['paid_amt'];
                            }
                             $offline_fee_h .= "$offline_paid_amt_h";
                            
                            ?>
                             
                            <tr>
                            <td><strong><?php echo date('d M Y', strtotime($date)); ?></strong></td>
                            <td><?php echo $online_paid_amt_h; ?></td>
                            <td><?php echo $offline_paid_amt_h; ?></td>
                            <td><?php echo $offline_paid_amt_h + $online_paid_amt_h ; ?></td>
                            </tr>
                            
                            <?php
                             $i++;
                            $two .= "$cnt_planned, $cnt_unplanned";
                            $start_date = date ("Y-m-d", strtotime("+1 day", strtotime($start_date)));   
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
         <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.1/chart.min.js"></script>

<div class="row-fluid">
<div class="widget-content">
<div class="col-md-12">
    <h2 class="dts" style="font-size: 20px;color: #0b155c;font-weight: 700;margin-bottom: 20px;">School Fee Collection</h2>
<div class="span7">
<canvas id="myChart" width="300" height="200"></canvas>



<script>
var ctx = document.getElementById('myChart');
var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [<?php echo $date_string; ?>],
        datasets: [{
            label: 'Online',
            data: [<?php echo $online_fee ; ?>],
            backgroundColor: [
                'rgba(54, 162, 235, 0.8)',
                'rgba(54, 162, 235, 0.8)',
                'rgba(54, 162, 235, 0.8)',
                'rgba(54, 162, 235, 0.8)',
                'rgba(54, 162, 235, 0.8)',
                'rgba(54, 162, 235, 0.8)'
            ],
            borderColor: [
                'rgba(54, 162, 235, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(54, 162, 235, 1)'
            ],
            borderWidth: 1
        },
        {
            label: 'Offline',
            data: [<?php echo $offline_fee ; ?>],
            backgroundColor: [
                'rgba(255, 99, 132, 0.8)',
                'rgba(255, 99, 132, 0.8)',
                'rgba(255, 99, 132, 0.8)',
                'rgba(255, 99, 132, 0.8)',
                'rgba(255, 99, 132, 0.8)',
                'rgba(255, 99, 132, 0.8)'
            ],
            borderColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(255, 99, 132, 1)',
                'rgba(255, 99, 132, 1)',
                'rgba(255, 99, 132, 1)',
                'rgba(255, 99, 132, 1)',
                'rgba(255, 99, 132, 1)'
            ],
            borderWidth: 1
        }
                  ]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

</div>
<div class="span5">
<canvas id="piechart" width="200" height="100"></canvas>

<script>
<?php
    $offline_paid_amt_total=0;
    $getfeereceived_offline_total = mysqli_query($conn, "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.finyear = '$fin_year' and receipt_mode = 'OFF' and (fr.rtype ='R' or fr.rtype ='M') ");
    $row_frof = mysqli_fetch_array($getfeereceived_offline_total);
    if($row_frof)
    {
        $offline_paid_amt_total = $row_frof['paid_amt'];
    }
     $offline_fee_total .= "$offline_paid_amt_total";
    
?>

<?php
    $online_paid_amt_total=0;
    $getfeereceived_online_total = mysqli_query($conn, "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.finyear = '$fin_year' and receipt_mode = 'ON' and (fr.rtype ='R' or fr.rtype ='M') ");
    $row_frof = mysqli_fetch_array($getfeereceived_online_total);
    if($row_frof)
    {
        $online_paid_amt_total = $row_frof['paid_amt'];
    }
     $online_fee_total .= "$online_paid_amt_total";
     
     //$total_fee_received = $online_fee_total + $offline_fee_total;
     
    //echo "Total Fee Received: ₹ " .$total_fee_received;
?>



var data = {
    labels: [
        "Offline",
        "Online"
    ],
    datasets: [
        {
            data: [<?php echo $offline_fee_total; ?>, <?php echo $online_fee_total; ?>],
            backgroundColor: [
                "#e70e0e",
                "#0f14de"
            ],
            hoverBorderColor: [
                                "#eee","#eee"														
            ]
        }]
};
var piectx = document.getElementById("piechart").getContext("2d");
var pieChart = new Chart(piectx,{
    type: 'pie',
    data: data,
    options: { 
      showAllTooltips: true,
      animation: {
      animateRotate: true,
           animateScale: true
        }, 
           elements: {
            arc: {
                borderColor: "#fff"
            }
         },
            title: {
            display: true,
            text: 'Custom Chart Title',
            fontSize: 18,
            padding: 20,
           fontColor: "#999",
           fontStyle: 'Normal',
           fontFamily: "Montserrat",
           fullWidth: true
        },
        legend: {
            display: true,
            position: "bottom",
            labels: {
                boxWidth: 30,
                fontColor: "#999",
                fontFamily: "Montserrat",
                fullWidth: true
              } 
        },
       tooltips: {
       enabled: false,
       bodyFontColor: "#efefef",
       fontStyle: 'Normal',
       bodyFontFamily: "Montserrat",
       cornerRadius: 2,
       backgroundColor: "#333",
       xPadding: 7,
       yPadding: 7,
       caretSize: 5,
       bodySpacing: 10
       }
					
    }
});


// var ctxx = document.getElementById("columnchart").getContext("2d");
// var myBar = new Chart(ctxx).Bar(chartData, {
//     showTooltips: false,
//     onAnimationComplete: function () {

//         var ctx = this.chart.ctx;
//         ctx.font = this.scale.font;
//         ctx.fillStyle = this.scale.textColor
//         ctx.textAlign = "center";
//         ctx.textBaseline = "bottom";

//         this.datasets.forEach(function (dataset) {
//             dataset.bars.forEach(function (bar) {
//                 ctx.fillText(bar.value, bar.x, bar.y - 5);
//             });
//         })
//     }
// });
</script>
</br><b>
<?php

//echo $online_fee_total;
//echo $offline_fee_total;
$total_fee_received = $online_paid_amt_total + $offline_paid_amt_total;
echo "Total School Fee Received: ₹ " .$total_fee_received;
echo " ( ";
echo convertNum($total_fee_received);  
echo " only) ";

?>
</b>
</br>
</div>
</div>
</div>
</div>

<!--------- Hostel Fee Collection Graph -->

<div class="row-fluid">
<div class="widget-content">
<div class="col-md-12">
    <h2 class="dts" style="font-size: 20px;color: #0b155c;font-weight: 700;margin-bottom: 20px;">Hostel Fee Collection</h2>
<div class="span7">
<canvas id="myChartH" width="300" height="200"></canvas>



<script>
var ctx = document.getElementById('myChartH');
var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [<?php echo $date_string_h; ?>],
        datasets: [{
            label: 'Online',
            data: [<?php echo $online_fee_h ; ?>],
            backgroundColor: [
                'rgba(54, 162, 235, 0.8)',
                'rgba(54, 162, 235, 0.8)',
                'rgba(54, 162, 235, 0.8)',
                'rgba(54, 162, 235, 0.8)',
                'rgba(54, 162, 235, 0.8)',
                'rgba(54, 162, 235, 0.8)'
            ],
            borderColor: [
                'rgba(54, 162, 235, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(54, 162, 235, 1)'
            ],
            borderWidth: 1
        },
        {
            label: 'Offline',
            data: [<?php echo $offline_fee_h ; ?>],
            backgroundColor: [
                'rgba(255, 99, 132, 0.8)',
                'rgba(255, 99, 132, 0.8)',
                'rgba(255, 99, 132, 0.8)',
                'rgba(255, 99, 132, 0.8)',
                'rgba(255, 99, 132, 0.8)',
                'rgba(255, 99, 132, 0.8)'
            ],
            borderColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(255, 99, 132, 1)',
                'rgba(255, 99, 132, 1)',
                'rgba(255, 99, 132, 1)',
                'rgba(255, 99, 132, 1)',
                'rgba(255, 99, 132, 1)'
            ],
            borderWidth: 1
        }
                  ]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

</div>
<div class="span5">
<canvas id="piechartH" width="200" height="100"></canvas>

<script>
<?php
    $offline_paid_amt_total_h=0;
    $getfeereceived_offline_total = mysqli_query($conn, "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.finyear = '$fin_year' and receipt_mode = 'OFF' and fr.rtype = 'H'  ");
    $row_frof = mysqli_fetch_array($getfeereceived_offline_total);
    if($row_frof)
    {
        $offline_paid_amt_total_h = $row_frof['paid_amt'];
    }
     $offline_fee_total_h .= "$offline_paid_amt_total_h";
    
?>

<?php
    $online_paid_amt_total_h=0;
    $getfeereceived_online_total = mysqli_query($conn, "select Ifnull(sum(fr.received_amount), 0) as paid_amt  from  feereceive fr where fr.finyear = '$fin_year' and receipt_mode = 'ON'  and fr.rtype = 'H' ");
    $row_frof = mysqli_fetch_array($getfeereceived_online_total);
    if($row_frof)
    {
        $online_paid_amt_total_h = $row_frof['paid_amt'];
    }
     $online_fee_total_h .= "$online_paid_amt_total_h";
?>



var data = {
    labels: [
        "Offline",
        "Online"
    ],
    datasets: [
        {
            data: [<?php echo $offline_fee_total_h; ?>, <?php echo $online_fee_total_h; ?>],
            backgroundColor: [
                "#e70e0e",
                "#0f14de"
            ],
            hoverBorderColor: [
                                "#eee","#eee"														
            ]
        }]
};
var piectx = document.getElementById("piechartH").getContext("2d");
var pieChart = new Chart(piectx,{
    type: 'pie',
    data: data,
    options: { 
      showAllTooltips: true,
      animation: {
      animateRotate: true,
           animateScale: true
        }, 
           elements: {
            arc: {
                borderColor: "#fff"
            }
         },
            title: {
            display: true,
            text: 'Custom Chart Title',
            fontSize: 18,
            padding: 20,
           fontColor: "#999",
           fontStyle: 'Normal',
           fontFamily: "Montserrat",
           fullWidth: true
        },
        legend: {
            display: true,
            position: "bottom",
            labels: {
                boxWidth: 30,
                fontColor: "#999",
                fontFamily: "Montserrat",
                fullWidth: true
              } 
        },
       tooltips: {
       enabled: false,
       bodyFontColor: "#efefef",
       fontStyle: 'Normal',
       bodyFontFamily: "Montserrat",
       cornerRadius: 2,
       backgroundColor: "#333",
       xPadding: 7,
       yPadding: 7,
       caretSize: 5,
       bodySpacing: 10
       }
					
    }
});

</script>
</br><b>
<?php
$total_fee_received = $online_paid_amt_total_h + $offline_paid_amt_total_h;
echo "Total Hostel Fee Received: ₹ " .$total_fee_received;
echo " ( ";
echo convertNum($total_fee_received);  
echo " only) ";

?>
</b>
</br>
</div>
</div>
</div>
</div>


<div class="widget-content">
    <div class="col-md-12">
        <table class="table table-bordered" style="overflow-y:scroll">
          <thead>
              <tr>
               <h2> School Strength </h2>
            </tr>
            <tr>  
                 
              <th>Students</th>
              <th>Boys</th>
              <th>Girls</th>
              
              <th>New Admission</th>
              <th>T.C.</th>
              <th>HOLD</th>
             
            </tr>
          </thead>
          <tbody>
          <?php
		     $cnt = 1;
		    $count_total_student_boy = 0;
			$count_total_student_girl = 0;
			$count_total_student = 0;
			$count_total_student_tc = 0;
			
			$count_total_student_new_adm = 0;
			$count_total_student_hold = 0;
			 get_fin_year();
			 $s_finyear = $fin_year;
			 
		
		     
			 get_student_count_report($s_finyear, "", "");
			 
			 while($row = mysqli_fetch_array($getstudentcountreport)) {
	
			  $count_total_student_boy += $row['student_count_boy'];
			  $count_total_student_girl += $row['student_count_girl'];
			  $count_total_student += $row['student_count'];
			  
			  $count_total_student_tc += $row['tc_student_count'];
			  $count_total_student_new_adm += $row['new_adm_student_count'];
			  $count_total_student_hold += $row['hold_student_count'];
			 
		     $cnt++;
			 }
		  ?> 
          
            <tr class="gradeX">
              
              
              <td><center><?php echo $count_total_student; ?></td>
              <td><center><?php echo $count_total_student_boy; ?></td>
              <td><center><?php echo $count_total_student_girl; ?></td>
              <td><center><?php echo $count_total_student_new_adm; ?></td>
              <td><center><?php echo $count_total_student_tc; ?></td>
              <td><center><?php echo $count_total_student_hold; ?></td>
             
            </tr>
            
          </tbody>
        </table>
    </div>
</div>


<div class="widget-content">
    <div class="col-md-12">
        <!--<table class="table table-bordered data-table">-->
        <table class="table table-bordered">
          <thead>
            <tr>
             <h2>   Hostel Strength  </h2>
            </tr>  
            <tr>  
               
              <th>Students</th>
              <th>Boys</th>
              <th>Girls</th>
              
              <!--<th>New Admission</th>-->
              <!--<th>T.C.</th>-->
              <!--<th>HOLD</th>-->
             
            </tr>
          </thead>
          <tbody>
          <?php
		     $cnt = 1;
		    $count_total_student_boy = 0;
			$count_total_student_girl = 0;
			$count_total_student = 0;
			$count_total_student_tc = 0;
			
			$count_total_student_new_adm = 0;
			$count_total_student_hold = 0;
			 get_fin_year();
			 $s_finyear = $fin_year;
			 
		
		     
			 get_hostel_student_count_report($s_finyear, "", "");
			 
			 while($row = mysqli_fetch_array($gethostelstudentcountreport)) {
	
			  $count_total_student_boy += $row['student_count_boy'];
			  $count_total_student_girl += $row['student_count_girl'];
			  $count_total_student += $row['student_count'];
			  
			 
		     $cnt++;
			 }
		  ?> 
          
            <tr class="gradeX">
              
              
              <td><center><?php echo $count_total_student; ?></td>
              <td><center><?php echo $count_total_student_boy; ?></td>
              <td><center><?php echo $count_total_student_girl; ?></td>
              
             
            </tr>
            
          </tbody>
        </table>
    </div>
</div>

</div>
</div>
</div>
  <?php } ?>
  <?php if($_SESSION['authority'] == "5") { ?>
  <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Due Fees Details</h5>
                                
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
							         $search = ''; $std_id = ''; $section_id = '';
							         $from_date = date('d-m-Y');
									 $to_date = date('d-m-Y');
									 $itemduedate = 'All';
									if(isset($_GET['search']))
									{
										$search = 'search';
										if(isset($_GET['itemduedate']))
										{
											$itemduedate = $_GET['itemduedate'];
										}
										if(isset($_GET['from_date']))
										{
											$from_date = $_GET['from_date'];
										}
										if(isset($_GET['to_date']))
										{
											$to_date = $_GET['to_date'];
										}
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
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'dashboard' ?>">
                                            <input type="hidden" name="q" value="view" />
                                                 <div class="frm-lefts">  
                                               <span> Fee Item : </span>
                                                <select name="itemduedate" id="itemduedate" required style="width:200px;">
                                                   <option value="All" <?php if($itemduedate == 'All') { echo 'selected="selected"'; } ?>>--- All ---</option>
													<?php
                                                      get_fee_item_due_date($fin_year);
                                                      while($row_f = mysqli_fetch_array($getfeeitemduedate)) {
                                                    ?>
                                                     <option value="<?php echo $row_f['due_date'] ?>" <?php if($row_f['due_date'] == $itemduedate) { echo 'selected="selected"'; } ?> ><?php echo $row_f['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                            </div>
                                                
                                              <div class="frm-lefts">
                                            
                                               <span> From Date : </span>
                                                   <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span9" name="from_date" required>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <span> To Date : </span>
                                                   <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span9" name="to_date" required>
                                               </div>
                                              
                                              <div class="frm-lefts">  
                                               <span> Class : </span>
                                                <select name="std" id="std" required style="width:200px;">
                                                   <option value="None">--- Select One ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($row_std['id'] == $std_id) { echo 'selected="selected"'; } ?> ><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                            </div>
                                              
                                            <div class="frm-lefts">    
                                               <span> Section : </span>
                                                <span id="div_section">
                                                <select name="section" style="width:200px;">
                                                  <option value="None">--- Select One ---</option>
                                                  <?php
												  if(!empty($std_id)) { 
                                                      get_std_section($std_id);
                                                      while($row_sec = mysqli_fetch_array($getstdsection)) {
                                                    ?>
                                                     <option value="<?php echo $row_sec['id'] ?>" <?php if($row_sec['id'] == $section_id) { echo 'selected="selected"'; } ?> ><?php echo $row_sec['name'] ?></option>
                                                     <?php } } ?>
                                                </select>
                                                </span>
                                            </div>
                                             <div class="frm-lefts"> 
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                <!--<button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>-->
                                            </div>    
                                          </form>      
                                            <br/>   
                                               
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              
                              <div class="widget-content">
                                  <div class="col-md-12">
                                 <table class="table table-bordered data-table" id="example1">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                     <th>Class</th>
                                      <th>Section</th>
                                      <th>Adm. No.</th>
                                      <th>Student Name</th>
                                      <th>Mobile No.</th>
                                      <th>Plan Amount</th>
                                      <th>Paid Amount</th>
                                      <th>Due Amount</th>
                                      <th>Due Month</th>
                                      <!--<th>View Details</th>-->
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $total_due_amt= 0;
								     $cnt = 1;
									if(isset($_GET['search']))
									{ 
								     //get_due_fees($fin_year, $std_id, $section_id);
									 
									  get_accumulate_due_fees($fin_year, $std_id, $section_id, $from_date, $to_date, $itemduedate);
									 while($row = mysqli_fetch_array($getaccumduefees)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <?php 
										  $today_date = strtotime(date('Y-m-d'));
										  ?>
                                          
                                          <td><?php echo $row['std_name']; ?></td>
                                          <td><?php echo $row['section_name']; ?></td>
                                          <td><?php echo $row['admission_no']; ?></td>
                                          <td><?php echo $row['student_name']; ?></td>
                                          <td><?php echo $row['s_mobile_no']; ?></td>
                                          <td><?php echo $row['plan_amt']; ?></td>
                                          <td><?php echo $row['paid_amt']; ?></td>
                                          <td><?php echo $row['balance_amt'];
										  $total_plan_amt += $row['plan_amt'];
										  $total_paid_amt += $row['paid_amt'];
										  $total_due_amt += $row['balance_amt'];
										   ?></td>
										   <td><?php 
										   if(!empty($row['due_month']))
										   {
										      $due_m_arr = explode(',', $row['due_month']);
										      $count_due_m_arr = count($due_m_arr);
										      $count_due_m_arr_1 = $count_due_m_arr-1;
										      if($count_due_m_arr > 1) {
										        echo $due_m_arr[0].'-'.$due_m_arr[$count_due_m_arr_1];
										      }else {
										        echo $due_m_arr[0];
										      }
										   }
										   
										   ?></td>
                                          
                                          <?php /*?><td width="100px;"><a href="javascript:void(0)" id="<?php echo $row['month_code']; ?>|<?php echo $row['admission_no']; ?>" class="btn btn-primary btn-mini openpopup">View Details</a></td><?php */?>
                                      
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									}//if 
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                </div>
                              </div>
                            </div>
                      </div>
                    </div>
    
   <?php } ?>                      
  
</div>

<!--...............HTML CALENDAR..............-->


<?php 
get_index_footer();
?>