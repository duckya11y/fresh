<?php

include "./classes/database.php";
include "./classes/sessie.php";
include "./classes/user.php";
include "./classes/task.php";

$sessie = Session::vindActieveSessie();
if ($sessie == null) {
    header("location: index.php");
    exit;
}
$user_id = $sessie->user_id;

$id = $_GET["id"];
$task = Task::get_specific_task($id);

$cango = true;

if(isset($_POST["title"])) {
    if(strlen($_POST["title"]) < 2 ) {
        $cango = false;
        echo "<br>";
        echo "Title moet minimaal 2 letters hebben";
    }
    if(strlen($_POST["description"]) < 2 ) {
        $cango = false;
        echo "<br>";
        echo "Omschrijving moet minimaal 2 letters hebben";
    }
    if($_POST["status"] == "not_started" || $_POST["status"] == "in_progress" ||  $_POST["status"] == "finished" ) {
   
    }
    else {
     $cango = false;
        echo "<br>";
        echo "Status Moet ingevuld zijn";
    }
    if($_POST["prio"] == "0" || $_POST["prio"] == "1" ) {

    }
    else {
    $cango = false;
    echo "<br>";
    echo "Prioriteit Moet ingevuld zijn";
    }


    if($cango ==true) {
        $task->title = $_POST["title"];
        $task->description = $_POST["description"];
        $task->status = $_POST["status"];
        $task->priority = $_POST["prio"];
        $task->update();
        header("Location: task_page.php");
    }
    



}



?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<br>
<body>
    <div class="container">
        <div class="row">
            <div class="col">


            <form method="post" enctype="multipart/form-data">
          <div class="mb-3">
            <label  class="form-label">Title: </label>
            <input type="text" class="form-control" name="title" value="<?= $task->title ?>" required /><br />

          </div>
          <div class="mb-3">
            <label  class="form-label">Beschrijving </label>
            <input type="text" class="form-control" name="description" value="<?= $task->description ?>" required/><br />
          </div>
          <div class="mb-3">
        <select name="prio" class="form-select" aria-label="Default select example">
        <option selected>Selecteer Prioriteit</option>
        <option value="0">normaal</option>
        <option value="1">Hoog</option>
        </select>
        <br>
          </div>
          <div class="mb-3">
        <select name="status" class="form-select" aria-label="Default select example">
        <option selected>Selecteer status</option>
        <option value="not_started">Nog niet gestart</option>
        <option value="in_progress">in progressie</option>
        <option value="finished">voltooid</option>
        </select>
          </div>

          <button style="center" type="submit" class="btn btn-outline-primary btn-lg">Submit</button>
          <a class="btn btn-outline-primary btn-lg" >Voeg taak toe</a>

        </form>


            </div>
        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>



