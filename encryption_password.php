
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



$email ="";

$password="";


if (isset($_POST['email'])||isset($_POST['password'])) {
	$email = $_POST["email"];
	$password = $_POST["password"];






}



if(isset($_POST['enter'])){
    
 $epassword = password_hash($password, PASSWORD_DEFAULT);
    
$sql = "UPDATE users SET password='".$epassword."' WHERE id='".$email."'";

if ($conn->query($sql) === TRUE) {
  echo "Record updated successfully";
} else {
  echo "Error updating record: " . $conn->error;
}


$conn->close();
    
    
    
}









?>









<!DOCTYPE html>
<html>
<head>
	<title>Sign In</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
	<style>
		body {
			background-color: #f1f1f1;
		}
		.container {
			background-color: #fff;
			border-radius: 10px;
			padding: 20px;
			margin-top: 100px;
			box-shadow: 0px 0px 10px #888888;
			max-width: 500px;
		}
	</style>
</head>
<body>
	<div class="container">
		<h2 class="text-center mb-4">Update</h2>
		<form action="encryption_password.php" method="post">
			<div class="form-group">
				<label for="pwd">id:</label>
				<input type="text" class="form-control" id="pwd" placeholder="Enter id" name="email">
			</div>
			<div class="form-group">
				<label for="pwd">Password:</label>
				<input type="password" class="form-control" id="pwd" placeholder="Enter password" name="password">
			</div>
		
			<button type="submit" class="btn btn-primary">Update</button>
		</form>
		
	</div>
</body>
</html>
