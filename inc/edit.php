<?php
session_start();
require "session.php";

function no_request(){ echo "false"; }

function unknown_request(){ echo "false"; }

function editInstitution($conn, $column, $value, $sn){
    $sql = "UPDATE institution SET " . $column . "='" . $value . "' WHERE sn = " .$sn ;
    echo $conn->executeUpdate($sql);
}

function editDepartment($conn, $column, $value, $sn){
    $sql = "UPDATE department SET " . $column . "='" . $value . "' WHERE sn = " .$sn ;
    echo $conn->executeUpdate($sql);
}

function editCourse($conn, $column, $value, $sn){
    $sql = "UPDATE course SET " . $column . "='" . $value . "' WHERE sn = " .$sn ;
    echo $conn->executeUpdate($sql);
}

function editTrainer($conn, $column, $value, $sn){
    $sql = "UPDATE trainer SET " . $column . "='" . $value . "' WHERE sn = " .$sn ;
    echo $conn->executeUpdate($sql);
}

function editStudent($conn, $column, $value, $sn){
    $sql = "UPDATE student SET " . $column . "='" . $value . "' WHERE adm = " .$sn ;
    echo $conn->executeUpdate($sql);
}

function editClass($conn, $column, $value, $sn){
    $sql = "UPDATE class SET " . $column . "='" . $value . "' WHERE sn = " .$sn ;
    echo $conn->executeUpdate($sql);
}

function editUnit($conn, $column, $value, $sn){
    $sql = "UPDATE unit SET " . $column . "='" . $value . "' WHERE sn = " .$sn ;
    echo $conn->executeUpdate($sql);
}

function editUser($main, $column, $value, $sn){
    $sql = "UPDATE user SET " . $column . "='" . $value . "' WHERE sn = " .$sn ;
    echo $main->executeUpdate($sql);
}

function editDesignation($conn, $column, $value, $sn){
    $sql = "UPDATE designation SET " . $column . "='" . $value . "' WHERE sn = " .$sn ;
    echo $conn->executeUpdate($sql);
}

function editSignatory($conn, $column, $value, $sn){
    $sql = "UPDATE signatory SET " . $column . "='" . $value . "' WHERE sn = " .$sn ;
    echo $conn->executeUpdate($sql);
}

function editGradeScale($conn, $column, $value, $sn){
    $sql = "UPDATE grading SET " . $column . "='" . $value . "' WHERE sn = " .$sn ;
    echo $conn->executeUpdate($sql);
}

function editExam($conn, $column, $value, $sn){
    $sql = "UPDATE exam SET " . $column . "='" . $value . "' WHERE sn = " .$sn ;
    echo $conn->executeUpdate($sql);
}

function map_std_to_class($conn, $column, $value, $sn){
    $count = 0; $ttlsuccess = 0; $ttlfails = 0;
    foreach ($sn as $adm) {
        $sql = "UPDATE student SET status = 'Active', ".$column." ='" . $value[$count] . "' WHERE adm = ".$adm ;
        if($conn->executeUpdate($sql)){$ttlsuccess++;}else{$ttlfails++;}
        $count++;
    }
    if($ttlsuccess>0){return json_encode(array("status"=>"success", "message"=>"$ttlsuccess students successfully mapped"));}
}

function change_trainer($conn, $trainer, $class, $unit){
    $response = array();
    $sql = "SELECT trainer FROM trainer_unit INNER JOIN trainer ON trainer_unit.trainer = trainer.trainer_id INNER JOIN class ON class.description = trainer_unit.class INNER JOIN unit ON trainer_unit.unit = unit.unit_code WHERE trainer_unit.unit = '$unit' AND trainer_unit.class = '$class' ";
    if( $conn->numRows($sql) > 0 ){
        // Update if the unit has already assigned a trainer in the selected class
        $sql = "UPDATE trainer_unit SET trainer = '$trainer' WHERE unit = '$unit' AND class = '$class' ";
        if( $conn->executeUpdate($sql) ){$response = array("status"=>TRUE, "message"=>"Updated successfully");}
        else{$response = array("status"=>FALSE, "message"=>"Unable to update trainer assignment");}
    }else{
        // Assign the trainer to the unit in the selected class
        $sql = "INSERT INTO trainer_unit (trainer, class, unit) VALUES ('$trainer','$class','$unit')";
        if( $conn->executeInsert($sql) ){$response = array("status"=>TRUE, "message"=>"Assigned successfully");}
        else{$response = array("status"=>FALSE, "message"=>"Unable to map trainer to the unit");}
    }
    return json_encode($response);
}

// Finance module
function editVotehead($conn, $column, $value, $sn){
    $sql = "UPDATE votehead SET " . $column . "='" . $value . "' WHERE sn = " .$sn ;
    echo $conn->executeUpdate($sql);
}

function editVoteheadFee($conn, $column, $value, $sn){
    $sql = "UPDATE votehead_fee SET " . $column . "='" . $value . "' WHERE sn = " .$sn ;
    echo $conn->executeUpdate($sql);
}

function editPayment($conn, $column, $value, $sn){
    $sql = "UPDATE payment SET " . $column . "='" . $value . "' WHERE p_id = '".$sn."'";
    echo $conn->executeUpdate($sql);
}

function editExpense($conn, $column, $value, $sn){
    $sql = "UPDATE expense SET " . $column . "='" . $value . "' WHERE sn = '".$sn."'";
    echo $conn->executeUpdate($sql);
}


function handle($request){
    global $conn, $main;
    switch ($_POST['request']) {
        case 'editInstitution': editInstitution($main, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;
        case 'editDepartment': editDepartment($conn, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;
        case 'editCourse': editCourse($conn, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;
        case 'editTrainer': editTrainer($conn, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;
        case 'editStudent': editStudent($conn, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;
        case 'editClass': editClass($conn, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;
        case 'editUnit': editUnit($conn, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;
        case 'editUser': editUser($main, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;
        case 'editDesignation': editDesignation($conn, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;
        case 'editSignatory': editSignatory($conn, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;
        case 'editGradeScale': editGradeScale($conn, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;
        case 'editExam': editExam($conn, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;
        case 'map_std_to_class': echo map_std_to_class($conn, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;     
        case 'change_trainer': echo change_trainer($conn, $_REQUEST["trainer"], $_REQUEST['class'], $_REQUEST['unit']); break;     
        case 'editVotehead': editVotehead($conn, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;    
        case 'editVoteheadFee': editVoteheadFee($conn, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;    
        case 'editPayment': editPayment($conn, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;    
        case 'editExpense': editExpense($conn, $_REQUEST["column"], $_REQUEST['value'], $_REQUEST['sn']); break;    
        default: unknown_request(); break;
    }
}

if($_POST['request']){
    handle($_POST['request']);
}
else{
    no_request();
}
?>