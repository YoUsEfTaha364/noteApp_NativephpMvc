<?php

 require_once  "core/database.php";
//  require_once  "models/usermodel.php";
//  require_once  "models/authmodel.php";
  
    
    class homecontroller extends controller {

    
       public  function index(){

          
         $token=$_COOKIE["rememberMe"] ?? "";
         $this->model("usermodel");
         $getToken=new usermodel();
         

          
           
     $user= !empty($token) ? $getToken->getRememberToken($token) : "";
            
      
          
       
          
        if(!empty($user)){
            $_SESSION["logeduser"]= [
               "name"=>$user[0]["name"],
               "email"=>$user[0]["email"],
               "role"=>$user[0]["role"],
               "id"=>$user[0]["id"],
               
            ];
            $this->view("home");
        //  require_once "views/home.php";
        }else{
            $this->view("home");
        //   $this->view();
        }
        
      
           
       }
   }


?>