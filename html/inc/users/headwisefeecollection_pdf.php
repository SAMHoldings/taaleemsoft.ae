<?php
isLoggedIn();
 //base_header($site_title,$ACTION[0]);
 include_once WB_USER_INC_BASE.'users.func.php'; 

    $from_date = $_GET['from_date'];
    $to_date = $_GET['to_date'];
	
	schoolGenSett();
require(WB_BASE.'fpdf/rpdf.php');

$pdf=new RPDF('p','mm','A4');

// require(WB_BASE.'fpdf/FPDF_Protection.php');

// $pdf = new FPDF_Protection('p','mm','A4');

$pdf->AddPage('L');

$pdf->SetFont('Arial','',16);
$pdf->Cell(0,10, $pdf->Image(''.WB_BASE.'images/logo_print.png',10,10, 30.78), 0, 1, 'L', false );

$pdf->SetFont('Arial','',20);
$pdf->SetFont('','');
$pdf->Cell(0,10,$School_Name,0,1,'C');

$pdf->SetFont('Arial','',16);
$pdf->SetFont('','');
$pdf->Cell(0,10,$School_Short_Address,0,1,'C');

// $pdf->SetFont('Arial','',14);
// $pdf->SetFont('','');
// $pdf->Cell(0,10,' ',0,1,'C');

$conc = 'Head Wise Head Fee Collection Report from '.$from_date.' to '.$to_date;

$pdf->SetFont('Arial','',14);
$pdf->SetFont('','U');
$pdf->Cell(0,10,$conc,0,1,'C');

$line=1;
$CellHeight = 35;

						$pdf->SetFont('Arial','',8);
						$pdf->SetFont('','');
						$pdf->SetTextColor(0,0,0);
						$pdf->Cell(12,$line*$CellHeight,'S.No.',1,0,'L');
                        $pdf->Cell(24,$line*$CellHeight,'Date',1,0,'L');
                        
                         $feehead =array();
                         get_headwise_fee_collection_report($from_date, $to_date, 'All');
                         $r_cnt = mysqli_num_rows($get_headwisefeecollectionreport);
                         if($get_formfeecollection_amount > 0)
                         {
                             $r_cnt++;
                         }
                         $row_width = 230/$r_cnt;
                         $row_width = floor($row_width);
                         while($row_pf = mysqli_fetch_array($get_headwisefeecollectionreport)) {
                             $feehead[] = $row_pf['feeitem_id'];

                             $xPos= $pdf->GetX();
                             $yPos= $pdf->GetY();
                             
                             $feeitem_sstr = substr($row_pf['feeitem_name'], 0, 6);
                             $row_width_half = $row_width/2;
                             $pdf->Cell($row_width,$CellHeight,$pdf->TextWithDirection($xPos+$row_width_half,$yPos+32,$row_pf['feeitem_name'],'U'),1,0,'L');
                             //$pdf->MultiCell($row_width,$CellHeight,$row_pf['feeitem_name'],1);
                             //$pdf->SetXY($xPos + $row_width, $yPos);
                             
                             //$pdf->Girar(270); $pdf->Cell($row_width,$CellHeight,$row_pf['feeitem_name'],1,0,'C');
                             
                             //$pdf->TextWithDirection($row_width,$CellHeight,$row_pf['feeitem_name'],'L');
                         }
                         $is_exist_form_fee = 'N';
                         if($get_formfeecollection_amount > 0)
                         {
                             $xPos= $pdf->GetX();
                             $yPos= $pdf->GetY();
                             $is_exist_form_fee = 'Y';
                             $pdf->Cell($row_width,$line*$CellHeight,$pdf->TextWithDirection($xPos+$row_width_half,$yPos+32,'Form Fee','U'),1,0,'L');
                             //$pdf->Cell($row_width,$line*$CellHeight,'Form',1,0,'L');
                         }
				         $pdf->Cell(20,$line*$CellHeight,'Total',1,1,'R');


    					    $cnt = 1;
    			
    						$start_date = setDate($from_date);
    						$end_date = setDate($to_date);
    						 while(strtotime($start_date) <= strtotime($end_date)) {
    						     
    						     $paymode_amt = 0;
                                 foreach($feehead as $head_id) {
                                     $s_date_var = date('d-m-Y', strtotime($start_date));
                                     get_headwise_fee_collection_report($s_date_var, $s_date_var, $head_id);
									 $row_pmode = mysqli_fetch_array($get_headwisefeecollectionreport);
									 $rcvd_amt = 0;
									 if($row_pmode)
									 {
									     $rcvd_amt = $row_pmode['rcvd_amt'];
									 }

							         $paymode_amt += $rcvd_amt;
							         
							         if($is_exist_form_fee == 'Y')
                                     {
                                         $paymode_amt += $get_formfeecollection_amount;
                                     }
							    }
    						    
    						    if($paymode_amt > 0) {
        						    $pdf->SetFont('Arial','',9);
            						$pdf->SetFont('','');
            						$pdf->Cell(12,8,$cnt,1,0,'L');
            						$pdf->Cell(24,8,date('d-m-Y', strtotime($start_date)),1,0,'L');
            	
                                      $total_amt = 0;
                                         foreach($feehead as $head_id) {
                                             $s_date_var = date('d-m-Y', strtotime($start_date));
                                             get_headwise_fee_collection_report($s_date_var, $s_date_var, $head_id);
        									 $row_pmode = mysqli_fetch_array($get_headwisefeecollectionreport);
        									 $rcvd_amt = 0;
        									 if($row_pmode)
        									 {
        									     $rcvd_amt = $row_pmode['rcvd_amt'];
        									 }
        							      
        							      $pdf->Cell($row_width,8,$rcvd_amt+0,1,0,'R');
                                         
        							     $total_amt += $rcvd_amt;
        							   }
        							   
        							     if($is_exist_form_fee == 'Y')
                                         {
                                             $pdf->Cell($row_width,8,$get_formfeecollection_amount+0,1,0,'R');
                                             $total_amt += $get_formfeecollection_amount;
                                         }
        							   
        				             $pdf->Cell(20,8,$total_amt+0,1,1,'R');
        				             
        				             $cnt++; 
    						    }
                                $start_date = date ("Y-m-d", strtotime("+1 day", strtotime($start_date)));
    						}
    						
    						$pdf->SetFont('Arial','B',9);
    						//$pdf->SetFont('','');
    						$pdf->SetTextColor(0,0,0);
    						$pdf->Cell(12,10,'',1,0,'L');
                            $pdf->Cell(24,10,'TOTAL',1,0,'L');
                            $total_amt = 0;
                              foreach($feehead as $head_id) {
                                 get_headwise_fee_collection_report($from_date, $to_date, $head_id);
								 $row_pmode = mysqli_fetch_array($get_headwisefeecollectionreport);
                                 $pdf->Cell($row_width,10,$row_pmode['rcvd_amt']+0,1,0,'R');
                                 $total_amt += $row_pmode['rcvd_amt'];
                               }
                                 if($is_exist_form_fee == 'Y')
                                 {
                                     $pdf->Cell($row_width,10,$get_formfeecollection_amount+0,1,0,'R');
                                     $total_amt += $get_formfeecollection_amount;
                                 }
    				         $pdf->Cell(20,10,$total_amt+0,1,1,'R');
									 
								
$filename="head_wise_head_fee_collection_report.pdf";
$pdf->Output($filename,'D');
?>