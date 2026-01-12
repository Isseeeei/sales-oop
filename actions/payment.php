<?php
session_start();
include "../classes/Product.php";

$product_obj = new Product;

if(isset($_POST['btn_pay']) || isset($_POST['product_id'])){
    $product_id = $_POST['product_id'];
    $buy_quantity = $_POST['buy_quantity'];
    $payment = $_POST['payment'];

    $product_obj->payProduct($product_id, $buy_quantity, $payment);
}
?>