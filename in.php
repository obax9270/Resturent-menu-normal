
<?php
session_start();

$user = $_SESSION["admin"];

$in = $_SESSION["in"];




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


if(isset($_POST['upload'])){
	
	
	$local_file = "FTP_SERVER/". $user."/".$in."/" .$_FILES["file"]["tmp_name"];
$remote_file ="FTP_SERVER/". $user."/".$in."/" . $_FILES["file"]["name"];

$r = "home/u212127090/domains/lawers-co.com/public_html/".$_FILES["file"]["name"];

$folder_name = $user; // The name of the new folder
$parent_directory = "FTP_SERVER/"; // The path to the parent directory where the new folder will be created

// Create the new folder
if (!file_exists($parent_directory . $folder_name)) {
    mkdir($parent_directory . $folder_name, 0777, true);
    echo "تم إنشاء الملف التعريفي";
} else {
    
}


$date = date("d/m/y");
$time = date("h:i:sa");
	$remote_file2 = $_FILES["file"]["name"];


	


$folder_name2 = $in; // The name of the new folder
$parent_directory2 ="FTP_SERVER/". $user."/"; // The path to the parent directory where the new folder will be created

// Create the new folder
if (!file_exists($parent_directory2 . $folder_name2)) {
    mkdir($parent_directory2 . $folder_name2, 0777, true);
    
    echo "تم إنشاء الملف التعريفي الخاص بالزبون";
} else {
    
}




 $fileName = $_FILES['file']['name'];
  $fileSize = $_FILES['file']['size'];
  $fileType = $_FILES['file']['type'];
  $fileTempLocation = $_FILES['file']['tmp_name'];
  
  
   $targetDirectory = "FTP_SERVER/". $user."/".$in."/";
  $targetFile = $targetDirectory . $fileName;

  // Check if file already exists
  if (file_exists($targetFile)) {
    echo "Sorry, file already exists.";
    exit;
  }
  
  
  $maxFileSize = 1073741824; // 1 GB in bytes

if ($fileSize > $maxFileSize) {
    echo "Sorry, your file is too large.";
    exit;
}
  
  
   if(move_uploaded_file($fileTempLocation, $targetFile)) {
    echo "The file ".$fileName. " has been uploaded.";
    
    
    $sql = "INSERT INTO documents (path,name ,user_id, customer_id,date,time)
VALUES ('".$remote_file."','".$remote_file2."','".$user."','".$in."','".$date."','".$time."')";

if ($conn->query($sql) === TRUE) {
  
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}


	ftp_close($conn_id);


$conn->close();
    
    
    
    header("Location: in.php");
  } else {
    echo "Sorry, there was an error uploading your file.";
  }


/*
$conn_id = ftp_connect($ftp_server) or die("Could not connect to $ftp_server");

ftp_login($conn_id, $ftp_user, $ftp_pass);

if (ftp_put($conn_id, $remote_file, $local_file, FTP_ASCII)) {
    echo "<div class='success'>تم تحميل الملف.</div>";
} else {
    echo "<div class='error'>حدث خطاء اثنااء تحميل الملف يرجى االمحاولة مرة اخرى</div>";
}

*/



	
}





?>




<!DOCTYPE html>
<html>
<head>
	<title>تحميل ملف</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" integrity="sha512-f0c1JZr+T19lFlKT0WqtXHwxlTf4M4mFnhMFiZPbCYwuhzVgSb6n42E6U2B6Cul7VQD5ef5JDYtwWq3z5ZlrVQ==" crossorigin="anonymous" />
	<style>
		body {
			font-family: Arial, sans-serif;
			background-color: #f2f2f2;
			padding: 50px;
		}

		h1 {
			font-size: 36px;
			font-weight: 600;
			text-align: center;
			margin-bottom: 30px;
			color: #4CAF50;
		}

		.container {
			background-color: #fff;
			padding: 50px;
			border-radius: 10px;
			box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.3);
			max-width: 600px;
			margin: 0 auto;
		}

		form {
			margin-bottom: 30px;
		}

		label {
			display: block;
			margin-bottom: 10px;
			font-weight: 600;
		}

		input[type="file"] {
			display: block;
			margin-bottom: 20px;
			padding: 10px;
			border: none;
			border-radius: 5px;
			background-color: #f2f2f2;
			font-size: 16px;
			color: #555;
		}

		input[type="file"]:hover {
			background-color: #e6e6e6;
		}

		input[type="submit"] {
			background-color: #4CAF50;
			color: #fff;
			border: none;
			padding: 10px 20px;
			border-radius: 5px;
			cursor: pointer;
			font-size: 16px;
			transition: background-color 0.2s ease-in-out;
		}

		input[type="submit"]:hover {
			background-color: #3e8e41;
		}

		.upload-icon {
			font-size: 48px;
			color: #4CAF50;
			margin-bottom: 20px;
		}
	</style>
	
	<script>
	
	function gohome() {
			
			window.location.href="controle.php";
		}
	</script>
</head>
<body>	<button type="button" onClick="gohome()" ><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
  <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5ZM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5 5 5Z"/>
</svg></button>
	<div class="container">
	
		<h1>تحميل ملف</h1>
		<form action="in.php" method="post" enctype="multipart/form-data">
			<label for="file"><i class="fas fa-cloud-upload-alt upload-icon"></i>إختر الملف الي تود تحميله </label>
			<input type="file" id="file" name="file">
			<input type="submit" value="Upload" name="upload">
		</form>
	</div>
</body>
</html>
