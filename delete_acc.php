<?php 




$servername = "localhost";
$username = "u845846487_obax";
$password = "Amman9270.com";
$dbname = "u845846487_lawers";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$q = $_REQUEST["q"];
// sql to delete a record
$sql = "DELETE FROM traffic_accidents WHERE id='".$q."'";

if ($conn->query($sql) === TRUE) {

} else {
  echo "Error deleting record: " . $conn->error;
}

$conn->close();

?>