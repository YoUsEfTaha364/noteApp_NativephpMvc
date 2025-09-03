<?PHP
 
    require_once "functions.php";
  
require_once __DIR__ . '/database.php';
    class model extends DB {
      
         public function query($sql,$data=[]){
           
           $stm= $this->connect->prepare($sql)->execute($data);
           return  $stm;
        }
          public function insert($sql,$data=[]){

             $stm=$this->query( $sql,$data);

             return $stm;

          }
  public function getAll($sql, $data = []) {
    
        
       return   $this->connect->query($sql)->fetchAll(pdo::FETCH_ASSOC);
        //  ->fetchAll(PDO::FETCH_ASSOC);
    }

          protected function getone($sql, $data = []) {
           $data=$this->connect->query($sql)->fetch(PDO::FETCH_ASSOC);
           return $data;
       }
          public function delete($sql, $data = []) {
            
          $stm=$this->connect->query($sql);
           
           return $stm;
       }
          public function update($sql, $data = []) {
            
          $stm=$this->connect->query($sql);
           
           return $stm;
       }

      

   }



?>