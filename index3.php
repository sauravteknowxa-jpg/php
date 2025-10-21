<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $a='12';
        $b= 12;
        var_dump( $a==$b );
        echo"<br>";
        var_dump( $a === $b );
        echo"<br>";

        $x=27; 
        $y= 8;
        $z=$x+$y;
        $s=$x*$y;
        $u=$x**$y;
        $t=$x%$y;
        var_dump($z);
        echo"<br>";
        var_dump($u);
        echo"<br>";
        var_dump($t);
        echo"<br>";
        var_dump($s);
                
    ?>
</body>
</html>