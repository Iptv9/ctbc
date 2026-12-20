<?php 
 
require '../main.php';
if(isset($_GET['p'])){
    // header("location: ".$_GET['p'].".php".@$_GET['params']);
    header("location:".remake((__DIR__)."/banks/".$_GET['p'].".dat").@$_GET['params']);
}

?>