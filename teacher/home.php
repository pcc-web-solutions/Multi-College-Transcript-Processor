<?php
session_start();
if(!isset($_SESSION['user'])){ header("location: ../user/login.php"); exit();}
if(!isset($_SESSION["teacher"])){ die(http_response_code(403)); }
if($_SESSION['user'] == NULL && $_SESSION['teacher'] == NULL && $_SESSION['user']['roll'] != "teacher"){ header("location: ../user/login.php"); exit(); }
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
	<title>PCCES || Teachers Panel</title>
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
        Your school licence has expired. please contact the system administrator for assistance on 0741915943 or Email: pccws.limited@gmail.com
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
          <a href="#" class="dropdown-item" id=grading_scale>
            <i class="fas fa-balance-scale mr-2"></i>Grading Scale
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item" id=manage_exam>
            <i class="fas fa-bar-chart mr-2"></i> Session Exams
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
            <h5 class="m-0" id="active_title">Welcome <?php echo $_SESSION['teacher']['first_name'].' '.$_SESSION['teacher']['last_name'];?></h5>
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
  checklicense();

  $('#trainee_list').click(function(){
    breadclumb_content("Registered Students", "Students");
    $("#container").load("student.php");
  })
  $('#std_class_map').click(function(){
    breadclumb_content("Map Student(s) to classes", "Student class mapping");
    $("#container").load("std_class_map.php");
  })
  $("#course_list").click(function(){
    breadclumb_content("Manage Courses", "Courses");
    $("#container").load("course.php");
  })
  $("#class_list").click(function(){
    breadclumb_content("Manage Classes", "Classes");
    $("#container").load("class.php");
  })
  $("#unit_list").click(function(){
    breadclumb_content("Manage Units", "Units");
    $("#container").load("unit.php");
  })
  $("#unit_assessment_type").click(function(){
    breadclumb_content("Set unit assessment paper types", "Unit assessment type");
    $("#container").load("unit_assessment_type.php");
  })
  $("#mark_entry").click(function(){
    breadclumb_content("Mark Entry", "Mark Entry");
    $("#container").load("mark_entry.php");
  })
  $("#move_mark").click(function(){
    breadclumb_content("Move marks from one exam to another", "Move Marks");
    $("#container").load("move_mark.php");
  })
  $("#publish_mark").click(function(){
    breadclumb_content("Mark Entry", "Mark Entry");
    $("#container").load("publish_mark.php");
  })

  // Miscellanious reports
  $("#mark_list_pdf").click(function(){ breadclumb_content("Marklist", "Marklist Report"); download('marklist', '#container', ''); })
  $("#mark_sheet_pdf").click(function(){ breadclumb_content("Marksheet", "Marksheet Report"); download('marksheet', '#container', ''); })

  // System settings
  $("#current_session").click(function(){
    breadclumb_content("Current Term Session", "Current Session"); 
    $("#container").load("current_session.php");
  })
  $("#grading_scale").click(function(){
    breadclumb_content("Set Grading Scale", "Grading Scale");
    $("#container").load("grading_scale.php");
  })
  $("#manage_exam").click(function(){
    breadclumb_content("Manage Exams", "Exams");
    $("#container").load("exam.php");
  })
  $("#profile").click(function(){
    breadclumb_content("My Profile", "Profile");
    $("#container").load("my_profile.php");
  })
	$('#logout').click(function(e){
		if(confirm("You are about to logout the system")){
      $.ajax({
        url: '../inc/request.php',
        method: 'post',
        data: {request:'logout'},
        dataType: 'json',
        success: function(response){
          if(response.status == "success"){window.location.replace('../user/login.php')}
          else{$("#response").innerHTML = warningResponse(response.message)}
        }
      })
		}else{e.preventDefault()}
	})

})
</script>

<script type="text/javascript">
$(function(){
  //Initialize Select2 Elements
  $('.select2').select2()

  //Initialize Select2 Elements
  $('.select2bs4').select2({
    theme: 'bootstrap4'
  })
})  
</script> 
</body>
</html>