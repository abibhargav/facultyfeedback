<?php 
session_start();
$role = $_GET["select"];

$servername = "localhost";
$username = "root";
$password = "";
$databasename = "faculty_feedback";
$conn = mysqli_connect($servername, $username, $password,$databasename);


$username = $_GET["student_name"];
$password = $_GET["password"];


if($role != "admin")
$sql = "SELECT  * from student_2 
where mobile='$password' ";
else
$sql = "SELECT admin_name, password from admin 
where admin_name = '$username' and  password='$password' ";

$result = $conn->query($sql);
$data = mysqli_fetch_all ($result, MYSQLI_ASSOC);



if(count($data)<1){
               header("Location: ./login.html");
               die();
}
else{

    if($role=="admin")
    {
        $user = $data[0];
        $_SESSION["logged_in_user"] = $user;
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
