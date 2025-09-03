<?php

   require_once "functions.php";
     class DB{
      public $connect;

       public function __construct(){
         $this->pdo();
       }
       public function pdo() {
        try{
         $str="mysql:host=localhost;dbname=mvc";
         $conn=new pdo($str,"root","");

         $this->connect=$conn;
        } catch (PDOException $e) {
            die("DB Connection failed: " . $e->getMessage());
        }
       
       }

       
     }



?>