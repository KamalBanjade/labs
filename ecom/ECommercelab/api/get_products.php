<?php
// api/get_products.php
include('../includes/connect.php');  // Adjust path if needed (from api to includes)
header('Content-Type: application/json');  // Tell browser it's JSON

$products = [];
$select_query = "SELECT * FROM `products` ORDER BY RAND() LIMIT 9";  // Fetch 9 random
$result = mysqli_query($conn, $select_query);

if (!$result) {
    echo json_encode(['error' => 'DB query failed']);  // Error handling
    exit;
}

while ($row = mysqli_fetch_assoc($result)) {
    $products[] = [
        'id' => $row['product_id'],
        'title' => htmlspecialchars($row['product_title']),
        'desc' => htmlspecialchars($row['product_description']),
        'image' => $row['product_image1'],
        'price' => number_format($row['product_price'], 2)
    ];
}

echo json_encode($products);  // Output JSON
?>