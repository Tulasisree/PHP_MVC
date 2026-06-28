<?php

namespace Framework;

class Router
{
    private array $routes = [];

    public function add(string $path, array $params=[]): void{
        $this->routes[] = [
            "path" => $path,
            "params" => $params
        ];
    }

    public function match(string $path): array|bool {

        $path = trim($path,"/");
        foreach($this->routes as $route){
            //regex shd be inside // or ## or check on internet (check notes for regex)
            //matches Array
            // (
            //     [0] => /products/show
            //     [controller] => products
            //     [1] => products
            //     [action] => show
            //     [2] => show
            // )
            // $pattern = "#^/(?<controller>[a-z]+)/(?<action>[a-z]+)$#";
            $pattern = $this->getPatternFromRoutePath($route["path"]);

            echo $pattern,"\n";

            if (preg_match($pattern,$path,$matches)) {
                //removes all elemts in arrays with key not a string
                // Array
                // (
                //     [controller] => products
                //     [action] => show
                // )
                $matches = array_filter($matches,"is_string",ARRAY_FILTER_USE_KEY);

                //if the routing table has params we will merge it with the current matches array
                $matches = array_merge($matches,$route["params"]);
                return $matches;
                // print_r($matches);
                // exit("MATCH");
            }
        }

        // foreach($this->routes as $route) {
        //     if($route["path"]===$path) {
        //         return $route["params"];
        //     }
        // }
        return false;
    }

    private function getPatternFromRoutePath(string $route_path): string{
        $route_path = trim($route_path,"/");
        $segments = explode("/",$route_path);

        $segments = array_map(function(string $segment):string{
            //{controller}/{action}
            // matches will have conroller and action since they match the pattern
            if(preg_match("#^\{([a-z][a-z0-9]*)\}$#", $segment, $matches)){
                // will make "(?<controller>[a-z]+)", "(?<action>[a-z]+)"
                // $segment = "(?<".$matches[1].">[a-z]+)";
                //the boave doesnt work for numbers
                $segment = "(?<".$matches[1].">[^/]*)";
            }
            return $segment;
        },$segments);

        //join segments with "/" character
        //(?<controller>[a-z]+)/(?<action>[a-z]+)
        $pattern = "#^".implode("/",$segments)."$#";
        return $pattern;
    }
}