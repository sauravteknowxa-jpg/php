<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>associative</title>
</head>
<body>
    <?php
        $user=[
            "name"=> "saurav",
            "email"=> "sauravkr5060@gmail.com",
            "age"=> "25",
            "city"=> "patna",
            "country"=> "India",
        ];
        echo "with key=>value pair <br>";
        foreach($user as $key => $value){
            echo "$key : $value <br>";
        }
        echo "<hr> <br>";
        echo "only element <br> <br>";
        foreach($user as $value){
            echo "$value <br>";
        }
    ?>
</body>
</html>