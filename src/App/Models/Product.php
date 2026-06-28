<?php 
#shd be named a StudlyCaps
//methos as camelCase

namespace App\Models;

//since we are using autloader, when creating PDO it will try to check under App\Models\PDP.php 
// to stop that we need to include PDO in this namespace
use PDO;

class Product 
{
    public function getData(): array 
    {
        $dsn = "mysql:host=localhost;dbname=product_db;charset=utf8;port=3306";

        //we use PDO to connect to dbs, compatibile with 12+dbs(mysql,mongo etc), easy to switch btwn dbs
        $pdo = new PDO($dsn, "product_db_user","secret", [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION    
        ]);

        $stmt = $pdo->query("SELECT * FROM product");

        //to fetch the data in associative array
        //$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

        //printing array and objects
        // print_r($products);
    }
}
?>