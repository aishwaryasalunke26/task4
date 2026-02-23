<?php
$conn = new mysqli("localhost","root","","task4");

if($conn->connect_error){
    die("Database connection failed");
}