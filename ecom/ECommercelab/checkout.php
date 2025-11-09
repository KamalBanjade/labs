<?php
session_start();
include('./includes/connect.php');

// Protected: Must be logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Calculate subtotal from session cart (in NPR, convert to paisa later)
$subtotal = 0;  // Assuming you have getCartTotal() or loop
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $subtotal += $item['product_price'] * $item['quantity'];
    }
}
if ($subtotal <= 0) {
    echo "<script>alert('Cart is empty'); window.location='cart.php';</script>";
    exit();
}
$amount_paisa = $subtotal * 100;  // Khalti uses paisa

// Unique order ID (e.g., user_id + timestamp)
$purchase_order_id = 'order_' . $_SESSION['user_id'] . '_' . time();
$purchase_order_name = 'SnapCart Order';

// Customer info from session or DB (fetch from users table)
$user_name = $_SESSION['user_name'] ?? 'Guest';
$user_email = '';  // Default
$stmt = $conn->prepare("SELECT user_email FROM users WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stmt->bind_result($user_email);
$stmt->fetch();
$stmt->close();

// Khalti Payload
$payload = [
    "return_url" => "http://localhost/SnapCart/payment_return.php",  // Your return handler (create next)
    "website_url" => "http://localhost/SnapCart/",
    "amount" => $amount_paisa,
    "purchase_order_id" => $purchase_order_id,
    "purchase_order_name" => $purchase_order_name,
    "customer_info" => [
        "name" => $user_name,
        "email" => $user_email,
        "phone" => "9800000000"  // Optional
    ],
    "amount_breakdown" => [
        [
            "label" => "Cart Subtotal",
            "amount" => $amount_paisa
        ]
    ],
    "product_details" => [
        [
            "identity" => $purchase_order_id,
            "name" => $purchase_order_name,
            "total_price" => $amount_paisa,
            "quantity" => 1,
            "unit_price" => $amount_paisa
        ]
    ]
];

// Initiate Khalti Payment (server-side cURL)
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => 'https://a.khalti.com/api/v2/epayment/initiate/',  // Test URL (use live for production: https://khalti.com/api/v2/epayment/initiate/)
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_HTTPHEADER => [
        'Authorization: Key d7e52ba6567648e69a1ebafde314dc50',  // REPLACE with your TEST secret key
        'Content-Type: application/json',
    ],
]);

$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

if ($err) {
    echo "<script>alert('cURL Error: $err'); window.location='cart.php';</script>";
    exit();
}

$data = json_decode($response, true);
if (isset($data['payment_url']) && isset($data['pidx'])) {
    // Success: Redirect to Khalti payment page
    // Optionally save pidx to DB for verification
    // e.g., insert into orders table: order_id=$purchase_order_id, pidx=$data['pidx'], user_id, amount, status='pending'
    header("Location: " . $data['payment_url']);
    exit();
} else {
    // Error from Khalti
    $error_msg = $data['detail'] ?? 'Payment initiation failed';
    echo "<script>alert('Khalti Error: $error_msg'); window.location='cart.php';</script>";
    exit();
}
?>