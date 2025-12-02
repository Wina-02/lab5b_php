<?php
mysqli_report(MYSQLI_REPORT_OFF);

$mysqli = new mysqli("localhost", "root", "", "Lab_5b");
if ($mysqli->connect_errno) {
    die("DB connection failed: " . $mysqli->connect_error);
}

$result = $mysqli->query("SELECT matric, name, role FROM users ORDER BY matric ASC");

if (!$result) {
    die("Query failed: " . $mysqli->error);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Users List</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        table { border-collapse: collapse; width: 60%; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        caption { font-size: 1.5em; margin-bottom: 10px; }
    </style>
</head>
<body>
<h2>Registered Users</h2>

<table>
    <caption>Users Table</caption>
    <thead>
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $level = ucfirst($row['role']);
                $matric = $row['matric'];
                echo "<tr>
                        <td>{$matric}</td>
                        <td>{$row['name']}</td>
                        <td>{$level}</td>
                        <td>
                            <a href='lab5b_updateuser.php?matric={$matric}'>Update</a> |
                            <a href='lab5b_deleteuser.php?matric={$matric}' onclick=\"return confirm('Are you sure you 
                            want to delete this user?');\">Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No users found.</td></tr>";
        }
        ?>
    </tbody>
</table>

<p><a href="register.php">Back to Registration</a></p>
</body>
</html>
