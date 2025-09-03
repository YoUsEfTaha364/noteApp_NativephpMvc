<?php

 require_once __DIR__ .  "/core/router.php";
 require_once __DIR__ .  "/core/controller.php";
 require_once __DIR__ .  "/core/functions.php";

  
  $route =new Router();

   $route->Run();
     

?>