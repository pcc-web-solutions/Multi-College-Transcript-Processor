<?php
session_start();
if(!isset($_SESSION['user'])){ header("location: ../user/login.php"); exit();}
if($_SESSION['user'] == NULL && $_SESSION['user']['roll'] != "admin"){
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
	<title>PCCES || Admin Panel</title>
	<!-- Tell the browser to be responsive to screen width -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" type="image/jpeg" href="../image/<?php echo $_SESSION['instimages']['logo']; ?>"/>
  <?php require "../inc/css/links.html" ?>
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
          <a href="#" class="dropdown-item" id=mark_entry_period>
            <i class="fas fa-stopwatch mr-2"></i> Mark entry periods
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item" id=grading_scale>
            <i class="fas fa-balance-scale mr-2"></i>Grading Scale
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item" id=manage_exam>
            <i class="fas fa-bar-chart mr-2"></i> Manage Exams
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item" id=report_signatory>
            <i class="far fa-edit mr-2"></i> Report Signatories
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item" id=user_list>
            <i class="fas fa-users mr-2"></i> Manage User Accounts
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item" id=backup_database>
            <i class="fas fa-database mr-2"></i> Backup Database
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
      <span class="brand-text font-weight-light"><strong>Exam System</strong></span>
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
      if(response.status == "success"){$("#response").innerHTML = warningResponse(response.message)}
      else if(response.status == "critical"){$("#response").innerHTML = errorResponse(response.message)}
      else if(response.status == "expired"){$('#LicenseInfo').modal({backdrop: 'static', keyboard: false, display: true});}
      else{$("#response").innerHTML = warningResponse(response.message)}
    }
  })
}
$(document).ready(function(){
	load_infocards();
  
	$('#trainer_list').click(function(){ breadclumb_content("Registered Trainer", "Trainers"); $("#container").load("trainer.php"); });
  $('#assign_units').click(function(){ breadclumb_content("Assign Units", "Assign Units"); $("#container").load("unit_assignment.php"); });
  $('#trainee_list').click(function(){ breadclumb_content("Registered Students", "Students"); $("#container").load("student.php"); });
  $('#std_class_map').click(function(){ breadclumb_content("Map Student(s) to classes", "Student class mapping"); $("#container").load("std_class_map.php"); })
  $('#promotion_request').click(function(){ breadclumb_content("Handle Student Promotion Requests", "Promotion Requests"); $("#container").load("student_promotion.php"); })
  $('#user_list').click(function(){ breadclumb_content("Registered Users", "Users"); $("#container").load("user.php"); })
  $('#department_list').click(function(){ breadclumb_content("Manage Department", "Departments"); $("#container").load("department.php"); })
  $('#assign_hod').click(function(){ breadclumb_content("Assign Department H.O.Ds", "Department H.O.Ds"); $("#container").load("assign_hod.php"); })
  $("#course_list").click(function(){ breadclumb_content("Manage Courses", "Courses"); $("#container").load("course.php"); })
  $("#class_list").click(function(){ breadclumb_content("Manage Classes", "Classes"); $("#container").load("class.php"); })
  $("#unit_list").click(function(){ breadclumb_content("Manage Units", "Units"); $("#container").load("unit.php"); })
  $("#unit_assessment_type").click(function(){ breadclumb_content("Set unit assessment paper types", "Unit assessment type"); $("#container").load("unit_assessment_type.php"); })     
  $("#unit_per_course_pdf").click(function(){ breadclumb_content("Manage Units", "Units"); $("#container").load("report/rpt_unit_per_course.php"); })
  $("#mark_entry").click(function(){ breadclumb_content("Mark Entry", "Mark Entry"); $("#container").load("mark_entry.php"); })
  $("#move_mark").click(function(){ breadclumb_content("Move marks from one exam to another", "Move Marks"); $("#container").load("move_mark.php"); })
  $("#publish_mark").click(function(){ breadclumb_content("Mark Entry", "Mark Entry"); $("#container").load("publish_mark.php"); })

  // Generate reports
  $("#transcript_per_department").click(function(){ breadclumb_content("Download transcripts per department", "Departmental Transcripts"); $("#container").load("department_transcript.php"); })
  $("#transcript_per_course").click(function(){ breadclumb_content("Download transcripts per course", "Course Transcripts"); $("#container").load("course_transcript.php") })
  $("#transcript_per_class").click(function(){ breadclumb_content("Download transcripts per class", "Class Transcripts"); $("#container").load("class_transcript.php"); })
  $("#transcript_per_student").click(function(){
    breadclumb_content("Download transcripts per student", "Student Transcripts"); $("#container").load("student_transcript.php"); })
  
  // Generate session analysis reports
  $("#analysis_per_session").click(function(){ breadclumb_content("Session Analysis Report", "Session Analysis"); download('sessionwise_analysis_report', '#container', ''); })
  $("#analysis_per_department").click(function(){ breadclumb_content("Performance analysis per department", "Departmental Analysis"); download('departmental_analysis_report', '#container', ''); })
  $("#analysis_per_course").click(function(){ breadclumb_content("Performance analysis per course", "Course Performance Analysis"); download('coursewise_analysis_report', '#container', ''); })
  $("#analysis_per_class").click(function(){ breadclumb_content("Performance analysis per class", "Class Performance Analysis"); download('classwise_analysis_report', '#container', ''); })
  $("#analysis_per_unit").click(function(){ breadclumb_content("Performance per course unit", "Course unit analysis"); download('courseunitwise_analysis_report', '#container', ''); })
  $("#competent_student_pdf").click(function(){ breadclumb_content("Competent Students Report", "Passlist"); download('passlist', '#container', ''); })
  $("#incompetent_student_pdf").click(function(){ breadclumb_content("Incompetent Students Report", "Refferlist"); download('refferlist', '#container', ''); })

  // Miscellanious reports
  $("#students_report_pdf").click(function(){ breadclumb_content("Registered Students", "Student Report"); download('studentlist', '#container', ''); })
  $("#trainers_report_pdf").click(function(){ breadclumb_content("Registered Trainers", "Trainers Report"); download('trainerlist', '#container', ''); })
  $("#mark_list_pdf").click(function(){ breadclumb_content("Marklist", "Marklist Report"); download('marklist', '#container', ''); })
  $("#mark_sheet_pdf").click(function(){ breadclumb_content("Marksheet", "Marksheet Report"); download('marksheet', '#container', ''); })

  // System settings
  $("#current_session").click(function(){ breadclumb_content("Current Term Session", "Current Session"); $("#container").load("current_session.php"); })
  $("#mark_entry_period").click(function(){ breadclumb_content("Set Mark entry periods", "Mark entry periods"); $("#container").load("mark_entry_period.php"); })
  $("#grading_scale").click(function(){ breadclumb_content("Set Grading Scale", "Grading Scale"); $("#container").load("grading_scale.php"); })
  $("#manage_exam").click(function(){ breadclumb_content("Manage Exams", "Exams"); $("#container").load("exam.php"); })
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