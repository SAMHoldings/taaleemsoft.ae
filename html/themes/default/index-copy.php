<?php
get_view_header();
?>
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.''; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Home</h1>
  </div>
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>New Admission</h5>
                          </div>
                          <div class="widget-content nopadding">
                          <?php
						  get_active_application_link();
						  while($row_ac_app = mysqli_fetch_array($getactiveapplicationlink))
						  {
						  ?>
                            <a href="<?php echo WB_URL.'newapplication?token='.$_SESSION['userTokens'].'&q=new&applnk='.$row_ac_app['id'] ?>"><?php echo $row_ac_app['title']; ?></a>
                          <?php
						  }
					      ?>
                          </div>
                        </div>
                      </div>
                    </div>
  				</div>        
</div>
<?php 
get_view_footer();
?>