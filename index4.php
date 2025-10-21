<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $i = 1;
        while ($i < 6) {
            echo $i;
            $i++;
        }
        echo "<br>";
        //with do while
        $i = 1;
        do {
            echo $i;
            $i++;
        } while ($i < 10);

        echo "<br>";
        //with for loop
        for ($x = 0; $x <= 10; $x++) {
            echo "The number is: $x <br>";
        }

        echo "<br>";

        for ($x = 0; $x <= 10; $x++) {
            if ($x == 3) break;
              echo "The number is: $x <br>";
        }

        $colors = array("red", "green", "blue", "yellow");
        foreach ($colors as $x) {
            echo "$x <br>";
        }

        echo "<br>";

        $members = array("Peter"=>"35", "Ben"=>"37", "Joe"=>"43");
        foreach ($members as $x => $y) {
          echo "$x : $y <br>";
        }

        echo "<br>";
        class Car {
            public $color;
            public $model;
            public function __construct($color, $model) {
                $this->color = $color;
                $this->model = $model;
            }
        }

        $myCar = new Car("red", "Volvo");

        foreach ($myCar as $x => $y) {
           echo "$x: $y <br>"; 
        }
    ?>
    
</body>
</html>