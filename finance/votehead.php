<?php
require "inc/modals.php"; 
function getVoteheads(){
	global $conn; $response = array(); $voteheads = array();
	$sql = "SELECT * FROM votehead ORDER BY vh_name ASC";
	if ($conn->numRows($sql) > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$voteheads[] = array(
				"sn"=>$row['sn'],
				"vhid"=>$row['vh_id'],
				"description"=>$row['vh_name']
			);
		}
		$response = array("status"=>"success", "data"=>$voteheads);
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
	<title>Voteheads</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<div class="card card-info card-outline">
	<div class="card-header">
		<span class="card-title">
			<button type="button" class="btn-info form-control-sm" data-toggle="modal" data-target = "newVotehead" onclick="showModal('#newVotehead')"><i class="fa fa-plus"></i>&nbspNew Votehead</button>
			<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('votehead.php')" >
				<i class="fa fa-refresh"></i>&nbsp Refresh list
			</button>
		</span>
	</div>

	<div class="card-body">
		<table id="tblvoteheads" class="table-bordered table-head-fixed table-responsive text-nowrap" style="width: 100%">
			<thead>
				<tr style="height: 40px;">
					<th>Sn</th>
					<th>Identity</th>
					<th>Votehead</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
				<?php
				$response = getVoteheads(); $count = 1;
				if ($response['status'] == "success") {
					foreach ($response['data'] as $row) { $sn = $row['sn']; ?>
						<tr>
							<td><?php echo $count ?></td>
							<td contentEditable='true' onblur="edit('editVotehead',this,'<?php echo $sn; ?>','vh_id')"><?php echo $row['vhid'] ?></td>
							<td contentEditable='true' onblur="edit('editVotehead',this,'<?php echo $sn; ?>','vh_name')"><?php echo $row['description'] ?></td>
							<td><button type='button' class='btn-xs btn-flat btn-danger' class='delete' onclick="deleteRecord(this,'delete','votehead','sn','<?php echo $sn ?>')"><i class='fa fa-trash'></i> Delete</button></td>
						</tr>
				<?php $count++; } }?>
			</tbody>
		</table>
	</div>
</div>
<script type="text/javascript" src="../inc/save.js"></script>
<script type="text/javascript">
$(document).ready(function(){
	$("button[name='saveVotehead']").click(function(){
	  saveVotehead();
	})
})
</script>

</body>
<script type="text/javascript">
$(function(){
	$("#tblvoteheads").DataTable({
    "responsive": false, "lengthChange": true, "autoWidth": true
  }).buttons().container().appendTo('#tblvoteheads_wrapper .col-md-6:eq(0)');
})
</script>
</html>