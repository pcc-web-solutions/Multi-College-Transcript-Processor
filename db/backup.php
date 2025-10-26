<?php

$server='127.0.0.1:3308';
$db = $_REQUEST['database'];
$user='root';
$pw='pccws2024';

$conn=mysqli_connect($server, $user, $pw, $db);
$conn->set_charset("utf8");

$sqlScript = "";
$sqlScript .= "# $db data backup".";\n\n";

$tables = [];

$sql = "SHOW TABLES";
$result = mysqli_query($conn, $sql);

while ($row=mysqli_fetch_array($result)) {
    $tables[] = $row;
}

foreach ($tables as $tbl) {
    $table = $tbl['Tables_in_'.$db];
    $query = "SHOW CREATE TABLE $table";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_row($result);
    $sqlScript .= $row[1] . ";\n\n";
    $query = "SELECT * FROM $table";
    $result = mysqli_query($conn, $query);
    $columnCount = mysqli_num_fields($result);

    // Prepare SQLscript for dumping data for each table
    for ($i = 0; $i < $columnCount; $i ++) {
        while ($row = mysqli_fetch_row($result)) {
            $sqlScript .= "INSERT INTO $table VALUES(";
            for ($j = 0; $j < $columnCount; $j ++) {
                $row[$j] = $row[$j];
                if (isset($row[$j])) {
                    $sqlScript .= '"' . $row[$j] . '"';
                } else {
                    $sqlScript .= '""';
                }
                if ($j < ($columnCount - 1)) {
                    $sqlScript .= ',';
                }
            }
            $sqlScript .= ");\n";
        }
    }
    $sqlScript .= "\n\n\n";
}
if(!empty($sqlScript)){
    // Save the SQL script to a backup file
    $backup_file_name = $db . '_data_backup_on_' . date('d-M-Y') . '.sql';
    $fileHandler = fopen($backup_file_name, 'w+');
    $number_of_lines = fwrite($fileHandler, $sqlScript);
    fclose($fileHandler); 

    // Download the SQL backup file to the browser
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename=' . basename($backup_file_name));
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($backup_file_name));
    ob_clean();
    flush();
    readfile($backup_file_name);
    exec('rm ' . $backup_file_name);
    unlink($backup_file_name);
}
?> 