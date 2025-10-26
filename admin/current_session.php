<?php
require 'inc/modals.php';

$term_options = array();
$term_options[0] = array("id"=>"1", "name"=>"Jan - March");
$term_options[1] = array("id"=>"2", "name"=>"May - July");
$term_options[2] = array("id"=>"3", "name"=>"Sep - Nov");
?>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Current Session</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
	<div class="card card-info card-outline">
		<div class="card-header">
			<span class="card-title">
				<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal" onclick="showModal('#CreateNewTerm')" >
					<i class="fa fa-plus"></i>&nbsp New
				</button>

				<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('current_session.php')" >
					<i class="fa fa-refresh"></i>&nbsp Refresh
				</button>
			</span>
		</div>
    <div class="card-body">
    	<form class="form-horizontal" id="dialog">
				<div class=row>
        	<div class=col-sm-3 style="margin-bottom: 10px;">
        		<div class="form-group">
							<label>Year: </label>
							<select class="form-control form-control-sm" name="year" id="year">
								<?php
									$thisYear=date('Y');

	                for($i=$thisYear-4; $i<=$thisYear-1; $i++){
	                    $p = $i+1;
	                    if($p == $year){$state = "selected";}else{$state = "";}
	                    echo "<option value=".$p." ".$state.">".$p."</option>";
	                }
								?>
							</select>
						</div>
        	</div>

        	<div class=col-sm-3 style="margin-bottom: 10px;">
 						<div class="form-group">
							<label>Term Session: </label>
							<select class="form-control form-control-sm" name="term" id="term" placeholder="Term" >
							<?php for($i=0; $i<sizeof($term_options); $i++){$id=$term_options[$i]['id'];$name=$term_options[$i]['name']; if($id == $term_no){$opt_state="selected";}else{$opt_state="";}echo '<option value='.$id.' '.$opt_state.'>'.$name.'</option>';}?>
						</select>
						</div>
        	</div>

					<div class="col-sm-3"  style="margin-bottom: 10px;">
        		<div class="form-group">
							<label>Opening Date: </label>
							<input type="date" name="start_date" id="start_date" class="form-control form-control-sm" value="<?php echo $opening_date; ?>" ></input>
						</div>
        	</div>

        	<div class="col-sm-3"  style="margin-bottom: 10px;">
        		<div class="form-group">
							<label>Closing Date: </label>
							<input type="date" name="end_date" id="end_date" class="form-control form-control-sm" value="<?php echo $closing_date; ?>" ></input>
						</div>
        	</div>
				</div>
			</form>
		</div>		
    <div class="card-footer">
    	<button type="button" class="btn btn-danger float-left" id="close" >Close</button>
      <button type="button" class="btn btn-info float-right" id="update" >Update</button>
    </div>
  </div>	
</body>
<script type="text/javascript" src="../inc/save.js"></script>	
<script>
function term(){return $("#term").val();}
function year(){return $("#year").val();}

function todays_date(){return new Date(Date());}
function start_date(){return new Date($("#start_date").val());}
function end_date(){return new Date($("#end_date").val());}
function check_start_date(){
	if (start_date() == "Invalid date"){alert("Start date not set")}
	else{
		alert(todays_date())
	}
}
function check_end_date(){
	if (end_date() == "Invalid date"){alert("Start date not set")}
	else{
		alert(todays_date())
	}
}

$(document).ready(function(){
	var millsecs = end_date().getTime() - start_date().getTime();
	var days = Math.round(Math.abs(millsecs/(1000*3600*24)));

	$("button[name='saveNewTerm']").on("click", function(){
	  saveNewTerm();
	})

	$('#update').click(function(){
		$.ajax({
			url:'../inc/request.php',
			method:'post',
			data:{request:'update_curr_session',year:year(), term:term(), opening_date:$("#start_date").val(), closing_date:$("#end_date").val()},
			success:function(data)
			{
				if(data == 'success'){
					alert("Session updated successfully");
					location.reload();
				}
				else{
					toastr.error(data)
				}
			}
		})
	})

	$('#close').click(function(){
		location.reload();
	})

})
</script>
</html>