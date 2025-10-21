
<?php
    
    if(isset($_FILES['files'])){
        $file=$_FILES['files']['tmp_name'] ;
        $file="files/data.txt";
        $myFile=fopen($file,"r") or die("unable to read file");
        echo fread($myFile,filesize($file));
        fclose($myFile);

    }
?>

<form action="" method="post" enctype="multipart/form-data">
    <input type="file" name="file">
    <br><br>
    <button>Read file</button>
</form>