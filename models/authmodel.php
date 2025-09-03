<?php

  require_once "core/model.php";
  require_once "core/functions.php";
 class authmodel extends model{
     
       public function insertNewuser($data){

           $sql="insert into users (name,email,password,role) values (:name,:email,:password,:role)";
          $this->insert($sql,$data);
       }

       public function checkLogeduser($data){
             
        $email=$data["email"];
            
             $sql="select * from users where email='$email'";
           return  $this->getAll($sql);
            
         
       }
       public function getId($data){
             
        $email=$data["email"];
            
             $sql="select id from users where email='$email'";
           return  $this->getAll($sql);
            
         
       }
     
 }


?>