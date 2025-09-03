<?php

  require_once  "core/functions.php";
    
  
      
    class taskcontroller extends controller {

          public function showTaskform(){     
            
              $dataLogin=$_SESSION["logeduser"] ?? [];
           $dataSignup=$_SESSION["user"] ?? [];

              if(empty($_SESSION["logeduser"])&& empty($_SESSION["user"]) ){
                    header("Location: /practice_mvc/loginForm");
              }else{

               $this->view("task.form");
               //   $this->view();
               }

 
          
       }
          public function addTask(){     
            
            $task=[
               ":description"=>$_POST["description"],
               ":content"=>$_POST["content"],
               ":user_id"=>$_SESSION["logeduser"]["id"]  
            ];
            
          $this->model("taskmodel");
           $addTask=new taskmodel();
           $addTask->insertTask($task);

           header("Location: /practice_mvc/task/all " );
            
       }

       public function all(){
        
            $this->model("taskmodel");
           $Tasks=new taskmodel();
           
           
          $tasks= !empty($_SESSION["logeduser"]) ? $Tasks->allTasks($_SESSION["logeduser"]["id"]) :  header("Location: /practice_mvc/loginForm"); 
          
           $this->view("task.allTasks",["tasks"=>$tasks]);
         //   require_once "views/task/allTasks.php";
           
       }
       public function getCompleted(){
         
             $this->model("taskmodel");
           $Tasks=new taskmodel();

           $completedTasks= !empty($_SESSION["logeduser"]) ? $Tasks->allCompletedtasks($_SESSION["logeduser"]["id"]): header("Location: /practice_mvc/loginForm"); 
           $this->view("task.completedTasks", ["completedTasks"=>$completedTasks]);
         //   require_once "views/task/completedTasks.php";
        
       }

        
          public function updateTask(){
            $id=$_GET["id"];
          $this->model("taskmodel");
           $getTask=new taskmodel();
            $task=$getTask->getTask($id);
            $this->view("task.update", ["task"=>$task]);
            // require "views/task/update.php";

           
       }
          public function addUpdate(){
           $data=[
            "description"=>$_POST["description"],
            "content"=>$_POST["content"],
            "id"=>$_GET["id"]

           ];

        $this->model("taskmodel");

           $task=new taskmodel();
           $task->updateTask($data);

           header("Location: /practice_mvc/task/all");
           
       }
          public function deleteTask(){
            $id=$_GET["id"];
              $this->model("taskmodel");

             $task=new taskmodel();
             $task->softDeleteTask($id);
             
           header("Location: /practice_mvc/task/all");

       }
    }


?>