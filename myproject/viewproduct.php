<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Product Details</h1>
    
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "Product Name: " . htmlspecialchars($_POST['product_name']) . "<br>";
        echo "Category: " . htmlspecialchars($_POST['category']) . "<br>";
        echo "Price: " . htmlspecialchars($_POST['price']) . "<br>";
        echo "Stock Quantity: " . htmlspecialchars($_POST['stock_quantity']) . "<br>";
        echo "Expiration Date: " . htmlspecialchars($_POST['expiration_date']) . "<br>";
        echo "Status: " . htmlspecialchars($_POST['status']) . "<br>";
    }
    ?>
    
</body>
</html>