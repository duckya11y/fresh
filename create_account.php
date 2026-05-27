<?php

include "./classes/database.php";
include "./classes/sessie.php";
include "./classes/user.php";

$cango = true;


if (isset($_POST["email"])) {
    if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $cango = false;
        echo "<br>";
        echo"Vul email in";
    } 
    else {
        $check = Users::check_for_excisting_email_user($_POST["email"]);
        if ($check == null) {

        }
        else {
            echo "Er is al een gebruiker met dit email";
            $cango = false;
        }
    }

    if (strlen($_POST["password"]) < 6) {
        $cango = false;
        echo "<br>";
        echo "Wachtwoord moet minimaal 6 letters hebben";
    }
    

    if ($cango == true) {
        $user = new Users();
        $user->email = $_POST["email"];
        $user->password = $_POST["password"];

        $user->create();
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

<h3>Maak account</h3>
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email:</label>
                        <input type="text" class="form-control" name="email" value="" /><br />

                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" value="" /><br />
                    </div>

                    <button style="center" type="submit" class="btn btn-outline-primary btn-lg">Submit</button>


                </form>


            </div>
        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>