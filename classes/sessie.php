<?php


class Session
{
    public string $id;
    public string $user_id;
    public string $key;
    public string $start;
    public string $end;


    public static function vindActieveSessie()
    {
        $sessie = null;
        

        $conn = Database::start();

        if (isset($_COOKIE["koekje"])) {


            $key = mysqli_real_escape_string($conn, $_COOKIE["koekje"]);

            $query = "SELECT * FROM sessions WHERE session_key = '" . $key . "' AND session_end > '" . date("Y-m-d H:i:s") . "' ";
            $resultaat = $conn->query($query);

            if ($resultaat->num_rows > 0) {
                $rij = $resultaat->fetch_assoc();

                $sessie = new Session;
                $sessie->id = $rij["session_id"];
                $sessie->user_id = $rij["session_user_id"];
                $sessie->key = $rij["session_key"];
                $sessie->start = $rij["session_start"];
                $sessie->end = $rij["session_end"];
            }
        }
        $conn->close();

        return $sessie;
    }
    public function insert() 
    {
        

        $conn = Database::start();

        
        $sql = "INSERT INTO `sessions` (
            session_user_id, 
            session_key, 
            session_start, 
            session_end
            ) VALUES (
            '" . $this->user_id . "',
            '" . $this->key . "',
            '" . $this->start . "',
            '" . $this->end . "'
            )";

        $conn->query($sql);

        $conn->close();
    }
}
 