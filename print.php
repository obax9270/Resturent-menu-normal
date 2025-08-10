<?php 

session_start();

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


$user = $_SESSION["admin"];




?>




<!doctype html>
<html>
<head>
<meta charset="utf-8">
	    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">

<title>print</title>
</head>

<body>
	<div class="container-fluid">
	 <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
		 
		 <h3 style="text-align: center;">إصابات العمل</h3>
	<table class="table table-bordered border-dark" dir="rtl" style="width: 100%;">
		<tr>
		<td>رقم الهوية</td>
		
		<td>الاسم</td>
			
		<td>مصدر الملف</td>
		
		<td>تاريخ الاصابة</td>
			<td>نسبة العجز</td>
			<td>حساب الملف</td>
			<td>حسابات مستلمة</td>
			<td>تاريخ انتهاء الملف</td>
			<td>التاريخ</td>
		</tr>
		
		<?php 
											
											$sql = "SELECT customer.name,work_injuries.id,work_injuries.file_source,work_injuries.date_of_injury,work_injuries.disability_percentage,work_injuries.file_account,work_injuries.accounts_received,work_injuries.File_expiration_date,work_injuries.customer_id,work_injuries.date FROM customer join work_injuries on customer.id=work_injuries.customer_id where work_injuries.user_id = '".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	   $name = $row["name"];
	   $file_source = $row["file_source"];
	  $date_of_injury = $row["date_of_injury"];
	  $disability_percentage = $row["disability_percentage"];
	  $file_account = $row["file_account"];
	  $accounts_received = $row["accounts_received"];
	  $File_expiration_date = $row["File_expiration_date"];
	  $customer_id = $row["customer_id"];
	  $jo1 = $row["date"];
	  echo "
	  
	  <tr>
		<td>$customer_id</td>
		
		<td>$name</td>
			
		<td>$file_source</td>
		
		<td>$date_of_injury</td>
			<td>$disability_percentage</td>
			<td>$file_account</td>
			<td>$accounts_received</td>
			<td>$File_expiration_date</td>
			<td>$jo1</td>
		</tr>
	  
	  ";
	
		}
} else {
  
}
					  
											
											
											
											?>
			
		
		
		
		
		
		
	</table>
	</div>
	
	
		</div>

	
	    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>

	
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js" integrity="sha384-mQ93GR66B00ZXjt0YO5KlohRA5SY2XofN4zfuZxLkoj1gXtW8ANNCe9d5Y3eG5eD" crossorigin="anonymous"></script>
</body>
	<?php 
	
	$conn->close();
	
	?>
</html>