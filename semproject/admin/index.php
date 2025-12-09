<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
}
echo "Welcome Admin, " . $_SESSION["username"];
