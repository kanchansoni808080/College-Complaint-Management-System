```php
<?php
session_start();
include "db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_POST['update'])) {

    $complaint_id = $_POST['complaint_id'];
    $status = $_POST['status'];
    $admin_response = $_POST['admin_response'];

    $sql = "UPDATE complaints
            SET status = ?, admin_response = ?
            WHERE complaint_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $status,
        $admin_response,
        $complaint_id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Update Complaint</title>
</head>

<body>

<h1>Update Complaint</h1>

<form method="POST">

    <label>Complaint ID:</label><br>
    <input type="text" name="complaint_id" required>

    <br><br>

    <label>Status:</label><br>

    <select name="status" required>
        <option value="Pending">Pending</option>
        <option value="In Progress">In Progress</option>
        <option value="Resolved">Resolved</option>
        <option value="Rejected">Rejected</option>
    </select>

    <br><br>

    <label>Admin Response:</label><br>

    <textarea name="admin_response"
              rows="6"
              cols="50"
              required></textarea>

    <br><br>

    <button type="submit" name="update">
        Update Complaint
    </button>

</form>

<br>

<a href="admin_dashboard.php">Back to Admin Dashboard</a>

</body>
</html>
```
