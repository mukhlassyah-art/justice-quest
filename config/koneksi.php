<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "treasurehunt";

$conn = mysqli_connect($host,$user,$pass,$db);

if(!$conn){
    die("Database gagal terhubung");
}