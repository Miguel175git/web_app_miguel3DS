<?php 
    $dbHost = 'localhost';
    $dbUser = 'root';
    $dbPassword = '';
    $dbName = 'db_webapp';
    $con = new mysqli($dbHost, $dbUser, $dbPassword, $dbName);
    if ($con->connect_error) {
        echo"Connection failed: ";
    }
?>