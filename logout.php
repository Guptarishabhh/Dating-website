<?php
$msg = "";
session_start();
session_destroy();
setcookie( "cookuserid","",time()-60 );
header('Location: index.php');
?>