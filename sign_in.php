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
    
// $epassword = password_verify($password, PASSWORD_DEFAULT);
    
$sql = "SELECT email, password FROM admin where email = '".$email."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
   $password1 = $row["password"];
 $is_correct = password_verify($password,$password1);
 
 if($is_correct ==true){
     
     header("Location: encryption_password.php");
     
 }
   
   
  }
} else {
  echo "0 results";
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
		<h2 class="text-center mb-4">Sign In</h2>
		<form action="sign_in.php" method="post">
			<div class="form-group">
				<label for="email">Email:</label>
				<input type="email" class="form-control" id="email" placeholder="Enter email" name="email">
			</div>
			<div class="form-group">
				<label for="pwd">Password:</label>
				<input type="password" class="form-control" id="pwd" placeholder="Enter password" name="password">
			</div>
			<div class="form-group form-check">
				<label class="form-check-label">
					<input class="form-check-input" type="checkbox" name="remember"> Remember me
				</label>
			</div>
			<button type="submit" class="btn btn-primary" name="enter">Sign In</button>
		</form>
	
	</div>
</body>
</html>
