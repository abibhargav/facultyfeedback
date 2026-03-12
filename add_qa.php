<?php
include "database.php";

if (!isset($_SESSION["logged_in_user"])) {
  header("Location: ./login.php");
  die();
}

$question = "";
$form = -1;


$sql2 = "SELECT * from forms";

$result2 = $conn->query($sql2);
$forms = mysqli_fetch_all($result2, MYSQLI_ASSOC);

if (isset($_GET["id"]) && $_SERVER["REQUEST_METHOD"] == "GET") {
  $id = $_GET["id"];
  $sql = "SELECT * from questions where question_id = $id";

  $result = $conn->query($sql);
  $row = mysqli_fetch_all($result, MYSQLI_ASSOC);
  $row = $row[0];

  $question = $row["question"]??"";
  $form = $row["form_id"];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $question = $_POST["question"];
  $formid = $_POST["form"];
  if(!isset($_GET["id"])){
    $sql = "INSERT INTO questions (question, form_id)
    VALUES ('$question','$formid')";
  
    if ($conn->query($sql) === TRUE) {
      echo "<script>alert('record added to database successfully')</script>";
    } else {
      echo "Error: " . $sql . "<br>" . $conn->error;
    }
  }
  else{
    $id = $_GET["id"];
    $sql = "Update questions set question = '$question', form_id = '$formid'
     where question_id = $id
     ";
  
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
    <style>
      select{
        /* margin-top: 20px; */
        width: 50%;
        height: 40px;
        border-width: 1px;
        border-color: lavender;
        border-radius: 8px;
        padding-left: 7px;
      }
      .form-group2{
        margin-top: 20px;
      }
    </style>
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
            <label for="eventname">Question ?</label>
            <input type="text" name="question" value="<?php echo $question ?>" class="form-control" id="eventname" placeholder="">
          </div>
          <div class="form-group2">
            <label for="eventname">Select Form</label><br>
            <select name="form">
            <?php foreach($forms as $key=>$value): ?>
              <option <?php echo $value["id"] == $form?"selected":"" ?>  value="<?php echo $value["id"]?>"><?php echo $value["form_name"]?></option>
            <?php endforeach ?>
            </select>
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