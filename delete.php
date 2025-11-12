
<?php
    $servername = "localhost";
    $username = "root";
    $password= "";
    $database="contacts";

    $conn=mysqli_connect($servername, $username, $password, $database);
     
    if(!$conn){
        die("Sorry we failed to connect: ". mysqli_connect_error());
    }else{
        echo "Connection was successful <br>";
    }

    $sql="DELETE FROM `contactus` WHERE `name` = 'akash' LIMIT 2  ";
    $result = mysqli_query($conn,$sql);
    $aff=mysqli_affected_rows( $conn );
    echo "<br>Number of affected rows: $aff <br>";

    if($result){
        echo "Deleted successfully";
    }else{
        $err=mysqli_error($conn);
        echo "Not Delete successfully due to this error ---->$err";
    }
     
?>