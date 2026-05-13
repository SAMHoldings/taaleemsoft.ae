<?php
include_once '/home/loyolajsr/public_html/inc/db/db.php';
include_once '/home/loyolajsr/public_html/inc/users.inc/users.func.php';

get_fin_year();

$student_grades = "";

$fin_year = '2020';

$limit = "All";


	
$qry_sec = mysqli_query($conn, "select * from section where id >= 33 and id <= 37 order by id");
while($row_sec = mysqli_fetch_array($qry_sec)) {
	
$std_id = $row_sec['std_id'];
$section_id = $row_sec['id'];
	
get_t_search_student_for_RC_limit($fin_year, $std_id, $section_id, $limit);
while($row_student = mysqli_fetch_array($getsearchstudent)) {

$student_id = $row_student['id'];


$moral_sc_grade_a = true;
//get_student_grades($fin_year, $std_id, $section_id, '21', '4', $student_id);
//if($subject_obt_grades_ms == "A+" || $subject_obt_grades_ms == "A")
//{
//	$moral_sc_grade_a = true;
//}
//
//if($moral_sc_grade_a == true)
//{
//	$moral_sc_grade_a = false;
//	get_student_grades($fin_year, $std_id, $section_id, '21', '5', $student_id);
//	if($subject_obt_grades_ms == "A+" || $subject_obt_grades_ms == "A")
//	{
//		$moral_sc_grade_a = true;
//	}
//}

$grading_c = false;
$qry_all_sub = mysqli_query($conn, "select * from student_grades where finyear = '$fin_year' and (semester_id = '4' OR semester_id = '5') and std_id = '$std_id' and section_id = '$section_id' and student_id = '$student_id' and sg_id in ('1') and group_id = '1' ");
	while($row_all_sub = mysqli_fetch_array($qry_all_sub)) {
		if($row_all_sub['obt_grade'] == "C")
		{
			$grading_c = true;
		}
 }

$total_student_marks_avg = 0;
$total_subject_count = 0;

$qry_sha2 = mysqli_query($conn, "select * from student_honours_auto where finyear = '$fin_year' and student_id = '10005' order by semester_id ");
while($row_sha2 = mysqli_fetch_array($qry_sha2)) {
	
$sem_id = $row_sha2['semester_id'];
                
				

  if($moral_sc_grade_a == true && $grading_c == false)
  {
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
	} // end if($moral_sc_grade_a == true && $grading_c == false)
	 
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
	 
} // end wgile $row_student

} // end wgile $row_sec
?>