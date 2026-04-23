<?php
$hostname="localhost";
$pass = "";
$user = "root";
$dbname ="library_manager";

$conn = new mysqli($hostname,$user,$pass,$dbname);
if($conn ->connect_error){
    die("connectiion failed :". $conn-> connect_error);
}else{
    echo"Databse connected sucessfully";
}
?>