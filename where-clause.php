
<?php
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

    $sql="SELECT * FROM `trip` WHERE `dest`='Bihar'";
    $result = mysqli_query($conn,$sql);

    $num = mysqli_num_rows($result);
    echo $num;
    echo " record found in the database <br>";
    $no=1;
    if($num>0){       
        while($row=mysqli_fetch_array($result)){            
             echo $no ." Hello ".$row['name']." welcome to ".$row['dest'];
             echo "<br>";
             $no = $no+1;
        }           
     }

     $sql="UPDATE `trip` SET `name` = 'fromBihar' WHERE `dest` = 'Bihar' ";
     $result = mysqli_query($conn,$sql);
     echo var_dump($result);
     $aff=mysqli_affected_rows( $conn );
     echo "<br>Number of affected rows: $aff <br>";
     if($result){
        echo "we updated the record successfully";
     }else{
        echo "we could not update record successfully";
     }

?>