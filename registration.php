<?php
// 1. DATABASE CONNECTION
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "web_remittance_two"; // <-- change this

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. CHECK IF FORM IS SUBMITTED
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. GET POSTED DATA (SUPERGLOBALS)
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $pass     = $_POST['password'];

    // 4. CONSTANT VALUES (AS YOU REQUESTED)
    $emp_id   = 6;
    $state    = "Active";
    $user_id  = 3;
    $reg_date = "2025-01-01";

    // 5. SQL INSERT QUERY (ID IS AUTO-INCREMENT)
    $sql = "INSERT INTO users 
            (emp_id, username, email, password, state, user_id, reg_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    // 6. PREPARE STATEMENT
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "issssis",
        $emp_id,
        $fullname,
        $email,
        $pass,
        $state,
        $user_id,
        $reg_date
    );

    // 7. EXECUTE & CHECK
    if ($stmt->execute()) {
        echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    // 8. CLOSE CONNECTIONS
    $stmt->close();
    $conn->close();
}
?>
