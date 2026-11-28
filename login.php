<?php
session_start();
include "db.php";

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validation
    if ($username == "" || $password == "") {
        $error = "Please fill in all fields!";
    } else {
        // Simple query (based on beginner level)
        $sql = "SELECT * FROM librarians WHERE username='$username' AND password='$password'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $_SESSION['librarian'] = $username;
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid username or password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Librarian Login</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-wrapper {
            width: 100%;
            max-width: 360px;
        }
        .login-wrapper h2 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 700;
        }
        .btn.primary {
            width: 100%;
            text-align: center;
            padding: 11px;
            border: none;
            cursor: pointer;
        }
        .default-hint {
            text-align: center;
            color: var(--muted);
            font-size: 13px;
            margin-top: 12px;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="card">
        <h2>Librarian Login</h2>

        <?php if (!empty($error)): ?>
            <div class="notice error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
    <div class="form-field" style="margin-bottom:14px;">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" required>
    </div>

    <div class="form-field" style="margin-bottom:16px;">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>
    </div>

    <button type="submit" name="login" class="btn primary">Login</button>
</form>

        <p class="default-hint">Default: admin / 12345</p>
    </div>
</div>

</body>
</html>