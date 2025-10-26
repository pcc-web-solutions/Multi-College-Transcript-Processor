<?php 
session_start();	
require "../inc/session.php";

$status = $_SESSION['mark_entry_status'];

if(isset($_POST['selected_course']) && isset($_POST['selected_stage']) && isset($_POST['selected_unit']) && isset($_POST['selected_class']))
{
	$course_code=$_POST['selected_course'];	
	$stage=$_POST['selected_stage'];
	$unit=$_POST['selected_unit'];
	$class=$_POST['selected_class'];
	$std_term=$_POST['curr_term'];
	$exam_name=$_POST['exam_name'];

	if(empty($unit)){
		echo '<div class="alert alert-warning"><strong>Error!</strong> No units assigned to the selected course</div>';
	}
	elseif($class == "" ){
		echo '<div class="alert alert-warning"><strong>Error!</strong> No classes registered for the selected course</div>';
	}
	else{
		$maxMark = 100;
		$tMax = "SELECT min_weigh, max_weigh FROM mark_entry_limit INNER JOIN course_level ON course_level.stage = mark_entry_limit.course_level INNER JOIN course_type ON course_type.code = mark_entry_limit.course_type INNER JOIN course ON course.course_code = '$course_code' WHERE paper_type = 'theory' AND mark_entry_limit.course_level = '$stage'";
		$pMax = "SELECT min_weigh, max_weigh FROM mark_entry_limit INNER JOIN course_level ON course_level.stage = mark_entry_limit.course_level INNER JOIN course_type ON course_type.code = mark_entry_limit.course_type INNER JOIN course ON course.course_code = '$course_code' WHERE paper_type = 'practical' AND mark_entry_limit.course_level = '$stage'";
		if($conn->numRows($tMax)>0 && $conn->numRows($pMax)){
			$tMaxResult = $conn->readData_array($tMax);
			$pMaxResult = $conn->readData_array($pMax);
			foreach ($tMaxResult as $row) {
				$maxTheory = $row['max_weigh'];
			}
			foreach ($pMaxResult as $row) {
				$maxPrac = $row['max_weigh'];
			}
		}

		$sql="SELECT student.sn, student.adm, student.name, class.curr_term AS std_term, student.course, course_level.description AS course_level, course_level.stage, course.course_title AS course_name, 
		unit.unit_code, unit.unit_title AS unit_name, session.term_name, session.year from student inner join class on class.description = student.class inner join course on course.course_code=student.course inner join course_level ON course_level.description = student.level inner join unit on course.course_code=unit.course AND course.course_level = unit.level inner join session on session.term_name = '$term' and session.year = '$year' where unit.unit_code= '$unit' and course.course_code='$course_code' AND course_level.stage = '$stage' and student.class='$class' AND student.status = 'Active'";

		$numrows = $conn->numRows($sql);
		if ($numrows<=0) {
			echo '<div class="alert alert-warning"><strong>Error!</strong> There are no registered students for that class</div>';
		}
		else{
			$theory_state = "";
			$prac_state = "";
			$passmark = "SELECT theory, practical FROM unit_ass_paper_type WHERE course = '$course_code' AND level = '$stage' AND term = '$std_term' AND unit = '$unit'";
			if($conn->numRows($passmark)>0){
				$result = $conn->readData_array($passmark);
				$theory_state = $result[0]['theory'];
				$prac_state = $result[0]['practical'];
			}
			$cols = array(); $PassMark = array(); $preMark= array(); $xdivider = "";
			if ($theory_state==1 && $prac_state==1) {$cols = array("theory", "practical"); $PassMark = array($maxTheory, $maxPrac); $xdivider = "(X+Y)/100";}
			elseif ($theory_state==1 && $prac_state==0) {$cols = array("theory"); $PassMark = array($maxTheory); $xdivider = "X/$maxTheory x 100";}
			elseif ($theory_state==0 && $prac_state==1) {$cols = array("practical"); $PassMark = array($maxPrac); $xdivider = "X/$maxPrac x 100";}
			echo '<form method="post" id="myForm">
			<div class=table-responsive>
			<table id="tblmark_entry_sheet" class="table table-bordered table-head-fixed table-striped text-nowrap" style="width: 100%;">
			<thead>
				<tr>
					<th>Adm. No</th>
					<th>Full Name</th>
					<th>Unit Title</th>
					<th>Curr. Term</th>';
					for ($i=0; $i < sizeof($cols); $i++) {
						$colname = $cols[$i]; strtoupper($colname[0]);
						echo '<th style="width:5%">'.$colname.' ('.$PassMark[$i].')</th>';
					}
					echo '
					<th> AVE ('.$xdivider.')</th>
				</tr>
			</thead><tbody>';

			$trainees = $conn->readData_array($sql);
			$i=0;
			$records_to_update = 0;
			$records_to_save = 0;
			foreach ($trainees as $row) {
				$adm = $row['adm'];
				$unit = $row['unit_code'];
				$course_level = $row['course_level'];
				$term = $row['term_name'];
				$year = $row['year'];
				
				$theory = "";
				$practical = "";
				$project = "";
				$mark = "";
				$action = "";
				$sql = "SELECT theory, practical, mark FROM mark WHERE adm = '$adm' AND course = '$course_code' AND level = '$course_level' AND unit = '$unit' AND term = '$std_term' AND exam = '$exam_name' AND session = '$term' AND year = '$year' ";
				$numrows = $conn->numRows($sql);
				if ($numrows>0) {
					$result = $conn->readData_array($sql);
					foreach ($result as $my) {
						$theory = $my['theory'];
						$practical = $my['practical'];
						$mark = $my['mark'];
						$action = "<i class='fa fa-refresh'></i>&nbspupdate"; $class = "update";
					}
					$records_to_update++;
				}
				else{
					$action = "<i class='fa fa-save'></i>&nbspsave"; $class = "save";
					$records_to_save++;
				}
				echo '<tr class="data_row" id="'.$row['adm'].'">';
				echo '
				<td style="display: none;" contentEditable="false" class="sn">'.$row['sn'].' </td>
				<td style="display: none;" contentEditable="false" class="course">'.$course_code.' </td>
				<td style="display: none;" contentEditable="false" class="level">'.$row['course_level'].' </td>
				<td style="display: none;" contentEditable="false" class="unit">'.$row['unit_code'].' </td>
				<td style="display: none;" contentEditable="false" class="term">'.$std_term.' </td>
				<td style="display: none;" contentEditable="false" class="exam">'.$exam_name.' </td>
				<td style="display: none;" contentEditable="false" class="session">'.$term.' </td>
				<td style="display: none;" contentEditable="false" class="year">'.$year.' </td>
				<td contentEditable="false" class="adm">'.$row['adm'].'</td>
				<td contentEditable="false" class="std_name">'.$row['name'].'</td>
				<td contentEditable="false" class="unit_name">'.$row['unit_name'].'</td>
				<td contentEditable="false" class="std_term">Term '.$row['std_term'].'</td>';
				for ($i=0; $i < sizeof($cols); $i++) {
					if($cols[$i] == "theory"){$preEntered = $theory;}else{$preEntered = $practical;}
					echo '<td contentEditable="true" class="'.$cols[$i].'" onkeyup="check(this, '.$PassMark[$i].')" onblur="toggle_save(this)" id="'.$PassMark[$i].'">'.$preEntered.'</td>';
				}echo '
				<td contentEditable="false" class="average" id="'.$xdivider .'">'.$mark.'</td></tr>';

				$i++;
			}
			echo '
			</tbody></table>
			</div>
			</form>';
		}
	}
}
?>
<style>	
	td.error{
		border-color: red;
		color: red;
		border-radius: 1px;
	}
	tr{
	line-height:5px;
	min-height:5px;
	height:5px; 
	
	}
	tr th{
	line-height:6px;
	min-height:6px;
	height:6px;
	
	}

	td{white-space:nowrap;}
	
	input[type=text]{height:100%}

	td[contentEditable=true]{
		height: inherit; margin-top: 2px; 
		padding-bottom: 0px;
	}
	td.theory:focus, td.practical:focus, td.project:focus{
		border: 1px solid white;
	}
</style>