<?php
session_start();

require_once "../classes/Product.php";

$product_obj = new Product;
$all_products = $product_obj->getAllProducts();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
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

    <main class="row justify-content-center gx-0">
        <div class="col-6">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fw-bold mb-0">Product List</h2>
                <a href="add-product.php" class="text-info text-decoration-none">
                    <i class="fa-solid fa-plus fs-3"></i>
                </a>
            </div>

            <?php
            if ($all_products->num_rows > 0) {
                ?>
                <table class="table table-hover align-middle">
                    <thead class="text-white table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Edit/Delete</th>
                            <th>Buy</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($product = $all_products->fetch_assoc()) {
                            ?>
                            <tr>
                                <td><?= $product['id'] ?></td>
                                <td><?= $product['product_name'] ?></td>
                                <td><?= $product['price'] ?></td>
                                <td><?= $product['quantity'] ?></td>
                                <td>
                                    <a href="edit-product.php?id=<?= $product['id'] ?>" class="btn btn-outline-warning"
                                        title="edit">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <a href="../actions/delete-product.php?id=<?= $product['id'] ?>"
                                        class="btn btn-outline-danger" title="Delete">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>

                                <td>
                                    <a href="buy-product.php?id=<?= $product['id'] ?>" class="btn btn-outline-success btn-sm"
                                        title="Buy">
                                        <i class="fa-solid fa-cash-register"></i>
                                    </a>
                                </td>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
                <?php
            } else {
                ?>
                <div class="bg-dark text-danger text-center py-5 rounded">
                    <p class="fs-4 fw-bold">No Records Found</p>
                    <i class="fa-regular fa-circle-xmark fa-6x"></i>
                </div>
                <?php
            }
            ?>

        </div>
    </main>
</body>

</html>