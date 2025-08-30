
<?php
session_start();
include('include/config.php');
if(strlen($_SESSION['alogin'])==0)
	{	
header('location:index.php');
}
else{

// Export to CSV functionality
if (isset($_GET['export']) && $_GET['export'] === 'allcsv') {
    $fdate = $_GET['fromdate'] ?? null;
    $tdate = $_GET['todate'] ?? null;

    if ($fdate && $tdate) {
        // Query complaints between dates
        $query = mysqli_query($con, "SELECT tblcomplaints.complaintNumber, users.fullName as name, tblcomplaints.regDate, tblcomplaints.status FROM tblcomplaints JOIN users ON users.id=tblcomplaints.userId WHERE date(tblcomplaints.regDate) BETWEEN '$fdate' AND '$tdate'");

        // Set headers to force download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=complaints_' . date('Ymd') . '.csv');

        $output = fopen('php://output', 'w');

        // Output column headings
        fputcsv($output, array('Complaint No', 'Complainant Name', 'Reg Date', 'Status'));

        // Output rows
        while ($row = mysqli_fetch_assoc($query)) {
            fputcsv($output, $row);
        }

        fclose($output);
        exit();
    } else {
        // If dates not set, redirect back to report page without export
        header('Location: bwdates-report.php');
        exit();
    }
}

date_default_timezone_set('Asia/Kolkata');// change according timezone
$currentTime = date( 'd-m-Y h:i:s A', time () );


?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin| In process Complaints</title>
	<link type="text/css" href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link type="text/css" href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
	<link type="text/css" href="css/theme.css" rel="stylesheet">
	<link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
	<link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600' rel='stylesheet'>
	
</head>
<body>
<?php include('include/header.php');?>

	<div class="wrapper">
		<div class="container">
			<div class="row">
<?php include('include/sidebar.php');?>				
			<div class="span9">
					<div class="content">

	<div class="module">
		<?php
$fdate=$_POST['fromdate'] ?? $_GET['fromdate'] ?? null;
$tdate=$_POST['todate'] ?? $_GET['todate'] ?? null;
		?>
							<div class="module-head">
								<h2 align="center">Between Dates Report from <?php echo $new_Date = $fdate ? date("d-m-Y", strtotime($fdate)) : 'N/A';?> to <?php echo $new_Date = $tdate ? date("d-m-Y", strtotime($tdate)) : 'N/A';?></h2>
							</div>
							<div class="module-body table">


							
								<table cellpadding="0" cellspacing="0" border="0" class="datatable-1 table table-bordered table-striped	 display" >
									<thead>
										<tr>
											<th>Complaint No</th>
											<th> complainant Name</th>
											<th>Reg Date</th>
											<th>Status</th>
											

											<th>Action</th>
											

										</tr>
									</thead>
								
<tbody>
<?php 
$query=mysqli_query($con,"select tblcomplaints.*,users.fullName as name from tblcomplaints join users on users.id=tblcomplaints.userId where date(tblcomplaints.regDate) Between '$fdate' and '$tdate'");
while($row=mysqli_fetch_array($query))
{
?>										
										<tr>
											<td><?php echo htmlentities($row['complaintNumber']);?></td>
											<td><?php echo htmlentities($row['name']);?></td>
											<td><?php echo htmlentities($row['regDate']);?></td>
										
												<?php 
$type=$row['status'];
												if($type==''){?>
												<td><button type="button" class="btn btn-danger">Not process yet</button></td>
											<?php } elseif($type=='in process') { ?>
									<td><button type="button" class="btn btn-warning">In Process</button></td>
											<?php } else {?>
								<td><button type="button" class="btn btn-success">Closed</button></td>
								<?php } ?>	
											
											<td>   <a href="complaint-details.php?cid=<?php echo htmlentities($row['complaintNumber']);?>"> View Details</a> 
											</td>
											</tr>

										<?php  } ?>
										</tbody>
								</table>
								<!-- Move Export All Complaints to CSV button below the table -->
								<form method="get" action="bwdates-report.php" style="text-align: center; margin: 10px 0;">
									<input type="hidden" name="fromdate" value="<?php echo htmlspecialchars($fdate); ?>">
									<input type="hidden" name="todate" value="<?php echo htmlspecialchars($tdate); ?>">
									<input type="hidden" name="export" value="allcsv">
									<button type="submit" class="btn btn-success btn-sm">Export All Complaints to CSV</button>
								</form>
							</div>
						</div>						

						
						
					</div><!--/.content-->
				</div><!--/.span9-->
			</div>
		</div><!--/.container-->
	</div><!--/.wrapper-->

<?php include('include/footer.php');?>

	<script src="scripts/jquery-1.9.1.min.js" type="text/javascript"></script>
	<script src="scripts/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
	<script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
	<script src="scripts/flot/jquery.flot.js" type="text/javascript"></script>
	<script src="scripts/datatables/jquery.dataTables.js"></script>
	<script>
		$(document).ready(function() {
			$('.datatable-1').dataTable();
			$('.dataTables_paginate').addClass("btn-group datatable-pagination");
			$('.dataTables_paginate > a').wrapInner('<span />');
			$('.dataTables_paginate > a:first-child').append('<i class="icon-chevron-left shaded"></i>');
			$('.dataTables_paginate > a:last-child').append('<i class="icon-chevron-right shaded"></i>');
		} );
	</script>
</body>
<?php } ?>