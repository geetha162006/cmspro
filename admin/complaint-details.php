
<?php
session_start();
include('include/config.php');
if(strlen($_SESSION['alogin'])==0)
	{	
header('location:index.php');
}
else{
if(isset($_GET['export']) && $_GET['export'] === 'csv' && isset($_GET['cid'])) {
    $cno = intval($_GET['cid']);

    // Fetch complaint details
    $query = mysqli_query($con, "SELECT tblcomplaints.complaintNumber, users.fullName as complainantName, category.categoryName, tblcomplaints.subcategory, tblcomplaints.complaintType, tblcomplaints.state, tblcomplaints.noc, tblcomplaints.complaintDetails, tblcomplaints.complaintFile, tblcomplaints.status, tblcomplaints.regDate FROM tblcomplaints JOIN users ON users.id = tblcomplaints.userId JOIN category ON category.id = tblcomplaints.category WHERE tblcomplaints.complaintNumber = '$cno'");
    if(!$query) {
        die("Error fetching complaint details for CSV export: " . mysqli_error($con));
    }
    $complaint = mysqli_fetch_assoc($query);

    // Fetch forward history
    $forwardQuery = mysqli_query($con, "SELECT tblsubadmin.SubAdminName, tblsubadmin.Department, tblforwardhistory.ForwadDate FROM tblforwardhistory JOIN tblsubadmin ON tblsubadmin.id = tblforwardhistory.ForwardTo WHERE tblforwardhistory.ComplaintNumber = '$cno'");
    if(!$forwardQuery) {
        die("Error fetching forward history for CSV export: " . mysqli_error($con));
    }
    $forwards = [];
    while($row = mysqli_fetch_assoc($forwardQuery)) {
        $forwards[] = $row['SubAdminName'] . " (" . $row['Department'] . ") on " . $row['ForwadDate'];
    }
    $forwardedTo = implode("; ", $forwards);

    // Prepare CSV data
    $csvData = [
        ['Field', 'Value'],
        ['Complaint Number', $complaint['complaintNumber']],
        ['Complainant Name', $complaint['complainantName']],
        ['Category', $complaint['categoryName']],
        ['SubCategory', $complaint['subcategory']],
        ['Complaint Type', $complaint['complaintType']],
        ['State', $complaint['state']],
        ['Nature of Complaint', $complaint['noc']],
        ['Description', $complaint['complaintDetails']],
        ['File', $complaint['complaintFile'] ?: 'NA'],
        ['Final Status', $complaint['status']],
        ['Forwarded To', $forwardedTo],
        ['Registration Date', $complaint['regDate']],
    ];

    // Output CSV headers
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="complaint_' . $cno . '.csv"');

    // Add UTF-8 BOM for Excel compatibility
    echo "\xEF\xBB\xBF";

    $output = fopen('php://output', 'w');
    foreach ($csvData as $row) {
        // Use comma delimiter explicitly and escape enclosure
        fputcsv($output, $row, ',', '"');
    }
    fclose($output);
    exit;
}

// Existing code for forward complaint and other logic below...
if(isset($_POST['fwdsubmit']))
{
$cno=intval($_GET['cid']);	
$fwdto=$_POST['forwardto'];	
$fwdfrom=$_SESSION['id'];
$sql=mysqli_query($con,"insert into tblforwardhistory(ComplaintNumber,ForwardFrom,ForwardTo) values('$cno','$fwdfrom','$fwdto')");
if($sql)
{
    // Debug: Output the value of $fwdto and check connection
    echo "<script>console.log('ForwardTo ID: " . addslashes($fwdto) . "');</script>";
    if(!$con) {
        echo "<script>alert('Database connection is not valid.');</script>";
        exit;
    }

    // Fetch sub-admin email and name
    $subAdminQuery = mysqli_query($con, "SELECT SubAdminName, Email FROM tblsubadmin WHERE id='".intval($fwdto)."'");
    if(!$subAdminQuery) {
        echo "<script>alert('Error fetching sub-admin details: " . mysqli_error($con) . "');</script>";
        exit;
    }
    if(mysqli_num_rows($subAdminQuery) == 0) {
        echo "<script>alert('No sub-admin found with the selected ID.');</script>";
        exit;
    }
    $subAdmin = mysqli_fetch_assoc($subAdminQuery);
    $subAdminName = $subAdmin['SubAdminName'];
    $subAdminEmail = $subAdmin['Email'];

    // Fetch complaint details
    $complaintQuery = mysqli_query($con, "SELECT tblcomplaints.complaintNumber, tblcomplaints.complaintType, category.categoryName, tblcomplaints.subcategory, tblsubadmin.Department, tblcomplaints.complaintDetails FROM tblcomplaints JOIN category ON category.id=tblcomplaints.category WHERE tblcomplaints.complaintNumber='$cno'");
    if(!$complaintQuery) {
        echo "<script>alert('Error fetching complaint details.');</script>";
        exit;
    }
    $complaint = mysqli_fetch_assoc($complaintQuery);

    // Prepare email content
    $emailSubject = "New Complaint Assigned: Complaint Number " . $complaint['complaintNumber'];
    $emailBody = "<p>Dear " . htmlspecialchars($subAdminName) . ",</p>";
    $emailBody .= "<p>You have been assigned a new complaint. Please log in to the portal to take necessary action.</p>";
    $emailBody .= "<p><strong>Complaint Number:</strong> " . htmlspecialchars($complaint['complaintNumber']) . "</p>";
    $emailBody .= "<p><strong>Complaint Type:</strong> " . htmlspecialchars($complaint['complaintType']) . "</p>";
    $emailBody .= "<p><strong>Category:</strong> " . htmlspecialchars($complaint['categoryName']) . "</p>";
    $emailBody .= "<p><strong>Subcategory:</strong> " . htmlspecialchars($complaint['subcategory']) . "</p>";
    $emailBody .= "<p><strong>Department:</strong> " . htmlspecialchars($complaint['Department']) . "</p>";
    $emailBody .= "<p><strong>Description:</strong> " . nl2br(htmlspecialchars($complaint['complaintDetails'])) . "</p>";

    // Send email using PHPMailer
    require '../PHPMailer/PHPMailer.php';
    require '../PHPMailer/SMTP.php';
    require '../PHPMailer/Exception.php';

    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'geethasri3399@gmail.com';
        $mail->Password   = 'hykllpiyzxuliqra';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('geethasri3399@gmail.com', 'Complaint System');
        $mail->addAddress($subAdminEmail);
        $mail->isHTML(true);
        $mail->Subject = $emailSubject;
        $mail->Body    = $emailBody;

        if($mail->send()) {
            echo "<script>alert('Complaint forwarded successfully and email sent to sub-admin.');</script>";
        } else {
            echo "<script>alert('Complaint forwarded but email could not be sent.');</script>";
        }
    } catch (Exception $e) {
        echo "<script>alert('Complaint forwarded but email sending failed: " . addslashes($mail->ErrorInfo) . "');</script>";
    }

echo "<script>alert('Complaint forwarded successfully.');</script>";
echo "<script type='text/javascript'> document.location = 'notprocess-complaint.php'; </script>";
} else 
{
echo "<script>alert('Complaint forwarding failed.');</script>";
}
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin| Complaint Details</title>
	<link type="text/css" href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link type="text/css" href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
	<link type="text/css" href="css/theme.css" rel="stylesheet">
	<link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
	<link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600' rel='stylesheet'>
	<script language="javascript" type="text/javascript">
var popUpWin=0;
function popUpWindow(URLStr, left, top, width, height)
{
 if(popUpWin)
{
if(!popUpWin.closed) popUpWin.close();
}
popUpWin = open(URLStr,'popUpWin', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=no,copyhistory=yes,width='+600+',height='+600+',left='+left+', top='+top+',screenX='+left+',screenY='+top+'');
}

</script>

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
							<div class="module-head">
								<h3>Complaint Details</h3>
								<!-- Add Export to CSV button -->
								<form method="get" action="complaint-details.php" style="display:inline-block; margin-left: 20px;">
									<input type="hidden" name="cid" value="<?php echo isset($_GET['cid']) ? intval($_GET['cid']) : ''; ?>">
									<input type="hidden" name="export" value="csv">
									<button type="submit" class="btn btn-success btn-sm">Export to CSV</button>
								</form>
							</div>
							<div class="module-body table">
								<table cellpadding="0" cellspacing="0" border="0" class="datatable-1 table table-bordered table-striped	 display" width="100%">
									
									<tbody>

<?php $st='closed';
$query=mysqli_query($con,"select tblcomplaints.*,users.fullName as name,category.categoryName as catname from tblcomplaints join users on users.id=tblcomplaints.userId join category on category.id=tblcomplaints.category where tblcomplaints.complaintNumber='".$_GET['cid']."'");
while($row=mysqli_fetch_array($query))
{

?>									
										<tr>
											<td><b>Complaint Number</b></td>
											<td><?php echo htmlentities($row['complaintNumber']);?></td>
											<td><b>Complainant Name</b></td>
											<td> <?php echo htmlentities($row['name']);?></td>
											<td><b>Reg Date</b></td>
											<td><?php echo htmlentities($row['regDate']);?>
											</td>
										</tr>
                                        <tr>
                                            <td><b>SLA Days</b></td>
                                            <td colspan="5"><?php echo htmlentities($row['sla_days']); ?></td>
                                        </tr>

<tr>
											<td><b>Category </b></td>
											<td><?php echo htmlentities($row['catname']);?></td>
											<td><b>SubCategory</b></td>
											<td> <?php echo htmlentities($row['subcategory']);?></td>
											<td><b>Complaint Type</b></td>
											<td><?php echo htmlentities($row['complaintType']);?>
											</td>
										</tr>
<tr>
											<td><b>State </b></td>
											<td><?php echo htmlentities($row['state']);?></td>
											<td ><b>Nature of Complaint</b></td>
											<td colspan="3"> <?php echo htmlentities($row['noc']);?></td>
											
										</tr>
<tr>
											<td><b>Complaint Details </b></td>
											
											<td colspan="5"> <?php echo htmlentities($row['complaintDetails']);?></td>
											
										</tr>

											</tr>
<tr>
											<td><b>File(if any) </b></td>
											
											<td colspan="5"> <?php $cfile=$row['complaintFile'];
if($cfile=="" || $cfile=="NULL")
{
  echo "File NA";
}
else{?>
<a href="../users/complaintdocs/<?php echo htmlentities($row['complaintFile']);?>" target="_blank"/> View File</a>
<?php } ?></td>
</tr>

<tr>
<td><b>Final Status</b></td>											
<td colspan="5" style="color:red"><?php if($row['status']==""){ echo "Not Process Yet";
} else {
echo htmlentities($row['status']);
}?></td>
</tr>

<!-- Complaint forward history -->
<?php
$cmpno=intval($_GET['cid']);
$qry=mysqli_query($con,"select  tblsubadmin.SubAdminName,tblsubadmin.Department,tblforwardhistory.ForwadDate from tblforwardhistory join tblsubadmin on tblsubadmin.id=tblforwardhistory.ForwardTo where tblforwardhistory.ComplaintNumber='$cmpno'");
while($result=mysqli_fetch_array($qry))
{
?>
<tr>
<td><b>Forward to </b></td>
<td colspan="3"> <?php echo htmlentities($result['SubAdminName']);?>- (<?php echo htmlentities($result['Department']);?>)</td>
<td><b>Forward Date </b></td>
<td> <?php echo htmlentities($result['ForwadDate']);?></td>
</tr>
<?php } ?>

<!-- admin Remarks -->
<?php $ret=mysqli_query($con,"select complaintremark.remark as remark,complaintremark.status as sstatus,complaintremark.remarkDate as rdate from complaintremark join tblcomplaints on tblcomplaints.complaintNumber=complaintremark.complaintNumber where complaintremark.complaintNumber='".$_GET['cid']."'");
while($rw=mysqli_fetch_array($ret))
{
?>
<tr>
<td><b>Remark</b></td>
<td colspan="3"><?php echo  htmlentities($rw['remark']); ?> 
<th>Remark By :</th>
<td>Admin</td>
</tr>

<tr>
<td><b>Status</b></td>
<td colspan="3"><?php echo  htmlentities($rw['sstatus']); ?></td>
<th>Remark Date :</th>
<td ><?php echo  htmlentities($rw['rdate']); ?></td>
</tr>
<?php }?>



<!-- Sub admin Remarks -->
<?php $ret1=mysqli_query($con,"select tblsubadminremark.ComplainRemark,tblsubadminremark.ComplainStatus,tblsubadminremark.PostingDate,
	tblsubadmin.SubAdminName,tblsubadmin.Department from tblsubadminremark 
	join tblcomplaints on tblcomplaints.complaintNumber=tblsubadminremark.ComplainNumber 
	join tblsubadmin on tblsubadmin.id=tblsubadminremark.RemarkBy 
	where tblsubadminremark.ComplainNumber='".$_GET['cid']."'");
while($rww=mysqli_fetch_array($ret1))
{
?>
<tr>
<td><b>Remark</b></td>
<td colspan="3"><?php echo  htmlentities($rww['ComplainRemark']); ?> 
<th>Remark By :</th>
<td><?php echo  htmlentities($rww['SubAdminName']); ?>-(<?php echo  htmlentities($rww['Department']); ?>)</td>
</tr>

<tr>
<td><b>Status</b></td>
<td colspan="3"><?php echo  htmlentities($rww['ComplainStatus']); ?></td>
<th>Remark Date :</th>
<td ><?php echo  htmlentities($rww['PostingDate']); ?></td>
</tr>
<?php }?>

<tr>
											<td><b>Action</b></td>
											
											<td colspan="5"> 
<?php 
if($row['status']!='closed'){
$cno=$_GET['cid'];
$sql=mysqli_query($con,"select  id from tblforwardhistory 
join tblcomplaints on tblcomplaints.complaintNumber=tblforwardhistory.ComplaintNumber
	where tblforwardhistory.ComplaintNumber='$cno' and (tblcomplaints.status='in process' || tblcomplaints.status='' || tblcomplaints.status is null) ");
$result=mysqli_num_rows($sql);
if($result==0){
?>
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">Forward To</button>
<?php }} ?>


											<?php if($row['status']=="closed"){

												} else {?>
<a href="javascript:void(0);" onClick="popUpWindow('updatecomplaint.php?cid=<?php echo htmlentities($row['complaintNumber']);?>');" title="Update order">
											 <button type="button" class="btn btn-primary">Take Action</button>
											</a><?php } ?>

											<a href="javascript:void(0);" onClick="popUpWindow('userprofile.php?uid=<?php echo htmlentities($row['userId']);?>');" title="Update order">
											 <button type="button" class="btn btn-primary">View User Detials</button></a></td>
											
										</tr>
										<?php  } ?>
										
								</table>
							</div>
						</div>						

						
						
					</div><!--/.content-->
				</div><!--/.span9-->
			</div>
		</div><!--/.container-->
	</div><!--/.wrapper-->
<!-- Complaint Forward To --->
 <form name="forwardto" method="post">
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Complaint Number# <?php echo $_GET['cid'];?></h4>
      </div>
     
      <div class="modal-body">
      	<label class="control-label" for="forwardto"><strong>Forward To</strong></label>
        <p><select class="span4 tip" name="forwardto" required="true">
        	<option value=""> Select SubAdmin/ Subordinate</option>
        	<?php $ret=mysqli_query($con,"select id,SubAdminName,Department from  tblsubadmin");
        	while($row=mysqli_fetch_array($ret))
        	{
        	?>
        	<option value="<?php echo $row['id']?>"><?php echo $row['SubAdminName']?> (<?php echo $row['Department']?>)</option>
        <?php } ?>
        </select></p>
      </div>
 
      <div class="modal-footer">
      <button type="submit" class="btn btn-primary" name="fwdsubmit">Submit</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
     </form>
<!-- Complaint Forward To End --->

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