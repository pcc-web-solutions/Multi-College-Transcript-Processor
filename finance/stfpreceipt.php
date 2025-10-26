<?php
require_once 'inc/select.php';
function getFpreceipts(){
	global $conn, $term, $year; $response = array(); $fpreceipts = array();
	$sql = "SELECT student.adm, student.name, student.course, CONCAT(course.course_title, ' ', student.level) AS course_name, student.class, COUNT(DISTINCT payment.p_date) AS total_receipts FROM student INNER JOIN course ON student.course = course.course_code AND student.level = course.course_level INNER JOIN payment ON payment.adm = student.adm INNER JOIN session ON payment.term = session.term_name AND payment.year = session.year WHERE payment.term = '$term' AND payment.year = '$year' GROUP BY student.adm ORDER BY course ASC, level DESC, student.adm ASC;";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$fpreceipts[] = array(
				"adm"=>$row['adm'],
				"name"=>$row['name'],
				"class"=>$row['class'],
				"count"=>$row['total_receipts']
			);
		}
		$response = array("status"=>"success", "data"=>$fpreceipts, "rows"=>$numrows);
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
	<title>Payment Receipts</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<div class="card card-info card-outline">
	<div class="card-header">
		<h4 class="card-title">Student Fee Payment Receipts for this term session</h4>
	</div>
	<div class="card-body">
		<div class="table-responsive">
		<table id="std_receipts" class="table-bordered table-head-fixed table-responsive text-nowrap" style="width: 100%">
			<thead>
				<tr>
					<th>Sn</th>
					<th>Adm</th>
					<th>Name</th>
					<th>Class</th>
					<th>Total Receipts</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php 
				$response = getFpreceipts(); $count=1;
				if ($response['status'] == "success") {
				foreach ($response['data'] as $row) {?>
					<tr>
						<td><?php echo $count ?></td>
						<td contentEditable='false' ><?php echo $row['adm'] ?></td>
						<td contentEditable='false' ><?php echo $row['name'] ?></td>
						<td contentEditable='false' ><?php echo $row['class'] ?></td>
						<td contentEditable='false' ><?php echo $row['count'] ?></td>
						<td><button type='button' class='btn-xs btn-flat btn-primary' onclick="download('fee_payment_receipt','#container',this)" id="<?php echo $row['adm'] ?>" ><i class='fa fa-download'></i> Download Receipt(s)</button></td>
					</tr>
				<?php $count++; } }?>
			</tbody>
		</table>
		</div>
		</div>
	</div>
</div>
</body>
<script type="text/javascript" src="../inc/save.js"></script>
<script type="text/javascript">
$(function(){
	$("#std_receipts").DataTable({
	  "responsive": false, "lengthChange": true, "autoWidth": true
	}).buttons().container().appendTo('#std_receipts_wrapper .col-md-6:eq(0)');
})	
</script>   
</html>