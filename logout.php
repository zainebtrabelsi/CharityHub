<?php
session_start();         
session_unset();           // On vide toutes les variables de session
session_destroy();       
header("Location: index.html"); 
exit();
?>