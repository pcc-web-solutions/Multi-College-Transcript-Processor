<?php
session_start();
require "../inc/session.php";

function getData(){
	global $conn, $term, $year; $response = array(); $data = array();
	$sql = "SELECT DISTINCT mark.adm, student.name, class.description AS class FROM mark INNER JOIN student ON student.adm = mark.adm INNER JOIN class ON class.description = student.class INNER JOIN course ON mark.course = course.course_code AND mark.level = course.course_level WHERE mark.session = '$term' AND mark.year = '$year' GROUP BY mark.adm ORDER BY mark.adm ASC, class DESC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$data[] = array(
				"adm"=>$row['adm'],
				"name"=>$row['name'],
				"class"=>$row['class']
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
			<table id="student_transcript" class="table-bordered table-striped text-nowrap" style="width: 100%;">
				<thead>
					<tr style="height: 40px;">
						<th>#</th>
                        <th>Adm No</th>
                        <th>Student Name</th>
                        <th>Class</th>
                        <th>Action</th>
					</tr>
				</thead>
				<tbody id="student_records">
				<?php 
				$response = getData(); $count=1;
				if ($response['status'] == "success") {
					foreach ($response['data'] as $row) { $adm = $row['adm']; ?>
						<tr>
							<td><?php echo $count ?></td>
							<td contenteditable='false'><?php echo $row['adm'] ?></td>
							<td contenteditable='false'><?php echo $row['name'] ?></td>
							<td contenteditable='false'><?php echo $row['class'] ?></td>
							<td><button type='button' class='btn-xs btn-flat btn-primary'onclick="download('student_transcript','#container',this)" id='<?php echo $adm ?>' ><i class='fa fa-download'></i> Download Transcript</button></td>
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
	$("#student_transcript").DataTable({
    "responsive": false, "lengthChange": true, "autoWidth": true
  }).buttons().container().appendTo('#student_transcript_wrapper .col-md-6:eq(0)');
})
</script>
</html>