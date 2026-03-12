<?php
include "database.php";


$sql = "SELECT * from department";

$result = $conn->query($sql);
$subject = mysqli_fetch_all ($result, MYSQLI_ASSOC);

?>








<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Departments</title>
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
      <div class="col-10">
        <h3>Manage department?</h3>
      <a href="./add_dep.php"> <button class="btn-primary btn"> Add New subject</button></a>
        <table class="table mt-5">
          <thead>
            <tr>
              <th scope="col">id</th>
              <th scope="col">Departments</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach($subject as $key=>$value): ?>
              <tr>
                 <td><?php echo $value['id']; ?></td>
                  <td><?php echo $value['subject_name']; ?></td>
                  <td>
                    <a href="./add_dep.php?id=<?php echo $value['id'];?>"><button value="edit">Edit</button></a>
                    <button value="edit">Delete</button>
                  </td>
              </tr>
            <?php endforeach ?>
          </tbody>
        </table>
        <nav aria-label="Page navigation example">
          <ul class="pagination">
            <li class="page-item"><a class="page-link" href="#">Previous</a></li>
            <li class="page-item"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#">Next</a></li>
          </ul>
        </nav>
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