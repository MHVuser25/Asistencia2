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

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}



//$consulta = "SELECT VALOR FROM MHVData where ID=3";
$consulta = "DELETE FROM AutoData";

if ($sentencia = mysqli_prepare($conn, $consulta)) 
{

    mysqli_stmt_execute($sentencia);
}    
///

$sql = "ALTER TABLE AutoData AUTO_INCREMENT = 1";
if ($sentencia = mysqli_prepare($conn, $sql)) {

    mysqli_stmt_execute($sentencia);
}


$sql = "INSERT INTO AutoData (ID, Speed, RPM, Cool_T, Bar_P, Volt_Bat,N_State,State)
VALUES ('1', '0', '0','0','0','0','0','')";

if ($conn->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

//$conn->close();

//    mysqli_stmt_bind_result($sentencia,$ID,$Speed,$RPM,$Cool_T,$Bar_P,$Volt_Bat);

 ?>
 <table style="color:#000099;width:400px;" border=2  >
	<tr style="background:#9BB;" >
		<td  >ID</td>
		<td>Speed</td>
		<td>RPM</td>
		<td>Cool_T</td>
		<td>Bar_P</td>
		<td>Volt_Bat</td>
		<td>N_State</td>
		<td>State</td>
		
	</tr>

<?php    
    while (mysqli_stmt_fetch($sentencia)) {

	echo "<tr>";
  	echo "<td>".$ID."</td>";
 	echo "<td>".$Speed."</td>";
  	echo "<td>".$RPM."</td>";
  	echo "<td>".$Cool_T."</td>";
  	echo "<td>".$Bar_P."</td>";
    echo "<td>".$Volt_Bat."</td>";
    echo "<td>".$N_State."</td>";
    echo "<td>".$State."</td>";

  	echo "</tr>";
//    printf ("\n %s %s %s\n", $ID,$Nivel,$VALOR);
    }

    mysqli_stmt_close($sentencia);
//}

mysqli_close($conn);
?>

<input type=button 
value="Actualizar"
onClick="self.location='Reportes.php'">

<input type=button
value="RESETEAR DB"
onClick="self.location='Delete.php'">

</table>