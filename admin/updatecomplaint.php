<?php
session_start();
include('include/config.php');
if(strlen($_SESSION['alogin'])==0)
  { 
header('location:index.php');
}
else {
if(isset($_POST['update']))
  {
    if (!isset($_GET['cid']) || empty($_GET['cid'])) {
        echo '<script>alert("Invalid complaint number.");</script>';
        exit;
    }
    $complaintnumber = $_GET['cid'];
    $status = $_POST['status'];
    $remark = $_POST['remark'];
    $sla_days = isset($_POST['sla_days']) ? intval($_POST['sla_days']) : null;

    // If complaint is being closed, mark sub-admin as available by updating complaint status and SLA days
    $query = mysqli_query($con, "INSERT INTO complaintremark(complaintNumber,status,remark) VALUES('$complaintnumber','$status','$remark')");
    if (!$query) {
        echo '<script>alert("Error inserting complaint remark: ' . mysqli_error($con) . '");</script>';
        exit;
    }
    $sql = mysqli_query($con, "UPDATE tblcomplaints SET status='$status', sla_days=" . ($sla_days !== null ? $sla_days : "NULL") . " WHERE complaintNumber='$complaintnumber'");
    if (!$sql) {
        echo '<script>alert("Error updating complaint status: ' . mysqli_error($con) . '");</script>';
        exit;
    }

    // After successful update, send message to opener and close window
    echo "<script>
        if(window.opener) {
            var status = " . json_encode($status) . ";
            var complaintNumber = " . json_encode($complaintnumber) . ";
            var message = '';
            if(status === 'closed') {
                message = 'Complaint Number ' + complaintNumber + ' has been successfully closed.';
            } else if(status === 'in process') {
                message = 'Complaint Number ' + complaintNumber + ' is now in process.';
            } else if(status === 'hold') {
                message = 'Complaint Number ' + complaintNumber + ' is put on hold.';
            }
            window.opener.alert(message);
            window.close();
        }
    </script>";

    // If complaint is closed, check for held complaints and assign to this sub-admin
    if ($status == 'closed') {
        // Get assigned sub-admin for this complaint
        $subAdminSql = mysqli_query($con, "SELECT assignedTo FROM tblcomplaints WHERE complaintNumber='$complaintnumber'");
        if (!$subAdminSql) {
            echo '<script>alert("Error fetching assigned sub-admin: ' . mysqli_error($con) . '");</script>';
            exit;
        }
        $subAdminRow = mysqli_fetch_array($subAdminSql);
        $subAdminId = $subAdminRow['assignedTo'];

        if ($subAdminId) {
            // Find a complaint on hold to assign to this sub-admin
            $heldComplaintSql = mysqli_query($con, "SELECT complaintNumber FROM tblcomplaints WHERE status='hold' ORDER BY complaintNumber ASC LIMIT 1");
            if (!$heldComplaintSql) {
                echo '<script>alert("Error fetching held complaints: ' . mysqli_error($con) . '");</script>';
                exit;
            }
            $heldComplaintRow = mysqli_fetch_array($heldComplaintSql);
            if ($heldComplaintRow) {
                $heldComplaintNumber = $heldComplaintRow['complaintNumber'];
                // Assign held complaint to sub-admin and update status to in process
                mysqli_query($con, "UPDATE tblcomplaints SET assignedTo='$subAdminId', status='in process' WHERE complaintNumber='$heldComplaintNumber'");
            }
        }
    }

    // Send email notification to user about status update
    require '../PHPMailer/PHPMailer.php';
    require '../PHPMailer/SMTP.php';
    require '../PHPMailer/Exception.php';

    // Get user email associated with complaint
    $userSql = mysqli_query($con, "SELECT u.userEmail FROM users u JOIN tblcomplaints t ON u.id = t.userId WHERE t.complaintNumber='$complaintnumber'");
    $userRow = mysqli_fetch_array($userSql);
    $userEmail = $userRow['userEmail'];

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
    $mail->addAddress($userEmail);
    $mail->isHTML(true);
    $mail->Subject = "Complaint Status Updated";
    $mail->Body    = "Dear user,<br><br>Your complaint with complaint number <b>$complaintnumber</b> has been updated to status: <b>$status</b>.<br><br>Remark: $remark<br><br>Thank you.";

    $mail->send();
    } catch (Exception $e) {
    echo '<script>alert("Email could not be sent. Mailer Error: ' . $mail->ErrorInfo . '");</script>';
}
}
}
?>
<script language="javascript" type="text/javascript">
function f2()
{
window.close();
}
function f3()
{
window.print(); 
}
</script>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>User Profile</title>
<link href="style.css" rel="stylesheet" type="text/css" />
<link href="anuj.css" rel="stylesheet" type="text/css">
</head>
<body>

<div style="margin-left:50px;">
 <form name="updateticket" id="updatecomplaint" method="post"> 
<table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td  >&nbsp;</td>
      <td >&nbsp;</td>
    </tr>
    <tr height="50">
      <td><b>Complaint Number</b></td>
      <td><?php echo htmlentities($_GET['cid']); ?></td>
    </tr>
    <tr height="50">
      <td><b>Status</b></td>
      <td><select name="status" required="required">
      <option value="">Select Status</option>
      <option value="in process">In Process</option>
      <option value="hold">Hold</option>
    <option value="closed">Closed</option>
        
      </select></td>
    </tr>

    <tr height="50">
      <td><b>SLA Days</b></td>
      <td><input type="number" name="sla_days" min="0" placeholder="Enter SLA days" /></td>
    </tr>

      <tr height="50">
      <td><b>Remark</b></td>
      <td><textarea name="remark" cols="50" rows="10" required="required"></textarea></td>
    </tr>
    
    


        <tr height="50">
      <td>&nbsp;</td>
      <td><input type="submit" name="update" value="Submit"></td>
    </tr>



       <tr><td colspan="2">&nbsp;</td></tr>
    
      <tr>
  <td></td>
      <td >   
      <!-- Removed Close this window button as per new requirement -->
    </td>
    </tr>
   

 
</table>
 </form>
</div>

</body>
</html>
