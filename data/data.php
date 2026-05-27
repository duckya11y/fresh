<?php

include "../classes/database.php";
include "../classes/sessie.php";
include "../classes/user.php";
include "../classes/task.php";

$sessie = Session::vindActieveSessie();
if ($sessie == null) {
    header("location: index.php");
    exit;
}
$user_id = $sessie->user_id;

$zoek = $_POST["txt"];


$nummer = 0;

$res_task = Task::get_task_filter_text($zoek);



if($res_task == null)
{
    echo "geen taken gevonden :O";
    




 } else { 


 foreach ($res_task as $task) : ?>
  <tr>
    <th scope="row"><?= ++$nummer; ?></th>
    <td><?= $task->id ?></td>
    <td><?= $task->title; ?> </td>
    <td><?php if($task->priority == 0) {echo "normaal";} else {echo "Hoog";} ?></td>
    <td><?= $task->status; ?></td>
    <td><a href="task_page_detail.php?id= <?= $task->id ?>"> <i class="bi bi-book"></i></a></td>
    <td><a href="task_page_edit.php?id= <?= $task->id ?>"><i class="bi bi-pencil"></i></a></td>
    <td><a  onclick="return verwijder()" href="task_page_delete.php?id=<?= $task->id ?>"><i class="bi bi-trash"></i></a></td>
  </tr>
<?php endforeach;

  }?>