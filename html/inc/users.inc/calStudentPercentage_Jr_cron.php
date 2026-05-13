<?php
include_once '/home/loyolajsr/public_html/inc/db/db.php';
include_once '/home/loyolajsr/public_html/inc/users.inc/users.func.php';

get_fin_year();

$student_grades = "";

$fin_year = '2020';

$qry_sha = mysqli_query($conn, "select student_id, count(student_id) as cnt from student_honours_auto where finyear = '$fin_year' and (r_value = 'PE' OR r_value = '1st') group by student_id having count(student_id) > 1 order by student_id, semester_id ");
while($row_sha = mysqli_fetch_array($qry_sha)) {

$student_id = $row_sha['student_id'];

get_student_details($row_sha['student_id']);

$std_id = $std_id;
$section_id = $section_id;

$total_student_marks_avg = 0;
$total_subject_count = 0;

$qry_sha2 = mysqli_query($conn, "select * from student_honours_auto where finyear = '$fin_year' and student_id = '$student_id' order by semester_id ");
while($row_sha2 = mysqli_fetch_array($qry_sha2)) {
	
$sem_id = $row_sha2['semester_id'];

	
	get_std_subject_group_wise_for_RC_1($fin_year, $std_id);
	 while($row_sub1 = mysqli_fetch_array($getstdsubjectgroupwise1)) {
	      
		  $student_grades = '';
	      get_subject_item_details($row_sub1['subjectitem_id']);
	      
		  if($row_sub1['sg_id'] == '1')
		  {
				$total_subject_max_marks = 0;
				$total_subject_marks = '';
				$total_subject_absent = 0;
				$total_round = 0;
				
				$Absent_R1 = 'N';
				$Absent_R2 = 'N';
				$Absent_R3 = 'N';
				
				get_all_semester_item($fin_year, $std_id, $sem_id);
				while($row_sem_item = mysqli_fetch_array($getallsemesteritem)) {
						 
						 get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_sub1['subjectitem_id'], $sem_id, $row_sem_item['name']); 
						 get_subject_semester_marks($fin_year, $std_id, $section_id, $row_sub1['subjectitem_id'], $sem_id, $semester_item_tbl_id, $student_id);
						 
						 if($GET_RC_Id != '') {
							 if($semester_max_marks != '')
							 {
								$total_round++;
							 }
							 
							 if($student_subject_absent == "Y")
							 {
								 if($row_sem_item['name'] == "R1")
								 {
									 $Absent_R1 = 'Y';
								 }
								 if($row_sem_item['name'] == "R2")
								 {
									 $Absent_R2 = 'Y';
								 }
								 if($row_sem_item['name'] == "R3")
								 {
									 $Absent_R3 = 'Y';
								 }
								 $total_subject_absent++;
							 }
							 else
							 {
								 if($semester_max_marks != '')
								 {
									 $total_subject_max_marks +=  $semester_max_marks;
								 }
								 
								 if($subject_obt_marks != '')
								 {
									$total_subject_marks +=  $subject_obt_marks;
								 }
							 }
						 }
				}
				
				$student_obt_grade = '';
				$student_obt_average = 0;
				if($total_subject_marks>=0 && $total_round > 0)
				{
					$total_subject_marks = ceil($total_subject_marks);
					$student_obt_grade = calculate_grade($total_subject_marks, $total_subject_max_marks);
					$student_obt_average = $total_subject_marks * 100 / $total_subject_max_marks;
					$student_obt_average = round($student_obt_average, 2);
				}
				
			if(($Absent_R1 == "Y" && $Absent_R2 == "Y") || ($Absent_R1 == "Y" && $Absent_R3 == "Y") || ($Absent_R2 == "Y" && $Absent_R3 == "Y"))
			{
				$student_grades = "Ab";
			}
			else
			{
				if($total_round > 0 && $total_subject_absent==$total_round && $total_subject_marks == '')
				{
					$student_grades = "Ab";
				}
				else
				{	
					$student_grades = $student_obt_grade;	
				}
		    } // end $Absent_R1 == "Y" && $Absent_R2 == "Y"
	    
		
			if($student_grades != "" && $student_grades != "Ab")
			{
				$total_subject_count++;
				$total_student_marks_avg += $student_obt_average;
			}
		
		  }
  
	 } // get_std_subject_group_wise_for_RC_1
	 
} // end while $row_sha2
	 
	 if($total_subject_count > 0)
	 {
		 
		 $avg_marks = $total_student_marks_avg / $total_subject_count;
		 $avg_marks = round($avg_marks , 2);
		 
	 $tr_date = date('Y-m-d');
	 $row_exist_h = mysqli_fetch_array(mysqli_query($conn, "select * from student_academic_average where finyear = '$fin_year' and std_id = '$std_id' and section_id = '$section_id' and student_id = '$student_id'  "));
	 if(!$row_exist_h) {
	   			
				$insert_qry = "Insert into student_academic_average set
								 finyear = '$fin_year',
								 std_id = '$std_id',
								 section_id = '$section_id',
								 student_id = '$student_id',
								 avg_marks = '$avg_marks',
								 tr_date = '$tr_date' ";
				mysqli_query($conn, $insert_qry); 
	    } else {
			
			   $update_qry = "update student_academic_average set 
								 avg_marks = '$avg_marks',
								 tr_date = '$tr_date' where id = '$row_exist_h[id]' ";
				mysqli_query($conn, $update_qry); 
		}
	 }// end if $total_subject_count > 0

} // end wgile $row_sha 
?>