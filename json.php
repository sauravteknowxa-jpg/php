
<?php
    // $user=["name"=>"Saurav Kumar", "email"=> "sauravkr5060@gmail.com","age"=>"25"];
    // $userJson=json_encode($user);
    // //print_r($user);
    // echo $userJson;
    
    $data='{"name":"Saurav Kumar","email":"sauravkr5060@gmail.com","age":"25"}';
    $dataArray=json_decode($data,true);
    print_r($dataArray);
?>