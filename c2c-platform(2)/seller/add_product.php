<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $seller_id = $_SESSION['seller_id'];
    $product_name = trim($_POST['product_name']);
    $category = trim($_POST['category']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);
    $stock_quantity = trim($_POST['stock_quantity']);

    $image_name = "";

    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_path = "../uploads/products/" . $image_name;

        move_uploaded_file($_FILES['image']['tmp_name'], $target_path);
    }

    $sql = "INSERT INTO products 
            (seller_id, product_name, category, price, description, image, stock_quantity)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "issdssi",
        $seller_id,
        $product_name,
        $category,
        $price,
        $description,
        $image_name,
        $stock_quantity
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Product added successfully.";
    } else {
        $message = "Failed to add product.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-page">

    <aside class="seller-sidebar">
        <h2>C2C Seller</h2>

        <a href="seller_dashboard.php">Dashboard</a>
        <a href="add_product.php" class="active">Add Product</a>
        <a href="my_products.php">My Products</a>
        <a href="seller_logout.php">Logout</a>
    </aside>

    <main class="dashboard-content">
        <h1>Add Product</h1>
        <p>List an item you want to sell on the marketplace.</p>

        <?php if (!empty($message)): ?>
            <div class="dashboard-message">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST" enctype="multipart/form-data">

                <label>Product Name</label>
                <input type="text" name="product_name" required>

                <label>Category</label>
                <select name="category" required>
                    <option value="">Select category</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Food">Food</option>
                    <option value="Clothing">Clothing</option>
                    <option value="Services">Services</option>
                    <option value="Other">Other</option>
                </select>

                <label>Price</label>
                <input type="number" step="0.01" name="price" required>

                <label>Stock Quantity</label>
                <input type="number" name="stock_quantity" value="1" required>

                <label>Description</label>
                <textarea name="description" rows="5"></textarea>

                <label>Product Image</label>
                <input type="file" name="image" accept="image/*">

                <button type="submit">Add Product</button>

            </form>
        </div>
    </main>

</div>

</body>
</html>