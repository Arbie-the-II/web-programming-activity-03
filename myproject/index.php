<?php

$product_name = $category = $price = $stock_quantity = $expiration_date = $status = "";
$product_name_error = $category_error = $price_error = $stock_quantity_error = $expiration_date_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = trim($_POST["product_name"]);
    if (empty($product_name)) {
        $product_name_error = "Product name is required.";
    } else {
        $product_name = htmlspecialchars($product_name);
    }

    $category = trim($_POST["category"]);
    if (empty($category)) {
        $category_error = "Category is required.";
    } else {
        $category = htmlspecialchars($category);
    }

    $price = trim($_POST["price"]);
    if (empty($price)) {
        $price_error = "Price is required.";
    } elseif (!is_numeric($price) || $price <= 0) {
        $price_error = "Price must be a number greater than zero.";
    } else {
        $price = htmlspecialchars($price);
    }

    $stock_quantity = trim($_POST["stock_quantity"]);
    if (empty($stock_quantity)) {
        $stock_quantity_error = "Stock quantity is required.";
    } elseif (!is_numeric($stock_quantity) || $stock_quantity < 0) {
        $stock_quantity_error = "Stock quantity must be a non-negative number.";
    } else {
        $stock_quantity = htmlspecialchars($stock_quantity);
    }

    $expiration_date = trim($_POST["expiration_date"]);
    if (empty($expiration_date)) {
        $expiration_date_error = "Expiration date is required.";
    } elseif (strtotime($expiration_date) < strtotime(date("Y-m-d"))) {
        $expiration_date_error = "Expiration date can't be in the past.";
    } else {
        $expiration_date = htmlspecialchars($expiration_date);
    }
    
    if (!isset($_POST['status'])) {
        $status_error = "Status is required.";
    } else {
        $status = htmlspecialchars($_POST["status"]);
    }

    if (empty($product_name_error) && empty($category_error) && empty($price_error) && empty($stock_quantity_error) && empty($expiration_date_error) && empty($status_error)) {
        header("location: redirect.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WD123 - Activity 3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h1>Product Information</h1>
        <!-- When using method get, form data will be visible in the URL bar.
             When using method post, form data will NOT be visible in the URL bar. -->
        <form action="" method="post">
            
            <label for="product_name">Product Name:</label><br>
            <input type="text" name="product_name" value="<?php echo htmlspecialchars($product_name); ?>"><span class="error-message"><?php echo $product_name_error;?></span><br><br>

            <label for="category">Category:</label><br>
            <select name="category">
                <option value="" <?php if ($category == "") echo "selected"; ?>>-- Select Category --</option>
                <option value="Category A" <?php if ($category == "Category A") echo "selected"; ?>>Category A</option>
                <option value="Category B" <?php if ($category == "Category B") echo "selected"; ?>>Category B</option>
                <option value="Category C" <?php if ($category == "Category C") echo "selected"; ?>>Category C</option>
                <option value="Category D" <?php if ($category == "Category D") echo "selected"; ?>>Category D</option>
            </select><span class="error-message"><?php echo $category_error;?></span><br><br>

            <label for="price">Price:</label><br>
            <input type="number" name="price" step="0.01" value="<?php echo htmlspecialchars($price); ?>"><span class="error-message"><?php echo $price_error;?></span><br><br>

            <label for="stock_quantity">Stock Quantity:</label><br>
            <input type="number" name="stock_quantity" min="0" value="<?php echo htmlspecialchars($stock_quantity); ?>"><span class="error-message"><?php echo $stock_quantity_error;?></span><br><br>

            <label for="expiration_date">Expiration Date:</label><br>
            <input type="date" name="expiration_date" value="<?php echo htmlspecialchars($expiration_date); ?>"><span class="error-message"><?php echo $expiration_date_error;?></span><br><br>

            <label>Status: </label> <span class="error-message"><?php echo $status_error;?></span><br>
            <input type="radio" name="status" value="active" <?php if ($status == "active") echo 'checked'; ?>> Active<br>
            <input type="radio" name="status" value="inactive" <?php if ($status == "inactive") echo 'checked'; ?>> Inactive<br><br>
            <input type="submit" value="Save Product">

        </form>
    </div>
</body>
</html>