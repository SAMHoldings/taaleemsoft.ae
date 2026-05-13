<?php
get_view_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='timetable' && $action_type !=='attendance' && $action_type !=='reportcard' && $action_type !=='homework'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

get_fin_year();

$student_id = $_SESSION['student_id'];
get_student_details($student_id);

get_std_details($std_id);
get_section_details($section_id);

$ref_no = md5(uniqid($student_id, true));
?>


<?php if($action_type == 'timetable') { ?>

<div class="login-dashboard">
<div class="plogin_dashboard frts">
<div class="col-md-3 absl abs2222">
<?php get_parent_sidebar(); ?>
</div>

<div class="col-md-9">
<div class="plogin_right">
<h1>Time Table</h1>
<div class="plogin_data">

      <div class="caption">Class : <?php echo $std_name; ?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Section : <?php echo $section_name; ?></div>	
<div id="table" style="font-size:13px;">
	<div class="header-row row">
    <span class="cell">Day</span>
    <span class="cell">Period 1</span>
    <span class="cell">Period 2</span>
     <span class="cell">Period 3</span>
    <span class="cell">Period 4</span>
    <span class="cell">Period 5</span>
    <span class="cell">Period 6</span>
    <span class="cell">Period 7</span>
    <span class="cell">Period 8</span>
    <span class="cell">Period 9</span>
  </div>
  <div class="row">
    <span class="cell" data-label="">Monday</span>
    <span class="cell" data-label="Period 1">Rhymes E/H</span>
    <span class="cell" data-label="Period 2">English WB</span>
    <span class="cell" data-label="Period 3"></span>
    <span class="cell" data-label="Period 4">RECESS</span>
    <span class="cell" data-label="Period 5">Hindi W</span>
    <span class="cell" data-label="Period 6">Hindi O</span>
    <span class="cell" data-label="Period 7">RECESS</span>
    <span class="cell" data-label="Period 8">EVS UKG</span>
    <span class="cell" data-label="Period 9">Outdoor UKG</span>
  </div>

  <div class="row">
    <span class="cell" data-label="">Tuesday</span>
    <span class="cell" data-label="Period 1">Story E/H</span>
    <span class="cell" data-label="Period 2">Hindi WB</span>
    <span class="cell" data-label="Period 3"></span>
    <span class="cell" data-label="Period 4">RECESS</span>
    <span class="cell" data-label="Period 5">Maths W</span>
    <span class="cell" data-label="Period 6">English O</span>
    <span class="cell" data-label="Period 7">RECESS</span>
    <span class="cell" data-label="Period 8">Computer UKG</span>
    <span class="cell" data-label="Period 9"></span>
  </div>

  <div class="row">
    <span class="cell" data-label="">Wednesday</span>
    <span class="cell" data-label="Period 1">House Assembly Patriootic Song</span>
    <span class="cell" data-label="Period 2">House Assembly Patriootic Song</span>
    <span class="cell" data-label="Period 3">House Assembly Patriootic Song</span>
    <span class="cell" data-label="Period 4">RECESS</span>
    <span class="cell" data-label="Period 5">Activity Sheet on Festival</span>
    <span class="cell" data-label="Period 6">English O</span>
    <span class="cell" data-label="Period 7">RECESS</span>
    <span class="cell" data-label="Period 8">Art & Craft</span>
    <span class="cell" data-label="Period 9">Art & Craft</span>
  </div>

  <div class="row">
    <span class="cell" data-label="">Thursday</span>
    <span class="cell" data-label="Period 1">Rhymes E/H</span>
    <span class="cell" data-label="Period 2">Maths WB</span>
    <span class="cell" data-label="Period 3"></span>
    <span class="cell" data-label="Period 4">RECESS</span>
    <span class="cell" data-label="Period 5">English W</span>
    <span class="cell" data-label="Period 6">Hindi O</span>
    <span class="cell" data-label="Period 7">RECESS</span>
    <span class="cell" data-label="Period 8">Computer UKG</span>
    <span class="cell" data-label="Period 9">Outdoor UKG</span>
  </div>


   <div class="row">
    <span class="cell" data-label="">Friday</span>
    <span class="cell" data-label="Period 1">Story E/H</span>
    <span class="cell" data-label="Period 2">Activity Sheet</span>
    <span class="cell" data-label="Period 3"></span>
    <span class="cell" data-label="Period 4">RECESS</span>
    <span class="cell" data-label="Period 5">Hindi W</span>
    <span class="cell" data-label="Period 6">EVS O</span>
    <span class="cell" data-label="Period 7">RECESS</span>
    <span class="cell" data-label="Period 8">English Written UKG</span>
    <span class="cell" data-label="Period 9">Maths Written UKG</span>
  </div>
  
  
</div>

</div>
</div>
</div>
</div>
</div>
<?php } ?>




<?php if($action_type == 'attendance') { ?>

<div class="login-dashboard frts">
<div class="plogin_dashboard">
<div class="col-md-3 absl abs2222">
<?php get_parent_sidebar(); ?>
</div>

<div class="col-md-9">
<div class="plogin_right">
<h1><i class="fa fa-dashboard"></i> Attendance</h1>
<div class="plogin_data">

      <div class="caption">Admission No. : <?php echo $admission_no; ?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Name : <?php echo $student_name; ?></div>	
<div id="table">
	<div class="header-row row">
    
    <span class="cell">Date</span>
    <span class="cell">In Time</span>
     <span class="cell">Out Time</span>
    <span class="cell">Status</span>
  </div>
  <div class="row">
	
    <span class="cell" data-label="Period 1">01-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
  <div class="row">
	
    <span class="cell" data-label="Period 1">02-JULY-2017</span>
    <span class="cell" data-label="Period 2">-</span>
    <span class="cell" data-label="Period 3">-</span>
    <span class="cell" data-label="Period 4" style="background-color:#FF0; color:#000">Holiday</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">03-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">04-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">05-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
  <div class="row">
	

          <span class="cell" data-label="Period 1">06-JULY-2017</span>
    <span class="cell" data-label="Period 2">-</span>
    <span class="cell" data-label="Period 3">-</span>
    <span class="cell" data-label="Period 4" style="background-color:#F00; color:#000">Absent</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">07-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">08-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">09-JULY-2017</span>
    <span class="cell" data-label="Period 2">-</span>
    <span class="cell" data-label="Period 3">-</span>
    <span class="cell" data-label="Period 4" style="background-color:#FF0; color:#000">Holiday</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">10-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">11-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">12-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">13-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">14-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">15-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">16-JULY-2017</span>
    <span class="cell" data-label="Period 2">-</span>
    <span class="cell" data-label="Period 3">-</span>
    <span class="cell" data-label="Period 4" style="background-color:#FF0; color:#000">Holiday</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">17-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">18-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">19-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
  <div class="row">
	<span class="cell" data-label="Period 1">20-JULY-2017</span>
    <span class="cell" data-label="Period 2">07:50 AM</span>
    <span class="cell" data-label="Period 3">01:40 PM</span>
    <span class="cell" data-label="Period 4" style="background-color:#090; color:#000">Present</span>
  </div>
 
  
  
</div>

</div>
</div>
</div>
</div>
</div>
<?php } ?>


<?php if($action_type == 'reportcard') { ?>

<div class="login-dashboard frts">
<div class="plogin_dashboard">
<div class="col-md-3 absl abs2222">
<?php get_parent_sidebar(); ?>
</div>

<div class="col-md-9">
<div class="plogin_right">
<h1><i class="fa fa-dashboard"></i> Report Card</h1>
<div class="plogin_data">

      <div class="caption">Admission No. : <?php echo $admission_no; ?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Name : <?php echo $student_name; ?></div>	
<div id="table" style="font-size: 13px;">
	<div class="header-row row">
    <span class="cell primary">Subject</span>
    <span class="cell">Max. Marks</span>
    <span class="cell">Min. Marks</span>
    
    <span class="cell">Internal (1st Sem.)</span>
    <span class="cell">Semester (1st Sem.)</span>
    <span class="cell">Total (1st Sem.)</span>
    
    <span class="cell">Internal (2nd Sem.)</span>
    <span class="cell">Semester (2nd Sem.)</span>
    <span class="cell">Total (2nd Sem.)</span>
    
    <span class="cell">Total's Average</span>
    
  </div>
  <div class="row">
	<span class="cell primary" data-label="Subject">English W &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks">100</span>
    <span class="cell" data-label="Min. Marks">40</span>
    
    <span class="cell" data-label="Internal (1st Sem.)">16/30</span>
    <span class="cell" data-label="Semester (1st Sem.)">34/70</span>
    <span class="cell" data-label="Total (1st Sem.)">50</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average">50</span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject">English O &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks">100</span>
    <span class="cell" data-label="Min. Marks">40</span>
    
    <span class="cell" data-label="Internal (1st Sem.)">22/30</span>
    <span class="cell" data-label="Semester (1st Sem.)">36/70</span>
    <span class="cell" data-label="Total (1st Sem.)">58</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average">58</span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject">Hindi W &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks">100</span>
    <span class="cell" data-label="Min. Marks">40</span>
    
    <span class="cell" data-label="Internal (1st Sem.)">18/30</span>
    <span class="cell" data-label="Semester (1st Sem.)">29/70</span>
    <span class="cell" data-label="Total (1st Sem.)">47</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average">47</span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject">Hindi O &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks">100</span>
    <span class="cell" data-label="Min. Marks">40</span>
    
    <span class="cell" data-label="Internal (1st Sem.)">19/30</span>
    <span class="cell" data-label="Semester (1st Sem.)">30/70</span>
    <span class="cell" data-label="Total (1st Sem.)">49</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average">49</span>
  </div>
  
  
  <div class="row">
	<span class="cell primary" data-label="Subject">Maths W &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks">100</span>
    <span class="cell" data-label="Min. Marks">40</span>
    
    <span class="cell" data-label="Internal (1st Sem.)">19/30</span>
    <span class="cell" data-label="Semester (1st Sem.)">34/70</span>
    <span class="cell" data-label="Total (1st Sem.)">53</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average">53</span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject">EVS O &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks">100</span>
    <span class="cell" data-label="Min. Marks">40</span>
    
    <span class="cell" data-label="Internal (1st Sem.)">20/30</span>
    <span class="cell" data-label="Semester (1st Sem.)">32/70</span>
    <span class="cell" data-label="Total (1st Sem.)">52</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average">52</span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject">Rhymes E/H &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks">100</span>
    <span class="cell" data-label="Min. Marks">40</span>
    
    <span class="cell" data-label="Internal (1st Sem.)">22/30</span>
    <span class="cell" data-label="Semester (1st Sem.)">35/70</span>
    <span class="cell" data-label="Total (1st Sem.)">57</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average">57</span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject">Story E/H &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks">100</span>
    <span class="cell" data-label="Min. Marks">40</span>
    
    <span class="cell" data-label="Internal (1st Sem.)">18/30</span>
    <span class="cell" data-label="Semester (1st Sem.)">28/70</span>
    <span class="cell" data-label="Total (1st Sem.)">46</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average">46</span>
  </div>
  
  
  
  <div class="row">
	<span class="cell primary" data-label="Subject"><b>Total </b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks"></span>
    <span class="cell" data-label="Min. Marks"></span>
    
    <span class="cell" data-label="Internal (1st Sem.)"></span>
    <span class="cell" data-label="Semester (1st Sem.)"></span>
    <span class="cell" data-label="Total (1st Sem.)">412</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average">412</span>
  </div>
  
  
  <div class="row">
	<span class="cell primary" data-label="Subject"><b>Rank</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks"></span>
    <span class="cell" data-label="Min. Marks"></span>
    
    <span class="cell" data-label="Internal (1st Sem.)"></span>
    <span class="cell" data-label="Semester (1st Sem.)"></span>
    <span class="cell" data-label="Total (1st Sem.)"></span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average"></span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject"><b></b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks"></span>
    <span class="cell" data-label="Min. Marks"></span>
    
    <span class="cell" data-label="Internal (1st Sem.)"></span>
    <span class="cell" data-label="Semester (1st Sem.)"></span>
    <span class="cell" data-label="Total (1st Sem.)"></span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average"></span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject"><b>ATTENDANCE</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks"></span>
    <span class="cell" data-label="Min. Marks"></span>
    
    <span class="cell" data-label="Internal (1st Sem.)"></span>
    <span class="cell" data-label="Semester (1st Sem.)"></span>
    <span class="cell" data-label="Total (1st Sem.)"></span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average"></span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject">No. of Days Present&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks"></span>
    <span class="cell" data-label="Min. Marks"></span>
    
    <span class="cell" data-label="Internal (1st Sem.)"></span>
    <span class="cell" data-label="Semester (1st Sem.)"></span>
    <span class="cell" data-label="Total (1st Sem.)">101</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average"></span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject">Total no. of Working days &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks"></span>
    <span class="cell" data-label="Min. Marks"></span>
    
    <span class="cell" data-label="Internal (1st Sem.)"></span>
    <span class="cell" data-label="Semester (1st Sem.)"></span>
    <span class="cell" data-label="Total (1st Sem.)">107</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average"></span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject"><b></b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks"></span>
    <span class="cell" data-label="Min. Marks"></span>
    
    <span class="cell" data-label="Internal (1st Sem.)"></span>
    <span class="cell" data-label="Semester (1st Sem.)"></span>
    <span class="cell" data-label="Total (1st Sem.)"></span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average"></span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject"><b>CHARACTER TRAITS</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks"></span>
    <span class="cell" data-label="Min. Marks"></span>
    
    <span class="cell" data-label="Internal (1st Sem.)"></span>
    <span class="cell" data-label="Semester (1st Sem.)"></span>
    <span class="cell" data-label="Total (1st Sem.)"></span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average"></span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject"><b>Moral SC Religion</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks"></span>
    <span class="cell" data-label="Min. Marks"></span>
    
    <span class="cell" data-label="Internal (1st Sem.)"></span>
    <span class="cell" data-label="Semester (1st Sem.)"></span>
    <span class="cell" data-label="Total (1st Sem.)">A</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average"></span>
  </div>
  
   <div class="row">
	<span class="cell primary" data-label="Subject"><b>Personal Qualities</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks"></span>
    <span class="cell" data-label="Min. Marks"></span>
    
    <span class="cell" data-label="Internal (1st Sem.)"></span>
    <span class="cell" data-label="Semester (1st Sem.)"></span>
    <span class="cell" data-label="Total (1st Sem.)">A</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average"></span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject"><b>Emotional Traits</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks"></span>
    <span class="cell" data-label="Min. Marks"></span>
    
    <span class="cell" data-label="Internal (1st Sem.)"></span>
    <span class="cell" data-label="Semester (1st Sem.)"></span>
    <span class="cell" data-label="Total (1st Sem.)">A</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average"></span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject"><b>Study Habits</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks"></span>
    <span class="cell" data-label="Min. Marks"></span>
    
    <span class="cell" data-label="Internal (1st Sem.)"></span>
    <span class="cell" data-label="Semester (1st Sem.)"></span>
    <span class="cell" data-label="Total (1st Sem.)">A</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average"></span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject"><b>Social Qualities</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks"></span>
    <span class="cell" data-label="Min. Marks"></span>
    
    <span class="cell" data-label="Internal (1st Sem.)"></span>
    <span class="cell" data-label="Semester (1st Sem.)"></span>
    <span class="cell" data-label="Total (1st Sem.)">A</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average"></span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject"><b>Responsibility</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks"></span>
    <span class="cell" data-label="Min. Marks"></span>
    
    <span class="cell" data-label="Internal (1st Sem.)"></span>
    <span class="cell" data-label="Semester (1st Sem.)"></span>
    <span class="cell" data-label="Total (1st Sem.)">A</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average"></span>
  </div>
  
  <div class="row">
	<span class="cell primary" data-label="Subject"><b>SUPW</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    <span class="cell" data-label="Max. Marks"></span>
    <span class="cell" data-label="Min. Marks"></span>
    
    <span class="cell" data-label="Internal (1st Sem.)"></span>
    <span class="cell" data-label="Semester (1st Sem.)"></span>
    <span class="cell" data-label="Total (1st Sem.)">A</span>
    
    <span class="cell" data-label="Internal (2nd Sem.)"></span>
    <span class="cell" data-label="Semester (2nd Sem.)"></span>
    <span class="cell" data-label="Total (2nd Sem.)"></span>
    
    <span class="cell" data-label="Total's Average"></span>
  </div>
  
  
</div>

</div>
</div>
</div>
</div>
</div>
<?php } ?>




<?php if($action_type == 'homework') { ?>

<div class="login-dashboard frts">
<div class="plogin_dashboard ">
<div class="col-md-3 absl abs2222">
<?php get_parent_sidebar(); ?>
</div>

<div class="col-md-9">
<div class="plogin_right">
<h1><i class="fa fa-dashboard"></i> Home Work</h1>
<div class="plogin_data">

      <div class="caption">Admission No. : <?php echo $admission_no; ?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Name : <?php echo $student_name; ?></div>	
<div id="table">
	<div class="header-row row">
    
    <span class="cell">Date</span>
    <span class="cell">Title</span>
     <span class="cell">Description</span>
    
  </div>
  
  <div class="row">
    <span class="cell" data-label="Date">01-JULY-2017</span>
    <span class="cell" data-label="Title">Write Story</span>
    <span class="cell" data-label="Description">Write a dialogue in which a journalist interviews someone involved in the story.</span>
  </div>
  
  <div class="row">
    <span class="cell" data-label="Date">02-JULY-2017</span>
    <span class="cell" data-label="Title">Write Story</span>
    <span class="cell" data-label="Description">Write a dialogue in which a journalist interviews someone involved in the story.</span>
  </div>
  
  <div class="row">
    <span class="cell" data-label="Date">03-JULY-2017</span>
    <span class="cell" data-label="Title">Write Story</span>
    <span class="cell" data-label="Description">Write a dialogue in which a journalist interviews someone involved in the story.</span>
  </div>
  
  <div class="row">
    <span class="cell" data-label="Date">04-JULY-2017</span>
    <span class="cell" data-label="Title">Write Story</span>
    <span class="cell" data-label="Description">Write a dialogue in which a journalist interviews someone involved in the story.</span>
  </div>
  
  <div class="row">
    <span class="cell" data-label="Date">05-JULY-2017</span>
    <span class="cell" data-label="Title">Write Story</span>
    <span class="cell" data-label="Description">Write a dialogue in which a journalist interviews someone involved in the story.</span>
  </div>
  
  <div class="row">
    <span class="cell" data-label="Date">06-JULY-2017</span>
    <span class="cell" data-label="Title">Write Story</span>
    <span class="cell" data-label="Description">Write a dialogue in which a journalist interviews someone involved in the story.</span>
  </div>
  
  <div class="row">
    <span class="cell" data-label="Date">07-JULY-2017</span>
    <span class="cell" data-label="Title">Write Story</span>
    <span class="cell" data-label="Description">Write a dialogue in which a journalist interviews someone involved in the story.</span>
  </div>
  
  <div class="row">
    <span class="cell" data-label="Date">08-JULY-2017</span>
    <span class="cell" data-label="Title">Write Story</span>
    <span class="cell" data-label="Description">Write a dialogue in which a journalist interviews someone involved in the story.</span>
  </div>
  
  <div class="row">
    <span class="cell" data-label="Date">09-JULY-2017</span>
    <span class="cell" data-label="Title">Write Story</span>
    <span class="cell" data-label="Description">Write a dialogue in which a journalist interviews someone involved in the story.</span>
  </div>
  
  <div class="row">
    <span class="cell" data-label="Date">10-JULY-2017</span>
    <span class="cell" data-label="Title">Write Story</span>
    <span class="cell" data-label="Description">Write a dialogue in which a journalist interviews someone involved in the story.</span>
  </div>
 
  
  
</div>

</div>
</div>
</div>
</div>
</div>
<?php } ?>

<?php 
get_view_footer();
?>
