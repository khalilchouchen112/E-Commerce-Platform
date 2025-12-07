<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'shop_tn');

// Site configuration
define('SITE_NAME', 'Shop.tn');
define('SITE_URL', 'http://localhost/shop-tn');
define('UPLOAD_DIR', $_SERVER['DOCUMENT_ROOT'] . '/shop-tn/uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connect to database
function connectDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset to utf8
    $conn->set_charset("utf8");
    
    return $conn;
}

// Function to sanitize user input
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to generate slug from string
function generateSlug($string) {
    $string = preg_replace('/[^a-zA-Z0-9\s]/', '', $string);
    $string = strtolower($string);
    $string = str_replace(' ', '-', $string);
    return $string;
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to check if user is admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Function to check if user is seller
function isSeller() {
    return isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'seller' || $_SESSION['user_role'] === 'admin');
}

// Function to redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Function to display error message
function displayError($message) {
    return "<div class='alert alert-danger'>$message</div>";
}

// Function to display success message
function displaySuccess($message) {
    return "<div class='alert alert-success'>$message</div>";
}

// Function to get cart ID
function getCartId() {
    if (isLoggedIn()) {
        $userId = $_SESSION['user_id'];
        $conn = connectDB();
        
        // Check if user has a cart
        $stmt = $conn->prepare("SELECT id FROM cart WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['id'];
        } else {
            // Create new cart for user
            $stmt = $conn->prepare("INSERT INTO cart (user_id) VALUES (?)");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            return $conn->insert_id;
        }
    } else {
        // For non-logged in users, use session ID
        $sessionId = session_id();
        $conn = connectDB();
        
        // Check if session has a cart
        $stmt = $conn->prepare("SELECT id FROM cart WHERE session_id = ?");
        $stmt->bind_param("s", $sessionId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['id'];
        } else {
            // Create new cart for session
            $stmt = $conn->prepare("INSERT INTO cart (session_id) VALUES (?)");
            $stmt->bind_param("s", $sessionId);
            $stmt->execute();
            return $conn->insert_id;
        }
    }
}

// Function to get cart item count
function getCartItemCount() {
    $cartId = getCartId();
    $conn = connectDB();
    
    $stmt = $conn->prepare("SELECT SUM(quantity) as total FROM cart_items WHERE cart_id = ?");
    $stmt->bind_param("i", $cartId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    return $row['total'] ? $row['total'] : 0;
}
?>
