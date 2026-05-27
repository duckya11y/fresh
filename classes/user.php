<?php

class Users
{

    public string $id;
    public string $email;
    public string $password;
    public int $admin;


    public static function find_email_password($email, $password) 
    {
        $conn = Database::start();
        

        $email = mysqli_real_escape_string($conn, $email);
        $userInputPassword = mysqli_real_escape_string($conn, $password);
        


//AND user_password = '$password'
        $query = "SELECT * FROM users WHERE user_email = '$email' ";
        $resultaat = $conn->query($query);

        $user = null;
        if ($resultaat->num_rows > 0) {
            $rij = $resultaat->fetch_assoc();
            

            $user = new Users;
            $user->id = $rij["user_id"];
            $user->email = $rij["user_email"];
            $user->password = $rij["user_password"];
            $user->admin = $rij["user_admin"];

        if (password_verify($userInputPassword, $user->password)) {
         
        } else {
        $user = null;
        }
    
        }
        $conn->close();
        return $user;
    }

    public function create() // update de blog of niet licht er aan of de gebruiker dat heeft gedaan
    {
        $conn = Database::start(); // start de database

        
        $email = mysqli_real_escape_string($conn, $this->email);// veiligheid
        $password = mysqli_real_escape_string($conn, $this->password);// veiligheid
    
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "
        INSERT INTO 
        users 
        (user_email, user_password) 
        VALUES
        ('$email', '$hashedPassword')
        ";


        $conn->query($sql);// sluit de verbinding

        $conn->close();
    }



public static function check_for_excisting_email_user($email) 
    {
        $conn = Database::start();
        

        $email = mysqli_real_escape_string($conn, $email);
        
        



        $query = "SELECT * FROM users WHERE user_email = '$email'";
        $resultaat = $conn->query($query);

        $user = null;
        if ($resultaat->num_rows > 0) {
            $rij = $resultaat->fetch_assoc();
            $user = new Users;
            $user->email = $rij["user_email"];
        }
        $conn->close();
        return $user;
    }


    



    



}
