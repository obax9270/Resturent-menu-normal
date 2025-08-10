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
		 
		 <h3 style="text-align: center;">أتعاب العمال</h3>
	<table class="table table-bordered border-dark" dir="rtl">
		<tr>
		<td>رقم الهوية</td>
		
		<td>الاسم</td>
			
		<td>تاريخ انتهاء العمل</td>
		
		<td>إسم العمل</td>
			<td>تاريخ رفع الملف</td>
			<td>تاريخ المحكمة</td>
			<td>الحساب</td>
			<td>تاريخ انتهاء الملف</td>
			<td>التاريخ</td>
		</tr>
		
		<?php 
											
											$sql = "SELECT customer.name,workers_fees.id,workers_fees.worker_name,workers_fees.work_end_date,workers_fees.file_upload_date,workers_fees.court_date,workers_fees.account,workers_fees.file_end_date,workers_fees.customer_id,workers_fees.date FROM customer join workers_fees on customer.id=workers_fees.customer_id where workers_fees.user_id = '".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
 $id = $row["id"];
	
	   $name = $row["name"];
	   $worker_name = $row["worker_name"];
	  $work_end_date = $row["work_end_date"];
	  $file_upload_date = $row["file_upload_date"];
	  $court_date = $row["court_date"];
	  $account = $row["account"];
	  $file_end_date = $row["file_end_date"];
	  $customer_id = $row["customer_id"];
	    $jo2= $row["date"];
	  echo "
	  
	  <tr>
		<td>$customer_id</td>
		
		<td>$name</td>
			<td>$worker_name</td>
		<td>$work_end_date</td>
		
		<td>$file_upload_date</td>
			<td>$court_date</td>
			<td>$account</td>
			<td>$file_end_date</td>
			
			<td>$jo2</td>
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
</html><!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
</body>
</html>