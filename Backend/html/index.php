<!DOCTYPE html>
<html>
<head>
    <title>SQL Injection Labs</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<header>
    <h1>SQL Injection Attack Labs</h1>
    <p>Interactive vulnerable application for security testing & education</p>
</header>

<div class="container">

    <div class="grid">

        <div class="card">
            <h3>Basic SQL Injection</h3>
            <p>Authentication bypass using classic boolean conditions.</p>
            <a href="/sqli/basic/">Launch Lab</a>
        </div>

        <div class="card">
            <h3>UNION-Based SQL Injection</h3>
            <p>Extract database contents using UNION SELECT queries.</p>
            <a href="/sqli/union/">Launch Lab</a>
        </div>

        <div class="card">
            <h3>Error-Based SQL Injection</h3>
            <p>Leak sensitive data through verbose database error messages.</p>
            <a href="/sqli/error/">Launch Lab</a>
        </div>

        <div class="card">
            <h3>Blind SQL Injection</h3>
            <p>Infer data using true/false responses without direct output.</p>
            <a href="/sqli/blind/">Launch Lab</a>
        </div>

        <div class="card">
            <h3>Time-Based SQL Injection</h3>
            <p>Extract data using response delay and time-based inference.</p>
            <a href="/sqli/time/">Launch Lab</a>
        </div>

    </div>

</div>

<div class="footer">
    ⚠ Educational Use Only • Docker • PHP • MariaDB
</div>

</body>
</html>
