<?php
$servername = "Filess.io.com:3306";
$username = "DBTelemetria_articlecry";
$password = "846a5e21bf7478a9c8951e043c2fc2516f1c0589@1ff02n";
$dbname = "DBTelemetria_articlecry";

//$servername = "192.168.1.25";
//$username = "rootmhv";
//$password = "mhv";
//$dbname = "DBTelemetria";

//$servername = "sql107.infinityfree.com:3306";
//$username = "if0_39220714";
//$password = "VWVVr5zXD9";
//$dbname = "if0_39220714_db_data";

//$servername = "remotemysql.com:3306";
//$username = "iN6IIYjj5v";
//$password = "rn2k2odJki";
//$dbname = "iN6IIYjj5v";

//$servername = "sql10.freemysqlhosting.net:3306";
//$username = "sql10506238";
//$password = "LHj3TNlC9j";
//$dbname = "sql10506238";

$sum = $_POST['sum'];
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}



//$consulta = "SELECT VALOR FROM MHVData where ID=1";
//$consulta = "SELECT * FROM MHVData where ID=1";
$consulta = "SELECT * FROM AutoData where ID=1";

if ($sentencia = mysqli_prepare($conn, $consulta)) {

    /* ejecutar la sentencia */
    mysqli_stmt_execute($sentencia);

    /* vincular las variables de resultados */
 //  mysqli_stmt_bind_result($sentencia,$VALOR);
  // mysqli_stmt_bind_result($sentencia,$ID,$SENSOR,$VALOR);
   //mysqli_stmt_bind_result($sentencia,$ID,$Speed,$RPM,$Cool_T,$Bar_P,$Volt_Bat);
   mysqli_stmt_bind_result($sentencia,$ID,$Speed,$RPM,$Cool_T,$Bar_P,$Volt_Bat,$N_State,$State);

    /* obtener los valores */
    while (mysqli_stmt_fetch($sentencia)) {

//	echo $VALOR;

/*
	echo "<tr>";
  	echo "<td>".$ID."</td>";
  	echo "<td>".$SENSOR."</td>";
  	echo "<td>".$VALOR."</td>";
*/

//	echo "<tr>";
 // 	echo "<td>".$ID."</td>";
//  	echo "<td>".$Speed."</td>";
 // 	echo "<td>".$RPM."</td>";
//  	echo "<td>".$Cool_T."</td>";
  	

  //	echo $VALOR;
    //echo "<td>".$ID."</td>";
  	echo "S";
  	echo $Speed;
  	echo "R";
  	echo $RPM;
  	echo "T";
  	echo $Cool_T;
  	echo "P";
    echo $Bar_P;
  	echo "V";
    echo $Volt_Bat;
  	echo "F";

//  	echo "</tr>";
        //printf ("%s %s %s\n", $ID,$SENSOR,$VALOR);
      //  printf ("%s %s %s\n", $Speed,$RPM,$Coolant_T);
    }

    /* cerrar la sentencia */
    mysqli_stmt_close($sentencia);
}

/* cerrar la conexión */
mysqli_close($conn);
?>