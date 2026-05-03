<?php 
class Database { 
   private $host = "localhost"; 
   private $db_name = "lavira"; 
   private $username = "root"; 
   private $password = ""; 
   public $conn; 
 
   public function getConnection() { 
       $this- = null; 
       try { 
           $this- = new PDO("mysql:host=" . $this- . ";dbname=" . $this-, $this-, $this-
           $this-, PDO::ERRMODE_EXCEPTION); 
       } catch(PDOException $exception) { 
           echo "Connection error: " . $exception-
       } 
       return $this-
   } 
} 
?> 
