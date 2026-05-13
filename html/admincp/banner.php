<?php
require_once("header.php");
?>



	<style>

	/*
	Max width before this PARTICULAR table gets nasty
	This query will take effect for any screen smaller than 760px
	and also iPads specifically.
	*/
	@media
	only screen and (max-width: 991px),
	(min-device-width: 768px) and (max-device-width: 1024px)  {

		/* Force table to not be like tables anymore */
		table, thead, tbody, th, td, tr {
			display: block;
		}

		/* Hide table headers (but not display: none;, for accessibility) */
		thead tr {
			position: absolute;
			top: -9999px;
			left: -9999px;
		}

		tr { border: 1px solid #ccc; }

		td {
			/* Behave  like a "row" */
			border: none;
			border-bottom: 1px solid #eee;
			position: relative;
			padding-left: 50% !important;
		}

		td:before {
			/* Now like a table header */
			position: absolute;
			/* Top/left values mimic padding */
			top: 6px;
			left: 6px;
			width: 45%;
			padding-right: 10px;
			white-space: nowrap;
		}
		.dataTables_wrapper .table-bordered
		{
			float:left;
			width:100%;
			}
		.dataTables_wrapper .table-bordered
		{
			float:left;
			width:100%;
			}
		.dataTables_wrapper>div+div
		{
			float:left;
			width:100%;
			margin:0;
			padding:10px 15px;
		}
		.dataTables_wrapper>div
		{
			float:left;
			width:100%;
			margin:0;
			padding:10px 15px;
		}
		.footer .container{
			text-align:center !important;
			}
         .span3 {
            width: 100%;
			margin-left:0;
		 }
		 .span9
		 {
            width: 100%;
			margin-left:0;
		 }

		/*
		Label the data
		*/
		td:nth-of-type(1):before { content: "Sl. No."; }
		td:nth-of-type(2):before { content: "Title"; }
		td:nth-of-type(3):before { content: "Images"; }
		td:nth-of-type(4):before { content: "Edit"; }
		td:nth-of-type(5):before { content: "Delete"; }
	}

	/* Smartphones (portrait and landscape) ----------- */
	@media only screen
	and (min-device-width : 320px)
	and (max-device-width : 480px) {
		body {
			padding: 0;
			margin: 0;
			width: 320px; }
		}

	/* iPads (portrait and landscape) ----------- */
	@media only screen and (min-device-width: 768px) and (max-device-width: 1024px) {
		body {
			width: 495px;
		}
	}


	</style>




<div class="content-wrapper">
            
                    <?php require_once("sidebar.php"); ?>
                    <!--/.span3-->
                    <div class="span9">
                        <div class="content">
                        
                            <div class="module">
							<div class="module-head">
								<h3>Banner <a href="<?php echo WB_URL.$adminPath.'/add_banner' ?>" style="float:right" class="btn btn-primary">Add New</a></h3>
							</div>
							<div class="module-body table">
								<table cellpadding="0" cellspacing="0" border="0" class="datatable-1 table table-bordered table-striped	 display" width="100%">
									<thead>
										<tr>
											<th width="120">Sl. No.</th>
											<th>Title</th>
                                            <th>Images</th>
											<th width="25">Edit</th>
                                            <th width="25">Delete</th>
										</tr>
									</thead>
                                    
									<tbody>
                                    <?php getBannerall();
									$count = 1; 
									while($row = mysqli_fetch_array($getbanner)) { ?>
										<tr class="even gradeX">
											<td><?php echo $count; ?></td>
											<td><?php echo $row['heading']; ?></td>
                                            <td><img src="<?php echo WB_UPLOAD_PICS_URL.$row['images']; ?>" alt="Smiley face" height="150" width="300"/></td>
											<td class="center"><a href="<?php echo WB_URL.$adminPath.'/edit_banner/'.$row['id']; ?>"><i class="icon-edit"></i></a></td>
                                            <td class="center"><a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'conf/deleteBanner/'.$row['id']; ?>"><i class="icon-remove-sign"></i></a></td>
										</tr>
                                    <?php $count++; } ?>    
									</tbody>
									
								</table>
							</div>
						</div>
                        
                        </div>
                    </div>    

</div>




<?php
require_once("footer.php");
?>