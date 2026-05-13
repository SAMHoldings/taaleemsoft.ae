<?php
isLoggedIn();
 //base_header($site_title,$ACTION[0]);
 include_once WB_USER_INC_BASE.'users.func.php';

		$finyear = $_GET['finyear'];
		$from_date = $_GET['from_date'];
		$to_date = $_GET['to_date'];
		$admission_no = $_GET['admission_no'];
		$r_mode = $_GET['r_mode'];
	
	schoolGenSett();

    get_fin_year_details($finyear);
	
require(WB_BASE.'fpdf/FPDF_Protection.php');

// getHeathCardReport($Conn,$_REQUEST['edit']);
$pdf = new FPDF_Protection('p','mm','A4');

$pdf->AddPage();



// // $pdf->SetFont('Arial','',16);
// // $pdf->Cell(0,10, $pdf->Image(''.WB_BASE.'images/logo.png',10,10, 33.78), 0, 1, 'L', false );

// $pdf->SetFont('Arial','',20);
// $pdf->SetFont('','');
// $pdf->Cell(0,10,$School_Name,0,1,'C');

// $pdf->SetFont('Arial','',16);
// $pdf->SetFont('','');
// $pdf->Cell(0,10,$School_Short_Address,0,1,'C');

// // $pdf->SetFont('Arial','',14);
// // $pdf->SetFont('','');
// // $pdf->Cell(0,10,'Academic Year : '.$n_fin_from_to,0,1,'C');

// // $pdf->SetFont('Arial','',14);
// // $pdf->SetFont('','');
// // $pdf->Cell(0,10,' ',0,1,'C');

// $pdf->SetFont('Arial','',14);
// $pdf->SetFont('','');
// $pdf->Cell(0,10,'Fee Received Report',0,1,'C');


$pdf->SetFont('Arial','',16);
$pdf->Cell(0,10, $pdf->Image(''.WB_BASE.'images/logo_print.png',10,10, 33.78), 0, 1, 'L', false );

$pdf->SetFont('Arial','',20);
$pdf->SetFont('','');
$pdf->Cell(0,10,$School_Name,0,1,'C');

$pdf->SetFont('Arial','',16);
$pdf->SetFont('','');
$pdf->Cell(0,10,$School_Short_Address,0,1,'C');

$pdf->SetFont('Arial','',14);
$pdf->SetFont('','');
$pdf->Cell(0,10,' ',0,1,'C');


$conc = 'Combine Collection Report ( '.$from_date.' to '.$to_date.' )';

$pdf->SetFont('Arial','',14);
$pdf->SetFont('','U');
$pdf->Cell(0,10,$conc,0,1,'C');

get_hostel_receipt_no_from_and_to($finyear, $from_date, $to_date);
$conc = 'Receipt Number ( '.$hostel_receipt_date_first_slno.' to '.$hostel_receipt_date_last_slno.' )';

$pdf->SetFont('Arial','',14);
$pdf->SetFont('','U');
$pdf->Cell(0,10,$conc,0,1,'C');

search_hostel_fee_received_details($finyear, $from_date, $to_date, $admission_no, 'OFF', 'CASH');
// echo $searchhostelfeereceived_details1;
// exit();

$pdf->SetFont('Arial','',12); 
$pdf->SetFont('','');
$pdf->SetTextColor(0,0,255);
$pdf->Cell(0,10,'Daily Collection Report',0,1,'C');



						$pdf->SetFont('Arial','',11);
						$pdf->SetFont('','');
					    $pdf->SetTextColor(0,0,0);
						$pdf->Cell(12,10,'S.No.',1,0,'L');
						$pdf->Cell(16,10,'Adm No.',1,0,'L');
						$pdf->Cell(60,10,"Student's Name",1,0,'L');
						$pdf->Cell(15,10,'Class',1,0,'L');
						
						$pdf->Cell(23,10,'Receipt No.',1,0,'L');
						$pdf->Cell(20,10,'P. Mode',1,0,'L');
						$pdf->Cell(25,10,'Date',1,0,'L');
					
						$pdf->Cell(25,10,'Amount',1,1,'L');
					
					$num_rows = mysqli_num_rows($searchhostelfeereceived_details);
					if($num_rows > 0) {
                     $cnt = 1;
                     $total_amt= 0;
                     while($row = mysqli_fetch_array($searchhostelfeereceived_details)) {
                        
                        $class = $row['std_name'].' - '.$row['section_name'];
                        
						$pdf->SetFont('Arial','',10);
						$pdf->SetFont('','');
						$pdf->Cell(12,8,$cnt,1,0,'L');
						$pdf->Cell(16,8,$row['admission_no'],1,0,'L');
						$pdf->Cell(60,8,$row['student_name'],1,0,'L');
						$pdf->Cell(15,8,$class,1,0,'L');
						
						$pdf->Cell(23,8,$row['receipt_no'],1,0,'L');
						$pdf->Cell(20,8,$row['payment_mode'],1,0,'L');
						$pdf->Cell(25,8,date('d M Y', strtotime($row['receipt_date'])),1,0,'L');
					
						$pdf->Cell(25,8,$row['received_amount'],1,1,'L');
					
                        $total_amt += $row['received_amount'];
						$cnt++;
					 }
					 
					 $pdf->SetFont('Arial','',11);
					 $pdf->SetFont('','');
					 $pdf->Cell(171,10,'Total Amount: ',1,0,'R');
					 $pdf->Cell(25,10,$total_amt,1,1,'L');
					}
					else
					{
					    $pdf->SetFont('Arial','',11);
    					 $pdf->SetFont('','');
    					 $pdf->Cell(196,10,'No Data Found',1,1,'C');
    					 
					}
					 


search_hostel_fee_received_details($finyear, $from_date, $to_date, $admission_no, 'OFF', 'POS,BANK,CHEQUE,ONLINE');

$pdf->SetFont('Arial','',12);
$pdf->SetFont('','');
$pdf->SetTextColor(0,0,255);
$pdf->Cell(0,10,'POS/CHEQUE/NEFT',0,1,'C');

						$pdf->SetFont('Arial','',11);
						$pdf->SetFont('','');
						$pdf->SetTextColor(0,0,0);
						$pdf->Cell(12,10,'S.No.',1,0,'L');
						$pdf->Cell(16,10,'Adm No.',1,0,'L');
						$pdf->Cell(60,10,"Student's Name",1,0,'L');
						$pdf->Cell(15,10,'Class',1,0,'L');
						
						$pdf->Cell(23,10,'Receipt No.',1,0,'L');
						$pdf->Cell(20,10,'P. Mode',1,0,'L');
						$pdf->Cell(25,10,'Date',1,0,'L');
					
						$pdf->Cell(25,10,'Amount',1,1,'L');
					
					$num_rows = mysqli_num_rows($searchhostelfeereceived_details);
					if($num_rows > 0) {
                     $cnt = 1;
                     $total_amt=0;
                     while($row = mysqli_fetch_array($searchhostelfeereceived_details)) {
                        
                        $class = $row['std_name'].' - '.$row['section_name'];
                        
						$pdf->SetFont('Arial','',10);
						$pdf->SetFont('','');
						$pdf->Cell(12,8,$cnt,1,0,'L');
						$pdf->Cell(16,8,$row['admission_no'],1,0,'L');
						$pdf->Cell(60,8,$row['student_name'],1,0,'L');
						$pdf->Cell(15,8,$class,1,0,'L');
						
						$pdf->Cell(23,8,$row['receipt_no'],1,0,'L');
						$pdf->Cell(20,8,$row['payment_mode'],1,0,'L');
						$pdf->Cell(25,8,date('d M Y', strtotime($row['receipt_date'])),1,0,'L');
					
						$pdf->Cell(25,8,$row['received_amount'],1,1,'L');
					
                        $total_amt += $row['received_amount'];
						$cnt++;
					 }
					 
					 $pdf->SetFont('Arial','',11);
					 $pdf->SetFont('','');
					 $pdf->Cell(171,10,'Total Amount: ',1,0,'R');
					 $pdf->Cell(25,10,$total_amt,1,1,'L');
					}
					else
					{
					    $pdf->SetFont('Arial','',11);
    					 $pdf->SetFont('','');
    					 $pdf->Cell(196,10,'No Data Found',1,1,'C');
    					 
					}
					
search_hostel_fee_received_details($finyear, $from_date, $to_date, $admission_no, 'ON', 'ALL');

$pdf->SetFont('Arial','',12);
$pdf->SetFont('','');
$pdf->SetTextColor(0,0,255);
$pdf->Cell(0,10,'Online Payment Gateway',0,1,'C');

						$pdf->SetFont('Arial','',11);
						$pdf->SetFont('','');
						$pdf->SetTextColor(0,0,0);
						$pdf->Cell(12,10,'S.No.',1,0,'L');
						$pdf->Cell(16,10,'Adm No.',1,0,'L');
						$pdf->Cell(60,10,"Student's Name",1,0,'L');
						$pdf->Cell(15,10,'Class',1,0,'L');
						
						$pdf->Cell(23,10,'Receipt No.',1,0,'L');
						$pdf->Cell(20,10,'P. Mode',1,0,'L');
						$pdf->Cell(25,10,'Date',1,0,'L');
					
						$pdf->Cell(25,10,'Amount',1,1,'L');
					
					$num_rows = mysqli_num_rows($searchhostelfeereceived_details);
					if($num_rows > 0) {
                     $cnt = 1;
                     $total_amt = 0;
                     while($row = mysqli_fetch_array($searchhostelfeereceived_details)) {
                        
                        $class = $row['std_name'].' - '.$row['section_name'];
                        
						$pdf->SetFont('Arial','',10);
						$pdf->SetFont('','');
						$pdf->Cell(12,8,$cnt,1,0,'L');
						$pdf->Cell(16,8,$row['admission_no'],1,0,'L');
						$pdf->Cell(60,8,$row['student_name'],1,0,'L');
						$pdf->Cell(15,8,$class,1,0,'L');
						
						$pdf->Cell(23,8,$row['receipt_no'],1,0,'L');
						$pdf->Cell(20,8,$row['payment_mode'],1,0,'L');
						$pdf->Cell(25,8,date('d M Y', strtotime($row['receipt_date'])),1,0,'L');
					
						$pdf->Cell(25,8,$row['received_amount'],1,1,'L');
					
                        $total_amt += $row['received_amount'];
						$cnt++;
					 }
					 
					 $pdf->SetFont('Arial','',11);
					 $pdf->SetFont('','');
					 $pdf->Cell(171,10,'Total Amount: ',1,0,'R');
					 $pdf->Cell(25,10,$total_amt,1,1,'L');
					}
					else
					{
					    $pdf->SetFont('Arial','',11);
    					 $pdf->SetFont('','');
    					 $pdf->Cell(196,10,'No Data Found',1,1,'C');
    					 
					}
					


search_hostel_fee_received_details($finyear, $from_date, $to_date, $admission_no, 'OFF', 'ADJ');

$pdf->SetFont('Arial','',12);
$pdf->SetFont('','');
$pdf->SetTextColor(0,0,255);
$pdf->Cell(0,10,'ADJUSTMENT',0,1,'C');

						$pdf->SetFont('Arial','',11);
						$pdf->SetFont('','');
						$pdf->SetTextColor(0,0,0);
						$pdf->Cell(12,10,'S.No.',1,0,'L');
						$pdf->Cell(16,10,'Adm No.',1,0,'L');
						$pdf->Cell(60,10,"Student's Name",1,0,'L');
						$pdf->Cell(15,10,'Class',1,0,'L');
						
						$pdf->Cell(23,10,'Receipt No.',1,0,'L');
						$pdf->Cell(20,10,'P. Mode',1,0,'L');
						$pdf->Cell(25,10,'Date',1,0,'L');
					
						$pdf->Cell(25,10,'Amount',1,1,'L');
					
					$num_rows = mysqli_num_rows($searchhostelfeereceived_details);
					if($num_rows > 0) {
                     $cnt = 1;
                     $total_amt=0;
                     while($row = mysqli_fetch_array($searchhostelfeereceived_details)) {
                        
                        $class = $row['std_name'].' - '.$row['section_name'];
                        
						$pdf->SetFont('Arial','',10);
						$pdf->SetFont('','');
						$pdf->Cell(12,8,$cnt,1,0,'L');
						$pdf->Cell(16,8,$row['admission_no'],1,0,'L');
						$pdf->Cell(60,8,$row['student_name'],1,0,'L');
						$pdf->Cell(15,8,$class,1,0,'L');
						
						$pdf->Cell(23,8,$row['receipt_no'],1,0,'L');
						$pdf->Cell(20,8,$row['payment_mode'],1,0,'L');
						$pdf->Cell(25,8,date('d M Y', strtotime($row['receipt_date'])),1,0,'L');
					
						$pdf->Cell(25,8,$row['received_amount'],1,1,'L');
					
                        $total_amt += $row['received_amount'];
						$cnt++;
					 }
					 
					 $pdf->SetFont('Arial','',11);
					 $pdf->SetFont('','');
					 $pdf->Cell(171,10,'Total Amount: ',1,0,'R');
					 $pdf->Cell(25,10,$total_amt,1,1,'L');
					}
					else
					{
					    $pdf->SetFont('Arial','',11);
    					 $pdf->SetFont('','');
    					 $pdf->Cell(196,10,'No Data Found',1,1,'C');
    					 
					}
					
///-----category wise collection report
get_hostel_fee_received_item_wise_mode($finyear, $from_date, $to_date, 'OFF', 'CASH');

$pdf->SetFont('Arial','',12);
$pdf->SetFont('','');
$pdf->SetTextColor(0,0,255);
$pdf->Cell(0,10,'Particular Collection Report',0,1,'C');

						$pdf->SetFont('Arial','',11);
						$pdf->SetFont('','');
						$pdf->SetTextColor(0,0,0);
						$pdf->Cell(12,10,'S.No.',1,0,'L');
						$pdf->Cell(134,10,'Category',1,0,'L');
						$pdf->Cell(50,10,'Amount',1,1,'L');
					
					$num_rows = mysqli_num_rows($gethostelfeereceived_itemwise);
					if($num_rows > 0) {
                     $cnt = 1;
                     $total_amt = 0;
                     while($row = mysqli_fetch_array($gethostelfeereceived_itemwise)) {
                        
						$pdf->SetFont('Arial','',10);
						$pdf->SetFont('','');
						$pdf->Cell(12,8,$cnt,1,0,'L');
						$pdf->Cell(134,8,$row['feeitem_name'],1,0,'L');
						
						$pdf->Cell(50,8,$row['paid_amt'],1,1,'L');
					
                        $total_amt += $row['paid_amt'];
						$cnt++;
					 }
					 
								    
					while($row_fi = mysqli_fetch_array($gethostelfeereceived_itemwise_prev_year)) {
					    
					    	$pdf->SetFont('Arial','',10);
    						$pdf->SetFont('','');
    						$pdf->Cell(12,8,$cnt,1,0,'L');
    						$pdf->Cell(134,8,$row_fi['feeitem_name'].' - Receivable',1,0,'L');
    						
    						$pdf->Cell(50,8,$row_fi['paid_amt'],1,1,'L');
    					
                            $total_amt += $row_fi['paid_amt'];
    						$cnt++;
					 }
					 
					 $pdf->SetFont('Arial','',11);
					 $pdf->SetFont('','');
					 $pdf->Cell(146,10,'Total Amount: ',1,0,'R');
					 $pdf->Cell(50,10,$total_amt,1,1,'L');
					}
					else
					{
					    $pdf->SetFont('Arial','',11);
    					 $pdf->SetFont('','');
    					 $pdf->Cell(196,10,'No Data Found',1,1,'C');
    					 
					}
		
//-----cheque/neft
get_hostel_fee_received_item_wise_mode($finyear, $from_date, $to_date, 'OFF', 'POS,BANK,CHEQUE,ONLINE');

$pdf->SetFont('Arial','',12);
$pdf->SetFont('','');
$pdf->SetTextColor(0,0,255);
$pdf->Cell(0,10,'POS/CHEQUE/NEFT',0,1,'C');

						$pdf->SetFont('Arial','',11);
						$pdf->SetFont('','');
						$pdf->SetTextColor(0,0,0);
						$pdf->Cell(12,10,'S.No.',1,0,'L');
						$pdf->Cell(134,10,'Category',1,0,'L');
						$pdf->Cell(50,10,'Amount',1,1,'L');
					
					$num_rows = mysqli_num_rows($gethostelfeereceived_itemwise);
					if($num_rows > 0) {
                     $cnt = 1;
                     $total_amt = 0;
                     while($row = mysqli_fetch_array($gethostelfeereceived_itemwise)) {
                        
						$pdf->SetFont('Arial','',10);
						$pdf->SetFont('','');
						$pdf->Cell(12,8,$cnt,1,0,'L');
						$pdf->Cell(134,8,$row['feeitem_name'],1,0,'L');
						
						$pdf->Cell(50,8,$row['paid_amt'],1,1,'L');
					
                        $total_amt += $row['paid_amt'];
						$cnt++;
					 }
					 
					 while($row_fi = mysqli_fetch_array($gethostelfeereceived_itemwise_prev_year)) {
					    
					    	$pdf->SetFont('Arial','',10);
    						$pdf->SetFont('','');
    						$pdf->Cell(12,8,$cnt,1,0,'L');
    						$pdf->Cell(134,8,$row_fi['feeitem_name'].' - Receivable',1,0,'L');
    						
    						$pdf->Cell(50,8,$row_fi['paid_amt'],1,1,'L');
    					
                            $total_amt += $row_fi['paid_amt'];
    						$cnt++;
					 }
					 
					 $pdf->SetFont('Arial','',11);
					 $pdf->SetFont('','');
					 $pdf->Cell(146,10,'Total Amount: ',1,0,'R');
					 $pdf->Cell(50,10,$total_amt,1,1,'L');
					}
					else
					{
					    $pdf->SetFont('Arial','',11);
    					 $pdf->SetFont('','');
    					 $pdf->Cell(196,10,'No Data Found',1,1,'C');
    					 
					}
					
get_hostel_fee_received_item_wise_mode($finyear, $from_date, $to_date,  'ON', 'ALL');

$pdf->SetFont('Arial','',12);
$pdf->SetFont('','');
$pdf->SetTextColor(0,0,255);
$pdf->Cell(0,10,'Online Payment Gateway',0,1,'C');

						$pdf->SetFont('Arial','',11);
						$pdf->SetFont('','');
						$pdf->SetTextColor(0,0,0);
						$pdf->Cell(12,10,'S.No.',1,0,'L');
						$pdf->Cell(134,10,'Category',1,0,'L');
						$pdf->Cell(50,10,'Amount',1,1,'L');
					
					$num_rows = mysqli_num_rows($gethostelfeereceived_itemwise);
					if($num_rows > 0) {
                     $cnt = 1;
                     $total_amt = 0;
                     while($row = mysqli_fetch_array($gethostelfeereceived_itemwise)) {
                        
						$pdf->SetFont('Arial','',10);
						$pdf->SetFont('','');
						$pdf->Cell(12,8,$cnt,1,0,'L');
						$pdf->Cell(134,8,$row['feeitem_name'],1,0,'L');
						
						$pdf->Cell(50,8,$row['paid_amt'],1,1,'L');
					
                        $total_amt += $row['paid_amt'];
						$cnt++;
					 }
					 
					 while($row_fi = mysqli_fetch_array($gethostelfeereceived_itemwise_prev_year)) {
					    
					    	$pdf->SetFont('Arial','',10);
    						$pdf->SetFont('','');
    						$pdf->Cell(12,8,$cnt,1,0,'L');
    						$pdf->Cell(134,8,$row_fi['feeitem_name'].' - Receivable',1,0,'L');
    						
    						$pdf->Cell(50,8,$row_fi['paid_amt'],1,1,'L');
    					
                            $total_amt += $row_fi['paid_amt'];
    						$cnt++;
					 }
					 
					 $pdf->SetFont('Arial','',11);
					 $pdf->SetFont('','');
					 $pdf->Cell(146,10,'Total Amount: ',1,0,'R');
					 $pdf->Cell(50,10,$total_amt,1,1,'L');
					}
					else
					{
					    $pdf->SetFont('Arial','',11);
    					 $pdf->SetFont('','');
    					 $pdf->Cell(196,10,'No Data Found',1,1,'C');
    					 
					}
	



get_hostel_fee_received_item_wise_mode($finyear, $from_date, $to_date, 'OFF', 'ADJ');

$pdf->SetFont('Arial','',12);
$pdf->SetFont('','');
$pdf->SetTextColor(0,0,255);
$pdf->Cell(0,10,'Adjustment Report',0,1,'C');

						$pdf->SetFont('Arial','',11);
						$pdf->SetFont('','');
						$pdf->SetTextColor(0,0,0);
						$pdf->Cell(12,10,'S.No.',1,0,'L');
						$pdf->Cell(134,10,'Category',1,0,'L');
						$pdf->Cell(50,10,'Amount',1,1,'L');
					
					$num_rows = mysqli_num_rows($gethostelfeereceived_itemwise);
					if($num_rows > 0) {
                     $cnt = 1;
                     $total_amt = 0;
                     while($row = mysqli_fetch_array($gethostelfeereceived_itemwise)) {
                        
						$pdf->SetFont('Arial','',10);
						$pdf->SetFont('','');
						$pdf->Cell(12,8,$cnt,1,0,'L');
						$pdf->Cell(134,8,$row['feeitem_name'],1,0,'L');
						
						$pdf->Cell(50,8,$row['paid_amt'],1,1,'L');
					
                        $total_amt += $row['paid_amt'];
						$cnt++;
					 }
					 
					 while($row_fi = mysqli_fetch_array($gethostelfeereceived_itemwise_prev_year)) {
					    
					    	$pdf->SetFont('Arial','',10);
    						$pdf->SetFont('','');
    						$pdf->Cell(12,8,$cnt,1,0,'L');
    						$pdf->Cell(134,8,$row_fi['feeitem_name'].' - Receivable',1,0,'L');
    						
    						$pdf->Cell(50,8,$row_fi['paid_amt'],1,1,'L');
    					
                            $total_amt += $row_fi['paid_amt'];
    						$cnt++;
					 }
					 
					 $pdf->SetFont('Arial','',11);
					 $pdf->SetFont('','');
					 $pdf->Cell(146,10,'Total Amount: ',1,0,'R');
					 $pdf->Cell(50,10,$total_amt,1,1,'L');
					}
					else
					{
					    $pdf->SetFont('Arial','',11);
    					 $pdf->SetFont('','');
    					 $pdf->Cell(196,10,'No Data Found',1,1,'C');
    					 
					}


$filename="feereceive_report.pdf";
//$pdf->SetProtection(array(),'Adls@321');
//$pdf->SetProtection(array(),'123');
$pdf->Output($filename,'D');

////$pdf->Output($path,'S/C');
//$from_url="".WB_URL."lottery_result?q=preview";
//header ('location:'.$from_url.'');
//exit();
?>