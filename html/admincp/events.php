<?php
require_once("header.php");
require_once("sidebar.php");	
?>

<div class="wrapper">
            <div class="container">
                <div class="row">
                    <?php require_once("sidebar.php"); ?>
                    <!--/.span3-->
                    <div class="span9">
                        <div class="content">
                        
                            <div class="module">
							<div class="module-head">
								<h3>Events <a href="<?php echo WB_URL.$adminPath.'/add_events' ?>" style="float:right" class="btn btn-primary">Add New</a></h3>
							</div>
							<div class="module-body table">
								<table cellpadding="0" cellspacing="0" border="0" class="datatable-1 table table-bordered table-striped	 display" width="100%">
									<thead>
										<tr>
											<th width="120">Sl. No.</th>
											<th>Date</th>
                                            <th>Title</th>
											<th width="25">Edit</th>
                                            <th width="25">Delete</th>
										</tr>
									</thead>
               
                    

                    <?php 
					getEvents();
					$counter = 1;
		 while($row = mysqli_fetch_array( $getevents )) {			
                 echo "<tr>";
                 
				 echo '<td><center>' . $counter . '</td>';
				 echo '<td><center>' . date('d M Y', strtotime($row['t_date'])) . '</td>';
				 echo '<td><center>' . $row['heading'] . '</td>';
				
				
				 ?>
				 <td class="center"><a href="<?php echo WB_URL.$adminPath.'/edit_events/'.$row['id']; ?>"><i class="icon-edit"></i></a></td>
                  <td class="center"><a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'conf/deleteEvents/'.$row['id']; ?>"><i class="icon-remove-sign"></i></a></td>
				
				 <?php
                 echo "</tr>"; 
				 
				 $counter++;
         } 
					
					?>

               </tbody>
									
								</table>
							</div>
						</div>
                        
                        </div>
                    </div>    
                 </div> 
            </div>
</div>


<?php
require_once("footer.php");
?>