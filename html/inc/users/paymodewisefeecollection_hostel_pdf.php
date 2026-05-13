<?php
isLoggedIn();
 //base_header($site_title,$ACTION[0]);
 include_once WB_USER_INC_BASE.'users.func.php';

    $from_date = $_GET['from_date'];
    $to_date = $_GET['to_date'];
	
	schoolGenSett();

require(WB_BASE.'fpdf/FPDF_Protection.php');

// getHeathCardReport($Conn,$_REQUEST['edit']);
$pdf = new FPDF_Protection('p','mm','A4');

$pdf->AddPage();

$pdf->SetFont('Arial','',16);
$pdf->Cell(0,10, $pdf->Image(''.WB_BASE.'images/logo_print.png',10,10, 28.78), 0, 1, 'L', false );

$pdf->SetFont('Arial','',20);
$pdf->SetFont('','');
$pdf->Cell(0,10,$School_Name,0,1,'C');

$pdf->SetFont('Arial','',16);
$pdf->SetFont('','');
$pdf->Cell(0,10,$School_Short_Address,0,1,'C');


$pdf->SetFont('Arial','',13);
$pdf->SetFont('','');
$pdf->Cell(0,10,' ',0,1,'C');

$conc = 'Paymode Wise Hostel Fee Collection Report from '.$from_date.' to '.$to_date;

$pdf->SetFont('Arial','',14);
$pdf->SetFont('','U');
$pdf->Cell(0,10,$conc,0,1,'C');

						$pdf->SetFont('Arial','',11);
						$pdf->SetFont('','');
						$pdf->SetTextColor(0,0,0);
						$pdf->Cell(12,10,'S.No.',1,0,'L');
                        $pdf->Cell(34,10,'DATE',1,0,'L');
                        
                         $paymode =array();
                         get_hostel_paymode_fee_collection_report($from_date, $to_date, 'All');
                         $r_cnt = mysqli_num_rows($get_hostel_paymodefeecollectionreport);
                         $row_width = 120/$r_cnt;
                         $row_width = floor($row_width);
                         while($row_pf = mysqli_fetch_array($get_hostel_paymodefeecollectionreport)) {
                             $paymode[] = $row_pf['payment_mode'];
                             $pdf->Cell($row_width,10,$row_pf['payment_mode'],1,0,'L');
                         }
				         $pdf->Cell(30,10,'TOTAL',1,1,'L');


    					    $cnt = 1;
    			
    						$start_date = setDate($from_date);
    						$end_date = setDate($to_date);
    						 while(strtotime($start_date) <= strtotime($end_date)) {
    						     
    						     $paymode_amt = 0;
                                 foreach($paymode as $pmode_val) {
                                     $s_date_var = date('d-m-Y', strtotime($start_date));
                                     get_hostel_paymode_fee_collection_report($s_date_var, $s_date_var, $pmode_val);
									 $row_pmode = mysqli_fetch_array($get_hostel_paymodefeecollectionreport);
									 $rcvd_amt = 0;
									 if($row_pmode)
									 {
									     $rcvd_amt = $row_pmode['rcvd_amt'];
									 }

							         $paymode_amt += $rcvd_amt;
							    }
    						    
    						    if($paymode_amt > 0) {
        						    $pdf->SetFont('Arial','',10);
            						$pdf->SetFont('','');
            						$pdf->Cell(12,8,$cnt,1,0,'L');
            						$pdf->Cell(34,8,date('d-m-Y', strtotime($start_date)),1,0,'L');
            	
                                      $total_amt = 0;
                                         foreach($paymode as $pmode_val) {
                                             $s_date_var = date('d-m-Y', strtotime($start_date));
                                             get_hostel_paymode_fee_collection_report($s_date_var, $s_date_var, $pmode_val);
        									 $row_pmode = mysqli_fetch_array($get_hostel_paymodefeecollectionreport);
        									 $rcvd_amt = 0;
        									 if($row_pmode)
        									 {
        									     $rcvd_amt = $row_pmode['rcvd_amt'];
        									 }
        							      
        							      $pdf->Cell($row_width,8,$rcvd_amt,1,0,'L');
                                         
        							     $total_amt += $rcvd_amt;
        							   }
        				             $pdf->Cell(30,8,$total_amt,1,1,'L');
        				             
        				             $cnt++; 
    						    }
                                $start_date = date ("Y-m-d", strtotime("+1 day", strtotime($start_date)));
    						}
    						
    						$pdf->SetFont('Arial','B',11);
    						//$pdf->SetFont('','');
    						$pdf->SetTextColor(0,0,0);
    						$pdf->Cell(12,10,'',1,0,'L');
                            $pdf->Cell(34,10,'TOTAL',1,0,'L');
                            $total_amt = 0;
                              foreach($paymode as $pmode_val) {
                                 get_hostel_paymode_fee_collection_report($from_date, $to_date, $pmode_val);
								 $row_pmode = mysqli_fetch_array($get_hostel_paymodefeecollectionreport);
                                 $pdf->Cell($row_width,10,$row_pmode['rcvd_amt'],1,0,'L');
                                 $total_amt += $row_pmode['rcvd_amt'];
                             }
    				         $pdf->Cell(30,10,$total_amt,1,1,'L');
									 
								
$filename="paymode_wise_hoste_fee_collection_report.pdf";
$pdf->Output($filename,'D');
?>