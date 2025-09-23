<?php
// Simple input sanitization function
function sanitize($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = sanitize($_POST['name']);
    $email  = sanitize($_POST['email']);
    $course = sanitize($_POST['course']);

    if (!empty($name) && !empty($email) && !empty($course)) {
        // Store data in a file
        $file = fopen("registrations.txt", "a");
        fwrite($file, "Name: $name | Email: $email | Course: $course\n");
        fclose($file);

        // Success response
        echo "<h2>✅ Registration Successful!</h2>";
        echo "<p>Thank you, <strong>$name</strong>. Your registration has been recorded.</p>";
    } else {
        // Error response
        echo "<h2>❌ Registration Failed</h2>";
        echo "<p>Please fill all fields correctly.</p>";
    }
} else {
    echo "<h2>Invalid Access</h2>";
}
?>
