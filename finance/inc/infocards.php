<?php
session_start();
require "../../inc/session.php";

$trainees_count; $ttl_fee; $ttl_amt_paid; $ttl_bal;

$sql="SELECT count(DISTINCT adm) AS trainees FROM student WHERE status = 'Active' AND student.deleted = 0";
$trainees_count= $conn->readData_array($sql)[0]['trainees']?? 0;

$sql = "SELECT COUNT(DISTINCT payment.adm) AS total_participants, SUM(votehead_fee.fee) AS total_fee, SUM(payment.amt_paid) AS amt_paid, SUM(votehead_fee.fee)-SUM(payment.amt_paid) AS fee_bal FROM payment INNER JOIN session ON session.term_name = payment.term AND session.year = payment.year INNER JOIN votehead ON votehead.vh_id = payment.votehead_id INNER JOIN votehead_fee ON votehead_fee.vh_id = payment.votehead_id INNER JOIN student ON student.adm = payment.adm WHERE payment.term = '$term' AND payment.year = '$year' AND votehead_fee.term = '$term' AND votehead_fee.year = '$year' GROUP BY payment.votehead_id ORDER BY payment.adm ASC";
$ttl_fee= $conn->readData_array($sql)[0]['total_fee']?? 0;
$ttl_amt_paid= $conn->readData_array($sql)[0]['amt_paid']?? 0;
$ttl_bal= $conn->readData_array($sql)[0]['fee_bal']?? 0;

$sql = "SELECT SUM(amt) AS total_exp FROM expense WHERE term = '$term' AND year = '$year'";
$totalexpenses= $conn->readData_array($sql)[0]['total_exp']?? 0;

//Logged in user session
$userid = $user['userid'];
$sql = "SELECT * FROM user WHERE userid = '$userid'";
$fullname =  $conn->readData_array($sql)[0]['displayname']?? 0;
?>
<div class="row">
  <div class="col-lg-3 col-md-3 col-sm-3">
    <div class="small-box bg-info">
      <div class="inner">
        <h4 class="box-value">
          <?php echo(number_format($trainees_count, 0)); ?>
          </h4>
        <p class="box-label">Active Students</p>
      </div>
      <div class="icon">
        <i class="ion ion-bag"></i>
      </div>
      <a href="#" class="small-box-footer" onclick="alert('Coming soon. still under construction')" >More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-3 col-md-3 col-sm-3">
    <!-- small box -->
    <div class="small-box bg-success">
      <div class="inner">
        <h4 class="box-value">
        <?php echo("<small>Ksh</small>".number_format($ttl_fee, 2));?>   
        </h4>
        <p class="box-label">Expected Fees Collection</p>
      </div>
      <div class="icon">
        <i class="ion ion-stats-bars"></i>
      </div>
      <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-3 col-md-3 col-sm-3">
    <div class="small-box bg-warning">
      <div class="inner">
        <h4 class="box-value">
          <?php echo("<small>Ksh</small>".number_format($ttl_amt_paid , 2));?>
        </h4>
        <p class="box-label">School Fees Collected</p>
      </div>
      <div class="icon">
        <i class="ion ion-person-add"></i>
      </div>
      <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-3 col-md-3 col-sm-3">
    <!-- small box -->
    <div class="small-box bg-danger">
      <div class="inner">
        <h4 class="box-value">
          <?php echo("<small>Ksh</small>".number_format($ttl_bal, 2));?> 
        </h4>
        <p class="box-label">Fees Arrears</p>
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