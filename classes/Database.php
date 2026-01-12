<?php

//parent class
class Database 
{
    private $server_name   = "localhost";
    private $username      = "root";
    private $password      = "";
    private $db_name       = "sales_oop";
    protected $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->server_name, $this->username, $this->password, "sales_oop");
        // $this->conn holds the connection to the database

        //check connection
        if ($this->conn->connect_error) 
        {
            die("Unable to connect to the database: " . $this->conn->connect_error);
        }
    }
}
?>