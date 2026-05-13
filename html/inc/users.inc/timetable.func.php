<?php

function get_student_rank321($finyear, $semester_id, $student_id)
{
	global $student_rank;
	
	$student_rank = '';
	$qry = mysqli_query($conn, "select * from student_marks where finyear = '$finyear' and semester_id = '$semester_id' and student_id = '$student_id' ");
	$row = mysqli_fetch_array($qry);
	if($row)
	{
		$student_rank = $row['rank'];
	}
}

?>