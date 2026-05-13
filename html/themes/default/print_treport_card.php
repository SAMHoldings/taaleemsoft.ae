<?php
get_blank_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='preview'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'dashboard'.'');
	exit();	
}

$tc_id = '';
if(isset($_REQUEST['req']))
{
	$tc_id = $_REQUEST['req'];
}


get_fin_year();
?>

<script type="text/javascript">     
    function PrintDiv1() {    
       var divToPrint = document.getElementById('divToPrint');
       var popupWin = window.open('', '_blank', 'width=1000,height=650');
       popupWin.document.open();
       popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
        popupWin.document.close();
            }
			
	function PrintDiv() {    
       window.print();
            }		
 </script>

<table style="width: 792px;">
<tbody>
<tr>
<td style="width: 283px;">&nbsp;</td>
<td style="width: 289px;">
<p><strong>LOYOLA SCHOOL</strong></p>
<p>JAMSHEDPUR</p>
<p><strong>PROGRESS REPORT</strong></p>
</td>
<td style="width: 219px;">&nbsp;</td>
</tr>
<tr>
<td style="width: 283px;"><strong>Name</strong> : AADITYA KUMAR</td>
<td style="width: 289px;">
<p><strong>Roll No : </strong>1<strong><br /></strong></p>
</td>
<td style="width: 219px;"><strong>Academic Year: </strong>2017-18</td>
</tr>
<tr>
<td style="width: 283px;"><strong>Std&nbsp;&nbsp;&nbsp;&nbsp; </strong>: IX A</td>
<td style="width: 289px;">
<p><strong>Adm No : </strong>10908<strong><br /></strong></p>
</td>
<td style="width: 219px;"><strong>Date of Birth:</strong> 15-08-2003</td>
</tr>
</tbody>
</table>
<table style="height: 171px; width: 793px;">
<tbody>
<tr style="height: 23px;">
<td style="width: 118px; height: 23px;" colspan="4"><strong>Subject</strong></td>
<td style="width: 84px; height: 23px;" rowspan="2">&nbsp;<strong>Max. Marks</strong>&nbsp;</td>
<td style="width: 38px; height: 23px;" rowspan="2"><strong>Min. Marks</strong> &nbsp;</td>
<td style="width: 308px; height: 23px;" colspan="4">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <strong>1st Term</strong></td>
<td style="width: 262px; height: 23px;" colspan="3">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <strong>2nd Term</strong>&nbsp;&nbsp;</td>
<td style="width: 146px; height: 23px;" colspan="3">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <strong>3rd Term</strong></td>
<td style="width: 68px; height: 23px;">&nbsp;</td>
</tr>
<tr style="height: 23px;">
<td style="width: 118px; height: 23px;" colspan="4">&nbsp;</td>
<td style="width: 154px; height: 23px;">&nbsp;Internal</td>
<td style="width: 110px; height: 23px;">Terminal</td>
<td style="width: 10px; height: 23px;">Total</td>
<td style="width: 34px; height: 23px;">&nbsp;</td>
<td style="width: 51px; height: 23px;">&nbsp;Internal</td>
<td style="width: 25px; height: 23px;">Terminal</td>
<td style="width: 186px; height: 23px;">Total</td>
<td style="width: 10px; height: 23px;">Internal</td>
<td style="width: 68px; height: 23px;">Terminal</td>
<td style="width: 68px; height: 23px;">Total</td>
<td style="width: 68px; height: 23px;">&nbsp;Yer's Average</td>
</tr>
<tr style="height: 23px;">
<td style="width: 118px; height: 23px;" colspan="4">English Language</td>
<td style="width: 84px; height: 23px;">&nbsp;100</td>
<td style="width: 38px; height: 23px;">&nbsp;50</td>
<td style="width: 154px; height: 23px;">&nbsp;30/40</td>
<td style="width: 110px; height: 23px;">&nbsp;&nbsp;30/40</td>
<td style="width: 10px; height: 23px;">&nbsp;80</td>
<td style="width: 34px; height: 23px;">&nbsp;</td>
<td style="width: 51px; height: 23px;">&nbsp;30/40</td>
<td style="width: 25px; height: 23px;">&nbsp;30/40</td>
<td style="width: 186px; height: 23px;">&nbsp;90</td>
<td style="width: 10px; height: 23px;">&nbsp;30/40</td>
<td style="width: 68px; height: 23px;">&nbsp;30/40</td>
<td style="width: 68px; height: 23px;">&nbsp;95</td>
<td style="width: 68px; height: 23px;">&nbsp;71.5 %</td>
</tr>
<tr style="height: 23px;">
<td style="width: 118px; height: 23px;" colspan="4">Hindi Language</td>
<td style="width: 84px; height: 23px;">&nbsp;100</td>
<td style="width: 38px; height: 23px;">&nbsp;50</td>
<td style="width: 154px; height: 23px;">&nbsp;30/40</td>
<td style="width: 110px; height: 23px;">&nbsp;&nbsp;30/40</td>
<td style="width: 10px; height: 23px;">&nbsp;80</td>
<td style="width: 34px; height: 23px;">&nbsp;</td>
<td style="width: 51px; height: 23px;">&nbsp;30/40</td>
<td style="width: 25px; height: 23px;">&nbsp;30/40</td>
<td style="width: 186px; height: 23px;">&nbsp;90</td>
<td style="width: 10px; height: 23px;">&nbsp;30/40</td>
<td style="width: 68px; height: 23px;">&nbsp;30/40</td>
<td style="width: 68px; height: 23px;">&nbsp;95</td>
<td style="width: 68px; height: 23px;">&nbsp;71.5 %</td>
</tr>
<tr style="height: 23px;">
<td style="width: 118px; height: 23px;" colspan="4">Sanskrit Language</td>
<td style="width: 84px; height: 23px;">&nbsp;100</td>
<td style="width: 38px; height: 23px;">&nbsp;50</td>
<td style="width: 154px; height: 23px;">&nbsp;30/40</td>
<td style="width: 110px; height: 23px;">&nbsp;&nbsp;30/40</td>
<td style="width: 10px; height: 23px;">&nbsp;80</td>
<td style="width: 34px; height: 23px;">&nbsp;</td>
<td style="width: 51px; height: 23px;">&nbsp;30/40</td>
<td style="width: 25px; height: 23px;">&nbsp;30/40</td>
<td style="width: 186px; height: 23px;">&nbsp;90</td>
<td style="width: 10px; height: 23px;">&nbsp;30/40</td>
<td style="width: 68px; height: 23px;">&nbsp;30/40</td>
<td style="width: 68px; height: 23px;">&nbsp;95</td>
<td style="width: 68px; height: 23px;">&nbsp;71.5 %</td>
</tr>
<tr style="height: 23px;">
<td style="width: 118px; height: 23px;" colspan="4">History</td>
<td style="width: 84px; height: 23px;">&nbsp;100</td>
<td style="width: 38px; height: 23px;">&nbsp;50</td>
<td style="width: 154px; height: 23px;">&nbsp;30/40</td>
<td style="width: 110px; height: 23px;">&nbsp;&nbsp;30/40</td>
<td style="width: 10px; height: 23px;">&nbsp;80</td>
<td style="width: 34px; height: 23px;">&nbsp;</td>
<td style="width: 51px; height: 23px;">&nbsp;30/40</td>
<td style="width: 25px; height: 23px;">&nbsp;30/40</td>
<td style="width: 186px; height: 23px;">&nbsp;90</td>
<td style="width: 10px; height: 23px;">&nbsp;30/40</td>
<td style="width: 68px; height: 23px;">&nbsp;30/40</td>
<td style="width: 68px; height: 23px;">&nbsp;95</td>
<td style="width: 68px; height: 23px;">&nbsp;71.5 %</td>
</tr>
<tr style="height: 23px;">
<td style="width: 118px; height: 23px;" colspan="4">Bilogy</td>
<td style="width: 84px; height: 23px;">&nbsp;100</td>
<td style="width: 38px; height: 23px;">&nbsp;50</td>
<td style="width: 154px; height: 23px;">&nbsp;30/40</td>
<td style="width: 110px; height: 23px;">&nbsp;&nbsp;30/40</td>
<td style="width: 10px; height: 23px;">&nbsp;80</td>
<td style="width: 34px; height: 23px;">&nbsp;</td>
<td style="width: 51px; height: 23px;">&nbsp;30/40</td>
<td style="width: 25px; height: 23px;">&nbsp;30/40</td>
<td style="width: 186px; height: 23px;">&nbsp;90</td>
<td style="width: 10px; height: 23px;">&nbsp;30/40</td>
<td style="width: 68px; height: 23px;">&nbsp;30/40</td>
<td style="width: 68px; height: 23px;">&nbsp;95</td>
<td style="width: 68px; height: 23px;">&nbsp;71.5 %</td>
</tr>
<tr style="height: 23px;">
<td style="width: 118px; height: 23px;" colspan="4"><strong>Total Percentage</strong></td>
<td style="width: 84px; height: 23px;">&nbsp;</td>
<td style="width: 38px; height: 23px;">&nbsp;</td>
<td style="width: 154px; height: 23px;">&nbsp;</td>
<td style="width: 110px; height: 23px;">&nbsp;</td>
<td style="width: 10px; height: 23px;">&nbsp;768</td>
<td style="width: 34px; height: 23px;">&nbsp;</td>
<td style="width: 51px; height: 23px;">&nbsp;</td>
<td style="width: 25px; height: 23px;">&nbsp;</td>
<td style="width: 186px; height: 23px;">&nbsp;868</td>
<td style="width: 10px; height: 23px;">&nbsp;</td>
<td style="width: 68px; height: 23px;">&nbsp;</td>
<td style="width: 68px; height: 23px;">&nbsp;968</td>
<td style="width: 68px; height: 23px;">&nbsp;</td>
</tr>
<tr style="height: 23px;">
<td style="width: 118px; height: 23px;" colspan="4"><strong>Rank</strong></td>
<td style="width: 84px; height: 23px;">&nbsp;</td>
<td style="width: 38px; height: 23px;">&nbsp;</td>
<td style="width: 154px; height: 23px;">&nbsp;</td>
<td style="width: 110px; height: 23px;">&nbsp;</td>
<td style="width: 10px; height: 23px;">&nbsp;20</td>
<td style="width: 34px; height: 23px;">&nbsp;</td>
<td style="width: 51px; height: 23px;">&nbsp;</td>
<td style="width: 25px; height: 23px;">&nbsp;</td>
<td style="width: 186px; height: 23px;">&nbsp;20</td>
<td style="width: 10px; height: 23px;">&nbsp;</td>
<td style="width: 68px; height: 23px;">&nbsp;</td>
<td style="width: 68px; height: 23px;">&nbsp;20</td>
<td style="width: 68px; height: 23px;">&nbsp;</td>
</tr>
</tbody>
</table>
<p>&nbsp;</p>
<table style="width: 797px; height: 91px;">
<tbody>
<tr>
<td style="width: 231px;"><strong>ATTENDANCE</strong></td>
<td style="width: 165.15px;">66</td>
<td style="width: 211.85px;">66</td>
<td style="width: 172px;">66</td>
</tr>
<tr>
<td style="width: 231px;">Total no. of days</td>
<td style="width: 165.15px;">66</td>
<td style="width: 211.85px;">66</td>
<td style="width: 172px;">66</td>
</tr>
<tr>
<td style="width: 231px;"><strong>CHARACTER TRAITS</strong></td>
<td style="width: 165.15px;">&nbsp;</td>
<td style="width: 211.85px;">&nbsp;</td>
<td style="width: 172px;">&nbsp;</td>
</tr>
<tr>
<td style="width: 231px;">Personal Qualities</td>
<td style="width: 165.15px;">A</td>
<td style="width: 211.85px;">A</td>
<td style="width: 172px;">A</td>
</tr>
</tbody>
</table>
<table style="width: 797px; height: 91px;">
<tbody>
<tr style="height: 27px;">
<td style="width: 231px; height: 27px;"><strong>ACADEMICS</strong></td>
<td style="width: 165.15px; height: 27px;" colspan="2"><strong>Exam 2017<br /></strong></td>
<td style="width: 172px; height: 27px;">&nbsp;</td>
</tr>
<tr style="height: 16px;">
<td style="width: 231px; height: 16px;">SUPW</td>
<td style="width: 165.15px; height: 16px;">A</td>
<td style="width: 211.85px; height: 16px;">A</td>
<td style="width: 172px; height: 16px;">A</td>
</tr>
<tr style="height: 16px;">
<td style="width: 231px; height: 16px;" colspan="4">!st Samester Remarks : <strong>Exam </strong></td>
</tr>
<tr style="height: 16px;">
<td style="width: 231px; height: 16px;" colspan="4">&nbsp;</td>
</tr>
</tbody>
</table>
<table style="width: 797px;">
<tbody>
<tr>
<td style="width: 322px;"><strong>____________________________________</strong></td>
<td style="width: 250px;">____________________________</td>
<td style="width: 224px;">_________________________</td>
</tr>
<tr>
<td style="width: 322px;"><strong>Class Teacher</strong></td>
<td style="width: 250px;"><strong>Class Teacher</strong></td>
<td style="width: 224px;"><strong>Class Teacher</strong></td>
</tr>
<tr>
<td style="width: 322px;" colspan="3">A+ : Excellent&nbsp;&nbsp; ::&nbsp;&nbsp; A: very Good&nbsp; :: B : Good&nbsp; :: C : Fair&nbsp;&nbsp; :: D : Satisfactory&nbsp; ::&nbsp; E : Needs to improve</td>
</tr>
</tbody>
</table>
<p>&nbsp;</p>

<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>
