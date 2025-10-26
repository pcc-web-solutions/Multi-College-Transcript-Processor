<?php
require "inc/modals.php"; 
function getExpenses(){
	global $conn, $term, $year; $response = array(); $expenses = array();
	$sql = "SELECT expense.sn, expense.id, expense.date, reason, amt, account FROM expense INNER JOIN session ON session.term_name = expense.term AND session.year = expense.year INNER JOIN votehead ON votehead.vh_id = expense.account WHERE expense.term = '$term' AND expense.year = '$year' ORDER BY expense.date DESC";
	if ($conn->numRows($sql) > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$expenses[] = array(
				"sn"=>$row['sn'],
				"code"=>$row['id'],
				"date"=>$row['date'],
				"reason"=>$row['reason'],
				"amount"=>$row['amt'],
				"account"=>$row['account']
			);
		}
		$response = array("status"=>"success", "data"=>$expenses);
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
	<title>Expenses</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<div class="card card-info card-outline">
	<div class="card-header">
		
		<span class="card-title">
			<button type="button" class="btn-info form-control-sm" data-toggle="modal" data-target="#newExpense" onclick="showModal('#newExpense')"><i class="fa fa-plus"></i>&nbspNew</button>
			<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('expense.php')" >
				<i class="fa fa-refresh"></i>&nbsp Refresh list
			</button>
		</span>
	</div>
	<div class="card-body">
		<table id="tblexpenses" class="table-bordered table-head-fixed table-responsive text-nowrap" style="width: 100%">
			<thead>
				<tr style="height: 40px;">
					<th>Sn</th>
					<th>Code</th>
					<th>Date</th>
					<th>Reason</th>
					<th>Amount</th>
					<th>From A/C</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
				<?php $response = getExpenses(); $count=1;
				if ($response['status'] == "success") {
					foreach ($response['data'] as $row) { $sn = $row['sn']; ?>
						<tr>
							<td><?php echo $count ?></td>
							<td contentEditable='true' onblur="edit('editExpense',this,'<?php echo $sn; ?>','id')"><?php echo $row['code'] ?></td>
							<td contentEditable='true' onblur="edit('editExpense',this,'<?php echo $sn; ?>','date')"><?php echo $row['date'] ?></td>
							<td contentEditable='true' onblur="edit('editExpense',this,'<?php echo $sn; ?>','reason')"><?php echo $row['reason'] ?></td>
							<td contentEditable='true' onblur="edit('editExpense',this,'<?php echo $sn; ?>','amt')"><?php echo $row['amount'] ?></td>
							<td contentEditable='true' onblur="edit('editExpense',this,'<?php echo $sn; ?>','account')"><?php echo $row['account'] ?></td>
							<td><button type='button' class='btn-xs btn-flat btn-danger' class='delete' onclick="deleteRecord(this,'delete','expense','sn','<?php echo $sn ?>')"><i class='fa fa-trash'></i> Delete</button></td>
						</tr>
				<?php $count++; } }?>
			</tbody>
		</table>
	</div>
</div>
<script type="text/javascript" src="../inc/save.js"></script>
<script type="text/javascript">
$(document).ready(function(){
	$("button[name='saveExpense']").click(function(){
	  saveExpense();
	})
})
</script>

</body>
<script type="text/javascript">
$(function(){
	$("#tblexpenses").DataTable({
    "responsive": false, "lengthChange": true, "autoWidth": true
  }).buttons().container().appendTo('#tblexpenses_wrapper .col-md-6:eq(0)');
})
</script>
</html>