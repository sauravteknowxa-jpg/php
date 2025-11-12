

<?php
    echo "Welcome to the stage where we are ready to get connected to a database <br>";

    $servername = "localhost";
    $username = "root";
    $password= "";

    $conn=mysqli_connect($servername, $username, $password);
    
    
    if(!$conn){
        die("Sorry we failed to connect: ". mysqli_connect_error());
    }else{
        echo "Connection was successful";
    }

    //create a db
    $sql= "CREATE DATABASE shividb";
    $result=mysqli_query($conn, $sql);
    if($result){
        echo "The database created successfully!<br>";
    }else{
        echo "The database was not created successfully because of this error ---> ". mysqli_error($conn);
    }
    
    echo "The result is: ";
    echo var_dump($result);
    echo "<br>";
    
?>