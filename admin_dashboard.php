```php
<?php
session_start();
include "db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'];

if (isset($_POST['update_status'])) {

    $complaint_id = mysqli_real_escape_string($conn, $_POST['complaint_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $admin_response = mysqli_real_escape_string($conn, $_POST['admin_response']);

    $update_sql = "UPDATE complaints
                   SET status='$status',
                       admin_response='$admin_response'
                   WHERE complaint_id='$complaint_id'";

    if (!mysqli_query($conn, $update_sql)) {
        die("Update Error: " . mysqli_error($conn));
    }
}

$sql = "SELECT * FROM complaints ORDER BY complaint_id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin Dashboard</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f5f9;
        }

        .header {
            background: #1e3a5f;
            color: white;
            padding: 20px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .logout {
            background: #c62828;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-weight: bold;
        }

        .container {
            width: 95%;
            margin: 35px auto;
        }

        .welcome {
            background: white;
            padding: 20px 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .welcome h2 {
            margin-top: 0;
            color: #1e3a5f;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        th {
            background: #1e3a5f;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }

        tr:hover {
            background: #f7f9fc;
        }

        select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            width: 200px;
            height: 70px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            resize: vertical;
        }

        .update-btn {
            margin-top: 8px;
            padding: 9px 15px;
            background: #1e3a5f;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .update-btn:hover {
            background: #142840;
        }

        .no-complaints {
            text-align: center;
            padding: 30px;
            color: #666;
        }

        .footer {
            margin-top: 50px;
            background: #1e3a5f;
            color: white;
            text-align: center;
            padding: 18px;
        }

    </style>

</head>

<body>

<div class="header">

    <h1>College Complaint Management System</h1>

    <a href="admin_logout.php" class="logout">
        Logout
    </a>

</div>


<div class="container">

    <div class="welcome">

        <h2>Admin Dashboard</h2>

        <p>
            Welcome,
            <strong><?php echo htmlspecialchars($admin_name); ?></strong>
        </p>

        <p>
            Review student complaints and update their status.
        </p>

    </div>


    <div class="table-container">

        <h3>All Student Complaints</h3>

        <?php if (mysqli_num_rows($result) > 0) { ?>

        <table>

            <tr>
                <th>Complaint ID</th>
                <th>Student ID</th>
                <th>Category</th>
                <th>Department</th>
                <th>Subject</th>
                <th>Description</th>
                <th>Current Status</th>
                <th>Admin Response</th>
                <th>Update</th>
            </tr>


            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <tr>

                <td>
                    <?php echo htmlspecialchars($row['complaint_id']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['student_id']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['category']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['department']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['subject']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['description']); ?>
                </td>

                <td>
                    <strong>
                        <?php echo htmlspecialchars($row['status']); ?>
                    </strong>
                </td>

                <td>
                    <?php
                    if (!empty($row['admin_response'])) {
                        echo htmlspecialchars($row['admin_response']);
                    } else {
                        echo "No response yet";
                    }
                    ?>
                </td>

                <td>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="complaint_id"
                            value="<?php echo htmlspecialchars($row['complaint_id']); ?>"
                        >

                        <select name="status" required>

                            <option value="Pending"
                                <?php
                                if ($row['status'] == 'Pending') {
                                    echo 'selected';
                                }
                                ?>>
                                Pending
                            </option>

                            <option value="In Progress"
                                <?php
                                if ($row['status'] == 'In Progress') {
                                    echo 'selected';
                                }
                                ?>>
                                In Progress
                            </option>

                            <option value="Resolved"
                                <?php
                                if ($row['status'] == 'Resolved') {
                                    echo 'selected';
                                }
                                ?>>
                                Resolved
                            </option>

                            <option value="Rejected"
                                <?php
                                if ($row['status'] == 'Rejected') {
                                    echo 'selected';
                                }
                                ?>>
                                Rejected
                            </option>

                        </select>

                        <br><br>

                        <textarea
                            name="admin_response"
                            placeholder="Write response..."
                        ><?php echo htmlspecialchars($row['admin_response'] ?? ''); ?></textarea>

                        <br>

                        <button
                            type="submit"
                            name="update_status"
                            class="update-btn">
                            Update
                        </button>

                    </form>

                </td>

            </tr>

            <?php } ?>

        </table>

        <?php } else { ?>

        <div class="no-complaints">
            <p>No complaints submitted yet.</p>
        </div>

        <?php } ?>

    </div>

</div>


<div class="footer">

    College Complaint Management System © 2026

</div>

</body>

</html>
```
