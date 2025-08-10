<?php 
session_start();

$servername = "localhost";
$username = "u845846487_obax";
$password = "Amman9270.com";
$dbname = "u845846487_lawers";


$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}







$date = date("m/d/y");

$user = $_SESSION["admin"];
$edit ="";
$edit3="";
$edit4 = "";
$edit5 = "";
$edit6 = "";
$edit7 ="" ;
$edit8 ="";

$id_select ="";
//$id_select = $_SESSION["id_select"];
$edit = $_SESSION["edit"];	
$edit3 = $_SESSION["edit3"];
$edit4 = $_SESSION["edit4"];
$edit5 = $_SESSION["edit5"];
$edit6 = $_SESSION["edit6"];
$edit7 =$_SESSION["edit7"] ;
$edit8 =$_SESSION["edit8"];
$in =$_SESSION["in"];
$out =$_SESSION["out"];
$move_phone =$_SESSION["phone"];
$phone_num = $_SESSION["phone_num"];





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




if(isset($_POST['selected'])){
	
$id_select =	$_POST['selected'];
	
}



if($user ==""){
	
	header("Location: index.php");
	
	
}


if($user =="")
{
	
	header("Location: index.php");
}


 $firstname =  "";
	  
	 $lastname = "";
$photo  ="";

$status = "";


$sql = "SELECT * FROM users where id ='".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
 // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	
		$firstname=  $row["fname"];
		$lastname = $row["lname"];
	  $photo = $row["photo"];
	  $com_name = $row["com_name"];
  $status = $row["status"];
  }
} else {

}



if($status==1){
    
   // header("Location: expired_page.php");
}


$id = "";
	$name = "";
	$phone = "";
$address = "";
if(isset($_POST['id'])||isset($_POST['name'])||isset($_POST['phone'])||isset($_POST['address'])){
	
	$id = $_POST['id'];
	$name = $_POST['name'];
	$phone = $_POST['phone'];
	$address = $_POST['address'];
}


if(isset($_POST['save'])){
	
	$sql = "INSERT INTO customer (id, name, phone,address,user_id)
VALUES ('".$id."','".$name."','".$phone."','".$address."','".$user."')";

if ($conn->query($sql) === TRUE) {
	echo "<div class='alert alert-success' role='alert'>
  تم اضافة الزبون
</div>";
	header("Location: controle.php");
	

} else {
 
}
	
	
}

$name2 = "";
	$phone2 ="";

if(isset($_POST['name2'])||isset($_POST['phone2'])||isset($_POST['address2'])){
	$name2 = $_POST['name2'];
	$phone2 =$_POST['phone2'];
	$address2 =$_POST['address2'];
	
}

 
	 
	 
		 
		 
	

        $name5 =  "";
	 $phone5 = "";
$address5 = "";
		  
		  $sql = "SELECT * FROM customer where id ='".$edit."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   //echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	 $name5 =  $row["name"];
	 $phone5 = $row["phone"];
	  $address5 = $row["address"];
	
  }
} else {
  
}

 



		  
		  if(isset($_POST['edit'])){
			  
			  
			  $sql = "UPDATE customer SET name='".$name2."', phone ='".$phone2."', address ='".$address2."' where id ='".$edit."'";

if ($conn->query($sql) === TRUE) {
	header("Location: controle.php");
 
} else {
  echo "Error updating record: " . $conn->error;
}

		  }
		  




        $name6 =  "";
	 $phone6 = "";
  $address6 = ""; 
	   $fie_source6 ="";
	  $date_of_injury6 = "";
	  $disability_percentage6 ="" ;
	  $file_account6 = "";
	  $accounts_received6 = "";
	  $File_expiration_date6 = "";
  //$jo1 = "";
		  
		  $sql = "SELECT * FROM work_injuries where id ='".$edit."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   //echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  


		  
	   $fie_source6 = $row["file_source"];
	  $date_of_injury6 = $row["date_of_injury"];
	  $disability_percentage6 = $row["disability_percentage"];
	  $file_account6 = $row["file_account"];
	  $accounts_received6 = $row["accounts_received"];
	  $File_expiration_date6 = $row["File_expiration_date"];
	 // $jo1 = $row["date"];
	
  }
} else {
  
}


 $tabs ="";

$sql = "SELECT tabs FROM users where id='".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	 $tabs =$row["tabs"];
  }
} else {
  echo "0 results";
}




        $name8 =  "";
	 $phone8 = "";
  $address8 = ""; 
	   $fie_source8 ="";
	  $date_of_injury8 = "";
	  $disability_percentage8 ="" ;
	  $file_account8 = "";
	  $accounts_received8 = "";
	  $File_expiration_date8 = "";

		  
		  $sql = "SELECT * FROM workers_fees where id ='".$edit."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   //echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  


		  
	   $fie_source8 = $row["worker_name"];
	  $date_of_injury8 = $row["work_end_date"];
	  $disability_percentage8 = $row["file_upload_date"];
	  $file_account8 = $row["court_date"];
	  $accounts_received8 = $row["account"];
	  $File_expiration_date8 = $row["file_end_date"];
	  
	
  }
} else {
  
}




  
	



   $file_source8 = "";
	  $date_of_injury8 = "";
	  $disability_percentage8 = "";
	  $file_account8 = "";
	  $accounts_received8 = "";
	  $File_expiration_date8 = "";

if(isset($_POST['file_source8'])||isset($_POST['date_of_injury8'])||isset($_POST['disability_percentage8'])||isset($_POST['file_account8'])||isset($_POST['accounts_received8'])||isset($_POST['File_expiration_date8'])||isset($_POST['jojo2'])){
	

	   $file_source8 = $_POST["file_source8"];
	  $date_of_injury8 = $_POST["date_of_injury8"];
	  $disability_percentage8 = $_POST["disability_percentage8"];
	  $file_account8 = $_POST["file_account8"];
	  $accounts_received8 = $_POST["accounts_received8"];
	  $File_expiration_date8 = $_POST["File_expiration_date8"];
	  $jo2 = $_POST["jojo2"];
	
}





 
	
	   $file_source6 = "";
	  $date_of_injury6 = "";
	  $disability_percentage6 = "";
	  $file_account6 = "";
	  $accounts_received6 = "";
	  $File_expiration_date6 = "";
  $jo1 = "";

if(isset($_POST['file_source6'])||isset($_POST['date_of_injury6'])||isset($_POST['disability_percentage6'])||isset($_POST['file_account6'])||isset($_POST['accounts_received6'])||isset($_POST['File_expiration_date6'])||isset($_POST['jojo1'])){
	

	   $file_source6 = $_POST["file_source6"];
	  $date_of_injury6 = $_POST["date_of_injury6"];
	  $disability_percentage6 = $_POST["disability_percentage6"];
	  $file_account6 = $_POST["file_account6"];
	  $accounts_received6 = $_POST["accounts_received6"];
	  $File_expiration_date6 = $_POST["File_expiration_date6"];
	
	  $jo1 = $_POST["jojo1"];
}




	   $file_source11 = "";
	  $date_of_injury11 = "";
	  $disability_percentage11 = "";
	  $file_account11 = "";
	  $accounts_received11 = "";
	  $File_expiration_date11 = "";

if(isset($_POST['file_source11'])||isset($_POST['date_of_injury11'])||isset($_POST['disability_percentage11'])||isset($_POST['file_account11'])||isset($_POST['accounts_received11'])||isset($_POST['File_expiration_date11'])||isset($_POST['jojo3'])){
	

	   $file_source11 = $_POST["file_source11"];
	  $date_of_injury11 = $_POST["date_of_injury11"];
	  $disability_percentage11 = $_POST["disability_percentage11"];
	  $file_account11 = $_POST["file_account11"];
	  $accounts_received11 = $_POST["accounts_received11"];
	  $File_expiration_date11 = $_POST["File_expiration_date11"];
	
	$jo3 = $_POST["jojo3"];
}



	   $file_source12 = "";
	  $date_of_injury12 = "";
	  $disability_percentage12 = "";
	  $file_account12 = "";
	  $accounts_received12 = "";
	  $File_expiration_date12 = "";


if(isset($_POST['file_source12'])||isset($_POST['date_of_injury12'])||isset($_POST['disability_percentage12'])||isset($_POST['file_account12'])||isset($_POST['accounts_received12'])||isset($_POST['File_expiration_date12'])||isset($_POST['joo4'])){
	

	   $file_source12 = $_POST["file_source12"];
	  $date_of_injury12 = $_POST["date_of_injury12"];
	  $disability_percentage12 = $_POST["disability_percentage12"];
	  $file_account12 = $_POST["file_account12"];
	  $accounts_received12 = $_POST["accounts_received12"];
	  $File_expiration_date12 = $_POST["File_expiration_date12"];
	$jo4 = $_POST["jojo4"];
	
}
//الضريبة المستردة

if(isset($_POST['edit5'])){
			 $result = $file_account12 * $disability_percentage12 / 100 ;
			  
			  $sql = "UPDATE refunded_tax SET  date_of_upload_file = '".$file_source12."', status_of_file ='".$date_of_injury12."', fee_pre ='".$disability_percentage12."', transfer_mony ='".$file_account12."', fees ='".$result."', date ='".$jo4."' where id =".$edit6;

if ($conn->query($sql) === TRUE) {
	header("Location: controle.php");
 
} else {
  echo "Error updating record: " . $conn->error;
}

		  }





   $file_source14 = "";
	  $date_of_injury14 = "";
	  $disability_percentage14 = "";
	  $file_account14 = "";
	  $accounts_received14 = "";
	  $File_expiration_date14 = "";

if(isset($_POST['file_source14'])||isset($_POST['date_of_injury14'])||isset($_POST['disability_percentage14'])||isset($_POST['file_account14'])||isset($_POST['jojo5'])){
	

	   $file_source14 = $_POST["file_source14"];
	  $date_of_injury14 = $_POST["date_of_injury14"];
	  $disability_percentage14 = $_POST["disability_percentage14"];
	  $file_account14 = $_POST["file_account14"];
	  $accounts_received14 = $_POST["accounts_received14"];
	  $File_expiration_date14 = $_POST["File_expiration_date14"];
	$jo5 = $_POST["jojo5"];
	
}


if(isset($_POST['edit6'])){
			  
			  
			  $sql = "UPDATE office_accounts SET  Revenues = '".$file_source14."', expenses ='".$date_of_injury14."', expenses ='".$disability_percentage14."', total ='".$file_account14."',date ='".$jo5."' where id =".$edit7;

if ($conn->query($sql) === TRUE) {
	header("Location: controle.php");
 
} else {
  echo "Error updating record: " . $conn->error;
}

		  }






//التوفيرات

if(isset($_POST['edit4'])){
			  $result = $file_account11 *$disability_percentage11 / 100;
			  
			  $sql = "UPDATE savings SET  Duration = '".$file_source11."', approval ='".$date_of_injury11."', fee_per ='".$disability_percentage11."', tranfer_mony ='".$file_account11."', fees ='".$result."' , date ='".$jo3."'where id =".$edit5;

if ($conn->query($sql) === TRUE) {
	header("Location: controle.php");
 
} else {
  echo "Error updating record: " . $conn->error;
}

		  }



  if(isset($_POST['edit2'])){
			  
			  
			  $sql = "UPDATE work_injuries SET  file_source = '".$file_source6."', date_of_injury ='".$date_of_injury6."', disability_percentage ='".$disability_percentage6."', file_account ='".$file_account6."', accounts_received ='".$accounts_received6."', File_expiration_date ='".$File_expiration_date6."', date ='".$jo1."' where id =".$edit3;

if ($conn->query($sql) === TRUE) {
	header("Location: controle.php");
 
} else {
  echo "Error updating record: " . $conn->error;
}

		  }



 if(isset($_POST['edit3'])){
			  
			  
			  $sql = "UPDATE workers_fees SET  worker_name = '".$file_source8."', work_end_date ='".$date_of_injury8."', file_upload_date ='".$disability_percentage8."', court_date ='".$file_account8."', account='".$accounts_received8."', file_end_date ='".$File_expiration_date8."', date ='".$jo2."' where id =".$edit4;

if ($conn->query($sql) === TRUE) {
	header("Location: controle.php");
 
} else {
  echo "Error updating record: " . $conn->error;
}

		  }

	$name7 = "";
	   $phone7 ="";
		  $address7 = ""; 
	   $file_source7 = "";
	  $date_of_injury7 = "";
	  $disability_percentage7 = "";
	  $file_account7 = "";
	  $accounts_received7 = "";
	  $File_expiration_date7 = "";
 $select1 = "";

if(isset($_POST['name7'])||isset($_POST['phone7'])||isset($_POST['address7'])||isset($_POST['file_source7'])||isset($_POST['date_of_injury7'])||isset($_POST['disability_percentage7'])||isset($_POST['file_account7'])||isset($_POST['accounts_received7'])||isset($_POST['File_expiration_date7'])||isset($_POST['selected1'])){
	$id7 = $_POST["id7"];
	$name7 = $_POST["name7"];
	   $phone7 = $_POST["phone7"];
		  $address7 = $_POST["address7"]; 
	   $file_source7 = $_POST["file_source7"];
	  $date_of_injury7 = $_POST["date_of_injury7"];
	  $disability_percentage7 = $_POST["disability_percentage7"];
	  $file_account7 = $_POST["file_account7"];
	  $accounts_received7 = $_POST["accounts_received7"];
	  $File_expiration_date7 = $_POST["File_expiration_date7"];
	 $selected1 = $_POST["selected1"];
	 $na1 = $_POST["na1"];
	 $ph1 = $_POST["ph1"];
	 $add1 = $_POST["add1"];
	
}




if(isset($_POST['save2'])){
	
	
	
	$sql = "SELECT id, name, phone,address,user_id FROM customer where id = '$selected1'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
  //  echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	  
  }
	
	
	$sql = "INSERT INTO work_injuries ( file_source,date_of_injury,disability_percentage,file_account,accounts_received,File_expiration_date,user_id,customer_id,date)
VALUES ('".$file_source7."','".$date_of_injury7."','".$disability_percentage7."','".$file_account7."','".$accounts_received7."','".$File_expiration_date7."','".$user."','".$selected1."','".$date."')";

if ($conn->query($sql) === TRUE) {
	echo "<div class='alert alert-success' role='alert'>
  تم اضافة 
</div>";
	
	
	
	
	
	

	
	
	
	
	header("Location: controle.php");
	

} else {
	echo "<div class='alert alert-success' role='alert'>
 $sql . <br> . $conn->error;
</div>";
   
}
	
	
	
} else {

	
	
	
	$sql = "INSERT INTO customer (id, name, phone,address,user_id)
VALUES ('$selected1', '$na1', '$ph1','$add1','$user')";

if ($conn->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

	
	
	$sql = "INSERT INTO work_injuries ( file_source,date_of_injury,disability_percentage,file_account,accounts_received,File_expiration_date,user_id,customer_id,date)
VALUES ('".$file_source7."','".$date_of_injury7."','".$disability_percentage7."','".$file_account7."','".$accounts_received7."','".$File_expiration_date7."','".$user."','".$selected1."','".$date."')";

if ($conn->query($sql) === TRUE) {
	echo "<div class='alert alert-success' role='alert'>
  تم اضافة 
</div>";
	
	
	
	
	
	

	
	
	
	
	header("Location: controle.php");
	

} else {
	echo "<div class='alert alert-success' role='alert'>
 $sql . <br> . $conn->error;
</div>";
   
}
	
	
	
	
	
}

}




$name9 = "";
	   $phone9 ="";
		  $address9 = ""; 
	   $file_source9 = "";
	  $date_of_injury9 = "";
	  $disability_percentage9 = "";
	  $file_account9 = "";
	  $accounts_received9 = "";
	  $File_expiration_date9 = "";
  $selected2 = "";
	$na2 = "";
	$ph2 = "";
	$add2 = "";

if(isset($_POST['name9'])||isset($_POST['phone9'])||isset($_POST['address9'])||isset($_POST['file_source9'])||isset($_POST['date_of_injury9'])||isset($_POST['disability_percentage9'])||isset($_POST['file_account9'])||isset($_POST['accounts_received9'])||isset($_POST['File_expiration_date9'])){
	//$id9 = $_POST["id9"];
	//$name9 = $_POST["name9"];
	 //  $phone9 = $_POST["phone9"];
		  //$address9 = $_POST["address9"]; 
	   $file_source9 = $_POST["file_source9"];
	  $date_of_injury9 = $_POST["date_of_injury9"];
	  $disability_percentage9 = $_POST["disability_percentage9"];
	  $file_account9 = $_POST["file_account9"];
	  $accounts_received9 = $_POST["accounts_received9"];
	  $selected2 = $_POST["selected2"];
	$na2 = $_POST["na2"];
	$ph2 = $_POST["ph2"];
	$add2 = $_POST["add2"];
}

	






if(isset($_POST['save3'])){
	
	
	
	$sql = "SELECT id, name, phone,address,user_id FROM customer where id = '$selected2'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
  //  echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	  
  }
	
	
	
	$sql = "INSERT INTO workers_fees ( worker_name,work_end_date,file_upload_date,court_date,account,file_end_date,user_id,customer_id,date)
VALUES ('".$file_source9."','".$date_of_injury9."','".$disability_percentage9."','".$file_account9."','".$accounts_received9."','".$File_expiration_date9."','".$user."','".$selected2."','".$date."')";

if ($conn->query($sql) === TRUE) {
	echo "<div class='alert alert-success' role='alert'>
  تم اضافة 
</div>";
	
	
	
	
	
	

	
	
	
	
	header("Location: controle.php");
	

} else {
	echo "<div class='alert alert-success' role='alert'>
 $sql . <br> . $conn->error;
</div>";
   
}
	
	
	
} else {

	
	
	
	$sql = "INSERT INTO customer (id, name, phone,address,user_id)
VALUES ('$selected2', '$na2', '$ph2','$add2','$user')";

if ($conn->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

	
	
	
	$sql = "INSERT INTO workers_fees ( worker_name,work_end_date,file_upload_date,court_date,account,file_end_date,user_id,customer_id,date)
VALUES ('".$file_source9."','".$date_of_injury9."','".$disability_percentage9."','".$file_account9."','".$accounts_received9."','".$File_expiration_date9."','".$user."','".$selected2."','".$date."')";

if ($conn->query($sql) === TRUE) {
	echo "<div class='alert alert-success' role='alert'>
  تم اضافة 
</div>";
	
	
	
	
	
	

	
	
	
	
	header("Location: controle.php");
	

} else {
	echo "<div class='alert alert-success' role='alert'>
 $sql . <br> . $conn->error;
</div>";
   
}
	
	
	
	
	
}

}










	
	
	
	
		
	















$name10 = "";
	   $phone10 ="";
		  $address10 = ""; 
	   $file_source10 = "";
	  $date_of_injury10 = "";
	  $disability_percentage10 = "";
	  $file_account10 = "";
	  $accounts_received10 = "";
	  $File_expiration_date10 = "";
 $selected3 = "";
	  $na3 ="";
	  $ph3 = "";
	  $add3 = "";

if(isset($_POST['name10'])||isset($_POST['phone10'])||isset($_POST['address10'])||isset($_POST['file_source10'])||isset($_POST['date_of_injury10'])||isset($_POST['disability_percentage10'])||isset($_POST['file_account10'])||isset($_POST['accounts_received10'])||isset($_POST['File_expiration_date10'])){
	

		
	   $file_source10 = $_POST["file_source10"];
	  $date_of_injury10 = $_POST["date_of_injury10"];
	  $disability_percentage10 = $_POST["disability_percentage10"];
	  $file_account10 = $_POST["file_account10"];
	  $accounts_received10 = $_POST["accounts_received10"];
	
  $selected3 = $_POST["selected3"];
	  $na3 = $_POST["na3"];
	  $ph3 = $_POST["ph3"];
	  $add3 = $_POST["add3"];
	
	
}









if(isset($_POST['save4'])){
	
	
	
	$sql = "SELECT id, name, phone,address,user_id FROM customer where id = '$selected3'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
  //  echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	  
  }
	
	
	$result = $file_account10 *$disability_percentage10 / 100;
	
	$sql = "INSERT INTO savings ( Duration,approval,fee_per,tranfer_mony,fees,user_id ,customer_id,date)
VALUES ('".$file_source10."','".$date_of_injury10."','".$disability_percentage10."','".$file_account10."','".$result ."','".$user."','".$selected3."','".$date."')";

if ($conn->query($sql) === TRUE) {
	echo "<div class='alert alert-success' role='alert'>
  تم اضافة 
</div>";
	
	
	
	
	
	

	
	
	
	
	header("Location: controle.php");
	

} else {
	echo "<div class='alert alert-success' role='alert'>
 $sql . <br> . $conn->error;
</div>";
   
}
	
	
	
} else {

	
	
	
	$sql = "INSERT INTO customer (id, name, phone,address,user_id)
VALUES ('$selected3', '$na3', '$ph3','$add3','$user')";

if ($conn->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

	
	
	
$result = $file_account10 *$disability_percentage10 / 100;
	
	$sql = "INSERT INTO savings ( Duration,approval,fee_per,tranfer_mony,fees,user_id ,customer_id,date)
VALUES ('".$file_source10."','".$date_of_injury10."','".$disability_percentage10."','".$file_account10."','".$result ."','".$user."','".$selected3."','".$date."')";

if ($conn->query($sql) === TRUE) {
	echo "<div class='alert alert-success' role='alert'>
  تم اضافة 
</div>";
	
	
	
	
	
	

	
	
	
	
	header("Location: controle.php");
	

} else {
	echo "<div class='alert alert-success' role='alert'>
 $sql . <br> . $conn->error;
</div>";
   
}
	
	
	
	
	
}

}

























$name13 = "";
	   $phone13 ="";
		  $address13 = ""; 
	   $file_source13 = "";
	  $date_of_injury13 = "";
	  $disability_percentage13 = "";
	  $file_account13 = "";
	  $accounts_received13 = "";
	  $File_expiration_date13 = "";

if(isset($_POST['name13'])||isset($_POST['phone13'])||isset($_POST['address13'])||isset($_POST['file_source13'])||isset($_POST['date_of_injury13'])||isset($_POST['disability_percentage13'])||isset($_POST['file_account13'])||isset($_POST['accounts_received13'])||isset($_POST['File_expiration_date13'])){
	

		
	   $file_source13 = $_POST["file_source13"];
	  $date_of_injury13 = $_POST["date_of_injury13"];
	  $disability_percentage13 = $_POST["disability_percentage13"];
	  $file_account13 = $_POST["file_account13"];
	  $accounts_received13 = $_POST["accounts_received13"];

	
	
}




//الضريبة المستردة

if(isset($_POST['save5'])){
	
	
	$result = $file_account13 * $disability_percentage13 / 100;
	
	$sql = "INSERT INTO refunded_tax ( date_of_upload_file,status_of_file,fee_pre,transfer_mony,fees,user_id ,customer_id ,date)
VALUES ('".$file_source13."','".$date_of_injury13."','".$disability_percentage13."','".$file_account13."','".$result."','".$user."','".$id_select."','".$date."')";

if ($conn->query($sql) === TRUE) {
	echo "<div class='alert alert-success' role='alert'>
  تم اضافة 
</div>";
	header("Location: controle.php");
	

} else {
	echo "<div class='alert alert-success' role='alert'>
 $sql . <br> . $conn->error;
</div>";
   
}
	
	
}













$name15 = "";
	   $phone15 ="";
		  $address15 = ""; 
	   $file_source15 = "";
	  $date_of_injury15 = "";
	  $disability_percentage15 = "";
	  $file_account15 = "";
	  $accounts_received15 = "";
	  $File_expiration_date15 = "";

if(isset($_POST['name15'])||isset($_POST['phone15'])||isset($_POST['address15'])||isset($_POST['file_source15'])||isset($_POST['date_of_injury15'])||isset($_POST['disability_percentage15'])||isset($_POST['file_account15'])||isset($_POST['accounts_received15'])||isset($_POST['File_expiration_date15'])){
	

		
	   $file_source15 = $_POST["file_source15"];
	  $date_of_injury15 = $_POST["date_of_injury15"];
	  $disability_percentage15 = $_POST["disability_percentage15"];
	  $file_account15 = $_POST["file_account15"];
	  

	
	
}



if(isset($_POST['save6'])){
	
	$sql = "INSERT INTO office_accounts (Revenues,expenses,resources,total,user_id,date)
VALUES ('".$file_source15."','".$date_of_injury15."','".$disability_percentage15."','".$file_account15."','".$user."','".$date."')";

if ($conn->query($sql) === TRUE) {
	echo "<div class='alert alert-success' role='alert'>
  تم اضافة 
</div>";
	header("Location: controle.php");
	

} else {
	echo "<div class='alert alert-success' role='alert'>
 $sql . <br> . $conn->error;
</div>";
   
}
	
	
}






$name17 = "";
	   $phone17 ="";
		  $address17 = ""; 
	   $file_source17 = "";
	  $date_of_injury17 = "";
	  $disability_percentage17 = "";
	  $file_account17 = "";
	  $accounts_received17 = "";
	  $File_expiration_date17 = "";
   $selected4 = "";
	  $na4 = "";
	  $ph4 = "";
	  $add4 = "";

if(isset($_POST['name17'])||isset($_POST['phone17'])||isset($_POST['address17'])||isset($_POST['file_source17'])||isset($_POST['date_of_injury17'])||isset($_POST['disability_percentage17'])||isset($_POST['file_account17'])||isset($_POST['accounts_received17'])||isset($_POST['File_expiration_date17'])){
	

		
	   $file_source17 = $_POST["file_source17"];
	  $date_of_injury17 = $_POST["date_of_injury17"];
	  $disability_percentage17 = $_POST["disability_percentage17"];
	  $file_account17 = $_POST["file_account17"];
	  
	
	   $selected4 = $_POST["selected4"];
	  $na4 = $_POST["na4"];
	  $ph4 = $_POST["ph4"];
	  $add4 = $_POST["add4"];

	
	
}






if(isset($_POST['save7'])){
	
	
	
	$sql = "SELECT id, name, phone,address,user_id FROM customer where id = '$selected4'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
  //  echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	  
  }
	
	

	
	$sql = "INSERT INTO traffic_accidents ( date_file_rec,date_of_injury,date,user_id,customer_id)
VALUES ('".$file_source17."','".$date_of_injury17."','".$date."','".$user."','".$selected4."')";

if ($conn->query($sql) === TRUE) {
	echo "<div class='alert alert-success' role='alert'>
  تم اضافة 
</div>";
	
	
	
	
	
	

	
	
	
	
	header("Location: controle.php");
	

} else {
	echo "<div class='alert alert-success' role='alert'>
 $sql . <br> . $conn->error;
</div>";
   
}
	
	
	
} else {

	
	
	
	$sql = "INSERT INTO customer (id, name, phone,address,user_id)
VALUES ('$selected4', '$na4', '$ph4','$add4','$user')";

if ($conn->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

	
	
	

	
$sql = "INSERT INTO traffic_accidents ( date_file_rec,date_of_injury,date,user_id,customer_id)
VALUES ('".$file_source17."','".$date_of_injury17."','".$date."','".$user."','".$selected4."')";

if ($conn->query($sql) === TRUE) {
	echo "<div class='alert alert-success' role='alert'>
  تم اضافة 
</div>";
	
	
	
	
	
	

	
	
	
	
	header("Location: controle.php");
	

} else {
	echo "<div class='alert alert-success' role='alert'>
 $sql . <br> . $conn->error;
</div>";
   
}
	
	
	
	
	
}

}







//توفيرات












 $selected =   "";
											   if(isset($_POST['selected'])){
												  
												 $selected =   $_POST['selected'];
												   
												   
												   
												   
											   }

 $phonee =  "";
	  $namee = "";   

		 $phoneee =  "";
	  $nameee = "";   
			   
			   $sql = "SELECT name,phone FROM customer where id = '".$selected."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	 $phoneee =  $row["phone"];
	  $nameee = $row["name"];
  }
} else {

}



  



				  
					     $file_sourcee = "";
	  $date_of_injurye = "";
	  $disability_percentagee = "";
	  $file_accounte = "";
	  $accounts_receivede = "";
	  $File_expiration_datee = "";
	  $customer_ide = "";
					 
					  
					  $sql = "SELECT * FROM work_injuries where id ='".$edit3."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	   $ide = $row["id"];
	
	  
	   $file_sourcee = $row["file_source"];
	  $date_of_injurye = $row["date_of_injury"];
	  $disability_percentagee = $row["disability_percentage"];
	  $file_accounte = $row["file_account"];
	  $accounts_receivede = $row["accounts_received"];
	  $File_expiration_datee = $row["File_expiration_date"];
	  $customer_ide = $row["customer_id"];
  }
} else {
  
}


	
				  
					     $file_sourcee1 = "";
	  $date_of_injurye1 = "";
	  $disability_percentagee1 = "";
	  $file_accounte1 = "";
	  $accounts_receivede1 = "";
	  $File_expiration_datee1 = "";
	  $customer_ide1 = "";
					 
					  
					  $sql = "SELECT * FROM workers_fees where id ='".$edit4."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	   $ide1 = $row["id"];
	
	  
	   $file_sourcee1 = $row["worker_name"];
	  $date_of_injurye1 = $row["work_end_date"];
	  $disability_percentagee1 = $row["file_upload_date"];
	  $file_accounte1 = $row["court_date"];
	  $accounts_receivede1 = $row["account"];
	  $File_expiration_datee1 = $row["file_end_date"];
	  $customer_ide1 = $row["customer_id"];
  }
} else {
  
}


		     $file_sourcee2 = "";
	  $date_of_injurye2 = "";
	  $disability_percentagee2 = "";
	  $file_accounte2 = "";
	  $accounts_receivede2 = "";
	  $File_expiration_datee2 = "";
	  $customer_ide2 = "";
					 
					  
					  $sql = "SELECT * FROM savings where id ='".$edit5."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	   $ide1 = $row["id"];
	
	  
	   $file_sourcee2 = $row["Duration"];
	  $date_of_injurye2 = $row["approval"];
	  $disability_percentagee2 = $row["fee_per"];
	  $file_accounte2 = $row["tranfer_mony"];
	  $accounts_receivede2 = $row["fees"];
	 
	  $customer_ide2 = $row["customer_id"];
  }
} else {
  
}



     $file_sourcee3 = "";
	  $date_of_injurye3 = "";
	  $disability_percentagee3 = "";
	  $file_accounte3 = "";
	  $accounts_receivede3 = "";
	  $File_expiration_datee3 = "";
	  $customer_ide3 = "";
					 
					  
					  $sql = "SELECT * FROM refunded_tax where id ='".$edit6."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	   $ide3 = $row["id"];
	
	  
	   $file_sourcee3 = $row["date_of_upload_file"];
	  $date_of_injurye3 = $row["status_of_file"];
	  $disability_percentagee3 = $row["fee_pre"];
	  $file_accounte3 = $row["transfer_mony"];
	  $accounts_receivede3 = $row["fees"];
	 
	  $customer_ide3 = $row["customer_id"];
  }
} else {
  
}






     $file_sourcee44 = "";
	  $date_of_injurye44 = "";
	  $disability_percentagee44 = "";
	  $file_accounte44 = "";
	  $accounts_receivede44 = "";
	  $File_expiration_datee44 = "";
	  $customer_ide44 = "";
					 
					  
					  $sql = "SELECT * FROM office_accounts where id ='".$edit7."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	   $ide14 = $row["id"];
	
	  
	   $file_sourcee44 = $row["Revenues"];
	  $date_of_injurye44 = $row["expenses"];
	  $disability_percentagee44 = $row["resources"];
	  
	  $accounts_receivede44 = $row["total"];
	 $date_oo = $row["date"];
	  
  }
} else {
  
}




     $file_sourcee5 = "";
	  $date_of_injurye5 = "";
	  $disability_percentagee5 = "";
	  $file_accounte5 = "";
	  $accounts_receivede5 = "";
	  $File_expiration_datee5 = "";
	  $customer_ide5 = "";
					 
					  
					  $sql = "SELECT * FROM traffic_accidents where id ='".$edit8."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	   $ide14 = $row["id"];
	
	  
	   $file_sourcee5 = $row["date_file_rec"];
	  $date_of_injurye5 = $row["date_of_injury"];
	  $disability_percentagee5 = $row["date"];
	  
	  
	 
	  
  }
} else {
  
}




if(isset($_POST['print']))
{
	
	
	header("Location: print.php");
}



if(isset($_POST['print1']))
{
	
	
	header("Location: print.php");
}




if(isset($_POST['print2']))
{
	
	
	header("Location: print2.php");
}




if(isset($_POST['print3']))
{
	
	
	header("Location: print3.php");
}




if(isset($_POST['print4']))
{
	
	
	header("Location: print4.php");
}





if(isset($_POST['print5']))
{
	
	
	header("Location: print5.php");
}




if(isset($_POST['print6']))
{
	
	
	header("Location: print6.php");
}

$fephone = "";

if(isset($_POST['phones'])){
	
	$fephone = $_POST['phones'];
	
}




if(isset($_POST['savephone'])){
	
	$sql = "INSERT INTO phones (user_id, customer_id, phone)
VALUES ('".$user."','".$phone_num."','".$fephone."')";

if ($conn->query($sql) === TRUE) {
	header("Location: controle.php");
  
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

	
}




		  
		  ?>
		  
		  
		
		






<!doctype html>
<html lang="en">
 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
	       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>


    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="shortcut icon" href="images/logo/logo.jpg" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/libs/css/style.css">
    <link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" href="assets/vendor/charts/chartist-bundle/chartist.css">
    <link rel="stylesheet" href="assets/vendor/charts/morris-bundle/morris.css">
    <link rel="stylesheet" href="assets/vendor/fonts/material-design-iconic-font/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendor/charts/c3charts/c3.css">
    <link rel="stylesheet" href="assets/vendor/fonts/flag-icon-css/flag-icon.min.css">
	 <meta name="description" content="Simple Modern-looking Event Calendar Plugin">
    <meta name="keywords" content="jQuery, Plugin, Event, Calendar, EvoCalendar">
    <meta name="author" content="Edlyn Villegas">
	    <link rel="stylesheet" type="text/css" href="./evo-calendar/css/evo-calendar.min.css">
    <link rel="stylesheet" type="text/css" href="./evo-calendar/css/evo-calendar.orange-coral.min.css">
    <link rel="stylesheet" type="text/css" href="./evo-calendar/css/evo-calendar.midnight-blue.min.css">
    <link rel="stylesheet" type="text/css" href="./evo-calendar/css/evo-calendar.royal-navy.min.css">

    <link rel="stylesheet" type="text/css" href="./demo/demo.css">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Mono&display=swap" rel="stylesheet">

	

	
	


	
    <title>lawers-user</title>
	
	
	
	
	<style>
	
	::-webkit-scrollbar {
  width: 10px;
}

::-webkit-scrollbar-track {
  background-color: #f1f1f1;
}

::-webkit-scrollbar-thumb {
  background-color: #888;
  border-radius: 5px;
}

::-webkit-scrollbar-thumb:hover {
  background-color: #555;
}
	
	
	</style>
	
	
</head>

<body>
    <!-- ============================================================== -->
    <!-- main wrapper -->
    <!-- ============================================================== -->
    <div class="dashboard-main-wrapper">
        <!-- ============================================================== -->
        <!-- navbar -->
        <!-- ============================================================== -->
        <div class="dashboard-header">
            <nav class="navbar navbar-expand-lg bg-white fixed-top">
                <a class="navbar-brand" href="index.php"><?php echo $com_name ;?></a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse " id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-right-top">
                        <li class="nav-item">
                         
                        </li>
                     
                        <li class="nav-item dropdown nav-user">
                            <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?php echo 'images/users/'.$photo;?>" alt="" class="user-avatar-md rounded-circle"></a>
                            <div class="dropdown-menu dropdown-menu-right nav-user-dropdown" aria-labelledby="navbarDropdownMenuLink2">
                                <div class="nav-user-info">
                                    <h5 class="mb-0 text-white nav-user-name"><?php echo $firstname." ".$lastname?> </h5>
                                    <span class="status"></span><span class="ml-2">Available</span>
                                </div>
                                <a class="dropdown-item" href="admin-profile.php"><i class="fas fa-user mr-2"></i>Account</a>
                          
                                <a class="dropdown-item" href="index.php"><i class="fas fa-power-off mr-2"></i>Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
        <!-- ============================================================== -->
        <!-- end navbar -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- left sidebar -->
        <!-- ============================================================== -->

        </div>
        <!-- ============================================================== -->
        <!-- end left sidebar -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- wrapper  -->
        <!-- ============================================================== -->
        <div class="dashboard-wrapper">
            <div class="dashboard-ecommerce">
                <div class="container-fluid dashboard-content ">
				
					
                    <!-- ============================================================== -->
                    <!-- pageheader  -->
                    <!-- ============================================================== -->
                  
                    <!-- ============================================================== -->
                    <!-- end pageheader  -->
                    <!-- ============================================================== -->
              
					
					
<div class="container-fluid" >
                     
										<div class="d-flex justify-content-end" style="margin-right: 100px;">
											<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@getbootstrap">إضافة زبون</button>
											</div>
	
	
	
	
									
									<div class="modal fade " id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" >
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">إضافة زبون</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
        
          <div class="mb-3" >
            <label for="recipient-name" class="col-form-label" >رقم الهوية </label>
            <input type="text" class="form-control id" id="recipient-name id" name="id" required>
          </div>
          <div class="mb-3">
            <label for="message-text" class="col-form-label">الإسم</label>
               <input type="text" class="form-control name" id="recipient-name name" name="name" required>
          </div>
			  <div class="mb-3">
            <label for="message-text" class="col-form-label">رقم التلفون</label>
               <input type="tel" class="form-control phone" id="recipient-name phone" name="phone" required>
          </div>
         <div class="mb-3">
            <label for="message-text" class="col-form-label">العنوان</label>
               <input type="text" class="form-control phone" id="recipient-name phone" name="address" required>
          </div>
      </div>
      <div class="modal-footer">
		  
		  
		
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" >إغلاق</button>
		  
		    <input type="submit" class="btn btn-primary" name="save" value="حفظ">
		  
		  </form>
			 
      </div>
    </div>
  </div>
</div>	
	<div class="d-flex justify-content-end" style="margin-top: -40px;">
											<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#list_of_customer" data-bs-whatever="@getbootstrap" >قائمة الزبائن</button>
											</div>

	
	
									<div class="modal fade " id="list_of_customer" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog ">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">قائمة الزبائن</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
        
       
       
      </div>
      <div class="modal-footer">
		  
		                    <div class="container-fluid " dir="rtl">
         <div class="row">
                    <!-- ============================================================== -->
                    <!-- top selling products  -->
                    <!-- ============================================================== -->
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						
                        <div class="card">
                           
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead class="bg-light" >
                                             <tr class='border-0'>
												 
												   <th class='border-0'>تعديل زبون</th>
                                               <th class='border-0'>مسح زبون</th>
                                                <th class='border-0'>إضافة أرقام هواتف</th>
												     <th class='border-0'>إضافة مستند</th>
												  <th class='border-0'>عرض مستند </th>
                                                <th class='border-0'>رقم الهوية</th>
                                               
                                                <th class='border-0'>الاسم</th>
                                                <th class='border-0'>رقم الجوال</th>
                                                 <th class='border-0'>العنوان</th>
												
                                            </tr>
											  </thead>
                                        <tbody>
											
											<?php 
											
											
											
											$sql = "SELECT * FROM customer where user_id ='".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
  //  echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	 $id =  $row["id"];
		$name=  $row["name"];
		 $phone = $row["phone"];
	  $address = $row["address"];
	  echo "
	      <tr class='border-2'>
		  
		  
	
		  
		  
		  
		  
		  
		  
		  
		  <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_customer' onClick='showHint2(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		  
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint1(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>









                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>
	  
	  
	  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>
	  
	  
	  
												
												
                                                <td class='border-2'>$id</td>
                                               
                                                <td class='border-2'>$name</td>
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone</button>
											</div>
												   </td>
												 <td class='border-2'>$address</td>
												
                                                   

												
                                            </tr>
	 ";
  }
} else {
  
}
											
											
											
											
											
											
											
													
											
											?>
                                      
											 
									
											
											<script>
function go_to_in_folder(str) {
  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
      
      }
    };
    xmlhttp.open("GET", "go_to_in_folder.php?q=" + str, true);
    xmlhttp.send();
  }
	window.location.href = "in.php";
}
</script>
											
											
											
											
											
											<script>
function go_to_out_folder(str) {
  if (str.length == 0) {

    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
      
      }
    };
    xmlhttp.open("GET", "go_to_out_folder.php?q=" + str, true);
    xmlhttp.send();
  }
	window.location.href = "out.php";
}
</script>
											
											
											
											
											
										
								<script>
function phone_num(str) {
  if (str.length == 0) {
   
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
      
      }
    };
    xmlhttp.open("GET", "phone_num.php?q=" + str, true);
    xmlhttp.send();
  }
}
</script>			

											

                                            
                                           
                                              
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
			 
			 
			 
			 <script>
function move_phone(str) {
  if (str.length == 0) {
   
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
 
      }
    };
    xmlhttp.open("GET", "move_phone.php?q=" + str, true);
    xmlhttp.send();
  }
}
</script>
  		
						
                      
		
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" >إغلاق</button>
		  
		      </div>
								  </div>
		  
		  </form>
			 
      </div>
    </div>
  </div>
</div>	
	
	
	
	
	
	
	
	<div class="modal fade " id="number" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog ">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">قائمة الأرقام</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
        
       
       
      </div>
      <div class="modal-footer">
		  
		                    <div class="container-fluid " dir="rtl">
         <div class="row">
                    <!-- ============================================================== -->
                    <!-- top selling products  -->
                    <!-- ============================================================== -->
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="card">
                           
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead class="bg-light" >
                                             <tr class='border-0'>
												   <th class='border-0'></th>
                                               
                                                <th class='border-0'></th>
                                                <th class='border-0'>رقم الهواتف</th>
                                               
												
                                            </tr>
											  </thead>
                                        <tbody>
											
											<?php 
											$sql = "SELECT * FROM phones where user_id ='".$user."'and customer_id='".$move_phone."'";
											
											
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
  //  echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";

	
		 $phone = $row["phone"];
	
	  echo "
	      <tr class='border-2'>
		  
		  
		  
		  
		
												
												
                                               
                                               
                                                <td class='border-2'>$phone</td>
                                           
												
                                                   
												
                                            </tr>
	 ";
  }
} else {
  
}
											
											
											
											?>
                                      
											 
									
										
											

											

                                            
                                           
                                              
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
  		
						
                      
		
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" >إغلاق</button>
		  
		      </div>
								  </div>
		  
		  </form>
			 
      </div>
    </div>
  </div>
</div>	
	
	
	
	
	
	
	
	
	
	
	
			
	
	
	
	
	
	<div class="modal fade " id="number" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog ">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">قائمة الأرقام</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
        
       
       
      </div>
      <div class="modal-footer">
		  
		                    <div class="container-fluid " >
         <div class="row">
                    <!-- ============================================================== -->
                    <!-- top selling products  -->
                    <!-- ============================================================== -->
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="card">
                           
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead class="bg-light" >
                                          
                                                <th class='border-0' >رقم الهواتف</th>
                                               
												
                                            </tr>
											  </thead>
                                        <tbody>
											
											<?php 
											$sql = "SELECT * FROM phones where user_id ='".$user."'and customer_id='".$move_phone."'";
											
											
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
  //  echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";

	
		 $phone = $row["phone"];
	
	  echo "
	      <tr class='border-2'>
		  
		  
		  
		  
		
												
												
                                               
                                               
                                                <td class='border-2' >$phone</td>
                                           
												
                                                   
												
                                            </tr>
	 ";
  }
} else {
  
}
											
											
											
											?>
                                      
											 
									
										
											

											

                                            
                                           
                                              
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
  		
						
                      
		
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" >إغلاق</button>
		  
		      </div>
								  </div>
		  
		  </form>
			 
      </div>
    </div>
  </div>
</div>	
	
	
	
		<div class="modal fade" id="add_phones" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog" >
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">إضافة الهواتف</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
		   

	
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>رقم الجوال</label>
               <input type='number' class='form-control phone' id='recipient-name phone' name='phones' value="<?php ?>" required>
          </div>
		  
		  
		
		   
       
      </div>
      <div class='modal-footer'>
		  
		  
		
        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal' onClick='goout()'>إغلاق</button>
		  
		    <input type='submit' class='btn btn-primary' name='savephone' value='إضافة'>
	  
         
		  
		  </form>
		  
		
		  
		
      </div>
    </div>
  </div>
</div>
	
	
	
	
	
	
	
	
	
	
	
	
	
	
									<div class="modal fade modal2" id="edit_customer" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal2">
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">تعديل زبون</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">

         <div class='mb-3'>
            <label for='message-text' class='col-form-label'>الإسم</label>
               <input type='text' class='form-control name' id='recipient-name name' name='name2' value="<?php echo $name5?>" required>
          </div>
			  <div class='mb-3'>
            <label for='message-text' class='col-form-label'>رقم التلفون</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='phone2' value="<?php echo $phone5?>" required>
          </div>
		  	  <div class='mb-3'>
            <label for='message-text' class='col-form-label'>العنوان</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='address2' value="<?php echo $address5?>" required>
          </div>
       
      </div>
      <div class='modal-footer'>
		  
		  
		
        <button type='button' class='btn btn-secondary' data-bs-dismiss="modal"  >إغلاق</button>
		  
		    <input type='submit' class='btn btn-primary' name='edit' value='تعديل'>
	  
         
		  
		  </form>
		  
		
		  
		
      </div>
    </div>
  </div>
</div>	
	
	
	
		
	<script>
function showHint1(str) {
  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "delete_customer.php?q=" + str, true);
    xmlhttp.send();
  }
	window.location.href = "controle.php";
}
		
		
		function showHint2(str) {
			
			
			  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "edit_customer.php?q=" + str, true);
    xmlhttp.send();
  }

}
</script>

			
		
		
	



		

	
			

   
			
			 

		
		
		
	
		


		
			
		


  


			
		
  


					
					
                        <div class="row" >
							
							
                        <!-- ============================================================== -->
                        <!-- basic tabs  -->
                        <!-- ============================================================== -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="section-block" >
                              
                            </div>
                            <div class="tab-regular" >
                                <ul class="nav nav-tabs " id="myTab" role="tablist">
									
                                    <li class="nav-item">
                                        <a class="nav-link tab <?php if($tabs =="0"){echo 'active';}?>" id="home-tab" data-toggle="tab" href="#1" role="tab" aria-controls="home" aria-selected="true" tabindex="0" onClick="save0('0')">إصابات العمل</a>
                                    </li>
									
                                    <li class="nav-item tab">
                                        <a class="nav-link tab <?php if($tabs =="1"){echo 'active';}?>" id="profile-tab" data-toggle="tab" href="#2" role="tab" aria-controls="profile" aria-selected="false" tabindex="1" onClick="save1('1')">أتعاب العمال</a>
                                    </li>
								
                                    <li class="nav-item tab">
                                        <a class="nav-link <?php if($tabs =="2"){echo 'active';}?>" id="contact-tab" data-toggle="tab" href="#3" role="tab" aria-controls="contact" aria-selected="false" tabindex="2" onClick="save2('2')">اللجان الطبية</a>
                                    </li>
									
									
									  <li class="nav-item tab">
                                        <a class="nav-link <?php if($tabs =="4"){echo 'active';}?>" id="contact-tab" data-toggle="tab" href="#5" role="tab" aria-controls="contact" aria-selected="false" tabindex="4" onClick="save4('4')">ملفات خارجية</a>
                                    </li>
									  <li class="nav-item tab">
                                        <a class="nav-link <?php if($tabs =='5'){echo 'active';}?>" id="contact-tab" data-toggle="tab" href="#6" role="tab" aria-controls="contact" aria-selected="false" tabindex="5" onClick="save5('5')">حوادث السير</a>
                                    </li>
                                </ul>
								
								<script>
									
									function save0(str) {
  if (str.length == 0) {
   
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        
      }
    };
    xmlhttp.open("GET", "save0.php?q=" + str, true);
    xmlhttp.send();
  }
}
									
									
									
									
									
									
									function save1(str) {
  if (str.length == 0) {

    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
 
      }
    };
    xmlhttp.open("GET", "save1.php?q=" + str, true);
    xmlhttp.send();
  }
}
									
									
									
									
									
									
									function save2(str) {
  if (str.length == 0) {
    
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {

      }
    };
    xmlhttp.open("GET", "save2.php?q=" + str, true);
    xmlhttp.send();
  }
}
									
									
									
									
									
									
									
									
									function save3(str) {
  if (str.length == 0) {
   
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
      
      }
    };
    xmlhttp.open("GET", "save3.php?q=" + str, true);
    xmlhttp.send();
  }
}
									
									
									
									
									
									
									function save4(str) {
  if (str.length == 0) {

    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {

      }
    };
    xmlhttp.open("GET", "save4.php?q=" + str, true);
    xmlhttp.send();
  }
}
									
									
									
									
									
									
									function save5(str) {
  if (str.length == 0) {
   
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
    
      }
    };
    xmlhttp.open("GET", "save5.php?q=" + str, true);
    xmlhttp.send();
  }
}
									
									
									
									
								</script>
								
								
								
								
								
								
								
								
                                <div class="tab-content" id="myTabContent" >
                                    <div class="tab-pane  <?php if($tabs =="0"){echo 'active';}?>" id="1" role="tabpanel" aria-labelledby="home-tab" >
										
                                        <div class="container-fluid" >
         <div class="row">
                    <!-- ============================================================== -->
                    <!-- top selling products  -->
                    <!-- ============================================================== -->
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
							<form action="controle.php" method="post">
				<input type="submit" value="طباعة" name="print">
								
								

								
						
								
							</form>
						
						
						
						<form action="controle.php" method="post">
							
								<div class="d-flex justify-content-end">
								
									<input type="text" placeholder="بحث"  name="search1" style='text-align: end;' >
									<input type="submit" name="btnsearch1" value="بحث">
								</div>
					
							
						</form>
                        <div class="card">
                            <h5 class="card-header " style="text-align: end;">إصابة العمل</h5>
						
															<script>
					
																
																
	/*														
$(document).ready(function(){
  $("#getdata").load("getdata.php");
 
setInterval(function() {
	$("#getdata").load("getdata.php");
	
	
},1000);
 
});
*/
</script>
							<script>
							
/*																
function getval(str) {
  if (str.length == 0) {
    document.getElementById("tee").innerHTML = "";
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        document.getElementById("tee").innerHTML = this.responseText;
      }
    };
    xmlhttp.open("GET", "getdata.php?q=" + str, true);
    xmlhttp.send();
  }
}
*/

</script>
							
						
							
							
				
							
						
                            <div class="card-body p-0">
                                <div class="table-responsive" >
                                    <table class="table" dir="rtl" style="overflow-y: scroll;" onload='table()'>
                                        <thead class="bg-light" >
                                            <tr class="border-0">
											
												<th class='border-0'></th>
                                                <th class='border-0'></th>
												<th class='border-0'></th>
                                                <th class='border-0'></th>
													<th class='border-0'></th>
                                                <th class='border-0'></th>
												<th class='border-0'>رقم الهوية</th>
                                                <th class='border-0'>الإسم</th>
													<th class='border-0'>رقم الجوال</th>
                                                <th class='border-0'>العنوان</th>
										   <th class="border-0">مصدر الملف</th>
                                                <th class="border-0">تاريخ الاصابة</th>
                                                <th class="border-0">نسبة العجز</th>
                                                <th class="border-0">حساب الملف</th>
												<th class="border-0">رسوم المحكمة</th>
												<th class="border-0">تاريخ انتهاء الملف</th>
											<th class="border-0">التاريخ</th>
                                              
                                             
												
                                            </tr>
                                        </thead>
                                        <tbody >
											
																		<div class="d-flex justify-content-end">
											<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_work" data-bs-whatever="@getbootstrap">+</button>
											</div>
									
					<div class="modal fade" id="add_work" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog" >
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">إضافة إصابات العمل</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>رقم الهوية</label>
               <input type='number' class='form-control phone' id='recipient-name phone' name='selected1' value="<?php ?>" required>
		
          </div>
		    <div class='mb-3'>
            <label for='message-text' class='col-form-label'>الاسم</label>
               <input type='text' class='form-control phone' id='recipient-name phone' name='na1' value="<?php ?>" required>
		
          </div>
		  
		     <div class='mb-3'>
            <label for='message-text' class='col-form-label'>رقم الجوال</label>
               <input type='number' class='form-control phone' id='recipient-name phone' name='ph1' value="<?php ?>" required>
		
          </div>
		  
		     <div class='mb-3'>
            <label for='message-text' class='col-form-label'>العنوان</label>
               <input type='text' class='form-control phone' id='recipient-name phone' name='add1' value="<?php ?>" required>
		
          </div>
		 

	
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>مصدر الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_source7' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ الاصابة</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='date_of_injury7' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>نسبة العجز</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='disability_percentage7' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>حساب الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_account7' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>حسابات مستلمة</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='accounts_received7' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ انتهاء الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='File_expiration_date7' value="<?php ?>" required>
          </div>
		  
		
		   
       
      </div>
      <div class='modal-footer'>
		  
		  
		
        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal' onClick='goout()'>إغلاق</button>
		  
		    <input type='submit' class='btn btn-primary' name='save2' value='إضافة'>
	  
         
		  
		  </form>
		  
		
		  
		
      </div>
    </div>
  </div>
</div>	
	
											
											<?php 
											
											if(isset($_POST['search1']))
											{
												$search1 = $_POST['search1'];
												
											}
											
											if (isset($_POST['btnsearch1'])){
												
												if(empty($search1)){
													
													$sql = "SELECT customer.name,customer.id,customer.phone,customer.address,work_injuries.id,work_injuries.file_source,work_injuries.date_of_injury,work_injuries.disability_percentage,work_injuries.file_account,work_injuries.accounts_received,work_injuries.File_expiration_date,work_injuries.customer_id,work_injuries.date FROM customer join work_injuries on customer.id=work_injuries.customer_id where work_injuries.user_id = '".$user."'";
											
											
											
										
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	  	 $cus_phone = $row["phone"];
	   $cus_address = $row["address"];
	   $namee1 = $row["name"];
	   $file_sourcee1 = $row["file_source"];
	  $date_of_injurye1 = $row["date_of_injury"];
	  $disability_percentagee1 = $row["disability_percentage"];
	  $file_accounte1 = $row["file_account"];
	  $accounts_receivede1 = $row["accounts_received"];
	  $File_expiration_datee1 = $row["File_expiration_date"];
	  $customer_ide1 = $row["customer_id"];
	  $jo1 = $row["date"];
	  echo "
	  
	  
	  
	  
	    <tr class='border-0'>
	  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>
	  
	  
	  
												
												
                                              
	  
	  
	  
	 
	
	 
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_injuries' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>



	
                                              
                                             


                                                <th class='border-0'> $customer_ide1</th>
                                                <th class='border-0'>$namee1</th>
												
                                                <th class='border-0'>$file_sourcee1</th>
                                                <th class='border-0'>$date_of_injurye1</th>
                                                <th class='border-0'> $disability_percentagee1</th>
                                                <th class='border-0'>$file_accounte1</th>
												<th class='border-0'>$accounts_receivede1</th>
												<th class='border-0'>$File_expiration_datee1</th>
											<th class='border-0'>$jo1</th>
													<th class='border-0'></th>
											<th class='border-0'></th>
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}
					  
													
												}
												else
												{
													if(is_numeric($search1)){
														
														$sql = "SELECT customer.name,customer.id,customer.phone,customer.address,work_injuries.id,work_injuries.file_source,work_injuries.date_of_injury,work_injuries.disability_percentage,work_injuries.file_account,work_injuries.accounts_received,work_injuries.File_expiration_date,work_injuries.customer_id,work_injuries.date FROM customer join work_injuries on customer.id=work_injuries.customer_id where work_injuries.user_id = '".$user."' and work_injuries.customer_id = '".$search1."'";
											
											
											
										
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	   $namee2 = $row["name"];
	     $phone2 = $row["phone"];  
	  $address2 = $row["address"];
	  
	   $file_sourcee2 = $row["file_source"];
	  $date_of_injurye2 = $row["date_of_injury"];
	  $disability_percentagee2 = $row["disability_percentage"];
	  $file_accounte2 = $row["file_account"];
	  $accounts_receivede2 = $row["accounts_received"];
	  $File_expiration_datee2 = $row["File_expiration_date"];
	  $customer_ide2 = $row["customer_id"];
	  $jo1 = $row["date"];
	  echo "
	
	     <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_injuries' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word(this.value,1)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_ide2</th>
                                                <th class='border-0'>$namee2</th>
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone2</button>
											</div>
												   </td>
											
												
                                           <th class='border-0'>$address2</th>
	  
	  
	  
	  
	



                                             
                                               
												
                                                <th class='border-0'>$file_sourcee2</th>
                                                <th class='border-0'>$date_of_injurye2</th>
                                                <th class='border-0'> $disability_percentagee2</th>
                                                <th class='border-0'>$file_accounte2</th>
												<th class='border-0'>$accounts_receivede2</th>
												<th class='border-0'>$File_expiration_datee2</th>
											<th class='border-0'>$jo1</th>
												
                                            </tr>
	  
	  
	  ";
  }
} else {
  
}
					  
													
													
												}
													
													else
													{
														
														$sql = "SELECT customer.name,customer.phone,customer.address,work_injuries.id,work_injuries.file_source,work_injuries.date_of_injury,work_injuries.disability_percentage,work_injuries.file_account,work_injuries.accounts_received,work_injuries.File_expiration_date,work_injuries.customer_id,work_injuries.date FROM customer join work_injuries on customer.id=work_injuries.customer_id where work_injuries.user_id = '".$user."' and customer.name LIKE '".$search1."%'";
											
											
											
										
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	   $namee3 = $row["name"];
	   $phone3 = $row["phone"];
	   $address3 = $row["address"];
	   $file_sourcee3 = $row["file_source"];
	  $date_of_injurye3 = $row["date_of_injury"];
	  $disability_percentagee3 = $row["disability_percentage"];
	  $file_accounte3 = $row["file_account"];
	  $accounts_receivede3 = $row["accounts_received"];
	  $File_expiration_datee3 = $row["File_expiration_date"];
	  $customer_ide3 = $row["customer_id"];
	  $jo1 = $row["date"];
	  echo "
	
	     <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_injuries' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word(this.value,1)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_ide3</th>
                                                <th class='border-0'>$namee3</th>
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone3</button>
											</div>
												   </td>
											
												
                                           <th class='border-0'>$address3</th>
	  
	  
	  
	  
	



                                             
                                               
												
                                                <th class='border-0'>$file_sourcee3</th>
                                                <th class='border-0'>$date_of_injurye3</th>
                                                <th class='border-0'> $disability_percentagee3</th>
                                                <th class='border-0'>$file_accounte3</th>
												<th class='border-0'>$accounts_receivede3</th>
												<th class='border-0'>$File_expiration_datee3</th>
											<th class='border-0'>$jo1</th>
												
                                            </tr>
	  
	  
	  ";
  }
} else {
  
}
					  
													
													
												}
												
														
														
													}
												
														
													}
													
												
												
											
											else
											{
												
											$sql = "SELECT customer.name,customer.phone,customer.address,work_injuries.id,work_injuries.file_source,work_injuries.date_of_injury,work_injuries.disability_percentage,work_injuries.file_account,work_injuries.accounts_received,work_injuries.File_expiration_date,work_injuries.customer_id,work_injuries.date FROM customer join work_injuries on customer.id=work_injuries.customer_id where work_injuries.user_id = '".$user."'";
											
											
											
										
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	 $address4 = $row["address"];
	   $phone4 = $row["phone"];
	   $namee4 = $row["name"];
	   $file_sourcee4 = $row["file_source"];
	  $date_of_injurye4 = $row["date_of_injury"];
	  $disability_percentagee4 = $row["disability_percentage"];
	  $file_accounte4 = $row["file_account"];
	  $accounts_receivede4 = $row["accounts_received"];
	  $File_expiration_datee4 = $row["File_expiration_date"];
	  $customer_ide4 = $row["customer_id"];
	  $jo1 = $row["date"];
	  echo "
	
	   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_injuries' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word(this.value,1)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_ide4</th>
                                                <th class='border-0'>$namee4</th>
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone4</button>
											</div>
												   </td>
											
												
                                           <th class='border-0'>$address4</th>
	  
	  
	  
	  
	



                                             
                                               
												
                                                <th class='border-0'>$file_sourcee4</th>
                                                <th class='border-0'>$date_of_injurye4</th>
                                                <th class='border-0'> $disability_percentagee4</th>
                                                <th class='border-0'>$file_accounte4</th>
												<th class='border-0'>$accounts_receivede4</th>
												<th class='border-0'>$File_expiration_datee4</th>
											<th class='border-0'>$jo1</th>
												
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}
					  
												
											}
											
											
											
											
											?>
											
							
											
											
									<div class="modal fade" id="edit_injuries" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog" >
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">تعديل إصابات العمل</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">

       
		 
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>مصدر الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_source6' value="<?php echo $file_sourcee?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ الاصابة</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='date_of_injury6' value="<?php echo $date_of_injurye?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>نسبة العجز</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='disability_percentage6' value="<?php  echo $disability_percentagee?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>حساب الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_account6' value="<?php echo $file_accounte?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>حسابات مستلمة</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='accounts_received6' value="<?php echo $accounts_receivede?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ انتهاء الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='File_expiration_date6' value="<?php echo $File_expiration_datee?>" required>
          </div>
		     <div class='mb-3'>
            <label for='message-text' class='col-form-label'>التاريخ</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='jojo1' value="<?php echo $jo1?>" required>
          </div>
       
      </div>
      <div class='modal-footer'>
		  
		  
		
        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal' onClick='goout()'>إغلاق</button>
		  
		    <input type='submit' class='btn btn-primary' name='edit2' value='تعديل'>
	  
         
		  
		  </form>
		  
		
		  
		
      </div>
    </div>
  </div>
</div>	
											     
					
										
							<script>
								
								
	
								
								
		function go_to_in_word(q, v) {
  if (q.length == 0 || v.length == 0) {
 
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
      
      }
    };

    // Modify the URL to include both q and v as query parameters
    var url = "word.php?q=" + q + "&v=" + v;
    
    xmlhttp.open("GET", url, true);
    xmlhttp.send();
	  window.location.href = "info_box.php";
  }
}						
								
								
								
								
								
								
								
								
function showHint3(str) {
  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "delete_injuries.php?q=" + str, true);
    xmlhttp.send();
  }
	window.location.href = "controle.php";
}
		
		
		function showHint4(str) {
			
			
			  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "edit_injuries.php?q=" + str, true);
    xmlhttp.send();
  }

}
</script>					

											

                                            
                                           
                                              
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
  		
						
                        </div>
											
											
					
							
                                    </div>
                                </div>
									
									
									
									<?php 
									// اتعاب العمال
									
									?>
									
									
									
									  <div class="tab-pane  <?php if($tabs =="1"){echo 'active';}?>" id="2" role="tabpanel" aria-labelledby="profile-tab">
                                            <div class="container-fluid" >
         <div class="row">
                    <!-- ============================================================== -->
                    <!-- top selling products  -->
                    <!-- ============================================================== -->
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
							<form action="controle.php" method="post">
				<input type="submit" value="طباعة" name="print2">
								
							</form>
						
						
							<form action="controle.php" method="post">
							
								<div class="d-flex justify-content-end">
								
									<input type="text" placeholder="بحث"  name="search2" style='text-align: end;' >
									<input type="submit" name="btnsearch2" value="بحث">
								</div>
					
							
						</form>
                        <div class="card">
                            <h5 class="card-header " style="text-align: end;">أتعاب العمال</h5>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table" dir="rtl" style="overflow-y: scroll;">
                                        <thead class="bg-light" >
                                            <tr class="border-0">
												<th class='border-0'></th>
                                                <th class='border-0'></th>
												<th class='border-0'></th>
                                                <th class='border-0'></th>
												<th class='border-0'></th>
                                                <th class='border-0'></th>
                                                <th class="border-0">رقم الهوية</th>
                                            <th class="border-0">الإسم</th>
												<th class="border-0">رقم الجوال</th>
												<th class="border-0">العنوان</th>
                                                <th class="border-0">تاريخ انتهاء العمل</th>
                                                <th class="border-0">إسم العمل</th>
                                                <th class="border-0">تاريخ رفع الملف</th>
                                                <th class="border-0">تاريخ المحكمة</th>
												<th class="border-0">الحساب</th>
												<th class="border-0">تاريخ انتهاء الملف</th>
											<th class="border-0">التاريخ</th>
												
                                            </tr>
                                        </thead>
                                        <tbody>
																				<div class="d-flex justify-content-end">
											<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_work_fees" data-bs-whatever="@getbootstrap">+</button>
											</div>
									
					<div class="modal fade" id="add_work_fees" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog" >
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">إضافة اتعاب عمال</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
	 
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>رقم الهوية</label>
               <input type='number' class='form-control phone' id='recipient-name phone' name='selected2' value="<?php ?>" required>
		
          </div>
		  
		  
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>الاسم</label>
               <input type='text' class='form-control phone' id='recipient-name phone' name='na2' value="<?php ?>" required>
		
          </div>
		  
		     <div class='mb-3'>
            <label for='message-text' class='col-form-label'>رقم الجوال</label>
               <input type='number' class='form-control phone' id='recipient-name phone' name='ph2' value="<?php ?>" required>
		
          </div>
		  
		     <div class='mb-3'>
            <label for='message-text' class='col-form-label'>العنوان</label>
               <input type='text' class='form-control phone' id='recipient-name phone' name='add2' value="<?php ?>" required>
		
          </div>
		 

	
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ انتهاء العمل	</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_source9' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>إسم العمل</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='date_of_injury9' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ رفع الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='disability_percentage9' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ المحكمة</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_account9' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>الحساب</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='accounts_received9' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ انتهاء الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='File_expiration_date9' value="<?php ?>" required>
          </div>
		
		   
       
      </div>
      <div class='modal-footer'>
		  
		  
		
        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal' onClick='goout()'>إغلاق</button>
		  
		    <input type='submit' class='btn btn-primary' name='save3' value='إضافة'>
	  
         
		  
		  </form>
		  
		
		  
		
      </div>
    </div>
  </div>
</div>	
											<?php 
											
											
											
											
												if(isset($_POST['search2']))
											{
												$search2 = $_POST['search2'];
												
											}
											
											if (isset($_POST['btnsearch2'])){
												
												if(empty($search2)){
													
						
											$sql = "SELECT customer.name,customer.id,customer.phone,customer.address,workers_fees.id,workers_fees.worker_name,workers_fees.work_end_date,workers_fees.file_upload_date,workers_fees.court_date,workers_fees.account,workers_fees.file_end_date,workers_fees.customer_id,workers_fees.date FROM customer join workers_fees on customer.id=workers_fees.customer_id where workers_fees.user_id = '".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	   $namee5 = $row["name"];
	   $phone5 = $row["phone"];
	   $address5 = $row["address"];
	   $worker_namee5 = $row["worker_name"];
	  $work_end_datee5 = $row["work_end_date"];
	  $file_upload_datee5 = $row["file_upload_date"];
	  $court_datee5 = $row["court_date"];
	  $accounte5 = $row["account"];
	  $file_end_datee5 = $row["file_end_date"];
	  $customer_ide5 = $row["customer_id"];
	    $jo2= $row["date"];
	  echo "
	
	   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_work_fees' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word2(this.value,2)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_ide5</th>
                                                <th class='border-0'>$namee5</th>
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone5</button>
											</div>
												   </td>
											
												
                                           <th class='border-0'>$address5</th>
	  
	  
	  
	  
	

                                             
                                                <th class='border-0'>$namee5</th>
												
                                                <th class='border-0'>$worker_namee5</th>
                                                <th class='border-0'>$work_end_datee5</th>
                                                <th class='border-0'> $file_upload_datee5</th>
                                                <th class='border-0'>$court_datee5</th>
												<th class='border-0'>$accounte5</th>
												<th class='border-0'>$file_end_datee5</th>
											<th class='border-0'>$jo2</th>
												
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}
					  
																  
													
												}
												else
												{
													if(is_numeric($search2)){
							
											$sql = "SELECT customer.name,customer.phone,costumer.address,workers_fees.id,workers_fees.worker_name,workers_fees.work_end_date,workers_fees.file_upload_date,workers_fees.court_date,workers_fees.account,workers_fees.file_end_date,workers_fees.customer_id,workers_fees.date FROM customer join workers_fees on customer.id=workers_fees.customer_id where workers_fees.user_id = '".$user."' and workers_fees.customer_id ='".$search2."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	   $namee6 = $row["name"];
	  $phone5 = $row["phone"];
	  $address5 = $row["address"];
	   $worker_namee6 = $row["worker_name"];
	  $work_end_datee6 = $row["work_end_date"];
	  $file_upload_datee6 = $row["file_upload_date"];
	  $court_datee6 = $row["court_date"];
	  $accounte6 = $row["account"];
	  $file_end_datee6 = $row["file_end_date"];
	  $customer_ide6 = $row["customer_id"];
	    $jo2= $row["date"];
	  echo "
	
	   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_work_fees' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word2(this.value,2)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_ide5</th>
                                                <th class='border-0'>$namee5</th>
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone5</button>
											</div>
												   </td>
											
												
                                           <th class='border-0'>$address5</th>
	  
	  
	  
	  
	

                                             
                                                <th class='border-0'>$namee5</th>
												
                                                <th class='border-0'>$worker_namee5</th>
                                                <th class='border-0'>$work_end_datee5</th>
                                                <th class='border-0'> $file_upload_datee5</th>
                                                <th class='border-0'>$court_datee5</th>
												<th class='border-0'>$accounte5</th>
												<th class='border-0'>$file_end_datee5</th>
											<th class='border-0'>$jo2</th>
												
                                            </tr>
											
	  
	  
	  
	  ";
  }
} else {
  
}
					  
																					
													
												}
													
													else
													{
														
																					$sql = "SELECT customer.name,customer.phone,customer.address,workers_fees.id,workers_fees.worker_name,workers_fees.work_end_date,workers_fees.file_upload_date,workers_fees.court_date,workers_fees.account,workers_fees.file_end_date,workers_fees.customer_id,workers_fees.date FROM customer join workers_fees on customer.id=workers_fees.customer_id where workers_fees.user_id = '".$user."' and customer.name LIKE'".$search2."%'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	   $namee7 = $row["name"];
	    $phone7 = $row["phone"];
	    $address7 = $row["address"];
	   $worker_namee7 = $row["worker_name"];
	  $work_end_datee7 = $row["work_end_date"];
	  $file_upload_datee7 = $row["file_upload_date"];
	  $court_datee7 = $row["court_date"];
	  $accounte7 = $row["account"];
	  $file_end_datee7 = $row["file_end_date"];
	  $customer_ide7 = $row["customer_id"];
	    $jo2= $row["date"];
	  echo "
	
	   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_work_fees' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word2(this.value,2)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_ide7</th>
                                                <th class='border-0'>$namee7</th>
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone7</button>
											</div>
												   </td>
											
												
                                           <th class='border-0'>$address7</th>
	  
	  
	  
	  
	

                                             
                                                <th class='border-0'>$namee7</th>
												
                                                <th class='border-0'>$worker_namee7</th>
                                                <th class='border-0'>$work_end_datee7</th>
                                                <th class='border-0'> $file_upload_datee7</th>
                                                <th class='border-0'>$court_datee7</th>
												<th class='border-0'>$accounte7</th>
												<th class='border-0'>$file_end_datee7</th>
											<th class='border-0'>$jo2</th>
												
                                            </tr>
											
	  
	  ";
  }
} else {
  
}
					  
																					
	
													
												}
												
														
														
													}
												
														
													}
													
												
												
											
											else
											{
												
													$sql = "SELECT customer.name,customer.phone,customer.address,workers_fees.id,workers_fees.worker_name,workers_fees.work_end_date,workers_fees.file_upload_date,workers_fees.court_date,workers_fees.account,workers_fees.file_end_date,workers_fees.customer_id,workers_fees.date FROM customer join workers_fees on customer.id=workers_fees.customer_id where workers_fees.user_id = '".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	   $namee8 = $row["name"];
	  $phone8 = $row["phone"];
	  $address8 = $row["address"];
	   $worker_namee8 = $row["worker_name"];
	  $work_end_datee8 = $row["work_end_date"];
	  $file_upload_datee8 = $row["file_upload_date"];
	  $court_datee8 = $row["court_date"];
	  $accounte8 = $row["account"];
	  $file_end_datee8 = $row["file_end_date"];
	  $customer_ide8 = $row["customer_id"];
	    $jo2= $row["date"];
	  echo "
		   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_work_fees' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word2(this.value,2)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_ide8</th> 
	 <th class='border-0'>$namee8</th>
                                               
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone8</button>
											</div>
												   </td>
											
												
                                           <th class='border-0'>$address8</th>
	  
	  
	  
	  
	

                                             
                                               
												
                                                <th class='border-0'>$worker_namee8</th>
                                                <th class='border-0'>$work_end_datee8</th>
                                                <th class='border-0'> $file_upload_datee8</th>
                                                <th class='border-0'>$court_datee8</th>
												<th class='border-0'>$accounte8</th>
												<th class='border-0'>$file_end_datee8</th>
											<th class='border-0'>$jo2</th>
												
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}
					  
																					
	
					  
												
											}
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
										
											
											
											?>
											
											
											
											
											
											
							
											
											
									<div class="modal fade" id="edit_work_fees" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog" >
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">تعديل أتعاب العمال</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">

          
		 
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ انتهاء العمل</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_source8' value="<?php echo  $file_sourcee1?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>إسم العمل</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='date_of_injury8' value="<?php echo $date_of_injurye1?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ رفع الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='disability_percentage8' value="<?php  echo $disability_percentagee1?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ المحكمة</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_account8' value="<?php echo  $file_accounte1?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>الحساب</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='accounts_received8' value="<?php echo $accounts_receivede1?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ انتهاء الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='File_expiration_date8' value="<?php echo $File_expiration_datee1?>" required>
          </div>
		    <div class='mb-3'>
            <label for='message-text' class='col-form-label'>التاريخ</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='jojo2' value="<?php echo $jo2?>" required>
          </div>
       
      </div>
      <div class='modal-footer'>
		  
		  
		
        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal' onClick='goout()'>إغلاق</button>
		  
		    <input type='submit' class='btn btn-primary' name='edit3' value='تعديل'>
	  
         
		  
		  </form>
		  
		
		  
		
      </div>
    </div>
  </div>
</div>	
											     
					
										
							<script>
								
								
														
								
		function go_to_in_word2(q, v) {
  if (q.length == 0 || v.length == 0) {
 
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
      
      }
    };

    // Modify the URL to include both q and v as query parameters
    var url = "word.php?q=" + q + "&v=" + v;
    
    xmlhttp.open("GET", url, true);
    xmlhttp.send();
	  window.location.href = "info_box.php";
  }
}						
				
								
								
								
								
								
function showHint5(str) {
  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "delete_work_fees.php?q=" + str, true);
    xmlhttp.send();
  }
	window.location.href = "controle.php";
}
		
		
		function showHint6(str) {
			
			
			  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "edit_work_fees.php?q=" + str, true);
    xmlhttp.send();
  }

}
</script>					

											

                                            
                                           
                                              
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
  		
						
                        </div>
											
											
					
	
					
                                    </div>
                            </div>
									<?php 
									// اللجان الطبية
									
									?>
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
										
									  <div class="tab-pane  <?php if($tabs =="2"){echo 'active';}?>" id="3" role="tabpanel" aria-labelledby="profile-tab">
                                            <div class="container-fluid" >
         <div class="row">
                    <!-- ============================================================== -->
                    <!-- top selling products  -->
                    <!-- ============================================================== -->
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<form action="controle.php" method="post">
				<input type="submit" value="طباعة" name="print3">
								
							</form>
						
						
							<form action="controle.php" method="post">
							
								<div class="d-flex justify-content-end">
								
									<input type="text" placeholder="بحث"  name="search3" style='text-align: end;' >
									<input type="submit" name="btnsearch3" value="بحث">
								</div>
					
							
						</form>
                        <div class="card">
                            <h5 class="card-header " style="text-align: end;">اللجان الطبية</h5>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table" dir="rtl" style="overflow-y: scroll;">
                                        <thead class="bg-light" >
                                            <tr class="border-0">
												
												<th class='border-0'></th>
												<th class='border-0'></th>
                                          <th class='border-0'></th>
												<th class='border-0'></th>
												<th class='border-0'></th>
													<th class='border-0'></th>
                                                <th class="border-0">رقم الهوية</th>
                                            <th class="border-0">الإسم</th>
												 <th class="border-0">رقم الجوال </th>
												 <th class="border-0">العنوان</th>
                                                <th class="border-0">تاريخ اللجنة</th>
                                                <th class="border-0">التقارير الطبية</th>
                                                <th class="border-0">النتيجة</th>
                                            
											
												
                                            </tr>
                                        </thead>
                                        <tbody>
												
										<div class="d-flex justify-content-end">
											<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_savings" data-bs-whatever="@getbootstrap">+</button>
											</div>
									
					<div class="modal fade" id="add_savings" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog" >
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">إضافة لجان طبية</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
		  		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>رقم الهوية</label>
               <input type='number' class='form-control phone' id='recipient-name phone' name='selected3' value="<?php ?>" required>
		
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>الاسم</label>
               <input type='text' class='form-control phone' id='recipient-name phone' name='na3' value="<?php ?>" required>
		
          </div>
		  
		     <div class='mb-3'>
            <label for='message-text' class='col-form-label'>رقم الجوال</label>
               <input type='number' class='form-control phone' id='recipient-name phone' name='ph3' value="<?php ?>" required>
		
          </div>
		  
		     <div class='mb-3'>
            <label for='message-text' class='col-form-label'>العنوان</label>
               <input type='text' class='form-control phone' id='recipient-name phone' name='add3' value="<?php ?>" required>
		
          </div>
		  
		 

	
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ اللجنة</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_source10' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تقارير طبية</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='date_of_injury10' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'> النتيجة</label>
               <input type='number' class='form-control phone' id='recipient-name phone' name='disability_percentage10' value="<?php echo 20;?>" required>
       
		  
		
		   
       
      </div>
      <div class='modal-footer'>
		  
		  
		
        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal' onClick='goout()'>إغلاق</button>
		  
		    <input type='submit' class='btn btn-primary' name='save4' value='إضافة'>
	  
         
		  
		  </form>
		  
		
		  
		
      </div>
    </div>
  </div>
</div>	
		
											
											<?php 
											
											
											
												if(isset($_POST['search3']))
											{
												$search3 = $_POST['search3'];
												
											}
											
											if (isset($_POST['btnsearch3'])){
												
												if(empty($search3)){
													
									
											
											$sql = "SELECT customer.name,customer.phone,customer.address,savings.id,savings.Duration,savings.approval,savings.fee_per,savings.tranfer_mony,savings.fees,savings.customer_id,savings.date FROM customer join savings on customer.id=savings.customer_id where savings.user_id = '".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	 $customer_ide9 = $row["customer_id"];
	   $namee9 = $row["name"];
	   $phone9 = $row["phone"];
	   $address9 = $row["address"];
	   $worker_namee9 = $row["Duration"];
	  $work_end_datee9 = $row["approval"];
	  $file_upload_datee9 = $row["fee_per"];
	  $court_datee9 = $row["tranfer_mony"];
	  $accounte9 = $row["fees"];
	  $jo3 = $row["date"];
	  echo "
	
	  <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_savings' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word3(this.value,3)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_ide9</th> 
	 <th class='border-0'>$namee9</th>
                                               
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone9</button>
											</div>
												   </td>
											
												
                                     
	  
	  
	  
	  
	

                                                
                                                <th class='border-0'>$namee9</th>
												
                                                <th class='border-0'>$worker_namee9</th>
                                                <th class='border-0'>$work_end_datee9</th>
                                                <th class='border-0'> $file_upload_datee9</th>
                                         
												
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}															  
													
												}
												else
												{
													if(is_numeric($search3)){
							
														
											
											$sql = "SELECT customer.name,customer.phone,customer.address,savings.id,savings.Duration,savings.approval,savings.fee_per,savings.tranfer_mony,savings.fees,savings.customer_id,savings.date FROM customer join savings on customer.id=savings.customer_id where savings.user_id = '".$user."' and savings.customer_id ='".$search3."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	   $namee10 = $row["name"];
	  	   $phone10 = $row["phone"];
	  	   $address10 = $row["address"];
	  $customer_ide10 = $row["customer_id"];
	   $worker_namee10 = $row["Duration"];
	  $work_end_datee10 = $row["approval"];
	  $file_upload_datee10 = $row["fee_per"];
	  $court_datee10 = $row["tranfer_mony"];
	  $accounte10 = $row["fees"];
	  $jo3 = $row["date"];
	  echo "
	
	    <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_savings' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word3(this.value,3)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_ide10</th> 
	 <th class='border-0'>$namee10</th>
                                               
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone10</button>
											</div>
												   </td>
											
												
                                           <th class='border-0'>$address10</th>
	  
	  
	  
	  
	

                                     
												
                                                <th class='border-0'>$worker_namee10</th>
                                                <th class='border-0'>$work_end_datee10</th>
                                                <th class='border-0'> $file_upload_datee10</th>
                                             
												
                                            </tr>
											
	  
	  ";
  }
} else {
  
}
																					
													
												}
													
													else
													{
														
																					$sql = "SELECT customer.name,customer.phone,customer.address,savings.id,savings.Duration,savings.approval,savings.fee_per,savings.tranfer_mony,savings.fees,savings.customer_id,savings.date FROM customer join savings on customer.id=savings.customer_id where savings.user_id = '".$user."' and customer.name LIKE'".$search3."%'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	 $customer_ide11 = $row["customer_id"];
	   $namee11 = $row["name"];
	   $phone11 = $row["phone"];
	   $address11 = $row["address"];
	   $worker_namee11 = $row["Duration"];
	  $work_end_datee11 = $row["approval"];
	  $file_upload_datee11 = $row["fee_per"];
	  $court_datee11 = $row["tranfer_mony"];
	  $accounte11 = $row["fees"];
	  $jo3 = $row["date"];
	  echo "
	
	    <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_savings' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word3(this.value,3)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_ide11</th> 
	 <th class='border-0'>$namee11</th>
                                               
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone11</button>
											</div>
												   </td>
											
												
                                           <th class='border-0'>$address11</th>
	  
	  
	  
	  
	

                                                
                                               
												
                                                <th class='border-0'>$worker_namee11</th>
                                                <th class='border-0'>$work_end_datee11</th>
                                                <th class='border-0'> $file_upload_datee11</th>
                                             
												
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}
												
																					
	
													
												}
												
														
														
													}
												
														
													}
													
												
												
											
											else
											{
												
													$sql = "SELECT customer.name,customer.phone,customer.address,savings.id,savings.Duration,savings.approval,savings.fee_per,savings.tranfer_mony,savings.fees,savings.customer_id,savings.date FROM customer join savings on customer.id=savings.customer_id where savings.user_id = '".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	 $customer_ide11 = $row["customer_id"];
	   $namee11 = $row["name"];
	  $phone11 = $row["phone"];
	  $address11 = $row["address"];
	   $worker_namee11 = $row["Duration"];
	  $work_end_datee11 = $row["approval"];
	  $file_upload_datee11 = $row["fee_per"];
	 
	   echo "
	
	  
	    <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_savings' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word3(this.value,3)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_ide11</th> 
	 <th class='border-0'>$namee11</th>
                                               
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone11</button>
											</div>
												   </td>
											
												
                                           <th class='border-0'>$address11</th>
	  
	  
	  
	  
	

                                                
                                      
												
                                                <th class='border-0'>$worker_namee11</th>
                                                <th class='border-0'>$work_end_datee11</th>
                                                <th class='border-0'> $file_upload_datee11</th>
                                           
												
                                            </tr>
											
	  			
	  
	  
	  ";
  }
} else {
  
}
																								
	
					  
												
											}
											
											
											
											
											
											
											
											
											
											
											
											
						
					  
											
											
											
											?>
											
							
											
											
									<div class="modal fade" id="edit_savings" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog" >
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">تعديل اللجان الطبية</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">

          
		 
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ اللجنة</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_source11' value="<?php echo  $file_sourcee2?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>التقارير الطبية</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='date_of_injury11' value="<?php echo $date_of_injurye2?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>النتيجة</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='disability_percentage11' value="<?php  echo $disability_percentagee2?>" required>
          </div>
	
      </div>
      <div class='modal-footer'>
		  
		  
		
        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal' onClick='goout()'>إغلاق</button>
		  
		    <input type='submit' class='btn btn-primary' name='edit4' value='تعديل'>
	  
         
		  
		  </form>
		  
		
		  
		
      </div>
    </div>
  </div>
</div>	
											     
					
										
							<script>
								
								
								
						function go_to_in_word3(q, v) {
  if (q.length == 0 || v.length == 0) {
 
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
      
      }
    };

    // Modify the URL to include both q and v as query parameters
    var url = "word.php?q=" + q + "&v=" + v;
    
    xmlhttp.open("GET", url, true);
    xmlhttp.send();
	  window.location.href = "info_box.php";
  }
}						
				
				
								
								
								
								
								
								
function showHint7(str) {
  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "delete_savings.php?q=" + str, true);
    xmlhttp.send();
  }
	window.location.href = "controle.php";
}
		
		
		function showHint8(str) {
			
			
			  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "edit_savings.php?q=" + str, true);
    xmlhttp.send();
  }

}
</script>					

											

                                            
                                           
                                              
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
  		
						
                        </div>
											
											
							
                                    </div>
                            </div>
									
									
									
									
									
									
									
									
									<?php 
									// الضريبة المستردة
									
									?>
									
									
									
									
									
									
									
									
									
									
									
								
									
										
									  <div class="tab-pane  <?php if($tabs =="3"){echo 'active';}?>" id="4" role="tabpanel" aria-labelledby="profile-tab">
                                            <div class="container-fluid" >
         <div class="row">
                 
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<form action="controle.php" method="post">
				<input type="submit" value="طباعة" name="print4">
								
							</form>
						
							<form action="controle.php" method="post">
							
								<div class="d-flex justify-content-end">
								
									<input type="text" placeholder="بحث"  name="search4" style='text-align: end;' >
									<input type="submit" name="btnsearch4" value="بحث">
								</div>
					
							
						</form>
                        <div class="card">
                            <h5 class="card-header " style="text-align: end;">الضريبة المستردة</h5>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table" dir="rtl" style="overflow-y: scroll;">
                                        <thead class="bg-light" >
                                            <tr class="border-0">
												<th class='border-0'></th>
                                                <th class='border-0'></th>
                                                <th class="border-0">رقم الهوية</th>
                                            <th class="border-0">الإسم</th>
                                                <th class="border-0">تاريخ رفع الملف</th>
                                                <th class="border-0">حالة الملف</th>
                                                <th class="border-0">نسبة الاتعاب</th>
                                                <th class="border-0">المبلغ الموحول</th>
												<th class="border-0">الاتعاب</th>
												
											<th class="border-0">التاريخ</th>
												
                                            </tr>
                                        </thead>
                                        <tbody>
																<div class="d-flex justify-content-end">
											<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_tax" data-bs-whatever="@getbootstrap">+</button>
											</div>
									
					<div class="modal fade" id="add_tax" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog" >
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">إضافة الضريبة المستردة</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>إختر رقم الهوية</label>
           <select class="form-select" aria-label="Default select example" name="selected" id='id' required>
			   
  <option selected></option>
			   <?php 
			
			   
			   	  $sql = "SELECT * FROM customer where user_id ='".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   //echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	 $id =  $row["id"];
	  
	  echo "
	  
	   <option value='$id'>$id</option>

	  
	  
	  ";
	
	  
	
  }
} else {
  
}
			   
		

			   
			   
			   
			   ?>
  
</select>
          </div>
		  
		 

	
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ رفع الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_source13' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>حالة الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='date_of_injury13' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>نسبة الاتعاب</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='disability_percentage13' value="<?php echo 20;?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>المبلغ الموحول</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_account13' value="<?php ?>" required>
          </div>
		  
		
		   
       
      </div>
      <div class='modal-footer'>
		  
		  
		
        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal' onClick='goout()'>إغلاق</button>
		  
		    <input type='submit' class='btn btn-primary' name='save5' value='إضافة'>
	  
         
		  
		  </form>
		  
		
		  
		
      </div>
    </div>
  </div>
</div>	
											
											<?php 
											
											
											
												if(isset($_POST['search4']))
											{
												$search4 = $_POST['search4'];
												
											}
											
											if (isset($_POST['btnsearch4'])){
												
												if(empty($search4)){
													
									
											$sql = "SELECT customer.name,refunded_tax.id,refunded_tax.date_of_upload_file,refunded_tax.status_of_file,refunded_tax.fee_pre,refunded_tax.transfer_mony,refunded_tax.fees,refunded_tax.customer_id,refunded_tax.date FROM customer join refunded_tax on customer.id=refunded_tax.customer_id where refunded_tax.user_id = '".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	 $customer_ide13 = $row["customer_id"];
	   $namee13 = $row["name"];
	   $worker_namee13 = $row["date_of_upload_file"];
	  $work_end_datee13 = $row["status_of_file"];
	  $file_upload_datee13 = $row["fee_pre"];
	  $court_datee13 = $row["transfer_mony"];
	  $accounte13 = $row["fees"];
	$jo4 = $row["date"];
	  echo "
	
	   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_tax' onClick='showHint10(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                               <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint9(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>

                                                <th class='border-0'>$customer_ide13</th>
                                                <th class='border-0'>$namee13</th>
												
                                                <th class='border-0'>$worker_namee13</th>
                                                <th class='border-0'>$work_end_datee13</th>
                                                <th class='border-0'> $file_upload_datee13</th>
                                                <th class='border-0'>$court_datee13</th>
											<th class='border-0'>$accounte13</th>
											<th class='border-0'>$jo4</th>
												
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}		  
													
												}
												else
												{
													if(is_numeric($search4)){
							
																
											
											$sql = "SELECT customer.name,refunded_tax.id,refunded_tax.date_of_upload_file,refunded_tax.status_of_file,refunded_tax.fee_pre,refunded_tax.transfer_mony,refunded_tax.fees,refunded_tax.customer_id,refunded_tax.date FROM customer join refunded_tax on customer.id=refunded_tax.customer_id where refunded_tax.user_id = '".$user."' and refunded_tax.customer_id = '".$search4."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	 $customer_ide13 = $row["customer_id"];
	   $namee13 = $row["name"];
	   $worker_namee13 = $row["date_of_upload_file"];
	  $work_end_datee13 = $row["status_of_file"];
	  $file_upload_datee13 = $row["fee_pre"];
	  $court_datee13 = $row["transfer_mony"];
	  $accounte13 = $row["fees"];
	$jo4 = $row["date"];
	  echo "
	
	   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_tax' onClick='showHint10(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                               <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint9(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>

                                                <th class='border-0'>$customer_ide13</th>
                                                <th class='border-0'>$namee13</th>
												
                                                <th class='border-0'>$worker_namee13</th>
                                                <th class='border-0'>$work_end_datee13</th>
                                                <th class='border-0'> $file_upload_datee13</th>
                                                <th class='border-0'>$court_datee13</th>
											<th class='border-0'>$accounte13</th>
											<th class='border-0'>$jo4</th>
												
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}					
													
												}
													
													else
													{
														
																					$sql = "SELECT customer.name,refunded_tax.id,refunded_tax.date_of_upload_file,refunded_tax.status_of_file,refunded_tax.fee_pre,refunded_tax.transfer_mony,refunded_tax.fees,refunded_tax.customer_id,refunded_tax.date FROM customer join refunded_tax on customer.id=refunded_tax.customer_id where refunded_tax.user_id = '".$user."' and customer.name='".$search4."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	 $customer_ide14 = $row["customer_id"];
	   $namee14 = $row["name"];
	   $worker_namee14 = $row["date_of_upload_file"];
	  $work_end_datee14 = $row["status_of_file"];
	  $file_upload_datee14 = $row["fee_pre"];
	  $court_datee14 = $row["transfer_mony"];
	  $accounte14 = $row["fees"];
	$jo4 = $row["date"];
	  echo "
	
	   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_tax' onClick='showHint10(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                               <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint9(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>

                                                <th class='border-0'>$customer_ide14</th>
                                                <th class='border-0'>$namee14</th>
												
                                                <th class='border-0'>$worker_namee14</th>
                                                <th class='border-0'>$work_end_datee14</th>
                                                <th class='border-0'> $file_upload_datee14</th>
                                                <th class='border-0'>$court_datee14</th>
											<th class='border-0'>$accounte14</th>
											<th class='border-0'>$jo4</th>
												
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}
																					
	
													
												}
												
														
														
													}
												
														
													}
													
												
												
											
											else
											{
												
									$sql = "SELECT customer.name,refunded_tax.id,refunded_tax.date_of_upload_file,refunded_tax.status_of_file,refunded_tax.fee_pre,refunded_tax.transfer_mony,refunded_tax.fees,refunded_tax.customer_id,refunded_tax.date FROM customer join refunded_tax on customer.id=refunded_tax.customer_id where refunded_tax.user_id = '".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	 $customer_ide15 = $row["customer_id"];
	   $namee15 = $row["name"];
	   $worker_namee15 = $row["date_of_upload_file"];
	  $work_end_datee15 = $row["status_of_file"];
	  $file_upload_datee15 = $row["fee_pre"];
	  $court_datee15 = $row["transfer_mony"];
	  $accounte15 = $row["fees"];
	$jo4 = $row["date"];
	  echo "
	
	   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_tax' onClick='showHint10(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                               <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint9(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>

                                                <th class='border-0'>$customer_ide15</th>
                                                <th class='border-0'>$namee15</th>
												
                                                <th class='border-0'>$worker_namee15</th>
                                                <th class='border-0'>$work_end_datee15</th>
                                                <th class='border-0'> $file_upload_datee15</th>
                                                <th class='border-0'>$court_datee15</th>
											<th class='border-0'>$accounte15</th>
											<th class='border-0'>$jo4</th>
												
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}																			
	
					  
												
											}
											
											
											
											
											
											
											
											
											
					  
											
											
											
											?>
											
							
											
											
									<div class="modal fade" id="edit_tax" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog" >
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">تعديل الضريبة المستردة</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">

          
		 
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ رفع الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_source12' value="<?php //echo  $file_sourcee3?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>حالة الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='date_of_injury12' value="<?php echo $date_of_injurye3?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>نسبة الاتعاب</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='disability_percentage12' value="<?php  echo $disability_percentagee3?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>المبلغ الموحول</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_account12' value="<?php echo  $file_accounte3?>" required>
          </div>
		 
		
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>التاريخ</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='jojo4' value="<?php echo $jo4?>" required>
          </div>
       
      </div>
      <div class='modal-footer'>
		  
		  
		
        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal' onClick='goout()'>إغلاق</button>
		  
		    <input type='submit' class='btn btn-primary' name='edit5' value='تعديل'>
	  
         
		  
		  </form>
		  
		
		  
		
      </div>
    </div>
  </div>
</div>	
											     
					
										
							<script>
function showHint9(str) {
  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "delete_tax.php?q=" + str, true);
    xmlhttp.send();
  }
	window.location.href = "controle.php";
}
		
		
		function showHint10(str) {
			
			
			  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "edit_tax.php?q=" + str, true);
    xmlhttp.send();
  }

}
</script>					

											

                                            
                                           
                                              
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
  		
						
                        </div>
											
											
					
					
					
                                    </div>
                            </div>
									
									
									
						
									
								
									
									
									
									
									
									<?php 
									// الملفات الخارجية
									
									?>
									
									
									
									
									
									
									
									
										
									  <div class="tab-pane  <?php if($tabs =="4"){echo 'active';}?>" id="5" role="tabpanel" aria-labelledby="profile-tab">
                                            <div class="container-fluid" >
         <div class="row">
                    <!-- ============================================================== -->
                    <!-- top selling products  -->
                    <!-- ============================================================== -->
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<form action="controle.php" method="post">
				<input type="submit" value="طباعة" name="print5">
								
							</form>
						
						
							<form action="controle.php" method="post">
							
								<div class="d-flex justify-content-end">
								
									<input type="text" placeholder="بحث"  name="search5" style='text-align: end;' >
									<input type="submit" name="btnsearch5" value="بحث">
								</div>
					
							
						</form>
                        <div class="card">
                            <h5 class="card-header " style="text-align: end;">ملفات خارجية</h5>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table" dir="rtl" style="overflow-y: scroll;">
                                        <thead class="bg-light" >
                                            <tr class="border-0">
												<th class='border-0'></th>
                                                <th class='border-0'></th>
                                                <th class="border-0">الإسم</th>
                                            <th class="border-0">رقم الجوال</th>
                                                <th class="border-0">الملف</th>
                                                <th class="border-0">حساب الملف</th>
                                              <th class="border-0">واصل/غير واصل</th>
											
												
                                            </tr>
                                        </thead>
                                        <tbody>
																		<div class="d-flex justify-content-end">
											<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_office" data-bs-whatever="@getbootstrap">+</button>
											</div>
									
					<div class="modal fade" id="add_office" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog" >
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">إضافة حساب المكتب</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
	

	
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>إيرادات</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_source15' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>مصروفات</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='date_of_injury15' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>المصدر</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='disability_percentage15' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>المجموع</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_account15' value="<?php ?>" required>
          </div>
		  
		
		 
       
      </div>
      <div class='modal-footer'>
		  
		  
		
        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal' onClick='goout()'>إغلاق</button>
		  
		    <input type='submit' class='btn btn-primary' name='save6' value='إضافة'>
	  
         
		  
		  </form>
		  
		
		  
		
      </div>
    </div>
  </div>
</div>	
											
											<?php 
											
											
												
												if(isset($_POST['search5']))
											{
												$search5 = $_POST['search5'];
												
											}
											
											if (isset($_POST['btnsearch5'])){
												
												if(empty($search5)){
													
									
											
											
											$sql = "SELECT * from office_accounts where user_id = '".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	  $id = $row["id"];
	
	   $Revenues = $row["Revenues"];
	   $expenses = $row["expenses"];
	  $resources = $row["resources"];
	  $total = $row["total"];
	$jo5 = $row["date"];
	  echo "
	
	   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_office' onClick='showHint12(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                               <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint11(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>

                                                <th class='border-0'>$Revenues</th>
                                                <th class='border-0'>$expenses</th>
												
                                               <th class='border-0'>$resources</th>
											 <th class='border-0'>$total</th>
												<th class='border-0'>$jo5</th>
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}
					  
													
												}
												else
												{
													if(is_numeric($search5)){
							
																
											
											
											$sql = "SELECT * from office_accounts where user_id = '".$user."' and date ='".$search5;
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	  $id = $row["id"];
	
	   $Revenues = $row["Revenues"];
	   $expenses = $row["expenses"];
	  $resources = $row["resources"];
	  $total = $row["total"];
	$jo5 = $row["date"];
	  echo "
	
	   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_office' onClick='showHint12(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                               <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint11(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>

                                                <th class='border-0'>$Revenues</th>
                                                <th class='border-0'>$expenses</th>
												
                                               <th class='border-0'>$resources</th>
											 <th class='border-0'>$total</th>
												<th class='border-0'>$jo5</th>
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}
					  
													
												}
													
													else
													{
														
																				
											
											$sql = "SELECT * from office_accounts where user_id = '".$user."' and Revenues Like '".$search5."%'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	  $id = $row["id"];
	
	   $Revenues = $row["Revenues"];
	   $expenses = $row["expenses"];
	  $resources = $row["resources"];
	  $total = $row["total"];
	$jo5 = $row["date"];
	  echo "
	
	   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_office' onClick='showHint12(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                               <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint11(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>

                                                <th class='border-0'>$Revenues</th>
                                                <th class='border-0'>$expenses</th>
												
                                               <th class='border-0'>$resources</th>
											 <th class='border-0'>$total</th>
												<th class='border-0'>$jo5</th>
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}
					  
													
												}
												
														
														
													}
												
														
													}
													
												
												
											
											else
											{
												
							
											
											$sql = "SELECT * from office_accounts where user_id = '".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	  $id = $row["id"];
	
	   $Revenues = $row["Revenues"];
	   $expenses = $row["expenses"];
	  $resources = $row["resources"];
	  $total = $row["total"];
	$jo5 = $row["date"];
	  echo "
	
	   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_office' onClick='showHint12(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                               <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint11(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>

                                                <th class='border-0'>$Revenues</th>
                                                <th class='border-0'>$expenses</th>
												
                                               <th class='border-0'>$resources</th>
											 <th class='border-0'>$total</th>
												<th class='border-0'>$jo5</th>
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}
					  				  
												
											}
											
											
											
											
											
											
											
											
											
											
											
											
											
											?>
											
							
											
											
									<div class="modal fade" id="edit_office" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog" >
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">تعديل حسابات المكتب</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">

          
		 
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>ايرادات</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_source14' value="<?php echo  $file_sourcee44?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>مصروفات</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='date_of_injury14' value="<?php echo $date_of_injurye44?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>المصدر</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='disability_percentage14' value="<?php  echo $disability_percentagee44?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>المجموع</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_account14' value="<?php echo  $accounts_receivede44?>" required>
          </div>
		  
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>التاريخ</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='jojo5' value="<?php echo  $date_oo?>" required>
          </div>
	
       
      </div>
      <div class='modal-footer'>
		  
		  
		
        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal' onClick='goout()'>إغلاق</button>
		  
		    <input type='submit' class='btn btn-primary' name='edit6' value='تعديل'>
	  
         
		  
		  </form>
		  
		
		  
		
      </div>
    </div>
  </div>
</div>	
											     
					
										
							<script>
function showHint11(str) {
  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "delete_office.php?q=" + str, true);
    xmlhttp.send();
  }
	window.location.href = "controle.php";
}
		
		
		function showHint12(str) {
			
			
			  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "edit_office.php?q=" + str, true);
    xmlhttp.send();
  }

}
</script>					

											

                                            
                                           
                                              
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
  		
						
                        </div>
											
						 				
					
			
					
                                    </div>
                            </div>
									
									
									
									
									
									<?php 
									// حوادث السير
									
									?>
									
									
									
									
									
									
									
									
									<!--
									
										
									  <div class="tab-pane  <?php //if($tabs =='5'){echo 'active';}?>" id="6" role="tabpanel" aria-labelledby="profile-tab">
                                            <div class="container-fluid" >
         <div class="row">
                    <!-- ============================================================== -->
                    <!-- top selling products  -->
                    <!-- ============================================================== -->
									<!--
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<form action="controle.php" method="post">
				<input type="submit" value="طباعة" name="print6">
								
							</form>
						
							<form action="controle.php" method="post">
							
								<div class="d-flex justify-content-end">
								
									<input type="text" placeholder="بحث"  name="search6" style='text-align: end;' >
									<input type="submit" name="btnsearch6" value="بحث">
								</div>
					
							
						</form>
						
                        <div class="card">
                            <h5 class="card-header " style="text-align: end;">حوادث سير</h5>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table" dir="rtl" style="overflow-y: scroll;">
                                        <thead class="bg-light" >
                                            <tr class="border-0">
												<th class='border-0'></th>
                                                <th class='border-0'></th>
                                                <th class="border-0">رقم الهوية</th>
                                            <th class="border-0">الإسم</th>
                                                <th class="border-0">تاريخ إستلام الملف</th>
                                                <th class="border-0">تاريخ الاصابة</th>
                                              
												
											<th class="border-0">التاريخ</th>
												
                                            </tr>
                                        </thead>
                                        <tbody>
											
											<?php 
											
										
											/*
												ااااااا
												if(isset($_POST['search6']))
											{
												$search6 = $_POST['search6'];
												
											}
											
											if (isset($_POST['btnsearch6'])){
												
												if(empty($search6)){
													
									
											
											$sql = "SELECT customer.name,traffic_accidents.id,traffic_accidents.date_file_rec,traffic_accidents.date_of_injury,traffic_accidents.date,traffic_accidents.customer_id FROM customer join traffic_accidents on customer.id=traffic_accidents.customer_id where traffic_accidents.user_id = '".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	   $name = $row["name"];
	   $worker_name = $row["date_file_rec"];
	  $work_end_date = $row["date_file_rec"];
	   $customer_id = $row["customer_id"];
	  $jo7 = $row["date"];
	
	  echo "
	
	   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_acc' onClick='showHint14(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                               <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint13(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>

                                               <th class='border-0'>$customer_id</th>
                                                <th class='border-0'>$name</th>
												
                                                <th class='border-0'>$worker_name</th>
                                                <th class='border-0'>$work_end_date</th>
                                             
                                             
											<th class='border-0'>$jo7</th>
												
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}
					  
											
					  
													
												}
												else
												{
													if(is_numeric($search6)){
							
																
											
											$sql = "SELECT customer.name,traffic_accidents.id,traffic_accidents.date_file_rec,traffic_accidents.date_of_injury,traffic_accidents.date,traffic_accidents.customer_id FROM customer join traffic_accidents on customer.id=traffic_accidents.customer_id where traffic_accidents.user_id = '".$user."' and traffic_accidents.customer_id='".$search6."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	   $name = $row["name"];
	   $worker_name = $row["date_file_rec"];
	  $work_end_date = $row["date_file_rec"];
	   $customer_id = $row["customer_id"];
	  $jo7 = $row["date"];
	
	  echo "
	
	   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_acc' onClick='showHint14(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                               <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint13(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>

                                               <th class='border-0'>$customer_id</th>
                                                <th class='border-0'>$name</th>
												
                                                <th class='border-0'>$worker_name</th>
                                                <th class='border-0'>$work_end_date</th>
                                             
                                             
											<th class='border-0'>$jo7</th>
												
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}
					  
												
												}
													
													else
													{
														
																				
											$sql = "SELECT customer.name,traffic_accidents.id,traffic_accidents.date_file_rec,traffic_accidents.date_of_injury,traffic_accidents.date,traffic_accidents.customer_id FROM customer join traffic_accidents on customer.id=traffic_accidents.customer_id where traffic_accidents.user_id = '".$user."' and customer.name='".$search6."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	   $name = $row["name"];
	   $worker_name = $row["date_file_rec"];
	  $work_end_date = $row["date_file_rec"];
	   $customer_id = $row["customer_id"];
	  $jo7 = $row["date"];
	
	  echo "
	
	   <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_acc' onClick='showHint14(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                               <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint13(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>

                                               <th class='border-0'>$customer_id</th>
                                                <th class='border-0'>$name</th>
												
                                                <th class='border-0'>$worker_name</th>
                                                <th class='border-0'>$work_end_date</th>
                                             
                                             
											<th class='border-0'>$jo7</th>
												
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}
					  
											
					  
													
												}
												
														
														
													}
												
														
													}
													
												
												
											
											else
											{
												
							
											
											$sql = "SELECT customer.name,customer.phone,costumer.address,traffic_accidents.id,traffic_accidents.date_file_rec,traffic_accidents.date_of_injury,traffic_accidents.date,traffic_accidents.customer_id FROM customer join traffic_accidents on customer.id=traffic_accidents.customer_id where traffic_accidents.user_id = '".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	   $name = $row["name"];
	  $phone = $row["phone"];
	  $address = $row["address"];
	   $worker_name = $row["date_file_rec"];
	  $work_end_date = $row["date_file_rec"];
	   $customer_id = $row["customer_id"];
	  $jo7 = $row["date"];
	
	  echo "
	
	    <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_injuries' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_id</th> 
	 <th class='border-0'>$namee</th>
                                               
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone</button>
											</div>
												   </td>
											
												
                                           <th class='border-0'>$address</th>
	  
	  
	  
	  
	

                                                
                                      
												
                                                <th class='border-0'>$worker_namee11</th>
                                                <th class='border-0'>$work_end_datee11</th>
                                                <th class='border-0'> $jo7</th>
                                           
												
                                            </tr>
											
	  			
	  
	  ";
  }
} else {
  
}
					  
											
					  				  
												
											}
											
											
											
											
											*/
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											
											?>
											
							-->
									
									
																  <div class="tab-pane  <?php if($tabs =="5"){echo 'active';}?>" id="6" role="tabpanel" aria-labelledby="profile-tab">
                                            <div class="container-fluid" >
         <div class="row">
                 
                       <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<form action="controle.php" method="post">
				<input type="submit" value="طباعة" name="print6">
								
							</form>
						
							<form action="controle.php" method="post">
							
								<div class="d-flex justify-content-end">
								
									<input type="text" placeholder="بحث"  name="search6" style='text-align: end;' >
									<input type="submit" name="btnsearch6" value="بحث">
								</div>
					
							
						</form>
                             <div class="card">
                            <h5 class="card-header " style="text-align: end;">حوادث سير</h5>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table" dir="rtl" style="overflow-y: scroll;">
                                        <thead class="bg-light" >
                                            <tr class="border-0">
												<th class='border-0'></th>
                                                <th class='border-0'></th>
													<th class='border-0'></th>
                                                <th class='border-0'></th>
												<th class='border-0'></th>
												<th class='border-0'></th>
                                                <th class="border-0">رقم الهوية</th>
												  <th class="border-0">الإسم</th>
												<th class="border-0">رقم الجوال</th>
                                            <th class="border-0">العنوان</th>
												
                                                <th class="border-0">تاريخ إستلام الملف</th>
                                                <th class="border-0">تاريخ الاصابة</th>
                                              
												
											<th class="border-0">التاريخ</th>
												
                                            </tr>
                                        </thead>
                                        <tbody>
											
										<div class="d-flex justify-content-end">
											<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_acc" data-bs-whatever="@getbootstrap">+</button>
											</div>
									
					<div class="modal fade" id="add_acc" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog" >
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">إضافة حوادث سير</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
		  		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>رقم الهوية</label>
               <input type='number' class='form-control phone' id='recipient-name phone' name='selected4' value="<?php ?>" required>
		
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>الاسم</label>
               <input type='text' class='form-control phone' id='recipient-name phone' name='na4' value="<?php ?>" required>
		
          </div>
		  
		     <div class='mb-3'>
            <label for='message-text' class='col-form-label'>رقم الجوال</label>
               <input type='number' class='form-control phone' id='recipient-name phone' name='ph4' value="<?php ?>" required>
		
          </div>
		  
		     <div class='mb-3'>
            <label for='message-text' class='col-form-label'>العنوان</label>
               <input type='text' class='form-control phone' id='recipient-name phone' name='add4' value="<?php ?>" required>
		
          </div>
		 

	
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ إستلام الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_source17' value="<?php ?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ الاصابة</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='date_of_injury17' value="<?php ?>" required>
          </div>
		   
		 
		
		   
       

      </div>
      <div class='modal-footer'>
		  
		  
		
        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal' onClick='goout()'>إغلاق</button>
		  
		    <input type='submit' class='btn btn-primary' name='save7' value='إضافة'>
	  
         
		  
		  </form>
		  
		
		  
		
      </div>
    </div>
  </div>
</div>	
					
                                    </div>
                            </div>
									
                                 
								
                                    </div>
                            </div>
                    
							
     
							  </div>
							
											
											<?php 
											
											
											
													if(isset($_POST['search6']))
											{
												$search6 = $_POST['search6'];
												
											}
											
											if (isset($_POST['btnsearch6'])){
												
												if(empty($search6)){
													
									
											$sql = "SELECT customer.name,customer.phone,costumer.address,traffic_accidents.id,traffic_accidents.date_file_rec,traffic_accidents.date_of_injury,traffic_accidents.date,traffic_accidents.customer_id FROM customer join traffic_accidents on customer.id=traffic_accidents.customer_id where traffic_accidents.user_id = '".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  $id = $row["id"];
	
	   $name = $row["name"];
	  $phone = $row["phone"];
	  $address = $row["address"];
	   $worker_name = $row["date_file_rec"];
	  $work_end_date = $row["date_file_rec"];
	   $customer_id = $row["customer_id"];
	  $jo7 = $row["date"];
	
	  echo "
	
	    <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_acc' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word4(this.value,4)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_id</th> 
	 <th class='border-0'>$namee</th>
                                               
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone</button>
											</div>
												   </td>
											
												
                                           <th class='border-0'>$address</th>
	  
	  
	  
	  
	

                                                
                                      
												
                                                <th class='border-0'>$worker_name</th>
                                                <th class='border-0'>$work_end_date</th>
                                                <th class='border-0'> $jo7</th>
                                           
												
                                            </tr>
											
	  
	  
	  ";
  }
} else {
  
}		  
													
												}
												else
												{
													if(is_numeric($search6)){
							
																
											
											$sql = "SELECT customer.name,traffic_accidents.id,traffic_accidents.date_file_rec,traffic_accidents.date_of_injury,traffic_accidents.date,traffic_accidents.customer_id FROM customer join traffic_accidents on customer.id=traffic_accidents.customer_id where traffic_accidents.user_id = '".$user."' and traffic_accidents.customer_id='".$search6."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	  $id = $row["id"];
	
	   $name = $row["name"];
	  $phone = $row["phone"];
	  $address = $row["address"];
	   $worker_name = $row["date_file_rec"];
	  $work_end_date = $row["date_file_rec"];
	   $customer_id = $row["customer_id"];
	  $jo7 = $row["date"];
	  echo "
	
	    <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_acc' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word4(this.value,4)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_id</th> 
	 <th class='border-0'>$namee</th>
                                               
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone</button>
											</div>
												   </td>
											
												
                                           <th class='border-0'>$address</th>
	  
	  
	  
	  
	

                                                
                                      
												
                                                <th class='border-0'>$worker_name</th>
                                                <th class='border-0'>$work_end_date</th>
                                                <th class='border-0'> $jo7</th>
                                           
												
                                            </tr>
										
	  
	  
	  ";
  }
} else {
  
}					
													
												}
													
													else
													{
															
											$sql = "SELECT customer.name,customer.phone,costumer.address,traffic_accidents.id,traffic_accidents.date_file_rec,traffic_accidents.date_of_injury,traffic_accidents.date,traffic_accidents.customer_id FROM customer join traffic_accidents on customer.id=traffic_accidents.customer_id where traffic_accidents.user_id = '".$user."' and customer.name LIKE '".$search6."%'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	   $name = $row["name"];
	  $phone = $row["phone"];
	  $address = $row["address"];
	   $worker_name = $row["date_file_rec"];
	  $work_end_date = $row["date_file_rec"];
	   $customer_id = $row["customer_id"];
	  $jo7 = $row["date"];
	
	  echo "
	
	    <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_acc' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word4(this.value,4)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_id</th> 
	 <th class='border-0'>$namee</th>
                                               
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone</button>
											</div>
												   </td>
											
												
                                           <th class='border-0'>$address</th>
	  
	  
	  
	  
	

                                                
                                      
												
                                                <th class='border-0'>$worker_name</th>
                                                <th class='border-0'>$work_end_date</th>
                                                <th class='border-0'> $jo7</th>
                                           
												
                                            </tr>
											
	  			
	  
	  
	  ";
  }
} else {
  
}
																					
	
													
												}
												
														
														
													}
												
														
													}
													
												
												
											
											else
											{
												
									$sql = "SELECT customer.name,customer.address,customer.phone,traffic_accidents.id,traffic_accidents.date_file_rec,traffic_accidents.date_of_injury,traffic_accidents.date,traffic_accidents.customer_id FROM customer join traffic_accidents on customer.id=traffic_accidents.customer_id where traffic_accidents.user_id = '".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  
	  
	  
	 $id = $row["id"];
	
	   $name = $row["name"];
	  $phone = $row["phone"];
	  $address = $row["address"];
	   $worker_name = $row["date_file_rec"];
	  $work_end_date = $row["date_file_rec"];
	   $customer_id = $row["customer_id"];
	  $jo7 = $row["date"];
	
	  echo "
	
	    <tr class='border-0'>
	   
	    <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#edit_acc' onClick='showHint4(this.value)' data-bs-whatever='@getbootstrap'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
  <path d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z'/>
  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z'/>
</svg></button></td>
		 
		
                                                <td class='border-2'><button type='button' class='btn btn-light' value='$id' onClick='showHint3(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3' viewBox='0 0 16 16'>
  <path d='M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5ZM11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0H11Zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5h9.916Zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5Z'/>
</svg></button></td>


	    






                           <td class='border-2'><button type='button' class='btn btn-light' data-bs-toggle='modal' value='$id'  data-bs-target='#add_phones' onClick='phone_num(this.value)' data-bs-whatever='@getbootstrap'>	  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-telephone' viewBox='0 0 16 16'>
  <path d='M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z'/>
</svg></button></td>


  
	  <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark' viewBox='0 0 16 16'>
  <path d='M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z'/>
</svg></button></td>
			
			
			<td class='border-2'><button type='button' class='btn btn-light'  value='$id'  onClick='go_to_out_folder(this.value)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-arrow-down' viewBox='0 0 16 16'>
  <path d='M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293V6.5z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>


 <td class='border-2'><button type='button' class='btn btn-light'  value='$id'   onClick='go_to_in_word4(this.value,4)'><svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-file-earmark-word' viewBox='0 0 16 16'>
  <path d='M5.485 6.879a.5.5 0 1 0-.97.242l1.5 6a.5.5 0 0 0 .967.01L8 9.402l1.018 3.73a.5.5 0 0 0 .967-.01l1.5-6a.5.5 0 0 0-.97-.242l-1.036 4.144-.997-3.655a.5.5 0 0 0-.964 0l-.997 3.655L5.485 6.88z'/>
  <path d='M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z'/>
</svg></button></td>



     <th class='border-0'>$customer_id</th> 
	 <th class='border-0'>$name</th>
                                               
                                                
												<td>
                                               <div class='d-flex justify-content-end' style=''>
											<button type='button' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#number' data-bs-whatever='@getbootstrap' value='$id' onClick='move_phone(this.value)'>$phone</button>
											</div>
												   </td>
											
												
                                           <th class='border-0'>$address</th>
	  
	  
	  
	  
	

                                                
                                      
												
                                                <th class='border-0'>$worker_name</th>
                                                <th class='border-0'>$work_end_date</th>
                                                <th class='border-0'> $jo7</th>
                                           
												
                                            </tr>
														
	  
	  
	  ";
  }
} else {
  
}																			
	
					  
												
											}
											
											
											
											
											
											
											
											
											
					  
											
											
											
											?>
											
							
											
											
									<div class="modal fade" id="edit_tax" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog" >
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">تعديل الضريبة المستردة</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">

          
		 
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ رفع الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_source12' value="<?php //echo  $file_sourcee3?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>حالة الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='date_of_injury12' value="<?php echo $date_of_injurye3?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>نسبة الاتعاب</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='disability_percentage12' value="<?php  echo $disability_percentagee3?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>المبلغ الموحول</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_account12' value="<?php echo  $file_accounte3?>" required>
          </div>
		 
		
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>التاريخ</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='jojo4' value="<?php echo $jo4?>" required>
          </div>
       
      </div>
      <div class='modal-footer'>
		  
		  
		
        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal' onClick='goout()'>إغلاق</button>
		  
		    <input type='submit' class='btn btn-primary' name='edit5' value='تعديل'>
	  
         
		  
		  </form>
		  
		
		  
		
      </div>
    </div>
  </div>
</div>	
											     
					
										
							<script>
								
								
								
								
						function go_to_in_word4(q, v) {
  if (q.length == 0 || v.length == 0) {
 
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
      
      }
    };

    // Modify the URL to include both q and v as query parameters
    var url = "word.php?q=" + q + "&v=" + v;
    
    xmlhttp.open("GET", url, true);
    xmlhttp.send();
	  window.location.href = "info_box.php";
  }
}						
				
							
								
								
								
								
function showHint9(str) {
  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "delete_tax.php?q=" + str, true);
    xmlhttp.send();
  }
	window.location.href = "controle.php";
}
		
		
		function showHint10(str) {
			
			
			  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "edit_tax.php?q=" + str, true);
    xmlhttp.send();
  }

}
</script>					

											

                                            
                                           
                                              
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
  		
						
                        </div>
											
											
						
							
										
										
									<div class="modal fade" id="edit_acc" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog" >
    <div class="modal-content" >
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">تعديل حوادث السير</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">

          
		 
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ إستلام الملف</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='file_source16' value="<?php echo  $file_sourcee5?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>تاريخ الاصابة</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='date_of_injury16' value="<?php echo $date_of_injurye5?>" required>
          </div>
		   <div class='mb-3'>
            <label for='message-text' class='col-form-label'>التاريخ</label>
               <input type='tel' class='form-control phone' id='recipient-name phone' name='jojo7' value="<?php  echo $jo7?>" required>
          </div>
		  
       
      </div>
      <div class='modal-footer'>
		  
		  
		
        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal' onClick='goout()'>إغلاق</button>
		  
		    <input type='submit' class='btn btn-primary' name='edit7' value='تعديل'>
	  
         
		  
		  </form>
		  
		
		  
		
      </div>
    </div>
  </div>
</div>	
											     
					
										
							<script>
function showHint13(str) {
  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "delete_acc.php?q=" + str, true);
    xmlhttp.send();
  }
	window.location.href = "controle.php";
}
		
		
		function showHint14(str) {
			
			
			  if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
   
      }
    };
    xmlhttp.open("GET", "edit_acc.php?q=" + str, true);
    xmlhttp.send();
  }

}
</script>					

											

                                            
                                           
                                              
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
  		
						
                        </div>
											
											
					
                            <!-- ============================================================== -->
              				                        <!-- product category  -->
                            <!-- ============================================================== -->
                            
                            <!-- ============================================================== -->
                            <!-- end product category  -->
                                   <!-- product sales  -->
                            <!-- ============================================================== -->
                            
                            <!-- ============================================================== -->
                            <!-- end product sales  -->
                            <!-- ============================================================== -->
                           
                                <!-- ============================================================== -->
                                <!-- end top perfomimg  -->
                                <!-- ============================================================== -->
                        

                      
                                <!-- ============================================================== -->
                                <!-- end social source  -->
                                <!-- ============================================================== -->
                           
                            <!-- ============================================================== -->
                            <!-- end sales traffice source  -->
                            <!-- ============================================================== -->
                            <!-- ============================================================== -->
                            <!-- sales traffic country source  -->
                            <!-- ============================================================== -->
                            
                            <!-- ============================================================== -->
                            <!-- end sales traffice country source  -->
                            <!-- ============================================================== -->
                        
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <div class="footer c mt-3" style="">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                             Copyright © <?php echo "20".date("y");?> Concept. All rights reserved. powerd by obax co
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                            <div class="text-md-right footer-links d-none d-sm-block">
                                <a href="javascript: void(0);">About</a>
                                <a href="javascript: void(0);">Support</a>
                                <a href="javascript: void(0);">Contact Us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- end footer -->
            <!-- ============================================================== -->
     
        <!-- ============================================================== -->
        <!-- end wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- end main wrapper  -->
    <!-- ============================================================== -->
    <!-- Optional JavaScript -->
    <!-- jquery 3.3.1 -->
    <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <!-- bootstap bundle js -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <!-- slimscroll js -->
    <script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script>
    <!-- main js -->
    <script src="assets/libs/js/main-js.js"></script>
    <!-- chart chartist js -->
    <script src="assets/vendor/charts/chartist-bundle/chartist.min.js"></script>
    <!-- sparkline js -->
    <script src="assets/vendor/charts/sparkline/jquery.sparkline.js"></script>
    <!-- morris js -->
    <script src="assets/vendor/charts/morris-bundle/raphael.min.js"></script>
    <script src="assets/vendor/charts/morris-bundle/morris.js"></script>
    <!-- chart c3 js -->
    <script src="assets/vendor/charts/c3charts/c3.min.js"></script>
    <script src="assets/vendor/charts/c3charts/d3-5.4.0.min.js"></script>
    <script src="assets/vendor/charts/c3charts/C3chartjs.js"></script>
    <script src="assets/libs/js/dashboard-ecommerce.js"></script>
					 <script src="https://cdn.jsdelivr.net/npm/jquery@3.4.1/dist/jquery.min.js"></script>
    <script src="./evo-calendar/js/evo-calendar.min.js"></script>
    <script src="./demo/demo.js"></script>
			 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>



<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js" integrity="sha384-mQ93GR66B00ZXjt0YO5KlohRA5SY2XofN4zfuZxLkoj1gXtW8ANNCe9d5Y3eG5eD" crossorigin="anonymous"></script>

			<script>
$(document).ready(function() {
  $('#id').change(function() {
    var str = $(this).val();
    // Do something with the selected value
    if (str.length == 0) {
  
    return;
  } else {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
      
      }
    };
    xmlhttp.open("GET", "id_select.php?q=" + str, true);
    xmlhttp.send();
  }
  });
});
				
				
				
	
					</script>
					
							
						
							
							
							
				
			
	<?php 
				
				
				$conn->close();
				
				?>
			
			
</body>
 
</html>