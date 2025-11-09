<?php
    $conn=mysqli_connect('localhost','root','','mystore');
    // if($conn){
    //     echo "Connection successful";
    // }
    // else{
    //     die(mysqli_error($conn));
    // }
    if(!$conn){
        die(mysql_error($conn));
    }


?>