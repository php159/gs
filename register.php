<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $membership = $_POST['membership'];

    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, membership) VALUES (?, ?, ?, ?)");
    try {
        $stmt->execute([$name, $email, $password, $membership]);
        echo "<div class='success-message'>Registration successful! <a href='login.php'>Login here</a></div>";
    } catch (PDOException $e) {
        echo "<div class='error-message'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #6dd5fa, #2980b9);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    form {
      background-color: #fff;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 400px;
    }

    h2 {
      margin-bottom: 20px;
      color: #333;
      text-align: center;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    select {
      width: 100%;
      padding: 12px 15px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-sizing: border-box;
      transition: border 0.3s;
    }

    input:focus, select:focus {
      border-color: #2980b9;
      outline: none;
    }

    label {
      margin-top: 10px;
      display: block;
      color: #333;
      font-weight: bold;
    }

    button {
      width: 100%;
      background-color: #2980b9;
      color: white;
      padding: 12px;
      margin-top: 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
      transition: background 0.3s;
    }

    button:hover {
      background-color: #1c5980;
    }

    .success-message,
    .error-message {
      background-color: #dff0d8;
      color: #3c763d;
      padding: 15px;
      margin-bottom: 20px;
      border-radius: 6px;
      text-align: center;
    }

    .error-message {
      background-color: #f2dede;
      color: #a94442;
    }

    a {
      color: #2980b9;
      text-decoration: none;
      font-weight: bold;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<form method="POST">
  <h2>Register</h2>
  
  <label for="name">Full Name:</label>
  <input type="text" name="name" placeholder="Enter your name" required>
  
  <label for="email">Email:</label>
  <input type="email" name="email" placeholder="Enter your email" required>
  
  <label for="password">Password:</label>
  <input type="password" name="password" placeholder="Enter your password" required>
  
  <label for="membership">Membership:</label>
  <select name="membership" required>
    <option value="Free">Free</option>
    <option value="Silver">Silver</option>
    <option value="Gold">Gold</option>
    <option value="Platinum">Platinum</option>
  </select>

  <button type="submit">Register</button>
</form>

</body>
</html>
