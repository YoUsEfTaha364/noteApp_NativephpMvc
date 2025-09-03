<?php


 function dd($data){
    echo "<pre>";
    print_r($data);
    echo "</pre>";

    exit();

 }
 
 function dump($data){
   var_dump($data);

    exit();

 }

 function is_admin($email){
     $admins=["ytaha2812@gmail.com",
               "yousef@gmail.com",
                "zamalek@gmail.com"];

                if(in_array($email,$admins)){
                   return true;
                }else{
                  return false;
                }

 }





?>