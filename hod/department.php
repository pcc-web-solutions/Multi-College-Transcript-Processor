<?php
require_once "inc/modals.php";

function getDepartments(){
	global $conn; $response = array(); $departments = array();
	$sql = "SELECT * FROM department ORDER BY dept_name ASC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$departments[] = array(
				"sn"=>$row['sn'],
				"code"=>$row['dept_code'],
				"name"=>$row['dept_name'],
				"abbrev"=>$row['abbreviation']
			);
		}
		$response = array("status"=>"success", "data"=>$departments, "rows"=>$numrows);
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
	<title>Departments</title>
</head>
<body>
<div class="card card-info card-outline">
	<div class="card-header">
		<span class="card-title">
			<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal"  onclick="showModal('#newDepartment')" >
				<i class="fa fa-plus"></i>&nbsp New
			</button>

			<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('department.php')" >
				<i class="fa fa-refresh"></i>&nbsp Refresh list
			</button>
		</span>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table id="tbldepartment" class="table-bordered table-head-fixed table-striped text-nowrap" style="width: 100%;">
				<thead>
					<tr style="height: 40px;">
						<th>#</th>
						<th>Sn</th>
						<th>Code</th>
						<th>Department Name</th>
						<th>Abbreviation</th>
						<th>Delete</th>
						<th>Add Course</th>
					</tr>
				</thead>
				<tbody id="dept_records">
				<?php 
				$response = getDepartments(); $count=1;
				if ($response["status"] == "success") {
				foreach ($response['data'] as $row) { $sn = $row['sn']; ?>
					<tr>
						<td><input type='checkbox' name='options' /></td>
						<td><?php echo $count ?></td>
						<td contentEditable='true' onblur="edit('editDepartment',this,'<?php echo $sn; ?>','dept_code')"><?php echo $row['code'] ?></td>
						<td contentEditable='true' onblur="edit('editDepartment',this,'<?php echo $sn; ?>','dept_name')"><?php echo $row['name'] ?></td>
						<td contentEditable='true' onblur="edit('editDepartment',this,'<?php echo $sn; ?>','abbreviation')"><?php echo $row['abbrev'] ?></td>
						<td><button type='button' class='btn-xs btn-flat btn-danger' class='delete' onclick="deleteRecord(this,'delete','department','sn','<?php echo $sn ?>')"><i class='fa fa-trash'></i> Delete</button></td>
						<td><button type='button' class='btn-xs btn-flat btn-info' class='add_course'><i class='fa fa-plus-circle'></i> Add Course</button></td>
					</tr>
				<?php $count++; } } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
</body>
<script type="text/javascript" src="../inc/save.js"></script>
<script type="text/javascript">
	$(function(){
		$("#tbldepartment").DataTable({
		  "responsive": false, "lengthChange": true, "autoWidth": true
		}).buttons().container().appendTo('#tbldepartment_wrapper .col-md-6:eq(0)');
	})
</script>
<script type="text/javascript">
	$(document).ready(function(){
		$("button[name='saveDepartment']").on("click", function(){
		  saveDepartment();
		})
	})
</script> 
</html>