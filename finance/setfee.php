<?php 
require "inc/modals.php";

function getTermVoteheadFees(){
	global $conn, $term, $year; $response = array(); $termVoteheadFees = array();
	$sql = "SELECT votehead_fee.sn, session.term_name, session.year, votehead.vh_name, fee FROM votehead_fee INNER JOIN session ON votehead_fee.term = session.term_name AND votehead_fee.year = session.year INNER JOIN votehead ON votehead.vh_id = votehead_fee.vh_id WHERE session.term_name = '$term' AND session.year = '$year' ORDER BY votehead.vh_name ASC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$termVoteheadFees[] = array(
				"sn"=>$row['sn'],
				"term"=>$row['term_name'],
				"year"=>$row['year'],
				"votehead"=>$row['vh_name'],
				"fee"=>$row['fee']
			);
		}
		$response = array("status"=>"success", "data"=>$termVoteheadFees);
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
	<title>Set Fee</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<div class="card card-info card-outline">
	<div class="card-header">
		<span class="card-title">
			<button type="button" class="btn-info form-control-sm" data-toggle="modal" onclick="showModal('#newVoteheadFee')"><i class="fa fa-plus"></i>&nbspNew votehead fee</button>

			<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('setfee.php')" >
				<i class="fa fa-refresh"></i>&nbsp Refresh list
			</button>
		</span>
	</div>
	<div class="card-body">
		<table id="tblvhfee" class="table-bordered table-head-fixed table-responsive text-nowrap" style="width: 100%">
			<thead>
				<tr style="height: 40px;">
					<th>Sn</th>
					<th>Term</th>
					<th>Year</th>
					<th>Votehead</th>
					<th>Total Fee</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
				<?php
				$response = getTermVoteheadFees(); $count = 1;
				if ($response['status'] == "success") {
					foreach ($response['data'] as $row) { $sn = $row['sn']; ?>
						<tr>
							<td><?php echo $count ?></td>
							<td contentEditable='true' onblur="edit('editVoteheadFee',this,'<?php echo $sn; ?>','term')"><?php echo $row['term'] ?></td>
							<td contentEditable='true' onblur="edit('editVoteheadFee',this,'<?php echo $sn; ?>','year')"><?php echo $row['year'] ?></td>
							<td contentEditable='true' onblur="edit('editVoteheadFee',this,'<?php echo $sn; ?>','vh_name')"><?php echo $row['votehead'] ?></td>
							<td contentEditable='true' onblur="edit('editVoteheadFee',this,'<?php echo $sn; ?>','fee')"><?php echo $row['fee'] ?></td>
							<td><button type='button' class='btn-xs btn-flat btn-danger' class='delete' onclick="deleteRecord(this,'delete','votehead_fee','sn','<?php echo $sn ?>')"><i class='fa fa-trash'></i> Delete</button></td>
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
	$("#tblvhfee").DataTable({
	  "responsive": false, "lengthChange": true, "autoWidth": true
	}).buttons().container().appendTo('#tblvhfee_wrapper .col-md-6:eq(0)');
})	
</script>
<script type="text/javascript">
$(document).ready(function(){
	$("button[name='setvhfee']").click(function(){
	  saveVoteheadFee();
	})
})
</script>  
</html>