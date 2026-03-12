<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$databasename = "faculty_feedback";
$conn = mysqli_connect($servername, $username, $password,$databasename);

function getFieldArray($result, $key){
    $data = [];
    foreach ($result as $row) {
        $data[] = $row[$key];
    }
    return $data;
}