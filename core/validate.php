<?php


 class validate{
      
   public $errors=[];
   
     public function validateRegister(array $data){
          $name=trim($data["name"]);
          $email=trim($data["email"]);
          $password=$data["password"];
      

          if(strlen($name)<3){
             $this->errors+=["name"=>"name must be at least 3 chars"];
                   
          }

          $email_vaL=filter_var($email,FILTER_VALIDATE_EMAIL,FILTER_NULL_ON_FAILURE);
          if(is_null( $email_vaL)){
             $this->errors+=["email"=>"field must be an email"];
               
          }

          if(strlen($password)<8){
             $this->errors+=["password"=>"password must be 8 char or more"];
               
          }

          
     }
     public function validateLogin(array $data){
          
          $email=$data["email"];
          $password=$data["password"];


          $email_vaL=filter_var($email,FILTER_VALIDATE_EMAIL,FILTER_NULL_ON_FAILURE);
          if(is_null( $email_vaL)){
             $this->errors=["email"=>"field must be an email"];
          }

          if(strlen($password)<8){
             $this->errors=["password"=>"password must be 8 char or more"];
          }

          
     }
 }





?>