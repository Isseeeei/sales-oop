<?php
require_once "../classes/user.php"; //import

//Create an object
$user = new User;

//Call the method
$user->login($_POST);
?>