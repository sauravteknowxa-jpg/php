
<?php
    

    if($_FILES['file1']){
        $path=$_FILES['file1']['name'];
        $upload_path="./uploads/".$path;
        echo $upload_path;
        if(move_uploaded_file($_FILES['file1']['tmp_name'], $upload_path)){
                echo "File uploaded successfully";
        }else{
            die("fail file not found");
        }    
    }else{
        echo "no file found";
    } 
?>