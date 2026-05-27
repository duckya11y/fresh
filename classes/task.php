<?php

class Task
{
    //task_id, task_title, task_description, task_priority, task_status

    public int $id;
    public string $title;
    public string $description;
    public bool $priority;
    public string $status;


    public static function get_all_tasks()
    {

        $conn = Database::start();

        $query = "select * from tasks order by task_priority desc";

        $res = $conn->query($query);

        $tasks = [];

        if ($res->num_rows > 0) {
            while ($row = $res->fetch_assoc()) {

                $task = new Task;

                $task->id = $row["task_id"];
                $task->title = $row["task_title"];
                $task->description = $row["task_description"];
                $task->priority = $row["task_priority"];
                $task->status = $row["task_status"];

                $tasks[] = $task;

            }

            $conn->close();
            return $tasks;
        }

    }


public static function get_task_filter_text($string)
    {




        $conn = Database::start();

        
         $zoek = mysqli_real_escape_string($conn, $string); 

        $query = "select * from tasks WHERE task_title LIKE '%$zoek%' order by task_priority desc";

        $res = $conn->query($query);

        $tasks = [];

        if ($res->num_rows > 0) {
            while ($row = $res->fetch_assoc()) {

                $task = new Task;

                $task->id = $row["task_id"];
                $task->title = $row["task_title"];
                $task->description = $row["task_description"];
                $task->priority = $row["task_priority"];
                $task->status = $row["task_status"];

                $tasks[] = $task;

            }

            $conn->close();
            return $tasks;
        }

    }






    public static function get_specific_task($idd)
    {

        $conn = Database::start();

         $id = mysqli_real_escape_string($conn, $idd); 

        $query = "SELECT * FROM tasks WHERE task_id = '$id' ";

        $res = $conn->query($query);

        $task = null;

        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
                $task = new Task;

                $task->id = $row["task_id"];
                $task->title = $row["task_title"];
                $task->description = $row["task_description"];
                $task->priority = $row["task_priority"];
                $task->status = $row["task_status"];
            }

            $conn->close();
            return $task;
        }

         public function create() // update de blog of niet licht er aan of de gebruiker dat heeft gedaan
    {
        $conn = Database::start(); // start de database

        
        $title = mysqli_real_escape_string($conn, $this->title);// veiligheid
        $description = mysqli_real_escape_string($conn, $this->description);// veiligheid
        $prio = mysqli_real_escape_string($conn, (int)$this->priority);// veiligheid
        $status = mysqli_real_escape_string($conn, $this->status);// veiligheid



        $sql = "
        INSERT INTO 
        tasks 
        (task_title, task_description, task_priority, task_status) 
        VALUES
        ('$title', '$description', '$prio', '$status')
        ";


        $conn->query($sql);// sluit de verbinding

        $conn->close();
    }

        public function update() // update de blog of niet licht er aan of de gebruiker dat heeft gedaan
    {
        $conn = Database::start(); // start de database

        $id = mysqli_real_escape_string($conn, $this->id); // veiligheid
        $title = mysqli_real_escape_string($conn, $this->title);// veiligheid
        $description = mysqli_real_escape_string($conn, $this->description);// veiligheid
        $prio = mysqli_real_escape_string($conn, (int)$this->priority);// veiligheid
        $status = mysqli_real_escape_string($conn, $this->status);// veiligheid



        $sql = "
        UPDATE 
            tasks 
        SET 
            task_title = '" . $title . "', 
            task_description = '" . $description . "', 
            task_priority = '$prio',
            task_status = '" . $status . "'
        
        WHERE 
            task_id = " . $id . "
        ";


        $conn->query($sql);// sluit de verbinding

        $conn->close();
    }




    public function delete() {

    $conn = Database::start(); // start de database

        $sql = "
        DELETE FROM 
        tasks
        WHERE 
            task_id = " . $this->id . "
        ";


        $conn->query($sql);// sluit de verbinding

        $conn->close();

    }

    }


    



?>