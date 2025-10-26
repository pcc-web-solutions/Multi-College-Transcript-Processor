<?php
require_once "inc/modals.php";
function getPayments(){
	global $conn, $term, $year; $response = array(); $payments = array();
	$sql = "SELECT * FROM payment INNER JOIN votehead ON votehead.vh_id = payment.votehead_id INNER JOIN student ON student.adm = payment.adm WHERE payment.term = '$term' AND payment.year = '$year' ORDER BY student.adm ASC, payment.p_date DESC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$payments[] = array(
				"sn"=>$row['sn'],
				"pid"=>$row['p_id'],
				"adm"=>$row['adm'],
				"name"=>$row['name'],
				"vh"=>$row['vh_name'],
				"amt"=>$row['amt_paid'],
				"date"=>$row['p_date'],
				"method"=>$row['p_method'],
				"bal"=>""
			);
		}
		$response = array("status"=>"success", "data"=>$payments);
	}
	else{
		$response = array("status"=>"error", "message"=>"no data");
	}
	return $response;
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Payments</title>
</head>
<body>
<div class="card card-info card-outline">
	<div class="card-header">
		<span class="card-title">
			<button type="button" class="btn-info form-control-sm" data-toggle="modal" data-target="#newPayment" onclick="showModal('#newPayment')"><i class="fa fa-plus"></i>&nbspNew payment (Per Student)</button>
			<button type="button" class="btn-secondary form-control-sm" onclick="$('#container').load('bulkpayment.php');"><i class="fa fa-plus"></i>&nbspNew payment (Per Class)</button>
			<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('payment.php')" >
				<i class="fa fa-refresh"></i>&nbsp Refresh list
			</button>
		</span>
			
	</div>
	<div class="card-body">
		<table id="tblpayments" class="table-bordered table-head-fixed text-nowrap table-responsive text-muted">
			<thead>
				<tr style="height: 40px;">
					<th>Sn</th>
					<th>Code</th>
					<th>Adm</th>
					<th>Name</th>
					<th>Votehead</th>
					<th>Amt. Paid</th>
					<th>Date Paid</th>
					<th>Method</th>
					<th>Balance</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody id="pmt_records">
				<?php 
				$response = getPayments(); $count=1;
				if ($response['status'] == "success") {
				foreach ($response['data'] as $row) { $sn = $row['sn']; ?>
					<tr>
						<td><?php echo $count ?></td>
						<td contentEditable='true' onblur="edit('editPayment',this,'<?php echo $sn; ?>','p_id')"><?php echo $row['pid'] ?></td>
						<td contentEditable='true' onblur="edit('editPayment',this,'<?php echo $sn; ?>','adm')"><?php echo $row['adm'] ?></td>
						<td contentEditable='true' onblur="edit('editPayment',this,'<?php echo $sn; ?>','name')"><?php echo $row['name'] ?></td>
						<td contentEditable='true' onblur="edit('editPayment',this,'<?php echo $sn; ?>','vh_name')"><?php echo $row['vh'] ?></td>
						<td contentEditable='true' onblur="edit('editPayment',this,'<?php echo $sn; ?>','amt_paid')"><?php echo $row['amt'] ?></td>
						<td contentEditable='true' onblur="edit('editPayment',this,'<?php echo $sn; ?>','p_date')"><?php echo $row['date'] ?></td>
						<td contentEditable='true' onblur="edit('editPayment',this,'<?php echo $sn; ?>','p_method')"><?php echo $row['method'] ?></td>
						<td contentEditable='false'><?php echo $row['bal'] ?></td>
						<td><button type='button' class='btn-xs btn-flat btn-danger' class='delete' onclick="deleteRecord(this,'delete','payment','sn','<?php echo $sn ?>')"><i class='fa fa-trash'></i> Delete</button></td>
					</tr>
				<?php $count++; } }?>
			</tbody>
		</table>
	</div>
</div>
</body>
<script type="text/javascript" src="../inc/save.js"></script>
<script type="text/javascript">
$(function(){
	$("#tblpayments").DataTable({
	  "responsive": false, "lengthChange": true, "autoWidth": true
	}).buttons().container().appendTo('#tblpayments_wrapper .col-md-6:eq(0)');

	//Initialize Select2 Elements
	$('.select2').select2()

	//Initialize Select2 Elements
	$('.select2bs4').select2({
		theme: 'bootstrap4'
	})
})	
</script> 

<script type="text/javascript">
$(document).ready(function(){
	$('button[name="savePayment"]').click(function(){
		savePayment()
	})
})
</script>   
</html>