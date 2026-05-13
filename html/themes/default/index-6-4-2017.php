<?php
get_view_header();
?>

<!-- ----------------------------------------------------------- */
    START MAIN SLIDER
/* ----------------------------------------------------------- -->

    <div class="banner-container cf">
        <div class="col-md-2 shows">
        <section id="event-section">
            <div class="event">
                <div class="col-md-12">
                    <h1>Notice Board</h1>
                    <p class="margin-bottoms"></p>
                    <div class="sec-1-rightr">
                        <div class="sec-1-right">
                            <div id="horizontalTab">
                                <div id="tab-1" class="product-complete-info">
                                    <ul id="flexiselDemo2">
                                    
							   <?php
                                $count = 0;
                                 $count1 = 1;
                                 $g_count = 0;
                                getNews();
								$g_count = mysqli_num_rows($getnews);
                                while($row_news = mysqli_fetch_array($getnews)) {
                               ?>
                                       
										   <?php if($count == 0 || $count%2 == 0) { ?>
                                            <li>
                                                <div class="team1">
                                                        <div class="event-inner">	
                                                            <div class="event-shadow">
                                              <?php } ?>              
                                                                <h2><?php echo $row_news['heading']; ?></h2>
                                                                <p><?php echo substr($row_news['descr'], 0, 90); ?></p>
                                           <?php if($g_count == $count1 || $count1%2 == 0) { ?>                      
                                                            </div>
                                                        </div>
                                                </div>
                                            </li>
                                            <?php } ?>
                             <?php $count++; $count1++; } ?>
                                        
                                                                            
                                    </ul>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
    </section>
        </div>
        <div class="col-md-8">
            <div id="tcb-banner-carousel" class="carousel slide" data-ride="carousel"> 
            <!-- Wrapper for slides -->
                <div class="carousel-inner">
                     <?php getBanner();
					 $cnt=1;
					 while($row_banner = mysqli_fetch_array($getbanner)) { 
					 $active="";
					 if($cnt==1)
					 {
						 $active="active";
					 }
					 ?>
                     <div class="item <?php echo $active; ?>">
                        <img src="<?php echo WB_UPLOAD_PICS_URL.$row_banner['images']; ?>" alt=" " class="img-responsive">
                    </div>
					<?php $cnt++; } ?>
                    
                </div>
            <!-- Controls --> 
                <a class="left carousel-control" href="#tcb-banner-carousel" data-slide="prev"></a> 
                <a class="right carousel-control" href="#tcb-banner-carousel" data-slide="next"></a> 
            </div>
        </div>
        <div class="col-md-2">
        <section id="event-section">
            <div class="event">
                <div class="col-md-12">
                    <h1>Upcoming Events</h1>
                    <p class="margin-bottoms"></p>
                    <div class="sec-1-rightr">
                        <div class="sec-1-right">
                            <div id="horizontalTab">
                                <div id="tab-1" class="product-complete-info">
                                    <ul id="flexiselDemo1">
                                        
                                        <?php
										 $count = 0;
										 $count1 = 1;
										 $g_count = 0;
										getUpcomingEvents();
										$g_count = mysqli_num_rows($getupcomingevents);
										while($row_events = mysqli_fetch_array($getupcomingevents)) {
									   ?>
                                       
										   <?php if($count == 0 || $count%2 == 0) { ?>
                                            <li>
                                            <div class="team1">
                                                	<div class="event-inner">	
                                                        <div class="event-shadow">
                                           <?php } ?>             
                                                            <div class="dp-upcoming-calendar">
                                                                <div class="dp-upcoming-calendar-background" style="background-color: #3366CC"></div>
                                                                <div class="dp-upcoming-text-month"><?php echo date('M', strtotime($row_events['t_date'])); ?></div>
                                                                <div class="dp-upcoming-text-day" style="color: #3366CC"><?php echo date('d', strtotime($row_events['t_date'])); ?></div>
                                                       		</div>
                                                            <h2><?php echo $row_events['heading']; ?></h2>
                                                                <p><?php echo substr($row_events['descr'], 0, 90); ?></p>
                                          <?php if($g_count == $count1 || $count1%2 == 0) { ?>                       
                                                        </div>
                                                    </div>
                                            </div>
                                          </li>
                                         <?php } ?> 
                                      <?php $count++; $count1++; } ?>
                                        <li>
                                            <div class="team1">
                                                	<div class="event-inner">	
                                                        <div class="event-shadow">
                                                        <div class="dp-upcoming-calendar">
                                                            <div class="dp-upcoming-calendar-background" style="background-color: #3366CC"></div>
                                                            <div class="dp-upcoming-text-month">Feb</div>
                                                            <div class="dp-upcoming-text-day" style="color: #3366CC">24</div>
                                                        	</div>
                                                            <h2>Upcoming Event4</h2>
                                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit nullam feugiat .</p>
                                                            <!--<a class="read" href="#">View Details <i class="fa fa-long-arrow-right"></i></a>-->
                                                            <div class="dp-upcoming-calendar">
                                                            <div class="dp-upcoming-calendar-background" style="background-color: #3366CC"></div>
                                                            <div class="dp-upcoming-text-month">Feb</div>
                                                            <div class="dp-upcoming-text-day" style="color: #3366CC">24</div>
                                                        	</div>
                                                            <h2>Upcoming Event5</h2>
                                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit nullam feugiat .</p>
                                                        </div>
                                                    </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="team1">
                                                	<div class="event-inner">	
                                                        <div class="event-shadow">
                                                        <div class="dp-upcoming-calendar">
                                                            <div class="dp-upcoming-calendar-background" style="background-color: #3366CC"></div>
                                                            <div class="dp-upcoming-text-month">Feb</div>
                                                            <div class="dp-upcoming-text-day" style="color: #3366CC">24</div>
                                               	      </div>
                                                            <h2>Upcoming Event7</h2>
                                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit nullam feugiat .</p>
                                                            <!--<a class="read" href="#">View Details <i class="fa fa-long-arrow-right"></i></a>-->
                                                          <div class="dp-upcoming-calendar">
                                                            <div class="dp-upcoming-calendar-background" style="background-color: #3366CC"></div>
                                                            <div class="dp-upcoming-text-month">Feb</div>
                                                            <div class="dp-upcoming-text-day" style="color: #3366CC">24</div>
                                                        	</div>
                                                        <h2>Upcoming Event8</h2>
                                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit nullam feugiat .</p>
                                                        </div>
                                                    </div>
                                            </div>
                                        </li>                                    
                                    </ul>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
    </section>
        </div>
<div class="col-md-2 hides">
        <section id="event-section">
            <div class="event">
                <div class="col-md-12">
                    <h1>Latest News</h1>
                    <p class="margin-bottoms"></p>
                    <div class="sec-1-rightr">
                        <div class="sec-1-right">
                            <div id="horizontalTab">
                                <div id="tab-1" class="product-complete-info">
                                    <ul id="flexiselDemo3">
                                    
							   <?php
                                $count = 0;
                                 $count1 = 1;
                                 $g_count = 0;
                                getNews();
								$g_count = mysqli_num_rows($getnews);
                                while($row_news = mysqli_fetch_array($getnews)) {
                               ?>
                                       
										   <?php if($count == 0 || $count%2 == 0) { ?>
                                            <li>
                                                <div class="team1">
                                                        <div class="event-inner">	
                                                            <div class="event-shadow">
                                              <?php } ?>              
                                                                <h2><?php echo $row_news['heading']; ?></h2>
                                                                <p><?php echo substr($row_news['descr'], 0, 90); ?></p>
                                           <?php if($g_count == $count1 || $count1%2 == 0) { ?>                      
                                                            </div>
                                                        </div>
                                                </div>
                                            </li>
                                            <?php } ?>
                             <?php $count++; $count1++; } ?>
                                        
                                                                            
                                    </ul>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
    </section>
        </div>
    </div>

<!-- ----------------------------------------------------------- */
    END MAIN SLIDER
/* ----------------------------------------------------------- -->




<!-- ----------------------------------------------------------- */
    START PRINCIPLE SECTION
/* ----------------------------------------------------------- -->

    <div class="principle-section cf">
        <div class="container">
            <div class="principle">
                <div class="col-md-12">
                    <?php getPostDetails(1); ?>
                    <h1><?php echo $post_heading; ?></h1>
                    <p class="margin-bottom"><?php echo $post_content; ?></p>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="col-md-12">
                            <div class="principle-connect">
                            <?php getPostDetails(2); ?>
                                <img src="<?php echo WB_UPLOAD_PICS_URL.''.$post_images; ?>" alt=" " class="img-responsive">
                                    <div class="principle-social">
                                        <span><?php echo $post_heading; ?></span>
                                        <p><?php echo $post_heading; ?></p>
                                        <a href="#"><i class="fa fa-facebook"></i></a>
                                        <a href="#"><i class="fa fa-twitter"></i></a>
                                        <a href="#"><i class="fa fa-google-plus"></i></a>
                                    </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="white">
                                <h2><?php echo $post_heading; ?></h2>
                                <p><?php echo $post_content; ?></p>
                                <p><a href="#">Read More <i class="fa fa-long-arrow-right"></i></a></p>
                            </div>
                        </div>
                    </div>
                            
                    <div class="col-md-4">
                        <div class="col-md-12">
                            <div class="principle-connect">
                            <?php getPostDetails(3); ?>
                                <img src="<?php echo WB_UPLOAD_PICS_URL.''.$post_images; ?>" alt=" " class="img-responsive">
                                    <div class="principle-social">
                                        <span><?php echo $post_heading; ?></span>
                                        <p><?php echo $post_heading; ?></p>
                                        <a href="#"><i class="fa fa-facebook"></i></a>
                                        <a href="#"><i class="fa fa-twitter"></i></a>
                                        <a href="#"><i class="fa fa-google-plus"></i></a>
                                    </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="white">
                                <h2><?php echo $post_heading; ?></h2>
                                <p><?php echo $post_content; ?></p>
                                <p><a href="#">Read More <i class="fa fa-long-arrow-right"></i></a></p>
                            </div>
                        </div>
                    </div>
                
                    <div class="col-md-4">
                        <div class="col-md-12">
                            <div class="principle-connect">
                            <?php getPostDetails(4); ?>
                                <img src="<?php echo WB_UPLOAD_PICS_URL.''.$post_images; ?>" alt=" " class="img-responsive">
                                    <div class="principle-social">
                                        <span><?php echo $post_heading; ?></span>
                                        <p><?php echo $post_heading; ?></p>
                                        <a href="#"><i class="fa fa-facebook"></i></a>
                                        <a href="#"><i class="fa fa-twitter"></i></a>
                                        <a href="#"><i class="fa fa-google-plus"></i></a>
                                    </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="white">
                                <h2><?php echo $post_heading; ?></h2>
                                <p><?php echo $post_content; ?></p>
                                <p><a href="#">Read More <i class="fa fa-long-arrow-right"></i></a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


<!-- ----------------------------------------------------------- */
    END WELCOME SECTION
/* ----------------------------------------------------------- -->


<!-- ----------------------------------------------------------- */
    START FEATURE SECTION
/* ----------------------------------------------------------- -->
<section id="feature" >
        <div class="container">
           <div class="center">
            <?php getPostDetails(5); ?>
           	<h1><?php echo $post_heading; ?></h1>
            <div class="row">
                <div class="features">
                    <div class="col-md-4 col-sm-6 wow fadeInDown" data-wow-duration="1000ms" data-wow-delay="600ms">
                        <div class="feature-wrap">
                            <i class="fa fa-star"></i>
                            <?php getPostDetails(6); ?>
                            <h2><?php echo $post_heading; ?></h2>
                            <h3><?php echo $post_content; ?></h3>
                        </div>
                    </div><!--/.col-md-4-->

                    <div class="col-md-4 col-sm-6 wow fadeInDown" data-wow-duration="1000ms" data-wow-delay="600ms">
                        <div class="feature-wrap">
                            <i class="fa fa-male"></i>
                            <?php getPostDetails(7); ?>
                            <h2><?php echo $post_heading; ?></h2>
                            <h3><?php echo $post_content; ?></h3>
                        </div>
                    </div><!--/.col-md-4-->

                    <div class="col-md-4 col-sm-6 wow fadeInDown" data-wow-duration="1000ms" data-wow-delay="600ms">
                        <div class="feature-wrap">
                            <i class="fa fa-globe"></i>
                            <?php getPostDetails(8); ?>
                            <h2><?php echo $post_heading; ?></h2>
                            <h3><?php echo $post_content; ?></h3>
                        </div>
                    </div><!--/.col-md-4-->
                
                    <div class="col-md-4 col-sm-6 wow fadeInDown" data-wow-duration="1000ms" data-wow-delay="600ms">
                        <div class="feature-wrap">
                            <i class="fa fa-cutlery"></i>
                            <?php getPostDetails(9); ?>
                            <h2><?php echo $post_heading; ?></h2>
                            <h3><?php echo $post_content; ?></h3>
                        </div>
                    </div><!--/.col-md-4-->
                    
                    <div class="col-md-4 col-sm-6 wow fadeInDown" data-wow-duration="1000ms" data-wow-delay="600ms">
                        <div class="feature-wrap">
                            <i class="fa fa-star-o"></i>
                            <?php getPostDetails(10); ?>
                            <h2><?php echo $post_heading; ?></h2>
                            <h3><?php echo $post_content; ?></h3>
                        </div>
                    </div><!--/.col-md-4-->
                    
                    <div class="col-md-4 col-sm-6 wow fadeInDown" data-wow-duration="1000ms" data-wow-delay="600ms">
                        <div class="feature-wrap">
                            <i class="fa fa-lightbulb-o"></i>
                            <?php getPostDetails(11); ?>
                            <h2><?php echo $post_heading; ?></h2>
                            <h3><?php echo $post_content; ?></h3>
                        </div>
                    </div><!--/.col-md-4-->
				</div>
               </div><!--/.services-->
            </div><!--/.row-->    
        </div><!--/.container-->
    </section>
<!-- ----------------------------------------------------------- */
    END FEATURE SECTION
/* ----------------------------------------------------------- -->


<!-- ----------------------------------------------------------- */
    WHY OUR SCHOOL SECTION
/* ----------------------------------------------------------- -->

    <section id="why-us-section">
        <div class="container">
            <div class="why-us">
                <?php getPostDetails(12); ?>
                <h2><?php echo $post_heading; ?></h2>
                <p class="margin-bottom"><?php echo $post_content; ?></p>
            	<div class="col-md-4">
                     <?php getPostDetails(13); ?>
                	<img src="<?php echo WB_UPLOAD_PICS_URL.''.$post_images; ?>" alt=" " class="img-responsive">
                    <div class="why-shadow">
                        <h1><?php echo $post_heading; ?></h1>
                        <p><?php echo $post_content; ?></p>
                        <!--<a class="read" href="#">Read More <i class="fa fa-long-arrow-right"></i></a>-->
                    </div>
                </div><!--/.col-md-4-->
                
                <div class="col-md-4">
                     <?php getPostDetails(14); ?>
                	<img src="<?php echo WB_UPLOAD_PICS_URL.''.$post_images; ?>" alt=" " class="img-responsive">
                    <div class="why-shadow">
                        <h1><?php echo $post_heading; ?></h1>
                        <p><?php echo $post_content; ?></p>
                        <!--<a class="read" href="#">Read More <i class="fa fa-long-arrow-right"></i></a>-->
                    </div>
                </div><!--/.col-md-4-->
                
                <div class="col-md-4">
                     <?php getPostDetails(15); ?>
                	<img src="<?php echo WB_UPLOAD_PICS_URL.''.$post_images; ?>" alt=" " class="img-responsive">
                    <div class="why-shadow">
                        <h1><?php echo $post_heading; ?></h1>
                        <p><?php echo $post_content; ?></p>
                        <!--<a class="read" href="#">Read More <i class="fa fa-long-arrow-right"></i></a>-->
                    </div>
                </div><!--/.col-md-4-->
            </div>
		</div><!--/.container-->
    </section>



<!-- ----------------------------------------------------------- */
    END WHY OUR SCHOOL SECTION
/* ----------------------------------------------------------- -->







<!-- ----------------------------------------------------------- */
    START WELCOME SECTION
/* ----------------------------------------------------------- -->


	<!--<section id="welcome-section">
        <div class="container">
            <div class="welcome">
            	<h1>We work hard to prepare every student <br>for the adult life.</h1>
                <a href="#">Read More</a>
            </div>	
		</div>
	</section> -->       



<!-- ----------------------------------------------------------- */
    END WELCOME SECTION
/* ----------------------------------------------------------- -->







<!-- ----------------------------------------------------------- */
    TEACHER SECTION
/* ----------------------------------------------------------- -->

    <section id="teacher-section">
        <div class="container">
            <div class="teacher">
                <div class="col-md-12">
                     <?php getPostDetails(16); ?>
                    <h1><?php echo $post_heading; ?></h1>
                    <p class="margin-bottom"><?php echo $post_content; ?></p>
                    
                    <?php getTeacher_4();
					 while($row_teacher = mysqli_fetch_array($getteacher)) { 
					 
					 ?>
                    
                    <div class="sec-1-rightr">
                        <div class="sec-1-right">
                            <div id="horizontalTab">
                                <div id="tab-1" class="product-complete-info">
                                    <ul id="flexiselDemo4">
                                    
							   <?php
                                $count = 0;
                                 $count1 = 1;
                                 $g_count = 0;
                                getteacher();
								$g_count = mysqli_num_rows($getteacher);
                                while($row_teacher= mysqli_fetch_array($getteacher)) {
                               ?>
                                       
										   <?php if($count == 0 || $count%2 == 0) { ?>
                                            <li>
                                                <?php if(!empty($row_teacher['images'])) { ?>
                        <img src="<?php echo WB_UPLOAD_PICS_URL.$row_teacher['images']; ?>" alt=" " class="img-responsive">
                      <?php } else { ?>  
                         <img width="278" height="278" src="<?php echo WB_UPLOAD_PICS_URL.'no_image.jpg'; ?>" alt=" " class="img-responsive">
                      <?php } ?>
                        <div class="tech">
                        	<i class="fa fa-caret-up"></i>
                            <h2><?php echo $row_teacher['name']; ?></h2>
                            <p><?php echo $row_teacher['designation']; ?></p>   
                        </div> 
                        <div class="social">                   
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-google-plus"></i></a>
                        </div>
                                            </li>
                                            <?php } ?>
                             <?php $cnt++; } ?>
                                        
                                                                            
                                    </ul>
                                </div>
                            </div>
                        </div> 
                    </div>
                    
                    
                    <?php } ?>
                    
                    
                    <!--/.col-md-3-->
                    
                </div>
            </div>
		</div><!--/.container-->
    </section>

<!-- ----------------------------------------------------------- */
    END TEACHER SECTION
/* ----------------------------------------------------------- -->

<?php 
get_view_footer();
?>