<?php 
session_start();



$servername = "localhost";
$username = "u845846487_obax";
$password = "Amman9270.com";
$dbname = "u845846487_lawers";

	   $ftp_server = '141.136.39.165';
      $ftp_username = 'u845846487';
      $ftp_password = 'Amman9270.com';
	  
	

      // Connect to the FTP server
      $ftp_conn = ftp_connect($ftp_server) or die("Could not connect to $ftp_server");

      // Log in to the FTP server
      ftp_login($ftp_conn, $ftp_username, $ftp_password) or die("Could not log in to $ftp_server");
 $path = "";
	   $user_id = "";
	   $customer_id = "";
	   $date = "";
	   $time = "";
$user = $_SESSION["admin"];
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$q = $_REQUEST["q"];
 $_SESSION["delete11"]=$q;

$sql = "SELECT * FROM documents where id=".$q;
$result = $conn->query($sql);

if ($result->num_rows > 0) {

  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  $id = $row["id"];
	 $path = $row["path"];
	   $user_id = $row["user_id"];
	   $customer_id = $row["customer_id"];
	   $date = $row["date"];
	   $time = $row["time"];  
  }
} else {
 
}

ftp_delete($ftp_conn, $path) ;	
	  		




$sql = "DELETE FROM documents WHERE id=".$q;

if ($conn->query($sql) === TRUE) {
 
		

	
	
	
} else {
  echo "Error deleting record: " . $conn->error;
}

	

$conn->close();


// Close FTP connection




?>




