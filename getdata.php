	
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




$edit = $_SESSION["edit"];

 $address5 = "";
        $name5 =  "";
	 $phone5 = "";
		  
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

$conn->close();
?>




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