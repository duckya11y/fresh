<?php

include "./classes/database.php";
include "./classes/sessie.php";
include "./classes/user.php";

$email = $_POST["email"];
$password = $_POST["password"];


$user = Users::find_email_password($email,$password);


if($user !=null) {
    $session = new Session();

    $key = md5(uniqid(rand(), true));


    $session->user_id = $user->id;
    $session->key = $key;
    $session->start = date("Y-m-d H:i:s");
    $session->end = date("Y-m-d H:i:s", strtotime("+1 month"));
    $session->insert();


    //koekjes

    setcookie("koekje", $key, strtotime("+1 month"), "/");
} else {
   
    echo 'Incorrect  <a href="index.php">klik hier</a> om terug te gaan naar inlog.';
    exit;
}

header("Location: task_page.php")












?>