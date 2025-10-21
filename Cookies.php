
<?php
    setcookie("fruit","apple", time() + 86400);
    setcookie("colour","red", time() + 86400);
    if(isset($_COOKIE['fruit'])){
        echo "current fruit is: ".$_COOKIE['fruit'];
    }else{
        echo'no fruit set';
    }

    echo "<br>";
    if(isset($_COOKIE['colour'])){
        echo "current colour is: ".$_COOKIE['colour'];
    }else{
        echo 'no colour set';
    }
?>