<?php

 session_start();
   class Router{
 
      private $routes= [];

      public function __construct(){
            $this->routes= [
             ""=>["controller"=>"homecontroller"
             ,"action"=>"index"] ,    
             "home"=>["controller"=>"homecontroller"
             ,"action"=>"index"] ,  
             
             
             "loginForm"=>["controller"=>"authcontroller"
             ,"action"=>"loginForm"] ,    
             "signupForm"=>["controller"=>"authcontroller"
             ,"action"=>"signupForm"] ,    
    
             "login"=>["controller"=>"authcontroller"
             ,"action"=>"login"] ,    
             "signup"=>["controller"=>"authcontroller"
             ,"action"=>"signup"] ,      
             "logout"=>["controller"=>"authcontroller"
             ,"action"=>"logout"] ,    
                      
 
             "user/add"=>["controller"=>"usercontroller"
             ,"action"=>"adduser"] ,            
             "user/update"=>["controller"=>"usercontroller"
             ,"action"=>"updateuser"]  ,   
             "user/all"=>["controller"=>"usercontroller"
             ,"action"=>"getAllusers"]  ,   
             "user/delete"=>["controller"=>"usercontroller"
             ,"action"=>"deleteuser"]  ,   
             "user/userTasks"=>["controller"=>"usercontroller"
             ,"action"=>"allUsertasks"]  ,   


             "task/form"=>["controller"=>"taskcontroller"
             ,"action"=>"showTaskform"]  ,   
             "task/add"=>["controller"=>"taskcontroller"
             ,"action"=>"addTask"]  ,   
             "task/all"=>["controller"=>"taskcontroller"
             ,"action"=>"all"]  ,   
             "task/updateForm"=>["controller"=>"taskcontroller"
             ,"action"=>"updateTask"],     
             "task/update"=>["controller"=>"taskcontroller"
             ,"action"=>"addUpdate"],     
                      
             "task/delete"=>["controller"=>"taskcontroller"
             ,"action"=>"deleteTask"],     
             "task/completed"=>["controller"=>"taskcontroller"
             ,"action"=>"getCompleted"],     
                      
      ];
      }

      public function Run(){
          $url=$this->getUrl();
           
        

          
        if (array_key_exists($url, $this->routes)) {
          
            $controller = $this->routes[$url]['controller'];
            $action = $this->routes[$url]['action'];
              $_SESSION["url"]=$this->getUrl();
          
            require_once "controllers/$controller" . ".php";
            $controllerInstance = new $controller();
             
            $controllerInstance->$action();
             
        }

      }


      private function getUrl(){
        $url=$_GET["url"] ?? '';
        $url=rtrim($url,"/");

        return $url;

      }



      




   }
      
       





   




?>