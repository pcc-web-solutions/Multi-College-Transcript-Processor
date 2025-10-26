<?php
session_start();
require "../inc/session.php";

function getDepartments(){
	global $conn, $term, $year; $response = array(); $data = array();
	$sql = "SELECT distinct department.dept_code, department.dept_name, COUNT(DISTINCT mark.course) AS ttl_courses, COUNT(DISTINCT mark.adm) AS ttl_students FROM mark INNER JOIN student ON student.adm = mark.adm INNER JOIN course ON student.course = course.course_code AND student.level = course.course_level INNER JOIN department ON department.dept_code = course.department WHERE mark.session = '$term' AND year = '$year' GROUP BY department.dept_code ORDER BY department.dept_code ASC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$data[] = array(
				"dept_code"=>$row['dept_code'],
				"dept_name"=>$row['dept_name'],
				"ttl_courses"=>$row['ttl_courses'],
				"ttl_students"=>$row['ttl_students']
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
	<div class="card-body">
		<div class="table-responsive">
			<table id="dept_transcript" class="table-bordered table-striped text-nowrap" style="width: 100%;">
				<thead>
					<tr style="height: 40px;">
						<th>#</th>
                        <th>Department Title</th>
                        <th>Total Courses</th>
                        <th>Total Transcripts</th>
                        <th>Action</th>
					</tr>
				</thead>
				<tbody id="student_records">
				<?php 
				$response = getDepartments(); $count=1;
				if ($response['status'] == "success") {
					foreach ($response['data'] as $row) { $dept = $row['dept_code']; ?>
						<tr>
							<td><?php echo $count ?></td>
							<td contenteditable='false'><?php echo $row['dept_name'] ?></td>
							<td contenteditable='false'><?php echo $row['ttl_courses'] ?></td>
							<td contenteditable='false'><?php echo $row['ttl_students'] ?></td>
							<td><button type='button' class='btn-xs btn-flat btn-primary'onclick="download('department_transcript','#container',this)" id='<?php echo $dept ?>' ><i class='fa fa-download'></i> Download Transcript</button></td>
						</tr>
				<?php $count++; } }?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<script type="text/javascript" src="../inc/retrieve.js"></script>

</body>
<script type="text/javascript">
$(function(){
	$("#dept_transcript").DataTable({
    "responsive": false, "lengthChange": true, "autoWidth": true
  }).buttons().container().appendTo('#dept_transcript_wrapper .col-md-6:eq(0)');
})
</script>
</html>