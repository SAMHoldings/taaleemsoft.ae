<?php
get_blank_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='print_result' && $action_type !=='parent_letter'){
	$_SESSION['err'] = "UNKNOWN REQUEST1";
    header ('location:'.WB_URL.'dashboard'.'');
	exit();	
}
schoolGenSett();
get_fin_year();
?>

<script type="text/javascript">     
    function PrintDiv() {    
       var divToPrint = document.getElementById('divToPrint');
       var popupWin = window.open('', '_blank', 'width=1000,height=650');
       popupWin.document.open();
       popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
        popupWin.document.close();
            }
 </script>
 
<style>

</style> 

<?php if($action_type == 'print_result') { 
$finyear = ''; $std = ''; $list_type = '';
if(isset($_GET['print']))
{
	if(isset($_GET['finyear']))
	{
		$finyear = $_GET['finyear'];
	}
	if(isset($_GET['std']))
	{
		$std = $_GET['std'];
	}
	if(isset($_GET['list_type']))
	{
		$list_type = $_GET['list_type'];
	}
}
?>
 
<div id="divToPrint">

               
<style>
table {
    border-spacing: 0;
    border-collapse: collapse;
	font-family:calibri;
	color:#000;
}

th
{
	padding-left:5px;
	padding-right:5px;
}

td
{
	padding-left:5px;
	padding-right:5px;
}


 .diary-logo{
	float:left;
	width:130px;
	}
 
 .diary-logo img{
	max-width:100%;
	}
 .logo-titles{
	float:left;
	width:548px;
	}
  .logo-titles h2{
	 font-size:20px;
	 margin-top:10px;
	 margin-bottom:10px;
	}
  .diary-photo{
	float:left;
	width:150px;
	}
.sl-area {
    float: left;
    width: 100%;
    margin-top: 35px;
    margin-bottom: 90px;
}

.header-content
{
	float:left;
	width:100%;
}
.main-content
{
	float:left;
}

h1, h2
{
	color:#000;
	font-family:Verdana, Geneva, sans-serif;
}


@media print {

table
{
	color:#000;
	font-family:calibri;
}
  
  thead {display: table-header-group;}
  
  th
{
	text-align:left;
}

td
{
	text-align:left;
	color:#000;
	font-family:calibri;
}

}
</style>

<?php /*?><div class="header-content">
<div class="diary-logo">
     <img src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png">
  </div>

<div class="logo-titles">
    <h1><?php echo $School_Name; ?></h1>
    <h2><?php echo $School_Short_Address; ?></h2>
    <?php
	get_std_details($std);
	
	get_application_result($finyear, $std, $list_type, '');
	$total_count = mysqli_num_rows($getapplicationresult);
	?>
    <h3>List of Candidates Selected for Admission in Class <?php echo $std_name; ?></h3>
    <h4>Total Selected Candidates : <?php echo $total_count; ?></h4>
   <!-- <h3>Statement Made<br> By Parents</h3>-->
</div>
<div class="diary-photo">
    
</div>
</div><?php */?>

<?php
 get_fin_year_details($finyear);
get_std_details($std);
?>

<table  style="border: 1px solid black;" cellspacing=2 cellpadding=2 border=1>
        <thead>
        
        <tr>
               <th colspan="4" style="border-bottom:0px"><center><?php echo $School_Name; ?><br/><?php echo $School_Short_Address; ?><br/><?php echo $std_name; ?> ADMISSION <?php echo $n_fin_from_to; ?></th>
             
        </tr>
     
        
        <tr>
               <th width="50px;">Sl. No.</th>
              <th width="120px">Form No.</th>
              <th width="280px">NAME OF THE CANDIDATE</th>
              <th>Father's Name</th>
           
              <!--<th>Mother's Name</th>
              <th>Mobile No.</th>-->
        </tr>
        </thead>
        <tbody>
				  <?php
                  
                     $cnt = 1;
                    //if(isset($_GET['search']))
                    //{ 
                    
                      get_application_result($finyear, $std, $list_type, '', '');
					// get_application_result_category($finyear, $std, $list_type, '', '');
					// get_application_result_category($finyear, $std, $list_type, '11', '');
                    
                     while($row = mysqli_fetch_array($getapplicationresult)) {
                  ?>
                  
                    <tr class="gradeX">
                          <td width="70px;"><center><?php echo $cnt ?></td>
                      
                          <td><?php echo $row['application_no']; ?></td>
                          <td><?php echo $row['name']; ?></td>
                          <td><?php echo $row['father_name']; ?></td>
                        
                          <?php /*?><td><?php echo $row['mother_name']; ?></td>
                          <td><?php echo $row['mobile_no']; ?></td><?php */?>
                         
                    </tr>
                  <?php
                     $cnt++;
                     }
                     
                    //}//if 
                  ?>  
                                    
       </tbody>
</table>
</div>

<a href="javascript:void(0);" id="print" onclick="PrintDiv();">PRINT THIS</a>

<?php } ?>


<?php if($action_type == 'parent_letter') { 
$finyear = ''; $list_type = ''; $app_no = '';
if(isset($_GET['print']))
{
	if(isset($_GET['finyear']))
	{
		$finyear = $_GET['finyear'];
	}
	if(isset($_GET['list_type']))
	{
		$list_type = $_GET['list_type'];
	}
	if(isset($_GET['std']))
	{
		$std = $_GET['std'];
	}
	if(isset($_GET['app_no']))
	{
		$app_no = $_GET['app_no'];
	}
	
	get_std_details($std);
}
?>

<style>
@media print {
    .container {page-break-inside: avoid;}
	
	.wm_img
	{
		width: 65% !important; margin-top:20px; position: absolute; margin-left:140px;
	}
}
p
{
	font-family:calibri;
}
</style>
</style>
 
<div id="divToPrint">

               

				  <?php
                  
                     $cnt = 1;
                    //if(isset($_GET['search']))
                    //{ 
					
					
                    // get_application_result($finyear, $list_type); //-------List 1 result - lty
					 get_application_result($finyear, $std, $list_type, $app_no, '');
					 //get_application_result_manual($finyear, $list_type, $app_no); 
                    //echo $getapplicationresult;
                     while($row = mysqli_fetch_array($getapplicationresult)) {
                  ?>
                       
<div class="container" id="printpanel" style="float:left; width:210mm; height:297mm; font-family:calibri; background-color:#fff; color:#000;">              

<h1 style="color: #000; font-size: 20px; text-align: center; text-transform:uppercase"><?php echo $School_Name; ?>, <?php echo $School_City; ?></h1>

<p style="text-align:right;">January 18,  2021</p>

<p style="">Dear Parents,</p>

<p>
Your child <strong><?php echo $row['name'] ?></strong> Form No. <strong><?php echo $row['application_no'] ?></strong> is selected to take admission in <strong><?php echo $std_name; ?> Section <?php echo $row['section'] ?></strong> of the 2020 – 2021 batch at Loyola. Welcome to the Loyola Family !
</p>

<p>
This sheet gives you all the information required to complete the formalities of admission, purchase of books, uniform etc.
</p>

<p>
Kindly take admission by paying the fees at the Treasurer's Office at  Loyola School between 9.00 am and 11.00 am on or before 30th January 2020 failing which the seat will be forfeited.
</p>

<p>
The payment must be made  ONLY by Credit/Debit Card. <strong>NO CASH PAYMENT WILL BE ACCEPTED. </strong>
</p>

<p>
<strong>SCHOOL UNIFORM :</strong>
</p>



<p>
<strong>GIRLS :</strong> White short sleeved blouse with the monogram on the left sleeve and navy blue checkered tunic, short black tights, black shoes and black socks.
</p>

<p>
<strong>BOYS :</strong> White half sleeved shirt with the monogram on the pocket and navy blues shorts, black shoes with lace and black socks.
</p>

<p>
<strong>BOTH BOYS AND GIRLS :</strong> WHITE KEDS AND HOUSE 'T SHIRTS' TO BE WORN ON PT DAYS.
</p>

<p>

THE UNIFORM MAY BE PURCHASED <strong>FROM ANY SHOP</strong> IN THE CITY PROVIDED IT MEETS THE SPECIFICATIONS GIVEN ABOVE. HOWEVER A TAILOR WILL BE AVAILABLE AT THE TIME OF THE INTERVIEW WITH THE PRINCIPAL/VICE PRINCIPAL, TO TAKE THE MEASUREMENT OF THE CHILD. 

</p>

<p>
THE MONOGRAM SHOULD BE STITCHED ACCORDING TO YOUR CHILD'S HOUSE COLOUR AND IS TO BE PURCHASED FROM THE SCHOOL ONLY. IT WILL BE AVAILABLE IN THE BOOK STORE on  16th  March 2020.
</p>

<p>
Your child has been allotted the 
<strong>
<?php
if($row['house'] == 'C')
{
echo 'CHEETAH';
}
else if($row['house'] == 'J')
{
echo 'JAGUAR';
}
else if($row['house'] == 'L')
{
echo 'LEOPARD';
}
else if($row['house'] == 'P')
{
echo 'PANTHER';
}

?>
</strong>

House.
</p>

<p>
<strong>Other details to be noted :</strong>
</p>
<table>
<tr>
<td width="500"><p style=" vertical-align:top;">16th March 2020</p></td>
<td width="700"> <p style="margin-bottom:20px;">: Orientation for parents at 8.00 am <br>
&nbsp; Both parents have to be present with the child.<br>
&nbsp; Books on sale from ( 9.00 am to 12.00 noon)</p>
</td>
</tr>

</table>
<br/>
<br/>
<br/>
<br/>
<p>

<!--<p><img src="<?php echo WB_STYLE_URL.'images/'; ?>fr_signature.jpg" style="width: 11%; margin-left: 0px;"></p>-->
<strong>
<br/>
Principal</strong>
</p>

</div>

                       
                        
                  <?php
                     $cnt++;
                     }
                     
                    //}//if 
                  ?>  



<?php } ?>

<?php 
get_blank_footer();
?>