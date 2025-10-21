<!DOCTYPE html>
<html lang="en">
<head>
    <title>Call back </title>
</head>
<body>
     <!-- // method get and post dono ka use kar sakte hai form me -->
    <form action="" method="post">        
        <button name="button" value="btn1">
            Call function
        </button>
    </form>
</body>
</html>
<?php 
    if(isset($_REQUEST['button']) ){
         btn_click();
    }

    function btn_click(){
        echo "Button clicked";
    }
?>
