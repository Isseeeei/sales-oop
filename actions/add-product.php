<?php
include "../classes/Product.php";

if(isset($_POST['btn_add']))
    {
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $product = new Product;

    $product->addProduct($product_name, $price, $quantity);
    }
?>