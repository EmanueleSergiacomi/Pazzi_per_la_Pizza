<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "pizzeria";

$conn = new mysqli($host,$user,$password,$dbname);

if($conn->connect_error){
    die("Errore connessione: " . $conn->connect_error);
}

?>