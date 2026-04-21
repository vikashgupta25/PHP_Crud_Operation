<?php
    $server = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'crudoperation';

    $conn = mysqli_connect($server,$username,$password,$database);
    if(!$conn){
        echo "Connection Failed...!!";
    }
    else{
        // echo "Connection Successfully";
    }
?>