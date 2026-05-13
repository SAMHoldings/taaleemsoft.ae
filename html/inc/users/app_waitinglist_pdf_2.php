<?php
isLoggedIn();
 //base_header($site_title,$ACTION[0]);
 include_once WB_USER_INC_BASE.'users.func.php';
$finyear = $_GET['finyear'];
	schoolGenSett();
get_fin_year_details($finyear);

require(WB_BASE.'fpdf/FPDF_Protection.php');

// getHeathCardReport($Conn,$_REQUEST['edit']);
$pdf = new FPDF_Protection('p','mm','A4');

$pdf->AddPage();



$pdf->SetFont('Arial','',16);
$pdf->Cell(0,10, $pdf->Image(''.WB_BASE.'images/logo.png',10,10, 33.78), 0, 1, 'L', false );

$pdf->SetFont('Arial','',20);
$pdf->SetFont('','');
$pdf->Cell(0,10,$School_Name,0,1,'C');

$pdf->SetFont('Arial','',16);
$pdf->SetFont('','');
$pdf->Cell(0,10,$School_Short_Address,0,1,'C');

$pdf->SetFont('Arial','',14);
$pdf->SetFont('','');
$pdf->Cell(0,10,'Academic Year : '.$n_fin_from_to,0,1,'C');

$pdf->SetFont('Arial','',14);
$pdf->SetFont('','');
$pdf->Cell(0,10,' ',0,1,'C');

$pdf->SetFont('Arial','',14);
$pdf->SetFont('','');
$pdf->Cell(0,10,'Waiting List of Candidates',0,1,'C');


 get_application_waiting_list($finyear);
 $counter = mysqli_num_rows($getapplicationwaitinglist);

$pdf->SetFont('Arial','',14);
$pdf->SetFont('','');
$pdf->Cell(0,10,'Total Candidate : '.$counter,0,1,'C');


						$pdf->SetFont('Arial','',11);
						$pdf->SetFont('','');
						$pdf->Cell(15,10,'Sl. No.',1,0,'L');
						$pdf->Cell(50,10,'Form No.',1,0,'L');
						$pdf->Cell(65,10,"Candidate's Name",1,0,'L');
						$pdf->Cell(55,10,"Father's Name",1,1,'L');
                  
                     $cnt = 1;
                    //if(isset($_GET['search']))
                    //{ 
                     // get_application_result('2021', 'LIST1');
                    
                     while($row = mysqli_fetch_array($getapplicationwaitinglist)) {
                        
						$pdf->SetFont('Arial','',11);
						$pdf->SetFont('','');
						$pdf->Cell(15,10,$cnt,1,0,'L');
						$pdf->Cell(50,10,$row['app_no'],1,0,'L');
						$pdf->Cell(65,10,$row['candidate_name'],1,0,'L');
						$pdf->Cell(55,10,$row['father_name'],1,1,'L');
						$cnt++;
						
					 }


$filename="waiting_list.pdf";
//$pdf->SetProtection(array(),'Adls@321');
//$pdf->SetProtection(array(),'123');
$pdf->Output($filename,'D');

//$pdf->Output($path,'S/C');
//$from_url="".WB_URL."lottery_waiting_list?q=preview";
//header ('location:'.$from_url.'');
//exit();
?>