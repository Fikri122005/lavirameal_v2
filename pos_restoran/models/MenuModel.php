<?php 
function get_all_menu($conn) { 
   return mysqli_query($conn, "SELECT * FROM menus"); 
} ?> 
