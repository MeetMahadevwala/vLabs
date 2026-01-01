<?php
$conn = new mysqli("127.0.0.1", "lab", "lab123", "labdb");
$response = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // ❌ Vulnerable
    $sql = "SELECT * FROM users WHERE id = $id";
    $res = $conn->query($sql);

    $response = ($res && $res->num_rows > 0)
        ? "User exists"
        : "User does not exist";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blind SQL Injection</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<header>
    <h1>Blind SQL Injection</h1>
    <p>Boolean-Based Inference</p>
</header>

<div class="container">
    <div class="form-box">

        <form method="GET">
            <input type="text" name="id" placeholder="User ID">
            <input type="submit" value="Execute">
        </form>

        <?php if ($response): ?>
        <div class="result"><?php echo $response; ?></div>
        <?php endif; ?>

    </div>
</div>

<div class="footer">
    <a href="/">← Dashboard</a>
</div>

</body>
</html>
