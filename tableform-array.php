<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table</title>
</head>
<body>
    <table border="1">
        <tr>
            <td>S.N.</td>
            <td>Name</td>
            <td>City</td>
            <td>Email</td>
            <td>Age</td>
        </tr>
        <tr>
            <td>1</td>
            <td>Saurav</td>
            <td>Patna</td>
            <td>saurav123@gmail.com</td>
            <td>25</td>
        </tr>
        <tr>
            <td>2</td>
            <td>Rahul</td>
            <td>kanpur</td>
            <td>rahul234@gmail.com</td>
            <td>23</td>
        </tr>
        <tr>
            <td>3</td>
            <td>Amit</td>
            <td>Bhopal</td>
            <td>amit345@gmail.com</td>
            <td>32</td>
        </tr>
        <tr>
            <td>4</td>
            <td>Sonu</td>
            <td>Delhi</td>
            <td>sonu@gmail.com</td>
            <td>29</td>
        </tr>
        <tr>
            <td>5</td>
            <td>Monu</td>
            <td>Purnia</td>
            <td>monu@gmail.com</td>
            <td>18</td>
        </tr>
        <tr>
            <td>6</td>
            <td>Kapil</td>
            <td>Chandigarh</td>
            <td>kapil@gmail.com</td>
            <td>41</td>
        </tr>

    </table>
    <?php
        $user=[
            ["1","saurav","Patna","saurav@gmail.com","25"],
            ["2","Rahul","Kanpur","rahul@gmail.com","23"],
            ["3","Amit","Bhopal","amit@gmail.com","32"],
            ["4","Sonu","Delhi","sonu@gmail.com","29"],
            ["5","Monu","Purnia","monu@gmail.com","18"],
            ["6","Kapil","Chandigarh","kapil@gmail.com","41"]
        ];

        echo "<table border='1'>";
        for($i = 0; $i < count($user); $i++) {
            echo "<tr>";
            for($j = 0; $j < count($user[$i]); $j++) {
                echo "<td>" . $user[$i][$j] . "</td>";
                
            }
            echo "</tr>";
        }  
        echo "</table>"; 
    ?>
</body>
</html>