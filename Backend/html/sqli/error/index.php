<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("127.0.0.1", "lab", "lab123", "labdb");
$output = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // ❌ Vulnerable
    $sql = "SELECT username FROM users WHERE id = $id";
    $res = $conn->query($sql);

    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $output .= "User: {$row['username']}<br>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Error-Based SQL Injection</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<header>
    <h1>Error-Based SQL Injection</h1>
    <p>Information Leakage via Errors</p>
</header>

<div class="container">
    <div class="form-box">

        <form method="GET">
            <input type="text" name="id" placeholder="User ID">
            <input type="submit" value="Execute">
        </form>

        <?php if ($output): ?>
        <div class="result"><?php echo $output; ?></div>
        <?php endif; ?>

    </div>
</div>

<div class="footer">
    <a href="/">← Dashboard</a>
</div>

</body>
</html>

