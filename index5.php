<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $cars = array("Volvo", "BMW", "Toyota");
        echo count($cars);
        echo"<br>";
        var_dump($cars);
        echo "<br>";
        echo"with for loop <br>";
        for($i = 0; $i < count($cars); $i++) {
            echo $cars[$i];
            echo "<br>";
        }
        echo "with indexes";
        echo "<br>";
        echo $cars[0];
        echo "<br>";
        echo $cars[1];
        echo "<br>";
        echo $cars[2];           
        echo "<br>";
        echo "<hr>";
        echo "with foreach loop <br>";
        $cars = ["Volvo", "BMW", "Toyota", "Land Rover",  "Jeep"];
        foreach ($cars as $x) {
           echo "$x <br>";
        }
        echo "<hr>";
        $car = array("brand"=>"Ford", "model"=>"Mustang", "year"=>1964);
        var_dump($car);
        echo "<hr>";

        
        $age = array("Peter" => 35, "Ben" => 37, "Joe" => 43);
        foreach ($age as $name => $value) {
            echo "$name is $value years old.<br>";
        }

        echo "<hr>";
        $car = array("brand"=>"Ford", "model"=>"Mustang", "year"=>1964);
        foreach ($car as $x => $y) {
            echo "$x: $y <br>";
        }
        
        echo "<hr>";
        $cars = array("Volvo", "BMW", "Toyota","Thar","Jeep");
        rsort($cars);
        foreach ($cars as $car) {
            echo $car . "<br>"; // print karte hain
        }

        echo "<hr>";
        $age = array("Peter"=>"35", "Ben"=>"37", "Joe"=>"43");
        arsort($age);
        ksort($age);

        echo "<hr>";
        $cars = array (
            array("Volvo",34,18),
            array("BMW",25,13),
            array("Saab",15,2),
            array("Land Rover",17,15)
        );

        echo $cars[0][0].": In stock: ".$cars[0][1].", sold: ".$cars[0][2].".<br>";
        echo $cars[1][0].": In stock: ".$cars[1][1].", sold: ".$cars[1][2].".<br>";
        echo $cars[2][0].": In stock: ".$cars[2][1].", sold: ".$cars[2][2].".<br>";
        echo $cars[3][0].": In stock: ".$cars[3][1].", sold: ".$cars[3][2].".<br>";

    ?>
</body>
</html>