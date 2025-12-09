<?php
session_start();

// Example hardcoded users (replace with DB in real apps)
$users = [
    "adminUser" => [
        "password" => "admin123",
        "role" => "admin"
    ],
    "receiverUser" => [
        "password" => "receiver123",
        "role" => "receiver"
    ],
    "donorUser" => [
        "password" => "donor123",
        "role" => "donor"
    ]
];

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if (isset($users[$username]) && $users[$username]["password"] === $password) {
        // Save role in session
        $_SESSION["role"] = $users[$username]["role"];
        $_SESSION["username"] = $username;

     
    } else {
        echo "Invalid username or password!";
    }
}
?>

<!-- Simple login form -->
<form method="POST">
    <label>Username:</label>
    <input type="text" name="username" required><br>

    <label>Password:</label>
    <input type="password" name="password" required><br>

    <button type="submit">Login</button>
</form>
