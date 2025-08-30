<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('includes/config.php');
if(strlen($_SESSION['login'])==0)
  { 
header('location:index.php');
}
else{

if(isset($_POST['submit']))
{
    if(!isset($_SESSION['id']) || empty($_SESSION['id']) || !is_numeric($_SESSION['id'])) {
        // Invalid or missing user ID in session, redirect to login or show error
        header('Location: index.php');
        exit();
    }
    $uid=$_SESSION['id'];
    $category=$_POST['category'];
    $subcat = isset($_POST['subcategory']) ? $_POST['subcategory'] : '';
    $complaintype=$_POST['complaintype'];
    $state=$_POST['state'];
    $noc=$_POST['noc'];
    $complaintdetials=$_POST['complaindetails'];
    $compfile=$_FILES["compfile"]["name"];

    if(!empty($compfile)) {
        move_uploaded_file($_FILES["compfile"]["tmp_name"],"complaintdocs/".$_FILES["compfile"]["name"]);
    }

    // Initialize status with default value
    $status = 'not yet processed';

    // Remove assignedTo since column does not exist
    $insertQuery = "insert into tblcomplaints(userId,category,subcategory,complaintType,state,noc,complaintDetails,complaintFile,status) values('$uid','$category','$subcat','$complaintype','$state','$noc','$complaintdetials','$compfile','$status')";
    $query=mysqli_query($con, $insertQuery);
    if(!$query) {
        die('Insert Error: ' . mysqli_error($con));
    }
    // code for show complaint number
    $selectQuery = "select complaintNumber from tblcomplaints  order by complaintNumber desc limit 1";
    $sql=mysqli_query($con, $selectQuery);
    if($sql === false) {
        die('Select MySQL Error: ' . mysqli_error($con));
    }
    $row = mysqli_fetch_array($sql);
    if(!$row) {
        die('No complaint number found.');
    }
    $cmpn = $row['complaintNumber'];
    $complainno=$cmpn;

    // Automatic assignment of complaint to sub-admin who has no active complaints
    $subAdminSql = mysqli_query($con, "SELECT id FROM users WHERE status='subadmin' AND id NOT IN (SELECT assignedTo FROM tblcomplaints WHERE status != 'closed' AND assignedTo IS NOT NULL)");
    if($subAdminSql === false) {
        die('SubAdmin Query Error: ' . mysqli_error($con));
    }
    $subAdminRow = mysqli_fetch_array($subAdminSql);
    if ($subAdminRow) {
        $subAdminId = $subAdminRow['id'];
        // Update complaint with assignedTo and change status to 'not yet processed'
        $updateSql = "UPDATE tblcomplaints SET assignedTo='$subAdminId', status='not yet processed' WHERE complaintNumber='$complainno'";
        mysqli_query($con, $updateSql);
    }
    echo '<script> alert("Your complaint has been successfully filled and your complaint number is  "+"'.$complainno.'")</script>';

    // Send email notification to user
    require '../PHPMailer/PHPMailer.php';
    require '../PHPMailer/SMTP.php';
    require '../PHPMailer/Exception.php';

    // Use fully qualified class name to avoid 'use' statement inside function
    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

    // Get user email
    $userSql = mysqli_query($con, "SELECT userEmail FROM users WHERE id='$uid'");
    if($userSql === false) {
        error_log('User Email Query Error: ' . mysqli_error($con));
        $userEmail = null;
    } else {
        $userRow = mysqli_fetch_array($userSql);
        if(!$userRow) {
            error_log('No user email found.');
            $userEmail = null;
        } else {
            $userEmail = $userRow['userEmail'];
        }
    }

    if ($userEmail) {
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
            $mail->Subject = "Complaint Registered Successfully";
            $mail->Body    = "Dear user,<br><br>Your complaint has been successfully registered. Your complaint number is <b>$complainno</b>.<br><br>Thank you for reaching out to us.";

            $mail->send();
        } catch (Exception $e) {
            error_log('Email could not be sent. Mailer Error: ' . $mail->ErrorInfo);
        }
    } else {
        // Log or notify that email was not sent due to missing user email
        error_log('User email not found for user ID: ' . $uid);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="Dashboard">
    <meta name="keyword" content="Dashboard, Bootstrap, Admin, Template, Theme, Responsive, Fluid, Retina">

    <title>CMS | User Register Complaint</title>

    <!-- Bootstrap core CSS -->
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <!--external css-->
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="assets/js/bootstrap-datepicker/css/datepicker.css" />
    <link rel="stylesheet" type="text/css" href="assets/js/bootstrap-daterangepicker/daterangepicker.css" />
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/style-responsive.css" rel="stylesheet">
    <script>
function getCat(val) {
  //alert('val');

  $.ajax({
  type: "POST",
  url: "getsubcat.php",
  data:'catid='+val,
  success: function(data){
    $("#subcategory").html(data);
    
  }
  });
  }
  </script>
  
  </head>

  <body>

  <section id="container" >
     <?php include("includes/header.php");?>
      <?php include("includes/sidebar.php");?>
      <section id="main-content">
          <section class="wrapper">
          	<h3><i class="fa fa-angle-right"></i> Register Complaint</h3>
          	
          	<!-- BASIC FORM ELELEMNTS -->
          	<div class="row mt">
          		<div class="col-lg-12">
                  <div class="form-panel">
                  	

                      <?php if(isset($successmsg) && $successmsg)
                      {?>
                      <div class="alert alert-success alert-dismissable">
                       <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                      <b>Well done!</b> <?php echo htmlentities($successmsg);?></div>
                      <?php }?>

   <?php if(isset($errormsg) && $errormsg)
                      {?>
                      <div class="alert alert-danger alert-dismissable">
 <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                      <b>Oh snap!</b> </b> <?php echo htmlentities($errormsg);?></div>
                      <?php }?>

                      <form class="form-horizontal style-form" method="post" name="complaint" enctype="multipart/form-data" >

<div class="form-group">
<label class="col-sm-2 col-sm-2 control-label">Category</label>
<div class="col-sm-4">
<select name="category" id="category" class="form-control" onChange="getCat(this.value);" required="">
<option value="">Select Category</option>
<?php $sql=mysqli_query($con,"select id,categoryName from category ");
while ($rw=mysqli_fetch_array($sql)) {
  ?>
  <option value="<?php echo htmlentities($rw['id']);?>"><?php echo htmlentities($rw['categoryName']);?></option>
<?php
}
?>
</select>
 </div>
<label class="col-sm-2 col-sm-2 control-label">Sub Category </label>
 <div class="col-sm-4">
<select name="subcategory" id="subcategory" class="form-control" >
<option value="">Select Subcategory</option>
</select>
</div>
 </div>




<div class="form-group">
<label class="col-sm-2 col-sm-2 control-label">Complaint Type</label>
<div class="col-sm-4">
<select name="complaintype" class="form-control" required="">
                <option value=" Complaint"> Complaint</option>
                  <option value="General Query">General Query</option>
                </select> 
</div>

<label class="col-sm-2 col-sm-2 control-label">State</label>
<div class="col-sm-4">
<select name="state" required="required" class="form-control">
<option value="">Select State</option>
<?php $sql=mysqli_query($con,"select stateName from state ");
while ($rw=mysqli_fetch_array($sql)) {
  ?>
  <option value="<?php echo htmlentities($rw['stateName']);?>"><?php echo htmlentities($rw['stateName']);?></option>
<?php
}
?>

</select>
</div>
</div>


<div class="form-group">
<label class="col-sm-2 col-sm-2 control-label">Nature of Complaint</label>
<div class="col-sm-4">
<input type="text" name="noc" required="required" value="" required="" class="form-control">
</div>

</div>

<div class="form-group">
<label class="col-sm-2 col-sm-2 control-label">Complaint Details (max 2000 words) </label>
<div class="col-sm-6">
<textarea  name="complaindetails" required="required" cols="10" rows="10" class="form-control" maxlength="2000"></textarea>
</div>
</div>
<div class="form-group">
<label class="col-sm-2 col-sm-2 control-label">Complaint Related Doc(if any) </label>
<div class="col-sm-6">
<input type="file" name="compfile" class="form-control" value="">
</div>
</div>



                          <div class="form-group">
                           <div class="col-sm-10" style="padding-left:25% ">
<button type="submit" name="submit" class="btn btn-primary">Submit</button>
</div>
</div>

                          </form>
                          </div>
                          </div>
                          </div>
                          
          	
          	
		</section>
      </section>
    <?php include("includes/footer.php");?>
  </section>

    <!-- js placed at the end of the document so the pages load faster -->
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script class="include" type="text/javascript" src="assets/js/jquery.dcjqaccordion.2.7.js"></script>
    <script src="assets/js/jquery.scrollTo.min.js"></script>
    <script src="assets/js/jquery.nicescroll.js" type="text/javascript"></script>


    <!--common script for all pages-->
    <script src="assets/js/common-scripts.js"></script>

    <!--script for this page-->
    <script src="assets/js/jquery-ui-1.9.2.custom.min.js"></script>

	<!--custom switch-->
	<script src="assets/js/bootstrap-switch.js"></script>
	
	<!--custom tagsinput-->
	<script src="assets/js/jquery.tagsinput.js"></script>
	
	<!--custom checkbox & radio-->
	
	<script type="text/javascript" src="assets/js/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
	<script type="text/javascript" src="assets/js/bootstrap-daterangepicker/date.js"></script>
	<script type="text/javascript" src="assets/js/bootstrap-daterangepicker/daterangepicker.js"></script>
	
	<script type="text/javascript" src="assets/js/bootstrap-inputmask/bootstrap-inputmask.min.js"></script>
	
	
	<script src="assets/js/form-component.js"></script>    
    
    
  <script>
      //custom select box

      $(function(){
          $('select.styled').customSelect();
      });

  </script>

  </body>
</html>
<?php } ?>
