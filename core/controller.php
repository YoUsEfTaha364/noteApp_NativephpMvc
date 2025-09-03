<?php
  
   require_once "functions.php";
  // session_start();
  class controller{
    
   
   public function view($path,$data=[]) {

       $getAsarray=explode(".",$path);
       $newPath=implode("/",$getAsarray);

        $file="views/" . $newPath . ".php";

        if(file_exists($file)){
           extract($data);
           require $file;
        }else{
          echo " view not found";
        }

     
    }

      public function model($modelName){
           $model="models/" . $modelName . ".php";
           
          if(file_exists($model)){
           
             require_once $model;
             
             
          }else{
            echo "no such file";
          }
      }
      

       
    
   }

       
    
   



      
    

  
  



?>