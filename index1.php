<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $int_num = 10;
        $float_num = 5.5;

        echo $int_num + $float_num; // 15.5
        echo "<br>";

        if(is_int($int_num)){
            echo "$int_num is an integer<br>";
        }

        if(is_float($float_num)){
            echo "$float_num is a float<br>";
        }
    ?>

</body>
</html>