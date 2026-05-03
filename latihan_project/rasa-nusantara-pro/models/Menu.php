<?php 
function getAllMenu($conn) { 
   $sql = "SELECT * FROM menus"; 
   return mysqli_query($conn, $sql); 
} 
