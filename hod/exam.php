<?php
require_once "inc/modals.php";

function getExams(){
	global $conn, $term, $year; $response = array(); $data = array();
	$sql = "SELECT sn, session, year, exam_code, exam_name, exam_no, entry, analysis FROM exam WHERE session = '$term' AND year = '$year' ORDER BY exam_code ASC, exam_no ASC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$data[] = array(
				"sn"=>$row['sn'],
				"exam_code"=>$row['exam_code'],
				"exam_name"=>$row['exam_name'],
				"exam_no"=>$row['exam_no'],
				"entry"=>$row['entry'],
				"analysis"=>$row['analysis']
			);
		}
		$response = array("status"=>"success", "message"=>"success", "data"=>$data, "rows"=>$numrows);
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
				url: "../inc/save.php",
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
			<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal"  onclick="showModal('#NewExam')" >
				<i class="fa fa-plus"></i>&nbsp New Exam
			</button>

			<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('exam.php')" >
				<i class="fa fa-refresh"></i>&nbsp Refresh list
			</button>
		</span>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table id="tblexams" class="table-bordered table-head-fixed table-striped text-nowrap" style="width: 100%;">
				<thead>
					<tr style="height: 40px;">
						<th>#</th>
						<th>Abbreviation</th>
						<th>Exam Name</th>
						<th>Exam No</th>
						<th>Mark Entry</th>
						<th>Analysis</th>
						<th>Delete</th>
					</tr>
				</thead>
				<tbody id="dept_records">
				<?php
				$response = getExams(); 
				if ($response['message'] == "success") {
				$count=1;
				foreach ($response['data'] as $row) { 
					$sn = $row['sn'];
					if ($row['entry'] == 1) {$entrylabel="Open"; $entrycheck="checked";}else{$entrylabel="Closed"; $entrycheck="";}
					if ($row['analysis'] == 1) {$analysislabel="Open"; $analysischeck="checked";}else{$analysislabel="Closed"; $analysischeck="";}
				?>
					<tr>
						<td><?php echo $count ?></td>
						<td contentEditable='false' onblur="edit('editExam',this,'<?php echo $sn; ?>','exam_code')"><?php echo $row['exam_code'] ?></td>
						<td contentEditable='false' onblur="edit('editExam',this,'<?php echo $sn; ?>','exam_name')"><?php echo $row['exam_name'] ?></td>
						<td contentEditable='false' onblur="edit('editExam',this,'<?php echo $sn; ?>','exam_no')"><?php echo $row['exam_no'] ?></td>
						<td><input type="checkbox" class="entry" id="<?php echo $sn ?>" onclick="toggle_set(this)" <?php echo $entrycheck ?> disabled></input></td>
						<td><input type="checkbox" class="analysis" id="<?php echo $sn ?>" onclick="toggle_set(this)" <?php echo $analysischeck ?> disabled></input></td>
						<td><button type='button' class='btn-xs btn-flat btn-danger' class='delete' onclick="deleteRecord(this,'delete','exam','sn','<?php echo $sn ?>')" disabled><i class='fa fa-trash'></i> Delete</button></td>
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