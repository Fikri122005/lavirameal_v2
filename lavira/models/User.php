<?php 
class User { 
   private $conn; 
   private $table = "users"; 
   public function __construct($db) { 
       $this- = $db; 
   } 
   public function getAll() { 
       $query = "SELECT * FROM " . $this-
       $stmt = $this-
       $stmt-
       return $stmt; 
   } 
} 
?> 
