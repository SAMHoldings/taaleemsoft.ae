<?php
include_once '/home/siteclues/public_html/soft/loyola/inc/db/db.php';
include_once '/home/siteclues/public_html/soft/loyola/inc/users.inc/users.func.php';

get_fin_year();


//$t_date_time = date('Y-m-d H:i:s');
//				$insert_qry = "Insert into report_card_status set
//								 t_date_time = '$t_date_time',
//								 std_id = '101',
//								 section_id = '102' ";
//				mysqli_query($conn, $insert_qry);
						
$student_grades = "";
	
$fin_year = '2019';
$sem_id = '5';
	
//$qry_exist = mysqli_query($conn, "select * from student_grades where finyear = '$fin_year' and semester_id = '$sem_id' and std_id = '$std_id' and section_id = '$section_id' ");
//$row_exist = mysqli_fetch_array($qry_exist);
//if($row_exist)
//{
//	mysqli_query($conn, "delete from student_grades where finyear = '$fin_year' and semester_id = '$sem_id' and std_id = '$std_id' and section_id = '$section_id'");
//}

$qry_sec = mysqli_query($conn, "select * from section where id >= 48 and id <= 62 and id not in (select section_id from report_card_status) order by id limit 0,1");
while($row_sec = mysqli_fetch_array($qry_sec)) {

$std_id = $row_sec['std_id'];
$section_id = $row_sec['id'];

$t_date_time = date('Y-m-d H:i:s');
$insert_qry = "Insert into report_card_status set
				 t_date_time = '$t_date_time',
				 std_id = '$std_id',
				 section_id = '$section_id' ";
mysqli_query($conn, $insert_qry);

get_t_search_student_for_RC($fin_year, $std_id, $section_id);
while($row_student = mysqli_fetch_array($getsearchstudent)) {
	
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
						 get_subject_semester_marks($fin_year, $std_id, $section_id, $row_sub1['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
						 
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
				if($total_subject_marks>=0 && $total_round > 0)
				{
					$total_subject_marks = ceil($total_subject_marks);
					$student_obt_grade = calculate_grade($total_subject_marks, $total_subject_max_marks);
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
				
       } else if($row_sub1['sg_id'] == '2') { 
              
				  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_sub1['subjectitem_id'], $sem_id, 'R1'); 
				  get_semester_character_grades($fin_year, $std_id, $section_id, $row_sub1['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
				  $student_grades = $subject_obt_grades;
				  
		} else if($row_sub1['sg_id'] == '3') {
			
			  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_sub1['subjectitem_id'], $sem_id, 'R1'); 
			  get_subject_semester_marks($fin_year, $std_id, $section_id, $row_sub1['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
			  if($student_subject_absent == "Y")
			  {
				  $student_grades = "Ab";
			  }
			  else
			  {
				  $student_grades = $subject_obt_marks;
			  }
		}
		else
		{
			$student_grades = '';
		}
	 
	 $tr_date = date('Y-m-d');
	 $row_exist_h = mysqli_fetch_array(mysqli_query($conn, "select * from student_grades where finyear = '$fin_year' and semester_id = '$sem_id' and std_id = '$std_id' and section_id = '$section_id' and student_id = '$row_student[id]' and subjectitem_id = '$row_sub1[subjectitem_id]'  "));
	 if(!$row_exist_h) {
	   			
				$insert_qry = "Insert into student_grades set
								 finyear = '$fin_year',
								 semester_id = '$sem_id',
								 std_id = '$std_id',
								 section_id = '$section_id',
								 student_id = '$row_student[id]',
								 subjectitem_id = '$row_sub1[subjectitem_id]',
								 sg_id = '$row_sub1[sg_id]',
								 group_id = '1',
								 is_major = '$subject_is_major',
								 obt_grade = '$student_grades',
								 tr_date = '$tr_date' ";
				mysqli_query($conn, $insert_qry); 
	    } else {
			
			   $update_qry = "update student_grades set 
								 obt_grade = '$student_grades',
								 tr_date = '$tr_date' where id = '$row_exist_h[id]' ";
				mysqli_query($conn, $update_qry); 
			
		}
  
	 } // get_std_subject_group_wise_for_RC_1
	 
	 //----------------------------------------------------------
	 
	 $student_grades = "";
	  get_std_subject_group_wise_for_RC_2($fin_year, $std_id);
		  while($row_subj2 = mysqli_fetch_array($getstdsubjectgroupwise2)) {
		  
		  
		  if($row_subj2['sg_id'] == '2') {
		  	  
			  get_subject_item_details($row_subj2['subjectitem_id']);
			  get_semester_item_tbl_details_for_RC($fin_year, $std_id, $row_subj2['subjectitem_id'], $sem_id, 'R1'); 
			  get_semester_character_grades($fin_year, $std_id, $section_id, $row_subj2['subjectitem_id'], $sem_id, $semester_item_tbl_id, $row_student['id']);
			
			  $student_grades = $subject_obt_grades;
		  }
		  else
		  {
			  $student_grades = "";
		  }
		
		$tr_date = date('Y-m-d');
		$row_exist_h = mysqli_fetch_array(mysqli_query($conn, "select * from student_grades where finyear = '$fin_year' and semester_id = '$sem_id' and std_id = '$std_id' and section_id = '$section_id' and student_id = '$row_student[id]' and subjectitem_id = '$row_subj2[subjectitem_id]'  "));
	    if(!$row_exist_h) {
				$insert_qry = "Insert into student_grades set
								 finyear = '$fin_year',
								 semester_id = '$sem_id',
								 std_id = '$std_id',
								 section_id = '$section_id',
								 student_id = '$row_student[id]',
								 subjectitem_id = '$row_subj2[subjectitem_id]',
								 sg_id = '$row_subj2[sg_id]',
								 group_id = '2',
								 is_major = '',
								 obt_grade = '$student_grades',
								 tr_date = '$tr_date' ";
				mysqli_query($conn, $insert_qry);
	      } else {
			    $update_qry = "update student_grades set 
								 obt_grade = '$student_grades',
								 tr_date = '$tr_date' where id = '$row_exist_h[id]' ";
				mysqli_query($conn, $update_qry); 
		  }
	  
     }  //while end get_std_subject_group_wise_for_RC_2
	 
}// end while student
                
				$t_date_time = date('Y-m-d H:i:s');
				$insert_qry = "Insert into report_card_status set
								 t_date_time = '$t_date_time',
								 std_id = '$std_id',
								 section_id = '$section_id' ";
				mysqli_query($conn, $insert_qry);

}
?>