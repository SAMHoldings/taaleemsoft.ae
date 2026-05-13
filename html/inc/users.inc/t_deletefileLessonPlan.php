<?php
isTeacherLoggedIn();
$from_url = $_SERVER['HTTP_REFERER'];
$action = $ACTION[2];
$id = $ACTION[3];
$file = $ACTION[4];

$q1 = "select * from lesson_plan where id = '$id' ";
$r1 = mysqli_query($conn, $q1) or die(mysqli_error($conn));
$a1 = mysqli_fetch_array($r1);

$path = WB_INC_BASE."images/lessonplan/";

if($action == "learning_outcome")
{
    if($file == $a1['learning_outcome'])
    {
    	//delete the file
    	unlink($path."$file");
    
    	$q2 = "update lesson_plan set learning_outcome = '' where id = '$id' ";
    	mysqli_query($conn, $q2) or die(mysqli_error($conn));
    }
}

if($action == "teaching_aids")
{
    if($file == $a1['teaching_aids'])
    {
    	//delete the file
    	unlink($path."$file");
    
    	$q2 = "update lesson_plan set teaching_aids = '' where id = '$id' ";
    	mysqli_query($conn, $q2) or die(mysqli_error($conn));
    }
}

if($action == "mi_activity")
{
    if($file == $a1['mi_activity'])
    {
    	//delete the file
    	unlink($path."$file");
    
    	$q2 = "update lesson_plan set mi_activity = '' where id = '$id' ";
    	mysqli_query($conn, $q2) or die(mysqli_error($conn));
    }
}

if($action == "class_work")
{
    if($file == $a1['class_work'])
    {
    	//delete the file
    	unlink($path."$file");
    
    	$q2 = "update lesson_plan set class_work = '' where id = '$id' ";
    	mysqli_query($conn, $q2) or die(mysqli_error($conn));
    }
}

if($action == "home_work")
{
    if($file == $a1['home_work'])
    {
    	//delete the file
    	unlink($path."$file");
    
    	$q2 = "update lesson_plan set home_work = '' where id = '$id' ";
    	mysqli_query($conn, $q2) or die(mysqli_error($conn));
    }
}

if($action == "assignment_1")
{
    if($file == $a1['assignment_1'])
    {
    	//delete the file
    	unlink($path."$file");
    
    	$q2 = "update lesson_plan set assignment_1 = '' where id = '$id' ";
    	mysqli_query($conn, $q2) or die(mysqli_error($conn));
    }
}

if($action == "assignment_2")
{
    if($file == $a1['assignment_2'])
    {
    	//delete the file
    	unlink($path."$file");
    
    	$q2 = "update lesson_plan set assignment_2 = '' where id = '$id' ";
    	mysqli_query($conn, $q2) or die(mysqli_error($conn));
    }
}

header ('location:'.$from_url.'');
exit();
?>