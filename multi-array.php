<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>multi</title>
</head>
<body>
    <?php
        $user=[
            ["1","saurav","patna","saurav@gmail.com"],
            ["2","rahul","delhi","rahul@gmail.com"],
            ["3","rohit","mumbai","rohit@gmail.com"],
            ["4","sonu","banglore","sonu@gmail.com"],
            ["5","monu","kolkata","monu@gmail.com"],
        ];

        echo "<pre>";
        print_r($user);
        echo "</pre>";
        echo "<hr>";
        echo "with for loop <br>";
        for($i = 0; $i < count($user); $i++) {
            print_r($user[$i]);
            echo "<br>";
            for($j = 0; $j < count($user[$i]); $j++) {
                echo $user[$i][$j] . " ";
                echo "<br>";
            }   
        }
    ?>
</body>
</html>