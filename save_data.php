<?php 
session_start();
$servername = "localhost";
$username = "u845846487_obax";
$password = "Amman9270.com";
$dbname = "u845846487_lawers";

	   $ftp_server = '141.136.39.165';
      $ftp_username = 'u845846487';
      $ftp_password = 'Amman9270.com';

$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}



$q = $_REQUEST["q"];
$t = $_REQUEST["t"];
$u = $_REQUEST["u"];
	
	$sql = "INSERT INTO customer (id, name, phone)
VALUES ('".$q."','".$t."','".$u."')";

if ($conn->query($sql) === TRUE) {
  echo "New record created successfully";
	//header("Location: controle.php");
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}
	
	


?>