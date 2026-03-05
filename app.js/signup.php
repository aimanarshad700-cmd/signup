<?php
// Database connection details
$servername = "localhost";
$username_db = "root"; // Default XAMPP username
$password_db = "";     // Default XAMPP password (empty)
$dbname = "signupform"; // Jo database name aapne phpMyAdmin mein rakha hai

// Connection create karein
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Connection check karein
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form se data lena
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirmPassword'];
    $first = $_POST['firstName'];
    $last = $_POST['lastName'];

    // 1. Check karein ke passwords match karte hain ya nahi
    if ($pass !== $confirm_pass) {
        die("Passwords do not match!");
    }

    // 2. Password ko secure (hash) karein
    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    // 3. SQL Query likhna (Data insert karne ke liye)
    $sql = "INSERT INTO users (username, password, email, first_name, last_name) 
            VALUES ('$user', '$hashed_password', '$email', '$first', '$last')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful! <a href='index.html'>Go back to Login</a>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    if ($conn->query($sql) === TRUE) {
    // 5 second baad index page par bhej dega
    header("refresh:3;url=index.html"); 
    echo "Success! Redirecting you to login page in 3 seconds...";
}
}

$conn->close();
?>