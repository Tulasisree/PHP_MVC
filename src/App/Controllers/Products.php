<?php

namespace App\Controllers;

use App\Models\Product;

class Products
{
    //actions
    public function index(){
        //we are using \ to let php know to start searcing from the root
        // otherwise it will add the ucrrent namepsace and autoloader with have  App\Controllers\App\Models\Product
        // $model = new \App\Models\Product;
        
        //other alternative is to "use"
        $model = new Product;

        $products = $model->getData();

        require "views/products_index.php";
    }

    public function show(){
        require "views/products_show.php";
    }
}