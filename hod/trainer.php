<?php 
require "inc/modals.php";

function getTrainers(){
	global $conn; $response = array(); $data = array();
	$sql = "SELECT DISTINCT trainer.trainer_id, trainer.sn, trainer.first_name, trainer.last_name, trainer.gender, trainer.email, trainer.phone_no, department.dept_name, empl_terms FROM trainer INNER JOIN employment_term ON employment_term.description = trainer.empl_terms INNER JOIN department ON department.dept_code = trainer.department WHERE department.dept_code = '".$_SESSION['department']['dept_code']."' ORDER BY trainer.trainer_id ASC, department.dept_name ASC, empl_terms DESC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$data[] = array(
				"sn"=>$row['sn'],
				"code"=>$row['trainer_id'],
				"firstname"=>$row['first_name'],
				"lastname"=>$row['last_name'],
				"gender"=>$row['gender'],
				"email"=>$row['email'],
				"phone"=>$row['phone_no'],
				"dept"=>$row['dept_name'],
				"emplterm"=>$row['empl_terms']
			);
		}
		$response = array("status"=>"success", "data"=>$data, "rows"=>$numrows);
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
	<title>Registered Trainers</title>
</head>
<body>
<div class="card card-info card-outline">
	<div class="card-header">
		<span class="card-title">
			<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal" onclick="showModal('#newTrainer')">
				<i class="fa fa-plus"></i>&nbsp New
			</button>
			
			<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('trainer.php')" >
				<i class="fa fa-refresh"></i>&nbsp Refresh list
			</button>
		</span>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table id="trainerdata" class="table-bordered table-striped table-head-fixed text-nowrap" style="width: 100%;">
				<thead>
					<tr style="height: 40px;">
						<th>#</th>
                        <th>Code</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Gender</th>
                        <th>Email address</th>
                        <th>Contact</th>
                        <th>Department</th>
                        <th>Employment Term</th>
                        <th>Delete</th>
					</tr>
				</thead>
				<tbody id="trainer_records">
				<?php 
				$response = getTrainers(); $count=1;
				if ($response['status'] == "success") {
					foreach ($response['data'] as $row) { $sn = $row['sn']; ?>
						<tr>
							<td><?php echo $count ?></td>
							<td contentEditable='true' onblur="edit('editTrainer',this,'<?php echo $sn; ?>','trainer_id')"><?php echo $row['code'] ?></td>
							<td contentEditable='true' onblur="edit('editTrainer',this,'<?php echo $sn; ?>','first_name')"><?php echo $row['firstname'] ?></td>
							<td contentEditable='true' onblur="edit('editTrainer',this,'<?php echo $sn; ?>','last_name')"><?php echo $row['lastname'] ?></td>
							<td contentEditable='true' onblur="edit('editTrainer',this,'<?php echo $sn; ?>','gender')"><?php echo $row['gender'] ?></td>
							<td contentEditable='true' onblur="edit('editTrainer',this,'<?php echo $sn; ?>','email')"><?php echo $row['email'] ?></td>
							<td contentEditable='true' onblur="edit('editTrainer',this,'<?php echo $sn; ?>','phone_no')"><?php echo $row['phone'] ?></td>
							<td contentEditable='true' onblur="edit('editTrainer',this,'<?php echo $sn; ?>','department')"><?php echo $row['dept'] ?></td>
							<td contentEditable='true' onblur="edit('editTrainer',this,'<?php echo $sn; ?>','empl_terms')"><?php echo $row['emplterm'] ?></td>
							<td><button type='button' class='btn-xs btn-flat btn-danger' class='delete' onclick="deleteRecord(this,'delete','trainer','sn','<?php echo $sn ?>')"><i class='fa fa-trash'></i> Delete</button></td>
						</tr>
				<?php $count++; } }?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<script type="text/javascript" src="../inc/save.js"></script>
</body>

<script type="text/javascript">
$(function(){
	$("#trainerdata").DataTable({
    "responsive": false, "lengthChange": true, "autoWidth": true
  }).buttons().container().appendTo('#trainerdata_wrapper .col-md-6:eq(0)');
})
</script>
<script type="text/javascript">
$(document).ready(function(){
	$("button[name='saveTrainer']").on("click",function(){
	  saveTrainer();
	})
})
</script>
</html>