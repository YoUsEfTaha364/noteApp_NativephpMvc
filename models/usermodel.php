<?php

require_once "core/model.php";
      require_once "core/functions.php";
      require_once "core/database.php";
     class usermodel extends model{
         
       public function getAllusers(){
       
            $sql="select * from users";

             return $this->getall($sql);

     }
       public function userTasks($id){
       
            $sql="select * from tasks where user_id =$id";

             return $this->getall($sql);

     }
       public function getFirstuser(){
       
            $sql="select * from users";

            dd( $this->getone($sql));

     }

      public function insertUser($data){
        $sql="insert into users (name,email,password) values (:name,:email,:password)";
         return $this->insert($sql,$data);

      }
      public function addRememberToken($token,$email){
        $sql="update users 
             set rememberMe='$token' 
             where email='$email' ";

             $query=new DB();
            return $query->connect->query($sql);
         

      }
      public function getRememberToken($token){
        $sql="select * from users where rememberMe = '$token' ";

             $query=new DB();
            return  $data= $query->connect->query($sql)->fetchAll(PDO::FETCH_ASSOC);
            
      

      }
      public function deleteUser($id){
        $sql="delete from users where id=$id";
         return $this->delete($sql);

      }
    }


?>