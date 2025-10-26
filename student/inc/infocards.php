<?php
session_start();
$db = $_SESSION['user']['database'];
require "../../inc/session.php";
?>

<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box" style="background-color: darkcyan; color: white;">
      <div class="inner">
        <h5 class="box-value"><?php echo "0%"; ?></h5>
        <p class="box-label">Class Attendance</p>
      </div>
      <div class="icon">
        <i class="ion ion-bag"></i>
      </div>
      <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <!-- small box -->
    <div class="small-box bg-success">
      <div class="inner">
        <h5 class="box-value"><?php echo "0%"; ?></h5>
        <p class="box-label">Course Completion</p>
      </div>
      <div class="icon">
        <i class="ion ion-stats-bars"></i>
      </div>
      <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box" style="background-color: magenta; color: white;">
      <div class="inner">
        <h5 class="box-value"><?php echo "0"; ?></h5>
        <p class="box-label">Assessment Exams</p>
      </div>
      <div class="icon">
        <i class="ion ion-person-add"></i>
      </div>
      <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <!-- small box -->
    <div class="small-box bg-danger">
      <div class="inner">
        <h5 class="box-value"><?php echo "0.00"; ?></h5>

        <p class="box-label">Fee Arrears</p>
      </div>
      <div class="icon">
        <i class="ion ion-pie-graph"></i>
      </div>
      <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

</div>

<style type="text/css">
  .box-label{
    margin: 0px 0px 0px 0px;
  }
  h3{
    padding-top: 1px;
    padding-bottom: 1px;
  }
</style>