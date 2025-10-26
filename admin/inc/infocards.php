<?php
session_start();
require "../../inc/session.php";

$sql="SELECT count(DISTINCT adm) AS trainees FROM student WHERE status = 'Active' AND student.deleted = 0";
$trainees_count= $conn->readData_array($sql)[0]['trainees'];

$sql="SELECT count(DISTINCT trainer_id) as trainers from trainer";
$trainers_count= $conn->readData_array($sql)[0]['trainers'];

$sql="SELECT count(DISTINCT dept_name) as departments from department";
$departments_count= $conn->readData_array($sql)[0]['departments'];

$sql="SELECT count(DISTINCT course_code) as courses from course";
$courses_count= $conn->readData_array($sql)[0]['courses'];

//Logged in user session
$userid = $user['userid'];
$sql = "SELECT * FROM user WHERE userid = '$userid'";
$fullname =  $conn->readData_array($sql)[0]['displayname'];
?>
<div class="row" id="small-boxes">
  <div class="col-12 col-sm-6 col-md-3">
	<div class="info-box">
	  <span class="info-box-icon bg-info elevation-1"><i class="fa fa-users"></i></span>

	  <div class="info-box-content">
		<span class="info-box-text">Active Trainees</span>
		<span class="info-box-number">
		  <?php	echo number_format($trainees_count); ?> 
		</span>
	  </div>
	  <!-- /.info-box-content -->
	</div>
	<!-- /.info-box -->
  </div>
  <!-- /.col -->
  <div class="col-12 col-sm-6 col-md-3">
	<div class="info-box mb-3">
	  <span class="info-box-icon bg-danger elevation-1"><i class="fa fa-user-circle"></i></span>

	  <div class="info-box-content">
		<span class="info-box-text">Trainers</span>
		<span class="info-box-number">
		<?php	echo number_format($trainers_count); ?> 
		</span>
	  </div>
	  <!-- /.info-box-content -->
	</div>
	<!-- /.info-box -->
  </div>
  <!-- /.col -->

  <!-- fix for small devices only -->
  <div class="clearfix hidden-md-up"></div>

  <div class="col-12 col-sm-6 col-md-3">
	<div class="info-box mb-3">
	  <span class="info-box-icon bg-success elevation-1"><i class="fa fa-bars"></i></span>

	  <div class="info-box-content">
		<span class="info-box-text">Departments</span>
		<span class="info-box-number">
		<?php	echo number_format($departments_count); ?>
		</span>
	  </div>
	  <!-- /.info-box-content -->
	</div>
	<!-- /.info-box -->
  </div>
  <!-- /.col -->
  <div class="col-12 col-sm-6 col-md-3">
	<div class="info-box mb-3">
	  <span class="info-box-icon bg-grey elevation-1"><i class="far fas fa-flag"></i></span>

	  <div class="info-box-content">
		<span class="info-box-text">Programs</span>
		<span class="info-box-number">
		<?php	echo number_format($courses_count); ?>
	   </span>
	  </div>
	</div>
  </div>
</div>