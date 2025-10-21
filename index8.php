<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
</head>
<body>
    <form action="welcome.php" method="POST">
        Name: <input type="text" name="name"><br>
        E-mail: <input type="text" name="email"><br>
        <input type="submit">
    </form>
    
    <?php
    // Check if form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Check if name and email exist
        if (isset($_POST["name"]) && isset($_POST["email"])) {
            $name = htmlspecialchars($_POST["name"]);
            $email = htmlspecialchars($_POST["email"]);
            echo "Welcome $name<br>";
            echo "Your email address is: $email";
        }
    }
    ?>


    <!-- <form action="welcome_get.php" method="GET">
        Name: <input type="text" name="name"><br>
        E-mail: <input type="text" name="email"><br>
        <input type="submit">
    </form>
    Welcome <?php echo $_GET["name"]; ?><br>
     Your email address is: <?php echo $_GET["email"]; ?> -->

</body>
</html>