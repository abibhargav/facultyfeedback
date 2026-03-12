<?php
include "database.php";

$student = $_SESSION["logged_in_user"];

$class = $student["class"];
$studentid = $student["id"];

if(in_array($class,["IPU-PCMB","IPU-PCMC"])){
  $batchId = 1;
}
else{
  $batchId = 2;
}

if(isset($_POST['question'])){
  $faculty_id = $_POST['faculty_id'];
  $department_id = $_POST['department_id'];
  $form_id = $_POST['form_id'];
  $submisisons = $_POST["question"];
  foreach ($submisisons as $key => $value) {
    $sql = "INSERT INTO `form_submission` (`student_id`,`question_id`, `department_id`, `faculty_id`, `form_id`,`value`) 
    VALUES ($studentid,$key, $department_id, $faculty_id, $form_id, $value)";
    $result = mysqli_query($conn, $sql);
  }

}


$sql = "SELECT faculty_id from faculty_batch 
where batch_id = $batchId and 
faculty_id not in (select faculty_id from form_submission where student_id = $studentid)";
$result = $conn->query($sql);
$faculties = mysqli_fetch_all($result, MYSQLI_ASSOC);

$faculties = getFieldArray($faculties,"faculty_id");


$faculty = $faculties[0];



$sql4 = "SELECT * from faculty as fc 
right join department_faculty as df on fc.faculty_id = df.faculty_id 
right join department as d on df.department_id = d.id where fc.faculty_id = $faculty;"; 

$result = $conn->query($sql4);
$faculty = mysqli_fetch_all($result, MYSQLI_ASSOC)[0];

$sql = "SELECT question_id as id,question from questions";
$result = $conn->query($sql);
$questions = mysqli_fetch_all($result, MYSQLI_ASSOC);
$slno = 0;
$slno++;
?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Faculty Feedback Submit</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
  <style>
  form{

    padding-left: 100px;
    margin-left: 50px;
    margin-top: 20px;
  }


label{
  padding-right: 12px;
}

input{
  padding-right: 12px;
}



  </style>
</head>

<body>
  <div class="container-fluid" style="background-color: black; height: 150px; margin-bottom: 50px; padding-top: 15px;">


    <h3 style="text-align: center; color: white;">Student Name: <?php echo $student["student_name"]?> </h3>
    <h3 style="text-align: center;color: white;">Department : <?php echo $faculty["subject_name"]?></h3>
    <h4 style="text-align: center; color: white;">Faculty Name : <?php echo $faculty["faculty_name"]?></h4>
  </div>

  <div class="row">
    <div class="col-2"></div>

    <div class="col-8">


      <form  method="post">

        <input type="hidden" name="faculty_id" value="<?php echo $faculty["faculty_id"]?>">
        <input type="hidden" name="department_id" value="<?php echo $faculty["department_id"]?>">
        <input type="hidden" name="form_id" value="7">
      <?php
        foreach ($questions as $key => $value): ?> 
        <b>  <?php   echo $value['question'];      ?> </b>
          <br>
          
            <div class="rating">
              <label for="1">1</label>
              <input type="radio" required id="1" name="question[<?php echo $value['id'] ?>]" value="1">
              <label for="1">2</label>
              <input type="radio" id="2"  name="question[<?php echo $value['id'] ?>]" name="1" value="2">
              <label for="1">3</label>
              <input type="radio" id="3"  name="question[<?php echo $value['id'] ?>]" name="1" value="3">
              <label for="1">4</label>
              <input type="radio" id="4"  name="question[<?php echo $value['id'] ?>]" name="1" value="4">
              <label for="1">5</label>
              <input type="radio" id="5"  name="question[<?php echo $value['id'] ?>]" name="1" value="5">
              <label for="1">6</label>
              <input type="radio" id="6"  name="question[<?php echo $value['id'] ?>]" name="1" value="6">
              <label for="1">7</label>
              <input type="radio" id="7"  name="question[<?php echo $value['id'] ?>]" name="1" value="7">
              <label for="1">8</label>
              <input type="radio" id="8"  name="question[<?php echo $value['id'] ?>]" name="1" value="8">
              <label for="1">9</label>
              <input type="radio" id="9"  name="question[<?php echo $value['id'] ?>]" name="1" value="9">
              <label for="1">10</label>
              <input type="radio" id="10"  name="question[<?php echo $value['id'] ?>]" name="1" value="10">
            </div>
          
            <br />
          
      
        <?php endforeach ?>
        <hr>





        <div class="buttons">
          <input class="btn btn-primary w-100" type="submit" value="submit">
        </div>



      </form>


      <div class="col-2"></div>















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