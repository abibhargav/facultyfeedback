<?php
include "database.php";

if (!isset($_SESSION["logged_in_user"])) {
  header("Location: ./login.php");
  die();
}

$form = "";

$sql2 = "SELECT * from department";

$result2 = $conn->query($sql2);
$allDepartments = mysqli_fetch_all($result2, MYSQLI_ASSOC);

$departmentIds = [];

if (isset($_GET["id"]) && $_SERVER["REQUEST_METHOD"] == "GET") {
  $id = $_GET["id"];
  $sql = "SELECT * from forms where id = $id";

  $result = $conn->query($sql);
  $row = mysqli_fetch_all($result, MYSQLI_ASSOC);
  $row = $row[0];

  $form = $row["form_name"]??"";

  $selectedDepartments = $conn->query("select department_id from department_forms where form_id = $id");
  $selectedDepartments = mysqli_fetch_all($selectedDepartments, MYSQLI_ASSOC);
  $departmentIds = getFieldArray($selectedDepartments,"department_id");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $form = $_POST["form_name"];

  if(!isset($_GET["id"])){
    $sql = "INSERT INTO forms (form_name)
    VALUES ('$form')";
   $result = $conn->query($sql);
   $id = mysqli_insert_id($conn);
   if ($result === TRUE) {
      echo "<script>alert('record added to database successfully')</script>";
    } else {
      echo "Error: " . $sql . "<br>" . $conn->error;
    }
  }
  else{
    $id = $_GET["id"];
    $sql = "Update forms set form_name = '$form'
     where id = $id
     ";
  
    if ($conn->query($sql) === TRUE) {
      echo "<script>alert('forms added to database successfully')</script>";
    } else {
      echo "Error: " . $sql . "<br>" . $conn->error;
    }
  }

  $departments = $_POST["departments"];
  if(count($departments)>0){
    $conn->query("delete from department_forms where form_id = $id");
    foreach ($departments as $department) {
      $conn->query("INSERT INTO department_forms (form_id, department_id)
      VALUES ('$id', '$department')");
    }
  }

}

?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Add forms</title>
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
            <a class="navbar-brand" href="#">Institution Name</a>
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
            <label for="eventname">Add Forms</label>
            <input type="text" name="form_name" value="<?php echo $form ?>" class="form-control" id="eventname" placeholder="">
          </div>
          <div class="form-group">
          <label for="eventname">Departments</label>
          <select multiple name="departments[]" class="form-select" aria-label="Default select example">
          <?php foreach($allDepartments as $key=>$value): ?>
              
              <option <?php echo in_array($value["id"], $departmentIds)?"selected":"" ?>  value="<?php echo $value["id"]?>"><?php echo $value["subject_name"]?></option>
            <?php endforeach ?>
            </select>
          </div>
          </div>
          <div class="form-group mt-2 text-right">
            <button type="submit" class="btn btn-primary">Submit</button>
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