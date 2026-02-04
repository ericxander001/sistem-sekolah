<?php
namespace App\Core;

class Router
{

 public function run()
 
{
    echo 'Router is running';
}
    $pattern = str_replace(
        '{id}',
        '([0-9]+)'
        $route['uri']
    );
   $pattern= '#^' . $pattern . '$#';
   if(preg_match($pattern, $uri, $matches))
    require_once './app/controllers/'
   $controllerClass ='App\\controlles\\' . $route['controller']

  ( [$controller, $function],$matches);
 
  }



?>  