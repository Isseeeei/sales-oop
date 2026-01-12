<?php


require_once 'Database.php'; //import

class User extends Database 
{
    //logic of the app, CRUD

    //REGISTER
    public function store($request)  
    {
        
        $first_name  = $request['first_name'];  
        $last_name   = $request['last_name'];
        $username    = $request['username'];
        $password    = password_hash($request['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (`first_name`, `last_name`, `username`, `password`) 
                VALUES ('$first_name', '$last_name', '$username', '$password')";

        if ($this->conn->query($sql))
        {
            header('location: ../views');  //go to index.php
                                                
            exit;                                  //same as die
        }
        else
        {
            die('Error creating the user: ' . $this->conn->error);
            
        }
    }

        //READ
    public function login($request)
    {
        $username = $request['username'];
        $password = $request['password'];

        $sql = "SELECT * FROM users WHERE username = '$username'";

        $result = $this->conn->query($sql);
        //print_r($result);

        # 1. check the username
        if($result->num_rows == 1)
        {
            # 2. check if the password is correct
            $user = $result->fetch_assoc();
            //print_r($user);

            if(password_verify($password, $user['password']))
            {
                #create session variables for future use.
                session_start();
                $_SESSION['id']       = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['first_name'] . ' ' . $user['last_name'];

                header('location: ../views/dashboard.php');
                exit;
            }else
            {
                die('password is incorrect');
            }
        }else
        {
            die('username not found');
        }
    }

        // Logouts the user and remove user details from session.
        public function logout()
        {
            session_start();
            session_unset();    //remove all session variables
            session_destroy();  //stop all session

            header('location: ../views');
            exit;
        }

        //READ all
        public function getAllUsers()
        {
            $sql = "SELECT * FROM users";

            if($result = $this->conn->query($sql))
            {
                return $result;
            }else
            {
                die('Error retrieving users:' . $this->conn->error);
            }
        }

        // READ specific
        public function getUser($id)  // 1
        {
            $sql = "SELECT * FROM users WHERE id = $id";

            if($result = $this->conn->query($sql))
            {
                return $result->fetch_assoc(); // expects 1 row
            }else
            {
                die('Error retrieving users:' . $this->conn->error);
            }
        }

    
        //UPPDATE
        public function update($request, $files)
        {
            session_start();
            $id          = $_SESSION['id']; 
            $first_name  = $request['first_name'];
            $last_name   = $request['last_name'];
            $username    = $request['username'];
            $photo       = $files['photo']['name'];  //file name
            $tmp_photo   = $files['photo']['tmp_name'];  //temporary storage og the file
            
            $sql = "UPDATE users
                    SET first_name = '$first_name',
                        last_name  = '$last_name',
                        username   = '$username'
                    WHERE id = $id";

            if($this->conn->query($sql))
            {
                $_SESSION['username'] = $username;
                $_SESSION['full_name'] = "$first_name $last_name";

                # If there is an uploaded photo, save it to the db and save the file to the images folder.
                if($photo)  //dog.jpg
                {
                    $sql = "UPDATE users SET photo = '$photo' WHERE id = $id";
                    $destination = "../assets/images/$photo";

                    // 1. save the image name to db
                    if($this->conn->query($sql))
                    {
                        // 2. save the file to image folder
                        if(move_uploaded_file($tmp_photo, $destination))
                        {
                            header('location: ../views/dashboard.php');
                            exit;
                        }else{
                            die('Error moving photo.');
                        }
                    }else{
                        die('Error uploading photo: ' . $this->conn->error);
                    }
                }

                    header('location: ../views/dashboard.php');
                    exit;
            }else{
                die('Error uploading the user: ' . $this->conn->error);
            
        }
    }

    // DELETE
    public function delete()
    {
        session_start();
        $id = $_SESSION['id'];

        $sql = "DELETE FROM users WHERE id = $id";

        if($this->conn->query($sql))
        {
            $this->logout(); //already created method inside user class
        }else
        {
            die('Error deleting your account: ' . $this->conn->error);
        }
    }
}


?>
