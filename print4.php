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
		 
		 <h3 style="text-align: center;">الضريبة المستردة</h3>
	<table class="table table-bordered border-dark" dir="rtl">
		<tr>
		<td>رقم الهوية</td>
		
		<td>الاسم</td>
			
		<td>تاريخ رفع الملف</td>
		
		<td>حالة الملف</td>
			<td>نسبة الاتعاب</td>
			<td>المبلغ الموحول</td>
			<td>الاتعاب</td>
			<td>التاريخ</td>
		</tr>
		
		<?php 
											
											$sql ="SELECT customer.name,refunded_tax.id,refunded_tax.date_of_upload_file,refunded_tax.status_of_file,refunded_tax.fee_pre,refunded_tax.transfer_mony,refunded_tax.fees,refunded_tax.customer_id,refunded_tax.date FROM customer join refunded_tax on customer.id=refunded_tax.customer_id where refunded_tax.user_id = '".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	   $name = $row["name"];
	  $customer_id = $row["customer_id"];
	   $worker_name = $row["date_of_upload_file"];
	  $work_end_date = $row["status_of_file"];
	  $file_upload_date = $row["fee_pre"];
	  $court_date = $row["transfer_mony"];
	  $account = $row["fees"];
	$jo4 = $row["date"];
	  echo "
	  
	  <tr>
		<td>$customer_id</td>
		
		<td>$name</td>
			
		<td>$worker_name</td>
		
		<td>$work_end_date</td>
			<td>$file_upload_date</td>
			<td>$court_date</td>
			<td>$account</td>
			<td>$jo4</td>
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