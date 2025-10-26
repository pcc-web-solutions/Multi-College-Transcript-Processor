<?php
require "inc/modals.php";

function getStudents(){
	global $conn; $response = array(); $data = array();
	$sql = "SELECT DISTINCT adm, student.sn, name, gender, dob, doa, email, id_no, phone_no, student.course, student.level, student.intake, student.status FROM student INNER JOIN trainer_unit ON trainer_unit.class = student.class INNER JOIN intake ON intake.abbrev = student.intake INNER JOIN course ON course.course_code = student.course INNER JOIN course_level ON course_level.description = student.level WHERE trainer_unit.trainer = '".$_SESSION['teacher']['trainer_id']."' ORDER BY adm ASC, course ASC, student.intake DESC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$data[] = array(
				"sn"=>$row['sn'],
				"adm"=>$row['adm'],
				"name"=>$row['name'],
				"gender"=>$row['gender'],
				"dob"=>$row['dob'],
				"doa"=>$row['doa'],
				"email"=>$row['email'],
				"id_no"=>$row['id_no'],
				"phone_no"=>$row['phone_no'],
				"course"=>$row['course'],
				"level"=>$row['level'],
				"intake"=>$row['intake'],
				"status"=>$row['status']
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
	<title>Registered Students</title>
</head>
<body>
<div class="card card-info card-outline">
	<div class="card-header">
		<span class="card-title">
			<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal" onclick="showModal('#newStudent')">
				<i class="fa fa-plus"></i>&nbsp New
			</button>
			
			<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('student.php')" >
				<i class="fa fa-refresh"></i>&nbsp Refresh list
			</button>
		</span>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table id="studentdata" class="table-bordered table-striped text-nowrap" style="width: 100%;">
				<thead>
					<tr style="height: 40px;">
						<th>#</th>
                        <th>Adm. No</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>D.O.B</th>
                        <th>D.O.A</th>
                        <th>Email</th>
                        <th>ID No</th>
                        <th>Contact</th>
                        <th>Course</th>
                        <th>Level</th>
                        <th>Intake</th>
                        <th>Status</th>
                        <th>Actions</th>
					</tr>
				</thead>
				<tbody id="student_records">
				<?php 
				$response = getStudents(); $count=1;
				if ($response['status'] == "success") {
					foreach ($response['data'] as $row) { $sn = $row['sn']; ?>
						<tr>
							<td><?php echo $count ?></td>
							<td contentEditable='false' onblur="edit('editStudent',this,'<?php echo $sn; ?>','adm')"><?php echo $row['adm'] ?></td>
							<td contentEditable='false' onblur="edit('editStudent',this,'<?php echo $sn; ?>','name')"><?php echo $row['name'] ?></td>
							<td contentEditable='false' onblur="edit('editStudent',this,'<?php echo $sn; ?>','gender')"><?php echo $row['gender'] ?></td>
							<td contentEditable='false' onblur="edit('editStudent',this,'<?php echo $sn; ?>','dob')"><?php echo $row['dob'] ?></td>
							<td contentEditable='false' onblur="edit('editStudent',this,'<?php echo $sn; ?>','doa')"><?php echo $row['doa'] ?></td>
							<td contentEditable='false' onblur="edit('editStudent',this,'<?php echo $sn; ?>','email')"><?php echo $row['email'] ?></td>
							<td contentEditable='false' onblur="edit('editStudent',this,'<?php echo $sn; ?>','id_no')"><?php echo $row['id_no'] ?></td>
							<td contentEditable='false' onblur="edit('editStudent',this,'<?php echo $sn; ?>','phone_no')"><?php echo $row['phone_no'] ?></td>
							<td contentEditable='false' onblur="edit('editStudent',this,'<?php echo $sn; ?>','course')"><?php echo $row['course'] ?></td>
							<td contentEditable='false' onblur="edit('editStudent',this,'<?php echo $sn; ?>','level')"><?php echo $row['level'] ?></td>
							<td contentEditable='false' onblur="edit('editStudent',this,'<?php echo $sn; ?>','intake')"><?php echo $row['intake'] ?></td>
							<td contentEditable='false' onblur="edit('editStudent',this,'<?php echo $sn; ?>','status')"><?php echo $row['status'] ?></td>
							<td><button type='button' class='btn-xs btn-flat btn-danger' class='delete' onclick="deleteRecord(this,'delete','student','sn','<?php echo $sn ?>')" disabled><i class='fa fa-trash'></i> Delete</button></td>
						</tr>
				<?php $count++; } }?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<script type="text/javascript" src="../inc/save.js"></script>
<script type="text/javascript">
$(document).ready(function(){
	$("button[name='saveStudent']").click(function(){
	  saveStudent();
	})

	$('select[name="std_course"]').change(function(){
		$('input[name="std_level"]').val($(this).children("option:selected").data('extra'))
	})
})
</script>

</body>
<script type="text/javascript">
$(function(){
	$("#studentdata").DataTable({
    "responsive": false, "lengthChange": true, "autoWidth": true
  }).buttons().container().appendTo('#studentdata_wrapper .col-md-6:eq(0)');
})
</script>
</html>