<?php
session_start();
require 'db_connection.php'; // Assuming this file connects and sets up $conn

// Initialize response array
$response = array('status' => 'error', 'message' => 'An unknown error occurred.');

// ⭐️ CRUCIAL FIX: Read the raw JSON input from the fetch request ⭐️
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true); 

// Check if the email session variable is set (user logged in)
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];

    // Add products into the cart table
    // Check for required item parameters in the $data array
    if (
        $data &&
        isset($data['pid']) && 
        isset($data['pname']) && 
        isset($data['pprice']) && 
        isset($data['pimage']) && 
        isset($data['pcode'])
    ) {
        $pid = $data['pid'];
        $pname = $data['pname'];
        // Ensure price is correctly cast to a number
        $pprice = floatval($data['pprice']); 
        $pimage = $data['pimage'];
        $pcode = $data['pcode'];
        $pqty = 1; // Default quantity

        $total_price = $pprice * $pqty;

        // Check if item already exists in the cart for this user
        $stmt = $conn->prepare('SELECT itemName FROM cart WHERE itemName=? AND email=?');
        $stmt->bind_param('ss', $pname, $email);
        $stmt->execute();
        $res = $stmt->get_result();
        $r = $res->fetch_assoc();
        $code = $r['itemName'] ?? '';
        $stmt->close(); // Close the SELECT statement

        if (!$code) {
            // Item does not exist, insert it
            $query = $conn->prepare('INSERT INTO cart (itemName, price, image, quantity, total_price, catName, email) VALUES (?, ?, ?, ?, ?, ?, ?)');
            // 'sdsisss' -> string, decimal, string, integer, string, string, string (matching the cart table structure)
            $query->bind_param('sdsisss', $pname, $pprice, $pimage, $pqty, $total_price, $pcode, $email);
            
            if ($query->execute()) {
                $response['status'] = 'success';
                $response['message'] = 'Item added to your cart!';
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Database error during insert: ' . $conn->error;
            }
            $query->close(); // Close the INSERT statement
        } else {
            // Item exists, inform the user
            $response['status'] = 'info';
            $response['message'] = 'Item already exists in your cart.';
        }
    } else {
        // Data missing from JSON payload
        $response['status'] = 'error';
        $response['message'] = 'Required product data missing from request.';
    }

} else {
    // User is not logged in
    $response['status'] = 'error';
    $response['message'] = 'You must be logged in to add items to the cart.';
}

// Send JSON response header and output the JSON
header('Content-Type: application/json');
echo json_encode($response);

// Close connection
if (isset($conn)) {
    $conn->close();
}
?>