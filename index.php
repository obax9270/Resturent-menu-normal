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

 $_SESSION["id_select"]="";
 $_SESSION["edit"]="";	
 $_SESSION["edit3"]="";
 $_SESSION["edit4"]="";
 $_SESSION["edit5"]="";
$_SESSION["edit6"]="";
$_SESSION["edit7"]="" ;
$_SESSION["edit8"]="";
 $_SESSION["phone"]="";
$_SESSION["phone_num"]="";
$_SESSION["in"]="";
$_SESSION["out"]="";
$_SESSION["delete11"]="";
$_SESSION["delete12"]="";
$id ="";
	$Password ="";
if(isset($_POST['id'])||isset($_POST['password'])){
	$id = $_POST['id'];
	$Password = $_POST['password'];
	
	
}

 $_SESSION["admin"] ="";

if(isset($_POST['signin'])){
	
	$sql = "SELECT id, password FROM users where id = '".$id."' and password ='".$Password."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	 $id =  $row["id"];
	 $Password =  $row["password"];
	  $_SESSION["admin"] = $id;
	  header("Location: controle.php");
	  
	  
  }
} else {
 
	
	echo "<div class='alert alert-danger' role='alert'>
  the id or password is incorrect
</div>";
}


	
	
}





?>


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>signin</title>
	    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">

	
	
	<style>
	
	/*
*
* ==========================================
* CUSTOM UTIL CLASSES
* ==========================================
*
*/
.login,
.image {
  min-height: 100vh;
}

.bg-image {
  background-image: url('https://wallpapercave.com/wp/wp2750261.jpg');
  background-size: cover;
  background-position: center center;
}
	
	
	</style>
</head>

<body>
	
	<div class="container-fluid">
    <div class="row no-gutter">
        <!-- The image half -->
        <div class="col-md-6 d-none d-md-flex bg-image"></div>


        <!-- The content half -->
        <div class="col-md-6 bg-light">
            <div class="login d-flex align-items-center py-5">

                <!-- Demo content-->
                <div class="container">
                    <div class="row">
                        <div class="col-lg-10 col-xl-7 mx-auto">
                            <h3 class="display-4">Sign in</h3>
                            
                            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
                                <div class="form-group mb-3">
                                    <input id="inputEmail" type="text" placeholder="ID#" required="" autofocus="" name="id" class="form-control rounded-pill border-0 shadow-sm px-4">
                                </div>
                                <div class="form-group mb-3">
                                    <input id="inputPassword" type="password" placeholder="Password" required="" name="password" class="form-control rounded-pill border-0 shadow-sm px-4 text-primary">
                                </div>
                                
                                <button type="submit" class="btn btn-primary btn-block text-uppercase mb-2 rounded-pill shadow-sm" name="signin">Sign in</button>
                              
                            </form>
                        </div>
                    </div>
                </div><!-- End -->

            </div>
        </div><!-- End -->

    </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>

	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js" integrity="sha384-mQ93GR66B00ZXjt0YO5KlohRA5SY2XofN4zfuZxLkoj1gXtW8ANNCe9d5Y3eG5eD" crossorigin="anonymous"></script>
	<?php 
	
	
	$conn->close();
	
	?>
</body>
</html>