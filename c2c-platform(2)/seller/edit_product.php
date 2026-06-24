<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: my_products.php");
    exit();
}

$product_id = $_GET['id'];
$seller_id = $_SESSION['seller_id'];

$sql = "SELECT * FROM products
        WHERE product_id = ?
        AND seller_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $product_id, $seller_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: my_products.php");
    exit();
}

$product = mysqli_fetch_assoc($result);

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = trim($_POST['product_name']);
    $category = trim($_POST['category']);
    $price = $_POST['price'];
    $description = trim($_POST['description']);
    $stock_quantity = $_POST['stock_quantity'];

    $image_name = $product['image'];

    if (!empty($_FILES['image']['name'])) {

        $image_name = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../uploads/products/" . $image_name
        );
    }

    $update_sql = "UPDATE products
                   SET
                        product_name = ?,
                        category = ?,
                        price = ?,
                        description = ?,
                        image = ?,
                        stock_quantity = ?
                   WHERE product_id = ?
                   AND seller_id = ?";

    $update_stmt = mysqli_prepare($conn, $update_sql);

    mysqli_stmt_bind_param(
        $update_stmt,
        "ssdssiii",
        $product_name,
        $category,
        $price,
        $description,
        $image_name,
        $stock_quantity,
        $product_id,
        $seller_id
    );

    if (mysqli_stmt_execute($update_stmt)) {

        header("Location: my_products.php");
        exit();

    } else {

        $message = "Failed to update product.";

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-page">

    <aside class="seller-sidebar">
        <h2>C2C Seller</h2>

        <a href="seller_dashboard.php">Dashboard</a>
        <a href="add_product.php">Add Product</a>
        <a href="my_products.php" class="active">My Products</a>
        <a href="seller_logout.php">Logout</a>
    </aside>

    <main class="dashboard-content">

        <h1>Edit Product</h1>

        <?php if(!empty($message)): ?>
            <div class="dashboard-message">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="form-card">

            <form method="POST" enctype="multipart/form-data">

                <label>Product Name</label>
                <input
                    type="text"
                    name="product_name"
                    value="<?php echo htmlspecialchars($product['product_name']); ?>"
                    required
                >

                <label>Category</label>

                <select name="category" required>

                    <option value="Electronics"
                        <?php if($product['category']=="Electronics") echo "selected"; ?>>
                        Electronics
                    </option>

                    <option value="Food"
                        <?php if($product['category']=="Food") echo "selected"; ?>>
                        Food
                    </option>

                    <option value="Clothing"
                        <?php if($product['category']=="Clothing") echo "selected"; ?>>
                        Clothing
                    </option>

                    <option value="Services"
                        <?php if($product['category']=="Services") echo "selected"; ?>>
                        Services
                    </option>

                    <option value="Other"
                        <?php if($product['category']=="Other") echo "selected"; ?>>
                        Other
                    </option>

                </select>

                <label>Price</label>
                <input
                    type="number"
                    step="0.01"
                    name="price"
                    value="<?php echo $product['price']; ?>"
                    required
                >

                <label>Stock Quantity</label>
                <input
                    type="number"
                    name="stock_quantity"
                    value="<?php echo $product['stock_quantity']; ?>"
                    required
                >

                <label>Description</label>

                <textarea
                    name="description"
                    rows="5"
                ><?php echo htmlspecialchars($product['description']); ?></textarea>

                <label>Replace Product Image</label>
                <input type="file" name="image">

                <button type="submit">
                    Save Changes
                </button>

            </form>

        </div>

    </main>

</div>

</body>
</html>