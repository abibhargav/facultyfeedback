<?php
include "database.php";

if (!isset($_SESSION["logged_in_user"])) {
  header("Location: ./login.php");
  die();
}

$facultyname = "";
$facultyemail = "";

$sql2 = "SELECT * from department";

$result2 = $conn->query($sql2);
$allDepartments = mysqli_fetch_all($result2, MYSQLI_ASSOC);


$sql3 = "SELECT * from section";

$result2 = $conn->query($sql3);
$allSections = mysqli_fetch_all($result2, MYSQLI_ASSOC);


$departmentIds = [];
$sectionIds = [];

if (isset($_GET["id"]) && $_SERVER["REQUEST_METHOD"] == "GET") {
  $id = $_GET["id"];
  $sql = "SELECT * from faculty where faculty_id  = $id";

  $result = $conn->query($sql);
  $row = mysqli_fetch_all($result, MYSQLI_ASSOC);
  $row = $row[0];

  $facultyname = $row["faculty_name"]??"";
  $facultyemail = $row["faculty_email"]??"";

  $selectedDepartments = $conn->query("select department_id from department_faculty where faculty_id = $id");
  $selectedDepartments = mysqli_fetch_all($selectedDepartments, MYSQLI_ASSOC);
  $departmentIds = getFieldArray($selectedDepartments,"department_id");
  

  $selectedSections = $conn->query("select section_id from section_faculty where faculty_id = $id");
  $selectedSections = mysqli_fetch_all($selectedSections, MYSQLI_ASSOC);
  $sectionIds = getFieldArray($selectedSections,"section_id");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $facultyname = $_POST["faculty_name"]??"";
    $facultyemail = $_POST["faculty_email"]??"";

  if(!isset($_GET["id"])){
    $sql = "INSERT INTO faculty (faculty_name, faculty_email)
    VALUES ('$facultyname', '$facultyemail')";
    $result = $conn->query($sql);
    $id = mysqli_insert_id($conn);
    if ($result === TRUE) {
      echo "<script>alert('faculty added to database successfully')</script>";
    } else {
      echo "Error: " . $sql . "<br>" . $conn->error;
    }
  }
  else{
    $id = $_GET["id"];
    $sql = "Update faculty set faculty_name = '$facultyname', faculty_email = '$facultyemail'
     where faculty_id = $id
     ";
  
    if ($conn->query($sql) === TRUE) {
      echo "<script>alert('faculty added to database successfully')</script>";
    } else {
      echo "Error: " . $sql . "<br>" . $conn->error;
    }
    
  }


  $departments = $_POST["departments"];
  if(count($departments)>0){
    $conn->query("delete from department_faculty where faculty_id = $id");
    foreach ($departments as $department) {
      $conn->query("INSERT INTO department_faculty (faculty_id, department_id)
      VALUES ('$id', '$department')");
    }   
  }

  $sections = $_POST["sections"];
  if(count($sections)>0){
    $conn->query("delete from section_faculty where faculty_id = $id");
    foreach ($sections as $section) {
      $conn->query("INSERT INTO section_faculty (faculty_id, section_id)
      VALUES ('$id', '$section')");
    }   
  }
  header("Location: Staff_Mgt.php");
}

?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bootstrap demo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
</head>

<body>
  <div class="container-fluid">
    <!-- header -->
    <div class="row">
      <div class="col-12">
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
          <div class="container-fluid">
            <a class="navbar-brand" href="#">Application</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
              aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">


            </div>
          </div>
        </nav>
      </div>
    </div>
    <!-- body -->
    <div class="row">
      <div class="col-2">
         <?php require("navigation.php"); ?>
      </div>
      <!-- content -->
      <div class="col-10">
        <form method="post">
          <div class="form-group">
            <label for="eventname">Faculty Name</label>
            <input type="text" name="faculty_name" value="<?php echo $facultyname ?>" class="form-control" id="eventname" placeholder="">
          </div>
          <div class="form-group">
            <label for="eventname">Faculty Email</label>
            <input type="text" name="faculty_email" value="<?php echo $facultyemail ?>" class="form-control" id="eventname" placeholder="">
          </div>
          <label for="eventname">Departments</label>
          <select multiple style="height:350px" name="departments[]" class="form-select" aria-label="Default select example">
            <?php foreach($allDepartments as $key=>$value): ?>
              <option <?php echo in_array($value["id"], $departmentIds)?"selected":"" ?>  value="<?php echo $value["id"]?>"><?php echo $value["subject_name"]?></option>
            <?php endforeach ?>
            </select>
            <label for="eventname">Sections</label>
            <select multiple style="height:150px" name="sections[]" class="form-select" aria-label="Default select example">
            <?php foreach($allSections as $key=>$value): ?>
              <option <?php echo in_array($value["id"], $sectionIds)?"selected":"" ?>  value="<?php echo $value["id"]?>"><?php echo $value["label"]?></option>
            <?php endforeach ?>
            </select>
            <div class="form-group mt-2 text-right">
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
          </div>
         
          </div>
          
        </form>
      </div>
    </div>
    <!-- footer -->
    <div class="row">
      <div class="col-12">

      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
    crossorigin="anonymous"></script>
</body>

</html>