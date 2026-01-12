<?php
include "../classes/Product.php";

if(isset($_POST['btn_edit'])){
    $id = $_POST['id'];
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $product = new Product;
    
    $product->updateProduct($id, $product_name, $price, $quantity);
}
?>