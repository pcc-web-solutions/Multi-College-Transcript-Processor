<?php	
require ("inc/modals.php");

function getDepartments(){
	global $conn; $response = array(); $departments = array();
	$sql = "SELECT DISTINCT department.dept_code, department.dept_name FROM department INNER JOIN course ON course.department = department.dept_code INNER JOIN student ON student.course = course.course_code AND student.level = course.course_level INNER JOIN unit ON unit.course = course.course_code AND unit.level = course.course_level LEFT JOIN trainer_unit ON trainer_unit.unit = unit.unit_code WHERE course.course_code = '".$_SESSION['student']['course_code']."' AND course.course_level = '".$_SESSION['student']['course_level']."' AND student.status = 'Active' AND student.deleted = '0' ORDER BY dept_name ASC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$departments[] = array(
				"sn"=>$row['sn'],
				"code"=>$row['dept_code'],
				"name"=>$row['dept_name'],
				"abbrev"=>$row['abbreviation']
			);
		}
		$response = array("status"=>"success", "data"=>$departments, "rows"=>$numrows);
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
	function toggle_set(obj,course,level,term,unit){
		var paper_type = $(obj).attr("class");
		var status = $(obj).prop("checked");
		if(status == true){status = 1;}else{status = 0;}
		$.ajax({
			url: "../inc/save.php",
			method: "post",
			data: {set_unit_assessment_type:"set_unit_assessment_type",course:course,level:level,term:term,unit:unit,paper_type:paper_type,status:status},
			dataType: "json",
			success: function(response){
				if(response.status == "success"){
					Toast.fire({icon:"info", title: response.message})
				}
			},
			error: function(response){
				Toast.fire({icon:"error", title: response.message})
			}
		})
	}

	</script>
</head>
<body>

<div class="card card-info card-outline">
	<div class="card-header">
		<span class="card-title">
			<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal"  onclick="showModal('#NewProgram')" disabled>
				<i class="fa fa-plus"></i>&nbsp New Course
			</button>
			<button type="button" class="btn-sm btn-primary btn-flat" data-toggle="modal"  onclick="showModal('#NewUnit')" disabled>
				<i class="fa fa-plus"></i>&nbsp New Unit
			</button>
			<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('unit_assessment_type.php')" >
				<i class="fa fa-refresh"></i>&nbsp Refresh list
			</button>
		</span>
	</div>
	<div class="card-body">
		<form class="form-horizontal" id="frmSetUnitAssessmentType">
			<div class=row>
				<div class=col-sm-3  style="margin-bottom: 10px;">	
					<div class="form-group">
						<label>Department Name: </label>
						<select class="form-control select2" name=dept_name id=dept_name>
							<option value="">--Select Department--</option>
							<?php
							if (getDepartments()['status'] == "success") {
								foreach (getDepartments()['data'] as $row) {
									$dept_code = $row['code'];
									$dept_name = $row['name'];
									?>
							<option value="<?php echo $dept_code;?>"><?php echo $dept_name;?></option>
							<?php } }?>
						</select>
					</div>
				</div>

				<div class=col-sm-3  style="margin-bottom: 10px;">
					<div class="form-group">
						<label>Course Title: </label>
						<select class="form-control select2" name="crs_title" id="crs_title">
							<option value="">--Select Course--</option>
						</select>
					</div>
				</div>
				
				<div class=col-sm-3  style="margin-bottom: 10px;">	
					<div class="form-group">
						<label>Course Level: </label>
						<input type="text" name="crs_level" id="crs_level" class="form-control" readonly>
					</div>
				</div>

				<div class=col-sm-3  style="margin-bottom: 10px;">	
					<div class="form-group">
						<label>Term: </label>
						<select class="form-control select2" name="crs_term"  id="crs_term">
							<option value="">--Select term--</option>
						</select>
					</div>
				</div>
			</div>
			<div class="table-responsive">
				<table id="tblunit_assessment_type" class="table-bordered table-head-fixed table-striped text-nowrap" style="width: 100%;">
					<thead>
						<tr style="height: 40px;">
							<th>#</th>
							<th>Unit Code</th>
							<th>Unit Title</th>
							<th>Theory</th>
							<th>Practical</th>
						</tr>
					</thead>
					<tbody id="unit_assessment_type_records">
					</tbody>
				</table>
			</div>
		</form>	
	</div>
</div>
<script type="text/javascript" src="../inc/save.js"></script>
<script type="text/javascript">
$(document).ready(function(){
	function dept(){return $('#dept_name').children("option:selected").val();}
	function course(){return $('#crs_title').children("option:selected").val();}
	function level(){return $('#crs_title').children("option:selected").data('extra');}
	function term(){return $('#crs_term').children("option:selected").val();}

	function load_courses(){
		$.ajax({
            url: '../inc/request.php',
            type: 'post',
            data: {request:'courselist_per_department', dept:dept()},
            dataType: 'json',
            success:function(response){
                var len = response.length;
                $("#crs_title").empty();
                $("#crs_title").append("<option value=''>--select course--</option>");
				for( var i = 0; i < len; i++){
                    var course_code = response[i]['course_code'];
                    var course_name = response[i]['course_name'];
                    var course_level = response[i]['stage'];
                    $("#crs_title").append("<option value='"+course_code+"' data-extra='"+course_level+"'>"+course_name+"</option>");
                }
            } 
        });
	}

	function load_terms(){
		$.ajax({
            url: '../inc/request.php',
            type: 'post',
            data: {request:'populate_terms', course:course(), level:level()},
            dataType: 'json',
            success:function(response){
                var len = response.length;
                $("#crs_term").empty();
				for( var i = 0; i < len; i++){
                    var no = response[i]['not'];
                }
                $("select[name=crs_term]").append("<option value=''>--select term--</option>");
                for( var i = 1; i <= no; i++){
                    var no_of_terms = i;
                    var description = "Term "+no_of_terms;
                    $("#crs_term").append("<option value='"+no_of_terms+"'>"+description+"</option>");
                }
            } 
        });
	}
	function check() {
		if(dept() != "" && course() != "" && level() != "" && term()){return true;}
		else{return false;}
	}
	function populate_units(){
		$.ajax({
			url: '../inc/request.php',
			type: 'post',
			data: {request:"units_for_ass_paper_types",course:course(), stage:level(), term:term()},
			dataType: 'json',
			success:function(response){
				if (response.status == 'success') {
					var data = response.data;
					var len = data.length
					$("#unit_assessment_type_records").empty();
					if(len<1){
						$("#unit_assessment_type_records").append('<tr><td colspan=7>No units set to be assessed on term '+term()+'</td></tr>');
					}
					else{
						for( var i = 0; i < len; i++){
							var count = i+1;
							var unit_code = data[i]['unit_code'];
							var unit_name = data[i]['unit_name'];
							var theory_state = data[i]['theory_state'];
							var prac_state = data[i]['prac_state'];
							if(theory_state == 1){theory_state = "checked";}else{theory_state = "";}
							if(prac_state == 1){prac_state = "checked";}else{prac_state = "";}

							$("#unit_assessment_type_records").append('<tr><td>'+count+'</td><td>'+unit_code+'</td><td>'+unit_name+'</td><td><input type="checkbox" name="theory[]" class="theory" onclick=toggle_set(this,"'+course()+'","'+level()+'","'+term()+'","'+unit_code+'") '+theory_state+' disabled /></td><td><input type="checkbox" name="practical[]" class="practical" onclick=toggle_set(this,"'+course()+'","'+level()+'","'+term()+'","'+unit_code+'") '+prac_state+' disabled/></td></tr>');
						}
					}
				}
				else{
					Toast.fire({icon:"error", title: response.message})
				}
			} 
		});
	}

	$("select[name=dept_name]").on("change", function(){
		$("#crs_title").empty();
        $("#crs_title").append("<option value=''>--select course--</option>");
        $("input[name=crs_level]").empty();
        $("select[name=crs_term]").empty();
        $("select[name=crs_term]").append("<option value=''>--select term--</option>");
        $("#unit_assessment_type_records").empty();
		load_courses();
	})

	$('#crs_title').on("change", function(){
		$("input[name=crs_level]").val(level());
		$("#unit_assessment_type_records").empty();
		load_terms();
	})

	$('#crs_term').on("change", function(){
		$("#unit_assessment_type_records").empty();
		if (check()) {populate_units();}
	})
})
</script> 
</body>
   
</html>