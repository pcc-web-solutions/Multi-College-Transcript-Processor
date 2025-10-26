<?php
require_once 'inc/server.php';
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Student Home </title>
	<!-- Tell the browser to be responsive to screen width -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" type="image/jpeg" href="images/pis_app.jpg"/>
	<link rel="stylesheet" href="../asset/plugins/fontawesome-free/css/all.min.css">
	<link rel="stylesheet" href="../asset/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../asset/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <link rel="stylesheet" href="../asset/plugins/flag-icon-css/css/flag-icon.min.css">
  <link rel="stylesheet" href="../asset/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="../asset/plugins/jqvmap/jqvmap.min.css">
	<link rel="stylesheet" href="../asset/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" href="../asset/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
	<link rel="stylesheet" href="../asset/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
	<link rel="stylesheet" href="../asset/plugins/toastr/toastr.min.css">
	<link rel="stylesheet" href="../asset/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
	<link rel="stylesheet" href="../asset/plugins/daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="../asset/plugins/summernote/summernote-bs4.min.css">
	<link rel="stylesheet" href="../asset/dist/css/adminlte.min.css">
	<style>
  	@media print{
  		.break {
  			page-break-after:always;
  		}
  		.noprint {
  			display:none;
  		}
  	}
  	@page{size:A4; margin:10mm 0mm 0mm 0mm;}
  	@page{page:header{display:none}}
  	.left-sidebar{
       background-image: linear-gradient( 95.2deg, rgba(173,252,234,1) 26.8%, rgba(192,229,246,1) 64% );
  	}
	</style>
</head>
<body class="hold-transition light-mode sidebar-collapse layout-fixed layout-navbar-fixed layout-footer-fixed">

<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
    <div class="container">

      <button class="navbar-toggler order-0" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse order-3" id="navbarCollapse">

        <!-- Left navbar links -->
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
          </li>
          <li class="nav-item">
            <small class="nav-link">EXAM SYSTEM</small>
          </li>
          <li class="nav-item dropdown dropdown-hover">
            <a id="dropdownSubMenu1" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle">Registration</a>
            <ul aria-labelledby="dropdownSubMenu1" class="dropdown-menu border-0 shadow">
              <li><a href="#" class="dropdown-item">Institution</a></li>
              <li><a href="#" class="dropdown-item">Trainer</a></li>
              <li><a href="#" class="dropdown-item">Student</a></li>
              <li><a href="#" class="dropdown-item">Guardian</a></li>
            </ul>
          </li>

          <li class="nav-item dropdown dropdown-hover">
            <a id="dropdownSubMenu1" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle">Resources</a>
            <ul aria-labelledby="dropdownSubMenu1" class="dropdown-menu border-0 shadow">
              <li><a href="#" class="dropdown-item">CDACC Framework</a></li>
              <li><a href="#" class="dropdown-item">CBET Assessment</a></li>
              <li><a href="#" class="dropdown-item">Courses</a></li>
            </ul>
          </li>

        </ul>

      </div>

      <!-- Right navbar links -->
      <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
        <li class="nav-item">
          <a href="#"></a><button type="button" class="btn-sm btn-secondary p-1 mt-2" style="margin-right: 3px;" id="contact"><i class="fa fa-phone">&nbsp Contact </i></button></a>
        </li>
        <li class="nav-item">
          <a href="user/register.php"><button type="button" class="btn-sm btn-primary  p-1 mt-2" style="margin-right: 3px;" id="signup"><i class="fa fa-sign-in">&nbsp Create Account</i></button></a>
        </li>
        <li class="nav-item">
          <a href="user/login.php"><button type="button" class="btn-sm btn-info  p-1 mt-2" style="margin-right: 3px;" id="signin"><i class="fa fa-sign-in">&nbsp Sign In</i></button></a>
        </li>
        
      </ul>
    </div>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
      <img src="../asset/dist/img/pis_app.jpg" alt="Pis Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">EXAM SYSTEM</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h5 class="m-0"> Examination Management System</h5>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active"><a href="#">Home</a></li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container">

      </div>
    </div>
  </div>

  <footer class="main-footer">
    <!-- To the right -->
    <div class="float-right d-none d-sm-inline">
      Powered by: <a href="https://pisictsolution@gmail.com">&nbsp PCC Web Solutions</a>
    </div>
    <!-- Default to the left -->
    <strong>Copyright &copy; 2023</strong> All rights reserved.
  </footer>
</div>
<!-- ./wrapper -->

<script src="../asset/plugins/jquery/jquery.min.js"></script>
<script src="../asset/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../asset/plugins/sweetalert2/sweetalert2.min.js"></script>
<script src="../asset/plugins/toastr/toastr.min.js"></script>
<script src="../asset/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<script src="../asset/plugins/jquery-mousewheel/jquery.mousewheel.js"></script>
<script src="../asset/plugins/raphael/raphael.min.js"></script>
<script src="../asset/plugins/jquery-mapael/jquery.mapael.min.js"></script>
<script src="../asset/plugins/jquery-mapael/maps/usa_states.min.js"></script>
<script src="../asset/plugins/chart.js/Chart.min.js"></script>
<script src="../asset/plugins/sparklines/sparkline.js"></script>
<script src="../asset/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="../asset/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<script src="../asset/plugins/jquery-knob/jquery.knob.min.js"></script>
<script src="../asset/plugins/moment/moment.min.js"></script>
<script src="../asset/plugins/daterangepicker/daterangepicker.js"></script>
<script src="../asset/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<script src="../asset/plugins/summernote/summernote-bs4.min.js"></script>
<script src="../asset/dist/js/adminlte.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
	
	function breadclumb_content(title, item){
		$('#active_title').innerHTML = title;
		$('#active_item').innerHTML = item;
	}

})
</script>
</body>
</html>
<?php // } ?>