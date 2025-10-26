<?php
session_start();
require "../../inc/session.php";

$sql="SELECT count(DISTINCT adm) AS trainees FROM student INNER JOIN course ON student.course = course.course_code AND student.level = course.course_level WHERE course.department = '".$_SESSION['department']['dept_code']."' AND student.status = 'Active' AND student.deleted = 0";
$trainees_count= $conn->readData_array($sql)[0]['trainees'];

$sql="SELECT count(DISTINCT trainer_id) as trainers from trainer INNER JOIN department_hod ON department_hod.department = trainer.department WHERE department_hod.department = '".$_SESSION['department']['dept_code']."' ";
$trainers_count= $conn->readData_array($sql)[0]['trainers'];

$sql="SELECT count(DISTINCT class.description) as classes from class INNER JOIN student ON class.description = student.class INNER JOIN course ON student.course = course.course_code INNER JOIN course_level ON course_level.description = course.course_level AND class.level = course_level.stage WHERE course.department = '".$_SESSION['department']['dept_code']."' ";
$classes_count= $conn->readData_array($sql)[0]['classes'];

$sql="SELECT count(DISTINCT course_code) as courses FROM course WHERE department = '".$_SESSION['department']['dept_code']."' ";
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
	  <span class="info-box-icon bg-pink elevation-1"><i class="fa fa-user-circle"></i></span>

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
		<span class="info-box-text">Programs</span>
		<span class="info-box-number">
		<?php	echo number_format($courses_count); ?>
		</span>
	  </div>
	  <!-- /.info-box-content -->
	</div>
	<!-- /.info-box -->
  </div>
  <!-- /.col -->
  <div class="col-12 col-sm-6 col-md-3">
	<div class="info-box mb-3">
	  <span class="info-box-icon bg-yellow elevation-1"><i class="far fas fa-flag"></i></span>

	  <div class="info-box-content">
		<span class="info-box-text">Classes</span>
		<span class="info-box-number">
		<?php	echo number_format($classes_count); ?>
	   </span>
	  </div>
	</div>
  </div>
</div>