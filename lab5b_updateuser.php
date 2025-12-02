<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: lab5b_login.php");
    exit;
}

$mysqli = new mysqli("localhost", "root", "", "Lab_5b");
if ($mysqli->connect_errno) die("DB connection failed: " . $mysqli->connect_error);

$matric = $_GET['matric'] ?? '';
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $role = $_POST['role'];

    $stmt = $mysqli->prepare("UPDATE users SET name=?, role=? WHERE matric=?");
    $stmt->bind_param("sss", $name, $role, $_POST['matric']);
    if ($stmt->execute()) {
        $msg = "User updated successfully.";
    } else {
        $msg = "Error: " . $mysqli->error;
    }
    $stmt->close();
}

// Fetch user details to populate form
$stmt = $mysqli->prepare("SELECT matric, name, role FROM users WHERE matric=?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$mysqli->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Update User</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        label { display: block; margin-top: 8px; }
        input, select { padding: 6px; width: 250px; }
        button { margin-top: 12px; padding: 6px 12px; }
        .msg { color: green; }
    </style>
</head>
<body>
<h2>Update User</h2>
<?php if ($msg) echo "<p class='msg'>{$msg}</p>"; ?>
<form method="post" action="">
    <label>Matric</label>
    <input type="text" name="matric" value="<?= htmlspecialchars($user['matric']) ?>" readonly>

    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

    <label>Access Level</label>
    <input type="text" name="role" value="<?= htmlspecialchars($user['role']) ?>" required>

    <div>
        <button type="submit">Update</button>
        <a href="lab5b_register.php">Cancel</a>
    </div>
</form>
</body>
</html>
