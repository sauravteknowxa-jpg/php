

<?php
    echo "Welcome to the stage where we are ready to get connected to a database <br>";

    $servername = "localhost";
    $username = "root";
    $password= "";
    $database="shividb";

    $conn=mysqli_connect($servername, $username, $password, $database);
     
    if(!$conn){
        die("Sorry we failed to connect: ". mysqli_connect_error());
    }else{
        echo "Connection was successful <br>";
    }

    //create a table in the db
    
    $sql="CREATE TABLE `trip` (`sno` INT(6) NOT NULL AUTO_INCREMENT , `name`  VARCHAR(12) NOT NULL, `dest` VARCHAR(6) NOT NULL , PRIMARY KEY (`sno`))";

    $result=mysqli_query($conn, $sql);
    if($result){
        echo "The table created successfully!<br>";
    }else{
        echo "The table was not created successfully because of this error ---> ". mysqli_error($conn);
    }
    
    echo "The result is: ";
    echo var_dump($result);
    echo "<br>";
    

?>