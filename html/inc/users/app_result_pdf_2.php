<?php
isLoggedIn();
 //base_header($site_title,$ACTION[0]);
 include_once WB_USER_INC_BASE.'users.func.php';

		$finyear = $_GET['finyear'];
		$std = $_GET['std'];
		$list_type = $_GET['list_type'];
	
	schoolGenSett();
	get_std_details($std);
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
$pdf->Cell(0,10,'List of Candidates Selected for Admission in Class '.$std_name.'',0,1,'C');


 get_application_result($finyear, $std, $list_type, '', '');
 $counter = mysqli_num_rows($getapplicationresult);

$pdf->SetFont('Arial','',14);
$pdf->SetFont('','');
$pdf->Cell(0,10,'Total Selected Candidates : '.$counter,0,1,'C');


						$pdf->SetFont('Arial','',11);
						$pdf->SetFont('','');
						$pdf->Cell(15,10,'Sl. No.',1,0,'L');
						$pdf->Cell(45,10,'Form No.',1,0,'L');
						$pdf->Cell(70,10,"Candidate's Name",1,0,'L');
						$pdf->Cell(65,10,"Father's Name",1,1,'L');
                     
                     $cnt = 1;
                    //if(isset($_GET['search']))
                    //{ 
                     // get_application_result('2021', 'LIST1');
                    
                     while($row = mysqli_fetch_array($getapplicationresult)) {
                        
						$pdf->SetFont('Arial','',10);
						$pdf->SetFont('','');
						$pdf->Cell(15,8,$cnt,1,0,'L');
						$pdf->Cell(45,8,$row['application_no'],1,0,'L');
						$pdf->Cell(70,8,$row['name'],1,0,'L');
						$pdf->Cell(65,8,$row['father_name'],1,1,'L');
						
						if($cnt==23)
						{
							$pdf->SetFont('Arial','',11);
							$pdf->SetFont('','');
							$pdf->Cell(15,10,'Sl. No.',1,0,'L');
							$pdf->Cell(45,10,'Form No.',1,0,'L');
							$pdf->Cell(70,10,"Candidate's Name",1,0,'L');
							$pdf->Cell(65,10,"Father's Name",1,1,'L');
						}
						
						if($cnt==55)
						{
							$pdf->SetFont('Arial','',11);
							$pdf->SetFont('','');
							$pdf->Cell(15,10,'Sl. No.',1,0,'L');
							$pdf->Cell(45,10,'Form No.',1,0,'L');
							$pdf->Cell(70,10,"Candidate's Name",1,0,'L');
							$pdf->Cell(65,10,"Father's Name",1,1,'L');
						}
						
						if($cnt==87)
						{
							$pdf->SetFont('Arial','',11);
							$pdf->SetFont('','');
							$pdf->Cell(15,10,'Sl. No.',1,0,'L');
							$pdf->Cell(45,10,'Form No.',1,0,'L');
							$pdf->Cell(70,10,"Candidate's Name",1,0,'L');
							$pdf->Cell(65,10,"Father's Name",1,1,'L');
						}
						
						if($cnt==119)
						{
							$pdf->SetFont('Arial','',11);
							$pdf->SetFont('','');
							$pdf->Cell(15,10,'Sl. No.',1,0,'L');
							$pdf->Cell(45,10,'Form No.',1,0,'L');
							$pdf->Cell(70,10,"Candidate's Name",1,0,'L');
							$pdf->Cell(65,10,"Father's Name",1,1,'L');
						}
						
						if($cnt==151)
						{
							$pdf->SetFont('Arial','',11);
							$pdf->SetFont('','');
							$pdf->Cell(15,10,'Sl. No.',1,0,'L');
							$pdf->Cell(45,10,'Form No.',1,0,'L');
							$pdf->Cell(70,10,"Candidate's Name",1,0,'L');
							$pdf->Cell(65,10,"Father's Name",1,1,'L');
						}
						
						if($cnt==183)
						{
							$pdf->SetFont('Arial','',11);
							$pdf->SetFont('','');
							$pdf->Cell(15,10,'Sl. No.',1,0,'L');
							$pdf->Cell(45,10,'Form No.',1,0,'L');
							$pdf->Cell(70,10,"Candidate's Name",1,0,'L');
							$pdf->Cell(65,10,"Father's Name",1,1,'L');
						}
						
						if($cnt==215)
						{
							$pdf->SetFont('Arial','',11);
							$pdf->SetFont('','');
							$pdf->Cell(15,10,'Sl. No.',1,0,'L');
							$pdf->Cell(45,10,'Form No.',1,0,'L');
							$pdf->Cell(70,10,"Candidate's Name",1,0,'L');
							$pdf->Cell(65,10,"Father's Name",1,1,'L');
						}
						
						if($cnt==247)
						{
							$pdf->SetFont('Arial','',11);
							$pdf->SetFont('','');
							$pdf->Cell(15,10,'Sl. No.',1,0,'L');
							$pdf->Cell(45,10,'Form No.',1,0,'L');
							$pdf->Cell(70,10,"Candidate's Name",1,0,'L');
							$pdf->Cell(65,10,"Father's Name",1,1,'L');
						}
						

						
						
						$cnt++;
					 }
					 
// $pdf->SetFont('Arial','',14);
// $pdf->SetFont('','');
// $pdf->Cell(0,10,' ',0,1,'C');

// get_lottery_setting_details('16');

// $general_seats = $l_general_b_seats+$l_general_g_seats;

// $pdf->SetFont('Arial','',14);
// $pdf->SetFont('','');
// $pdf->Cell(0,10,' General : '.$general_seats.', TATA STEEL : '.$l_tatasteel_seats.', ST/SC : '.$l_st_seats.', Army/Police Services : '.$l_management_seats.', Transfer Case : '.$l_sibling_seats.' ',0,1,'C');		

$pdf->SetFont('Arial','',14);
$pdf->SetFont('','');
$pdf->Cell(0,10,' ',0,1,'C');


$pdf->SetFont('Arial','',14);
$pdf->SetFont('','');
$pdf->Cell(0,10,'_________________         _________________        _________________',0,1,'C');	

$pdf->SetFont('Arial','',14);
$pdf->SetFont('','');
$pdf->Cell(0,6,'            Principal                         Headmistress             DEO Representative',0,1,'C');

$pdf->SetFont('Arial','',14);
$pdf->SetFont('','');
$pdf->Cell(0,8,' ',0,1,'C');

$pdf->SetFont('Arial','',14);
$pdf->SetFont('','');
$pdf->Cell(0,10,'_____________________     _____________________     _____________________',0,1,'C');	

$pdf->SetFont('Arial','',14);
$pdf->SetFont('','');
$pdf->Cell(0,6,' Parent Representative 1          Parent Representative 2          Parent Representative 3',0,1,'C');



$filename="result.pdf";
//$pdf->SetProtection(array(),'Adls@321');
//$pdf->SetProtection(array(),'123');
$pdf->Output($filename,'D');

////$pdf->Output($path,'S/C');
//$from_url="".WB_URL."lottery_result?q=preview";
//header ('location:'.$from_url.'');
//exit();
?>