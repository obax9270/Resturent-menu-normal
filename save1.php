<?php 

session_start();





$user = $_SESSION["admin"];






$servername = "localhost";
$username = "u845846487_obax";
$password = "Amman9270.com";
$dbname = "u845846487_lawers";

	   $ftp_server = '141.136.39.165';
      $ftp_username = 'u845846487';
      $ftp_password = 'Amman9270.com';

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}




$tab_index = $_REQUEST["q"];



$sql = "UPDATE users SET tabs='".$tab_index."' WHERE id='".$user."'";

if ($conn->query($sql) === TRUE) {

} else {
  
}

$conn->close();
 

?>