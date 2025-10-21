<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        // $x="john";
        // echo "Hello $x <br>";

        // $x = "Hello World! ";
        // echo str_replace("World", "Vivek", $x )."<br>";
    

        // $x = "Hello World!";
        // echo strtoupper($x)."<br>";

        // $x = " Hello World! ";
        // echo trim($x)."<br>";

        // $x = "My name is Saurav Kumar";
        // $y = explode(" ", $x);
        // print_r($y)."<br>";

        // $x = "Hello";
        // $y = "World";
        // $z = "$x $y";
        // echo $z ."<br>" ;

        // $x = "Hello World!";
        // echo substr($x, -5, 3);

        $a = 5;       
        $b = 5.34;    
        $c = "hello"; 
        $d = true;    
        $e = NULL;    

        $a = (string) $a;
        $b = (string) $b;
        $c = (string) $c;
        $d = (string) $d;
        $e = (string) $e;

        
        var_dump($a);
        echo "<br>";
        var_dump($b);
        echo "<br>";
        var_dump($c);
        echo "<br>";
        var_dump($d);
        echo "<br>";
        var_dump($e);


        $f = 5;       // Integer
        $g = 5.34;    // Float
        $h = "hello"; // String
        $i = true;    // Boolean
        $j = NULL;    // NULL

        $f = (array) $f;
        echo "<br>";
        $g = (array) $g;
        echo "<br>";
        $h = (array) $h;
        echo "<br>";
        $i = (array) $i;
        echo "<br>";
        $j = (array) $j;

        var_dump($f);
        echo "<br>";
        var_dump($g);
        echo "<br>";
        var_dump($h);
        echo "<br>";
        var_dump($i);
        echo "<br>";
        var_dump($j);


    ?>
</body>
</html>