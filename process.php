<?php
// Set headers to ensure correct content type
header('Content-Type: text/html; charset=utf-8');

// Ensure the script only runs on a POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Sanitize Input (Crucial for security)
    // htmlspecialchars prevents XSS attacks
    $name = isset($_POST['name']) ? htmlspecialchars(strip_tags($_POST['name'])) : 'N/A';
    $email = isset($_POST['email']) ? htmlspecialchars(strip_tags($_POST['email'])) : 'N/A';
    $phone = isset($_POST['phone']) ? htmlspecialchars(strip_tags($_POST['phone'])) : 'N/A';
    $course = isset($_POST['course']) ? htmlspecialchars(strip_tags($_POST['course'])) : 'N/A';
    $submission_time = date("Y-m-d H:i:s"); // Get the exact time

    // Optional: Server-side validation check
    if (empty($name) || empty($email) || empty($course)) {
        http_response_code(400); // Bad Request
        echo "<h2>❌ Submission Failed</h2><p>All required fields must be filled.</p>";
        exit;
    }

    // 2. Data Handling (If you had a database)
    // ---
    // This is where you would connect to a database and insert the registration record.
    // E.g., using PDO and prepared statements for security.
    // ---

    // 3. Generate Formatted HTML Output (Printed/Displayed on browser)
    
    // The output is structured with HTML tags and inline styling (which is styled by style.css)
    echo "<h2>✅ Registration Successful!</h2>";
    echo "<p>Thank you, **$name**, for your application. Your details are confirmed:</p>";
    
    echo "<div>";
    echo "<p><strong>Name:</strong> $name</p>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Phone:</strong> $phone</p>";
    echo "<p><strong>Course:</strong> $course</p>";
    echo "<p><strong>Time of Submission:</strong> $submission_time</p>";
    echo "</div>";

} else {
    // Handle direct access to the PHP file
    http_response_code(405); // Method Not Allowed
    echo "<h2>🚫 Access Denied</h2><p>This page is for form submissions only.</p>";
}
?>