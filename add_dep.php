<?php
include "database.php";

if (!isset($_SESSION["logged_in_user"])) {
  header("Location: ./login.php");
  die();
}

$subject = "";


if (isset($_GET["id"]) && $_SERVER["REQUEST_METHOD"] == "GET") {
  $id = $_GET["id"];
  $sql = "SELECT * from department where id = $id";

  $result = $conn->query($sql);
  $row = mysqli_fetch_all($result, MYSQLI_ASSOC);
  $row = $row[0];

  $subject = $row["department_name	"]??"";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $subject = $_POST["department_name	"];

  if(!isset($_GET["id"])){
    $sql = "INSERT INTO department (department_name	)
    VALUES ('$subject')";
  
    if ($conn->query($sql) === TRUE) {
      echo "<script>alert('record added to database successfully')</script>";
    } else {
      echo "Error: " . $sql . "<br>" . $conn->error;
    }
  }
  else{
    $id = $_GET["id"];
    $sql = "Update department set department_name	 = '$subject'
     where id = $id";
  
    if ($conn->query($sql) === TRUE) {
      echo "<script>alert('question added to database successfully')</script>";
    } else {
      echo "Error: " . $sql . "<br>" . $conn->error;
    }
  }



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
            <label for="eventname">subject_name ?</label>
            <input type="text" name="department_name	" value="<?php echo $subject ?>" class="form-control" id="eventname" placeholder="">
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