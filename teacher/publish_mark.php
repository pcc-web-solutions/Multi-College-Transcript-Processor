<?php
require "inc/modals.php";

$sql = "SELECT DISTINCT department.dept_code, department.dept_name FROM department INNER JOIN course ON course.department = department.dept_code INNER JOIN student ON student.course = course.course_code AND student.level = course.course_level INNER JOIN unit ON unit.course = course.course_code AND unit.level = course.course_level INNER JOIN trainer_unit ON trainer_unit.unit = unit.unit_code WHERE trainer_unit.trainer = '".$_SESSION['teacher']['trainer_id']."' AND student.status = 'Active' AND student.deleted = '0' ORDER BY dept_name ASC";
$deptCount = $conn->numRows($sql);
$get_departments = $conn->readData_array($sql);

$sql="SELECT exam_code, exam_name from exam WHERE session = '$term' AND year = '$year' AND entry = 1 order by exam_code ASC, exam_no ASC";
$examCount = $conn->numRows($sql);
$exams= $conn->readData_array($sql);

?>

<html>
<head>

<style>
	td.error{
		border:2px solid red;
	}
	td.success{
		border:2px solid darkcyan;
	}
	.row{margin-bottom:5px}
	.card-body{
		padding-left:9px;
		padding-right:9px;
	}
	.disabledContent{pointer-events: none; opacity: 0.4;}
</style>
</head>

<body id="thisform" class="disabledContent">	
	<div class="card card-info card-outline">
		<div class="card-header">
			<span class="card-title">
				<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal" onclick="showModal('#NewProgram')">
					<i class="fa fa-plus"></i>&nbsp New Course
				</button>
				<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal" onclick="showModal('#newClass')">
					<i class="fa fa-plus"></i>&nbsp New Class
				</button>
				<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal" onclick="showModal('#NewUnit')">
					<i class="fa fa-plus"></i>&nbsp New Unit
				</button>
				<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal" onclick="showModal('#newStudent')">
					<i class="fa fa-plus"></i>&nbsp New Student
				</button>
				<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('mark_entry.php')" >
					<i class="fa fa-refresh"></i>&nbsp Refresh
				</button>
			</span>
		</div>
		<div class="card-body">
			<form class="form-horizontal" id=dialog>
				<div class=row>
					<div class=col-sm-2  style="margin-bottom: 10px;">	
						<div class="form-group">
							<label>Department: </label>
							<select class="custom-select form-control form-control-sm form-control-border border-width-1" name=dept id=dept>
								<option value="">--Select Department--</option>
								<?php
								if ($deptCount>0) {
									foreach ($get_departments as $row) {
										$dept_code = $row['dept_code'];
										$dept_name = $row['dept_name'];
										?>
								<option value="<?php echo $dept_code;?>"><?php echo $dept_name;?></option>
								<?php } }?>
							</select>
						</div>
					</div>

					<div class=col-sm-3  style="margin-bottom: 10px;">
						<div class="form-group">
							<label>Course: </label>
							<select class="custom-select form-control form-control-sm form-control-border border-width-1" name="course" id="course">
								<option value="">--Select Course--</option>
							</select>
						</div>
					</div>
					
					<div class=col-sm-2  style="margin-bottom: 10px;">	
						<div class="form-group">
							<label>Class: </label>
							<select class="custom-select form-control form-control-sm form-control-border border-width-1" name="class_name"  id="class_name">
								<option value="">--Select Class--</option>
							</select>
						</div>
					</div>

					<div class=col-sm-3  style="margin-bottom: 10px;">	
						<div class="form-group">
							<label>Unit Title: </label>
							<select class="custom-select form-control form-control-sm form-control-border border-width-1" name="unit_name"  id="unit_name">
								<option value="">--Select Unit--</option>
							</select>
						</div>
					</div>

					<div class=col-sm-2  style="margin-bottom: 10px;">
						<div class="form-group">
							<label>Exam Name: </label>
							<select class="custom-select form-control form-control-sm form-control-border border-width-1" name="exam_name" id="exam_name">
								<option value="">--choose--</option>
								<?php 
								if ($examCount>0) {
									foreach ($exams as $row) {
										$exam_code = $row['exam_code'];
										$exam_name = $row['exam_name'];
										?>
								<option value="<?php echo $exam_code;?>"><?php echo $exam_code." - ".$exam_name;?></option>
								<?php } }?>
							</select>
						</div>
					</div>
				</div>
			</form>
			<hr style="margin-top: 0px; margin-bottom: 0px;">
			<div class=tbl></div>
		</div>
	</div>
<script type="text/javascript" src="../inc/save.js"></script>
<script type="text/javascript">
function toggle_save(obj){
	var row = obj.parentNode;
	var col_count = row.cells.length;
	var passMark = $(obj).attr('id');
	var paperType = $(obj).attr('class');
	var average = ""; var theory = 0; var practical = 0;

	if(check(obj,passMark) == true){
		var sn = row.cells[0].textContent;
		var course = row.cells[1].textContent;
		var level = row.cells[2].textContent;
		var unit = row.cells[3].textContent;
		var term = row.cells[4].textContent;
		var exam = row.cells[5].textContent;
		var session = row.cells[6].textContent;
		var year = row.cells[7].textContent;
		var adm = row.cells[8].textContent;
		
		var xdivider = $(row.cells[col_count-1]).attr('id');
		
		if(xdivider == "(X+Y)/100"){
			theory = row.cells[col_count-3].textContent/1;
			practical = row.cells[col_count-2].textContent/1;
			average = ((theory + practical)/100) * 100;
			average = (Math.round(average * 100) / 100).toFixed(0);
			row.cells[col_count-1].textContent = average;
			if(theory>0 && practical>0 && average <= 100){
				save(obj,sn,adm,level,session,year,paperType,theory,practical,average);
			}
		}
		else{
			if(row.cells[col_count-2].textContent != "" && paperType == 'theory'){
				theory = row.cells[col_count-2].textContent/1; var practical = 0;
				average = (theory / passMark) * 100;
				average = (Math.round(average * 100) / 100).toFixed(0);
				row.cells[col_count-1].textContent = average;
				if(average <= 100){
					save(obj,sn,adm,level,session,year,paperType,theory,practical,average);
				}
			}
			else if(row.cells[col_count-2].textContent != "" && paperType == 'practical'){
				practical = row.cells[col_count-2].textContent/1; var theory = 0;
				average = (practical / passMark) * 100;
				average = (Math.round(average * 100) / 100).toFixed(0);
				row.cells[col_count-1].textContent = average;
				if(average <= 100){
					save(obj,sn,adm,level,session,year,paperType,theory,practical,average);
				}
			}
		}		
	}
}

function check(obj, max){
	var value = obj.innerHTML; var resp;
	if(!Number.isInteger(Number(value)) || value > max){
		$(obj).addClass("error");
		resp = false;
	}
	else if (value > max) {
		$(obj).addClass("error");
		resp = false;
	}
	else{
		$(obj).removeClass("error");
		resp = true
	}
	return resp;
}

function save(obj, sn, adm, level, session, year, paperType, theory, practical, average){
	var row = obj.parentNode;
	var col_count = row.cells.length;
	$.ajax({
		url: '../inc/save.php',
		method: 'post',
		data: {
			toggle_save_mark: 'save_mark',
			sn:sn,
			course:selected_course(),
			level:level,
			unit:selected_unit(),
			term:curr_term(),
			exam:exam_name(),
			session:session,
			year:year,
			adm:adm,
			paperType:paperType,
			theory:theory,
			practical:practical,
			mark:average
		},
		dataType: 'json',
		success: function(response){
			if (response.status) {
				$(obj).closest("td").css({"border":"2px solid darkcyan", "color":"darkcyan"});
				$(row.cells[col_count-1]).closest("td").css({"border":"2px solid darkcyan", "color":"darkcyan"});
			}else{
				$(obj).closest("td").css({"border":"2px solid red", "color":"red"});
				$(row.cells[col_count-1]).closest("td").css({"border":"2px solid red", "color":"red"});
			}
		},
		error:function(){
			Toast.fire({icon:'error',title:response.message})
		}
	})
}
function dept(){return $("#dept").children("option:selected").val();}
function selected_course(){return $('#course').children("option:selected").val();}
function selected_stage(){return $('#course').children("option:selected").data('extra');}
function selected_unit(){return $('#unit_name').children("option:selected").val();}
function selected_class(){return $('#class_name').children("option:selected").val();}
function curr_term(){return $('#class_name').children("option:selected").data('extra');}
function exam_name(){return $('#exam_name').children("option:selected").val();}

function load_courses(){
	$.ajax({
		url: '../inc/request.php',
		method: 'post',
		data: {request:'courses_for_mark_entry', dept_code:dept()},
		dataType: 'json',
		success: function(response){
			var len = response.length;
			if(len>0){
				$("#course").empty();
				$("#course").append("<option value=''>--Select Course--</option>");
				for(var i = 0; i<len; i++){
					var course_code = response[i]['course_code'];
					var course_title = response[i]['course_title'];
					var stage = response[i]['stage'];
					$("#course").append("<option value='"+course_code+"' data-extra='"+stage+"'>"+course_title+"</option>");
				}
			}
			else{
				$("#course").empty();
				$("#course").append("<option value=''>--No courses found--</option>");
			}
		}
	})
}

function load_units(){
	$.ajax({
		url: '../inc/request.php',
		type: 'post',
		data: {request:"units_for_mark_entry", course:selected_course(), stage:selected_stage(), term:curr_term()},
		dataType: 'json',
		success:function(response){

			var len = response.length;

			$("#unit_name").empty();
			$("#unit_name").append("<option value=''>--Select Unit--</option>");
			if(len<1){
				$("#unit_name").append("<option value=''>No units Found</option>");
			}
			else{
				for( var i = 0; i < len; i++){
					var unit_code = response[i]['unit_code'];
					var unit_name = response[i]['unit_name'];
					
					$("#unit_name").append("<option value='"+unit_code+"'>"+unit_name+"</option>");
				}
			}
		} 
	});
}

function load_classes(){
	$.ajax({
		url: '../inc/request.php',
		type: 'post',
		data: {request:'populate_classes', selected_course:selected_course(), selected_stage:selected_stage()},
		dataType: 'json',
		success:function(response){
			var len = response.length;
			$("#class_name").empty();
			$("#class_name").append("<option value=''>--Select Class--</option>");
			if(len<1){
				$("#class_name").append("<option value=''>No Classes Found</option>");
			}
			else{
				for( var i = 0; i < len; i++){
					var class_name = response[i]['class_name'];
					var curr_term = response[i]['curr_term'];
					$("#class_name").append("<option value='"+class_name+"' data-extra='"+curr_term+"'>"+class_name+"</option>");
				}
			}
		} 
	});
}

function status(){
	var status;
	if(dept() != "" && selected_course() != "" && selected_unit() != "" && selected_class() != "" && exam_name() != ""){
		status = true;
	}
	else{
		status = false;
	}
	return status;
}

function load_entry_sheet(){
	$.ajax({
		url:'mark_entry_sheet.php',
		method:'post',
		data:{selected_course: selected_course(), selected_stage:selected_stage(), selected_unit:selected_unit(), selected_class:selected_class(), curr_term:curr_term(), exam_name:exam_name()},

		success:function(data)
		{
			$('.tbl').html(data);	
		}
	})
}

$(document).ready(function(){
    $("#dept").change(function(){
    	load_courses();
    })
    
    $("#course").change(function(){
		if(selected_course() == ''){
			$('.tbl').html('<div class="alert alert-warning"><strong>Error!</strong> No classes registered for the selected course</div>');
		}
		else{
			load_classes()
			$('#unit_name').empty();
			$("#unit_name").append("<option value=''>--Select Unit--</option>");
			$('.tbl').empty();
		}
    });

	$('#class_name').change(function(){
		load_units()
	});

    $('#unit_name').change(function(){
		if(status() == true){load_entry_sheet()}
	});
	
	$('#exam_name').change(function(){
		if(status() == true){load_entry_sheet()}
	});

	$("button[name='saveCourse']").on("click", function(){
	  saveCourse();
	})
	$('select[name="cl_course"]').change(function(){
		$('input[name="cl_level"]').val($(this).children("option:selected").data('extra'))
	})
	$('button[name="saveClass"]').click(function(){
		saveClass()
	})
	$('select[name=u_ccode]').on("change", function(){
		var course = $(this).children("option:selected").val();
		var course_level = $(this).children("option:selected").data('extra');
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
	$("button[name='saveStudent']").click(function(){
	  saveStudent();
	})

	$('select[name="std_course"]').change(function(){
		$('input[name="std_level"]').val($(this).children("option:selected").data('extra'))
	})
});
</script>
</body>
</html>