<?php 

require_once "connection.php";


session_start();

session_unset();
 header("Location: front.php"); 

 session_destroy();




?>