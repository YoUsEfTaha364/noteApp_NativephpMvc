<?php

 require_once  "core/functions.php";

    
    class usercontroller extends controller {

        

        public function getAllusers(){
            $this->model("usermodel");
           $users=new usermodel();
           
               $data=$users->getAllusers();
               $this->view("user.allusers", ["data"=>$data]);
        //    require_once "views/user/allusers.php";

        }

        
        public function adduser(){
              
            $data=[
                ":name"=>$_POST["name"],
                ":id"=>$_POST["id"],
                ":email"=>$_POST["email"],
                ":password"=>$_POST["password"]
            ];
             
         $this->model("usermodel");
           $user=new usermodel();
           $user->insertUser($data);

        }
        
        public function deleteuser(){
              
           
        
             
           $this->model("usermodel");
            
           $user=new usermodel();
           $user->deleteUser($_GET["id"]);

            header("Location: /practice_mvc/user/all");

        }
      
        public function allUsertasks(){
              
                $id=$_GET["id"];
        
             
            $this->model("usermodel");
             $userTasks=new usermodel();
             $tasks=$userTasks->userTasks($id);
            
             $this->view("user.userTasks", ["tasks"=>$tasks]);
            // require "views/user/userTasks.php";
           

        }
      
    }


?>