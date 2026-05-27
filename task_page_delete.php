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

if($id == null) {
    header("Location: task_page.php");
}
else {
    $task->delete();
    header("Location: task_page.php");
}







?>
