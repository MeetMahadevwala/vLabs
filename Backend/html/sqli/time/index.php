<?php
error_reporting(0);
$conn = new mysqli("127.0.0.1", "lab", "lab123", "labdb");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // ❌ Vulnerable
    $sql = "SELECT * FROM users WHERE id = $id";
    $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Time-Based SQL Injection</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<header>
    <h1>Time-Based SQL Injection</h1>
    <p>Delay-Based Inference</p>
</header>

<div class="container">
    <div class="form-box">

        <form method="GET">
            <input type="text" name="id" placeholder="User ID">
            <input type="submit" value="Execute">
        </form>

        <div class="result">
            Request processed.
        </div>

    </div>
</div>

<div class="footer">
    <a href="/">← Dashboard</a>
</div>

</body>
</html>
