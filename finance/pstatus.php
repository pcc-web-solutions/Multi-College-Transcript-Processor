<?php
require_once "inc/modals.php";
function getPstatus(){
	global $conn, $term, $year; $response = array(); $expenses = array();
	$sql = "SELECT student.adm, student.name, votehead.vh_name, votehead_fee.fee AS total_fee, SUM(payment.amt_paid) AS amt_paid, votehead_fee.fee-SUM(payment.amt_paid) AS fee_bal FROM payment INNER JOIN session ON session.term_name = payment.term AND session.year = payment.year INNER JOIN votehead ON votehead.vh_id = payment.votehead_id INNER JOIN votehead_fee ON votehead_fee.vh_id = payment.votehead_id INNER JOIN student ON student.adm = payment.adm WHERE payment.term = '$term' AND payment.year = '$year' AND votehead_fee.term = '$term' AND votehead_fee.year = '$year' GROUP BY student.adm, votehead.vh_name ORDER BY payment.adm ASC, votehead.vh_name ASC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$status = number_format(($row['amt_paid']/$row['total_fee'])*100, 0);
			$expenses[] = array(
				"adm"=>$row['adm'],
				"name"=>$row['name'],
				"votehead"=>$row['vh_name'],
				"ttlfee"=>number_format($row['total_fee'], 2),
				"amtpaid"=>number_format($row['amt_paid'], 2),
				"currbal"=>number_format($row['fee_bal'], 2),
				"status"=>$status
			);
		}
		$response = array("status"=>"success", "data"=>$expenses, "rows"=>$numrows);
	}
	else{
		$response = array("status"=>"error", "message"=>"no data");
	}
	return $response;
}

?>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Payment Status</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<div class="card card-info card-outline">
	<div class="card-header">
		<h5 class="card-title text-muted">Fees payment progress on every votehead</h5 class="card-title text-muted">
	</div>
	<div class="card-body">
		<div class=" text-muted">
			<table id="tblpstatus" class="table-bordered table-head-fixed table-responsive" style="width: 100%">
				<thead>
					<tr style="height: 40px;">
						<th>Sn</th>
						<th>Adm. No</th>
						<th>Full Name</th>
						<th>Votehead</th>
						<th>Total Fee</th>
						<th>Amount Paid</th>
						<th>Curr. Bal</th>
						<th>Status</th>
					</tr>
				</thead>
				<tbody id="pmt_status_data">
					<?php 
					$response = getPstatus(); $count=1;
					if ($response['status'] == "success") {
					foreach ($response['data'] as $row) { ?>
						<tr>
							<td><?php echo $count ?></td>
							<td contentEditable='false' ><?php echo $row['adm'] ?></td>
							<td contentEditable='false' ><?php echo $row['name'] ?></td>
							<td contentEditable='false' ><?php echo $row['votehead'] ?></td>
							<td contentEditable='false' ><?php echo $row['ttlfee'] ?></td>
							<td contentEditable='false' ><?php echo $row['amtpaid'] ?></td>
							<td contentEditable='false' ><?php echo $row['currbal'] ?></td>
							<td class='project_progress'>
								<div class='progress progress-xs'>
									<div class='progress-bar bg-info' role='progressbar' aria-valuenow=<?php echo $row['status'] ?> aria-valuemin='0' aria-valuemax='100' style='width: <?php echo $row['status'] ?>%'>										
									</div>
								</div>
								<small><?php echo number_format($row['status'], 2)  ?>% Complete</small>
							</td>
						</tr>
					<?php $count++; } }?>
				</tbody>
			</table>
		</div>
	</div>
</div>
</body>
<script type="text/javascript" src="../inc/save.js"></script>
<script type="text/javascript">
$(function(){
	$("#tblpstatus").DataTable({
	  "responsive": false, "lengthChange": true, "autoWidth": true
	}).buttons().container().appendTo('#tblpstatus_wrapper .col-md-6:eq(0)');
})	
</script>   
</html>