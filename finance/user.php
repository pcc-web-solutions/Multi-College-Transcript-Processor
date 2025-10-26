<?php
require "inc/modals.php";

function getUsers(){
    global $conn, $userdb; $response = array(); $data = array(); $userid = $_SESSION['user']['userid'];
    $sql = "SELECT sn, userid, displayname, username, roll, attempts, IF(status = 1, 'Active', 'Inactive') AS status FROM user WHERE userid != '$userid' AND roll = 'accounts_clerk' AND db = '$userdb' ";
    $numrows = $conn->numRows($sql);
    if ($numrows > 0) {
        $rows = $conn->readData_array($sql);
        foreach($rows AS $row){
        	$status = $row['status'];
        	$attempts = $row['attempts'];
			if($status == 'Inactive'){$color = "warning"; $action = "lock"; $action_name = "Activate";
			}else{$color = "info"; $action = "lock-open"; $action_name = "Deactivate"; }

			if($attempts <=0){$lu_color = "info"; $lu_icon = "check-square"; $lu_action = "Reset";
			}else{$lu_color = "warning"; $lu_icon = "times"; $lu_action = "Block";}

            $data[] = array(
                "sn"=>$row['sn'],
                "userid"=>$row['userid'],
                "displayname"=>$row['displayname'],
                "username"=>$row['username'],
                "roll"=>$row['roll'],
                "attempts"=>$row['attempts'],
                "status"=>$row['status'],
                "lu_icon"=>$lu_icon,
                "lu_color"=>$lu_color,
                "lu_action"=>$lu_action,
                "action"=>$action,
                "color"=>$color,
                "act_name"=>$action_name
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
	<title>Users</title>
</head>
<body>

<div class="card card-info card-outline">
	<div class="card-header">
		<span class="card-title">
			<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal"  onclick="showModal('#NewUser')" >
				<i class="fa fa-plus"></i>&nbsp New
			</button>

			<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('user.php')" >
				<i class="fa fa-refresh"></i>&nbsp Refresh list
			</button>
		</span>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table id="tbluser" class="table-bordered table-head-fixed table-striped text-nowrap" style="width: 100%;">
				<thead>
					<tr style="height: 40px;">
						<th>#</th>
						<th>Code</th>
						<th>Roll</th>
						<th>Display Name</th>
						<th>Username</th>
						<th>Attempts</th>
						<th>Acount Status</th>
						<th>A/D</th>
						<th>L/U</th>
					</tr>
				</thead>
				<tbody id="course_records">
				<?php 
				$response = getUsers(); $count=1;
				if($response['status'] == "success"){
					foreach ($response['data'] as $row) { $sn = $row['sn']; ?>
					<tr>
						<td><?php echo $count ?></td>
						<td><?php echo $row['userid'] ?></td>
						<td><?php echo $row['roll'] ?></td>
						<td contentEditable='true' onblur="edit('editUser',this,'<?php echo $sn; ?>','displayname')"><?php echo $row['displayname'] ?></td>
						<td contentEditable='true' onblur="edit('editUser',this,'<?php echo $sn; ?>','username')"><?php echo $row['username'] ?></td>
						
						<td contentEditable='true' onblur="edit('editUser',this,'<?php echo $sn; ?>','attempts')"><?php echo $row['attempts'] ?></td>
						<td contentEditable='false'><?php echo $row['status'] ?></td>
						<td><button type='button' class='btn-xs btn-flat btn-<?php echo $row['lu_color']." ".$row['lu_action']; ?>' id=<?php echo $sn; ?>><i class="fas fa-<?php echo $row['lu_icon']; ?>"></i>&nbsp<?php echo $row['lu_action']; ?></button></td>
						<td><button type='button' class='btn-xs btn-flat btn-<?php echo $row['color']." ".$row['act_name']; ?>' id=<?php echo $sn; ?>><i class="fas fa-<?php echo $row['action']; ?>"></i>&nbsp<?php echo $row['act_name']; ?></button></td>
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
	$("#tbluser").DataTable({
	  "responsive": false, "lengthChange": true, "autoWidth": true
	}).buttons().container().appendTo('#tbluser_wrapper .col-md-6:eq(0)');
})

$(document).ready(function(){
	$("select[name='userroll']").on("change", function(){
		var option = $(this).children("option:selected").val();
		var label = document.querySelector("#lblusertitle");
		if (option == "hod") {label.innerText = "H.O.D Name:"; load_hod_users()}
		if (option == "trainer") {label.innerText = "Trainer Name:"; load_trainer_users()}
		if (option == "student") {label.innerText = "Student Name:"; load_student_users()}
	});

	$("button[name='saveUser']").on("click", function(){
	  saveUser();
	})
})
</script> 
</body>
   
</html>