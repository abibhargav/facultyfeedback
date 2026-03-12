<?php 
session_start();


$servername = "localhost";
$username = "root";
$password = "";
$databasename = "faculty_feedback";
$conn = mysqli_connect($servername, $username, $password,$databasename);


$questions = $_GET["student_name"];
$password = $_GET["password"];


if($role != "admin")
$sql = "SELECT student_name, password from student 
where student_name = '$username' and  password='$password' ";
else
$sql = "SELECT admin_name, password from admin 
where admin_name = '$username' and  password='$password' ";

$result = $conn->query($sql);
$data = mysqli_fetch_all ($result, MYSQLI_ASSOC);
$_SESSION["logged_in_user"] = $data;
var_dump($data);



if(count($data)<1){
               header("Location: ./login.html");
               die();
}
else{

    if($role=="admin")
    {
        header("Location: manage_qa.php");
        die();
    }

    else{
    
                $user = $data[0];
               $_SESSION["logged_in_user"] = $user;
               header("Location: faculty_submit.php");
               die();
    }
}



?>
