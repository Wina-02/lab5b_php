<?php
session_start();
mysqli_report(MYSQLI_REPORT_OFF);

$mysqli = new mysqli("localhost", "root", "", "Lab_5b");
if ($mysqli->connect_errno) {
    die("DB connection failed: " . $mysqli->connect_error);
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric = trim($_POST['matric']);
    $password = $_POST['password'];

    if ($matric === "" || $password === "") {
        $error = "Please enter both matric and password.";
    } else {
        $stmt = $mysqli->prepare("SELECT matric, name, passwords, role FROM users WHERE matric = ?");
        $stmt->bind_param("s", $matric);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['passwords'])) {
                // Authentication successful
                $_SESSION['matric'] = $user['matric'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                header("Location: lab5b_register.php");
                exit;
            } else {
                $error = "Invalid matric or password, try login again.";
            }
        } else {
            $error = "Invalid matric or password, try login again.";
        }

        $stmt->close();
    }
}

$mysqli->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        label { display: block; margin-top: 8px; }
        input { padding: 6px; width: 250px; }
        button { margin-top: 12px; padding: 6px 12px; }
        .error { color: red; margin-top: 10px; }
        .link { margin-top: 15px; display: block; }
    </style>
</head>
<body>
<h2>Login</h2>

<?php if ($error): ?>
    <p class="error"><?= $error ?></p>
<?php endif; ?>

<form method="post" action="">
    <label>Matric:</label>
    <input type="text" name="matric" maxlength="10" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
</form>

<p class="link">Register <a href="lab5b_q2.php">here</a> if you have not</p>
</body>
</html>
