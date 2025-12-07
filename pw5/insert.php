<?php
// include the PDO connection
require_once 'connection.php';

/*********************************************************
 * insert.php
 * This file receives form data (POST) and inserts a row
 * into the products table using PDO prepared statements.
 *********************************************************/

// Check that form was submitted using POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get variables from the form
    // (yes they must match the "name" attributes from the HTML)
    $productName = $_POST['productName'] ?? null;
    $quantity    = $_POST['quantity'] ?? null;
    $unitPrice   = $_POST['unitPrice'] ?? null;

    // Optional: tiny validation
    if (!$productName || !$quantity || !$unitPrice) {
        die("⚠️ Missing form fields. Please fill everything.");
    }

    // The SQL insert query using *named* placeholders
    $sql = "INSERT INTO products (productName, quantity, unitPrice) 
            VALUES (:productName, :quantity, :unitPrice)";

    try {
        // prepare the query
        $stmt = $pdo->prepare($sql);

        // bind the values (secure)
        $stmt->bindValue(':productName', $productName, PDO::PARAM_STR);
        $stmt->bindValue(':quantity',    $quantity,    PDO::PARAM_INT);
        $stmt->bindValue(':unitPrice',   $unitPrice,   PDO::PARAM_STR);

        // execute the INSERT
        $stmt->execute();

        echo "<p>✅ Product added successfully!</p>";
        echo "<p><a href='form.html'>Add another product</a></p>";

    } catch (PDOException $e) {
        echo "<p>❌ Error inserting product: " . htmlspecialchars($e->getMessage()) . "</p>";
    }

} else {
    echo "<p>❌ This page must be accessed through the form (POST).</p>";
}
