<?php 
session_start();

// Database configuration

$servername = "localhost";
$username = "u845846487_obax";
$password = "Amman9270.com";
$dbname = "u845846487_lawers";

	   $ftp_server = '141.136.39.165';
      $ftp_username = 'u845846487';
      $ftp_password = 'Amman9270.com';

// Create a database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$section = $_SESSION["section"];

$customer_id = $_SESSION["customer_id"];

// Initialize the $info variable
$info = "";

// Check if the 'info' parameter is set
if(isset($_REQUEST['info'])) {
    $info = $_REQUEST['info'];
}


$des ="";

if($section == 1) {
	
	$sql = "SELECT des FROM work_injuries where id=$customer_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	$des =   $row["des"];
  }
} else {

}
	
	
	
	
}
else
{
	
	if($section == 2) {
	
	$sql = "SELECT des FROM workers_fees where id=$customer_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	$des =   $row["des"];
  }
} else {

}
	
	
	
	
}
	else
	{
		
		if($section == 3) {
	
	$sql = "SELECT des FROM savings where id=$customer_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	$des =   $row["des"];
  }
} else {

}
	
	
	
	
}
		else
		{
			
			if($section == 4) {
	
	$sql = "SELECT des FROM traffic_accidents where id=$customer_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	$des =   $row["des"];
  }
} else {

}
	
	
	
	
}

			
		}

		
	}

}






if(isset($_REQUEST['save'])) {

	if($section == 1) {
		
		$sql = "UPDATE work_injuries SET des='$info' WHERE id=$customer_id";

if ($conn->query($sql) === TRUE) {
  echo "<div class='alert alert-success' role='alert'>
تم حفظ البيانات يرجى الضغط على تحديث الصفحة لكي تظهر البيانات
</div>";
} else {
  echo "Error updating record: " . $conn->error;
}
	
	
}
		
	
else
{
	
		if($section == 2) {
		
		$sql = "UPDATE workers_fees SET des='$info' WHERE id=$customer_id";

if ($conn->query($sql) === TRUE) {
    echo "<div class='alert alert-success' role='alert'>
تم حفظ البيانات يرجى الضغط على تحديث الصفحة لكي تظهر البيانات
</div>";
} else {
  echo "Error updating record: " . $conn->error;
}
	
	
}
	
	else
	{
			if($section == 3) {
		
		$sql = "UPDATE savings SET des='$info' WHERE id=$customer_id";

if ($conn->query($sql) === TRUE) {
  echo "<div class='alert alert-success' role='alert'>
تم حفظ البيانات يرجى الضغط على تحديث الصفحة لكي تظهر البيانات
</div>";
} else {
  echo "Error updating record: " . $conn->error;
}
	
	
}
		
		else{
			
				if($section == 4) {
		
		$sql = "UPDATE traffic_accidents SET des='$info' WHERE id=$customer_id";

if ($conn->query($sql) === TRUE) {
  echo "<div class='alert alert-success' role='alert'>
تم حفظ البيانات يرجى الضغط على تحديث الصفحة لكي تظهر البيانات
</div>";
} else {
  echo "Error updating record: " . $conn->error;
}
	
	
}
			
		}
		
		
	}
	
	
	
}
}


	
	
if(isset($_REQUEST['refresh'])) {
	
	
	header("Location: info_box.php");
	
	
	
}





?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Info Box</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <style>
        textarea {
            width: 100%;
            height: 500px;
            border: 1px solid #ccc;
            padding: 10px;
            font-size: 16px;
        }
    </style>
</head>
<body>
	<form action="info_box.php" method="post">
	
		<button type="submit" name="refresh" class="btn btn-primary">تحديث الصفحة</button>
	</form>


    <!-- Add appropriate HTML structure and classes for better styling -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <h1 class="text-center">صندوق المعلومات</h1>
                <form action="info_box.php" method="post">
                    <div class="form-group">
                        <!-- Add an ID to the textarea for JavaScript reference -->
                        <textarea name="info" id="employeeNotes" rows="10" cols="50" maxlength="1000"><?php echo htmlspecialchars($des); ?></textarea>
                    </div>
					
					<div class="d-flex justify-content-center">
					
					<button type="submit" name="save" class="btn btn-primary">حفظ</button>
					
					</div>
					

                </form>
            </div>
        </div>
    </div>

    <!-- Include necessary JavaScript libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.min.js" integrity="sha384-Rx+T1VzGupg4BHQYs2gCW9It+akI2MM/mndMCy36UVfodzcJcF0GGLxZIzObiEfa" crossorigin="anonymous"></script>
    
    <!-- JavaScript function to detect and set text direction -->
    <script>
        function setDirection() {
            var textarea = document.getElementById("employeeNotes");
            var text = textarea.value;

            // Check if the text contains Arabic characters
            if (/[\u0600-\u06FF]/.test(text)) {
                textarea.style.direction = "rtl"; // Set to right-to-left
            } else {
                textarea.style.direction = "ltr"; // Set to left-to-right
            }
        }

        // Call the setDirection function when the page loads
        window.onload = setDirection;
        
        // Call the setDirection function when the textarea content changes
        document.getElementById("employeeNotes").addEventListener("input", setDirection);
    </script>
</body>
</html>
