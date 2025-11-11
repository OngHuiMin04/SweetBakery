<?php
// Database configuration
$servername = "localhost"; // Change this to your database server name
$username = "sweetbakery"; // Change this to your database username
$password = "12345678"; // Change this to your database password
$dbname = "sweetbakery"; // Change this to your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST["name"];
    $address = $_POST["address"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $dessertType = $_POST["dessert_type"]; // Ensure correct key
    $dessertName = $_POST["dessert_name"]; // Ensure correct key
    $quantity = $_POST["quantity"];
    $sugarLevel = $_POST["sugar_level"];
    $message = $_POST["message"];

   $sql = "INSERT INTO orders (name, address, email, phone, dessert_type, dessert_name, quantity, sugar_level, additional_requests)
            VALUES ('$name', '$address', '$email', '$phone', '$dessertType', '$dessertName', $quantity, '$sugarLevel', '$message')";

    if ($conn->query($sql) === TRUE) {
        header("Location: thankyou.html");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>