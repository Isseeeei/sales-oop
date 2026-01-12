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
    <title>Payment</title>

    <!-- bootstrap cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- fontawesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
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

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="text-center mb-4">
                    <h1 class="text-success fw-bold display-5">
                        <i class="fa-solid fa-hand-holding-dollar"></i> Payment
                    </h1>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">

                        <form action="../actions/payment-action.php" method="post">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                            <div class="mb-3">
                                <label class="form-label text-secondary small">Product Name</label>
                                <h2 class="fw-bold"><?= htmlspecialchars($product['product_name']) ?></h2>
                            </div>

                            <div class="row mb-4">
                                <div class="col-6">
                                    <label class="form-label text-secondary small">Total Price</label>
                                    <h2 class="fw-bold">
                                        $ <span id="price-display"><?= $product['price'] ?></span>
                                    </h2>
                                </div>
                                <div class="col-6">
                                    <label class="form-label text-secondary small">Buy Quantity <span class="text-danger">*</span></label>
                                    <input type="number" name="buy_quantity" id="buy_quantity" 
                                           class="form-control fw-bold text-center" required 
                                           min="1" max="<?= $product['quantity'] ?>">
                                    <div class="text-danger small mt-1">
                                        Maximum of <?= $product['quantity'] ?>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-secondary small">Payment</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-0 fw-bold">$</span>
                                    <input type="number" name="payment" class="form-control" required min="1">
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg fw-bold">Pay</button>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>