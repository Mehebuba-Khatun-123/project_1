<?php 

// Connecting Database 
$servername = "localhost";
$username = "root";
$password = "";
$dbname= "student_information";

try{
    $pdo = new PDO ("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //  echo "connected!";
}
catch (\Throwable $th){
    echo "Connection failed!" .$th->getMessage();
}





