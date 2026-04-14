<?php

$server = "localhost";
$username = "root";
$database = "loginregister";
$password = "";


$connection = mysqli_connect($server, $username,  $password, $database,);


if(!$connection){
    die("connection not connected" . mysqli_connect_error());
}

// echo "success"


?>