<?php
require "inc/modals.php";

function getUnits(){
	global $conn; $response = array(); $units = array();
	$sql = "SELECT DISTINCT unit.unit_code, unit.sn, unit.course, course.abbrev, unit.level, unit.unit_title, unit.category, unit.duration, unit.crd_factors, unit.course, unit.ass_from, unit.ass_to, course.terms AS max FROM unit INNER JOIN course ON course.course_code = unit.course INNER JOIN unit_category ON unit_category.description = unit.category INNER JOIN trainer_unit ON trainer_unit.unit = unit.unit_code WHERE trainer_unit.trainer = '".$_SESSION['teacher']['trainer_id']."' GROUP BY unit_code ORDER BY course.abbrev ASC, unit.unit_code ASC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$units[] = array(
				"sn"=>$row['sn'],
				"course_a"=>$row['course'],
				"level"=>$row['level'],
				"code"=>$row['unit_code'],
				"title"=>$row['unit_title'],
				"category"=>$row['category'],
				"duration"=>$row['duration'],
				"crd_factors"=>$row['crd_factors'],
				"course"=>$row['course'],
				"ass_from"=>$row['ass_from'],
				"ass_to"=>$row['ass_to'],
				"max"=>$row['max']
			);
		}
		$response = array("status"=>"success", "data"=>$units, "rows"=>$numrows);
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
	<title>Units</title>
</head>
<body>

<div class="card card-info card-outline">
	<div class="card-header">
		<span class="card-title">
			<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal"  onclick="showModal('#NewUnit')" disabled>
				<i class="fa fa-plus"></i>&nbsp New
			</button>

			<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('unit.php')" >
				<i class="fa fa-refresh"></i>&nbsp Refresh list
			</button>
		</span>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table id="tblunit" class="table-bordered table-head-fixed table-striped text-nowrap" style="width: 100%;">
				<thead>
					<tr style="height: 40px;">
						<th>#</th>
						<th>Course</th>
						<th>Level</th>
						<th>Unit Code</th>
						<th>Unit Title</th>
						<th>Category</th>
						<th>T. Hours</th>
						<th>Crd. Factors</th>
						<th>Max Terms</th>
						<th>From Term</th>
						<th>To Term</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody id="unit_records">
				<?php 
				$response = getUnits(); $count=1;
				if($response['status'] == "success"){
					foreach ($response['data'] as $row) { $sn = $row['sn']; ?>
					<tr>
						<td><?php echo $count ?></td>
						<td contentEditable='false'><?php echo $row['course_a'] ?></td>
						<td contentEditable='false'><?php echo $row['level'] ?></td>
						<td contentEditable='false' onblur="edit('editUnit',this,'<?php echo $sn; ?>','unit_code')"><?php echo $row['code'] ?></td>
						<td contentEditable='false' onblur="edit('editUnit',this,'<?php echo $sn; ?>','unit_title')"><?php echo $row['title'] ?></td>
						<td contentEditable='false' onblur="edit('editUnit',this,'<?php echo $sn; ?>','category')"><?php echo $row['category'] ?></td>
						<td contentEditable='false' onblur="edit('editUnit',this,'<?php echo $sn; ?>','duration')"><?php echo $row['duration'] ?></td>
						<td contentEditable='false' onblur="edit('editUnit',this,'<?php echo $sn; ?>','crd_factors')"><?php echo $row['crd_factors'] ?></td>
						<td contentEditable='false'><?php echo $row['max'] ?></td>
						<td contentEditable='false' onblur="edit('editUnit',this,'<?php echo $sn; ?>','ass_from')"><?php echo $row['ass_from'] ?></td>
						<td contentEditable='false' onblur="edit('editUnit',this,'<?php echo $sn; ?>','ass_to')"><?php echo $row['ass_to'] ?></td>
						<td><button type='button' class='btn-xs btn-flat btn-danger' class='delete' onclick="deleteRecord(this,'delete','unit','sn','<?php echo $sn ?>')" disabled><i class='fa fa-trash'></i> Delete</button></td>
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
	$("#tblunit").DataTable({
	  "responsive": false, "lengthChange": true, "autoWidth": true
	}).buttons().container().appendTo('#tblunit_wrapper .col-md-6:eq(0)');
})

$(document).ready(function(){
	$('select[name=u_ccode]').on("change", function(){
		var course = $('select[name=u_ccode]').children("option:selected").val();
		var course_level = $('select[name=u_ccode]').children("option:selected").data('extra');
		var len = course_level.length;
		var level = course_level[len - 1];
		$('input[name=u_clevel').val(course_level);

		$.ajax({
            url: '../inc/request.php',
            type: 'post',
            data: {request:'populate_terms', course:course, level:level},
            dataType: 'json',
            success:function(response){
                var len = response.length;
                $("select[name=unit_assessed_from]").empty();
                $("select[name=unit_assessed_to]").empty();
				for( var i = 0; i < len; i++){
                    var no = response[i]['not'];
                }
                $("select[name=unit_assessed_from]").append("<option value=''>--choose--</option>");
                $("select[name=unit_assessed_to]").append("<option value=''>--choose--</option>");
                for( var i = 1; i <= no; i++){
                    var no_of_terms = i;
                    var description = "Term "+no_of_terms;
                    $("select[name=unit_assessed_from]").append("<option value='"+no_of_terms+"'>"+description+"</option>");
                    $("select[name=unit_assessed_to]").append("<option value='"+no_of_terms+"'>"+description+"</option>");
                }
            } 
        });
	})
	$("button[name='saveUnit']").on("click", function(){
	  saveUnit();
	})
})
</script> 
</body>
   
</html>