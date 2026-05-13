<?php
get_blank_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view'){
	$_SESSION['err'] = "UNKNOWN REQUEST1";
    header ('location:'.WB_URL.'dashboard'.'');
	exit();	
}

schoolGenSett();
get_fin_year();
?>



<style>
 @page {
    margin: 0;
}

@media print {
    .printing{
        display:none !important;
    }
    * {-webkit-print-color-adjust:exact;}
    
    span.sp_red {
		color: #f00 !important;
        -webkit-print-color-adjust: exact; 
		-webkit-background-adjust: exact; 
    }
	.watermark11
	{
		background:url(/loyola/inc/style.lib/images/loyola_logo_wm.png) #fff; background-repeat: no-repeat;  background-position: top 60px center; background-size:65%;
		display: block;
	}
	.printing{
        display:none;
    }
	
}
.all-page:nth-child(3) hrr{
    display:none;
}
@media print {
    .container {page-break-inside: avoid;}
	
	.wm_img
	{
		width: 65% !important; margin-top:20px; position: absolute; margin-left:140px;
	}
	.all-page:nth-child(3){
	    page-break-after: always;
	}
	.all-page:nth-child(1){
	    margin-top: 0px;
	}
.header-full {
        background-color: #dfdede !important;
        -webkit-print-color-adjust: exact; 
    }
}
.all-page:nth-child(1){
	    margin-top: 0px !important;
	}
.btn{
    padding: 10px 35px;
    background: blue;
    border-radius: 4px;
    color: #fff;
    text-decoration: none;
    font-family: arial;
    font-size: 14px;
}

.sign h3
{
    font-size: 16px;
    color: #787878;
    font-weight: 400;
    line-height: 24px;
}
hrr {
    position: absolute;
    width: 100%;
    border-bottom: 2px dashed;
    bottom: -16.5px;
}
.student-area {
    padding-left: 30px !important;
    margin-top: 15px !important;
}
.brk{
    padding:10px !important;
}
</style>

<link rel="stylesheet" type="text/css" href="<?php echo  WB_STYLE_URL.'assets/css/'; ?>admit.css" />  

<?php if($action_type == 'view') { ?>

	
<?php
             
    if(isset($_GET['finyear']))
	{
		$finyear = $_GET['finyear'];
	}
	if(isset($_GET['stdsearch']))
	{
		$std_id = $_GET['stdsearch'];
	}
	if(isset($_GET['section']))
	{
		$section_id = $_GET['section'];
	}
	
	if(isset($_GET['from_date']))
	{
		$from_date = $_GET['from_date'];
	}
	if(isset($_GET['to_date']))
	{
		$to_date = $_GET['to_date'];
	}
	
	$due_date = '';
	if(isset($_GET['due_date']))
	{
		$due_date = $_GET['due_date'];
	}
	
	$issue_date = '';
	if(isset($_GET['issue_date']))
	{
		$issue_date = $_GET['issue_date'];
	}
	$issue_date = setDate($issue_date);
	
	$term = '';
	if(isset($_GET['term']))
	{
		$term = $_GET['term'];
	}
	
	$bpl = 'N';
	if(isset($_GET['bpl']))
	{
		$bpl = $_GET['bpl'];
	}
	
	$all_students = 'N';
	if(isset($_GET['all']))
	{
		$all_students = 'Y';
	}
	
	get_fin_year_details($finyear);
	
	$f_date = setDate($from_date);
	$t_date = setDate($to_date);
	
	if($std_id != '' &&  $std_id != 'All' &&  $std_id != 'None')
	{
		 $add_qry .= " and s.std_id = '$std_id' ";
	}
	
	if($section_id != '' &&  $section_id != 'All' &&  $section_id != 'None')
	{
		$add_qry .= " and s.section_id = '$section_id' ";
	}
	
	$cnt=0;
    
    if($due_date != '')
    {
        $d_date = setDate($due_date);
        $fee_qry = "and due_date <= '$d_date'";
    }
    
    // union all 
    //select st.id as std_id, sec.name as sec_name, s.roll_no, s.id as student_id, s.admission_no, 0 as paid_amt, 0 as total_amt, 0 as bal_amt from student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id  where finyear = '$fin_year' and s.status = 'A' and s.category_id = '4' $add_qry
    
    
    
    if($bpl == 'N')
    {
        if($all_students == 'N') {
            $qry_pd = mysqli_query($conn, "
                        select * from (
                        select * from ( SELECT st.id as std_id, sec.name as sec_name, s.roll_no, fr.student_id, s.admission_no, sum(fp.paid_amt) as paid_amt, sum(fp.total_amt) as total_amt, sum(fp.balance_amt) as bal_amt
                        FROM feereceive_details fd inner join `feereceive` fr on fd.feereceive_id = fr.id inner join feeplan fp on fd.feeplan_id = fp.id inner join student s on fr.student_id = s.id left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id 
                        where fr.finyear = '$fin_year' and fr.receipt_date between '$f_date' and '$t_date' and s.finyear = '$fin_year' and s.status = 'A'  and s.category_id != '4' $add_qry $fee_qry group by fr.student_id, s.admission_no order by st.id, sec.name, cast(s.roll_no as unsigned) ) tbl
                        where tbl.bal_amt <= 0 and tbl.paid_amt = total_amt and tbl.paid_amt > 0
                       
                        ) tbl1 order by tbl1.std_id, tbl1.sec_name, cast(tbl1.roll_no as unsigned)
                        ");
        }
        else
        {
            $qry_pd = mysqli_query($conn, "
                    select * from (
                    select st.id as std_id, sec.name as sec_name, s.roll_no, s.id as student_id, s.admission_no, 0 as paid_amt, 0 as total_amt, 0 as bal_amt from student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id  where finyear = '$fin_year' and s.status = 'A' $add_qry
                   
                    ) tbl1 order by tbl1.std_id, tbl1.sec_name, cast(tbl1.roll_no as unsigned)
                    ");
        }
    }
    else if($bpl == 'Y')
    {
        $qry_pd = mysqli_query($conn, "
                    select * from (
                    select st.id as std_id, sec.name as sec_name, s.roll_no, s.id as student_id, s.admission_no, 0 as paid_amt, 0 as total_amt, 0 as bal_amt from student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id  where finyear = '$fin_year' and s.status = 'A' and s.category_id = '4' $add_qry
                   
                    ) tbl1 order by tbl1.std_id, tbl1.sec_name, cast(tbl1.roll_no as unsigned)
                    ");
    }
    
    $rows_cnt = mysqli_num_rows($qry_pd);
    while($row_pd = mysqli_fetch_array($qry_pd)) { 


//     union all
// 	select st.name as std_name, sec.name as section_name, s.sex, s.dob, s.admission_no,s.father_name, s.name as student_name, s.mobile_no as s_mobile_no, 
// 	0 as balance_amt from student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id 
// 	where  s.finyear = '$fin_year' and s.status = 'A' and s.category_id = '4' and s.id = '$row_pd[student_id]' $add_qry 
	
	if($bpl == 'N')
    {
        if($all_students == 'N') {
        	$getaccumpaidfees = mysqli_query($conn, "select st.name as std_name, sec.name as section_name, s.sex, s.dob, s.admission_no,s.father_name, s.name as student_name, s.mobile_no as s_mobile_no, 
        	f_plan.balance_amt from student s left join (select student_id, Ifnull(sum(balance_amt), 0) as balance_amt from feeplan where finyear = '$fin_year' $fee_qry group by student_id ) 
        	f_plan on s.id = f_plan.student_id  left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id 
        	where  s.finyear = '$fin_year' and f_plan.balance_amt <= 0 and s.status = 'A' and s.category_id != '4' and s.id = '$row_pd[student_id]' $add_qry 
    	
            ");
        }
        else
        {
            $getaccumpaidfees = mysqli_query($conn, "select st.name as std_name, sec.name as section_name, s.sex, s.dob, s.admission_no,s.father_name, s.name as student_name, s.mobile_no as s_mobile_no, 
         	0 as balance_amt from student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id 
         	where  s.finyear = '$fin_year' and s.status = 'A' and s.id = '$row_pd[student_id]' $add_qry
        	
            ");
        }
        
    }
	else if($bpl == 'Y')
    {
        $getaccumpaidfees = mysqli_query($conn, "select st.name as std_name, sec.name as section_name, s.sex, s.dob, s.admission_no,s.father_name, s.name as student_name, s.mobile_no as s_mobile_no, 
     	0 as balance_amt from student s left join std st on s.std_id = st.id left join section sec on s.section_id = sec.id 
     	where  s.finyear = '$fin_year' and s.status = 'A' and s.category_id = '4' and s.id = '$row_pd[student_id]' $add_qry
    	
        ");
    }
	
    while($row_s = mysqli_fetch_array($getaccumpaidfees)) { 
        
        $student_dob = $row_s['dob'];
        $student_sex = $row_s['sex'];
        $student_name = $row_s['student_name'];
        $father_name = $row_s['father_name'];
        $std_name = $row_s['std_name'];
        $section_name = $row_s['section_name'];
        $admission_no =    $row_s['admission_no'];
        
        if($cnt == 0 || $cnt % 3 == 0)
        {
            ?>
              <div class="brk">
            <?php
        }
?>
               
                    
    

	<div class="all-page">
		<div class="watermarked" data-watermark="<?php echo strtoupper($School_Name); ?>">		
			<div class="prints">
			    
			</div>
		<div class="header">
			<div class="logo">
				<img style="width:15%" src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png" class="img-responsive">
				<span>
				     <h3 style="font-size: 33px;
    color: #222b9f !important;
    font-weight: 400;
    margin-bottom: 0px;
    margin-top: 20px;
    font-family: fantasy;"><?php echo strtoupper($School_Name); ?></h3>
                <p>SANKHABHANGA,BARIPADA-757107 ,MAYURBHANJ DT. ORISSA</p> 
				<!--<p>(Affiliated to the Jharkhand Academic Council)</p>-->
				<!--<p>(An ISO 9001 - 2015 Certified Institution)</p>-->
				<h3 style="margin-top:5px; font-size: 16px;
    color: #000;
    font-weight: 600;
    line-height: 24px;"><?php echo $term; ?> Examinations <?php echo $n_fin_from_to; ?></h3>
					<h1 style="color:#000; font-size:24px">  </h1>
				</span>
			</div>
		</div>
			
		<div class="student-area">
			<table>
				<tr>
					<td><b>Name</b></b></td>
					<td><?php echo $student_name; ?></td>
					<td><b>DOB</b></td>
					<td><?php echo date('d/m/Y', strtotime($student_dob)); ?></td>
				</tr>.
				<tr>
					<td>Adm. No.</b></td>
					<td><?php echo $admission_no; ?></td>
					<td><b>Father's Name</b></td>
					<td><?php echo $father_name; ?></td>
				</tr>
				<tr>
					<td><b>Class/Sec</b></td>
					<td><?php echo $std_name; ?>/<?php echo $section_name; ?></td>
					<td><b>Gender</b></td>
					<td><?php if($student_sex == "Boy") { echo 'Male'; } else { echo 'Female'; } ?></td>
				</tr>
			
				
			</table>
			<!--<div class="photo">-->
			<!--</div>-->
		</div>
			<hr>
		
			
			<sr>
			<div class="sign">
				<h3>Date of Issue: <?php echo date('d/m/Y', strtotime($issue_date)); ?></h3>
				<h4 style="">
				    <img src="<?php echo WB_STYLE_URL.'images/'; ?>loyola_bpd_princ_sign.png" style="width: 14%;margin-left: -70px;margin-right: 0px;margin-top: -50px;position: absolute;">
				    <br>Principal</h4>
			</div>
	</div>
	<hrr></hrr>
		 </div>
		<?php
		$tmp_cnt = $cnt+1;
		if($cnt == $rows_cnt || $tmp_cnt % 3 == 0)
        {
            ?>
            </div>
            <?php
        }
        
        $cnt++;
        ?>
		
	 	
		<!--<a class="printing" href="javascript:void(0);" style="margin-top: 15px;-->
  <!--  margin-bottom: 15px; text-align:center; display: block;" id="print" onclick="this.style.display='none'; window.print(); this.style.display='block';">PRINT THIS</a>-->
		
		
	
	
      <?php } } ?>  

<?php } ?>

<script>
		Array.from(document.querySelectorAll('.watermarked')).forEach(function(el) {
  el.dataset.watermark = (el.dataset.watermark + ' ').repeat(131);
});
	</script>

<?php 
get_blank_footer();
?>