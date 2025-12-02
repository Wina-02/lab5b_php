<?php

mysqli_report(MYSQLI_REPORT_OFF);

$mysqli = new mysqli("localhost", "root", "", "Lab_5b");
if ($mysqli->connect_errno) {
    die("DB connection failed: " . $mysqli->connect_error);
}

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric = trim($_POST['matric']);
    $name   = trim($_POST['name']);
    $pass   = $_POST['password'];
    $role   = $_POST['role'];

    // basic validation
    if ($matric === "" || $name === "" || $pass === "" || $role === "") {
        $msg = "Please fill all fields.";
    } else {
        // hash password and insert using prepared statement
        $hash = password_hash($pass, PASSWORD_DEFAULT);

        $stmt = $mysqli->prepare("INSERT INTO users (matric, name, passwords, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $matric, $name, $hash, $role);

        if ($stmt->execute()) {
            $msg = "Registration successful. You can now <a href='login.php'>login</a>.";
        } else {
            // handle duplicate primary key nicely
            if ($mysqli->errno === 1062) {
                $msg = "Matric already registered.";
            } else {
                $msg = "Error: " . $mysqli->error;
            }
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
    <title>Register</title>
    <style>
        body{font-family:Arial;margin:30px;}
        label{display:block;margin-top:8px;}
        input,select{padding:6px;width:250px;}
        .msg{margin-top:12px;color:green;}
        .err{color:red;}
    </style>
</head>
<body>
<h2>Registration</h2>

<?php if ($msg): ?>
    <p class="<?= (strpos($msg, 'Error') !== false || strpos($msg, 'already') !== false) ? 'err' : 'msg' ?>">
        <?= $msg ?>
    </p>
<?php endif; ?>

<form method="post" action="">
    <label>Matric (max 10 chars)</label>
    <input type="text" name="matric" maxlength="10" required>

    <label>Name</label>
    <input type="text" name="name" maxlength="100" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Role</label>
    <select name="role" required>
    <option value="student">student</option>
    <option value="lecturer">lecturer</option>
    </select>

    <div style="margin-top:12px;">
        <button type="submit">Register</button>
    </div>
</form>

<p><a href="login.php">Back to Login</a></p>
</body>
</html>
