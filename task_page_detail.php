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
            <a class="btn btn-outline-primary" href="task_page.php">Keer terug naar overzicht</a>
            <br>
            </div>
        </div>

        <div class="row">
            <div class="col">
            
            <br>
            <a> ID:<?= $task->id ?></a>
            <br>
            <a>Title: <?= $task->title ?></a>
            <br>
            <a>Description: <?= $task->description ?></a>
            <br>
            <a>Status: <?= $task->status ?></a>
            <br>
            <a>Prioriteit: <?= $task->priority ?></a>


            </div>
        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>