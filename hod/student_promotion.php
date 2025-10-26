<?php	
include("inc/modals.php");

function getStudents(){
	global $conn, $term, $year; $response = array(); $data = array();
	$sql = "SELECT DISTINCT promotion_request.adm, promotion_request.sn, student.name, student.course, course.course_title, student.level AS curr_level, course_level.stage AS curr_stage, student.class AS curr_class, promotion_request.level AS req_level, promotion_request.class AS req_class FROM promotion_request INNER JOIN student ON student.adm = promotion_request.adm INNER JOIN course ON course.course_code = student.course INNER JOIN course_level ON course_level.description = student.level INNER JOIN department ON course.department = department.dept_code WHERE department.dept_code = '".$_SESSION['department']['dept_code']."' AND promotion_request.term = '$term' AND promotion_request.year = '$year' ORDER BY student.course ASC, student.level DESC, promotion_request.req_date DESC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		$count = 0;
		foreach($rows AS $row){
			$course = $row['course'];
			$sql = "";
			$data[] = array(
				"sn"=>$row['sn'],
				"adm"=>$row['adm'],
				"name"=>$row['name'],
				"course_title"=>$row['course_title'],
				"level"=>$row['level'],
				"course_code"=>$row['course'],
				"stage"=>$row['stage']
			);
			$count++;
		}
		$response = array("status"=>"success", "data"=>$data, "rows"=>$count);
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
	<title>Student Classes</title>
	<style type="text/css">
		table tr td{
			width: auto;
		}
		select, select:focus{
			background-color: inherit;
			border-color: inherit;
			border-radius: none;
		}
	</style>
	<script type="text/javascript">
		function load_classes(obj, course, level){
			$.ajax({
	            url: 'request/select_class_for_unit_allocation.php',
	            type: 'post',
	            data: {selected_course:course, selected_level:level},
	            dataType: 'json',
	            success:function(response){
	                var len = response.length;
	                $(obj).empty();
	                $(obj).append("<option value=''>--select class--</option>");
					for( var i = 0; i < len; i++){
	                    var class_name = response[i]['class_name'];
	                    $(obj).append("<option value='"+class_name+"'>"+class_name+"</option>");
	                }
	            } 
	        });
		}

		function map(){
			var temp_adms = []; var adms = []; var classes = []; var data = [];
			var value; var count = 0;

			document.querySelectorAll('td.adms[contenteditable="false"]').forEach(td=>{
				temp_adms.push(td.textContent.trim());
			});

			$('select[name="class[]"]').each(function(){
				value = $(this).children("option:selected").val();
				if(value != ""){
					classes.push(value);
					adms.push(temp_adms[count]);
				}count++;
			});

			$.ajax({
	            url: 'inc/edit.php',
	            type: 'post',
	            data: {request:'map_std_to_class', column:'class', value:classes, sn:adms},
	            dataType: 'json',
	            success:function(response){
	               if(response.status == "success"){
	               		Toast.fire({icon: "success", title: response.message});
	               		count = 0;
	               }else{Toast.fire({icon: "error", title: response.message})}
	            },
	            error: function(){
	            	Toast.fire({icon: "error", title: response.message})
	            } 
	        });
		}
	</script>
</head>
<body>

<div class="card card-info card-outline">
	<div class="card-header">
		<span class="card-title">
			<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal"  onclick="showModal('#newPromotion')" >
				<i class="fa fa-plus"></i>&nbsp New Promotion Request
			</button>
			<button type="button" class="btn-sm btn-secondary btn-flat" data-toggle="modal"  onclick="showModal('#newClass')" >
				<i class="fa fa-plus"></i>&nbsp New Class
			</button>
			<button type="button" class="btn-sm btn-primary btn-flat" data-toggle="modal"  onclick="showModal('#newStudent')" >
				<i class="fa fa-plus"></i>&nbsp New Student
			</button>
			<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('student_promotion.php')" >
				<i class="fa fa-refresh"></i>&nbsp Refresh list
			</button>
		</span>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table id="tblstd_class" class="table-bordered table-head-fixed table-striped text-nowrap" style="width: 100%;">
				<thead>
					<tr style="height: 40px;">
						<th>#</th>
						<th>Adm</th>
						<th>Name</th>
						<th>Course Code</th>
						<th>Course Title</th>
						<th>Curr. Level</th>
						<th>Curr. Class</th>
						<th>Req. Level</th>
						<th>Req. Class</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody id="std_class_map_records">
				<?php 
				$response = getStudents(); $count=1;
				if($response['status'] == "success"){
					foreach ($response['data'] as $row) { $sn = $row['sn']; ?>
					<tr>
						<td><?php echo $count ?></td>
						<td contentEditable='false' class="adms"><?php echo $row['adm'] ?></td>
						<td contentEditable='false'><?php echo $row['name'] ?></td>
						<td contentEditable='false'><?php echo $row['course_code'] ?></td>
						<td contentEditable='false'><?php echo $row['course_title'] ?></td>
						<td contentEditable='false'><?php echo $row['level'] ?></td>
						<td contentEditable='false'><?php echo $row['course_title'] ?></td>
						<td contentEditable='false'><?php echo $row['level'] ?></td>
						<td><button type='button' class='btn-xs btn-flat btn-info' onclick="promote()"><i class='fa fa-arrow-right'></i> Promote</button></td>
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
	$("#tblstd_class").DataTable({
	  "responsive": false, "lengthChange": true, "autoWidth": true
	}).buttons().container().appendTo('#tblstd_class_wrapper .col-md-6:eq(0)');
})

$(document).ready(function(){
	$("button[name='saveStudent']").on("click", function(){
	  saveStudent();
	})
	$('select[name="std_course"]').change(function(){
		$('input[name="std_level"]').val($(this).children("option:selected").data('extra'))
	})
	$("button[name='saveClass']").on("click", function(){
	  saveClass();
	})
	$('select[name="cl_course"]').change(function(){
		$('input[name="cl_level"]').val($(this).children("option:selected").data('extra'))
	})
})
</script> 
</body>
   
</html>