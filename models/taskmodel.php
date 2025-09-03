<?php
  
  require_once "core/model.php";
   require_once "core/functions.php";
   require_once "core/database.php";
  class taskmodel extends model  {
        
        public function insertTask($task){

          $sql="insert into tasks (description,content,user_id) values (:description,:content,:user_id)";
         return $this->insert($sql,$task);
        }
        public function allTasks($id){
           
          $sql="select * from tasks
           where user_id=$id AND deleted is null ";
            $tasks= $this->getAll($sql);
            return $tasks;
        }
        public function allCompletedtasks($id){
           
          $sql="select * from tasks
           where user_id=$id AND deleted is not null ";
            $tasks= $this->getAll($sql);
            return $tasks;
        }
        public function getTask($id){
           
          $sql="select * from tasks where id=$id";
            $task= $this->getone($sql);
            return $task;
        }
        public function updateTask($data){
           
          $sql="update tasks 
          set description='{$data['description']}',content='{$data['content']}'
          where id={$data['id']}";
            $update= $this->update($sql);
           
        }
        public function softDeleteTask($id){
           
          $sql="update  tasks 
              set deleted= 1
              where id=$id";
          $query=new DB();
       return   $delete= $query->connect->query($sql);
            
           
        }
     
  }





?>