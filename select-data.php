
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

    $sql="SELECT * FROM `trip`";
    $result = mysqli_query($conn,$sql);

    $num = mysqli_num_rows($result);
    echo $num;
    echo "<br>";
    
    if($num>0){
        // $row=mysqli_fetch_assoc($result);   
        // echo var_dump($row);
        // echo "<br>";

        while($row=mysqli_fetch_array($result)){
             // echo var_dump($row);
             echo $row['sno']." Hello ".$row['name']." welcome to ".$row['dest'];
             echo "<br>";

        }   

        
    }

?>