<?php
session_start();

if($_SESSION['user'] === NULL){
  header("location: ../user/login.php");
  exit();
}
$user = $_SESSION['user'];
require_once '../../inc/server.php';
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>PCCES || Super Admin</title>
	<!-- Tell the browser to be responsive to screen width -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" type="image/jpeg" href="../../asset/dist/img/logo/pis_app.png"/>
	<?php include "../../inc/css/links.html"; ?>
</head>
<body class="hold-transition light-mode sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">

<?php require "inc/modals.php"; ?>
<!-- Site wrapper -->
<div class="wrapper">

	<!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__wobble" src="../../asset/dist/img/logo/pis_app.png" alt="pis logo" height="60" width="60">
  </div>

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="index3.html" class="nav-link">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

      <!-- Language Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="flag-icon flag-icon-us"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-right p-0">
          <a href="#" class="dropdown-item active">
            <i class="flag-icon flag-icon-us mr-2"></i> English
          </a>
          <a href="#" class="dropdown-item">
            <i class="flag-icon flag-icon-de mr-2"></i> German
          </a>
          <a href="#" class="dropdown-item">
            <i class="flag-icon flag-icon-fr mr-2"></i> French
          </a>
          <a href="#" class="dropdown-item">
            <i class="flag-icon flag-icon-es mr-2"></i> Spanish
          </a>
        </div>
      </li>

      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
          <img src="<?php echo "../../asset/dist/img/user/".$user['image']." "; ?>" class="user-image img-circle elevation-3" alt="User Image">
          <span class="d-none d-md-inline"><?php echo $user['username']; ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <!-- User image -->
          <li class="user-header" style="background-color: cyan;">
            <img src="<?php echo "../../asset/dist/img/user/".$user['image']." "; ?>" class="img-circle elevation-3" alt="User Image">

            <p>
              <?php echo $user['username']; ?>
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
      <img src="../../asset/dist/img/logo/kenya_logo.jpg" alt="company logo" class="brand-image img-square elevation-0" style="width: 50px; height: 150px;">
      <span class="brand-text font-weight-light"><h6 class="text-muted">EXAM SYSTEM</h6></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
			<?php include('../inc/sidebarmenu.php'); ?>
    </div>
    <!-- /.sidebar -->
  </aside>

  <div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div id="response">
          
        </div>
        
        <div class="row mb-0">
          <div class="col-sm-6">
            <h4 class="m-0" id="active_title">Super Admin Panel</h4>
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
			 <div id="container"></div>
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
  	<?php include("../inc/footer.php");?>
  </div>
  
</div>
<!-- ./wrapper -->

<?php require "../inc/js/scripts.html"; ?>
<script type="text/javascript" src="../inc/retrieve.js"></script>
<script type="text/javascript">
bsCustomFileInput.init();

function showModal(modalID){
  $(modalID).modal({backdrop: 'static', keyboard: false, display: true});
}
function hideModal(modalID){
  $(modalID).modal("hide");
}
var Toast = Swal.mixin({
  toast: true,
  position: 'top-right',
  showConfirmButton: false,
  timer: 3000
});

$(function(){

	function errorResponse(message){
    $("#response").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h5><i class="icon fas fa-ban"></i> Error!</h5>'+message+'</div>') 
  }
  function successResponse(message){
    $("#response").html('<div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h5><i class="icon fas fa-check"></i> Success!</h5>'+message+'</div>')
  }
  function infoResponse(message){
    $("#response").html('<div class="alert alert-info alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h5><i class="icon fas fa-info"></i> Info!</h5>'+message+'</div>')
  }
  function warningResponse(message){
    $("#response").html('<div class="alert alert-warning alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h5><i class="icon fas fa-exclamation-triangle"></i> Warning!</h5>'+message+'</div>')
  }
  
	function breadclumb_content(title, item){
		document.getElementById('active_title').innerHTML = title;
		document.getElementById('active_item').innerHTML = item;
	}

	function load_infocards(){$("#container").load("inc/infocards.php")}

	load_infocards()

  $("#institution").click(function(){
    breadclumb_content("Registered Institutions", "Institutions");
    $("#container").load("institution.html");
    loadInstitutions();
  })
  $('#department').click(function(){
    breadclumb_content("Manage Department", "Departments");
    $("#container").load("department.html");
    loadDepartments();
  })
  $("#course").click(function(){
    breadclumb_content("Manage Courses", "Courses");
    $("#container").load("course.html");
    loadCourses();
  })
  $("#unit").click(function(){
    breadclumb_content("Manage Units", "Units");
    $("#container").load("unit.html");
    loadUnits();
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

</body>
</html>
<?php // } ?>