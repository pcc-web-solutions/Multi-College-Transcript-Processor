<?php
require "inc/modals.php";
function getClasses(){
	global $conn; $response = array(); $data = array();
	$sql = "SELECT distinct class.sn, class.course, class.level, class.year, class.intake, class.description, count(student.adm) AS total_stds, course.terms AS maximum_terms, class.curr_term, (class.curr_term / course.terms * 100) AS class_progress FROM class LEFT JOIN student ON student.class = class.description INNER JOIN course ON course.course_code = class.course INNER JOIN trainer_unit ON trainer_unit.class = class.description WHERE trainer_unit.trainer = '".$_SESSION['teacher']['trainer_id']."' GROUP BY class.description ORDER BY class.course ASC, class.level ASC, class.intake DESC, class.year DESC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$data[] = array(
				"sn"=>$row['sn'],
				"course"=>$row['course'],
				"level"=>$row['level'],
				"year"=>$row['year'],
				"intake"=>$row['intake'],
				"description"=>$row['description'],
				"maximum_terms"=>$row['maximum_terms'],
				"curr_term"=>$row['curr_term'],
				"class_progress"=>$row['class_progress'],
				"total_stds"=>$row['total_stds']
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
	<title>Departments</title>
</head>
<body>
<div class="card card-info card-outline">
	<div class="card-header">
		<span class="card-title">
			<button type="button" id="newclass" class="btn-sm btn-info btn-flat" data-toggle="modal" data-target="#newClass" onclick="showModal('#newClass')" disabled>
				<i class="fa fa-plus"></i>&nbsp New Class
			</button>

			<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('class.php')" >
				<i class="fa fa-refresh"></i>&nbsp Refresh list
			</button>
		</span>
	</div>
	<div class="card-body">
		<div class="table-responsive" id="cl_records">
			<table id="tblclasses" class="table-bordered table-head-fixed table-striped text-nowrap" style="width: 100%;">
				<thead>
					<tr style="height: 40px;">
						<th>#</th>
						<th>Course</th>
						<th>Level</th>
						<th>Year</th>
						<th>Intake</th>
						<th>Description</th>
						<th>Total Students</th>
						<th>Curr. Term</th>
						<th>Total Terms</th>
						<th>%Age Progress</th>
						<th>Delete</th>
					</tr>
				</thead>
				<tbody id="class_records">
				<?php 
				$response = getClasses(); $count=1;
				if ($response['status'] == "success") {
					foreach ($response['data'] as $row) { $sn = $row['sn']; ?>
						<tr>
							<td><?php echo $count ?></td>
							<td contentEditable='false' onblur="edit('editClass',this,'<?php echo $sn; ?>','course')"><?php echo $row['course'] ?></td>
							<td contentEditable='false' onblur="edit('editClass',this,'<?php echo $sn; ?>','level')"><?php echo $row['level'] ?></td>
							<td contentEditable='false' onblur="edit('editClass',this,'<?php echo $sn; ?>','year')"><?php echo $row['year'] ?></td>
							<td contentEditable='false' onblur="edit('editClass',this,'<?php echo $sn; ?>','intake')"><?php echo $row['intake'] ?></td>
							<td contentEditable='false' onblur="edit('editClass',this,'<?php echo $sn; ?>','description')"><?php echo $row['description'] ?></td>
							<td contentEditable='false'><?php echo $row['total_stds'] ?></td>
							<td contentEditable='false' onblur="edit('editClass',this,'<?php echo $sn; ?>','curr_term')"><?php echo $row['curr_term'] ?></td>
							<td contentEditable='false'><?php echo $row['maximum_terms'] ?></td>
							<td class='project_progress'>
								<div class='progress progress-xs'>
									<div class='progress-bar bg-info' role='progressbar' aria-valuenow=<?php echo $row['class_progress'] ?> aria-valuemin='0' aria-valuemax='100' style='width: <?php echo $row['class_progress'] ?>%'>										
									</div>
								</div>
								<small><?php echo number_format($row['class_progress'], 2)  ?>% Complete</small>
							</td>
							<td><button type='button' class='btn-xs btn-flat btn-danger' class='delete' onclick="deleteRecord(this,'delete','class','sn','<?php echo $sn ?>')" disabled><i class='fa fa-trash'></i> Delete</button></td>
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
	$("#tblclasses").DataTable({
	  "responsive": false, "lengthChange": true, "autoWidth": true
	}).buttons().container().appendTo('#tblclasses_wrapper .col-md-6:eq(0)');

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
	$('select[name="cl_course"]').change(function(){
		$('input[name="cl_level"]').val($(this).children("option:selected").data('extra'))
	})
	$('button[name="saveClass"]').click(function(){
		saveClass()
	})
})
</script>   
</html>