<?php
header('Content-Type: text/plain');

// Include database configuration
include('config.php');

// Check if the request is a POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405); // Method Not Allowed
    die("Method not allowed");
}

// Validate required fields
$required = ['fullName', 'email', 'phone', 'age', 'registrationType'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        http_response_code(400); // Bad Request
        die("Missing required field: " . $field);
    }
}

// Sanitize input data
$full_name = trim($conn->real_escape_string($_POST['fullName']));
$email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
$phone = preg_replace('/[^0-9+]/', '', $_POST['phone']);
$age = intval($_POST['age']);
$registration_type = $conn->real_escape_string($_POST['registrationType']);

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    die("Invalid email format");
}

// Validate age
if ($age < 1 || $age > 120) {
    http_response_code(400);
    die("Invalid age");
}

try {
    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO registrations (full_name, email, phone, age, registration_type) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $full_name, $email, $phone, $age, $registration_type);
    
    // Execute the statement
    if ($stmt->execute()) {
        echo "success";
    } else {
        throw new Exception("Database error: " . $stmt->error);
    }
    
    $stmt->close();
} catch (Exception $e) {
    http_response_code(500);
    error_log("Registration error: " . $e->getMessage());
    die("An error occurred while processing your registration. Please try again later.");
} finally {
    $conn->close();
}
?>