<?php
session_start();
require "../inc/session.php";

function getData(){
	global $conn, $term, $year; $response = array(); $data = array();
	$sql = "SELECT distinct course.course_code, course.course_level, CONCAT(course.course_title,' ',course_level.description) AS course_title, COUNT(DISTINCT class.description) AS ttl_classes, COUNT(DISTINCT mark.adm) AS ttl_students FROM mark INNER JOIN student ON student.adm = mark.adm INNER JOIN class ON class.description = student.class INNER JOIN course ON student.course = course.course_code AND student.level = course.course_level INNER JOIN course_level ON course_level.description = course.course_level INNER JOIN department ON department.dept_code = course.department WHERE mark.session = '$term' AND mark.year = '$year' GROUP BY course.course_code ORDER BY course.course_code ASC, course_level.description ASC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$data[] = array(
				"course_code"=>$row['course_code'],
				"course_level"=>$row['course_level'],
				"course_title"=>$row['course_title'],
				"ttl_classes"=>$row['ttl_classes'],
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
			<table id="course_transcript" class="table-bordered table-striped text-nowrap" style="width: 100%;">
				<thead>
					<tr style="height: 40px;">
						<th>#</th>
                        <th>Course Title</th>
                        <th>Total Classes</th>
                        <th>Total Transcripts</th>
                        <th>Action</th>
					</tr>
				</thead>
				<tbody id="student_records">
				<?php 
				$response = getData(); $count=1;
				if ($response['status'] == "success") {
					foreach ($response['data'] as $row) { $course = $row['course_code']; $level = $row['course_level']; ?>
						<tr>
							<td><?php echo $count ?></td>
							<td contenteditable='false'><?php echo $row['course_title'] ?></td>
							<td contenteditable='false'><?php echo $row['ttl_classes'] ?></td>
							<td contenteditable='false'><?php echo $row['ttl_students'] ?></td>
							<td><button type='button' class='btn-xs btn-flat btn-primary' onclick="download('course_transcript','#container',this)"  name='<?php echo $course ?>' id='<?php echo $level ?>' ><i class='fa fa-download'></i> Download Transcript</button></td>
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
	$("#course_transcript").DataTable({
    "responsive": false, "lengthChange": true, "autoWidth": true
  }).buttons().container().appendTo('#course_transcript_wrapper .col-md-6:eq(0)');
})
</script>
</html>