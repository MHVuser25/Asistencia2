<?php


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

//$servername = "sql10.freemysqlhosting.net:3306";
//$username = "sql10506238";
//$password = "LHj3TNlC9j";
//$dbname = "sql10506238";


$sum = $_POST['sumx'];
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}



$consulta = "SELECT N_State FROM AutoData where ID=1";

if ($sentencia = mysqli_prepare($conn, $consulta)) {

    mysqli_stmt_execute($sentencia);

     mysqli_stmt_bind_result($sentencia,$N_State);

    while (mysqli_stmt_fetch($sentencia)) {

  	echo $N_State;

    }

    /* cerrar la sentencia */
    mysqli_stmt_close($sentencia);
}

/* cerrar la conexión */
mysqli_close($conn);
?>