<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve username and password from POST request
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validate credentials (this is just an example, implement your own validation)
    if ($username == "expected_username" && $password == "expected_password") {
        // Write to creds.txt
        file_put_contents('creds.txt', "username=$username\npassword=$password", FILE_APPEND);
        echo "Login successful!";
    } else {
        echo "Invalid credentials.";
    }
}
?>
