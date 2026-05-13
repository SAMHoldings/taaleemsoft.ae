<?php
get_index_header();
?>
<script src="http://code.jquery.com/jquery-1.5.js"></script>
    <script>
      function countChar(val) {
        var len = val.value.length;
        if (len >= 160) {
          val.value = val.value.substring(0, 160);
        } else {
          $('#word_left').text(159 - len);
        }
      };
    </script>

  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>datepicker/jquery-ui.css">
  <script src="<?php echo WB_STYLE_URL; ?>datepicker/jquery-1.10.2.js"></script>
  <script src="<?php echo WB_STYLE_URL; ?>datepicker/jquery-ui.js"></script>
  <script>
  $(function() {
    $("#datepicker").datepicker();
	$("#datepicker1").datepicker();
  });
  </script>

<div class="wrapper">
            <div class="container">
                <div class="row">
                    <?php get_index_sidebar(); ?>
                    <!--/.span3-->
                    <div class="span9">
                        <div class="content">
                        
                        <?php if($action_type == 'view') { ?>
						<div class="module">
							<div class="module-head">
								<h3>Send SMS</h3>
							</div>
                            <div class="module-body">
                            <?php
							$search = ''; $from_date = ''; $to_date = ''; $status = ''; $search_on = ''; $filter = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['from']))
										{
											$from_date = $_GET['from'];
										}
										if(isset($_GET['to']))
										{
											$to_date = $_GET['to'];
										}
										if(isset($_GET['status']))
										{
											$status = $_GET['status'];
										}
										if(isset($_GET['search_on']))
										{
											$search_on = $_GET['search_on'];
										}
										if(isset($_GET['filter']))
										{
											$filter = $_GET['filter'];
										}
									}
							?>
                            <form name="filter_from" method="get" action="<?php echo WB_URL.'send_bulksms' ?>">
                                   <input type="hidden" name="q" value="view" />
                                   From : <input type="text" id="datepicker" name="from" class="span2" value="<?php if($from_date) { echo $from_date; } else { echo date('m/d/Y', strtotime("-60 days")); } ?>" />
                                   To : <input type="text" id="datepicker1" name="to" class="span2" value="<?php if($to_date) { echo $to_date; } else { echo date('m/d/Y'); } ?>" />
                                   <br/>
                                   Status :
                            	   <select name="status" style="width:160px;">
                                          <option value="All" <?php if(isset($_GET['status']) && $_GET['status'] == "All") { echo 'selected="selected"'; } ?> >All</option>
                                          <option value="Unpaid" <?php if(isset($_GET['status']) && $_GET['status'] == "Unpaid") { echo 'selected="selected"'; } ?>>Unpaid</option>
                                          <option value="Paid" <?php if(isset($_GET['status']) && $_GET['status'] == "Paid") { echo 'selected="selected"'; } ?>>Paid</option>
                                          <option value="Part Paid" <?php if(isset($_GET['status']) && $_GET['status'] == "Part Paid") { echo 'selected="selected"'; } ?>>Part Paid</option>
                                   </select>
                                   Search by : 
                                   <select name="search_on" style="width:160px;">
                                          <option value="All" <?php if(isset($_GET['search_on']) && $_GET['search_on'] == "All") { echo 'selected="selected"'; } ?>>All</option>
                                          <option value="v.village_name" <?php if(isset($_GET['search_on']) && $_GET['search_on'] == "v.village_name") { echo 'selected="selected"'; } ?>>Village</option>
                                          <option value="t.tola_name" <?php if(isset($_GET['search_on']) && $_GET['search_on'] == "t.tola_name") { echo 'selected="selected"'; } ?>>Tola</option>
                                          <option value="d.book_no" <?php if(isset($_GET['search_on']) && $_GET['search_on'] == "d.book_no") { echo 'selected="selected"'; } ?>>Book No</option> 
                                          <option value="d.raseed_no" <?php if(isset($_GET['search_on']) && $_GET['search_on'] == "d.raseed_no") { echo 'selected="selected"'; } ?>>Raseed No</option>
                                          <option value="d.bhog_coupon_no" <?php if(isset($_GET['search_on']) && $_GET['search_on'] == "d.bhog_coupon_no") { echo 'selected="selected"'; } ?>>Bhog Coupon No</option>
                                          <option value="d.name" <?php if(isset($_GET['search_on']) && $_GET['search_on'] == "d.name") { echo 'selected="selected"'; } ?>>Name</option>
                                          <option value="d.phone" <?php if(isset($_GET['search_on']) && $_GET['search_on'] == "d.phone") { echo 'selected="selected"'; } ?>>Phone No</option>
                                          
                                   </select>
                                   Filter : 
                                   <input type="text" name="filter" size="30" value="<?php if(isset($_GET['filter'])) { echo $_GET['filter']; } ?>" />
                                   
                                   <input type="submit" class="btn btn-primary" name="search" value="Search" />
                            </form>
                            
                            <form name="filter_from" method="post" action="<?php echo WB_URL.'users/manageSms/' ?>">
                             <input type="hidden" name="action" value="sendsms">
                                   <div class="control-group">
											<label class="control-label" for="basicinput">Message :</label>
											<div class="controls">
												<textarea class="span6" rows="4" name="msg" id="mesg" onkeyup="countChar(this)" required></textarea>
                                                <br/>
                                               
                                               <span style="font-family:Verdana, Geneva, sans-serif; font-weight:bold; color:#009F00">Words Left : <span id="word_left"> </span></span>
                                                
											</div>
										</div>
                                        
										<div class="control-group">
											<div class="controls">
												<button type="submit" class="btn">Send SMS</button>
											</div>
										</div>
                           
                            
                            </div>
							<div class="module-body table">
								<table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered table-condensed" width="100%">
									<thead>
										<tr>
											<th>Sl. No.</th>
											
                                            <th>Name</th>
                                            <th>Village - Tola</th>
                                            <th>Phone</th>
                                            
										</tr>
									</thead>
                                    
									<tbody>
                                          <?php 
										  
									
									$num_rec_per_page=20;
									if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; }; 
									$start_from = ($page-1) * $num_rec_per_page;

									search_donation_sms($search, $from_date, $to_date, $status, $search_on, $filter, $start_from, $num_rec_per_page, $page);
									
									// echo $cprint; 
									if($page == 1)
									{
										$count = 1; 
									}
									else
									{
										$pcnt = $page - 1;
										$count = ($pcnt * $num_rec_per_page) + 1; 
									}
									
									
									while($row = mysqli_fetch_array($searchdonation)) { 
									
								 ?>
										<tr class="even gradeX">
											<td><?php echo $count; ?></td>
                                            <input type="hidden" name="donationid[]" value="<?php echo $row['phone']; ?>" />
                                            <input type="hidden" name="donationid2[]" value="<?php echo $row['phone2']; ?>" />
                                              <td><?php echo $row['name']; ?></td>
                                             <?php if($row['donation_by'] == 'Outer') { ?>
                                            <td><?php echo $row['address']; ?></td>
                                            <?php } else { ?>
                                            <td><?php echo $row['village_name']; ?> - <?php echo $row['tola_name']; ?></td>
                                            <?php } ?>
                                            
                                            
                                            <td><?php echo $row['phone']; ?> <?php if(!empty($row['phone2'])) { ?>, <?php echo $row['phone2']; ?><?php } ?>

										</tr>
                                    <?php $count++; } ?> 
									</tbody>
									
								</table>
							</div>
                             </form>
                            
						</div><!--/.module-->
                        <?php } ?>
                        
					<br />
						
					</div>
                        <!--/.content-->
                    </div>
                    <!--/.span9-->
                </div>
            </div>
            <!--/.container-->
        </div>
        


<?php
get_index_footer();
?>