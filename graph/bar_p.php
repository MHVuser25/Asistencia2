<?php
header('Content-Type: application/json');

//$servername = "192.168.1.25";
//$username = "rootmhv";
//$password = "mhv";
//$dbname = "DBTelemetria";

$servername = "sql107.infinityfree.com:3306";
$username = "if0_39220714";
$password = "VWVVr5zXD9";
$dbname = "if0_39220714_db_data";


//$servername = "remotemysql.com:3306";
//$username = "iN6IIYjj5v";
//$password = "rn2k2odJki";
//$dbname = "iN6IIYjj5v";


// Create connection
$con = new mysqli($servername, $username, $password, $dbname);

//$con = mysqli_connect("remotemysql.com:3306", "cMc8p47lgt", "yQVuYLY80Z", "cMc8p47lgt");
if (mysqli_connect_errno($con)) {
    echo "Failed to connect to DataBase: " . mysqli_connect_error();
} else {
    $data_points = array();
    $result = mysqli_query($con, "SELECT * FROM AutoData "); 
    while ($row = mysqli_fetch_array($result)) {
        $point = array("valorx" => $row['ID'], "valory" => $row['Bar_P']);
        array_push($data_points, $point);
    }
    echo json_encode($data_points);
}
mysqli_close($con);
?>