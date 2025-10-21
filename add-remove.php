<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $user =["anil","rahul","bhasker","monu"];
        // array_push($user,"rohan","bruce","tony");
       // array_pop($user);
        array_splice($user,"-2");
        print_r($user);
        $a=true;
        $a=(string)$a;
        var_dump($a);
    ?> 
</body>
</html>