<?php 
session_start();
$customer_id = $_REQUEST["q"];
$section = $_REQUEST["v"];

 $_SESSION["customer_id"] = $customer_id;

$_SESSION["section"] = $section;


?>