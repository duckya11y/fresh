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




?>


<?php

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<br>
<body onload="filter()">
    <div class="container">
        <div class="row">
            <div class="col">
                <a href="task_page_create.php" class="btn btn-outline-primary btn-lg">Voeg een taak toe</a>
                <br>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <br>
                <form id="formulier">
<input id="txt" name="txt" value="" type="text" class="form-control" onkeyup="filter()" >
                </form>
                
            <br>
            <table class="table table-dark table-striped table-bordered">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">id</th>
      <th scope="col">title</th>
      <th scope="col">priority</th>
      <th scope="col">status</th>
      <th scope="col">detail</th>
      <th scope="col">bewerk</th>
      <th scope="col">verwijder</th>
      


    </tr>
  </thead>
  <tbody id="resultaat">




  </tbody>
</table>


            </div>
        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
            <script src="./scripts/index.js"></script>
</body>

</html>