<?php 

//getting the URL path
$path = parse_url($_SERVER["REQUEST_URI"],PHP_URL_PATH);

// require "src/router.php";
//auto loader (check notes)
spl_autoload_register(function (string $class_name){
    //replace blackslash with /
    require "src/".str_replace("\\","/", $class_name).".php";
});

//namespace\classname (check notes to know why we are using namespaces)
$router = new Framework\Router;
$router->add("/{controller}/{action}");
$router->add("/{controller}/{id}/{action}");
$router->add("/home/index",["controller"=>"home","action"=>"index"]);
$router->add("/products",["controller"=>"products","action"=>"index"]);
$router->add("/",["controller"=>"home","action"=>"index"]);

$params = $router->match($path);
print_r($params);
if($params === false){
    exit("No route matched");
}

//split into ARRAY WITH "/" as delimiter
//[0] will be '' since starts with 
// $segments = explode("/",$path);

//get action var from GET super global
// $action = $_GET["action"]; this work when /index.php&controller="'&action=""
// $action = $segments[2];
$action = $params["action"];

//each controlelr have diffrent action methods
// $controller = $_GET["controller"];
// $controller = $segments[1];
//ucwords() -> capitalizes 1st letter
$controller = "App\Controllers\\".ucwords($params["controller"]);

// require "src/controllers/$controller.php";

// if( $controller === "products"){
//     $controller_object = new Products;

// }else if( $controller === "home"){
//     $controller_object = new Home;

// }
//eventhough the starting letter is lowercase php creates oject of that class
$controller_object = new $controller;


// if ($action === "index"){
//     $controller_object->index();
// } else if ($action === "show") {
//     $controller_object->show();
// }
$controller_object->$action();





//closing not required when ur file only has php