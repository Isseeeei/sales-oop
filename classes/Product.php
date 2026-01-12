<?php
require_once 'Database.php';

class Product extends Database 
{
    // CREATE
    public function addProduct($product_name, $price, $quantity)
    {
        $sql = "INSERT INTO products (product_name, price, quantity) 
                VALUES ('$product_name', '$price', '$quantity')";

        if ($this->conn->query($sql))
        {
            header('location: ../views/dashboard.php'); 
            exit;                                    
        }
        else
        {
            die('Error adding the product: ' . $this->conn->error);
        }
    }

    //  READ ALL 
    public function getAllProducts()
    {
        $sql = "SELECT * FROM products";

        if($result = $this->conn->query($sql))
        {
            return $result;
        }
        else
        {
            die('Error retrieving products: ' . $this->conn->error);
        }
    }

    // read specific
    public function getProduct($id) 
    {
        $sql = "SELECT * FROM products WHERE id = $id";

        if($result = $this->conn->query($sql))
        {
            return $result->fetch_assoc(); 
        }
        else
        {
            die('Error retrieving product: ' . $this->conn->error);
        }
    }

    // UPDATE 
    public function updateProduct($id, $product_name, $price, $quantity)
    {
        $sql = "UPDATE products
                SET product_name = '$product_name',
                    price = '$price',
                    quantity = '$quantity'
                WHERE id = $id";

        if($this->conn->query($sql))
        {
            header('location: ../views/dashboard.php');
            exit;
        }
        else
        {
            die('Error updating product: ' . $this->conn->error);
        }
    }

    // DELETE 
    public function deleteProduct($id)
    {
        $sql = "DELETE FROM products WHERE id = $id";

        if($this->conn->query($sql))
        {
            header('location: ../views/dashboard.php');
            exit;
        }
        else
        {
            die('Error deleting product: ' . $this->conn->error);
        }
    }

    // payment
    public function payProduct($product_id, $buy_quantity, $payment)
     {

        $sql = "SELECT price, quantity FROM products WHERE id = $product_id";
        $result = $this->conn->query($sql);
        $product = $result->fetch_assoc();

        $price = $product['price'];
        $stock = $product['quantity'];

        // clculate
        $total_price = $price * $buy_quantity;

        // check
        if ($payment >= $total_price) {
            $new_stock = $stock - $buy_quantity;
            
            // update
            $sql_update = "UPDATE products SET quantity = $new_stock WHERE id = $product_id";

            if ($this->conn->query($sql_update)) {
                // success
                header("location: ../views/dashboard.php");
                exit;
            } else {
                die("Error updating stock: " . $this->conn->error);
            }

        } else {
            echo "<div class='alert alert-danger text-center w-50 mx-auto mt-5'>
                    <h3>Payment Insufficient!</h3>
                    <p>Total Price: $$total_price</p>
                    <p>You Paid: $$payment</p>
                    <p>Short: $" . ($total_price - $payment) . "</p>
                    <a href='javascript:history.back()' class='btn btn-secondary'>Go Back</a>
                  </div>";
            exit;
        }
    }
}
?>