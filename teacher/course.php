<?php
require "inc/modals.php";

function getCourses(){
	global $conn; $response = array(); $courses = array();
	$sql = "SELECT course.sn, department.dept_name, course.course_code, course.course_level, course.examined_by, course.course_type, course.course_title, course.abbrev, course.terms, IF(course.status = 1, 'Active', 'Inactive') AS status FROM course INNER JOIN student ON student.course = course.course_code AND student.level = course.course_level INNER JOIN trainer_unit ON trainer_unit.class = student.class INNER JOIN department ON course.department = department.dept_code INNER JOIN course_level ON course_level.description = course.course_level INNER JOIN course_type ON course_type.code = course.course_type INNER JOIN exam_body ON exam_body.code = course.examined_by WHERE trainer_unit.trainer = '".$_SESSION['teacher']['trainer_id']."' GROUP BY course.course_code, course.course_level ORDER BY course.department ASC, course.course_title ASC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		$count = 0;
		foreach($rows AS $row){
			$courses[] = array(
				"sn"=>$row['sn'],
				"dept"=>$row['dept_name'],
				"level"=>$row['course_level'],
				"type"=>$row['course_type'],
				"code"=>$row['course_code'],
				"title"=>$row['course_title'],
				"abbrev"=>$row['abbrev'],
				"terms"=>$row['terms'],
				"exambody"=>$row['examined_by'],
				"status"=>$row['status']
			);
			$count++;
		}
		$response = array("status"=>"success", "data"=>$courses, "rows"=>$count);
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
			<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal"  onclick="showModal('#NewProgram')" disabled>
				<i class="fa fa-plus"></i>&nbsp New
			</button>

			<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('course.php')" >
				<i class="fa fa-refresh"></i>&nbsp Refresh list
			</button>
		</span>
	</div>
	<div class="card-body">
		<div>
			<table id="tblcourse" class="table-bordered table-head-fixed table-striped text-nowrap table-responsive" style="width: 100%;">
				<thead>
					<tr style="height: 40px;">
						<th>#</th>
						<th>Sn</th>
						<th>Code</th>
						<th>Title</th>
						<th>Level</th>
						<th>Department</th>
						<th>Type</th>
						<th>Abbreviation</th>
						<th>T. Terms</th>
						<th>Exam Body</th>
						<th>Status</th>
						<th>Delete</th>
						<th>Add Unit</th>
					</tr>
				</thead>
				<tbody id="course_records">
				<?php 
				$response = getCourses(); $count=1;
				if($response['status'] == "success"){
					foreach ($response['data'] as $row) { $sn = $row['sn']; ?>
					<tr>
						<td><input type='checkbox' name='options'  disabled /></td>
						<td><?php echo $count ?></td>
						<td contentEditable='false' onblur="edit('editCourse',this,'<?php echo $sn; ?>','course_code')"><?php echo $row['code'] ?></td>
						<td contentEditable='false' onblur="edit('editCourse',this,'<?php echo $sn; ?>','course_title')"><?php echo $row['title'] ?></td>
						<td contentEditable='false' onblur="edit('editCourse',this,'<?php echo $sn; ?>','course_level')"><?php echo $row['level'] ?></td>
						<td contentEditable='false' onblur="edit('editCourse',this,'<?php echo $sn; ?>','department')"><?php echo $row['dept'] ?></td>
						<td contentEditable='false' onblur="edit('editCourse',this,'<?php echo $sn; ?>','course_type')"><?php echo $row['type'] ?></td>
						<td contentEditable='false' onblur="edit('editCourse',this,'<?php echo $sn; ?>','abbrev')"><?php echo $row['abbrev'] ?></td>
						<td contentEditable='false' onblur="edit('editCourse',this,'<?php echo $sn; ?>','terms')"><?php echo $row['terms'] ?></td>
						<td contentEditable='false' onblur="edit('editCourse',this,'<?php echo $sn; ?>','examined_by')"><?php echo $row['exambody'] ?></td>
						<td contentEditable='false'><?php echo $row['status'] ?></td>
						<td><button type='button' class='btn-xs btn-flat btn-danger' class='delete' onclick="deleteRecord(this,'delete','course','sn','<?php echo $sn ?>')" disabled><i class='fa fa-trash'></i> Delete</button></td>
						<td><button type='button' class='btn-xs btn-flat btn-info' class='add_course'><i class='fa fa-plus-circle' disabled></i> Add Unit</button></td>
					</tr>
				<?php $count++; } }?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<script type="text/javascript" src="../inc/save.js"></script>
<script type="text/javascript">
$(function(){
	$("#tblcourse").DataTable({
	  "responsive": false, "lengthChange": true, "autoWidth": true
	}).buttons().container().appendTo('#tblcourse_wrapper .col-md-6:eq(0)');
})

$(document).ready(function(){
	$("button[name='saveCourse']").on("click", function(){
	  saveCourse();
	})
})
</script> 
</body>
   
</html>