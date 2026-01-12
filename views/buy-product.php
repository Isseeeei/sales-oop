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
    <title>Buy Product</title>

    <!-- bootstrap cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- fontawesome cdn -->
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

    <div class="container d-flex justify-content-center">
        <div class="w-50">

            <h1 class="text-center text-success fw-bold mb-5">
                <i class="fa-solid fa-cash-register"></i>
                Buy Product
            </h1>

            <form action="../actions/payment.php" method="post">

                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                <div class="mb-4">
                    <label class="form-label text-secondary">Product Name</label>
                    <h2 class="fw-bold"><?= $product['product_name'] ?></h2>
                </div>

                <div class="row mb-4">
                    <div class="col">
                        <label class="form-label text-secondary">Price</label>
                        <h2 class="fw-bold">$ <?= $product['price'] ?></h2>
                    </div>
                    <div class="col">
                        <label class="form-label text-secondary">Stocks Left</label>
                        <h2 class="fw-bold"><?= $product['quantity'] ?></h2>
                    </div>
                </div>

                <div class="mb-5">
                    <label for="buy_quantity" class="form-label text-secondary">Buy Quantity</label>
                    <input type="number" name="buy_quantity" id="buy_quantity"
                        class="form-control form-control-lg text-center fw-bold w-50" required min="1"
                        max="<?= $product['quantity'] ?>">
                </div>

                <button type="submit" name="btn_pay" class="btn btn-success w-100 py-2 fw-bold">Pay</button>
            </form>
        </div>
    </div>

</body>

</html>