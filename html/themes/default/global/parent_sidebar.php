<div class="plogin_left_menu parrents">
<h1><i class="fa fa-dashboard"></i> Student Corner</h1>


<ul class="nav navbar-nav">
<li><a class="hvr-bounce-to-right" href="<?php echo WB_URL; ?>parent_dashboard?q=view&token=<?php echo $_SESSION['parentTokens'] ?>"> <i style="margin-right:5px;" class="fa fa-dashboard"></i> Dashboard</a></li>
<li><a class="hvr-bounce-to-right" href="<?php echo WB_URL; ?>parent_feepayment?q=payment&token=<?php echo $_SESSION['parentTokens'] ?>"> <i style="margin-right:5px;" class="fa fa-credit-card"></i> Pay Fee</a></li>
<li><a class="hvr-bounce-to-right" href="<?php echo WB_URL; ?>parent_pmthistory?q=view&token=<?php echo $_SESSION['parentTokens'] ?>"> <i style="margin-right:5px;" class="fa fa-cog"></i> Payment History</a></li>

<li><a class="hvr-bounce-to-right" href="<?php echo WB_URL; ?>parent_view?q=timetable&token=<?php echo $_SESSION['parentTokens'] ?>"> <i style="margin-right:5px;" class="fa fa-clock-o"></i> Time Table</a></li>
<li><a class="hvr-bounce-to-right" href="<?php echo WB_URL; ?>parent_view?q=attendance&token=<?php echo $_SESSION['parentTokens'] ?>"> <i style="margin-right:5px;" class="fa fa-file-text"></i> Attendance</a></li>
<li><a class="hvr-bounce-to-right" href="<?php echo WB_URL; ?>parent_view?q=reportcard&token=<?php echo $_SESSION['parentTokens'] ?>"> <i style="margin-right:5px;" class="fa fa-book"></i> Report Card</a></li>
<li><a class="hvr-bounce-to-right" href="<?php echo WB_URL; ?>parent_view?q=homework&token=<?php echo $_SESSION['parentTokens'] ?>"> <i style="margin-right:5px;" class="fa fa-home"></i> Home Work</a></li>
<li><a class="hvr-bounce-to-right" href="<?php echo WB_URL; ?>logout"> <i style="margin-right:5px; padding-left:3px;" class="fa fa-user"></i> Logout</a></li>


</ul>

</div>