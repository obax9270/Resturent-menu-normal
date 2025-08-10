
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



$sql = "SELECT * FROM license where user_id ='".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
 // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	
		$firstdate=  $row["start_date"];
		$lastdate = $row["end_date"];
	  
  }
} else {

}

if($lastdate > date("m/d/y"))
	
{
	
	$sql = "UPDATE users SET status='1' WHERE id='".$user."'";

if ($conn->query($sql) === TRUE) {
	


} else {
  echo "Error updating record: " . $conn->error;
}

	
}

else{
	if($lastdate <= date("m/d/y"))
		
	{
		$sql = "UPDATE users SET status='0' WHERE id='".$user."'";

if ($conn->query($sql) === TRUE) {
	


} else {
  echo "Error updating record: " . $conn->error;
}
		
	}
	
	
}


if($status==0){
    
    header("Location: controle.php");
}


?>






<!DOCTYPE html>






<html>
  <head>
    <meta charset="UTF-8">
    <title>Resubscribe</title>
    <style>
      body {
        background-color: #f8f8f8;
        font-family: Arial, sans-serif;
        font-size: 16px;
        line-height: 1.5;
        color: #444444;
        text-align: center;
      }
      .container {
        max-width: 600px;
        margin: 0 auto;
        padding: 20px;
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
      }
      h1 {
        font-size: 36px;
        margin-top: 0;
      }
      p {
        font-size: 20px;
      }
      form {
        display: inline-block;
        margin-top: 20px;
      }
      input[type="email"] {
        padding: 10px;
        border-radius: 5px;
        border: none;
        box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
        margin-right: 10px;
      }
      button {
        background-color: #0077cc;
        color: #ffffff;
        padding: 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.2s ease-in-out;
      }
      button:hover {
        background-color: #005ea6;
      }
    </style>
  </head>
  <body>
    <div class="container">
      <h1>أُووه! انتهت صلاحية اشتراكك</h1>
      <p>نحن آسفون ، ولكن اشتراكك قد انتهى</p>
       <p>يرجى التواصل مع الشركة المطورة لتجدد اشتراكك</p>
    </div>
  </body>
</html>
