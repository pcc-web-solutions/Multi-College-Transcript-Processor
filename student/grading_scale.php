<?php
require_once "inc/modals.php";

function getGradeScale(){
	global $conn; $response = array(); $data = array();
	$sql = "SELECT DISTINCT sn, curriculum, min_mark, max_mark, grade_value AS value, grade AS description FROM grading ORDER BY curriculum ASC, value ASC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$data[] = array(
				"sn"=>$row['sn'],
				"curriculum"=>$row['curriculum'],
				"min_mark"=>$row['min_mark'],
				"max_mark"=>$row['max_mark'],
				"value"=>$row['value'],
				"description"=>$row['description']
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
	<title>Exam</title>
	<script type="text/javascript">
		function toggle_set(obj){
			var column = $(obj).attr('class');
			var sn = $(obj).attr('id');
			var value = $(obj).prop("checked");

			$.ajax({
				url: "inc/save.php",
				method: "post",
				data: {toggle_set_exam:"toggle_set_exam", column:column, value:value, sn:sn},
				dataType: "json",
				success: function(response){
					if (response.status == "success") {
						Toast.fire({icon:"success", title:response.message})
					}else{Toast.fire({icon:"error", title:response.message})}
				},
				error: function(){
					Toast.fire({icon:"error",title:response.message})
				}
			})
		}
	</script>
</head>
<body>
<div class="card card-info card-outline">
	<div class="card-header">
		<span class="card-title">
			<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal"  onclick="showModal('#NewGradingScale')" disabled>
				<i class="fa fa-plus"></i>&nbsp New Scale
			</button>

			<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('grading_scale.php')" >
				<i class="fa fa-refresh"></i>&nbsp Refresh
			</button>
		</span>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table id="tblexams" class="table-bordered table-head-fixed table-striped text-nowrap" style="width: 100%;">
				<thead>
					<tr style="height: 40px;">
						<th>#</th>
						<th>Exam Body</th>
						<th>Min Score</th>
						<th>Max Score</th>
						<th>Grade Value</th>
						<th>Desciption</th>
						<!-- <th>Delete</th> -->
					</tr>
				</thead>
				<tbody id="dept_records">
				<?php 
				$response = getGradeScale(); $count=1;
				if ($response["status"] == "success") {
				foreach ($response['data'] as $row) { 
					$sn = $row['sn'];
				?>
					<tr>
						<td><?php echo $count ?></td>
						<td contentEditable='false' onblur="edit('editGradeScale',this,'<?php echo $sn; ?>','curriculum')"><?php echo $row['curriculum'] ?></td>
						<td contentEditable='false' onblur="edit('editGradeScale',this,'<?php echo $sn; ?>','min_mark')"><?php echo $row['min_mark'] ?></td>
						<td contentEditable='false' onblur="edit('editGradeScale',this,'<?php echo $sn; ?>','max_mark')"><?php echo $row['max_mark'] ?></td>
						<td contentEditable='false' onblur="edit('editGradeScale',this,'<?php echo $sn; ?>','grade_value')"><?php echo $row['value'] ?></td>
						<td contentEditable='false' onblur="edit('editGradeScale',this,'<?php echo $sn; ?>','grade')"><?php echo $row['description'] ?></td>
						<!-- <td><button type='button' class='btn-xs btn-flat btn-danger' class='delete' onclick="deleteRecord(this,'delete','grading','sn','<?php echo $sn ?>')"><i class='fa fa-trash'></i> Delete</button></td> -->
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
		$("#tblexams").DataTable({
		  "responsive": false, "lengthChange": true, "autoWidth": true
		}).buttons().container().appendTo('#tblexams_wrapper .col-md-6:eq(0)');
	})
</script>
<script type="text/javascript">
	$(document).ready(function(){
		$("button[name='saveExam']").on("click", function(){
		  saveExam();
		})
	})
</script> 
</html>