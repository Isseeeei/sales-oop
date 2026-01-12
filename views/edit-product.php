<?php
session_start();

require_once "../classes/Product.php";

$product_obj = new Product;
$product = $product_obj->getProduct($_GET['id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand navbar-light bg-white shadow-sm" style="margin-bottom: 80px;">
        <div class="container">

            <div class="d-flex align-items-start">
                <a href="dashboard.php" class="text-dark text-decoration-none">
                    <i class="fa-solid fa-house fs-4"></i>
                </a>

            </div>

            <div class="d-flex align-items-center">
                <span class="fw-bold text-secondary">
                    Welcome, <?= htmlspecialchars($_SESSION['username']) ?>
                </span>
            </div>

            <div class="d-flex align-items-end">
                <form action="../actions/logout.php" method="post" class="d-flex me-3">
                    <button type="submit" class="bg-transparent border-0 p-0">
                        <i class="fa-solid fa-user-xmark text-danger fs-4"></i>
                    </button>
                </form>
            </div>

        </div>
    </nav>

    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="w-50">

            <h1 class="text-center text-warning fw-bold mb-4">
                <i class="fa-solid fa-pen-to-square"></i>
                Edit Product
            </h1>

            <form action="../actions/edit-product.php" method="post">

                <input type="hidden" name="id" value="<?= $product['id'] ?>">

                <div class="mb-3">
                    <label for="product_name" class="form-label">Product Name</label>
                    <input type="text" name="product_name" id="product_name" class="form-control w-100"
                        value="<?= $product['product_name'] ?>" required>
                </div>

                <div class="row mb-3">
                    <div class="col">
                        <label for="price" class="form-label">Price</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="price" id="price" class="form-control"
                                value="<?= $product['price'] ?>" required>
                        </div>
                    </div>

                    <div class="col">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" name="quantity" id="quantity" class="form-control"
                            value="<?= $product['quantity'] ?>" required>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" name="btn_edit" class="btn btn-warning w-100">Edit</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>