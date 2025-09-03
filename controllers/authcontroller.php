<?php

    require_once "core/functions.php";
    require_once "core/validate.php";
    // require_once "models/usermodel.php";
 class authcontroller extends controller {

   public function signupForm(){
       $this->view("auth.signup");
       // require_once "views/auth/signup.php";
       
   }
   public function signup(){
      $data=[
       "name"=>$_POST["name"],
       "email"=>$_POST["email"],
       "password"=>$_POST["password"]
      ];
      
       $validate=new validate();
       $validate->validateRegister($data);

       if(empty($validate->errors)){

            if(is_admin($data["email"])){
                $data+=["role"=>"admin"];
            }else{
                $data+=["role"=>"user"];
            }

              $this->model("authmodel");
              $insert=new authmodel();
              $insert->insertNewuser($data);
              $userId=$insert->getId($data);
              $id=$userId[0]["id"];
            

            $_SESSION["user"]= [
               "name"=>$data["name"],
               "email"=>$data["email"],
               "role"=>$data["role"],
               "id"=>$id
            ];
              

           header("Location: /practice_mvc/home");
           exit();
       }else{
           $_SESSION["errors"]=$validate->errors;
           $_SESSION["data"]=$data;

           header("Location: /practice_mvc/signupForm");
           exit();
       }
       
       
   }
   public function loginForm(){
 
        $token=$_COOKIE["rememberMe"] ?? "";
        $this->model("usermodel");
        $getToken=new usermodel();
          if(empty($token)){
           
           $this->view("auth.login");
           return;
           //   require_once "views/auth/login.php";
          }

          
           
       $user= !empty($token) ? $getToken->getRememberToken($token) : "";
            
      
          
       
          
        if(!empty($user)){
            $_SESSION["logeduser"]= [
               "name"=>$user[0]["name"],
               "email"=>$user[0]["email"],
               "role"=>$user[0]["role"],
               "id"=>$user[0]["id"],
               
            ];
            $this->view("home");
       //   require_once "views/home.php";
        }
        
        else{
           $this->view("auth.login");
       //    require_once "views/auth/login.php";
        }
        
       
   }
   public function login(){
       $data=[
       
       "email"=>$_POST["email"],
       "password"=>$_POST["password"]
      ];
      
      $remember=$_POST["remember"] ?? "" ;

      $data +=["remember"=>$remember];

      
        
       $validate=new validate();
       $validate->validateLogin($data);
         
       
          $this->model("authmodel");

              $getUser=new authmodel();
             $user= $getUser->checkLogeduser($data);
            if(empty($user)||$user[0]["password"]!=$data["password"]){
               $validate->errors+=["user"=>"invalid user you must register"];
            }
             if(!empty($validate->errors)){
                 $_SESSION["errors"]=$validate->errors;
                       $_SESSION["data"]=$data;
                         
                     header("Location: loginForm");
             }else{
                
                if($remember=="on"){
                    $token=bin2hex(random_bytes(32));
                    
                    setcookie("rememberMe",$token,time()+30*24*60*60,"/");
                    $this->model("usermodel");
                    $add=new usermodel();
                   $add->addRememberToken($token,$data["email"]);

                }     

             $_SESSION["logeduser"]= [
                "name"=>$user[0]["name"],
                "email"=>$user[0]["email"],
                "role"=>$user[0]["role"],
                "id"=>$user[0]["id"],
             ];
                    header("Location: home");
            }

           
           
   

   }

   public function logout(){
      
         
       if(isset($_COOKIE["rememberMe"])){
           
           setcookie("rememberMe","",time()-3600,"/");
           
           
       }
         unset($_SESSION["user"]);
        unset($_SESSION["logeduser"]);
         
        header("Location: /practice_mvc/loginForm");
        exit();
   }

 }





?>