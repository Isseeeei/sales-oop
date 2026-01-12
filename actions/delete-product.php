<?php
include "../classes/Product.php";

$product = new Product;


if(isset($_GET['id'])){
    $product_id = $_GET['id'];
    
    
    $product->deleteProduct($product_id);
}
?>