<?php
$conn = new mysqli("127.0.0.1", "lab", "lab123", "labdb");
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $u = $_POST['username'];
    $p = $_POST['password'];

    // ❌ Vulnerable
    $sql = "SELECT * FROM users WHERE username='$u' AND password='$p'";
    $res = $conn->query($sql);

    $message = ($res && $res->num_rows > 0)
        ? "LOGIN SUCCESS"
        : "LOGIN FAILED";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Basic SQL Injection</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<header>
    <h1>Basic SQL Injection</h1>
    <p>Authentication Bypass</p>
</header>

<div class="container">
    <div class="form-box">

        <form method="POST">
            <input type="text" name="username" placeholder="Username">
            <input type="text" name="password" placeholder="Password">
            <input type="submit" value="Execute">
        </form>

        <?php if ($message): ?>
        <div class="result"><?php echo $message; ?></div>
        <?php endif; ?>

    </div>
</div>

<div class="footer">
    <a href="/">← Dashboard</a>
</div>

</body>
</html>
