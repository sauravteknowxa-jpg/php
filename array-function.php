
<?php
   $users=["peter","sam","tony","thorr","steve","banner","hulk","sam","banner"];
   $user=["name"=>"saurav","age"=>"23","email"=>"saurav@gmail.com"];
   echo is_array($users);
   echo "<br>";
   echo count($users);
   echo "<br>";
   unset($users[3]);
   print_r($users);
   echo "<br>";
   array_push($users, "sidhu");   
   print_r($users);
   echo "<br>";
   print_r(array_keys($user ));
   echo "<br>";
   echo implode($users);
   echo "<br>";
   $str="hello how are you anil";
   echo $str;
   echo "<br>";
   print_r(explode(" ", $str));
   echo "<br>";
   $data=array_merge($user, $users);
   print_r($data);
   echo "<br>";
   $data1=array_unique($users);
   print_r($data1);
?>