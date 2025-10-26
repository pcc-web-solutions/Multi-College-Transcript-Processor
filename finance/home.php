<?php
session_start();
if(!isset($_SESSION['user'])){ header("location: ../user/login.php"); exit();}
if($_SESSION['user'] == NULL && $_SESSION['user']['roll'] != "accounts_clerk"){
  header("location: ../user/login.php");
  exit();
}
require "../inc/session.php";

$userdb = $user['database'];
$sql = "SELECT * FROM institution WHERE inst_id = '$userdb' ORDER BY inst_id ASC";
$schdata = $main->readData_array($sql)[0];

$_SESSION['schdata'] = $schdata;
$_SESSION['instimages'] = array("logo"=>$user['database']."_logo.png", "letter_head"=>$user['database']."_letter_head.jpg", "watermark"=>$user['database']."_watermark.jpg");

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>PCCES || Accounts Clerk</title>
	<!-- Tell the browser to be responsive to screen width -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" type="image/jpeg" href="../image/<?php echo $_SESSION['instimages']['logo']; ?>"/>
  <?php require "../inc/css/links.html" ?>
  <style type="text/css">
    button:hover{
      background-color: transparent;
      color: initial;
    }
    .left-sidebar{
       background-image: linear-gradient( 95.2deg, rgba(173,252,234,1) 26.8%, rgba(192,229,246,1) 64% );
    }
    .text_heading_1, .text_heading_2{
      width: 100%;
      height: auto;
      text-decoration-color: inherit;
      margin-bottom: 10px;
      border-radius: 5px;
      padding: 5px;
    }
    .text_heading_1{
      background-color: cyan;
    }
    .text_heading_2{
      background-color: lightskyblue;
    }
    iframe{
      background-color: #ffffff;
    }
  </style>
</head>
<body class="hold-transition light-mode sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed text-muted">

<div class="modal fade" id="LicenseInfo">
  <div class="modal-dialog">
    <div class="modal-content  bg-danger">
      <div class="modal-header">
        <strong class="modal-title">Oops!</h6> </strong>
      </div>
      <div class="modal-body">
        Your licence has expired. please contact the system administrator for assistance on 0741915943 or Email: pccws.limited@gmail.com
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="session">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title">Set New Term</h6>
        <span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger">&times</a></span>
      </div>
      <div class="modal-body">
        <form class="" id="frmSetNewTerm">
          <div class="form-group">
            <label>Term:</label>
            <select name="term" class="custom-select form-control-sm form-control-border border-width-1">
              <option value="">--select--</option>
            </select>
          </div>
          <div class="form-group">
            <label>Year:</label>
            <input type="year" name="year" class="form-control form-control-sm form-control-border border-width-1" value="<?php echo date('Y'); ?>" readonly>
          </div>
          <div class="form-group">
            <label>Opening Date:</label>
            <input type="date" name="opening" class="form-control form-control-sm form-control-border border-width-1" >
          </div>
          <div class="form-group">
            <label>Closing Date:</label>
            <input type="date" name="closing" class="form-control form-control-sm form-control-border border-width-1" >
          </div>
          <button type="submit" class="btn-sm btn-info btn-flat float-right" name="saveSession">Save</button> 
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Site wrapper -->
<div class="wrapper">

	<!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__wobble" src="../image/<?php echo $_SESSION['instimages']['logo']; ?>" height="60" width="60">
  </div>

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-sm-inline-block">
        <a href="#" class="nav-link"><strong><?php echo $_SESSION['schdata']['inst_abbrev'];?></strong></a>
      </li>

    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item d-none d-sm-inline-block">
          <a href="#" class="nav-link" id="term_session"><?php echo '<strong>'.$term.' '.$year.'</strong>' ;?></a>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="fa fa-cog" style="font-color:red"></i>
          </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">System settings</span>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item" id=current_session>
            <i class="far fa-clock-o mr-2"></i> Current session
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item" id=report_signatory>
            <i class="far fa-edit mr-2"></i> Report Signatories
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item" id=user_list>
            <i class="fas fa-users mr-2"></i> Manage User Accounts
          </a>
        </div>
      </li>

      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
          <img src="<?php echo "../../asset/dist/img/user/".$user['image']." "; ?>" class="user-image img-circle elevation-3" alt="user">
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <!-- User image -->
          <li class="user-header" style="background-color: cyan;">
            <img src="<?php echo "../../asset/dist/img/user/".$user['image']." "; ?>" class="img-circle elevation-3" alt="User Image">

            <p>
              <?php echo $fullname; ?>
              <small>Member since Dec. 2023</small>
            </p>
          </li>

          <li class="user-footer">
            <a href="#" class="btn btn-secondary btn-flat" id="profile"><i class="fa fa-user-secret"></i> Profile</a>
            <a href="#" class="btn btn-primary btn-flat float-right" id="logout"><i class="fa fa-sign-out"></i> Sign out</a>
          </li>
        </ul>
      </li>

    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-light-primary elevation-2" style="color: orange;">
    <!-- Brand Logo -->
    <a href="" class="brand-link" style="margin-left: 0px;">
      <img src="../image/<?php echo $_SESSION['instimages']['logo']; ?>" alt="school logo" class="brand-image img-square elevation-0" style="width: 50px; height: 150px;">
      <span class="brand-text font-weight-light"><strong>Finance System</strong></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
			<?php require "inc/sidemenu.php"; ?>
    </div>
    <!-- /.sidebar -->
  </aside>

  <div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">

        <div id="response"></div>
        
        <div class="row mb-0">
          <div class="col-sm-6">
            <h5 class="m-0" id="active_title">Welcome <?php echo $fullname;?></h5>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
              <li class="breadcrumb-item active" id="active_item"><a href="#">Home</a></li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <section class="content">
      <div class="container-fluid ">
				<div id="container">
          <div id="response"></div>    
        </div>
        <div id="response"></div>
      </div>
    </section>

  </div>
  <style>
	</style>
  <!-- /.content-wrapper -->

  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
  <div class="noprint">
  	<?php include "../inc/footer.php";?>
  </div>
  
</div>
<!-- ./wrapper -->
<?php require "../inc/js/scripts.html"; ?>
<script type="text/javascript" src="../inc/js/inactivity_timer.js"></script>
<script type="text/javascript">

function checklicense(){
  $.ajax({
    url: '../inc/request.php',
    method: 'post',
    data: {request:'license_status'},
    dataType: 'json',
    success: function(response){
      // alert(response);
      if(response.status == "success"){$("#response").innerHTML = warningResponse(response.message)}
      else if(response.status == "expired"){
        $('#LicenseInfo').modal({backdrop: 'static', keyboard: false, display: true});
      }else{$("#response").innerHTML = warningResponse(response.message)}
    }
  })
}

$(document).ready(function(){
	load_infocards(); checklicense();
  
	$('#trainer_list').click(function(){ breadclumb_content("Registered Trainer", "Trainers"); $("#container").load("trainer.php"); });
  $('#student_list').click(function(){ breadclumb_content("Registered Students", "Students"); $("#container").load("student.php"); });
  $('#votehead_list').click(function(){ breadclumb_content("Manage Voteheads", "Votehead list"); $("#container").load("votehead.php"); });
  $('#collect_fee').click(function(){ breadclumb_content("Collect Student Fee", "Collect Fees"); $("#container").load("payment.php"); })
  $('#view_progress').click(function(){ breadclumb_content("Manage Fee Payment Progress", "Payment Progress"); $("#container").load("pstatus.php"); })
  $('#expense_list').click(function(){ breadclumb_content("Manage Expenses", "Expenses"); $("#container").load("expense.php"); })
  
  $('#StudentReceipt').click(function(){ breadclumb_content("Manage Receipts", "Receipts"); $("#container").load("stfpreceipt.php"); })
  $('#ArrearsList').click(function(){ breadclumb_content("Manage Arrears List", "Arrears List"); $("#container").load("stfarrearslist.php"); })
  $('#FeeReminder').click(function(){ breadclumb_content("Generate Fee Remiders", "Fee Reminders"); $("#container").load("stfbreminder.php"); })

  $('#department_list').click(function(){ breadclumb_content("Manage Department", "Departments"); $("#container").load("department.php"); })
  $('#assign_hod').click(function(){ breadclumb_content("Assign Department H.O.Ds", "Department H.O.Ds"); $("#container").load("assign_hod.php"); })
  $("#course_list").click(function(){ breadclumb_content("Manage Courses", "Courses"); $("#container").load("course.php"); })
  $("#class_list").click(function(){ breadclumb_content("Manage Classes", "Classes"); $("#container").load("class.php"); })
  $('#user_list').click(function(){ breadclumb_content("Registered Users", "Users"); $("#container").load("user.php"); })
  // Miscellanious reports
  $("#students_report_pdf").click(function(){ breadclumb_content("Registered Students", "Student Report"); download('studentlist', '#container', ''); })
  $("#trainers_report_pdf").click(function(){ breadclumb_content("Registered Trainers", "Trainers Report"); download('trainerlist', '#container', ''); })

  // System settings
  $("#set_term").click(function(){ breadclumb_content("Current Term Session", "Current Session"); $("#container").load("current_session.php"); })
  $("#set_fee").click(function(){ breadclumb_content("Set Fees", "Set Fee"); $("#container").load("setfee.php"); })
  $("#report_signatory").click(function(){ breadclumb_content("Set Report Signatories", "Report Signatories"); $("#container").load("report_signatory.php"); })
  $("#profile").click(function(){breadclumb_content("My Profile", "Profile"); $("#container").load("my_profile.php"); })
  $("#backup_database").click(function(e){
    e.preventDefault();
    $.ajax({
      url: '../inc/request.php',
      method: 'post',
      data: {request:'backup_database'},
      dataType: 'json',
      success: function(response){
        if(response.status == "success"){window.location.replace('../db/backup.php?database='+response.dbname+' ')}
        else{$("#response").innerHTML = warningResponse(response.message)}
      },
      error: function(response){$("#response").innerHTML = warningResponse(response.message)}
    })
  })
	$('#logout').click(function(e){
    if(confirm("You are about to logout the system")){
      $.ajax({
        url: '../inc/request.php',
        method: 'post',
        data: {request:'logout'},
        dataType: 'json',
        success: function(response){
          if(response.status == "success"){window.location.href = '../user/login.php'}
          else{$("#response").innerHTML = warningResponse(response.message)}
        }
      })
    }else{e.preventDefault()}
  })

})
</script>

<script type="text/javascript">
$(function(){ $('.select2').select2(); $('.select2bs4').select2({ theme: 'bootstrap4' }) })  
</script> 
</body>
</html>