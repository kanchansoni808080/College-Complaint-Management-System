```php
<?php
session_start();
include "db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];

$sql = "SELECT * FROM complaints
        WHERE student_id='$student_id'
        ORDER BY complaint_id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>My Complaints</title>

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

        .back-btn {
            background: white;
            color: #1e3a5f;
            padding: 10px 18px;
            text-decoration: none;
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
            min-width: 1000px;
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

        .status {
            font-weight: bold;
        }

        .no-complaints {
            text-align: center;
            padding: 35px;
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

    <h1>My Complaints</h1>

    <a href="dashboard.php" class="back-btn">
        Back to Dashboard
    </a>

</div>


<div class="container">

    <div class="welcome">

        <h2>
            Welcome, <?php echo htmlspecialchars($student_name); ?>!
        </h2>

        <p>
            Here you can view your submitted complaints,
            current status and admin response.
        </p>

    </div>


    <div class="table-container">

        <?php if (mysqli_num_rows($result) > 0) { ?>

        <table>

            <tr>
                <th>Complaint ID</th>
                <th>Category</th>
                <th>Department</th>
                <th>Subject</th>
                <th>Description</th>
                <th>Status</th>
                <th>Admin Response</th>
            </tr>


            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <tr>

                <td>
                    <?php echo htmlspecialchars($row['complaint_id']); ?>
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

                <td class="status">
                    <?php echo htmlspecialchars($row['status']); ?>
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

            </tr>

            <?php } ?>

        </table>

        <?php } else { ?>

        <div class="no-complaints">

            <h3>No Complaints Found</h3>

            <p>
                You have not submitted any complaint yet.
            </p>

            <br>

            <a href="submit_complaint.php">
                Submit Your First Complaint
            </a>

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
