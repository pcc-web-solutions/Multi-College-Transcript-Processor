<?php
session_start();
$db = $_SESSION['user']['database'];
require_once "../../inc/server.php";
$conn = new DBController('es');

$t_insts = "SELECT COUNT(DISTINCT inst_id) AS total_institutions FROM institution";

?>

<div class="row">
  <div class="col-lg-2 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h5 class="box-value"><?php echo $conn->readData_array($t_insts)[0]['total_institutions'] ?></h5>
        <p class="box-label">Institutions</p>
      </div>
      <div class="icon">
        <i class="ion ion-bag"></i>
      </div>
      <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-2 col-6">
    <!-- small box -->
    <div class="small-box bg-success">
      <div class="inner">
        <h5 class="box-value">0</h5>
        <p class="box-label">Departments</p>
      </div>
      <div class="icon">
        <i class="ion ion-stats-bars"></i>
      </div>
      <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-2 col-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h5 class="box-value">0</h5>
        <p class="box-label">Courses</p>
      </div>
      <div class="icon">
        <i class="ion ion-person-add"></i>
      </div>
      <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-2 col-6">
    <!-- small box -->
    <div class="small-box bg-danger">
      <div class="inner">
        <h5 class="box-value">0</h5>

        <p class="box-label">Units</p>
      </div>
      <div class="icon">
        <i class="ion ion-pie-graph"></i>
      </div>
      <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-2 col-6">
    <!-- small box -->
    <div class="small-box" style="background-color: darkcyan; color: white;">
      <div class="inner">
        <h5 class="box-value">0</h5>
        <p class="box-label">Teachers</p>
      </div>
      <div class="icon">
        <i class="ion ion-pie-graph"></i>
      </div>
      <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-2 col-6">
    <!-- small box -->
    <div class="small-box" style="background-color: magenta; color: white;">
      <div class="inner">
        <h5 class="box-value">0</h5>
        <p class="box-label">Students</p>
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