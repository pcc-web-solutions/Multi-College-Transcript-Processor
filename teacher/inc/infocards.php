<?php
session_start();
require "../../inc/session.php";

$sql="SELECT count(DISTINCT adm) AS trainees FROM trainer_unit INNER JOIN unit ON trainer_unit.unit = unit.unit_code INNER JOIN course ON unit.course = course.course_code AND unit.level = course.course_level INNER JOIN student ON trainer_unit.class = student.class INNER JOIN class ON trainer_unit.class = class.description WHERE trainer_unit.trainer = '".$_SESSION['teacher']['trainer_id']."' AND student.status = 'Active' AND student.deleted = 0 ";
$trainees_count= $conn->readData_array($sql)[0]['trainees'];

$sql="SELECT count(DISTINCT trainer_unit.unit) AS units from trainer_unit WHERE trainer = '".$_SESSION['teacher']['trainer_id']."'";
$units_count= $conn->readData_array($sql)[0]['units'];

$sql="SELECT count(DISTINCT trainer_unit.class) AS classes from trainer_unit WHERE trainer = '".$_SESSION['teacher']['trainer_id']."' ";
$classes_count= $conn->readData_array($sql)[0]['classes'];

$sql="SELECT count(DISTINCT course.course_code) as courses from trainer_unit INNER JOIN unit ON trainer_unit.unit = unit.unit_code INNER JOIN course ON unit.course = course.course_code AND unit.level = course.course_level LEFT JOIN student ON student.course = course.course_code AND student.level = course.course_level LEFT JOIN class ON trainer_unit.class = class.description WHERE trainer_unit.trainer = '".$_SESSION['teacher']['trainer_id']."' AND  student.status = 'Active' AND student.deleted = 0 ";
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
	  <span class="info-box-icon bg-success elevation-1"><i class="fa fa-user-circle"></i></span>

	  <div class="info-box-content">
		<span class="info-box-text">Assigned Classes</span>
		<span class="info-box-number">
		<?php	echo number_format($classes_count); ?> 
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
	  <span class="info-box-icon bg-warning elevation-1"><i class="fa fa-bars"></i></span>

	  <div class="info-box-content">
		<span class="info-box-text">Assigned Units</span>
		<span class="info-box-number">
		<?php	echo number_format($units_count); ?>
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
		<span class="info-box-text">Assigned Courses</span>
		<span class="info-box-number">
		<?php	echo number_format($courses_count); ?>
	   </span>
	  </div>
	</div>
  </div>
</div>